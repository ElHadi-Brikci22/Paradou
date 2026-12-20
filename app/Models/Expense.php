<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'amount',
        'user_id',
        'beneficiary_user_id',
        'expense_date',
        'notes'
    ];

    protected $casts = [
        'expense_date' => 'date',
    ];

    /**
     * User who recorded/executed the cash outflow.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Staff member / actor concerned by this expense (e.g. salary, advance).
     */
    public function beneficiary()
    {
        return $this->belongsTo(User::class, 'beneficiary_user_id');
    }

    /**
     * Determine whether the category represents personal staff compensation (salary, advance, bonus).
     */
    public function isStaffPersonalCharge(): bool
    {
        $cat = mb_strtolower((string) $this->category);
        return str_contains($cat, 'salaire')
            || str_contains($cat, 'avance')
            || str_contains($cat, 'prime')
            || str_contains($cat, 'bonus');
    }
}
