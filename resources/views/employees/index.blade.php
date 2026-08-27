@extends('layouts.admin')

@section('title', 'Employees')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Employees</h2>
        <p class="text-muted mb-0">
            Manage employee records
        </p>
    </div>

    <a href="{{ route('employees.create') }}" class="btn btn-primary">
        + Add Employee
    </a>
</div>

{{-- Search --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">

        <form method="GET" action="{{ route('employees.index') }}">

            <div class="row g-2">

                <div class="col-md-10">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by name, email or phone..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-dark">
                        Search
                    </button>
                </div>

            </div>

        </form>

    </div>
</div>

{{-- Employee Table --}}
<div class="card border-0 shadow-sm">

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="px-3">#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Department</th>
                        <th>Joining Date</th>
                        <th>Status</th>
                        <th class="text-end px-3">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($employees as $employee)

                        <tr>

                            <td class="px-3">
                                {{ $employees->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>
                                    {{ $employee->name }}
                                </strong>
                            </td>

                            <td>
                                {{ $employee->email }}
                            </td>

                            <td>
                                {{ $employee->phone }}
                            </td>

                            <td>
                                {{ $employee->department->name }}
                            </td>

                            <td>
                                {{ $employee->joining_date->format('d M Y') }}
                            </td>

                            <td>

                                @if($employee->status)
                                    <span class="badge bg-success">
                                        Active
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Inactive
                                    </span>
                                @endif

                            </td>

                            <td class="text-end px-3">

                                <a
                                    href="{{ route('employees.show', $employee) }}"
                                    class="btn btn-sm btn-outline-secondary"
                                >
                                    View
                                </a>

                                <a
                                    href="{{ route('employees.edit', $employee) }}"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('employees.destroy', $employee) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this employee?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                    >
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                No employees found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    @if($employees->hasPages())
        <div class="card-footer bg-white">
            {{ $employees->links() }}
        </div>
    @endif

</div>

@endsection