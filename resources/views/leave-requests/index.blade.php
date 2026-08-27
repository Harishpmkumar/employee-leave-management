@extends('layouts.admin')

@section('title', 'Leave Requests')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">Leave Requests</h2>

            <p class="text-muted mb-0">
                Manage employee leave requests
            </p>
        </div>

        <a href="{{ route('leave-requests.create') }}" class="btn btn-primary">
            + Apply Leave
        </a>

    </div>


    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form method="GET" action="{{ route('leave-requests.index') }}">

                <div class="row g-2">

                    <div class="col-md-10">

                        <select name="status" class="form-select">

                            <option value="">
                                All Statuses
                            </option>

                            <option value="Pending" @selected(request('status') === 'Pending')>
                                Pending
                            </option>

                            <option value="Approved" @selected(request('status') === 'Approved')>
                                Approved
                            </option>

                            <option value="Rejected" @selected(request('status') === 'Rejected')>
                                Rejected
                            </option>

                        </select>

                    </div>

                    <div class="col-md-2 d-grid">

                        <button class="btn btn-dark">
                            Filter
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- Requests Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th class="px-3">#</th>
                            <th>Employee</th>
                            <th>Leave Type</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Days</th>
                            <th>Status</th>
                            <th class="text-end px-3">Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($leaveRequests as $leaveRequest)

                            <tr>

                                <td class="px-3">
                                    {{ $leaveRequests->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $leaveRequest->employee->name }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $leaveRequest->leaveType->name }}
                                </td>

                                <td>
                                    {{ $leaveRequest->from_date->format('d M Y') }}
                                </td>

                                <td>
                                    {{ $leaveRequest->to_date->format('d M Y') }}
                                </td>

                                <td>
                                    {{ $leaveRequest->leave_days }}
                                </td>

                                <td>

                                    @if ($leaveRequest->status === 'Pending')
                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>
                                    @elseif($leaveRequest->status === 'Approved')
                                        <span class="badge bg-success">
                                            Approved
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Rejected
                                        </span>
                                    @endif

                                </td>

                                <td class="text-end px-3">

                                    <a href="{{ route('leave-requests.show', $leaveRequest) }}"
                                        class="btn btn-sm btn-outline-secondary">
                                        View
                                    </a>

                                    @if ($leaveRequest->status === 'Pending')
                                        <a href="{{ route('leave-requests.edit', $leaveRequest) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('leave-requests.destroy', $leaveRequest) }}"
                                            class="d-inline" onsubmit="return confirm('Cancel this leave request?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Cancel
                                            </button>

                                        </form>

                                        @if (auth()->user()->isAdmin())
                                            <form method="POST"
                                                action="{{ route('leave-requests.approve', $leaveRequest) }}"
                                                class="d-inline">

                                                @csrf

                                                <button type="submit" class="btn btn-sm btn-success"
                                                    onclick="return confirm('Approve this leave request?')">
                                                    Approve
                                                </button>

                                            </form>


                                            <form method="POST"
                                                action="{{ route('leave-requests.reject', $leaveRequest) }}"
                                                class="d-inline">

                                                @csrf

                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Reject this leave request?')">
                                                    Reject
                                                </button>

                                            </form>
                                        @endif
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8" class="text-center py-5 text-muted">
                                    No leave requests found.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        @if ($leaveRequests->hasPages())
            <div class="card-footer bg-white">

                {{ $leaveRequests->links() }}

            </div>
        @endif

    </div>

@endsection
