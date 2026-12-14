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
                
                <!-- User Menu -->
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-gear me-2"></i> Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>