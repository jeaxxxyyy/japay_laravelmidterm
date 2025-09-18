<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

route::resources('Orders', OrdersController::class)->only(['index']);
route::resources('Categories', CategoriesController::class)->only(['index']);
route::resources('Products', ProductsController::class)->only(['index']);
