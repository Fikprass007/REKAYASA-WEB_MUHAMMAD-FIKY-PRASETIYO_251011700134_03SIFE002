<?php

use App\Http\Controllers\AdminCollectionController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\CollectionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('page.home');
})->name('home');

Route::get('/about', function () {
    return view('page.about');
});

Route::get('/contact', function () {
    return view('page.contact');
});

Route::get('/collection', [CollectionController::class, 'index'])->name('collection.index');
Route::get('/collection/{collection}', [CollectionController::class, 'show'])->name('collection.show');

// Admin (web, session auth)
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.attempt');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        Route::get('/collections/cetak-pdf', [AdminCollectionController::class, 'cetakPdf'])->name('collections.pdf');
        Route::resource('collections', AdminCollectionController::class)->except('show');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users');
        Route::get('/users/data', [AdminUserController::class, 'data'])->name('users.data');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });
