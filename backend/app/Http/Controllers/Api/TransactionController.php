<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Wallet;

class TransactionController extends Controller
{
    /**
     * Create a new transaction for a wallet
     */
    public function store(Request $request)
    {
        $request->validate([
            'wallet_id' => 'required|exists:wallets,id',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $transaction = Transaction::create($request->only('wallet_id', 'type', 'amount'));

        return response()->json([
            'message' => 'Transaction created successfully',
            'transaction' => $transaction
        ], 201);
    }

    /**
     * List all transactions of a wallet along with current balance
     */
    public function index($walletId)
    {
        $wallet = Wallet::with('transactions')->findOrFail($walletId);

        $balance = $wallet->transactions->sum(function ($transaction) {
            return $transaction->type === 'income'
                ? $transaction->amount
                : -$transaction->amount;
        });

        return response()->json([
            'wallet_id' => $wallet->id,
            'wallet_name' => $wallet->name,
            'balance' => $balance,
            'transactions' => $wallet->transactions
        ]);
    }
}