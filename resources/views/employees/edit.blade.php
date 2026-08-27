@extends('layouts.admin')

@section('title', 'Edit Employee')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Edit Employee</h2>
    <p class="text-muted">
        Update employee information
    </p>
</div>

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <form
            method="POST"
            action="{{ route('employees.update', $employee) }}"
        >

            @csrf
            @method('PUT')

            @include('employees._form')

            <div class="mt-4">

                <button type="submit" class="btn btn-primary">
                    Update Employee
                </button>

                <a
                    href="{{ route('employees.index') }}"
                    class="btn btn-secondary"
                >
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection