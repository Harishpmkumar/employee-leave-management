@extends('layouts.admin')

@section('title', 'Leave Request Details')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                Leave Request Details
            </h2>

            <p class="text-muted mb-0">
                View complete leave request information
            </p>
        </div>

        <a href="{{ route('leave-requests.index') }}" class="btn btn-secondary">
            Back
        </a>

    </div>


    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="row g-4">

                {{-- Employee --}}
                <div class="col-md-6">

                    <small class="text-muted">
                        Employee
                    </small>

                    <h5 class="mt-1">
                        {{ $leaveRequest->employee->name }}
                    </h5>

                </div>


                {{-- Department --}}
                <div class="col-md-6">

                    <small class="text-muted">
                        Department
                    </small>

                    <h5 class="mt-1">
                        {{ $leaveRequest->employee->department?->name ?? 'Not Assigned' }}
                    </h5>

                </div>


                {{-- Leave Type --}}
                <div class="col-md-6">

                    <small class="text-muted">
                        Leave Type
                    </small>

                    <h5 class="mt-1">
                        {{ $leaveRequest->leaveType->name }}
                    </h5>

                </div>


                {{-- Leave Days --}}
                <div class="col-md-6">

                    <small class="text-muted">
                        Leave Days
                    </small>

                    <h5 class="mt-1">
                        {{ $leaveRequest->leave_days }} day(s)
                    </h5>

                </div>


                {{-- From Date --}}
                <div class="col-md-6">

                    <small class="text-muted">
                        From Date
                    </small>

                    <h5 class="mt-1">
                        {{ $leaveRequest->from_date->format('d M Y') }}
                    </h5>

                </div>


                {{-- To Date --}}
                <div class="col-md-6">

                    <small class="text-muted">
                        To Date
                    </small>

                    <h5 class="mt-1">
                        {{ $leaveRequest->to_date->format('d M Y') }}
                    </h5>

                </div>


                {{-- Reason --}}
                <div class="col-md-12">

                    <small class="text-muted">
                        Reason
                    </small>

                    <p class="mt-2 mb-0">
                        {{ $leaveRequest->reason }}
                    </p>

                </div>


                {{-- Status --}}
                <div class="col-md-6">

                    <small class="text-muted">
                        Status
                    </small>

                    <div class="mt-2">

                        @if ($leaveRequest->status === 'Pending')
                            <span class="badge bg-warning text-dark">
                                Pending
                            </span>
                        @elseif ($leaveRequest->status === 'Approved')
                            <span class="badge bg-success">
                                Approved
                            </span>
                        @else
                            <span class="badge bg-danger">
                                Rejected
                            </span>
                        @endif

                    </div>

                </div>


                {{-- Approved / Rejected By --}}
                @if ($leaveRequest->approver)
                    <div class="col-md-6">

                        <small class="text-muted">
                            Action By
                        </small>

                        <h5 class="mt-1">
                            {{ $leaveRequest->approver->name }}
                        </h5>

                    </div>
                @endif


                {{-- Action Date --}}
                @if ($leaveRequest->approved_at)
                    <div class="col-md-6">

                        <small class="text-muted">
                            Action Date
                        </small>

                        <h5 class="mt-1">
                            {{ $leaveRequest->approved_at->format('d M Y H:i') }}
                        </h5>

                    </div>
                @endif

            </div>


            {{-- Actions --}}
            @if ($leaveRequest->status === 'Pending')
                <hr class="my-4">

                <div class="d-flex flex-wrap gap-2">

                    {{-- Edit --}}
                    @can('update', $leaveRequest)
                        <a href="{{ route('leave-requests.edit', $leaveRequest) }}" class="btn btn-primary">
                            Edit
                        </a>
                    @endcan


                    {{-- Cancel --}}
                    @can('delete', $leaveRequest)
                        <form method="POST" action="{{ route('leave-requests.destroy', $leaveRequest) }}" class="d-inline"
                            onsubmit="return confirm('Cancel this leave request?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Cancel Request
                            </button>

                        </form>
                    @endcan


                    {{-- Admin Approve --}}
                    @can('approve', $leaveRequest)
                        <form method="POST" action="{{ route('leave-requests.approve', $leaveRequest) }}" class="d-inline"
                            onsubmit="return confirm('Approve this leave request?')">

                            @csrf

                            <button type="submit" class="btn btn-success">
                                Approve
                            </button>

                        </form>
                    @endcan


                    {{-- Admin Reject --}}
                    @can('reject', $leaveRequest)
                        <form method="POST" action="{{ route('leave-requests.reject', $leaveRequest) }}" class="d-inline"
                            onsubmit="return confirm('Reject this leave request?')">

                            @csrf

                            <button type="submit" class="btn btn-danger">
                                Reject
                            </button>

                        </form>
                    @endcan

                </div>
            @endif

        </div>

    </div>

@endsection
