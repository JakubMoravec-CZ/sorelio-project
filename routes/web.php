<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskUserController;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');


//Route::get('/users', [TaskUserController::class, 'index'])->name('users.index');
//Route::get('/users/create', [TaskUserController::class, 'create'])->name('users.create');
//Route::get('/users/{user}/edit', [TaskUserController::class, 'edit'])->name('users.edit');
//Route::put('/users/{user}', [TaskUserController::class, 'update'])->name('users.update');
//Route::get('/users/{user}', [TaskUserController::class, 'show'])->name('users.show');
//Route::post('/users', [TaskUserController::class, 'store'])->name('users.store');
//Route::delete('/users/{user}', [TaskUserController::class, 'delete'])->name('users.delete');

Route::resource('users', TaskUserController::class)->only(['index', 'create', 'edit', 'update', 'show', 'delete', 'store']);


//Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
//Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
//Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
//Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
//Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
//Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::delete('/tasks/{task}', [TaskController::class, 'delete'])->name('tasks.delete');

Route::resource('tasks', TaskController::class)->only(['index', 'create', 'edit', 'update', 'show', 'delete', 'store']);