<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\DoctorSlotController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\UserProfileController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/home', [HomeController::class, 'index']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Auth required
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [UserProfileController::class, 'show']);
    Route::patch('/user', [UserProfileController::class, 'update']);
    Route::get('/profile', [UserProfileController::class, 'show']);
    Route::patch('/profile', [UserProfileController::class, 'update']);

    Route::get('/doctors', [DoctorController::class, 'index']);
    Route::get('/doctors/{doctor}/slots', DoctorSlotController::class);

    Route::get('/appointments', [AppointmentController::class, 'index']);
    Route::post('/appointments', [AppointmentController::class, 'store']);

    // Route::get('/appointments/{appointment}', [AppointmentController::class, 'show']);
    // Route::patch('/appointments/{appointment}', [AppointmentController::class, 'update']);
    // Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
