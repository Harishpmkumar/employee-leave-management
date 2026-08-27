@extends('layouts.admin')

@section('title', 'Edit Leave Type')

@section('content')

<div class="mb-4">

    <h2 class="fw-bold">
        Edit Leave Type
    </h2>

    <p class="text-muted">
        Update leave type information
    </p>

</div>


<div class="card border-0 shadow-sm">

    <div class="card-body">

        <form
            method="POST"
            action="{{ route('leave-types.update', $leaveType) }}"
        >

            @csrf
            @method('PUT')

            @include('leave-types._form')

            <div class="mt-4">

                <button class="btn btn-primary">
                    Update Leave Type
                </button>

                <a
                    href="{{ route('leave-types.index') }}"
                    class="btn btn-secondary"
                >
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection