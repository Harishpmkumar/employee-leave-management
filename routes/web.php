<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LeaveTypeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('employees', EmployeeController::class);

    Route::resource('leave-types', LeaveTypeController::class)
        ->parameters([
            'leave-types' => 'leaveType',
        ]);

    Route::middleware('auth')->group(function () {

        Route::resource('leave-requests', LeaveRequestController::class)
            ->only([
                'index',
                'create',
                'store',
                'show',
                'edit',
                'update',
                'destroy',
            ]);

        Route::post(
            'leave-requests/{leaveRequest}/approve',
            [LeaveRequestController::class, 'approve']
        )->name('leave-requests.approve');

        Route::post(
            'leave-requests/{leaveRequest}/reject',
            [LeaveRequestController::class, 'reject']
        )->name('leave-requests.reject');
    });
});

require __DIR__ . '/auth.php';
