<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Transaction;

class Wallet extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'name',
        'user_id',
    ];

    /**
     * Relationship: Wallet belongs to a User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: Wallet has many Transactions
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Calculate wallet balance
     * Income adds to balance, Expense subtracts from balance
     *
     * @return float
     */
    public function getBalanceAttribute()
    {
        return $this->transactions->sum(function ($transaction) {
            return $transaction->type === 'income'
                ? $transaction->amount
                : -$transaction->amount;
        });
    }
}