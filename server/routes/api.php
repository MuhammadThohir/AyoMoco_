<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\BookApiController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\LoanApiController;
use App\Http\Controllers\Api\LoanReturnApiController;
use App\Http\Controllers\Api\MemberApiController;
use App\Http\Controllers\Api\StockLogApiController;
use Illuminate\Support\Facades\Route;

Route::get('/test', fn () => response()->json([
    'success' => true,
    'message' => 'API AYOMOCO berhasil terhubung!',
]));

// Publik
Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    // Admin dan user
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/me', [AuthApiController::class, 'me']);
    Route::apiResource('books', BookApiController::class)->only(['index', 'show']);
    Route::apiResource('categories', CategoryApiController::class)->only(['index', 'show']);

    // Peminjaman: user hanya bisa mengakses miliknya sendiri
    Route::apiResource('loans', LoanApiController::class)->only(['index', 'show', 'store']);
    Route::post('/loan-returns', [LoanReturnApiController::class, 'store']);

    // Khusus admin
    Route::middleware('admin')->group(function () {
        Route::apiResource('books', BookApiController::class)->except(['index', 'show']);
        Route::apiResource('categories', CategoryApiController::class)->except(['index', 'show']);
        Route::apiResource('members', MemberApiController::class);
        Route::delete('/loans/{id}', [LoanApiController::class, 'destroy']);
        Route::get('/stock-logs', [StockLogApiController::class, 'index']);

        Route::post('/loans/{id}/approve', [LoanApiController::class, 'approve']);
        Route::post('/loans/{id}/reject', [LoanApiController::class, 'reject']);

        Route::get('/loan-returns', [LoanReturnApiController::class, 'index']);
        Route::post('/loan-returns/{id}/approve', [LoanReturnApiController::class, 'approve']);
        Route::post('/loan-returns/{id}/reject', [LoanReturnApiController::class, 'reject']);
    });
});
