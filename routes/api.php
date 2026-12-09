<?php

use App\Http\Controllers\Api\CollectionController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Auth\AdminAuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AdminAuthController::class, 'loginApi'])
    ->name('api.login')
    ->middleware('throttle:5,1');

Route::post('/register', [AdminAuthController::class, 'register'])
    ->name('api.register');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'logoutApi'])->name('api.logout');

    Route::get('/users-list', [UserController::class, 'getData'])->name('list-users');
    Route::apiResource('/users', UserController::class);
    Route::apiResource('/collections', CollectionController::class);
});
