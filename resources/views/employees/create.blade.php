@extends('layouts.admin')

@section('title', 'Add Employee')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Add Employee</h2>
    <p class="text-muted">
        Create a new employee record
    </p>
</div>

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <form
            method="POST"
            action="{{ route('employees.store') }}"
        >

            @csrf

            @include('employees._form')

            <div class="mt-4">

                <button type="submit" class="btn btn-primary">
                    Save Employee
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