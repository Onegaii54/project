<?php

use Illuminate\Support\Facades\Route;

Route::get('/testing', function () { return view('testing');});
Route::get('/welcome', function () { return view('welcome');});
Route::get('/{any}', function () { return view('welcome');})->where('any', '.*');

Route::resource('employees', App\Http\Controllers\EmployeeController::class);
