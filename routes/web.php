<?php

declare(strict_types=1);

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/employees')->name('home');

Route::resource('employees', EmployeeController::class);
Route::resource('departments', DepartmentController::class);
