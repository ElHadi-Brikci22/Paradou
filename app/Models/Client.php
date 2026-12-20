<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'phone',
        'email',
        'address',
        'remarks',
        'discount_percent',
        'credit'
    ];

    protected $appends = ['is_passager'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function isPassager(): bool
    {
        return $this->code === 'GUEST' 
            || stripos($this->name, 'passage') !== false 
            || stripos($this->name, 'passager') !== false;
    }

    public function getIsPassagerAttribute(): bool
    {
        return $this->isPassager();
    }

    /**
     * Calcule le solde débiteur / crédit antérieur dû par le client.
     */
    public function getPriorCredit($currentOrderId = null): float
    {
        if ($this->isPassager()) {
            return 0.00;
        }

        $query = $this->orders()->where('balance_amount', '>', 0);
        if ($currentOrderId) {
            $query->where('id', '!=', $currentOrderId);
        }
        $unpaidSum = floatval($query->sum('balance_amount'));

        return max(floatval($this->credit ?? 0), $unpaidSum);
    }

    /**
     * Retourne le détail du crédit antérieur dû par le client avec les dates associées
     * (date de retrait du dernier article / livraison à crédit, sinon date de dépôt).
     */
    public function getPriorCreditDetails($currentOrderId = null): array
    {
        if ($this->isPassager()) {
            return [
                'total' => 0.00,
                'latest_date' => null,
                'orders' => [],
            ];
        }

        $query = $this->orders()
            ->with('orderItems')
            ->where('balance_amount', '>', 0)
            ->orderByDesc('actual_delivery_date')
            ->orderByDesc('order_date');

        if ($currentOrderId) {
            $query->where('id', '!=', $currentOrderId);
        }

        $unpaidOrders = $query->get();
        $unpaidSum = 0.0;
        $orderDetails = [];
        $latestDeliveredCreditDate = null;
        $latestAnyDate = null;

        foreach ($unpaidOrders as $unpaidOrder) {
            $balance = floatval($unpaidOrder->balance_amount);
            $unpaidSum += $balance;

            $lastDeliveredItemAt = $unpaidOrder->orderItems
                ->whereNotNull('delivered_at')
                ->max('delivered_at');

            $creditDate = $unpaidOrder->actual_delivery_date
                ?? $lastDeliveredItemAt
                ?? $unpaidOrder->order_date
                ?? $unpaidOrder->created_at;

            $isDeliveredCredit = in_array($unpaidOrder->status, ['delivered', 'partially_delivered'])
                || !is_null($unpaidOrder->actual_delivery_date)
                || !is_null($lastDeliveredItemAt);

            if ($creditDate) {
                if ($isDeliveredCredit && (!$latestDeliveredCreditDate || $creditDate->gt($latestDeliveredCreditDate))) {
                    $latestDeliveredCreditDate = $creditDate;
                }
                if (!$latestAnyDate || $creditDate->gt($latestAnyDate)) {
                    $latestAnyDate = $creditDate;
                }
            }

            $orderDetails[] = [
                'id' => $unpaidOrder->id,
                'ticket_number' => $unpaidOrder->ticket_number,
                'balance_amount' => $balance,
                'credit_date' => $creditDate,
                'is_delivered_credit' => $isDeliveredCredit,
            ];
        }

        return [
            'total' => max(floatval($this->credit ?? 0), $unpaidSum),
            'latest_date' => $latestDeliveredCreditDate ?? $latestAnyDate,
            'orders' => $orderDetails,
        ];
    }
}
