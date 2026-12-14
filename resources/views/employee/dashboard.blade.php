@extends('employee.layouts.app')

@section('page-title', 'Employee Dashboard')
@section('page-subtitle', 'Your work overview')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

{{-- ============================================================
     TOP STAT STRIP — the employee's own metrics
============================================================ --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card stat-primary h-100">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <p class="stat-label">My Stores</p>
                    <h2 class="stat-value">{{ number_format($stats['stores']) }}</h2>
                    <span class="stat-delta">
                        <i class="bi bi-arrow-up-right"></i>
                        {{ $today['stores'] }} today
                    </span>
                </div>
                <div class="stat-icon"><i class="bi bi-shop"></i></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card stat-success h-100">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <p class="stat-label">My Coupons</p>
                    <h2 class="stat-value">{{ number_format($stats['coupons']) }}</h2>
                    <span class="stat-delta">
                        <i class="bi bi-arrow-up-right"></i>
                        {{ $today['coupons'] }} today
                    </span>
                </div>
                <div class="stat-icon"><i class="bi bi-ticket-perforated"></i></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card stat-warning h-100">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <p class="stat-label">My Blog Posts</p>
                    <h2 class="stat-value">{{ number_format($stats['blogs']) }}</h2>
                    <span class="stat-delta">
                        <i class="bi bi-journal-text"></i>
                        published by you
                    </span>
                </div>
                <div class="stat-icon"><i class="bi bi-pencil-square"></i></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card stat-info h-100">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <p class="stat-label">Platform Content</p>
                    <h2 class="stat-value">{{ number_format($stats['stores'] + $stats['coupons'] + $stats['blogs']) }}</h2>
                    <span class="stat-delta">
                        <i class="bi bi-collection"></i>
                        your contributions
                    </span>
                </div>
                <div class="stat-icon"><i class="bi bi-graph-up"></i></div>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     SECONDARY METRICS
============================================================ --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="mini-card">
            <div class="mini-icon bg-primary-subtle text-primary">
                <i class="bi bi-tags"></i>
            </div>
            <div>
                <div class="mini-value">{{ $stats['categories'] }}</div>
                <div class="mini-label">Categories</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="mini-card">
            <div class="mini-icon bg-success-subtle text-success">
                <i class="bi bi-translate"></i>
            </div>
            <div>
                <div class="mini-value">{{ $stats['languages'] }}</div>
                <div class="mini-label">Languages</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="mini-card">
            <div class="mini-icon bg-info-subtle text-info">
                <i class="bi bi-diagram-3"></i>
            </div>
            <div>
                <div class="mini-value">{{ $stats['networks'] }}</div>
                <div class="mini-label">Networks</div>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     RECENT STORES + RECENT COUPONS (employee's own)
============================================================ --}}
<div class="row g-3 mb-4">

    <div class="col-12 col-xl-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">
                        <i class="bi bi-shop text-primary me-2"></i>My Recent Stores
                    </h5>
                    <small class="text-muted">Last 5 added by you</small>
                </div>
                <a href="{{ route('employee.store.index') }}" class="btn btn-sm btn-outline-primary">
                    View all <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Store</th>
                            <th>Category</th>
                            <th class="text-end">Added</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentStores as $store)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $store->image_url }}"
                                             alt="{{ $store->name }}"
                                             class="rounded-circle border"
                                             width="36" height="36"
                                             style="object-fit:cover;"
                                             onerror="this.src='{{ asset('assets/img/no-image-found.png') }}'">
                                        <div>
                                            <div class="fw-semibold text-truncate" style="max-width:180px;">
                                                {{ $store->name }}
                                            </div>
                                            <div class="small text-muted text-truncate" style="max-width:180px;">
                                                {{ $store->slug }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($store->category)
                                        <span class="badge bg-light text-dark border">
                                            {{ $store->category->name }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end text-muted small">
                                    {{ $store->created_at?->diffForHumans() }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                    No stores yet — <a href="{{ route('employee.store.create') }}">add one</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">
                        <i class="bi bi-ticket-perforated text-success me-2"></i>My Recent Coupons
                    </h5>
                    <small class="text-muted">Last 5 added by you</small>
                </div>
                <a href="{{ route('employee.coupon.index') }}" class="btn btn-sm btn-outline-success">
                    View all <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Store</th>
                            <th class="text-end">Added</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentCoupons as $coupon)
                            <tr>
                                <td>
                                    <strong class="text-success">{{ $coupon->code }}</strong>
                                    <div class="small text-muted text-truncate" style="max-width:180px;">
                                        {{ $coupon->title }}
                                    </div>
                                </td>
                                <td>
                                    @if($coupon->stores->first())
                                        <span class="badge bg-light text-dark border">
                                            {{ $coupon->stores->first()->name }}
                                        </span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td class="text-end text-muted small">
                                    {{ $coupon->created_at?->diffForHumans() }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                    No coupons yet — <a href="{{ route('employee.coupon.create') }}">add one</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     QUICK ACTIONS (employee-scoped)
============================================================ --}}
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-lightning-charge text-warning me-2"></i>Quick Actions</h5>
        <small class="text-muted">Jump into your workflow</small>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @php
                $actions = [
                    ['route' => 'employee.store.create',   'icon' => 'bi-shop',              'color' => 'primary',   'title' => 'Add Store',    'sub' => 'Create a new store'],
                    ['route' => 'employee.coupon.create',  'icon' => 'bi-ticket-perforated', 'color' => 'success',   'title' => 'Add Coupon',   'sub' => 'Publish a new coupon'],
                    ['route' => 'employee.blog.create',    'icon' => 'bi-journal-plus',      'color' => 'warning',   'title' => 'Write Blog',   'sub' => 'Post a new article'],
                    ['route' => 'employee.store.index',    'icon' => 'bi-list-ul',           'color' => 'info',      'title' => 'My Stores',    'sub' => $stats['stores'] . ' total'],
                    ['route' => 'employee.coupon.index',   'icon' => 'bi-ticket-detailed',   'color' => 'danger',    'title' => 'My Coupons',   'sub' => $stats['coupons'] . ' total'],
                    ['route' => 'profile.edit',            'icon' => 'bi-person-circle',     'color' => 'secondary', 'title' => 'My Profile',   'sub' => 'Update account'],
                ];
            @endphp

            @foreach($actions as $action)
                <div class="col-6 col-md-4 col-xl-2">
                    <a href="{{ route($action['route']) }}" class="action-card">
                        <div class="action-icon bg-{{ $action['color'] }}-subtle text-{{ $action['color'] }}">
                            <i class="bi {{ $action['icon'] }}"></i>
                        </div>
                        <div class="action-title">{{ $action['title'] }}</div>
                        <div class="action-sub">{{ $action['sub'] }}</div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ============================================================
     REFERENCE LISTS — languages & networks
============================================================ --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-xl-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0"><i class="bi bi-translate text-success me-2"></i>Languages</h5>
                    <small class="text-muted">Available on the platform</small>
                </div>
                <span class="badge bg-primary">{{ $stats['languages'] }}</span>
            </div>
            <div class="card-body">
                @forelse($languages as $lang)
                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $lang->flag_url }}"
                                 alt="{{ $lang->name }}"
                                 width="28" height="20"
                                 style="object-fit:cover;border-radius:3px;"
                                 onerror="this.style.visibility='hidden'">
                            <span class="fw-semibold">{{ $lang->name }}</span>
                            <span class="badge bg-secondary-subtle text-secondary">
                                {{ strtoupper($lang->code) }}
                            </span>
                        </div>
                        <span class="badge bg-primary-subtle text-primary">
                            {{ $lang->stores_count }} stores
                        </span>
                    </div>
                @empty
                    <p class="text-muted mb-0">No languages added</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0"><i class="bi bi-diagram-3 text-info me-2"></i>Networks</h5>
                    <small class="text-muted">Affiliate networks</small>
                </div>
                <span class="badge bg-info">{{ $stats['networks'] }}</span>
            </div>
            <div class="card-body">
                @forelse($networks as $network)
                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-link-45deg text-info"></i>
                            <span class="fw-semibold">{{ $network->name }}</span>
                        </div>
                        @if($network->url)
                            <a href="{{ $network->url }}" target="_blank" rel="noopener"
                               class="small text-decoration-none">
                                Visit <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        @endif
                    </div>
                @empty
                    <p class="text-muted mb-0">No networks added</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

{{-- ============================================================
     STYLES — mirrors admin dashboard
============================================================ --}}
@push('styles')
<style>
    /* Top stat cards */
    .stat-card {
        border: none;
        border-radius: 14px;
        color: #fff;
        overflow: hidden;
        position: relative;
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(0,0,0,.12);
    }
    .stat-card .stat-label {
        font-size: .8rem;
        text-transform: uppercase;
        letter-spacing: .05em;
        opacity: .85;
        margin-bottom: .25rem;
    }
    .stat-card .stat-value {
        font-size: 2rem;
        font-weight: 700;
        margin: 0;
        line-height: 1;
    }
    .stat-card .stat-delta {
        font-size: .8rem;
        opacity: .9;
    }
    .stat-card .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        background: rgba(255,255,255,.2);
    }
    .stat-primary { background: linear-gradient(135deg, #4f46e5, #7c3aed); }
    .stat-success { background: linear-gradient(135deg, #059669, #10b981); }
    .stat-warning { background: linear-gradient(135deg, #d97706, #f59e0b); }
    .stat-info    { background: linear-gradient(135deg, #0891b2, #06b6d4); }

    /* Mini metric cards */
    .mini-card {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px;
        background: #fff;
        border-radius: 12px;
        border: 1px solid var(--bs-border-color);
        height: 100%;
        transition: border-color .2s;
    }
    .mini-card:hover { border-color: var(--bs-primary); }
    .mini-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    .mini-value { font-size: 1.4rem; font-weight: 700; line-height: 1; }
    .mini-label {
        font-size: .8rem;
        color: var(--bs-secondary-color);
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    /* Quick action tiles */
    .action-card {
        display: block;
        padding: 18px;
        border-radius: 12px;
        border: 1px solid var(--bs-border-color);
        background: #fff;
        color: inherit;
        text-decoration: none;
        transition: transform .2s, border-color .2s, box-shadow .2s;
        height: 100%;
    }
    .action-card:hover {
        transform: translateY(-3px);
        border-color: var(--bs-primary);
        box-shadow: 0 6px 18px rgba(0,0,0,.06);
        color: inherit;
    }
    .action-icon {
        width: 46px;
        height: 46px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-bottom: 12px;
    }
    .action-title { font-weight: 600; font-size: .95rem; margin-bottom: 2px; }
    .action-sub   { font-size: .78rem; color: var(--bs-secondary-color); }

    /* Cards */
    .card { border-radius: 12px; }
    .card-header {
        background: #fff;
        border-bottom: 1px solid var(--bs-border-color);
        padding: 16px 20px;
    }
    .card-header h5 { font-size: 1rem; font-weight: 600; }

    /* Tables */
    .table > :not(caption) > * > * { padding: .75rem 1rem; }
    .table thead th {
        font-size: .75rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: var(--bs-secondary-color);
        font-weight: 600;
        border-bottom: 1px solid var(--bs-border-color);
        background: #f8f9fa;
    }
    .table-hover > tbody > tr:hover > * {
        background-color: rgba(var(--bs-primary-rgb), .04);
    }

    /* Dark mode */
    [data-bs-theme="dark"] .mini-card,
    [data-bs-theme="dark"] .action-card { background: var(--bs-body-bg); }
    [data-bs-theme="dark"] .card-header    { background: var(--bs-body-bg); }
    [data-bs-theme="dark"] .table thead th { background: var(--bs-tertiary-bg); }

    /* Mobile */
    @media (max-width: 575.98px) {
        .stat-card .stat-value { font-size: 1.5rem; }
        .stat-card .stat-icon  { width: 44px; height: 44px; font-size: 1.2rem; }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.stat-card').forEach((card, i) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(12px)';
        setTimeout(() => {
            card.style.transition = 'opacity .4s ease, transform .4s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 60 * i);
    });
});
</script>
@endpush