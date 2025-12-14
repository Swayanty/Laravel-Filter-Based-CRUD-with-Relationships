<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'index'])->name('product.front');

// CATEGORY ROUTES
Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create');
Route::post('/category/store', [CategoryController::class, 'store'])->name('category.store');
Route::get('/category/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
Route::put('/category/update/{id}', [CategoryController::class, 'update'])->name('category.update');
Route::get('/category/delete/{id}', [CategoryController::class, 'destroy'])->name('category.delete');

// Route::get('/category/restore/{id}', [ProductController::class, 'restore'])->name('product.restore');


// Show form to add product for a category
Route::get('/category/{id}/products/create', [ProductController::class, 'createForCategory'])
    ->name('category.product.create');

// Store product for a category
Route::post('/category/{id}/products/store', [ProductController::class, 'storeForCategory'])
    ->name('category.product.store');

// Edit product
Route::get('/product/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');

// Update product
Route::put('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');

// Delete product (if not already)
Route::delete('/product/delete/{id}', [ProductController::class, 'destroy'])->name('product.delete');
