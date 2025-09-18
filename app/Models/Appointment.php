<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Appointment extends Model
{
    use HasFactory;
    protected $fillabel = ['id', 'patient_id', 'doctor_id', 'appointment_date'];
        
    public function doctors()
    {
        return $this->belongsTo(doctors::class);
    }
}
