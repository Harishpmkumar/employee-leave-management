<?php

namespace App\Policies;

use App\Models\LeaveRequest;
use App\Models\User;

class LeaveRequestPolicy
{
    /**
     * Determine whether the user can view any leave requests.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->employee()->exists();
    }

    /**
     * Determine whether the user can view the leave request.
     */
    public function view(User $user, LeaveRequest $leaveRequest): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->email === $leaveRequest->employee->email;
    }

    /**
     * Determine whether the user can create a leave request.
     */
    public function create(User $user): bool
    {
        return $user->employee()->exists();
    }

    /**
     * Determine whether the user can update the leave request.
     */
    public function update(
        User $user,
        LeaveRequest $leaveRequest
    ): bool {
        if ($leaveRequest->status !== 'Pending') {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $user->email === $leaveRequest->employee->email;
    }

    /**
     * Determine whether the user can cancel the leave request.
     */
    public function delete(
        User $user,
        LeaveRequest $leaveRequest
    ): bool {
        if ($leaveRequest->status !== 'Pending') {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $user->email === $leaveRequest->employee->email;
    }

    /**
     * Determine whether the user can approve/reject.
     */
    public function approve(
        User $user,
        LeaveRequest $leaveRequest
    ): bool {
        return $user->isAdmin()
            && $leaveRequest->status === 'Pending';
    }
}