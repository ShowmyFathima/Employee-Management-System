<nav class="top-navbar">
    <div class="navbar-left d-flex align-items-center gap-3">
        <!-- Mobile / Sidebar Toggle Button (Matching Screenshot Blue Rounded Square) -->
        <button class="btn btn-primary d-flex align-items-center justify-content-center" type="button" id="sidebarToggle" aria-label="Toggle sidebar" style="width: 40px; height: 40px; border-radius: 10px; background-color: #2563eb; border-color: #2563eb;">
            <i class="bi bi-list fs-5 text-white"></i>
        </button>

        @php
             = 'Dashboard';
            if (request()->routeIs('products.create')) {
                 = 'Add Product';
            } elseif (request()->routeIs('products.index')) {
                 = 'Products';
            } elseif (request()->routeIs('products.modifiers')) {
                 = 'Restaurant Modifiers';
            } elseif (request()->routeIs('departments.*')) {
                 = 'Department Management';
            } elseif (request()->routeIs('roles.*')) {
                 = 'Role Management';
            } elseif (request()->routeIs('users.*')) {
                 = 'User Management';
            } elseif (request()->routeIs('permissions.*')) {
                 = 'Permission Management';
            }
        @endphp

        <div class="d-none d-md-block">
            <h5 class="mb-0 fw-semibold text-dark">{{  }}</h5>
        </div>
    </div>

    <!-- Right-side actions from Marazin POS screenshot -->
    <div class="navbar-right d-flex align-items-center gap-3">
        <a href="#" class="btn btn-outline-primary btn-sm rounded-3 d-none d-sm-inline-flex align-items-center gap-1 px-3 py-1 text-primary fw-medium" style="border-color: #cbd5e1; background: #fff; color: #3b82f6 !important;">
            <i class="bi bi-book"></i>
            <span>Documentation</span>
        </a>

        <a href="#" class="btn btn-primary btn-sm rounded-3 d-inline-flex align-items-center gap-1 px-3 py-1 fw-medium" style="background-color: #0077ff; border-color: #0077ff;">
            <i class="bi bi-cash-stack"></i>
            <span>POS</span>
        </a>

        <div class="d-flex align-items-center gap-2">
            <span class="d-flex align-items-center justify-content-center text-primary" style="font-size: 1.15rem; cursor: pointer;">
                <i class="bi bi-geo-alt-fill text-primary"></i>
            </span>

            <span class="position-relative d-flex align-items-center justify-content-center" style="font-size: 1.15rem; cursor: pointer;">
                <i class="bi bi-bell text-secondary"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem; padding: 2px 5px;">
                    10
                </span>
            </span>

            <span class="d-none d-md-flex align-items-center justify-content-center text-secondary" style="font-size: 1.15rem; cursor: pointer;" onclick="document.fullscreenElement ? document.exitFullscreen() : document.documentElement.requestFullscreen()">
                <i class="bi bi-arrows-fullscreen"></i>
            </span>
        </div>

        <!-- User Profile Pill -->
        <div class="d-flex align-items-center gap-2 ps-2 border-start">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 36px; height: 36px; background-color: #6366f1;">
                <i class="bi bi-person-fill fs-5"></i>
            </div>
            <div class="d-none d-md-block text-start lh-1">
                <div class="fw-semibold text-dark" style="font-size: 0.85rem;">{{ Auth::user()->name ?? 'admin' }}</div>
                <small class="text-primary" style="font-size: 0.75rem;">Super Admin</small>
            </div>
        </div>
    </div>
</nav>
