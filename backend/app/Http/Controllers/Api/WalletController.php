<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wallet;

class WalletController extends Controller
{
    /**
     * Create a new wallet for a user
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
        ]);

        $wallet = Wallet::create([
            'user_id' => $request->user_id,
            'name' => $request->name,
        ]);

        return response()->json([
            'message' => 'Wallet created successfully',
            'wallet' => $wallet
        ], 201);
    }

    /**
     * Show a wallet and its balance with transactions
     */
    public function show($id)
    {
        $wallet = Wallet::with('transactions')->findOrFail($id);

        $balance = $wallet->transactions->sum(function ($transaction) {
            return $transaction->type === 'income'
                ? $transaction->amount
                : -$transaction->amount;
        });

        return response()->json([
            'wallet' => [
                'id' => $wallet->id,
                'name' => $wallet->name,
                'user_id' => $wallet->user_id,
                'balance' => $balance,
                'transactions' => $wallet->transactions
            ]
        ]);
    }
}