<div class="sidebar-wrapper">
    <div class="sidebar-header">
        <div class="d-flex justify-content-between align-items-center">
            <div class="logo">
                <a href="{{ route('admin.dashboard') }}" class="text-decoration-none">
                    <img src="{{ asset('admin/assets/images/logo/logo.svg') }}" alt="Logo" height="40">
                    
                    <span class="ms-2 fw-bold">{{ config('app.name', 'Admin Panel') }}</span>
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
            
            <li class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <li class="sidebar-title">E-commerce</li>
            
            <li class="sidebar-item has-sub {{ request()->routeIs('admin.stores.*') ? 'active' : '' }}">
                <a href="#" class="sidebar-link" onclick="toggleSubmenu(this)">
                    <i class="bi bi-shop"></i>
                    <span>Stores</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul class="submenu {{ request()->routeIs('admin.stores.*') ? 'active' : '' }}">
                    <li class="submenu-item {{ request()->routeIs('admin.stores.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.store.index') }}">All Stores</a>
                    </li>
                    <li class="submenu-item {{ request()->routeIs('admin.stores.create') ? 'active' : '' }}">
                        <a href="{{ route('admin.store.create') }}">Add Store</a>
                    </li>
                </ul>
            </li>
            
            <li class="sidebar-item has-sub {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                <a href="#" class="sidebar-link" onclick="toggleSubmenu(this)">
                    <i class="bi bi-ticket-perforated"></i>
                    <span>Coupons</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul class="submenu {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                    <li class="submenu-item {{ request()->routeIs('admin.coupons.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.coupon.index') }}">All Coupons</a>
                    </li>
                    <li class="submenu-item {{ request()->routeIs('admin.coupons.create') ? 'active' : '' }}">
                        <a href="{{ route('admin.coupon.create') }}">Add Coupon</a>
                    </li>
                </ul>
            </li>
             <li class="sidebar-item has-sub {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">
                <a href="#" class="sidebar-link" onclick="toggleSubmenu(this)">
                    <i class="bi bi-ticket-perforated"></i>
                    <span>Blogs</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul class="submenu {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">
                    <li class="submenu-item {{ request()->routeIs('admin.blogs.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.blog.index') }}">All blogs</a>
                    </li>
                    <li class="submenu-item {{ request()->routeIs('admin.blogs.create') ? 'active' : '' }}">
                        <a href="{{ route('admin.blog.create') }}">Add Blog</a>
                    </li>
                </ul>
            </li>
         <li class="sidebar-item has-sub {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}">
                <a href="#" class="sidebar-link" onclick="toggleSubmenu(this)">
                    <i class="bi bi-ticket-perforated"></i>
                    <span>Sliders</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul class="submenu {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}">
                    <li class="submenu-item {{ request()->routeIs('admin.sliders.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.slider.index') }}">All Sliders</a>
                    </li>
                    <li class="submenu-item {{ request()->routeIs('admin.sliders.create') ? 'active' : '' }}">
                        <a href="{{ route('admin.slider.create') }}">Add Slider</a>
                    </li>
                </ul>
            </li>
            
            <li class="sidebar-title">Users</li>
            
            <li class="sidebar-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <a href="{{ route('admin.user.index') }}" class="sidebar-link">
                    <i class="bi bi-people"></i>
                    <span>Users</span>
                </a>
            </li>
               <li class="sidebar-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <a href="{{ route('admin.category.index') }}" class="sidebar-link">
                    <i class="bi bi-tags"></i>
                    <span>Categories</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->routeIs('admin.languages.*') ? 'active' : '' }}">
                <a href="{{ route('admin.language.index') }}" class="sidebar-link">
                    <i class="bi bi-file-text"></i>
                    <span>Languages</span>
                </a>
            </li>
            <li class="sidebar-item {{ request()->routeIs('admin.networks.*') ? 'active' : '' }}">
                <a href="{{ route('admin.network.index') }}" class="sidebar-link">
                    <i class="bi bi-file-text"></i>
                    <span>Networks</span>
                </a>
            </li>
            <li class="sidebar-title">Settings</li>
            
            <li class="sidebar-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                <a href="{{ route('admin.settings') }}" class="sidebar-link">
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
