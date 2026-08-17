<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-header-row">
            <div class="sidebar-logo">
                <i class="bi bi-buildings-fill"></i>
            </div>

            <button type="button" class="sidebar-close d-lg-none" id="sidebarClose" aria-label="Close sidebar">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="sidebar-title-wrap">
            <h3>EMS</h3>

        </div>
    </div>

    <div class="sidebar-body">
        <ul class="sidebar-menu">
            <li class="menu-item">
                <a href="{{ route('dashboard') }}"
                    class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <div class="menu-content">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </div>
                </a>
            </li>

            <li class="menu-item">
                <a class="menu-link" data-bs-toggle="collapse" href="#userManagement" role="button"
                    aria-expanded="false">
                    <div class="menu-content">
                        <i class="bi bi-people-fill"></i>
                        <span>User Management</span>
                    </div>
                    <i class="bi bi-chevron-down arrow"></i>
                </a>

                <div class="collapse" id="userManagement">
                    <a href="#" class="submenu-link">
                        <div class="menu-content">
                            <i class="bi bi-person"></i>
                            <span>Users</span>
                        </div>
                    </a>
                    <a href="{{ route('roles.index') }}"
                        class="submenu-link {{ request()->routeIs('roles.*') ? 'submenu-active' : '' }}">

                        <div class="menu-content">
                            <i class="bi bi-person-badge"></i>
                            <span>Roles</span>
                        </div>
                        </a>

                        <a href="{{ route('permissions.index') }}"
                            class="submenu-link {{ request()->routeIs('permissions.*') ? 'submenu-active' : '' }}">

                            <div class="menu-content">
                                <i class="bi bi-key"></i>
                                <span>Permissions</span>
                            </div>

                        </a>
                </div>
            </li>

            <li class="menu-item">
                <a class="menu-link" data-bs-toggle="collapse" href="#departmentMenu" role="button"
                    aria-expanded="{{ request()->routeIs('departments.*') ? 'true' : 'false' }}">
                    <div class="menu-content">
                        <i class="bi bi-building"></i>
                        <span>Department</span>
                    </div>
                    <i class="bi bi-chevron-down arrow"></i>
                </a>

                <div class="collapse {{ request()->routeIs('departments.*') ? 'show' : '' }}" id="departmentMenu">
                    <a href="{{ route('departments.index') }}"
                        class="submenu-link {{ request()->routeIs('departments.index') ? 'submenu-active' : '' }}">
                        <div class="menu-content">
                            <i class="bi bi-list-ul"></i>
                            <span>Department List</span>
                        </div>
                    </a>
                    <a href="{{ route('departments.create') }}"
                        class="submenu-link {{ request()->routeIs('departments.create') ? 'submenu-active' : '' }}">
                        <div class="menu-content">
                            <i class="bi bi-plus-circle"></i>
                            <span>Add Department</span>
                        </div>
                    </a>
                </div>
            </li>
        </ul>
    </div>

    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
