<?php

use Illuminate\Support\Facades\Route;

Route::get('/testing', function () { return view('testing');});
Route::get('/welcome', function () { return view('welcome');});
Route::get('/home', function () { return view('home');})->where('any', '.*');


Route::resource('employees', App\Http\Controllers\EmployeeController::class);
