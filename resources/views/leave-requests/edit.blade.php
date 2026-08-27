@extends('layouts.admin')

@section('title', 'Edit Leave Request')

@section('content')

    <div class="mb-4">

        <h2 class="fw-bold mb-1">
            Edit Leave Request
        </h2>

        <p class="text-muted mb-0">
            Update this pending leave request
        </p>

    </div>


    <div class="card border-0 shadow-sm">

        <div class="card-body">

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif


            @if ($errors->any())

                <div class="alert alert-danger">

                    <strong>
                        Please correct the following errors:
                    </strong>

                    <ul class="mb-0 mt-2">

                        @foreach ($errors->all() as $error)
                            <li>
                                {{ $error }}
                            </li>
                        @endforeach

                    </ul>

                </div>

            @endif


            <form method="POST" action="{{ route('leave-requests.update', $leaveRequest) }}">

                @csrf
                @method('PUT')


                {{-- Employee --}}
                <div class="mb-3">

                    <label class="form-label">
                        Employee
                    </label>

                    <input type="text" class="form-control" value="{{ $leaveRequest->employee->name }}" disabled>

                </div>


                {{-- Leave Type --}}
                <div class="mb-3">

                    <label class="form-label">
                        Leave Type
                    </label>

                    <input type="text" class="form-control" value="{{ $leaveRequest->leaveType->name }}" disabled>

                </div>


                {{-- Dates --}}
                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            From Date
                            <span class="text-danger">*</span>
                        </label>

                        <input type="date" name="from_date" class="form-control @error('from_date') is-invalid @enderror"
                            value="{{ old('from_date', $leaveRequest->from_date->format('Y-m-d')) }}" required>

                        @error('from_date')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            To Date
                            <span class="text-danger">*</span>
                        </label>

                        <input type="date" name="to_date" class="form-control @error('to_date') is-invalid @enderror"
                            value="{{ old('to_date', $leaveRequest->to_date->format('Y-m-d')) }}" required>

                        @error('to_date')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>


                {{-- Reason --}}
                <div class="mb-3">

                    <label class="form-label">
                        Reason
                        <span class="text-danger">*</span>
                    </label>

                    <textarea name="reason" rows="4" class="form-control @error('reason') is-invalid @enderror"
                        placeholder="Enter reason for leave..." required>{{ old('reason', $leaveRequest->reason) }}</textarea>

                    @error('reason')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="mt-4">

                    <button type="submit" class="btn btn-primary">
                        Update Leave Request
                    </button>

                    <a href="{{ route('leave-requests.show', $leaveRequest) }}" class="btn btn-secondary">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

@endsection
