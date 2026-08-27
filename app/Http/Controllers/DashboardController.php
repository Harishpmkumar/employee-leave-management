<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        /*
         * Only administrators can access
         * the admin dashboard.
         */
        abort_unless(
            Auth::user()->isAdmin(),
            403,
            'Unauthorized access.'
        );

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