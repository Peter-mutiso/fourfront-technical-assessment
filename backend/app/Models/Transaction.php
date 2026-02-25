<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Wallet;

class Transaction extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'wallet_id',
        'type',   // 'income' or 'expense'
        'amount', // positive numeric value
    ];

    /**
     * Relationship: Transaction belongs to a Wallet
     */
    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    /**
     * Set the amount attribute to always store positive values
     *
     * @param float $value
     */
    public function setAmountAttribute($value)
    {
        $this->attributes['amount'] = abs($value);
    }

    /**
     * Scope to filter income transactions
     */
    public function scopeIncome($query)
    {
        return $query->where('type', 'income');
    }

    /**
     * Scope to filter expense transactions
     */
    public function scopeExpense($query)
    {
        return $query->where('type', 'expense');
    }

    /**
     * Accessor to get signed amount
     * Income is positive, expense is negative
     *
     * @return float
     */
    public function getSignedAmountAttribute()
    {
        return $this->type === 'income' ? $this->amount : -$this->amount;
    }
}