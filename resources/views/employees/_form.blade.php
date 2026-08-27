<div class="row g-3">

    {{-- Department --}}
    <div class="col-md-6">

        <label for="department_id" class="form-label">
            Department <span class="text-danger">*</span>
        </label>

        <select
            name="department_id"
            id="department_id"
            class="form-select @error('department_id') is-invalid @enderror"
        >

            <option value="">Select Department</option>

            @foreach($departments as $department)

                <option
                    value="{{ $department->id }}"
                    @selected(old('department_id', $employee->department_id ?? '') == $department->id)
                >
                    {{ $department->name }}
                </option>

            @endforeach

        </select>

        @error('department_id')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>


    {{-- Name --}}
    <div class="col-md-6">

        <label for="name" class="form-label">
            Employee Name <span class="text-danger">*</span>
        </label>

        <input
            type="text"
            name="name"
            id="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $employee->name ?? '') }}"
        >

        @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>


    {{-- Email --}}
    <div class="col-md-6">

        <label for="email" class="form-label">
            Email <span class="text-danger">*</span>
        </label>

        <input
            type="email"
            name="email"
            id="email"
            class="form-control @error('email') is-invalid @enderror"
            value="{{ old('email', $employee->email ?? '') }}"
        >

        @error('email')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>


    {{-- Phone --}}
    <div class="col-md-6">

        <label for="phone" class="form-label">
            Phone <span class="text-danger">*</span>
        </label>

        <input
            type="text"
            name="phone"
            id="phone"
            class="form-control @error('phone') is-invalid @enderror"
            value="{{ old('phone', $employee->phone ?? '') }}"
        >

        @error('phone')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>


    {{-- Joining Date --}}
    <div class="col-md-6">

        <label for="joining_date" class="form-label">
            Joining Date <span class="text-danger">*</span>
        </label>

        <input
            type="date"
            name="joining_date"
            id="joining_date"
            class="form-control @error('joining_date') is-invalid @enderror"
            value="{{ old('joining_date', isset($employee) ? $employee->joining_date->format('Y-m-d') : '') }}"
        >

        @error('joining_date')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>


    {{-- Status --}}
    <div class="col-md-6">

        <label for="status" class="form-label">
            Status <span class="text-danger">*</span>
        </label>

        <select
            name="status"
            id="status"
            class="form-select @error('status') is-invalid @enderror"
        >

            <option value="1"
                @selected(old('status', $employee->status ?? 1) == 1)>
                Active
            </option>

            <option value="0"
                @selected(old('status', $employee->status ?? 1) == 0)>
                Inactive
            </option>

        </select>

        @error('status')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

</div>