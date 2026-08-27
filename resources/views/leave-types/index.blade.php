@extends('layouts.admin')

@section('title', 'Leave Types')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">Leave Types</h2>

        <p class="text-muted mb-0">
            Manage available leave types
        </p>
    </div>

    <a
        href="{{ route('leave-types.create') }}"
        class="btn btn-primary"
    >
        + Add Leave Type
    </a>

</div>


<div class="card border-0 shadow-sm">

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>
                        <th class="px-3">#</th>
                        <th>Name</th>
                        <th>Days Allowed</th>
                        <th>Status</th>
                        <th class="text-end px-3">Actions</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($leaveTypes as $leaveType)

                        <tr>

                            <td class="px-3">
                                {{ $leaveTypes->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>
                                    {{ $leaveType->name }}
                                </strong>
                            </td>

                            <td>
                                {{ $leaveType->days_allowed }} days
                            </td>

                            <td>

                                @if($leaveType->status)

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
                                    href="{{ route('leave-types.show', $leaveType) }}"
                                    class="btn btn-sm btn-outline-secondary"
                                >
                                    View
                                </a>

                                <a
                                    href="{{ route('leave-types.edit', $leaveType) }}"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('leave-types.destroy', $leaveType) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this leave type?')"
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

                            <td
                                colspan="5"
                                class="text-center py-5 text-muted"
                            >
                                No leave types found.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    @if($leaveTypes->hasPages())

        <div class="card-footer bg-white">

            {{ $leaveTypes->links() }}

        </div>

    @endif

</div>

@endsection