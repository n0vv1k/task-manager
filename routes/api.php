<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\BoardController;
use App\Http\Controllers\Api\TaskController;


Route::post('auth/register', [AuthController::class, 'register']);
Route::post('auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::post('auth/logout', [AuthController::class, 'logout']);

    Route::scopeBindings()->group(function () {
        Route::apiResource('projects', ProjectController::class);
        Route::apiResource('projects.boards', BoardController::class)->shallow();
        Route::apiResource('boards.tasks', TaskController::class)->shallow();
    });
});

