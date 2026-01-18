<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\VersionController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'indexLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

    Route::get('/sign', [LoginController::class, 'indexSign'])->name('sign');
    Route::post('/sign', [LoginController::class, 'sign'])->name('sign.submit');
});

Route::post('/logout', [LoginController::class,'logout'])
->name('logout');

Route::get('/home', [HomeController::class, 'index'])
->name('home')->middleware('auth');

Route::get('/task', [TaskController::class, 'index'])
->name('task')->middleware('auth');
Route::post('/task/add', [TaskController::class, 'add'])
->name('add-task')->middleware('auth');
Route::get('/task/{id}', [TaskController::class, 'view'])
->name('view-task')->middleware('auth');


Route::get('/task/{task}/version', [VersionController::class, 'index'])
->name('version')->middleware('auth');
Route::post('/task/{task}/version', [VersionController::class, 'add'])
->name('add-version')->middleware('auth');


