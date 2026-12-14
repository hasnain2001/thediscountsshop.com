<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name', 'Laravel') . ' - employee Panel')</title>
    
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('employee/assets/images/logo/favicon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('employee/assets/images/logo/favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('employee/assets/images/logo/favicon.png') }}">
    
    <!-- Bootstrap CSS -->
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('employee/assets/css/custom.css') }}">
    <!-- icons -->
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@6.9.96/css/materialdesignicons.min.css">

     <!-- ✅ DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

    <!-- ✅ jQuery UI (for drag & drop + autocomplete) -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

    <!-- ✅ Toastr -->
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
            @include('employee.layouts.partials.sidebar')
        </div>
        
        <!-- Navbar -->
        <nav id="navbar">
         @include('employee.layouts.partials.navbar')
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
                            <p class="text-muted">@yield('page-subtitle', 'Welcome to employee panel')</p>
                        </div>
                        <div class="col-12 col-md-6">
                            <nav aria-label="breadcrumb" class="float-start float-md-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}">Dashboard</a></li>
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
            @include('employee.layouts.partials.footer')
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Custom JS -->
    <script src="{{ asset('employee/assets/js/custom.js') }}"></script>
    
    <!-- Page Specific JavaScript -->
    @stack('scripts')
   <!-- ✅ Global Scripts -->
    <script>
        // 🔍 Autocomplete Search (optional)
        $(function() {
            $('#searchInput').autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: '{{ route("employee.search") }}',
                        dataType: 'json',
                        data: { query: request.term },
                        success: function(data) {
                            response(data.stores || []);
                        }
                    });
                },
                minLength: 1
            });
        });
    </script>

    <!-- ✅ DataTables Initialization (Optional global setup) -->
    <script>
          $(document).ready(function () {
           const table = $('#basic-datatable').DataTable({
            responsive: true,
            paging: true,
            lengthChange: true,
            searching: true,
            ordering: true,
            info: true,
            autoWidth: false,
            pageLength: 10
        });

            // Make table body sortable
            $('#tablecontents').sortable({
                items: 'tr.row1',
                cursor: 'move',
                opacity: 0.8,
                handle: '.handle',
                helper: function(e, tr) {
                    var $originals = tr.children();
                    var $helper = tr.clone();
                    $helper.children().each(function(index) {
                        $(this).width($originals.eq(index).width());
                    });
                    return $helper;
                },
                start: function(e, ui){
                    ui.placeholder.height(ui.item.height());
                },
                update: function () {
                    sendOrderToServer();
                }
            });

            function sendOrderToServer() {
                var order = [];
                var token = '{{ csrf_token() }}';

                $('#tablecontents tr').each(function (index, element) {
                    order.push({
                        id: $(this).data("id"),
                        position: index + 1
                    });
                });

                $.ajax({
                    url: "{{ route('employee.coupon.update-order') }}",
                    method: "POST",
                    data: {
                        order: order,
                        _token: token
                    },
                    success: function (response) {
                        if (response.status === "success") {
                            toastr.success(response.message);
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function (xhr) {
                        toastr.error("Error while updating order.");
                        console.error(xhr.responseText);
                    }
                });
            }
        });
            // Toggle submenu
        function toggleSubmenu(element) {
            event.preventDefault();
            const parent = element.closest('.sidebar-item');
            parent.classList.toggle('active');
        }
    </script>
 

</body>
</html>