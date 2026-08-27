@extends('layouts.admin')

@section('title', 'Leave Request Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold">
            Leave Request Details
        </h2>

        <p class="text-muted mb-0">
            View complete leave request information
        </p>

    </div>

    <a
        href="{{ route('leave-requests.index') }}"
        class="btn btn-secondary"
    >
        Back
    </a>

</div>


<div class="card border-0 shadow-sm">

    <div class="card-body">

        <div class="row g-4">


            <div class="col-md-6">

                <small class="text-muted">
                    Employee
                </small>

                <h5>
                    {{ $leaveRequest->employee->name }}
                </h5>

            </div>


            <div class="col-md-6">

                <small class="text-muted">
                    Department
                </small>

                <h5>
                    {{ $leaveRequest->employee->department->name }}
                </h5>

            </div>


            <div class="col-md-6">

                <small class="text-muted">
                    Leave Type
                </small>

                <h5>
                    {{ $leaveRequest->leaveType->name }}
                </h5>

            </div>


            <div class="col-md-6">

                <small class="text-muted">
                    Leave Days
                </small>

                <h5>
                    {{ $leaveRequest->leave_days }} day(s)
                </h5>

            </div>


            <div class="col-md-6">

                <small class="text-muted">
                    From Date
                </small>

                <h5>
                    {{ $leaveRequest->from_date->format('d M Y') }}
                </h5>

            </div>


            <div class="col-md-6">

                <small class="text-muted">
                    To Date
                </small>

                <h5>
                    {{ $leaveRequest->to_date->format('d M Y') }}
                </h5>

            </div>


            <div class="col-md-12">

                <small class="text-muted">
                    Reason
                </small>

                <p class="mt-2">
                    {{ $leaveRequest->reason }}
                </p>

            </div>


            <div class="col-md-6">

                <small class="text-muted">
                    Status
                </small>

                <div class="mt-2">

                    @if($leaveRequest->status === 'Pending')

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

                </div>

            </div>


            @if($leaveRequest->approver)

                <div class="col-md-6">

                    <small class="text-muted">
                        Approved/Rejected By
                    </small>

                    <h5>
                        {{ $leaveRequest->approver->name }}
                    </h5>

                </div>

            @endif


            @if($leaveRequest->approved_at)

                <div class="col-md-6">

                    <small class="text-muted">
                        Action Date
                    </small>

                    <h5>
                        {{ $leaveRequest->approved_at->format('d M Y H:i') }}
                    </h5>

                </div>

            @endif

        </div>


        @if($leaveRequest->status === 'Pending')

            <hr class="my-4">

            <div>

                <a
                    href="{{ route('leave-requests.edit', $leaveRequest) }}"
                    class="btn btn-primary"
                >
                    Edit
                </a>

                <form
                    method="POST"
                    action="{{ route('leave-requests.destroy', $leaveRequest) }}"
                    class="d-inline"
                    onsubmit="return confirm('Cancel this leave request?')"
                >

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger">
                        Cancel Request
                    </button>

                </form>

            </div>

        @endif

    </div>

</div>

@endsection