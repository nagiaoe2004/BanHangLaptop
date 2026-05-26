<?php

use App\Http\Controllers\Api\PostApiController;
use App\Http\Controllers\Api\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductApiController::class, 'index']);
Route::get('/posts', [PostApiController::class, 'index']);
