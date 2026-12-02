<?php

use App\Http\Controllers\homeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [homeController::class, 'index']);
// user resource route
Route::get('/user', [UserController::class, 'index']);