<?php

namespace Tests\Feature\Api;

use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveRequestApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $employeeUser;
    protected Employee $employee;
    protected Employee $secondEmployee;
    protected LeaveType $leaveType;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->employeeUser = User::factory()->create([
            'role' => 'employee',
        ]);

        $department = Department::create([
            'name' => 'IT',
            'status' => true,
        ]);

        $this->employee = Employee::create([
            'department_id' => $department->id,
            'user_id' => $this->employeeUser->id,
            'name' => 'Test Employee',
            'email' => 'employee@test.com',
            'phone' => '9876543210',
            'joining_date' => now()->subYear()->format('Y-m-d'),
            'status' => true,
        ]);

        $this->secondEmployee = Employee::create([
            'department_id' => $department->id,
            'name' => 'Second Employee',
            'email' => 'second@test.com',
            'phone' => '9876543211',
            'joining_date' => now()->subYear()->format('Y-m-d'),
            'status' => true,
        ]);

        $this->leaveType = LeaveType::create([
            'name' => 'Casual Leave',
            'days_allowed' => 12,
            'status' => true,
        ]);
    }

    public function test_admin_can_list_leave_requests(): void
    {
        LeaveRequest::create([
            'employee_id' => $this->employee->id,
            'leave_type_id' => $this->leaveType->id,
            'from_date' => '2026-09-10',
            'to_date' => '2026-09-11',
            'reason' => 'Personal work',
            'status' => 'Pending',
        ]);

        $response = $this
            ->actingAs($this->admin)
            ->getJson('/api/leave-requests');

        $response
            ->assertOk()
            ->assertJsonStructure([
                'data',
                'links',
                'meta',
            ]);
    }

    public function test_employee_can_list_only_their_own_leave_requests(): void
    {
        LeaveRequest::create([
            'employee_id' => $this->employee->id,
            'leave_type_id' => $this->leaveType->id,
            'from_date' => '2026-09-10',
            'to_date' => '2026-09-11',
            'reason' => 'My leave',
            'status' => 'Pending',
        ]);

        LeaveRequest::create([
            'employee_id' => $this->secondEmployee->id,
            'leave_type_id' => $this->leaveType->id,
            'from_date' => '2026-09-15',
            'to_date' => '2026-09-16',
            'reason' => 'Other employee leave',
            'status' => 'Pending',
        ]);

        $response = $this
            ->actingAs($this->employeeUser)
            ->getJson('/api/leave-requests');

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath(
                'data.0.employee.id',
                $this->employee->id
            );
    }

    public function test_admin_can_create_leave_request(): void
    {
        $response = $this
            ->actingAs($this->admin)
            ->postJson('/api/leave-requests', [
                'employee_id' => $this->employee->id,
                'leave_type_id' => $this->leaveType->id,
                'from_date' => '2026-09-20',
                'to_date' => '2026-09-21',
                'reason' => 'Personal work',
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath(
                'data.employee.id',
                $this->employee->id
            )
            ->assertJsonPath(
                'data.leave_type.id',
                $this->leaveType->id
            )
            ->assertJsonPath(
                'data.leave_days',
                2
            )
            ->assertJsonPath(
                'data.status',
                'Pending'
            );

        $this->assertDatabaseHas('leave_requests', [
            'employee_id' => $this->employee->id,
            'leave_type_id' => $this->leaveType->id,
            'status' => 'Pending',
        ]);
    }

    public function test_employee_can_create_leave_for_themselves(): void
    {
        $response = $this
            ->actingAs($this->employeeUser)
            ->postJson('/api/leave-requests', [
                'employee_id' => $this->secondEmployee->id,
                'leave_type_id' => $this->leaveType->id,
                'from_date' => '2026-09-20',
                'to_date' => '2026-09-21',
                'reason' => 'Personal work',
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath(
                'data.employee.id',
                $this->employee->id
            );

        $this->assertDatabaseHas('leave_requests', [
            'employee_id' => $this->employee->id,
        ]);

        $this->assertDatabaseMissing('leave_requests', [
            'employee_id' => $this->secondEmployee->id,
        ]);
    }

    public function test_api_rejects_invalid_date_range(): void
    {
        $response = $this
            ->actingAs($this->admin)
            ->postJson('/api/leave-requests', [
                'employee_id' => $this->employee->id,
                'leave_type_id' => $this->leaveType->id,
                'from_date' => '2026-09-20',
                'to_date' => '2026-09-10',
                'reason' => 'Invalid dates',
            ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'to_date',
            ]);
    }

    public function test_api_rejects_overlapping_leave(): void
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
            ->postJson('/api/leave-requests', [
                'employee_id' => $this->employee->id,
                'leave_type_id' => $this->leaveType->id,
                'from_date' => '2026-09-11',
                'to_date' => '2026-09-13',
                'reason' => 'Overlapping leave',
            ]);

        $response
            ->assertUnprocessable()
            ->assertJson([
                'message' =>
                'The employee already has a pending or approved leave overlapping these dates.',
            ]);
    }

    public function test_api_rejects_insufficient_leave_balance(): void
    {
        $response = $this
            ->actingAs($this->admin)
            ->postJson('/api/leave-requests', [
                'employee_id' => $this->employee->id,
                'leave_type_id' => $this->leaveType->id,
                'from_date' => '2026-09-01',
                'to_date' => '2026-09-20',
                'reason' => 'Long leave',
            ]);

        $response
            ->assertUnprocessable()
            ->assertJsonPath(
                'message',
                'Insufficient leave balance. Available: 12 day(s).'
            );
    }

    public function test_employee_can_view_their_leave_request(): void
    {
        $leaveRequest = LeaveRequest::create([
            'employee_id' => $this->employee->id,
            'leave_type_id' => $this->leaveType->id,
            'from_date' => '2026-09-10',
            'to_date' => '2026-09-11',
            'reason' => 'Personal work',
            'status' => 'Pending',
        ]);

        $response = $this
            ->actingAs($this->employeeUser)
            ->getJson(
                "/api/leave-requests/{$leaveRequest->id}"
            );

        $response
            ->assertOk()
            ->assertJsonPath(
                'data.id',
                $leaveRequest->id
            );
    }

    public function test_employee_cannot_view_another_employees_request(): void
    {
        $leaveRequest = LeaveRequest::create([
            'employee_id' => $this->secondEmployee->id,
            'leave_type_id' => $this->leaveType->id,
            'from_date' => '2026-09-10',
            'to_date' => '2026-09-11',
            'reason' => 'Other employee leave',
            'status' => 'Pending',
        ]);

        $response = $this
            ->actingAs($this->employeeUser)
            ->getJson(
                "/api/leave-requests/{$leaveRequest->id}"
            );

        $response
            ->assertForbidden()
            ->assertJson([
                'message' => 'Unauthorized.',
            ]);
    }

    public function test_employee_can_cancel_their_pending_leave(): void
    {
        $leaveRequest = LeaveRequest::create([
            'employee_id' => $this->employee->id,
            'leave_type_id' => $this->leaveType->id,
            'from_date' => '2026-09-10',
            'to_date' => '2026-09-11',
            'reason' => 'Personal work',
            'status' => 'Pending',
        ]);

        $response = $this
            ->actingAs($this->employeeUser)
            ->deleteJson(
                "/api/leave-requests/{$leaveRequest->id}"
            );

        $response
            ->assertOk()
            ->assertJson([
                'message' =>
                'Leave request cancelled successfully.',
            ]);

        $this->assertDatabaseMissing('leave_requests', [
            'id' => $leaveRequest->id,
        ]);
    }

    public function test_unauthenticated_user_cannot_access_leave_api(): void
    {
        $response = $this->getJson('/api/leave-requests');

        $response->assertUnauthorized();
    }
}
