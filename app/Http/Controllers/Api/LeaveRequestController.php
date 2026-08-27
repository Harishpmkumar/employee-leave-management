<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreLeaveRequestRequest;
use App\Http\Resources\LeaveRequestResource;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Services\LeaveBalanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function __construct(
        private LeaveBalanceService $leaveBalanceService
    ) {}

    /**
     * Display leave requests.
     */
    public function index(Request $request)
    {
        $query = LeaveRequest::with([
            'employee',
            'leaveType',
            'approver',
        ]);

        $user = $request->user();

        /*
         * Employees can see only their own requests.
         * Admins can see all requests.
         */
        if ($user->isEmployee()) {

            $employee = $user->employee;

            if (!$employee) {
                return response()->json([
                    'message' => 'No employee profile is linked to your account.',
                ], 403);
            }

            $query->where(
                'employee_id',
                $employee->id
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->status
            );
        }

        $leaveRequests = $query
            ->latest()
            ->paginate(10);

        return LeaveRequestResource::collection(
            $leaveRequests
        );
    }

    /**
     * Store a leave request.
     */
    public function store(
        StoreLeaveRequestRequest $request
    ) {
        $validated = $request->validated();

        $user = $request->user();

        /*
         * Admin can create leave for any employee.
         */
        if ($user->isAdmin()) {

            $employee = Employee::findOrFail(
                $validated['employee_id']
            );
        }

        /*
         * Employee can create leave only
         * for their own profile.
         */
        else {

            $employee = $user->employee;

            if (!$employee) {
                return response()->json([
                    'message' =>
                        'No employee profile is linked to your account.',
                ], 403);
            }

            $validated['employee_id'] = $employee->id;
        }

        $leaveType = LeaveType::findOrFail(
            $validated['leave_type_id']
        );

        /*
         * Make sure leave type is active.
         */
        if (!$leaveType->status) {
            return response()->json([
                'message' => 'Selected leave type is inactive.',
            ], 422);
        }

        $fromDate = Carbon::parse(
            $validated['from_date']
        );

        $toDate = Carbon::parse(
            $validated['to_date']
        );

        $leaveDays = $fromDate->diffInDays(
            $toDate
        ) + 1;

        /*
         * Check overlapping requests.
         */
        $hasOverlap = LeaveRequest::where(
            'employee_id',
            $employee->id
        )
            ->whereIn(
                'status',
                ['Pending', 'Approved']
            )
            ->whereDate(
                'from_date',
                '<=',
                $toDate
            )
            ->whereDate(
                'to_date',
                '>=',
                $fromDate
            )
            ->exists();

        if ($hasOverlap) {
            return response()->json([
                'message' =>
                    'The employee already has a pending or approved leave overlapping these dates.',
            ], 422);
        }

        /*
         * Check leave balance.
         */
        $availableDays = $this->leaveBalanceService
            ->availableDays(
                $employee,
                $leaveType
            );

        if ($leaveDays > $availableDays) {
            return response()->json([
                'message' =>
                    "Insufficient leave balance. Available: {$availableDays} day(s).",
            ], 422);
        }

        $leaveRequest = LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'reason' => $validated['reason'],
            'status' => 'Pending',
        ]);

        $leaveRequest->load([
            'employee',
            'leaveType',
            'approver',
        ]);

        return (new LeaveRequestResource(
            $leaveRequest
        ))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display a leave request.
     */
    public function show(
        Request $request,
        LeaveRequest $leaveRequest
    ) {
        $user = $request->user();

        /*
         * Employee can only view their own request.
         */
        if (
            $user->isEmployee() &&
            $leaveRequest->employee->user_id !== $user->id
        ) {
            return response()->json([
                'message' => 'Unauthorized.',
            ], 403);
        }

        $leaveRequest->load([
            'employee',
            'leaveType',
            'approver',
        ]);

        return new LeaveRequestResource(
            $leaveRequest
        );
    }

    /**
     * Cancel a pending leave request.
     */
    public function destroy(
        Request $request,
        LeaveRequest $leaveRequest
    ) {
        $user = $request->user();

        /*
         * Employees can cancel only their own request.
         */
        if (
            $user->isEmployee() &&
            $leaveRequest->employee->user_id !== $user->id
        ) {
            return response()->json([
                'message' => 'Unauthorized.',
            ], 403);
        }

        if ($leaveRequest->status !== 'Pending') {
            return response()->json([
                'message' =>
                    'Only pending leave requests can be cancelled.',
            ], 422);
        }

        $leaveRequest->delete();

        return response()->json([
            'message' =>
                'Leave request cancelled successfully.',
        ]);
    }
}