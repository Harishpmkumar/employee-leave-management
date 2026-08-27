<nav class="navbar navbar-dark bg-dark px-4">

    <a class="navbar-brand fw-bold"
       href="{{ route('dashboard') }}">
        Employee Leave Management
    </a>

    <div class="dropdown">

        <button class="btn btn-dark dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown">
            {{ auth()->user()->name }}
        </button>

        <ul class="dropdown-menu dropdown-menu-end">

            <li>
                <span class="dropdown-item-text">
                    Role: {{ ucfirst(auth()->user()->role) }}
                </span>
            </li>

            <li>
                <hr class="dropdown-divider">
            </li>

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="dropdown-item">
                        Logout
                    </button>
                </form>
            </li>

        </ul>

    </div>

</nav>