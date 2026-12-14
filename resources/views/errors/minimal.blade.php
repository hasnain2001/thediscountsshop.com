<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title')</title>

    <!-- Bootstrap CSS -->
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @stack('style')
</head>

<body class="bg-light">

    <main class="d-flex align-items-center justify-content-center min-vh-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">

                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center py-5">

                            <h1 class="display-4 fw-bold text-secondary mb-3">
                                @yield('code')
                            </h1>

                            <div class="text-uppercase text-muted fw-semibold mb-4">
                                @yield('message')
                            </div>

                            <!-- Optional icon -->
                            <div class="text-danger fs-1">
                                <i class="bi bi-exclamation-triangle"></i>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>

    @stack('script')

    <!-- Bootstrap JS -->
    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
