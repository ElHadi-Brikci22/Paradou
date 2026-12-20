<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'client_id',
        'user_id',
        'status',
        'is_paid',
        'order_date',
        'target_delivery_date',
        'actual_delivery_date',
        'discount_percent',
        'discount_type',
        'discount_amount',
        'total_amount',
        'total_weight',
        'paid_amount',
        'balance_amount',
        'remarks',
        'is_express',
        'is_wholesale',
        'uuid',
        'pos_terminal_code',
        'synced_at',
    ];

    protected $casts = [
        'order_date' => 'datetime',
        'target_delivery_date' => 'date',
        'actual_delivery_date' => 'datetime',
        'synced_at' => 'datetime',
        'is_paid' => 'boolean',
        'is_express' => 'boolean',
        'is_wholesale' => 'boolean',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function items()
    {
        return $this->orderItems();
    }

    public function payments()
    {
        return $this->hasMany(OrderPayment::class);
    }

    public function isGuestOrder(): bool
    {
        return !$this->client || $this->client->isPassager();
    }

    public function isCredit(): bool
    {
        return in_array($this->status, ['delivered', 'partially_delivered']) && floatval($this->balance_amount) > 0;
    }

    /**
     * Format a sequential ticket number for retail (000001) or wholesale (GR-0001).
     */
    public static function formatTicketNumber(int $sequence, bool $isWholesale = false): string
    {
        if ($isWholesale) {
            return 'GR-' . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
        }

        return str_pad((string) $sequence, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Generate the next unique ticket number for retail or wholesale orders.
     */
    public static function generateNextTicketNumber(bool $isWholesale = false, bool $lockForUpdate = false): string
    {
        $query = static::query();
        if ($lockForUpdate) {
            $query->lockForUpdate();
        }

        if ($isWholesale) {
            $existingNumbers = $query
                ->where('ticket_number', 'LIKE', 'GR-%')
                ->pluck('ticket_number');

            $maxSeq = 0;
            foreach ($existingNumbers as $tn) {
                if (preg_match('/^GR-(\d+)$/i', trim((string) $tn), $matches)) {
                    $num = intval($matches[1]);
                    if ($num > $maxSeq) {
                        $maxSeq = $num;
                    }
                }
            }
            $nextSeq = $maxSeq + 1;
        } else {
            $recentNumbers = $query
                ->where('ticket_number', 'NOT LIKE', 'GR-%')
                ->where('is_wholesale', false)
                ->orderBy('id', 'desc')
                ->limit(50)
                ->pluck('ticket_number');

            $nextSeq = 1;
            foreach ($recentNumbers as $tn) {
                $trimmed = trim((string) $tn);
                if ($trimmed !== '' && ctype_digit($trimmed)) {
                    $nextSeq = intval($trimmed) + 1;
                    break;
                }
            }
        }

        $candidate = static::formatTicketNumber($nextSeq, $isWholesale);
        while (static::when($lockForUpdate, fn ($q) => $q->lockForUpdate())
            ->where('ticket_number', $candidate)
            ->exists()) {
            $nextSeq++;
            $candidate = static::formatTicketNumber($nextSeq, $isWholesale);
        }

        return $candidate;
    }
}
