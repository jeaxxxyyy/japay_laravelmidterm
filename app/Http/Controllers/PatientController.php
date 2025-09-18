<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(){
        $patients = patients::with('appointments')->get();
        $patients = patients::with('doctors')->get();

        return view('patients.index', compact('patients'));

    }
}
