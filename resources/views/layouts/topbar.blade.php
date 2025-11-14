<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">
        @yield('page-title', 'Dashboard')
    </h5>

    <div>
        <span class="me-3 text-secondary">Welcome, {{ Auth::user()->name ?? Auth::user()->first_name ?? 'User' }}</span>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
        </form>
    </div>
</div>
