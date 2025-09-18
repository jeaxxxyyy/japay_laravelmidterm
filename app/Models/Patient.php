<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Patient extends Model
{
    use HasFactory;
    protected $fillabel = ['id', 'name', 'age', 'doctor_id'];
        
    public function doctors()
    {
        return $this->belongsTo(doctors::class);
    }
}
