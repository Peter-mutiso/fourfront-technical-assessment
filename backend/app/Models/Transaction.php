<?php

namespace App\Models;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }
}
