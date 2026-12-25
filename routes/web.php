<?php

use App\Http\Controllers\Admin\BookManagementController;
use App\Http\Controllers\Admin\CategoryManagementController;
use App\Http\Controllers\Admin\OrderManagementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\TrackOrderController;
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

    Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

    Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'role:admin,staff'])
  ->name('admin.dashboard');

  Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/staff', [StaffController::class, 'index'])
            ->name('staff.index');

        Route::get('/staff/create', [StaffController::class, 'create'])
            ->name('staff.create');

        Route::post('/staff', [StaffController::class, 'store'])
            ->name('staff.store');


    });

    Route::middleware(['auth', 'role:admin,staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/books', [BookManagementController::class, 'index'])->name('books.index');
    Route::get('/books/create', [BookManagementController::class, 'create'])->name('books.create');
    Route::post('/books', [BookManagementController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [BookManagementController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BookManagementController::class, 'update'])->name('books.update');
    Route::patch('/books/{book}/toggle-status',
    [BookManagementController::class, 'toggleStatus']
)->name('books.toggle-status');
// Order Management Routes
Route::get('/orders', [OrderManagementController::class, 'index'])
    ->name('orders.index');

Route::get('/orders/{order}', [OrderManagementController::class, 'show'])
    ->name('orders.show');

Route::patch('/orders/{order}/status', [OrderManagementController::class, 'updateStatus'])
    ->name('orders.update-status');
});

Route::delete('/admin/books/{book}', [BookManagementController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.books.destroy');
    Route::middleware(['auth', 'role:admin,staff'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/categories', [CategoryManagementController::class, 'index'])
            ->name('categories.index');

        Route::get('/categories/create', [CategoryManagementController::class, 'create'])
            ->name('categories.create');

        Route::post('/categories', [CategoryManagementController::class, 'store'])
            ->name('categories.store');

        Route::get('/categories/{category}/edit', [CategoryManagementController::class, 'edit'])
            ->name('categories.edit');

        Route::put('/categories/{category}', [CategoryManagementController::class, 'update'])
            ->name('categories.update');
    });

Route::delete('/admin/categories/{category}', [CategoryManagementController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.categories.destroy');

Route::get('/track-order', [TrackOrderController::class, 'index'])
    ->name('orders.track');

Route::post('/track-order', [TrackOrderController::class, 'track'])
    ->name('orders.track.search');
