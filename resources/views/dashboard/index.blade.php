@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    <div class="mb-4">

        <h2 class="fw-bold">
            Dashboard
        </h2>

        <p class="text-muted mb-0">
            Employee Leave Management System
        </p>

    </div>


    {{-- Statistics --}}

    <div class="row g-4 mb-4">

        <div class="col-md-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <h6 class="text-muted">
                        Total Employees
                    </h6>

                    <h2 class="fw-bold">
                        {{ $statistics['totalEmployees'] }}
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <h6 class="text-muted">
                        Pending Leaves
                    </h6>

                    <h2 class="fw-bold">
                        {{ $statistics['pendingLeaves'] }}
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <h6 class="text-muted">
                        Approved Leaves
                    </h6>

                    <h2 class="fw-bold">
                        {{ $statistics['approvedLeaves'] }}
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <h6 class="text-muted">
                        Rejected Leaves
                    </h6>

                    <h2 class="fw-bold">
                        {{ $statistics['rejectedLeaves'] }}
                    </h2>

                </div>

            </div>

        </div>

    </div>


    {{-- Additional Statistics --}}

    <div class="row g-4 mb-4">

        <div class="col-md-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <h6 class="text-muted">
                        Active Leave Types
                    </h6>

                    <h2 class="fw-bold">
                        {{ $totalLeaveTypes }}
                    </h2>

                </div>

            </div>

        </div>

    </div>


    {{-- Recent Leave Requests --}}

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <div>

                    <h5 class="fw-bold mb-1">
                        Recent Leave Requests
                    </h5>

                    <p class="text-muted mb-0">
                        Latest employee leave applications
                    </p>

                </div>


                <a href="{{ route('leave-requests.index') }}" class="btn btn-sm btn-outline-primary">
                    View All
                </a>

            </div>


            @if ($recentRequests->isEmpty())

                <div class="text-center py-4">

                    <p class="text-muted mb-0">
                        No leave requests found.
                    </p>

                </div>
            @else
                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead>

                            <tr>

                                <th>
                                    Employee
                                </th>

                                <th>
                                    Leave Type
                                </th>

                                <th>
                                    From
                                </th>

                                <th>
                                    To
                                </th>

                                <th>
                                    Status
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach ($recentRequests as $leaveRequest)
                                <tr>

                                    <td>

                                        <div class="fw-semibold">
                                            {{ $leaveRequest->employee->name }}
                                        </div>

                                        <small class="text-muted">
                                            {{ $leaveRequest->employee->email }}
                                        </small>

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
