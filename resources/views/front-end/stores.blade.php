@extends('layouts.master')

@section('title', 'Explore Stores & Brands ' . date('Y') . ' | ' . config('app.name'))
@section('description', 'Discover the brands and stores featured across our journal. Browse thoughtfully curated partners in one place.')
@section('keywords', 'stores, brands, partners, directory, ' . config('app.name'))
@section('author', config('app.name'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/stores.css') }}">
@endpush

@section('content')
<main class="journal-stores">

    {{-- ================= HEADER ================= --}}
    <header class="j-stores-header">
        <div class="container text-center position-relative">
            <span class="j-section-label">Directory</span>
            <h1>@lang('nav.stores')</h1>
            <p class="j-stores-lead">
                Discover the brands and stores featured across our journal — thoughtfully curated, always worth a look.
            </p>
        </div>
    </header>

    <div class="container pb-5">

        {{-- ================= BREADCRUMB ================= --}}
        <nav aria-label="breadcrumb" class="reveal">
            <ol class="j-breadcrumb">
                <li>
                    <a href="{{ url(app()->getLocale() . '/') }}">
                        <i class="bi bi-house-door"></i> @lang('nav.home')
                    </a>
                </li>
                <li class="sep">/</li>
                <li class="current" aria-current="page">
                    <i class="bi bi-shop me-1"></i> @lang('nav.stores')
                </li>
            </ol>
        </nav>

        {{-- ================= STATS BAR ================= --}}
        <div class="j-stats-bar reveal">
            <div class="j-stat-chip">
                <div class="j-stat-chip-icon">
                    <i class="bi bi-shop"></i>
                </div>
                <div>
                    <div class="j-stat-chip-num">{{ $stores->total() }}</div>
                    <div class="j-stat-chip-label">Stores</div>
                </div>
            </div>

            <div class="j-stat-chip">
                <div class="j-stat-chip-icon j-stat-chip-icon-forest">
                    <i class="bi bi-calendar3"></i>
                </div>
                <div>
                    <div class="j-stat-chip-num">{{ date('Y') }}</div>
                    <div class="j-stat-chip-label">Fresh this year</div>
                </div>
            </div>

            <div class="j-stat-chip">
                <div class="j-stat-chip-icon">
                    <i class="bi bi-patch-check"></i>
                </div>
                <div>
                    <div class="j-stat-chip-num">100%</div>
                    <div class="j-stat-chip-label">Curated brands</div>
                </div>
            </div>

            {{-- Search — filters cards client-side --}}
            <div class="j-search-box">
                <i class="bi bi-search"></i>
                <input type="search"
                       id="storeSearch"
                       placeholder="Search stores…"
                       aria-label="Search stores"
                       autocomplete="off">
            </div>
        </div>

        {{-- ================= STORES GRID ================= --}}
        <div class="row g-3 g-md-4" id="storesGrid">

            @forelse ($stores as $store)
                <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xl-2 store-item reveal"
                     data-name="{{ strtolower($store->name) }}">
                    <a href="{{ route('store.detail', ['slug' => $store->slug]) }}" class="j-store-card">

                        @if($store->top_store)
                            <span class="j-store-top">
                                <i class="bi bi-star-fill"></i> Top
                            </span>
                        @endif

                        <div class="j-store-logo">
                            <img src="{{ $store->image_url }}"
                                 alt="{{ $store->name }}"
                                 loading="lazy"
                                 onerror="this.src='{{ asset('assets/img/no-image-found.png') }}'">
                        </div>

                        <h3 class="j-store-name">{{ $store->name ?: 'Store' }}</h3>

                        <div class="j-store-meta">
                            <i class="bi bi-tags"></i>
                            <span>{{ $store->coupons_count ?? 0 }} offers</span>
                        </div>

                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="j-empty-state reveal">
                        <div class="j-empty-icon">
                            <i class="bi bi-shop-window"></i>
                        </div>
                        <h4>No stores available yet</h4>
                        <p>@lang('message.No stores found in this category!Explore new')</p>
                        <a href="{{ url(app()->getLocale() . '/') }}" class="btn-outline-custom mt-3">
                            <i class="bi bi-arrow-left"></i> Back to home
                        </a>
                    </div>
                </div>
            @endforelse

        </div>

        {{-- Client-side "no results" message (hidden by default) --}}
        <div class="j-empty-state d-none" id="noResults">
            <div class="j-empty-icon">
                <i class="bi bi-search"></i>
            </div>
            <h4>No matches found</h4>
            <p>Try a different search term.</p>
        </div>

        {{-- ================= PAGINATION ================= --}}
        @if($stores->hasPages())
            <div class="j-pagination-wrapper reveal">
                <div>
                    {{ $stores->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif

    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ---------- Client-side store search ---------- */
    const searchInput = document.getElementById('storeSearch');
    const storeItems  = document.querySelectorAll('.store-item');
    const noResults   = document.getElementById('noResults');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            let visible = 0;

            storeItems.forEach(item => {
                const name = item.getAttribute('data-name') || '';
                const match = !q || name.includes(q);
                item.style.display = match ? '' : 'none';
                if (match) visible++;
            });

            if (noResults) {
                noResults.classList.toggle('d-none', visible > 0 || !q);
            }
        });
    }

    /* ---------- Reveal on scroll (fallback) ---------- */
    if ('IntersectionObserver' in window && !document.querySelector('.reveal.in')) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });

        document.querySelectorAll('.reveal').forEach((el, i) => {
            el.style.transitionDelay = (i % 6) * 50 + 'ms';
            observer.observe(el);
        });
    }
});
</script>
@endpush