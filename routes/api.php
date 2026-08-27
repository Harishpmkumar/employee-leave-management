<?php

use App\Http\Controllers\Api\LeaveRequestController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('leave-requests', LeaveRequestController::class)
        ->only([
            'index',
            'store',
            'show',
            'destroy',
        ])
        ->names('api.leave-requests');
});
