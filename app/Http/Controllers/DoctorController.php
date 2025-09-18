<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(){
        $doctors = doctors::with('patients')->get();
        $doctors = doctors::with('appointments')->get();

        return view('doctors.index', compact('students'));
    }
}
