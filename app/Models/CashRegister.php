<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashRegister extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'date', 'opening_amount', 'expected_cash',
        'actual_bills_1000', 'actual_bills_500', 'actual_bills_200',
        'actual_bills_100', 'actual_bills_50', 'actual_bills_20',
        'actual_coins_10', 'actual_coins_5', 'actual_coins_2',
        'actual_coins_1', 'actual_coins_050', 'actual_total',
        'difference', 'status', 'observations', 'opened_at', 'closed_at',
    ];

    protected $casts = [
        'opening_amount' => 'decimal:2',
        'expected_cash' => 'decimal:2',
        'actual_bills_1000' => 'decimal:2',
        'actual_bills_500' => 'decimal:2',
        'actual_bills_200' => 'decimal:2',
        'actual_bills_100' => 'decimal:2',
        'actual_bills_50' => 'decimal:2',
        'actual_bills_20' => 'decimal:2',
        'actual_coins_10' => 'decimal:2',
        'actual_coins_5' => 'decimal:2',
        'actual_coins_2' => 'decimal:2',
        'actual_coins_1' => 'decimal:2',
        'actual_coins_050' => 'decimal:2',
        'actual_total' => 'decimal:2',
        'difference' => 'decimal:2',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function calculateActualTotal()
    {
        return $this->actual_bills_1000 + $this->actual_bills_500 + $this->actual_bills_200
            + $this->actual_bills_100 + $this->actual_bills_50 + $this->actual_bills_20
            + $this->actual_coins_10 + $this->actual_coins_5 + $this->actual_coins_2
            + $this->actual_coins_1 + $this->actual_coins_050;
    }
}
