<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController; // Thêm dòng này

Route::get('/', function () {
    return view('welcome');
});

// Định nghĩa route cho trang sản phẩm
Route::get('/products', [ProductController::class, 'index']) ;
