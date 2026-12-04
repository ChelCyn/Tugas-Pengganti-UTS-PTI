<?php
use App\Http\Controllers\{CustomerController, DashboardController, GameController, OrderController, ProductController};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes(['register' => false]);   // login & logout dari laravel/ui

Route::get('/', fn () => redirect()->route('home'));

Route::middleware('auth')->group(function () {
    Route::get('/home', DashboardController::class)->name('home');

    // Semua user yang login
    Route::resource('customers', CustomerController::class)->except('show');
    Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'update', 'destroy']);
    Route::resource('games', GameController::class)->only('index');
    Route::resource('products', ProductController::class)->only('index');

    // Khusus admin (Gate "admin")
    Route::middleware('can:admin')->group(function () {
        Route::resource('games', GameController::class)->except(['index', 'show']);
        Route::resource('products', ProductController::class)->except(['index', 'show']);
    });
});
