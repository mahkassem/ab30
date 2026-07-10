<?php

use App\Http\Controllers\LedgerController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['status' => 'ok']));

// Wallets — read-only helpers so you can inspect balances while you work.
Route::get('/wallets', [WalletController::class, 'list']);
Route::get('/wallets/{id}', [WalletController::class, 'getById']);

// ----- YOUR TASK -----
Route::post('/transfers', [TransferController::class, 'create']);

// Stubbed external ledger service (represents a system you don't own — don't modify it).
Route::post('/ledger/entries', [LedgerController::class, 'store']);
Route::get('/ledger/entries', [LedgerController::class, 'index']);
