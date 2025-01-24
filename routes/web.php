<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class,'homepage'])->name('home');
Route::get('/products', [PublicController::class,'products'])->name('products');
Route::get('/products/detail/{name}', [PublicController::class,'detail'])->name('detail');
