<?php

namespace App\Policies;

use App\Models\LeaveRequest;
use App\Models\User;

class LeaveRequestPolicy
{
    /**
     * View leave request listing.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isEmployee();
    }

    /**
     * View a specific leave request.
     */
    public function view(User $user, LeaveRequest $leaveRequest): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isEmployee()
            && $user->employee?->id === $leaveRequest->employee_id;
    }

    /**
     * Apply for leave.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isEmployee();
    }

    /**
     * Update a pending leave request.
     */
    public function update(User $user, LeaveRequest $leaveRequest): bool
    {
        if ($leaveRequest->status !== 'Pending') {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $user->isEmployee()
            && $user->employee?->id === $leaveRequest->employee_id;
    }

    /**
     * Cancel/delete a pending leave request.
     */
    public function delete(User $user, LeaveRequest $leaveRequest): bool
    {
        if ($leaveRequest->status !== 'Pending') {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $user->isEmployee()
            && $user->employee?->id === $leaveRequest->employee_id;
    }

    /**
     * Approve a leave request.
     */
    public function approve(User $user, LeaveRequest $leaveRequest): bool
    {
        return $user->isAdmin();
    }

    /**
     * Reject a leave request.
     */
    public function reject(User $user, LeaveRequest $leaveRequest): bool
    {
        return $user->isAdmin();
    }
}
