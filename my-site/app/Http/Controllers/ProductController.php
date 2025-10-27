<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
class ProductController extends Controller
{
    // Phương thức này sẽ xử lý logic cho route '/products'
    public function index()
    {
        $products = Product::all();
        // Hiện tại chỉ trả về view
        return view('products.index', compact('products'));
    }
}
