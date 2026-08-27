@extends('layouts.admin')

@section('title', 'Employee Dashboard')

@section('content')

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                Welcome, {{ $employee->name }}
            </h2>

            <p class="text-muted mb-0">
                Employee Leave Management
            </p>
        </div>

        <a href="{{ route('leave-requests.create') }}" class="btn btn-primary">
            Apply Leave
        </a>

    </div>


    {{-- Leave Request Summary --}}
    <div class="row g-4 mb-4">

        {{-- Pending --}}
        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <p class="text-muted mb-1">
                        Pending Leaves
                    </p>

                    <h2 class="fw-bold mb-0">
                        {{ $pendingLeaves }}
                    </h2>

                </div>

            </div>

        </div>


        {{-- Approved --}}
        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <p class="text-muted mb-1">
                        Approved Leaves
                    </p>

                    <h2 class="fw-bold mb-0">
                        {{ $approvedLeaves }}
                    </h2>

                </div>

            </div>

        </div>


        {{-- Rejected --}}
        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <p class="text-muted mb-1">
                        Rejected Leaves
                    </p>

                    <h2 class="fw-bold mb-0">
                        {{ $rejectedLeaves }}
                    </h2>

                </div>

            </div>

        </div>

    </div>


    {{-- Leave Balance --}}
    <div class="mb-4">

        <h5 class="fw-bold mb-3">
            My Leave Balance
        </h5>

        <div class="row g-4">

            @forelse($leaveBalances as $balance)
                @php
                    $percentage =
                        $balance['allowedDays'] > 0 ? ($balance['usedDays'] / $balance['allowedDays']) * 100 : 0;
                @endphp

                <div class="col-md-4">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body">

                            <div class="d-flex justify-content-between align-items-center mb-2">

                                <h6 class="fw-bold mb-0">
                                    {{ $balance['leaveType']->name }}
                                </h6>

                                <span class="badge bg-primary">
                                    {{ $balance['availableDays'] }} Available
                                </span>

                            </div>

                            <p class="text-muted mb-2">
                                Used:
                                {{ $balance['usedDays'] }}
                                /
                                {{ $balance['allowedDays'] }}
                                days
                            </p>

                            <div class="progress" role="progressbar" aria-valuenow="{{ $percentage }}" aria-valuemin="0"
                                aria-valuemax="100" style="height: 8px;">
                                <div class="progress-bar" style="width: {{ min(100, $percentage) }}%;"></div>
                            </div>

                            <small class="text-muted d-block mt-2">
                                {{ $balance['availableDays'] }}
                                day(s) remaining
                            </small>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="alert alert-info mb-0">
                        No active leave types found.
                    </div>
                </div>
            @endforelse

        </div>

    </div>


    {{-- Recent Leave Requests --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="fw-bold mb-0">
                    My Recent Leave Requests
                </h5>

                <a href="{{ route('leave-requests.index') }}" class="btn btn-sm btn-outline-primary">
                    View All
                </a>

            </div>


            @if ($recentRequests->isEmpty())

                <p class="text-muted mb-0">
                    No leave requests found.
                </p>
            @else
                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead>

                            <tr>

                                <th>Leave Type</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Days</th>
                                <th>Status</th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach ($recentRequests as $leaveRequest)
                                <tr>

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

                                        @if ($leaveRequest->status === 'Approved')
                                            <span class="badge bg-success">
                                                Approved
                                            </span>
                                        @elseif($leaveRequest->status === 'Rejected')
                                            <span class="badge bg-danger">
                                                Rejected
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                Pending
                                            </span>
                                        @endif

                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>

    </div>

@endsection
