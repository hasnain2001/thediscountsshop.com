<div class="sidebar-wrapper">
    <div class="sidebar-header">
        <div class="d-flex justify-content-between align-items-center">
            <div class="logo">
                <a href="{{ route('employee.dashboard') }}" class="text-decoration-none">
                    <img src="{{ asset('employee/assets/images/logo/logo.svg') }}" alt="Logo" height="40">
                    <span class="ms-2 fw-bold">{{ config('app.name', 'employee Panel') }}</span>
                </a>
            </div>
            <div class="theme-toggle d-flex align-items-center">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="toggle-dark" onclick="toggleDarkMode()">
                    <label class="form-check-label" for="toggle-dark">
                        <i class="bi bi-moon"></i>
                    </label>
                </div>
            </div>
        </div>
    </div>
    
    <div class="sidebar-menu">
        <ul class="menu">
            <li class="sidebar-title">Menu</li>
            
            <li class="sidebar-item {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}">
                <a href="{{ route('employee.dashboard') }}" class="sidebar-link">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <li class="sidebar-title">E-commerce</li>
            
            <li class="sidebar-item has-sub {{ request()->routeIs('employee.stores.*') ? 'active' : '' }}">
                <a href="#" class="sidebar-link" onclick="toggleSubmenu(this)">
                    <i class="bi bi-shop"></i>
                    <span>Stores</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul class="submenu {{ request()->routeIs('employee.stores.*') ? 'active' : '' }}">
                    <li class="submenu-item {{ request()->routeIs('employee.stores.index') ? 'active' : '' }}">
                        <a href="{{ route('employee.store.index') }}">All Stores</a>
                    </li>
                    <li class="submenu-item {{ request()->routeIs('employee.stores.create') ? 'active' : '' }}">
                        <a href="{{ route('employee.store.create') }}">Add Store</a>
                    </li>
                </ul>
            </li>
            
            <li class="sidebar-item has-sub {{ request()->routeIs('employee.coupons.*') ? 'active' : '' }}">
                <a href="#" class="sidebar-link" onclick="toggleSubmenu(this)">
                    <i class="bi bi-ticket-perforated"></i>
                    <span>Coupons</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul class="submenu {{ request()->routeIs('employee.coupons.*') ? 'active' : '' }}">
                    <li class="submenu-item {{ request()->routeIs('employee.coupons.index') ? 'active' : '' }}">
                        <a href="{{ route('employee.coupon.index') }}">All Coupons</a>
                    </li>
                    <li class="submenu-item {{ request()->routeIs('employee.coupons.create') ? 'active' : '' }}">
                        <a href="{{ route('employee.coupon.create') }}">Add Coupon</a>
                    </li>
                </ul>
            </li>
             <li class="sidebar-item has-sub {{ request()->routeIs('employee.blogs.*') ? 'active' : '' }}">
                <a href="#" class="sidebar-link" onclick="toggleSubmenu(this)">
                    <i class="bi bi-ticket-perforated"></i>
                    <span>Blogs</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul class="submenu {{ request()->routeIs('employee.blogs.*') ? 'active' : '' }}">
                    <li class="submenu-item {{ request()->routeIs('employee.blogs.index') ? 'active' : '' }}">
                        <a href="{{ route('employee.blog.index') }}">All blogs</a>
                    </li>
                    <li class="submenu-item {{ request()->routeIs('employee.blogs.create') ? 'active' : '' }}">
                        <a href="{{ route('employee.blog.create') }}">Add Blog</a>
                    </li>
                </ul>
            </li>

            
    
               <li class="sidebar-item {{ request()->routeIs('employee.categories.*') ? 'active' : '' }}">
                <a href="{{ route('employee.category.index') }}" class="sidebar-link">
                    <i class="bi bi-tags"></i>
                    <span>Categories</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->routeIs('employee.languages.*') ? 'active' : '' }}">
                <a href="{{ route('employee.language.index') }}" class="sidebar-link">
                    <i class="bi bi-file-text"></i>
                    <span>Languages</span>
                </a>
            </li>
            <li class="sidebar-item {{ request()->routeIs('employee.networks.*') ? 'active' : '' }}">
                <a href="{{ route('employee.network.index') }}" class="sidebar-link">
                    <i class="bi bi-file-text"></i>
                    <span>Networks</span>
                </a>
            </li>
            <li class="sidebar-title">Settings</li>
            
            <li class="sidebar-item {{ request()->routeIs('employee.settings') ? 'active' : '' }}">
                <a href="{{ route('profile.edit') }}" class="sidebar-link">
                    <i class="bi bi-gear"></i>
                    <span>Settings</span>
                </a>
            </li>
            
            <li class="sidebar-item">
                <a href="{{ route('home') }}" class="sidebar-link" target="_blank">
                    <i class="bi bi-arrow-left"></i>
                    <span>Back to Site</span>
                </a>
            </li>
        </ul>
    </div>
</div>
