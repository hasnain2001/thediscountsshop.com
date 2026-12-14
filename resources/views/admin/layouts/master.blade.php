<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name', 'Laravel') . ' - Admin Panel')</title>
    
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('admin/assets/images/logo/favicon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('admin/assets/images/logo/favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('admin/assets/images/logo/favicon.png') }}">
    
    <!-- Bootstrap CSS -->
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/custom.css') }}">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@6.9.96/css/materialdesignicons.min.css">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

    <!-- jQuery UI CSS -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    
    <!-- Page Specific CSS -->
    @stack('styles')

    <!-- Dynamic Theme -->
    <script>
        const storedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-bs-theme', storedTheme);
    </script>
</head>
<body>
    <div id="app">
        <!-- Sidebar Overlay (for mobile) -->
        <div class="sidebar-overlay" onclick="toggleMobileSidebar()"></div>
        
        <!-- Sidebar -->
        <div id="sidebar">
            @include('admin.layouts.partials.sidebar')
        </div>
        
        <!-- Navbar -->
        <nav id="navbar">
            @include('admin.layouts.partials.navbar')
        </nav>
        
        <!-- Main Content -->
        <div id="main" class="layout-navbar">
            <!-- Page Content -->
            <div id="main-content">
                <!-- Page Header -->
                <div class="page-heading">
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <h3>@yield('page-title', 'Dashboard')</h3>
                            <p class="text-muted">@yield('page-subtitle', 'Welcome to admin panel')</p>
                        </div>
                        <div class="col-12 col-md-6">
                            <nav aria-label="breadcrumb" class="float-start float-md-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                                    @yield('breadcrumb')
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                
                <!-- Flash Messages -->
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                
                @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle me-2"></i>
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                
                @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                
                <!-- Main Content -->
                <div class="section">
                    @yield('content')
                </div>
            </div>
            
            <!-- Footer -->
            <footer>
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="mb-0">{{ date('Y') }} &copy; {{ config('app.name', 'The Discounts Shop') }}</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-0">v1.0.0 - Made with <span class="text-danger"><i class="bi bi-heart-fill"></i></span></p>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Required Scripts -->
    <!-- jQuery first -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- jQuery UI -->
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    
    <!-- Bootstrap JS Bundle -->
    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
    
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    
    <!-- Toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- CKEditor -->
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/super-build/ckeditor.js"></script>
    <script src="{{ asset('admin/assets/js/ck-editor.js') }}"></script>
    
    <!-- Custom JS -->
    <script src="{{ asset('admin/assets/js/custom.js') }}"></script>
    
    <!-- Global Functions -->
    <script>
        // Toggle submenu
        function toggleSubmenu(element) {
            event.preventDefault();
            const parent = element.closest('.sidebar-item');
            parent.classList.toggle('active');
        }
        
        // Autocomplete Search
        $(document).ready(function() {
            if ($('#searchInput').length) {
                $('#searchInput').autocomplete({
                    source: function(request, response) {
                        $.ajax({
                            url: '{{ route("admin.search") }}',
                            dataType: 'json',
                            data: { query: request.term },
                            success: function(data) {
                                response(data.stores || []);
                            }
                        });
                    },
                    minLength: 1
                });
            }
        });
    </script>
    
    <!-- Page Specific JavaScript -->
    @stack('scripts')
</body>
</html>