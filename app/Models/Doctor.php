<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Doctor extends Model
{
    use HasFactory;
    protected $fillabel = ['id', 'name', 'specialization'];
        
    public function patients()
    {
        return $this->hasMany(Patients::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointments::class);
    }
}
