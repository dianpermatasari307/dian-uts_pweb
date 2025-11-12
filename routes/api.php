<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TodoController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/**
 * Todo API Routes
 */
Route::apiResource('todos', TodoController::class);
Route::apiResource('students', StudentController::class);
// simple registration endpoint
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);