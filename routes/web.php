<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\User\ProductController as UserProductController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

require __DIR__ . '/user.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';

Route::get('/', [UserController::class, 'userHome'])->name('userHome');
Route::get('/shop', [UserController::class, 'userHome'])->name('shop');
Route::get('/product/{id}', [UserProductController::class, 'detail'])->name('product#detail');

Route::get('/dashboard', [AuthenticatedSessionController::class, 'dashboard'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('guest')->group(function () {
    Route::get('/auth/{provider}/redirect', [SocialController::class, 'redirect']);
    Route::get('/auth/{provider}/callback', [SocialController::class, 'callback']);
});
