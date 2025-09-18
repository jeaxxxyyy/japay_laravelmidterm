<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrdersController extends Controller
{
    public function index(){
        $orders = orders::with('categories')->get();
        $orders = orders::with('products')->get();

        return view('orders.index', compact('students'));
    }
}
