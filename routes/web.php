<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskUserController;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');


Route::delete('/users/{user}', [TaskUserController::class, 'delete'])->name('users.delete');
Route::resource('users', TaskUserController::class)->only(['index', 'create', 'edit', 'update', 'show', 'store']);


Route::delete('/tasks/{task}', [TaskController::class, 'delete'])->name('tasks.delete');
Route::resource('tasks', TaskController::class)->only(['index', 'create', 'edit', 'update', 'show', 'store']);