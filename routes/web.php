<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;

Route::get('/', [BookController::class, 'index'])->name('home');
Route::resource('books', BookController::class)->except(['index']);
Route::resource('categories', CategoryController::class)->except(['show']);
