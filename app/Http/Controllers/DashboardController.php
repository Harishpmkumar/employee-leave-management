<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $statistics = [
            'totalEmployees' => Employee::count(),

            'pendingLeaves' => LeaveRequest::where(
                'status',
                'Pending'
            )->count(),

            'approvedLeaves' => LeaveRequest::where(
                'status',
                'Approved'
            )->count(),

            'rejectedLeaves' => LeaveRequest::where(
                'status',
                'Rejected'
            )->count(),
        ];

        return view('dashboard.index', compact('statistics'));
    }
}