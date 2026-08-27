<?php

namespace App\Policies;

use App\Models\LeaveRequest;
use App\Models\User;

class LeaveRequestPolicy
{
    /**
     * View leave request list.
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
            && $leaveRequest->employee?->user_id === $user->id;
    }

    /**
     * Create leave request.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isEmployee();
    }

    /**
     * Update leave request.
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
            && $leaveRequest->employee?->user_id === $user->id;
    }

    /**
     * Delete/cancel leave request.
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
            && $leaveRequest->employee?->user_id === $user->id;
    }

    /**
     * Approve leave request.
     */
    public function approve(User $user, LeaveRequest $leaveRequest): bool
    {
        return $user->isAdmin();
    }

    /**
     * Reject leave request.
     */
    public function reject(User $user, LeaveRequest $leaveRequest): bool
    {
        return $user->isAdmin();
    }
}
