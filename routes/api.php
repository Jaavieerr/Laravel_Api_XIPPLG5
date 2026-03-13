<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\TransactionController;

/*
|--------------------------------------------------------------------------
| API Routes (Sistem Inventory Sekolah)
|--------------------------------------------------------------------------
*/

// ===== PUBLIC ROUTES (Tidak perlu login) =====
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Test endpoint
Route::get('/hello', function () {
    return response()->json(['message' => 'Hello API - Sistem Inventory Sekolah']);
});

// ===== PROTECTED ROUTES (Harus login) =====
Route::middleware('auth:sanctum')->group(function () {

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout']);

    // KATEGORI ROUTES
    Route::apiResource('/categories', CategoryController::class);

    // BARANG (ITEM) ROUTES
    Route::apiResource('/items', ItemController::class);

    // TRANSAKSI (PEMINJAMAN/PENGEMBALIAN) ROUTES
    Route::apiResource('/transactions', TransactionController::class);

    // RIWAYAT PEMINJAMAN USER
    Route::get('/users/{userId}/transactions', [TransactionController::class, 'getUserTransactions']);

});