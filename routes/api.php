<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuestJobController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\BusinessJobController;

Route::get('/test-connection', function () {
    return response()->json(['message' => 'API routes are working!']);
});

Route::post('/login', [AuthController::class, 'login']);

Route::get('/jobs', [GuestJobController::class, 'index']);
Route::get('/jobs/search', [GuestJobController::class, 'search']);
Route::get('/jobs/{id}', [GuestJobController::class, 'show']);
Route::post('/jobs/{id}/apply', [ApplicationController::class, 'apply']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/business/jobs', [BusinessJobController::class, 'index']);
    Route::post('/create/business/jobs', [BusinessJobController::class, 'store']);
    Route::put('/update/business/jobs/{id}', [BusinessJobController::class, 'update']);
    Route::delete('/business/jobs/{id}', [BusinessJobController::class, 'destroy']);
});
