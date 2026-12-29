<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\OrderController;

Route::group(['prefix' => "admin", "middleware" => ["auth", "admin"]], function () {

    Route::get('home', [AdminController::class, 'adminHome'])->name('adminHome');

    Route::get('changePassword', [AdminController::class, 'changePasswordPage'])->name('changePasswordPage');


    Route::group(['prefix' => 'category'], function () {

        Route::get('list', [CategoryController::class, 'list'])->name('list');

        Route::post('create', [CategoryController::class, 'create'])->name('createCategory');

        Route::get('update/{id}', [CategoryController::class, 'updatePage'])->name('updateCategoryPage');

        Route::post('update/{id}', [CategoryController::class, 'update'])->name('updateCategory');

        Route::get('delete/{id}', [CategoryController::class, 'delete'])->name('deleteCategory');
    });


    Route::group(['prefix' => 'profile'], function () {

        Route::get('changePassword', [ProfileController::class, 'changePasswordPage'])->name('passwordChangePage');

        Route::post('changePassword', [ProfileController::class, 'changePassword'])->name('passwordChange');

        Route::get('account', [ProfileController::class, 'profile'])->name('accountProfile');

        Route::get('edit', [ProfileController::class, 'edit'])->name('editProfile');

        Route::post('update', [ProfileController::class, 'update'])->name('updateProfile');


        Route::group(['middleware' => 'superadmin'], function () {

            Route::get('addAdminAccount', [AdminController::class, 'addAdminPage'])->name('addAdminPage');

            Route::post('addAdminAccount', [AdminController::class, 'addAdmin'])->name('addAdmin');

            Route::get('adminList', [AdminController::class, 'viewAdminList'])->name('adminList');

            Route::get('userList', [AdminController::class, 'viewUserList'])->name('userList');

            Route::get('delete/{id}', [AdminController::class, 'delete'])->name('adminDelete');


            Route::group(['prefix' => 'payment'], function () {

                Route::get('paymentMethod', [PaymentController::class, 'paymentPage'])->name('paymentPage');

                Route::post('createPayment', [PaymentController::class, 'createPayment'])->name('createPayment');

                Route::get('editPayment/{id}', [PaymentController::class, 'editPaymentPage'])->name('editPaymentPage');

                Route::post('editPayment/{id}', [PaymentController::class, 'editPayment'])->name('editPayment');

                Route::get('deletePayment/{id}', [PaymentController::class, 'deletePayment'])->name('deletePayment');

            });
        });



    });
    Route::group(['prefix' => 'product'], function () {

        Route::get('list/{amt?}', [ProductController::class, 'show'])->name('productList');

        Route::get('create', [ProductController::class, 'createPage'])->name('createProductPage');

        Route::post('create', [ProductController::class, 'create'])->name('createProduct');

        Route::get('update/{id}', [ProductController::class, 'updatePage'])->name('updatePage');

        Route::post('update', [ProductController::class, 'update'])->name('update');

        Route::get('delete/{id}', [ProductController::class, 'delete'])->name('productDelete');

        Route::get('detail/{id}', [ProductController::class, 'detail'])->name('productDetail');
    });

    Route::group(['prefix' => 'order'], function () {

        Route::get('list', [OrderController::class, 'list'])->name('orderList');

        Route::get('detail/{order_code}', [OrderController::class, 'detail'])->name('orderDetail');

        Route::post('changeStatus', [OrderController::class, 'changeStatus'])->name('changeStatus');

        Route::post('orderConfirm', [OrderController::class, 'orderConfirm'])->name('orderConfirm');

        Route::post('orderCancel', [OrderController::class, 'orderCancel'])->name('orderCancel');
    });

    Route::get('saleInfo', [OrderController::class, 'saleInfo'])->name('saleInfo');
});
