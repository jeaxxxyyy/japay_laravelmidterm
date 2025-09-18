<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function index(){
        $products = products::with('categories')->get();
        $products = products::with('orders')->get();

        return view('products.index', compact('products'));

    }
}
