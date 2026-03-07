<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\Api\v1\Admin\CustomerController;
use App\Http\Controllers\Api\v1\Admin\RoleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Version 1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // Public Routes (Authentication)
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Protected Routes (Login thakte hobe)
    Route::middleware('auth:sanctum')->group(function () {

        // User Profile & Logout
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::post('/logout', [AuthController::class, 'logout']);

        // Admin Specific Routes (Prefix 'admin' thakbe)
        Route::prefix('admin')->group(function () {

            // Customer Management
            Route::get('/customers', [CustomerController::class, 'index']);
            Route::get('/customers/{user}', [CustomerController::class, 'show']);
            Route::put('/customers/{user}/status', [CustomerController::class, 'update']);
            Route::delete('/customers/{user}', [CustomerController::class, 'destroy']);

            // Role & Permission Management
            Route::apiResource('roles', RoleController::class);
        });
    });
});
