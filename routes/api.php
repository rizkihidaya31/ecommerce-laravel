<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiProductController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ✅ Gunakan controller khusus API
Route::get('/product', [ApiProductController::class, 'index']);
Route::get('/product/{id}', [ApiProductController::class, 'show']);
Route::post('/product', [ApiProductController::class, 'store']);
Route::put('/product/{id}', [ApiProductController::class, 'update']);
Route::delete('/product/{id}', [ApiProductController::class, 'destroy']);
