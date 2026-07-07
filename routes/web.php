<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;


Route::get('/', [EmployeeController::class, 'index'])->name('crud.index');

Route::get('employees/add', [EmployeeController::class, 'add'])->name('crud.add');
Route::post('employees/insert', [EmployeeController::class, 'insert'])->name('employees.insert');
Route::get('employees/edit/{id}', [EmployeeController::class, 'edit'])->name('employees.edit');
Route::post('/employees/update/{id}', [EmployeeController::class, 'update'])->name('employees.update');
Route::delete('employees/delete/{id}', [EmployeeController::class, 'delete'])->name('employees.delete');

// for chart

Route::get('chart',[ EmployeeController::class , 'employeeChart']);