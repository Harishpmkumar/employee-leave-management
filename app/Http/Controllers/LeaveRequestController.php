<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeaveRequest;
use App\Http\Requests\UpdateLeaveRequest;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Services\LeaveBalanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class LeaveRequestController extends Controller
{
    use AuthorizesRequests;
    public function __construct(
        private LeaveBalanceService $leaveBalanceService
    ) {}

    /**
     * List leave requests.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', LeaveRequest::class);
        $query = LeaveRequest::with([
            'employee',
            'leaveType',
            'approver',
        ]);

        // Non-admin users only see their own employee requests.
        if (!auth()->user()->isAdmin()) {
            $employee = Employee::where(
                'email',
                auth()->user()->email
            )->first();

            if ($employee) {
                $query->where('employee_id', $employee->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $leaveRequests = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'leave-requests.index',
            compact('leaveRequests')
        );
    }

    /**
     * Show application form.
     */
    public function create()
    {
         $this->authorize('create', LeaveRequest::class);
        $user = auth()->user();

        if ($user->isAdmin()) {
            $employees = Employee::where('status', true)
                ->orderBy('name')
                ->get();
        } else {
            $employee = $user->employee;

            if (!$employee) {
                abort(403, 'No employee profile is linked to your account.');
            }

            $employees = collect([$employee]);
        }

        $leaveTypes = LeaveType::where('status', true)
            ->orderBy('name')
            ->get();

        return view(
            'leave-requests.create',
            compact('employees', 'leaveTypes')
        );
    }

    /**
     * Store a leave request.
     */
    public function store(StoreLeaveRequest $request)
    {
         $this->authorize('create', LeaveRequest::class);
        $validated = $request->validated();

        $user = auth()->user();

        if ($user->isAdmin()) {
            $employee = Employee::findOrFail(
                $validated['employee_id']
            );
        } else {
            $employee = $user->employee;

            if (!$employee) {
                abort(403, 'No employee profile is linked to your account.');
            }

            $validated['employee_id'] = $employee->id;
        }

        $leaveType = LeaveType::findOrFail(
            $validated['leave_type_id']
        );

        $fromDate = Carbon::parse($validated['from_date']);
        $toDate = Carbon::parse($validated['to_date']);

        $leaveDays = $fromDate->diffInDays($toDate) + 1;

        /*
         * Prevent overlapping pending/approved requests.
         */
        $hasOverlap = LeaveRequest::where(
            'employee_id',
            $employee->id
        )
            ->whereIn('status', ['Pending', 'Approved'])
            ->whereDate('from_date', '<=', $toDate)
            ->whereDate('to_date', '>=', $fromDate)
            ->exists();

        if ($hasOverlap) {
            return back()
                ->withInput()
                ->with('error', 'The employee already has a pending or approved leave overlapping these dates.');
        }

        /*
         * Check available balance.
         */
        $availableDays = $this->leaveBalanceService
            ->availableDays($employee, $leaveType);

        if ($leaveDays > $availableDays) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    "Insufficient leave balance. Available: {$availableDays} day(s)."
                );
        }

        LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'reason' => $validated['reason'],
            'status' => 'Pending',
        ]);

        return redirect()
            ->route('leave-requests.index')
            ->with(
                'success',
                'Leave request submitted successfully.'
            );
    }

    /**
     * Show leave request.
     */
    public function show(LeaveRequest $leaveRequest)
    {
        $this->authorize('view', $leaveRequest);
        $leaveRequest->load([
            'employee.department',
            'leaveType',
            'approver',
        ]);

        return view(
            'leave-requests.show',
            compact('leaveRequest')
        );
    }

    /**
     * Edit a pending leave request.
     */
    public function edit(LeaveRequest $leaveRequest)
    {
        $this->authorize('view', $leaveRequest);
        if ($leaveRequest->status !== 'Pending') {
            return redirect()
                ->route('leave-requests.index')
                ->with(
                    'error',
                    'Only pending leave requests can be edited.'
                );
        }

        $employees = Employee::where('status', true)
            ->orderBy('name')
            ->get();

        $leaveTypes = LeaveType::where('status', true)
            ->orderBy('name')
            ->get();

        return view(
            'leave-requests.edit',
            compact(
                'leaveRequest',
                'employees',
                'leaveTypes'
            )
        );
    }

    /**
     * Update a pending request.
     */
    public function update(
        UpdateLeaveRequest $request,
        LeaveRequest $leaveRequest
    ) {
        $this->authorize('view', $leaveRequest);
        if ($leaveRequest->status !== 'Pending') {
            return redirect()
                ->route('leave-requests.index')
                ->with(
                    'error',
                    'Only pending leave requests can be edited.'
                );
        }

        $validated = $request->validated();

        $fromDate = Carbon::parse($validated['from_date']);
        $toDate = Carbon::parse($validated['to_date']);

        $hasOverlap = LeaveRequest::where(
            'employee_id',
            $leaveRequest->employee_id
        )
            ->where('id', '!=', $leaveRequest->id)
            ->whereIn('status', ['Pending', 'Approved'])
            ->whereDate('from_date', '<=', $toDate)
            ->whereDate('to_date', '>=', $fromDate)
            ->exists();

        if ($hasOverlap) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'The updated dates overlap another leave request.'
                );
        }

        $leaveType = $leaveRequest->leaveType;

        $leaveDays = $fromDate->diffInDays($toDate) + 1;

        $availableDays = $this->leaveBalanceService
            ->availableDays(
                $leaveRequest->employee,
                $leaveType
            );

        if ($leaveDays > $availableDays) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    "Insufficient leave balance. Available: {$availableDays} day(s)."
                );
        }

        $leaveRequest->update([
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'reason' => $validated['reason'],
        ]);

        return redirect()
            ->route('leave-requests.index')
            ->with(
                'success',
                'Leave request updated successfully.'
            );
    }

    /**
     * Cancel/delete a pending request.
     */
    public function destroy(LeaveRequest $leaveRequest)
    {
        $this->authorize('view', $leaveRequest);
        if ($leaveRequest->status !== 'Pending') {
            return redirect()
                ->route('leave-requests.index')
                ->with(
                    'error',
                    'Only pending leave requests can be cancelled.'
                );
        }

        $leaveRequest->delete();

        return redirect()
            ->route('leave-requests.index')
            ->with(
                'success',
                'Leave request cancelled successfully.'
            );
    }

    /**
     * Approve a pending leave request.
     */
    public function approve(LeaveRequest $leaveRequest)
    {
        $this->authorize('approve', $leaveRequest);

        if ($leaveRequest->status !== 'Pending') {
            return back()->with(
                'error',
                'Only pending leave requests can be approved.'
            );
        }

        $availableDays = $this->leaveBalanceService->availableDays(
            $leaveRequest->employee,
            $leaveRequest->leaveType
        );

        if ($leaveRequest->leave_days > $availableDays) {
            return back()->with(
                'error',
                "Cannot approve this request. Available balance: {$availableDays} day(s)."
            );
        }

        $leaveRequest->update([
            'status' => 'Approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with(
            'success',
            'Leave request approved successfully.'
        );
    }


    /**
     * Reject a pending leave request.
     */
    public function reject(LeaveRequest $leaveRequest)
    {
        $this->authorize('reject', $leaveRequest);

        if ($leaveRequest->status !== 'Pending') {
            return back()->with(
                'error',
                'Only pending leave requests can be rejected.'
            );
        }

        $leaveRequest->update([
            'status' => 'Rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with(
            'success',
            'Leave request rejected successfully.'
        );
    }
}
