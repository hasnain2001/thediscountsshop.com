<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">

    @php
        // Resolve once, use everywhere. Safe for guests (null user).
        $user       = auth()->user();
        $role       = $user?->role;
        $homeRoute  = match ($role) {
            'admin'    => route('admin.dashboard'),
            'employee' => route('employee.dashboard'),
            default    => url('/'),
        };
        $homeLabel  = match ($role) {
            'admin'    => 'Admin Dashboard',
            'employee' => 'Employee Dashboard',
            default    => 'Home',
        };
    @endphp

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            {{-- Brand --}}
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ $homeRoute }}">
                <x-application-logo style="height:32px;width:auto;" />
                <span class="fw-semibold">{{ config('app.name', 'Laravel') }}</span>
            </a>

            {{-- Toggler --}}
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                {{-- Left links --}}
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @auth
                        @if ($role === 'admin')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}"
                                   href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-1"></i> Admin Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.language.*') ? 'active' : '' }}"
                                   href="{{ route('admin.language.index') }}">
                                    <i class="bi bi-translate me-1"></i> Languages
                                </a>
                            </li>
                        @elseif ($role === 'employee')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('employee.*') ? 'active' : '' }}"
                                   href="{{ route('employee.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-1"></i> Employee Dashboard
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                {{-- Right links --}}
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                               href="{{ route('profile.edit') }}">
                                <i class="bi bi-person-circle me-1"></i> Profile
                            </a>
                        </li>

                        <li class="nav-item d-flex align-items-center">
                            <img src="{{ $user->avatar_url }}"
                                 alt="{{ $user->name }}"
                                 class="rounded-circle border border-2 border-secondary"
                                 style="width:32px;height:32px;object-fit:cover;">
                            <span class="text-light small ms-2 d-none d-lg-inline">
                                {{ $user->name }}
                                @if ($role)
                                    <span class="badge bg-primary ms-1 text-uppercase">{{ $role }}</span>
                                @endif
                            </span>
                        </li>

                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-light" type="submit">
                                    <i class="bi bi-box-arrow-right me-1"></i> Log out
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">Register</a>
                            </li>
                        @endif
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    {{-- Page header --}}
    @isset($header)
        <div class="bg-white border-bottom py-3 mb-4">
            <div class="container d-flex align-items-center justify-content-between">
                <h1 class="h4 mb-0">{{ $header }}</h1>
                @auth
                    <span class="badge bg-secondary">{{ $homeLabel }}</span>
                @endauth
            </div>
        </div>
    @endisset

    {{-- Main content --}}
    <main class="container pb-5">
        {{ $slot }}
    </main>

    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>