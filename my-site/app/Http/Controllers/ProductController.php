<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Phương thức này sẽ xử lý logic cho route '/products'
    public function index()
    {
        // Hiện tại chỉ trả về view
        return view('products.index');
    }
}
