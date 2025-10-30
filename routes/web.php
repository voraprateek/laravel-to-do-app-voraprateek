<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TaskController::class, 'index']);
Route::post('/add', [TaskController::class, 'addTask']);
Route::patch('/mark-as-done/{taskId}', [TaskController::class, 'markAsDone']);
Route::put('/update/{taskId}', [TaskController::class, 'updateTask']);