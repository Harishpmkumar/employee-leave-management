@extends('layouts.admin')

@section('title', 'Employee Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">Employee Details</h2>
        <p class="text-muted mb-0">
            View employee information
        </p>
    </div>

    <div>

        <a
            href="{{ route('employees.edit', $employee) }}"
            class="btn btn-primary"
        >
            Edit
        </a>

        <a
            href="{{ route('employees.index') }}"
            class="btn btn-secondary"
        >
            Back
        </a>

    </div>

</div>


<div class="card border-0 shadow-sm">

    <div class="card-body">

        <div class="row g-4">

            <div class="col-md-6">

                <small class="text-muted">
                    Employee Name
                </small>

                <h5>
                    {{ $employee->name }}
                </h5>

            </div>


            <div class="col-md-6">

                <small class="text-muted">
                    Email
                </small>

                <h5>
                    {{ $employee->email }}
                </h5>

            </div>


            <div class="col-md-6">

                <small class="text-muted">
                    Phone
                </small>

                <h5>
                    {{ $employee->phone }}
                </h5>

            </div>


            <div class="col-md-6">

                <small class="text-muted">
                    Department
                </small>

                <h5>
                    {{ $employee->department->name }}
                </h5>

            </div>


            <div class="col-md-6">

                <small class="text-muted">
                    Joining Date
                </small>

                <h5>
                    {{ $employee->joining_date->format('d M Y') }}
                </h5>

            </div>


            <div class="col-md-6">

                <small class="text-muted">
                    Status
                </small>

                <h5>

                    @if($employee->status)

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