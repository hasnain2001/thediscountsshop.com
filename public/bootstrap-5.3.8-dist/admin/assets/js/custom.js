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
        // Enhanced search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const clearBtn = document.querySelector('.search-clear-btn');
    const searchForm = document.querySelector('.search-form');
    const suggestionsDiv = document.querySelector('.search-suggestions');
    
    if (searchInput) {
        // Show/hide clear button
        function toggleClearButton() {
            if (searchInput.value.length > 0) {
                clearBtn.classList.add('visible');
            } else {
                clearBtn.classList.remove('visible');
                suggestionsDiv.style.display = 'none';
            }
        }
        
        searchInput.addEventListener('input', function() {
            toggleClearButton();
            
            // Show suggestions on input
            if (this.value.length > 1) {
                suggestionsDiv.style.display = 'block';
                // Here you can add AJAX call to fetch suggestions
                // fetchSuggestions(this.value);
            } else {
                suggestionsDiv.style.display = 'none';
            }
        });
        
        // Clear input
        if (clearBtn) {
            clearBtn.addEventListener('click', function() {
                searchInput.value = '';
                toggleClearButton();
                searchInput.focus();
                suggestionsDiv.style.display = 'none';
            });
        }
        
        // Close suggestions when clicking outside
        document.addEventListener('click', function(e) {
            if (!searchForm.contains(e.target)) {
                suggestionsDiv.style.display = 'none';
            }
        });
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + K to focus search
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                searchInput.focus();
                searchInput.select();
            }
            
            // Escape to clear and blur
            if (e.key === 'Escape' && document.activeElement === searchInput) {
                if (searchInput.value.length > 0) {
                    searchInput.value = '';
                    toggleClearButton();
                } else {
                    searchInput.blur();
                    suggestionsDiv.style.display = 'none';
                }
            }
        });
        
        // Add loading state on form submit
        searchForm.addEventListener('submit', function() {
            const submitBtn = this.querySelector('.search-submit-btn');
            const originalContent = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            submitBtn.disabled = true;
            
            // Re-enable after 5 seconds (fallback)
            setTimeout(() => {
                submitBtn.innerHTML = originalContent;
                submitBtn.disabled = false;
            }, 5000);
        });
    }
    
    // Optional: Fetch suggestions from server
    async function fetchSuggestions(query) {
        try {
            const response = await fetch(`/api/search-suggestions?q=${encodeURIComponent(query)}`);
            const data = await response.json();
            // Update suggestions dropdown with data
            updateSuggestions(data);
        } catch (error) {
            console.error('Error fetching suggestions:', error);
        }
    }
    
    function updateSuggestions(data) {
        // Update the suggestions dropdown with dynamic data
        const suggestionsList = document.querySelector('.suggestions-list');
        if (suggestionsList && data) {
            // Clear existing suggestions
            suggestionsList.innerHTML = '';
            // Populate with new data
            // Implementation depends on your data structure
        }
    }
});