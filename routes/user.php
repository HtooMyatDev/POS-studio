<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RatingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\ProductController;
use App\Http\Controllers\User\ProfileController;

Route::group(['prefix' => 'user'], function () {

    Route::get('home', [UserController::class, 'userHome', UserController::class, 'masterHome'])->name('userHome');



    Route::group(['prefix' => 'profile'], function () {

        Route::get('detail', [ProfileController::class, 'detail'])->name('profile#detail');

        Route::get('edit', [ProfileController::class, 'editPage'])->name('profile#editPage');

        Route::post('edit', [ProfileController::class, 'edit'])->name('profile#edit');

        Route::get('changePassword', action: [ProfileController::class, 'changePassPage'])->name('profile#password#changePage');

        Route::post('changePassword', action: [ProfileController::class, 'changePassword'])->name('profile#password#change');
    });

    Route::group(['prefix' => 'product'], function () {

        Route::get('detail/{id}', [ProductController::class, 'detail'])->name('product#detail');

        Route::get('store', [ProductController::class, 'storeCart'])->name('product#store#cart');

        Route::get('payment', [ProductController::class, 'payment'])->name('product#payment');

        Route::post('order', [ProductController::class, 'order'])->name('product#order');

        Route::get('orderList', [ProductController::class, 'orderList'])->name('product#orderList');

    });

    Route::group(['prefix' => 'cart'], function () {

        Route::get('cartPage', [CartController::class, 'cart'])->name('cart');

        Route::post('addToCart', [CartController::class, 'addToCart'])->name('addToCart');

        Route::get('delete', [CartController::class, 'delete'])->name('deleteCart');
    });

    Route::group(['prefix' => 'contact'], function () {

        Route::get('contactPage', [ContactController::class, 'contactPage'])->name('contact#page');

        Route::post('contact', [ContactController::class, 'contact'])->name('contact');

    });

    Route::group(['prefix' => 'action'], function () {

        Route::get('comment/{id}', [CommentController::class, 'commentDelete'])->name('comment#delete');

        Route::post('comment', [CommentController::class, 'comment'])->name('post#comment');

        Route::post('rating', [RatingController::class, 'rating'])->name('post#rating');
    });
});
