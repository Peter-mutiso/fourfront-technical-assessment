<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Create a new user
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        // Create user with hashed password
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'message' => 'User created successfully',
            'user' => $user
        ], 201);
    }

    /**
     * Show user with wallets and balances
     */
    public function show($id)
    {
        $user = User::with('wallets.transactions')->findOrFail($id);

        $wallets = $user->wallets->map(function ($wallet) {
            $balance = $wallet->transactions->sum(function ($transaction) {
                return $transaction->type === 'income'
                    ? $transaction->amount
                    : -$transaction->amount;
            });

            return [
                'id' => $wallet->id,
                'name' => $wallet->name,
                'balance' => $balance
            ];
        });

        $totalBalance = $wallets->sum('balance');

        return response()->json([
            'user' => $user->name,
            'wallets' => $wallets,
            'total_balance' => $totalBalance
        ]);
    }
}