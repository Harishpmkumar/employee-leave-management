<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveRequestTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Employee $employee;
    protected LeaveType $leaveType;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $department = \App\Models\Department::create([
            'name' => 'IT',
            'status' => true,
        ]);

        $this->employee = Employee::create([
            'department_id' => $department->id,
            'name' => 'Test Employee',
            'email' => 'employee@test.com',
            'phone' => '9876543210',
            'joining_date' => now()->subYear()->format('Y-m-d'),
            'status' => true,
        ]);

        $this->leaveType = LeaveType::create([
            'name' => 'Casual Leave',
            'days_allowed' => 12,
            'status' => true,
        ]);
    }

    public function test_admin_can_view_leave_requests(): void
    {
        $response = $this
            ->actingAs($this->admin)
            ->get(route('leave-requests.index'));

        $response->assertOk();
    }

    public function test_admin_can_create_leave_request(): void
    {
        $response = $this
            ->actingAs($this->admin)
            ->post(route('leave-requests.store'), [
                'employee_id' => $this->employee->id,
                'leave_type_id' => $this->leaveType->id,
                'from_date' => now()->addDays(10)->format('Y-m-d'),
                'to_date' => now()->addDays(11)->format('Y-m-d'),
                'reason' => 'Personal work',
            ]);

        $response
            ->assertRedirect(route('leave-requests.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('leave_requests', [
            'employee_id' => $this->employee->id,
            'leave_type_id' => $this->leaveType->id,
            'status' => 'Pending',
            'reason' => 'Personal work',
        ]);
    }

    public function test_leave_request_rejects_invalid_date_range(): void
    {
        $response = $this
            ->actingAs($this->admin)
            ->post(route('leave-requests.store'), [
                'employee_id' => $this->employee->id,
                'leave_type_id' => $this->leaveType->id,
                'from_date' => '2026-09-10',
                'to_date' => '2026-09-05',
                'reason' => 'Personal work',
            ]);

        $response->assertSessionHasErrors('to_date');

        $this->assertDatabaseCount('leave_requests', 0);
    }

    public function test_overlapping_leave_request_is_rejected(): void
    {
        LeaveRequest::create([
            'employee_id' => $this->employee->id,
            'leave_type_id' => $this->leaveType->id,
            'from_date' => '2026-09-10',
            'to_date' => '2026-09-12',
            'reason' => 'Existing leave',
            'status' => 'Approved',
        ]);

        $response = $this
            ->actingAs($this->admin)
            ->post(route('leave-requests.store'), [
                'employee_id' => $this->employee->id,
                'leave_type_id' => $this->leaveType->id,
                'from_date' => '2026-09-11',
                'to_date' => '2026-09-13',
                'reason' => 'Overlapping leave',
            ]);

        $response
            ->assertRedirect()
            ->assertSessionHas(
                'error',
                'The employee already has a pending or approved leave overlapping these dates.'
            );

        $this->assertDatabaseCount('leave_requests', 1);
    }

    public function test_insufficient_leave_balance_is_rejected(): void
    {
        $response = $this
            ->actingAs($this->admin)
            ->post(route('leave-requests.store'), [
                'employee_id' => $this->employee->id,
                'leave_type_id' => $this->leaveType->id,
                'from_date' => '2026-09-01',
                'to_date' => '2026-09-20',
                'reason' => 'Long leave',
            ]);

        $response
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseCount('leave_requests', 0);
    }

    public function test_admin_can_approve_pending_leave(): void
    {
        $leaveRequest = LeaveRequest::create([
            'employee_id' => $this->employee->id,
            'leave_type_id' => $this->leaveType->id,
            'from_date' => '2026-09-01',
            'to_date' => '2026-09-02',
            'reason' => 'Personal work',
            'status' => 'Pending',
        ]);

        $response = $this
            ->actingAs($this->admin)
            ->post(route('leave-requests.approve', $leaveRequest));

        $response
            ->assertRedirect()
            ->assertSessionHas(
                'success',
                'Leave request approved successfully.'
            );

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
            'status' => 'Approved',
            'approved_by' => $this->admin->id,
        ]);
    }

    public function test_admin_can_reject_pending_leave(): void
    {
        $leaveRequest = LeaveRequest::create([
            'employee_id' => $this->employee->id,
            'leave_type_id' => $this->leaveType->id,
            'from_date' => '2026-09-05',
            'to_date' => '2026-09-06',
            'reason' => 'Personal work',
            'status' => 'Pending',
        ]);

        $response = $this
            ->actingAs($this->admin)
            ->post(route('leave-requests.reject', $leaveRequest));

        $response
            ->assertRedirect()
            ->assertSessionHas(
                'success',
                'Leave request rejected successfully.'
            );

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
            'status' => 'Rejected',
        ]);
    }

    public function test_pending_leave_can_be_cancelled(): void
    {
        $leaveRequest = LeaveRequest::create([
            'employee_id' => $this->employee->id,
            'leave_type_id' => $this->leaveType->id,
            'from_date' => '2026-09-15',
            'to_date' => '2026-09-16',
            'reason' => 'Personal work',
            'status' => 'Pending',
        ]);

        $response = $this
            ->actingAs($this->admin)
            ->delete(route('leave-requests.destroy', $leaveRequest));

        $response
            ->assertRedirect(route('leave-requests.index'))
            ->assertSessionHas(
                'success',
                'Leave request cancelled successfully.'
            );

        $this->assertDatabaseMissing('leave_requests', [
            'id' => $leaveRequest->id,
        ]);
    }
}