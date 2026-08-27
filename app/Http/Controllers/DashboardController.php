<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;

class DashboardController extends Controller
{
    public function index()
    {
        $statistics = [
            'totalEmployees' => Employee::where('status', true)->count(),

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

        $totalLeaveTypes = LeaveType::where('status', true)->count();

        $recentRequests = LeaveRequest::with([
            'employee',
            'leaveType',
        ])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'statistics',
            'totalLeaveTypes',
            'recentRequests'
        ));
    }
}
