<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\HealthProfessionalController;
use App\Http\Controllers\Api\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/services', [ServiceController::class, 'index']);
Route::get('/health-professionals', [HealthProfessionalController::class, 'index']);
Route::get('/appointments', [AppointmentController::class, 'index']);
Route::post('/appointments', [AppointmentController::class, 'store']);
