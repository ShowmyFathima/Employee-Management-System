<aside class="sidebar" id="sidebar">
    <div class="sidebar-header" style="padding: 16px 18px 12px; border-bottom: 1px solid #f1f5f9;">
        <div class="sidebar-header-row d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div class="sidebar-logo d-flex align-items-center justify-content-center text-white" style="width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                    <i class="bi bi-bag-check-fill fs-5"></i>
                </div>
                <div class="sidebar-title-wrap">
                    <h5 class="mb-0 fw-bold" style="color: #1e293b; letter-spacing: -0.5px;">MARAZIN</h5>
                    <small style="color: #94a3b8; font-size: 0.7rem; font-weight: 500;">POS SYSTEM</small>
                </div>
            </div>

            <button type="button" class="sidebar-close d-lg-none" id="sidebarClose" aria-label="Close sidebar">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>

    <div class="sidebar-body" style="padding: 14px 12px; overflow-y: auto;">
        <!-- Daily Ops Section Header -->
        <div class="px-2 pb-1 text-uppercase fw-semibold" style="font-size: 0.7rem; color: #94a3b8; letter-spacing: 0.5px;">
            Daily Ops
        </div>

        <!-- Search Menu Input -->
        <div class="mb-3 px-1">
            <div class="input-group input-group-sm" style="border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0; background: #fff;">
                <span class="input-group-text bg-white border-0 text-muted ps-2 pe-1" style="font-size: 0.8rem;">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" class="form-control border-0 shadow-none ps-1" placeholder="Search menu..." style="font-size: 0.8rem;" id="menuSearchInput" onkeyup="filterSidebarMenu()">
            </div>
        </div>

        <ul class="sidebar-menu" id="sidebarMenuList">
            <!-- Dashboard -->
            <li class="menu-item">
                <a href="{{ route('dashboard') }}" class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <div class="menu-content d-flex align-items-center gap-2">
                        <i class="bi bi-grid"></i>
                        <span>Dashboard</span>
                    </div>
                </a>
            </li>

            <!-- User Management -->
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('users.*', 'roles.*', 'permissions.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#userManagement" role="button" aria-expanded="{{ request()->routeIs('users.*', 'roles.*', 'permissions.*') ? 'true' : 'false' }}">
                    <div class="menu-content d-flex align-items-center gap-2">
                        <i class="bi bi-people"></i>
                        <span>User Management</span>
                    </div>
                    <i class="bi bi-chevron-right arrow ms-auto" style="font-size: 0.75rem;"></i>
                </a>
                <div class="collapse {{ request()->routeIs('users.*', 'roles.*', 'permissions.*') ? 'show' : '' }} ps-3 pt-1" id="userManagement">
                    <a href="{{ route('users.index') }}" class="submenu-link {{ request()->routeIs('users.*') ? 'submenu-active fw-semibold text-primary' : '' }}">
                        <div class="menu-content d-flex align-items-center gap-2">
                            <i class="bi bi-person"></i>
                            <span>Users</span>
                        </div>
                    </a>
                    <a href="{{ route('roles.index') }}" class="submenu-link {{ request()->routeIs('roles.*') ? 'submenu-active fw-semibold text-primary' : '' }}">
                        <div class="menu-content d-flex align-items-center gap-2">
                            <i class="bi bi-person-badge"></i>
                            <span>Roles</span>
                        </div>
                    </a>
                    <a href="{{ route('permissions.index') }}" class="submenu-link {{ request()->routeIs('permissions.*') ? 'submenu-active fw-semibold text-primary' : '' }}">
                        <div class="menu-content d-flex align-items-center gap-2">
                            <i class="bi bi-key"></i>
                            <span>Permissions</span>
                        </div>
                    </a>
                </div>
            </li>

            <!-- Contacts -->
            <li class="menu-item">
                <a class="menu-link" data-bs-toggle="collapse" href="#contactsMenu" role="button" aria-expanded="false">
                    <div class="menu-content d-flex align-items-center gap-2">
                        <i class="bi bi-person-lines-fill"></i>
                        <span>Contacts</span>
                    </div>
                    <i class="bi bi-chevron-right arrow ms-auto" style="font-size: 0.75rem;"></i>
                </a>
                <div class="collapse ps-3 pt-1" id="contactsMenu">
                    <a href="#" class="submenu-link">
                        <div class="menu-content d-flex align-items-center gap-2">
                            <i class="bi bi-person-rolodex"></i>
                            <span>Suppliers</span>
                        </div>
                    </a>
                    <a href="#" class="submenu-link">
                        <div class="menu-content d-flex align-items-center gap-2">
                            <i class="bi bi-people"></i>
                            <span>Customers</span>
                        </div>
                    </a>
                </div>
            </li>

            <!-- Products (Marazin POS) -->
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('products.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#productsMenu" role="button" aria-expanded="{{ request()->routeIs('products.*') ? 'true' : 'true' }}">
                    <div class="menu-content d-flex align-items-center gap-2">
                        <i class="bi bi-box-seam"></i>
                        <span>Products</span>
                    </div>
                    <i class="bi bi-chevron-down arrow ms-auto" style="font-size: 0.75rem;"></i>
                </a>

                <div class="collapse show ps-3 pt-1" id="productsMenu">
                    <a href="{{ route('products.index') }}" class="submenu-link {{ request()->routeIs('products.index') ? 'submenu-active text-primary fw-semibold' : '' }}">
                        <div class="menu-content d-flex align-items-center gap-2">
                            <i class="bi bi-list-ul"></i>
                            <span>All Products</span>
                        </div>
                    </a>
                    <a href="{{ route('products.create') }}" class="submenu-link {{ request()->routeIs('products.create') ? 'submenu-active text-white rounded-3' : '' }}" style="{{ request()->routeIs('products.create') ? 'background-color: #2563eb; color: #fff !important; font-weight: 500;' : '' }}">
                        <div class="menu-content d-flex align-items-center gap-2">
                            <i class="bi bi-plus-circle{{ request()->routeIs('products.create') ? '-fill' : '' }}"></i>
                            <span>Add Product</span>
                        </div>
                    </a>
                    <a href="#" class="submenu-link">
                        <div class="menu-content d-flex align-items-center gap-2">
                            <i class="bi bi-percent"></i>
                            <span>Discounts</span>
                        </div>
                    </a>
                    <a href="#" class="submenu-link">
                        <div class="menu-content d-flex align-items-center gap-2">
                            <i class="bi bi-upc"></i>
                            <span>Barcode Generator</span>
                        </div>
                    </a>
                    <a href="#" class="submenu-link">
                        <div class="menu-content d-flex align-items-center gap-2">
                            <i class="bi bi-tag"></i>
                            <span>Label Printing</span>
                        </div>
                    </a>
                    <a href="#" class="submenu-link">
                        <div class="menu-content d-flex align-items-center gap-2">
                            <i class="bi bi-file-earmark-arrow-up"></i>
                            <span>Import Products</span>
                        </div>
                    </a>
                </div>
            </li>

            <!-- PRODUCT SETTINGS -->
            <li class="menu-item mt-2">
                <div class="px-2 pb-1 text-uppercase fw-semibold" style="font-size: 0.7rem; color: #94a3b8; letter-spacing: 0.5px;">
                    Product Settings
                </div>
                <div class="ps-2">
                    <a href="#" class="submenu-link py-1">
                        <span style="font-size: 0.85rem; color: #64748b;">Main Category</span>
                    </a>
                    <a href="#" class="submenu-link py-1">
                        <span style="font-size: 0.85rem; color: #64748b;">Sub Category</span>
                    </a>
                    <a href="#" class="submenu-link py-1">
                        <span style="font-size: 0.85rem; color: #64748b;">Brands</span>
                    </a>
                    <a href="#" class="submenu-link py-1">
                        <span style="font-size: 0.85rem; color: #64748b;">Models</span>
                    </a>
                    <a href="#" class="submenu-link py-1">
                        <span style="font-size: 0.85rem; color: #64748b;">Years</span>
                    </a>
                </div>
            </li>

            <!-- Existing Department Module (Preserved) -->
            <li class="menu-item mt-2">
                <a class="menu-link {{ request()->routeIs('departments.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#departmentMenu" role="button" aria-expanded="{{ request()->routeIs('departments.*') ? 'true' : 'false' }}">
                    <div class="menu-content d-flex align-items-center gap-2">
                        <i class="bi bi-building"></i>
                        <span>Department</span>
                    </div>
                    <i class="bi bi-chevron-down arrow ms-auto" style="font-size: 0.75rem;"></i>
                </a>
                <div class="collapse {{ request()->routeIs('departments.*') ? 'show' : '' }} ps-3 pt-1" id="departmentMenu">
                    <a href="{{ route('departments.index') }}" class="submenu-link {{ request()->routeIs('departments.index') ? 'submenu-active' : '' }}">
                        <div class="menu-content d-flex align-items-center gap-2">
                            <i class="bi bi-list-ul"></i>
                            <span>Department List</span>
                        </div>
                    </a>
                    <a href="{{ route('departments.create') }}" class="submenu-link {{ request()->routeIs('departments.create') ? 'submenu-active' : '' }}">
                        <div class="menu-content d-flex align-items-center gap-2">
                            <i class="bi bi-plus-circle"></i>
                            <span>Add Department</span>
                        </div>
                    </a>
                </div>
            </li>

            <!-- Existing Designation Module (Preserved) -->
            <li class="menu-item">
                <a href="{{ route('designations.index') }}" class="menu-link {{ request()->routeIs('designations.*') ? 'active' : '' }}">
                    <div class="menu-content d-flex align-items-center gap-2">
                        <i class="bi bi-briefcase"></i>
                        <span>Designations</span>
                    </div>
                </a>
            </li>
        </ul>
    </div>

    <div class="sidebar-footer" style="padding: 12px; border-top: 1px solid #f1f5f9;">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn btn w-100 text-start d-flex align-items-center gap-2 text-danger p-2" style="border-radius: 8px; border: 1px solid #fee2e2; background: #fff5f5; font-size: 0.875rem;">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>

<script>
function filterSidebarMenu() {
    var input = document.getElementById('menuSearchInput');
    var filter = input.value.toLowerCase();
    var ul = document.getElementById('sidebarMenuList');
    var items = ul.getElementsByTagName('li');

    for (var i = 0; i < items.length; i++) {
        var text = items[i].textContent || items[i].innerText;
        if (text.toLowerCase().indexOf(filter) > -1) {
            items[i].style.display = "";
        } else {
            items[i].style.display = "none";
        }
    }
}
</script>
