<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers;
use App\Http\Controllers\Api\AuthController;
use App\Models\Attendance;
use App\Models\User;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\PositionController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\EmployeeProfileController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\LeaveRequestController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/users', [UserController::class, 'index']);
Route::post('/users', [UserController::class, 'store']);
Route::get('/users/{id}', [UserController::class, 'show']);
Route::put('/users/{id}', [UserController::class, 'update']);
Route::delete('/users/{id}', [UserController::class, 'destroy']);


Route::middleware(['auth:sanctum'])->group(function () {
    Route::middleware('role:admin,hr')->group(function () {
        Route::get('/departments', [DepartmentController::class, 'index']);
        Route::get('/departments/{department}', [DepartmentController::class, 'show']);
        Route::post('/departments', [DepartmentController::class, 'store']);
        Route::put('/departments/{department}', [DepartmentController::class, 'update']);
    });
    Route::middleware('role:admin')->group(function () {
        Route::delete('/departments/{department}', [DepartmentController::class, 'destroy']);
    });

});

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/positions', [PositionController::class, 'index']);
    Route::get('/positions/{id}', [PositionController::class, 'show']);
    Route::middleware('role:admin')->group(function () {
        Route::post('/positions', [PositionController::class, 'store']);
        Route::put('/positions/{id}', [PositionController::class, 'update']);
        Route::delete('/positions/{id}', [PositionController::class, 'destroy']);
    });

});
Route::middleware(['auth:sanctum'])->group(function () {
    Route::middleware(['role:admin,hr'])->group(function () {
        Route::get('/employees', [EmployeeController::class, 'index']);
        Route::post('/employees', [EmployeeController::class, 'store']);
        Route::get('/employees/{id}', [EmployeeController::class, 'show']);
        Route::put('/employees/{id}', [EmployeeController::class, 'update']);
    });
    Route::middleware(['role:admin'])->group(function () {
        Route::delete('/employees/{id}', [EmployeeController::class, 'destroy']);
    });

});
Route::middleware(['auth:sanctum'])->group(function () {
    Route::middleware(['role:admin,hr'])->group(function () {
        Route::get('/employee-profiles', [EmployeeProfileController::class, 'index']);
        Route::post('/employee-profiles', [EmployeeProfileController::class, 'store']);
        Route::get('/employee-profiles/{id}', [EmployeeProfileController::class, 'show']);
        Route::put('/employee-profiles/{id}', [EmployeeProfileController::class, 'update']);
    });
    Route::middleware(['role:admin'])->group(function () {
        Route::delete('/employee-profiles/{id}', [EmployeeProfileController::class, 'destroy']);
    });
    Route::middleware(['role:employee'])->group(function () {
        Route::get('/my-profile', [EmployeeProfileController::class, 'myProfile']);
        Route::put('/my-profile', [EmployeeProfileController::class, 'updateMyProfile']);
    });

});

Route::middleware('auth:sanctum')->group(function () {
    Route::middleware('role:admin,hr')->group(function () {
        Route::get('/attendances', [AttendanceController::class, 'index']);
        Route::post('/attendances', [AttendanceController::class, 'store']);
        Route::put('/attendances/{attendance}', [AttendanceController::class, 'update']);
        Route::delete('/attendances/{attendance}', [AttendanceController::class, 'destroy']);
    });
    Route::middleware('role:employee')->group(function () {
        Route::post('/attendances/check-in', [AttendanceController::class, 'checkIn']);
        Route::post('/attendances/check-out', [AttendanceController::class, 'checkOut']);
        Route::get('/my-attendances', [AttendanceController::class, 'myAttendances']);
    });

});
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/leave-requests', [LeaveRequestController::class, 'store']);
    Route::get('/leave-requests', [LeaveRequestController::class, 'index']);
    Route::get('/leave-requests/{id}', [LeaveRequestController::class, 'show']);
    Route::middleware('role:admin,hr')->group(function () {
        Route::put('/leave-requests/{id}', [LeaveRequestController::class, 'update']);
    });
    Route::middleware('role:admin')->group(function () {
        Route::delete('/leave-requests/{id}', [LeaveRequestController::class, 'destroy']);
    });
});



  