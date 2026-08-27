<div class="row g-3">

    {{-- Leave Type Name --}}
    <div class="col-md-6">

        <label for="name" class="form-label">
            Leave Type Name <span class="text-danger">*</span>
        </label>

        <input
            type="text"
            name="name"
            id="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $leaveType->name ?? '') }}"
            placeholder="e.g. Casual Leave"
        >

        @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>


    {{-- Days Allowed --}}
    <div class="col-md-3">

        <label for="days_allowed" class="form-label">
            Days Allowed <span class="text-danger">*</span>
        </label>

        <input
            type="number"
            name="days_allowed"
            id="days_allowed"
            min="1"
            max="365"
            class="form-control @error('days_allowed') is-invalid @enderror"
            value="{{ old('days_allowed', $leaveType->days_allowed ?? '') }}"
            placeholder="12"
        >

        @error('days_allowed')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>


    {{-- Status --}}
    <div class="col-md-3">

        <label for="status" class="form-label">
            Status <span class="text-danger">*</span>
        </label>

        <select
            name="status"
            id="status"
            class="form-select @error('status') is-invalid @enderror"
        >

            <option
                value="1"
                @selected(old('status', $leaveType->status ?? 1) == 1)
            >
                Active
            </option>

            <option
                value="0"
                @selected(old('status', $leaveType->status ?? 1) == 0)
            >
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