<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Services\LeaveBalanceService;

class EmployeeDashboardController extends Controller
{
    public function __construct(
        private LeaveBalanceService $leaveBalanceService
    ) {}

    public function index()
    {
        $employee = auth()->user()->employee;

        abort_unless($employee, 403);

        $pendingLeaves = LeaveRequest::where('employee_id', $employee->id)
            ->where('status', 'Pending')
            ->count();

        $approvedLeaves = LeaveRequest::where('employee_id', $employee->id)
            ->where('status', 'Approved')
            ->count();

        $rejectedLeaves = LeaveRequest::where('employee_id', $employee->id)
            ->where('status', 'Rejected')
            ->count();

        $recentRequests = LeaveRequest::with('leaveType')
            ->where('employee_id', $employee->id)
            ->latest()
            ->take(5)
            ->get();

        $leaveTypes = LeaveType::where('status', true)
            ->orderBy('name')
            ->get();

        $leaveBalances = $leaveTypes->map(function ($leaveType) use ($employee) {

            $usedDays = $this->leaveBalanceService->usedDays(
                $employee,
                $leaveType
            );

            $availableDays = $this->leaveBalanceService->availableDays(
                $employee,
                $leaveType
            );

            return [
                'leaveType' => $leaveType,
                'allowedDays' => $leaveType->days_allowed,
                'usedDays' => $usedDays,
                'availableDays' => $availableDays,
            ];
        });

        return view('employee-dashboard.index', compact(
            'employee',
            'pendingLeaves',
            'approvedLeaves',
            'rejectedLeaves',
            'recentRequests',
            'leaveBalances'
        ));
    }
}
