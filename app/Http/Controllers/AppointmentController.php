<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(){
        $appointments = appointments::with('patients')->get();
        $appointments = appointments::with('doctors')->get();

        return view('appointments.index', compact('appointments'));

    }
}
