<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;

Route::get('/', [BookController::class, 'index'])->name('books.index');
Route::get('/book', [BookController::class, 'index'])->name('book.index');
Route::get('/book/create', [BookController::class, 'create'])->name('book.create');
Route::post('/book', [BookController::class, 'store'])->name('book.store');
Route::get('/book/{book}', [BookController::class, 'show'])->name('book.show');
Route::get('/search', [BookController::class, 'search'])->name('book.search');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');



