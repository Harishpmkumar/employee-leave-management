<div class="bg-white border-end" style="width: 240px; min-height: calc(100vh - 56px);">

    <div class="p-3">

        <div class="text-muted small text-uppercase fw-bold mb-2">
            Management
        </div>

        <div class="nav flex-column">

            {{-- ADMIN MENU --}}
            @if (auth()->user()->isAdmin())
                <a href="{{ route('dashboard') }}" class="nav-link text-dark">
                    Dashboard
                </a>

                <a href="{{ route('employees.index') }}" class="nav-link text-dark">
                    Employees
                </a>

                <a href="{{ route('leave-types.index') }}" class="nav-link text-dark">
                    Leave Types
                </a>

                <a href="{{ route('leave-requests.index') }}" class="nav-link text-dark">
                    Leave Requests
                </a>

                {{-- EMPLOYEE MENU --}}
            @elseif(auth()->user()->isEmployee())
                <a href="{{ route('employee.dashboard') }}" class="nav-link text-dark">
                    Dashboard
                </a>

                <a href="{{ route('leave-requests.index') }}" class="nav-link text-dark">
                    My Leave Requests
                </a>

                <a href="{{ route('leave-requests.create') }}" class="nav-link text-dark">
                    Apply Leave
                </a>
            @endif

        </div>

    </div>

</div>
