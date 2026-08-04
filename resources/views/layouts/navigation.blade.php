<nav class="top-navbar">
    <div class="navbar-left">
        <button type="button" class="navbar-toggle d-lg-none" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="bi bi-list"></i>
        </button>

        <div class="navbar-brand-mark">
            <i class="bi bi-grid-fill"></i>
        </div>

        @php
            $pageTitle = 'Employee Management System';

            if (request()->routeIs('dashboard')) {
                $pageTitle = 'Dashboard';
            } elseif (request()->routeIs('departments.*')) {
                $pageTitle = 'Department Management';
            }
        @endphp

        <div>
            <h4>{{ $pageTitle }}</h4>
        </div>
    </div>
</nav>
