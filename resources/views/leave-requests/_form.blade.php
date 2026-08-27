@csrf

@if (auth()->user()->isAdmin())

    <div class="mb-3">
        <label for="employee_id" class="form-label">
            Employee
        </label>

        <select name="employee_id" id="employee_id" class="form-select @error('employee_id') is-invalid @enderror"
            required>
            <option value="">Select Employee</option>

            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}" @selected(old('employee_id', $leaveRequest->employee_id ?? '') == $employee->id)>
                    {{ $employee->name }}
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

        <input type="text" class="form-control" value="{{ auth()->user()->employee?->name }}" readonly>
    </div>

@endif


<div class="mb-3">

    <label for="leave_type_id" class="form-label">
        Leave Type
    </label>

    <select name="leave_type_id" id="leave_type_id" class="form-select @error('leave_type_id') is-invalid @enderror"
        required>

        <option value="">
            Select Leave Type
        </option>

        @foreach ($leaveTypes as $leaveType)
            <option value="{{ $leaveType->id }}" @selected(old('leave_type_id', $leaveRequest->leave_type_id ?? '') == $leaveType->id)>
                {{ $leaveType->name }}
            </option>
        @endforeach

    </select>

    @error('leave_type_id')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>


<div class="row">

    <div class="col-md-6 mb-3">

        <label for="from_date" class="form-label">
            From Date
        </label>

        <input type="date" name="from_date" id="from_date"
            class="form-control @error('from_date') is-invalid @enderror"
            value="{{ old('from_date', isset($leaveRequest) ? $leaveRequest->from_date->format('Y-m-d') : '') }}"
            required>

        @error('from_date')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>


    <div class="col-md-6 mb-3">

        <label for="to_date" class="form-label">
            To Date
        </label>

        <input type="date" name="to_date" id="to_date" class="form-control @error('to_date') is-invalid @enderror"
            value="{{ old('to_date', isset($leaveRequest) ? $leaveRequest->to_date->format('Y-m-d') : '') }}" required>

        @error('to_date')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

</div>


<div class="mb-3">

    <label for="reason" class="form-label">
        Reason
    </label>

    <textarea name="reason" id="reason" rows="4" class="form-control @error('reason') is-invalid @enderror"
        required>{{ old('reason', $leaveRequest->reason ?? '') }}</textarea>

    @error('reason')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>


<div class="d-flex gap-2">

    <button type="submit" class="btn btn-primary">
        {{ isset($leaveRequest) ? 'Update Leave Request' : 'Submit Leave Request' }}
    </button>

    <a href="{{ route('leave-requests.index') }}" class="btn btn-secondary">
        Cancel
    </a>

</div>
