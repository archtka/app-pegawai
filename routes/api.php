<?php

use App\Http\Controllers\Api\AttendanceApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\DepartmentApiController;
use App\Http\Controllers\Api\EmployeeApiController;
use App\Http\Controllers\Api\PositionApiController;
use App\Http\Controllers\Api\SalaryApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthApiController::class, 'login'])->name('api.v1.login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthApiController::class, 'me'])->name('api.v1.me');
        Route::post('/logout', [AuthApiController::class, 'logout'])->name('api.v1.logout');

        Route::apiResource('employees', EmployeeApiController::class)->names('api.v1.employees');
        Route::apiResource('departments', DepartmentApiController::class)->names('api.v1.departments');
        Route::apiResource('positions', PositionApiController::class)->names('api.v1.positions');
        Route::apiResource('attendances', AttendanceApiController::class)->names('api.v1.attendances');
        Route::apiResource('salaries', SalaryApiController::class)->names('api.v1.salaries');
    });
});
