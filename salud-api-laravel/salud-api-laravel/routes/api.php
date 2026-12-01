<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\PatientController;
use Illuminate\Support\Facades\Route;

// Rutas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rutas privadas (requieren token válido sin sesiones)
Route::middleware('auth.token')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Rutas de Paciente
    Route::prefix('patient')->group(function () {
        Route::get('/me', [PatientController::class, 'me']);
        Route::match(['put', 'patch'], '/biometrics', [PatientController::class, 'updateBiometrics']);
    });

    // Rutas de Médico (requieren token válido + rol medico)
    Route::middleware('role:medico')->prefix('doctor')->group(function () {
        Route::get('/patients', [DoctorController::class, 'listPatients']);
        Route::get('/patients/{id}', [DoctorController::class, 'showPatient']);
        Route::post('/patients/{id}/records', [DoctorController::class, 'addMedicalRecord']);
        Route::match(['put', 'patch'], '/patients/{id}/allergies', [DoctorController::class, 'updateAllergies']);
    });
});
