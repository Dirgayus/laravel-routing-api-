<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\ProductController as ApiProductController;
use App\Http\Controllers\Api\TransactionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Di sini tempat mendaftarkan route API untuk aplikasi. Route-file ini
| biasanya dimuat oleh RouteServiceProvider ke dalam grup yang diberi
| middleware "api".
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

// Contoh route API sederhana untuk modul praktikum
Route::get('/ping', function () {
    return response()->json(['pong' => true]);
});

Route::get('/customers/search', [CustomerController::class, 'search']);

// Praktikum 4: customers (CRUD via controller)
Route::apiResource('customers', CustomerController::class);

// Praktikum 6/7: gunakan ProductController untuk /products
Route::get('/products', [ApiProductController::class, 'index']);
Route::get('/products/max-price', [ApiProductController::class, 'maxPrice']);
Route::get('/products/min-stock', [ApiProductController::class, 'minStock']);

Route::get('/transactions/customer/{name}', [TransactionController::class, 'byCustomer']);

// Resource routes untuk User (CRUD) — sesuai modul praktikum
Route::apiResource('users', UserController::class);

