<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Categories extends Model
{
    use HasFactory;
    protected $fillabel = ['id', 'category_name', 'description'];
        
    public function products()
    {
        return $this->belongsTo(products::class);
    }
}
