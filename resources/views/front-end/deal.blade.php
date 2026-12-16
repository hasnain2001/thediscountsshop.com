@extends('layouts.master')

@section('title', ($activeCategoryModel?->name ?? ($activeStoreModel?->name ?? 'Hot Deals')) . ' — Limited-Time Offers | ' . config('app.name'))
@section('description', 'Discover today’s hottest deals and limited-time offers from brands we trust.')
@section('keywords', 'hot deals, limited-time offers, exclusive discounts, ' . config('app.name'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/deal.css') }}">
@endpush

@section('content')
<main class="journal-deals">

    {{-- ================= HEADER ================= --}}
    <header class="j-deal-header">
        <div class="container text-center position-relative">
            <span class="j-section-label">Limited Time</span>
            <h1>
                @if($activeCategoryModel && $activeStoreModel)
                    {{ $activeCategoryModel->name }} Deals from {{ $activeStoreModel->name }}
                @elseif($activeCategoryModel)
                    {{ $activeCategoryModel->name }} Deals
                @elseif($activeStoreModel)
                    Deals from {{ $activeStoreModel->name }}
                @else
                    Hot Deals &amp; Offers
                @endif
            </h1>
            <p class="j-deal-lead">
                Limited-time offers worth acting on — handpicked from brands we trust.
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

                @if($activeCategoryModel || $activeStoreModel)
                    <li>
                        <a href="{{ route('deals.index', ['lang' => app()->getLocale()]) }}">
                            <i class="bi bi-lightning-charge"></i> Deals
                        </a>
                    </li>
                    @if($activeCategoryModel)
                        <li class="sep">/</li>
                        <li class="{{ !$activeStoreModel ? 'current' : '' }}"
                            @if(!$activeStoreModel) aria-current="page" @endif>
                            {{ $activeCategoryModel->name }}
                        </li>
                    @endif
                    @if($activeStoreModel)
                        <li class="sep">/</li>
                        <li class="current" aria-current="page">{{ $activeStoreModel->name }}</li>
                    @endif
                @else
                    <li class="current" aria-current="page">
                        <i class="bi bi-lightning-charge me-1"></i> Deals
                    </li>
                @endif
            </ol>
        </nav>

        {{-- ================= FILTER BAR ================= --}}
        @if($categories->count() || $stores->count())
        <div class="j-deal-filterbar reveal">
            <div class="j-filterbar-main">

                <div class="j-filterbar-label">
                    <i class="bi bi-sliders"></i>
                    <span>Filter</span>
                </div>

                <div class="j-filterbar-controls">

                    {{-- Category dropdown --}}
                    <div class="dropdown j-filter-dropdown">
                        <button class="j-filter-trigger" type="button" aria-expanded="false">
                            <i class="bi bi-grid-3x3-gap"></i>
                            <span class="j-trigger-text">
                                @if($activeCategoryModel)
                                    {{ $activeCategoryModel->name }}
                                @else
                                    All Categories
                                @endif
                            </span>
                            <i class="bi bi-chevron-down j-trigger-chevron"></i>
                        </button>
                        <ul class="dropdown-menu j-filter-menu">
                            <li>
                                <a class="j-filter-option {{ !$activeCategory ? 'is-active' : '' }}"
                                   href="{{ route('deals.index', array_filter(['lang' => app()->getLocale(), 'store' => $activeStore])) }}">
                                    <i class="bi bi-grid"></i>
                                    <span>All Categories</span>
                                </a>
                            </li>
                            <li class="j-filter-divider"></li>
                            @foreach($categories as $category)
                                <li>
                                    <a class="j-filter-option {{ $activeCategory === $category->slug ? 'is-active' : '' }}"
                                       href="{{ route('deals.index', array_filter(['lang' => app()->getLocale(), 'category' => $category->slug, 'store' => $activeStore])) }}">
                                        <i class="bi bi-tag"></i>
                                        <span>{{ $category->name }}</span>
                                        <span class="j-option-count">{{ $category->deals_count }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Store dropdown --}}
                    <div class="dropdown j-filter-dropdown">
                        <button class="j-filter-trigger" type="button" aria-expanded="false">
                            <i class="bi bi-shop"></i>
                            <span class="j-trigger-text">
                                @if($activeStoreModel)
                                    {{ $activeStoreModel->name }}
                                @else
                                    All Stores
                                @endif
                            </span>
                            <i class="bi bi-chevron-down j-trigger-chevron"></i>
                        </button>
                        <ul class="dropdown-menu j-filter-menu j-filter-menu-wide">
                            <li>
                                <a class="j-filter-option {{ !$activeStore ? 'is-active' : '' }}"
                                   href="{{ route('deals.index', array_filter(['lang' => app()->getLocale(), 'category' => $activeCategory])) }}">
                                    <i class="bi bi-shop-window"></i>
                                    <span>All Stores</span>
                                </a>
                            </li>
                            <li class="j-filter-divider"></li>
                            @foreach($stores as $store)
                                <li>
                                    <a class="j-filter-option {{ $activeStore === $store->slug ? 'is-active' : '' }}"
                                       href="{{ route('deals.index', array_filter(['lang' => app()->getLocale(), 'category' => $activeCategory, 'store' => $store->slug])) }}">
                                        <i class="bi bi-shop"></i>
                                        <span>{{ $store->name }}</span>
                                        <span class="j-option-count">{{ $store->deals_count }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                </div>

                <div class="j-filterbar-count">
                    <span class="j-count-num">{{ $coupons->total() }}</span>
                    <span class="j-count-label">{{ Str::plural('deal', $coupons->total()) }}</span>
                </div>
            </div>

            {{-- Active filter chips --}}
            @if($activeCategoryModel || $activeStoreModel)
                <div class="j-active-filters">
                    <span class="j-active-label">Active:</span>
                    @if($activeCategoryModel)
                        <a class="j-active-chip"
                           href="{{ route('deals.index', array_filter(['lang' => app()->getLocale(), 'store' => $activeStore])) }}">
                            <i class="bi bi-tag"></i>
                            {{ $activeCategoryModel->name }}
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                    @if($activeStoreModel)
                        <a class="j-active-chip"
                           href="{{ route('deals.index', array_filter(['lang' => app()->getLocale(), 'category' => $activeCategory])) }}">
                            <i class="bi bi-shop"></i>
                            {{ $activeStoreModel->name }}
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                    <a href="{{ route('deals.index', ['lang' => app()->getLocale()]) }}"
                       class="j-active-clear">
                        Clear all
                    </a>
                </div>
            @endif
        </div>
        @endif

        {{-- ================= DEAL LIST ================= --}}
        <div class="row g-4">
            @forelse ($coupons as $coupon)
                <div class="col-12 col-md-6 col-lg-4 reveal">
                    <article class="j-deal-card" data-id="{{ $coupon->id }}">

                        @if($coupon->authentication == 'feature')
                            <span class="j-deal-badge">
                                <i class="bi bi-fire"></i> @lang('message.HOT DEAL')
                            </span>
                        @endif

                        <div class="j-deal-media">
                            @if ($coupon->stores && $coupon->stores->image)
                                <img src="{{ $coupon->stores->image_url }}"
                                     alt="{{ $coupon->stores->name }}"
                                     loading="lazy"
                                     onerror="this.src='{{ asset('assets/img/no-image-found.png') }}'">
                            @else
                                <i class="bi bi-shop"></i>
                            @endif
                        </div>

                        <div class="j-deal-body">
                            <h3 class="j-deal-title">{{ $coupon->name }}</h3>

                            @if ($coupon->description)
                                <p class="j-deal-desc">{{ $coupon->description }}</p>
                            @endif

                            {{-- Category chip --}}
                            @if($coupon->stores && $coupon->stores->category)
                                <a href="{{ route('deals.index', ['lang' => app()->getLocale(), 'category' => $coupon->stores->category->slug]) }}"
                                   class="j-deal-category-chip">
                                    <i class="bi bi-tag"></i>
                                    {{ $coupon->stores->category->name }}
                                </a>
                            @endif

                            <div class="j-deal-meta">
                                <span class="j-deal-expiry">
                                    <i class="bi bi-clock"></i>
                                    @lang('message.Expires')
                                    {{ \Carbon\Carbon::parse($coupon->ending_date)->format('M d') }}
                                </span>
                                <span class="j-deal-usage" id="usedCount{{ $coupon->id }}">
                                    <i class="bi bi-people"></i> {{ $coupon->clicks ?? 0 }}
                                </span>
                            </div>

                            <div class="j-deal-actions">
                                <a href="{{ $coupon->stores->destination_url }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="j-btn-primary"
                                   onclick="updateClickCount({{ $coupon->id }})">
                                    @lang('welcome.View Deal')
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>

                                <a href="{{ route('store.detail', ['slug' => Str::slug($coupon->stores->slug)]) }}"
                                   class="j-btn-outline">
                                    @lang('welcome.More Offers')
                                </a>
                            </div>
                        </div>

                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="j-empty-state reveal">
                        <div class="j-empty-icon">
                            <i class="bi bi-lightning-charge"></i>
                        </div>
                        @if($activeCategory || $activeStore)
                            <h4>No deals match your filters</h4>
                            <p>Try different filters or browse all available deals.</p>
                            <a href="{{ route('deals.index', ['lang' => app()->getLocale()]) }}"
                               class="btn-outline-custom mt-3">
                                <i class="bi bi-grid"></i> View all deals
                            </a>
                        @else
                            <h4>No deals available right now</h4>
                            <p>Check back soon — new offers are added regularly.</p>
                            <a href="{{ url(app()->getLocale() . '/') }}"
                               class="btn-outline-custom mt-3">
                                <i class="bi bi-arrow-left"></i> Back to home
                            </a>
                        @endif
                    </div>
                </div>
            @endforelse
        </div>

        {{-- ================= PAGINATION ================= --}}
        @if($coupons->hasPages())
            <div class="j-pagination-wrapper reveal">
                <div>{{ $coupons->links('pagination::bootstrap-5') }}</div>
            </div>
        @endif

    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ---------- Click counter ---------- */
    window.updateClickCount = function (couponId) {
        fetch('{{ route("update.clicks") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ coupon_id: couponId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const el = document.getElementById('usedCount' + couponId);
                if (el) {
                    el.innerHTML = '<i class="bi bi-people"></i> ' + data.clicks;
                }
            }
        })
        .catch(error => console.error('Error:', error));
    };

    /* ---------- Reliable dropdown toggle (vanilla — no Bootstrap JS needed) ---------- */
    function closeAllMenus(except) {
        document.querySelectorAll('.j-filter-menu.show').forEach(function (m) {
            if (m === except) return;
            m.classList.remove('show');
            const t = m.closest('.j-filter-dropdown')?.querySelector('.j-filter-trigger');
            if (t) t.setAttribute('aria-expanded', 'false');
        });
    }

    document.querySelectorAll('.j-filter-dropdown').forEach(function (dropdown) {
        const trigger = dropdown.querySelector('.j-filter-trigger');
        const menu    = dropdown.querySelector('.j-filter-menu');
        if (!trigger || !menu) return;

        // Make sure Bootstrap's data-api doesn't fight our handler
        trigger.removeAttribute('data-bs-toggle');

        trigger.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            const isOpen = menu.classList.contains('show');
            closeAllMenus(menu);

            if (isOpen) {
                menu.classList.remove('show');
                trigger.setAttribute('aria-expanded', 'false');
            } else {
                menu.classList.add('show');
                trigger.setAttribute('aria-expanded', 'true');
            }
        });
    });

    // Close on outside click
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.j-filter-dropdown')) {
            closeAllMenus();
        }
    });

    // Close on Escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeAllMenus();
    });

    /* ---------- Reveal fallback ---------- */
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
            el.style.transitionDelay = (i % 3) * 60 + 'ms';
            observer.observe(el);
        });
    }
});
</script>
@endpush