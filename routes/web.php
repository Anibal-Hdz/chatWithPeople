<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;

Route::get('/', function () {
    return view('welcome');
});

//Login Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);


//Chat Routes
Route::get('/chat', [ChatController::class, 'index'])->name('chat')->middleware('auth');
Route::post('/message', [ChatController::class, 'store'])->middleware('auth');
