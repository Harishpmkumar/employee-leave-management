@extends('layouts.admin')

@section('title', 'Edit Leave Request')

@section('content')

<div class="mb-4">

    <h2 class="fw-bold">
        Edit Leave Request
    </h2>

    <p class="text-muted">
        Update pending leave request
    </p>

</div>


<div class="card border-0 shadow-sm">

    <div class="card-body">

        <form
            method="POST"
            action="{{ route('leave-requests.update', $leaveRequest) }}"
        >

            @csrf
            @method('PUT')


            {{-- Employee --}}
            <div class="mb-3">

                <label class="form-label">
                    Employee
                </label>

                <input
                    type="text"
                    class="form-control"
                    value="{{ $leaveRequest->employee->name }}"
                    disabled
                >

            </div>


            {{-- Leave Type --}}
            <div class="mb-3">

                <label class="form-label">
                    Leave Type
                </label>

                <input
                    type="text"
                    class="form-control"
                    value="{{ $leaveRequest->leaveType->name }}"
                    disabled
                >

            </div>


            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        From Date
                    </label>

                    <input
                        type="date"
                        name="from_date"
                        class="form-control @error('from_date') is-invalid @enderror"
                        value="{{ old('from_date', $leaveRequest->from_date->format('Y-m-d')) }}"
                    >

                    @error('from_date')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        To Date
                    </label>

                    <input
                        type="date"
                        name="to_date"
                        class="form-control @error('to_date') is-invalid @enderror"
                        value="{{ old('to_date', $leaveRequest->to_date->format('Y-m-d')) }}"
                    >

                    @error('to_date')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                    @enderror

                </div>

            </div>


            <div class="mb-3">

                <label class="form-label">
                    Reason
                </label>

                <textarea
                    name="reason"
                    rows="4"
                    class="form-control @error('reason') is-invalid @enderror"
                >{{ old('reason', $leaveRequest->reason) }}</textarea>

                @error('reason')

                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            <div class="mt-4">

                <button class="btn btn-primary">
                    Update Leave Request
                </button>

                <a
                    href="{{ route('leave-requests.index') }}"
                    class="btn btn-secondary"
                >
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection