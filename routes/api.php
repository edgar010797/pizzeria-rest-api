<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\User\CartController;
use App\Http\Controllers\Api\V1\User\OrdersController;
use App\Http\Controllers\Api\V1\User\ProductsController;
use App\Http\Controllers\Api\V1\User\CategoriesController;
use App\Http\Controllers\Api\V1\Admin\AdminOrdersController;
use App\Http\Controllers\Api\V1\Admin\AdminProductsController;
use App\Http\Controllers\Api\V1\Admin\AdminDiscountsController;
use App\Http\Controllers\Api\V1\Admin\AdminAttributesController;
use App\Http\Controllers\Api\V1\Admin\AdminCategoriesController;
use App\Http\Controllers\Api\V1\Admin\AdminAttributeGroupsController;


Route::prefix('v1')->name('v1.')->group(function () {
    Route::apiResource('products', ProductsController::class)->only(['index', 'show']);

    Route::apiResource('categories', CategoriesController::class)->only(['index', 'show']);

    Route::middleware(['throttle:api'])->group(function () {
        Route::post('auth/register', [AuthController::class, 'register'])->name('auth.register');
        Route::post('auth/login', [AuthController::class, 'login'])->name('auth.login');
    });

    Route::middleware(['jwt'])->group(function () {
        Route::get('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

        Route::apiResource('orders', OrdersController::class)->only(['index', 'show']);
        Route::apiResource('cart', CartController::class)->except(['show']);
    });

    Route::middleware(['throttle:api', 'jwt'])->group(function () {
        Route::apiResource('orders', OrdersController::class)->only(['store']);
    });

    Route::prefix('admin')->middleware(['throttle:api', 'role'])->name('admin.')->group(function () {
        Route::post('auth/login', [AuthController::class, 'login'])->name('auth.login');
    });

    Route::prefix('admin')->middleware(['throttle:api', 'jwt', 'role'])->name('admin.')->group(function () {
        Route::get('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

        Route::apiResource('attribute_groups', AdminAttributeGroupsController::class);
        Route::apiResource('attributes', AdminAttributesController::class);
        Route::apiResource('discounts', AdminDiscountsController::class);
        Route::apiResource('products', AdminProductsController::class);
        Route::apiResource('categories', AdminCategoriesController::class);
        Route::apiResource('orders', AdminOrdersController::class)->except(['store']);
    });
});
