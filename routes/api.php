<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RoomStatusController;
use Illuminate\Support\Facades\Route;

// Publik
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/rooms/status', [RoomStatusController::class, 'index']);
    Route::get('/buildings', [RoomStatusController::class, 'buildings']);
    Route::get('/jam-padat', [RoomStatusController::class, 'jamPadat']);
});

// Login dibatasi lebih ketat (anti tebak password)
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

// Butuh token
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::patch('/me/preferences', [AuthController::class, 'updatePreferences']);
    Route::get('/me/rooms', [RoomStatusController::class, 'mine']);
    Route::post('/logout', [AuthController::class, 'logout']);
});