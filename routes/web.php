<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('book', [\App\Http\Controllers\BookController::class, 'store'])->name('book.store');
