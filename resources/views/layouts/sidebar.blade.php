<div class="sidebar d-flex flex-column p-3">
    <h4 class="text-center mb-4">Mini CRM</h4>

    @if (Auth::guard('web')->check())
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="{{ route('companies.index') }}"
                    class="nav-link {{ request()->is('companies*') ? 'active' : '' }}">
                    🏢 Companies
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('employees.index') }}"
                    class="nav-link {{ request()->is('employees*') ? 'active' : '' }}">
                    👨‍💼 Employees
                </a>
            </li>
        </ul>
    @elseif (Auth::guard('company')->check())
         <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="{{ route('company.dashboard')}}"
                    class="nav-link {{ request()->is('employees*') ? 'active' : '' }}">
                    👨‍💼 Employees
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('company.profile') }}"
                    class="nav-link {{ request()->is('employees*') ? 'active' : '' }}">
                    👨‍💼 Profile
                </a>
            </li>
        </ul>
    @endif

    <hr>

    <div class="dropdown text-center">
        <a href="#" class="d-block text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
            {{ Auth::user()->name ?? (Auth::user()->first_name ?? 'User') }}
        </a>
        <ul class="dropdown-menu text-small shadow">
            <li>
                <form action="{{ route('logout') }}" method="POST" class="px-3">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100">Logout</button>
                </form>
            </li>
        </ul>
    </div>
</div>
