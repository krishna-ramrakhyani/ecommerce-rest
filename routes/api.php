<?php

use App\Http\Controllers\Category\CategoriesController;
use App\Http\Controllers\User\UsersController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::resource('buyers', \App\Http\Controllers\Buyer\BuyersController::class, ['only'=>['index', 'show']]);

Route::resource('sellers', \App\Http\Controllers\Seller\SellersController::class, ['only'=>['index', 'show']]);

Route::resource('users', UsersController::class, ['except'=>['create', 'edit']]);

Route::resource('categories', CategoriesController::class, ['except'=>['create', 'edit']]);

Route::resource('transactions', \App\Http\Controllers\Transaction\TransactionsController::class, ['only'=>['index', 'show']]);

Route::resource('products', \App\Http\Controllers\Product\ProductsController::class, ['only'=>['index', 'show']]);
