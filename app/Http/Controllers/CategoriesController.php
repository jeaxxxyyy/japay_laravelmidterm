<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    public function index(){
        $categories = categories::with('products')->get();
        $categories = categories::with('orders')->get();

        return view('categories.index', compact('categories'));

    }
}
