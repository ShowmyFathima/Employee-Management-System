<nav class="top-navbar">

    <div class="navbar-left">

        <!-- Mobile Menu Button -->
        <button class="navbar-toggle d-lg-none" type="button" id="sidebarToggle" aria-label="Toggle sidebar">

            <i class="bi bi-list"></i>

        </button>

        <!-- Page Icon -->
        <div class="navbar-brand-mark">
            <i class="bi bi-grid-fill"></i>
        </div>

        @php
            $pageTitle = 'Employee Management System';

            if (request()->routeIs('dashboard')) {

                $pageTitle = 'Dashboard';

            } elseif (request()->routeIs('departments.*')) {

                $pageTitle = 'Department Management';

            } elseif (request()->routeIs('roles.*')) {

                $pageTitle = 'Role Management';

            } elseif (request()->routeIs('users.*')) {

                $pageTitle = 'User Management';

            } elseif (request()->routeIs('permissions.*')) {

                $pageTitle = 'Permission Management';

            }
        @endphp

        <!-- Page Title -->
        <div class="navbar-title">
            <h4>{{ $pageTitle }}</h4>
        </div>

    </div>

</nav>
