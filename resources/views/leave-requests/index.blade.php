@extends('layouts.admin')

@section('title', auth()->user()->isAdmin() ? 'Leave Requests' : 'My Leave Requests')

@section('content')

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                @if (auth()->user()->isAdmin())
                    Leave Requests
                @else
                    My Leave Requests
                @endif
            </h2>

            <p class="text-muted mb-0">
                @if (auth()->user()->isAdmin())
                    Manage employee leave requests
                @else
                    View and manage your leave requests
                @endif
            </p>
        </div>

        <a href="{{ route('leave-requests.create') }}" class="btn btn-primary">
            + Apply Leave
        </a>

    </div>


    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form method="GET" action="{{ route('leave-requests.index') }}">

                <div class="row g-2">

                    <div class="col-md-10">

                        <select name="status" class="form-select">

                            <option value="">
                                All Statuses
                            </option>

                            <option value="Pending" @selected(request('status') === 'Pending')>
                                Pending
                            </option>

                            <option value="Approved" @selected(request('status') === 'Approved')>
                                Approved
                            </option>

                            <option value="Rejected" @selected(request('status') === 'Rejected')>
                                Rejected
                            </option>

                        </select>

                    </div>

                    <div class="col-md-2 d-grid">

                        <button type="submit" class="btn btn-dark">
                            Filter
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- Requests Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th class="px-3">
                                #
                            </th>

                            {{-- Employee column only for Admin --}}
                            @if (auth()->user()->isAdmin())
                                <th>
                                    Employee
                                </th>
                            @endif

                            <th>
                                Leave Type
                            </th>

                            <th>
                                From
                            </th>

                            <th>
                                To
                            </th>

                            <th>
                                Days
                            </th>

                            <th>
                                Status
                            </th>

                            <th class="text-end px-3">
                                Actions
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($leaveRequests as $leaveRequest)

                            <tr>

                                <td class="px-3">
                                    {{ $leaveRequests->firstItem() + $loop->index }}
                                </td>


                                {{-- Employee --}}
                                @if (auth()->user()->isAdmin())
                                    <td>

                                        <strong>
                                            {{ $leaveRequest->employee->name }}
                                        </strong>

                                        <br>

                                        <small class="text-muted">
                                            {{ $leaveRequest->employee->email }}
                                        </small>

                                    </td>
                                @endif


                                {{-- Leave Type --}}
                                <td>
                                    {{ $leaveRequest->leaveType->name }}
                                </td>


                                {{-- From --}}
                                <td>
                                    {{ $leaveRequest->from_date->format('d M Y') }}
                                </td>


                                {{-- To --}}
                                <td>
                                    {{ $leaveRequest->to_date->format('d M Y') }}
                                </td>


                                {{-- Days --}}
                                <td>
                                    {{ $leaveRequest->leave_days }}
                                </td>


                                {{-- Status --}}
                                <td>

                                    @if ($leaveRequest->status === 'Pending')
                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>
                                    @elseif($leaveRequest->status === 'Approved')
                                        <span class="badge bg-success">
                                            Approved
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Rejected
                                        </span>
                                    @endif

                                </td>


                                {{-- Actions --}}
                                <td class="text-end px-3">

                                    {{-- View --}}
                                    <a href="{{ route('leave-requests.show', $leaveRequest) }}"
                                        class="btn btn-sm btn-outline-secondary">
                                        View
                                    </a>


                                    @if ($leaveRequest->status === 'Pending')
                                        {{-- Edit --}}
                                        <a href="{{ route('leave-requests.edit', $leaveRequest) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>


                                        {{-- Cancel --}}
                                        <form method="POST" action="{{ route('leave-requests.destroy', $leaveRequest) }}"
                                            class="d-inline" onsubmit="return confirm('Cancel this leave request?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Cancel
                                            </button>

                                        </form>


                                        {{-- Admin Actions --}}
                                        @if (auth()->user()->isAdmin())
                                            {{-- Approve --}}
                                            <form method="POST"
                                                action="{{ route('leave-requests.approve', $leaveRequest) }}"
                                                class="d-inline">

                                                @csrf

                                                <button type="submit" class="btn btn-sm btn-success"
                                                    onclick="return confirm('Approve this leave request?')">
                                                    Approve
                                                </button>

                                            </form>


                                            {{-- Reject --}}
                                            <form method="POST"
                                                action="{{ route('leave-requests.reject', $leaveRequest) }}"
                                                class="d-inline">

                                                @csrf

                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Reject this leave request?')">
                                                    Reject
                                                </button>

                                            </form>
                                        @endif
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="{{ auth()->user()->isAdmin() ? 8 : 7 }}" class="text-center py-5 text-muted">
                                    No leave requests found.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- Pagination --}}
        @if ($leaveRequests->hasPages())
            <div class="card-footer bg-white">

                {{ $leaveRequests->links() }}

            </div>
        @endif

    </div>

@endsection
