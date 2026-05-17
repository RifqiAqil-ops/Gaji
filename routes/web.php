<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\BonusController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SalaryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Employees
Route::prefix('employees')->name('employees.')->group(function () {
    Route::get('/', [EmployeeController::class, 'index'])->name('index');
    Route::get('/data', [EmployeeController::class, 'getData'])->name('data');
    Route::get('/meta/departments', [EmployeeController::class, 'getDepartments'])->name('departments'); // harus sebelum /{employee}
    Route::post('/', [EmployeeController::class, 'store'])->name('store');
    Route::get('/{employee}', [EmployeeController::class, 'show'])->name('show');
    Route::put('/{employee}', [EmployeeController::class, 'update'])->name('update');
    Route::delete('/{employee}', [EmployeeController::class, 'destroy'])->name('destroy');
});

// Attendances
Route::prefix('attendances')->name('attendances.')->group(function () {
    Route::get('/', [AttendanceController::class, 'index'])->name('index');
    Route::get('/data', [AttendanceController::class, 'getData'])->name('data');
    Route::post('/', [AttendanceController::class, 'store'])->name('store');
    Route::post('/bulk', [AttendanceController::class, 'bulkStore'])->name('bulk');
    Route::get('/summary', [AttendanceController::class, 'getSummary'])->name('summary');
    Route::get('/{attendance}', [AttendanceController::class, 'show'])->name('show');
    Route::put('/{attendance}', [AttendanceController::class, 'update'])->name('update');
    Route::delete('/{attendance}', [AttendanceController::class, 'destroy'])->name('destroy');
});

// Bonuses
Route::prefix('bonuses')->name('bonuses.')->group(function () {
    Route::get('/', [BonusController::class, 'index'])->name('index');
    Route::get('/data', [BonusController::class, 'getData'])->name('data');
    Route::post('/', [BonusController::class, 'store'])->name('store');
    Route::get('/types', [BonusController::class, 'getBonusTypes'])->name('types');
    Route::get('/{bonus}', [BonusController::class, 'show'])->name('show');
    Route::put('/{bonus}', [BonusController::class, 'update'])->name('update');
    Route::delete('/{bonus}', [BonusController::class, 'destroy'])->name('destroy');
});

// Salaries
Route::prefix('salaries')->name('salaries.')->group(function () {
    Route::get('/', [SalaryController::class, 'index'])->name('index');
    Route::get('/data', [SalaryController::class, 'getData'])->name('data');
    Route::post('/calculate', [SalaryController::class, 'calculate'])->name('calculate');
    Route::post('/calculate-single', [SalaryController::class, 'calculateSingle'])->name('calculate-single');
    Route::post('/finalize', [SalaryController::class, 'finalize'])->name('finalize');
    Route::get('/{salary}', [SalaryController::class, 'show'])->name('show');
    Route::get('/{salary}/slip', [SalaryController::class, 'getSlip'])->name('slip');
});

// Reports
Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('index');
    Route::get('/salary', [ReportController::class, 'salaryReport'])->name('salary');
    Route::get('/attendance', [ReportController::class, 'attendanceReport'])->name('attendance');
    Route::get('/bonus', [ReportController::class, 'bonusReport'])->name('bonus');
    Route::get('/department', [ReportController::class, 'departmentStats'])->name('department');
});
