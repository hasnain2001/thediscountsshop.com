// Theme Toggle
        function toggleDarkMode() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-bs-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            html.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            
            // Update toggle button
            const themeToggle = document.getElementById('toggle-dark');
            if (themeToggle) {
                themeToggle.checked = newTheme === 'dark';
            }
        }
        
        // Initialize theme
        document.addEventListener('DOMContentLoaded', function() {
            const currentTheme = document.documentElement.getAttribute('data-bs-theme');
            const themeToggle = document.getElementById('toggle-dark');
            if (themeToggle) {
                themeToggle.checked = currentTheme === 'dark';
            }
            
            // Load sidebar collapsed state
            const sidebar = document.getElementById('sidebar');
            const isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
            if (isCollapsed && window.innerWidth >= 1200) {
                sidebar.classList.add('sidebar-collapsed');
            }
        });

        // Toggle Sidebar (Desktop - collapse/expand)
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const isCollapsed = sidebar.classList.contains('sidebar-collapsed');
            
            if (isCollapsed) {
                sidebar.classList.remove('sidebar-collapsed');
                localStorage.setItem('sidebar-collapsed', 'false');
            } else {
                sidebar.classList.add('sidebar-collapsed');
                localStorage.setItem('sidebar-collapsed', 'true');
            }
        }
        
        // Toggle Mobile Sidebar
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            
            if (sidebar.classList.contains('sidebar-mobile-active')) {
                sidebar.classList.remove('sidebar-mobile-active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            } else {
                sidebar.classList.add('sidebar-mobile-active');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const mobileToggleBtn = document.querySelector('.d-xl-none');
            const overlay = document.querySelector('.sidebar-overlay');
            
            if (window.innerWidth < 1200 && 
                sidebar.classList.contains('sidebar-mobile-active') &&
                !sidebar.contains(event.target) && 
                !mobileToggleBtn?.contains(event.target) &&
                overlay?.contains(event.target)) {
                toggleMobileSidebar();
            }
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            
            if (window.innerWidth >= 1200) {
                // On desktop, remove mobile active state and overlay
                sidebar.classList.remove('sidebar-mobile-active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            } else {
                // On mobile, ensure desktop collapsed state is removed
                sidebar.classList.remove('sidebar-collapsed');
            }
        });
        
        // Auto-hide alerts
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-hide alerts after 5 seconds
            setTimeout(() => {
                document.querySelectorAll('.alert').forEach(alert => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });