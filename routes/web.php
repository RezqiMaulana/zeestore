<?php

use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\BannerController;

use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index']);

Route::middleware('auth')->group(function () {

    Route::get('/order', [OrderController::class, 'create']);

    Route::post('/order', [OrderController::class, 'store']);

});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/register', [AuthController::class, 'register']);

Route::post('/register', [AuthController::class, 'registerPost']);

Route::get('/login', [AuthController::class, 'login']);

Route::post('/login', [AuthController::class, 'loginPost']);

Route::post('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/', [AdminController::class, 'dashboard']);

    /*
    |--------------------------------------------------------------------------
    | USERS
    |--------------------------------------------------------------------------
    */

    Route::get('users', [UserController::class, 'index']);

    Route::delete('users/{id}', [UserController::class, 'destroy']);

    Route::put('users/{id}/role', [UserController::class, 'updateRole']);

    /*
    |--------------------------------------------------------------------------
    | PRODUCTS
    |--------------------------------------------------------------------------
    */

    Route::resource('products', ProductController::class);

    /*
    |--------------------------------------------------------------------------
    | TESTIMONIALS
    |--------------------------------------------------------------------------
    */

    Route::resource('testimonials', TestimonialController::class);

    /*
    |--------------------------------------------------------------------------
    | BANNERS
    |--------------------------------------------------------------------------
    */

    Route::resource('banners', BannerController::class);

    /*
    |--------------------------------------------------------------------------
    | ORDERS
    |--------------------------------------------------------------------------
    */

    Route::get('orders', [AdminOrderController::class, 'index']);

    Route::get('orders/{id}/edit', [AdminOrderController::class, 'edit']);

    Route::put('orders/{id}', [AdminOrderController::class, 'update']);

    Route::delete('orders/{id}', [AdminOrderController::class, 'destroy']);

});