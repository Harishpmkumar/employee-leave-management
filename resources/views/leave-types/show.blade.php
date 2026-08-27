@extends('layouts.admin')

@section('title', 'Leave Type Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold">
            Leave Type Details
        </h2>

        <p class="text-muted mb-0">
            View leave type information
        </p>

    </div>

    <div>

        <a
            href="{{ route('leave-types.edit', $leaveType) }}"
            class="btn btn-primary"
        >
            Edit
        </a>

        <a
            href="{{ route('leave-types.index') }}"
            class="btn btn-secondary"
        >
            Back
        </a>

    </div>

</div>


<div class="card border-0 shadow-sm">

    <div class="card-body">

        <div class="row g-4">

            <div class="col-md-4">

                <small class="text-muted">
                    Leave Type
                </small>

                <h5>
                    {{ $leaveType->name }}
                </h5>

            </div>


            <div class="col-md-4">

                <small class="text-muted">
                    Days Allowed
                </small>

                <h5>
                    {{ $leaveType->days_allowed }} days
                </h5>

            </div>


            <div class="col-md-4">

                <small class="text-muted">
                    Status
                </small>

                <h5>

                    @if($leaveType->status)

                        <span class="badge bg-success">
                            Active
                        </span>

                    @else

                        <span class="badge bg-secondary">
                            Inactive
                        </span>

                    @endif

                </h5>

            </div>

        </div>

    </div>

</div>

@endsection