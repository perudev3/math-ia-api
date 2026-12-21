<?php
use Illuminate\\Support\\Facades\\Route;
use App\\Http\\Controllers\\AuthController;
use App\\Http\\Controllers\\ProfileController;
use App\\Http\\Controllers\\DashboardController;
use App\\Http\\Controllers\\ExerciseController;
use App\\Http\\Controllers\\ChatController;

Route::prefix('v1')->group(function () {
    Route::post('/auth/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:8,1');
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/me', [ProfileController::class, 'show']);
        Route::patch('/me', [ProfileController::class, 'update']);
        Route::get('/dashboard', [DashboardController::class, 'show']);
        Route::get('/progress', [DashboardController::class, 'progress']);
        Route::post('/exercises', [ExerciseController::class, 'store'])->middleware('throttle:30,1');
        Route::post('/exercises/{exercise}/answer', [ExerciseController::class, 'answer'])->middleware('throttle:60,1');
        Route::post('/chat/conversations', [ChatController::class, 'create']);
        Route::get('/chat/conversations', [ChatController::class, 'index']);
        Route::get('/chat/conversations/{conversation}/messages', [ChatController::class, 'messages']);
        Route::post('/chat/conversations/{conversation}/messages', [ChatController::class, 'send'])->middleware('throttle:12,1');
    });
});
