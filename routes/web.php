<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Api\ApiProductController;
Route::group(['middleware' => 'guest'], function () {
Route::get('/', function () { return view('welcome'); });
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/post-register', [AuthController::class, 'post_register'])->name('post.register');
Route::post('/post-login', [AuthController::class, 'login']); })->middleware('guest');
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () { 
Route::get('/', [AdminController::class, 'index'])->name('dashboard');
Route::resource('product', ProductController::class);
Route::resource('history', HistoryController::class);
Route::get('/logout', [AuthController::class, 'admin_logout']); });
Route::prefix('user')->middleware('web')->group(function () { 
Route::get('/', [UserController::class, 'index'])->name('user.index');
Route::get('/detail/{id}', [UserController::class, 'detail'])->name('user.detail');
Route::get('/product/purchase/{productId}/{userId}', [UserController::class, 'purchase']);
Route::get('/user/history/{id}', [UserController::class, 'history'])->name('user.history');
Route::get('/user/history/detail/{id}', [UserController::class, 'detail_history'])->name('user.detail.history');
Route::get('/user-logout', [AuthController::class, 'user_logout'])->name('user.logout'); });
Route::apiResource('product', ApiProductController::class);


