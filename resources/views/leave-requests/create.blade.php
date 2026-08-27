@extends('layouts.admin')

@section('title', 'Apply Leave')

@section('content')

    <div class="mb-4">

        <h2 class="fw-bold">
            Apply for Leave
        </h2>

        <p class="text-muted">
            Submit a new leave request
        </p>

    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            @if ($errors->any())

                <div class="alert alert-danger">

                    <strong>Please correct the following errors:</strong>

                    <ul class="mb-0 mt-2">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif


            <form method="POST" action="{{ route('leave-requests.store') }}">

                @csrf


                @if (auth()->user()->isAdmin())

                    {{-- Employee --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Employee <span class="text-danger">*</span>
                        </label>

                        <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror">

                            <option value="">
                                Select Employee
                            </option>

                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}" @selected(old('employee_id') == $employee->id)>
                                    {{ $employee->name }} -
                                    {{ $employee->email }}
                                </option>
                            @endforeach

                        </select>

                        @error('employee_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>
                @else
                    <div class="mb-3">

                        <label class="form-label">
                            Employee
                        </label>

                        <input type="text" class="form-control"
                            value="{{ auth()->user()->employee->name ?? auth()->user()->name }}" disabled>

                    </div>

                @endif


                {{-- Leave Type --}}
                <div class="mb-3">

                    <label class="form-label">
                        Leave Type <span class="text-danger">*</span>
                    </label>

                    <select name="leave_type_id" class="form-select @error('leave_type_id') is-invalid @enderror">

                        <option value="">
                            Select Leave Type
                        </option>

                        @foreach ($leaveTypes as $leaveType)
                            <option value="{{ $leaveType->id }}" @selected(old('leave_type_id') == $leaveType->id)>
                                {{ $leaveType->name }}
                                ({{ $leaveType->days_allowed }} days)
                            </option>
                        @endforeach

                    </select>

                    @error('leave_type_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Dates --}}
                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            From Date <span class="text-danger">*</span>
                        </label>

                        <input type="date" name="from_date" class="form-control @error('from_date') is-invalid @enderror"
                            value="{{ old('from_date') }}">

                        @error('from_date')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            To Date <span class="text-danger">*</span>
                        </label>

                        <input type="date" name="to_date" class="form-control @error('to_date') is-invalid @enderror"
                            value="{{ old('to_date') }}">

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
                        Reason <span class="text-danger">*</span>
                    </label>

                    <textarea name="reason" rows="4" class="form-control @error('reason') is-invalid @enderror"
                        placeholder="Enter reason for leave...">{{ old('reason') }}</textarea>

                    @error('reason')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="mt-4">

                    <button type="submit" class="btn btn-primary">
                        Submit Leave Request
                    </button>

                    <a href="{{ route('leave-requests.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

@endsection
