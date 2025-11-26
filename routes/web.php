<?php

use App\Http\Controllers\authManager;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\taskManager;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('task/add', [taskManager::class, 'addTasks'])->name("task.add");
    Route::post('task/add', [taskManager::class, 'addTaskPost'])->name("add.task.post");
    Route::get('/', [taskManager::class, 'listTasks'])->name('home');



});

Route::get('/login', [authManager::class, 'login'])->name('login');
Route::post('/login', [authManager::class, 'loginPost'])->name('login.post');

Route::get('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/register', [RegisterController::class, 'registerPost'])->name('register.post');

Route::get('task/status/{id}', [taskManager::class, 'updateTaskStatus'])->name('task.status.update');



