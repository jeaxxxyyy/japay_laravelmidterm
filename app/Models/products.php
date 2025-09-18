<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Products extends Model
{
    use HasFactory;
    protected $fillabel = ['id', 'product_name', 'price', 'categories_id'];
        
    public function Orders()
    {
        return $this->belongsTo(Orders::class);
    }
}
