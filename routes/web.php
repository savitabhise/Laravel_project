<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LocationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('companies', CompanyController::class);
Route::resource('employees', EmployeeController::class);

Route::get('locations/countries', [LocationController::class,'countries']);
Route::get('locations/states',    [LocationController::class,'states']);
Route::get('locations/cities',    [LocationController::class,'cities']);