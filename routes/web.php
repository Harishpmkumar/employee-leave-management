<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDashboardController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Auth;

Route::get('/', function () {

    if (!Auth::check()) {
        return redirect()->route('login');
    }

    if (Auth::user()->isAdmin()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('employee.dashboard');
});


Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */

    Route::middleware('admin')->group(function () {

        /*
        | Dashboard
        */

        Route::get(
            '/dashboard',
            [DashboardController::class, 'index']
        )->name('dashboard');


        /*
        | Employees
        |
        | Only administrators can manage employees.
        */

        Route::resource('employees', EmployeeController::class);


        /*
        | Leave Types
        |
        | Only administrators can manage leave types.
        */

        Route::resource('leave-types', LeaveTypeController::class)
            ->parameters([
                'leave-types' => 'leaveType',
            ]);
    });


    /*
    |--------------------------------------------------------------------------
    | Profile Routes
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');

    Route::patch(
        '/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');

    Route::delete(
        '/profile',
        [ProfileController::class, 'destroy']
    )->name('profile.destroy');


    /*
    |--------------------------------------------------------------------------
    | Leave Request Routes
    |--------------------------------------------------------------------------
    |
    | Both Admin and Employee can access leave requests.
    | Detailed authorization is handled by LeaveRequestPolicy.
    |
    */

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


    /*
    | Approve Leave Request
    |
    | Authorization should also be checked inside the controller
    | using the LeaveRequestPolicy.
    */

    Route::post(
        'leave-requests/{leaveRequest}/approve',
        [LeaveRequestController::class, 'approve']
    )->name('leave-requests.approve');


    /*
    | Reject Leave Request
    */

    Route::post(
        'leave-requests/{leaveRequest}/reject',
        [LeaveRequestController::class, 'reject']
    )->name('leave-requests.reject');


    /*
    |--------------------------------------------------------------------------
    | Employee Dashboard
    |--------------------------------------------------------------------------
    */

    Route::middleware('employee')->group(function () {

        Route::get(
            '/employee/dashboard',
            [EmployeeDashboardController::class, 'index']
        )->name('employee.dashboard');
    });
});


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
