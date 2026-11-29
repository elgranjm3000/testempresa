<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;

Route::resource('books', BookController::class)->except(['show']);
Route::resource('categories', CategoryController::class)->only(['index', 'store', 'destroy']);

// El home redirige al listado de libros.
Route::get('/', fn () => redirect()->route('books.index'))->name('home');