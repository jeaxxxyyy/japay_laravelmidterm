<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

route::resources('doctors', DoctorsController::class)->only(['index'])
route::resources('patients', PatientsController::class)->only(['index'])
route::resources('appointmens', AppointmentsController::class)->only(['index'])
