<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\TransactionController;

// User routes
Route::prefix('users')->group(function () {
    Route::post('/', [UserController::class, 'store']);      // Create user
    Route::get('/{id}', [UserController::class, 'show']);   // Show user profile with wallets
});

// Wallet routes
Route::prefix('wallets')->group(function () {
    Route::post('/', [WalletController::class, 'store']);     // Create wallet
    Route::get('/{id}', [WalletController::class, 'show']);   // Show wallet with transactions
});

// Transaction routes
Route::prefix('transactions')->group(function () {
    Route::post('/', [TransactionController::class, 'store']);                       // Create transaction
    Route::get('/wallet/{walletId}', [TransactionController::class, 'index']);       // List transactions of a wallet
});