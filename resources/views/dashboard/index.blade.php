@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    <div class="mb-4">
        <h2 class="fw-bold">Dashboard</h2>
        <p class="text-muted mb-0">
            Employee Leave Management System
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Total Employees</h6>
                    <h2 class="fw-bold">
                        {{ $statistics['totalEmployees'] }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Pending Leaves</h6>
                    <h2 class="fw-bold">
                        {{ $statistics['pendingLeaves'] }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Approved Leaves</h6>
                    <h2 class="fw-bold">
                        {{ $statistics['approvedLeaves'] }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Rejected Leaves</h6>
                    <h2 class="fw-bold">
                        {{ $statistics['rejectedLeaves'] }}
                    </h2>
                </div>
            </div>
        </div>

    </div>

@endsection