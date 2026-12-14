<nav>
    <div class="navbar-content">
        <div class="navbar-left">
            <!-- Burger Menu for Mobile -->
            <button class="btn btn-outline-secondary d-xl-none" onclick="toggleMobileSidebar()">
                <i class="bi bi-list"></i>
            </button>
            
            <!-- Desktop Sidebar Toggle Button -->
            <button class="sidebar-collapse-btn d-none d-xl-inline-block" onclick="toggleSidebar()" title="Toggle Sidebar">
                <i class="bi bi-layout-sidebar-inset"></i>
            </button>
        </div>
        
        <!-- Enhanced Search Input -->
        <div class="flex-grow-1 mx-3 mx-md-4">
            <div class="search-wrapper">
                <form method="GET" action="{{ route('admin.search') }}" class="search-form">
                    <div class="position-relative">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" 
                               class="form-control search-input" 
                               id="searchInput" 
                               name="query" 
                               placeholder="Search anything..." 
                               aria-label="Search"
                               autocomplete="off">
                        <button class="btn btn-link search-clear-btn" type="button" style="display: none;">
                            <i class="bi bi-x-lg"></i>
                        </button>
                        <button class="btn btn-primary search-submit-btn" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                        <div class="search-shortcut-hint d-none d-sm-block">
                            <kbd>⌘</kbd> <kbd>K</kbd>
                        </div>
                    </div>
                    
                    <!-- Search Suggestions Dropdown -->
                    <div class="search-suggestions" style="display: none;">
                        <div class="suggestions-list">
                            <div class="suggestion-group">
                                <div class="suggestion-title">Recent Searches</div>
                                <div class="suggestion-items">
                                    <a href="#" class="suggestion-item">
                                        <i class="bi bi-clock-history"></i>
                                        <span>Dashboard analytics</span>
                                    </a>
                                    <a href="#" class="suggestion-item">
                                        <i class="bi bi-clock-history"></i>
                                        <span>User management</span>
                                    </a>
                                </div>
                            </div>
                            <div class="suggestion-group">
                                <div class="suggestion-title">Quick Actions</div>
                                <div class="suggestion-items">
                                    <a href="#" class="suggestion-item">
                                        <i class="bi bi-plus-circle"></i>
                                        <span>Create new user</span>
                                    </a>
                                    <a href="#" class="suggestion-item">
                                        <i class="bi bi-gear"></i>
                                        <span>System settings</span>
                                    </a>
                                    <a href="#" class="suggestion-item">
                                        <i class="bi bi-file-text"></i>
                                        <span>View reports</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- User Menu with Name and Email -->
        <div class="dropdown user-dropdown">
            <button class="btn btn-link dropdown-toggle user-menu-btn" type="button" data-bs-toggle="dropdown">
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <div class="user-details">
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-email">{{ Auth::user()->email }}</div>
                    </div>
                </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <div class="dropdown-header user-header">
                        <div class="user-avatar-lg">
                            <i class="bi bi-person-circle"></i>
                        </div>
                        <div class="user-info-text">
                            <div class="user-name-lg">{{ Auth::user()->name }}</div>
                            <div class="user-email-lg">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i> Profile</a></li>
                <li><a class="dropdown-item" href="{{ route('profile.update') }}"><i class="bi bi-gear me-2"></i> Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
