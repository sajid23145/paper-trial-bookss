<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [BookController::class, 'index'])
    ->name('books.index');
    // Shopping Cart Routes
Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/cart/add/{book}', [CartController::class, 'add'])
    ->name('cart.add');

Route::patch('/cart/update/{book}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/cart/remove/{book}', [CartController::class, 'remove'])
    ->name('cart.remove');

Route::delete('/cart/clear', [CartController::class, 'clear'])
    ->name('cart.clear');

    Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout.index');

Route::post('/checkout', [CheckoutController::class, 'placeOrder'])
    ->name('checkout.place');

Route::get('/order-confirmation/{order}', [CheckoutController::class, 'confirmation'])
    ->name('checkout.confirmation');
