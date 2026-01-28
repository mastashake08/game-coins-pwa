<?php

use App\Http\Controllers\Api\TokenController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->middleware(['auth:sanctum,web'])->group(function () {
    Route::prefix('tokens')->group(function () {
        Route::get('balance', [TokenController::class, 'balance']);
        Route::post('add', [TokenController::class, 'add']);
        Route::post('deduct', [TokenController::class, 'deduct']);
        Route::get('transactions', [TokenController::class, 'transactions']);
        Route::post('payout', [TokenController::class, 'payout']);
    });
});
