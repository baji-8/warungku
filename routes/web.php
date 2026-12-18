<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PriceHistoryController;
use App\Http\Controllers\PriceController;
use App\Http\Controllers\QuickAddController;
use App\Http\Controllers\ProductSearchController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::get('/price-histories', [PriceHistoryController::class, 'index'])
    ->name('price-histories.index');
    Route::get('/prices', [PriceController::class, 'index'])
    ->name('prices.index');
    Route::patch('/prices/{product}', [PriceController::class, 'update'])
    ->name('prices.update');
    Route::get('/quick-add', [QuickAddController::class, 'index'])
    ->name('quick-add.index');
    Route::post('/quick-add/parse', [QuickAddController::class, 'parse'])
    ->name('quick-add.parse');
    Route::post('/quick-add/update-price', [QuickAddController::class, 'updatePrice'])
    ->name('quick-add.update-price');
    Route::get('/product-search', [ProductSearchController::class, 'index'])
    ->name('product-search.index');
});

require __DIR__.'/auth.php';
