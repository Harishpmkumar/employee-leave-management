<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\LeaveType;
use App\Models\LeaveRequest;

class LeaveBalanceService
{
    /**
     * Get the number of approved leave days used
     * by an employee for a particular leave type.
     */
    public function usedDays(
        Employee $employee,
        LeaveType $leaveType
    ): int {
        $requests = LeaveRequest::where('employee_id', $employee->id)
            ->where('leave_type_id', $leaveType->id)
            ->where('status', 'Approved')
            ->get();

        return $requests->sum(function (LeaveRequest $request) {
            return $request->leave_days;
        });
    }

    /**
     * Get available leave balance.
     */
    public function availableDays(
        Employee $employee,
        LeaveType $leaveType
    ): int {
        $usedDays = $this->usedDays($employee, $leaveType);

        return max(
            0,
            $leaveType->days_allowed - $usedDays
        );
    }
}