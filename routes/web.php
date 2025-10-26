<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/tasks', [TaskController::class, 'index']);
Route::post('/tasks', [TaskController::class, 'store']);
Route::post('/tasks/{id}/complete', [TaskController::class, 'complete']);
Route::post('/tasks/{id}/restore', [TaskController::class, 'restore']);
Route::put('/tasks/{id}', [TaskController::class, 'update']);
Route::delete('/tasks/{id}', [TaskController::class, 'delete']);
Route::post('/tasks/{id}/status', [TaskController::class, 'updateStatus']);
Route::post('/tasks/{id}/priority', [TaskController::class, 'updatePriority']);
