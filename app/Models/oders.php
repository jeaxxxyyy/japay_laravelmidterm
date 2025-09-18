<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Orders extends Model
{
    use HasFactory;
    protected $fillabel = ['id', 'order_date', 'product_id', 'quantity'];
        
    public function Categories()
    {
        return $this->hasMany(Categories::class);
    }

    public function Products()
    {
        return $this->hasMany(Products::class);
    }
}
