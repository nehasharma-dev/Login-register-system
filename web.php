<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Models\Product;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/home', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');

Route::get('/dashboard', [ProductController::class, 'dashboard1'])->name('dashboard1');

Route::get('/shop', function () {
    $products = Product::all();   // Fetch products from DB
    return view('Shop', compact('products'));
});

Route::get('/shop',[ProductController::class,'shop'])->name('shop');

Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');

Route::put('/product/update/{id}',[ProductController::class,'update'])->name('product.update');

Route::delete('/product/delete/{id}',[ProductController::class,'delete'])->name('product.delete');

Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

