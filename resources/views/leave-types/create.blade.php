@extends('layouts.admin')

@section('title', 'Add Leave Type')

@section('content')

<div class="mb-4">

    <h2 class="fw-bold">
        Add Leave Type
    </h2>

    <p class="text-muted">
        Create a new leave type
    </p>

</div>


<div class="card border-0 shadow-sm">

    <div class="card-body">

        <form
            method="POST"
            action="{{ route('leave-types.store') }}"
        >

            @csrf

            @include('leave-types._form')

            <div class="mt-4">

                <button class="btn btn-primary">
                    Save Leave Type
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