@extends('layouts.master')

@section('title', 'Exclusive Coupon Codes | ' . config('app.name'))
@section('description', 'Handpicked coupon codes and offers from brands worth your attention.')
@section('keywords', 'coupon codes, discount codes, promo codes, offers, vouchers, ' . config('app.name'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/coupon.css') }}">
@endpush

@section('content')
<main class="journal-coupons">

    {{-- ================= HEADER ================= --}}
    <header class="j-coupon-header">
        <div class="container text-center position-relative">
            <span class="j-section-label">Verified Offers</span>
            <h1>@lang('message.Exclusive Coupon Codes')</h1>
            <p class="j-coupon-lead">
                @lang('message.Save money with our verified discount codes for your favorite online stores')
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
                    <i class="bi bi-ticket-perforated me-1"></i> Coupons
                </li>
            </ol>
        </nav>

        {{-- ================= COUPON LIST ================= --}}
        <div class="row g-4">
            @forelse ($coupons as $coupon)
                <div class="col-12 col-lg-6 reveal">
                    <article class="j-coupon-card">

                        {{-- --- Left: Store logo --- --}}
                        <div class="j-coupon-logo">
                            @if ($coupon->stores->image)
                                <a href="{{ route('store.detail', ['slug' => Str::slug($coupon->stores->slug)]) }}">
                                    <img src="{{ $coupon->stores->image_url }}"
                                         alt="{{ $coupon->stores->name }}"
                                         loading="lazy"
                                         onerror="this.src='{{ asset('assets/img/no-image-found.png') }}'">
                                </a>
                            @else
                                <i class="bi bi-shop"></i>
                            @endif
                        </div>

                        {{-- --- Middle: Details --- --}}
                        <div class="j-coupon-info">

                            @if ($coupon->authentication && $coupon->authentication !== 'No Auth')
                                <span class="j-coupon-badge">
                                    <i class="bi bi-shield-check"></i>
                                    {{ $coupon->authentication }}
                                </span>
                            @endif

                            <h3 class="j-coupon-name">{{ $coupon->name }}</h3>

                            @if ($coupon->description)
                                <p class="j-coupon-desc">{{ $coupon->description }}</p>
                            @endif

                            <div class="j-coupon-meta">
                                <span class="j-meta-item">
                                    <i class="bi bi-clock"></i>
                                    @lang('message.Expires')
                                    {{ \Carbon\Carbon::parse($coupon->ending_date)->format('M d, Y') }}
                                </span>
                                <span class="j-meta-item" id="usedCount{{ $coupon->id }}">
                                    <i class="bi bi-people"></i>
                                    @lang('welcome.used') {{ $coupon->clicks ?? 0 }} times
                                </span>
                            </div>
                        </div>

                        {{-- --- Right: Actions --- --}}
                        <div class="j-coupon-actions">
                            @if ($coupon->code)
                                <button type="button"
                                        class="j-btn-primary"
                                        onclick="handleRevealCode(event, {{ $coupon->id }}, '{{ $coupon->code }}', '{{ $coupon->name }}', '{{ $coupon->stores->image_url }}', '{{ $coupon->stores->destination_url }}', '{{ $coupon->stores->name }}')">
                                    <i class="bi bi-ticket-perforated"></i>
                                    @lang('welcome.Get Code')
                                </button>
                            @else
                                <a href="{{ $coupon->stores->destination_url }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="j-btn-primary j-btn-forest"
                                   onclick="updateClickCount({{ $coupon->id }})">
                                    <i class="bi bi-lightning-charge-fill"></i>
                                    @lang('welcome.View Deal')
                                </a>
                            @endif

                            <a href="{{ route('store.detail', ['slug' => Str::slug($coupon->stores->slug)]) }}"
                               class="j-btn-outline">
                                <i class="bi bi-shop"></i>
                                @lang('welcome.More Offers')
                            </a>
                        </div>

                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="j-empty-state reveal">
                        <div class="j-empty-icon">
                            <i class="bi bi-ticket-perforated"></i>
                        </div>
                        <h4>No coupons available yet</h4>
                        <p>@lang('message.No coupons found. Please check back later for new deals.')</p>
                        <a href="{{ url(app()->getLocale() . '/') }}" class="btn-outline-custom mt-3">
                            <i class="bi bi-arrow-left"></i> Back to home
                        </a>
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

{{-- ================= COUPON MODAL ================= --}}
<div class="modal fade" id="couponModal" tabindex="-1" aria-labelledby="couponModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content j-coupon-modal">

            <div class="modal-header j-modal-header">
                <div class="j-modal-badge-wrap">
                    <span class="j-modal-badge">
                        <i class="bi bi-lightning-charge-fill"></i> Exclusive offer
                    </span>
                </div>
                <button type="button" class="btn-close btn-close-white ms-auto"
                        data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body j-modal-body text-center">
                <div class="j-modal-logo">
                    <img src="" alt="Store logo" id="storeImage">
                </div>

                <h5 class="j-modal-title" id="couponName"></h5>

                <div class="j-modal-code-block">
                    <p class="j-modal-code-label">
                        <i class="bi bi-tag"></i> Your coupon code
                    </p>
                    <div class="j-modal-code-row">
                        <span id="couponCode" class="j-modal-code"></span>
                        <button type="button" class="j-modal-copy-btn" onclick="copyToClipboard()" aria-label="Copy code">
                            <i class="bi bi-clipboard"></i>
                        </button>
                    </div>
                    <p id="copyMessage" class="j-modal-copied" style="display: none;">
                        <i class="bi bi-check-circle-fill"></i> Copied to clipboard!
                    </p>
                </div>

                <p class="j-modal-hint">
                    <i class="bi bi-info-circle"></i> Use this code at checkout on
                    <a href="" id="couponUrl" class="j-modal-hint-link"></a>
                </p>
            </div>

            <div class="modal-footer j-modal-footer">
                <a href="" id="storeLink" target="_blank" rel="noopener" class="j-modal-cta">
                    <i class="bi bi-box-arrow-up-right"></i> Go to store
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let couponModal = null;

    document.addEventListener('DOMContentLoaded', function () {
        couponModal = new bootstrap.Modal(document.getElementById('couponModal'));

        /* Reveal on scroll (fallback if journal.js not loaded) */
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
                el.style.transitionDelay = (i % 4) * 60 + 'ms';
                observer.observe(el);
            });
        }
    });

    function handleRevealCode(event, couponId, couponCode, couponName, storeImage, destinationUrl, storeName) {
        event.preventDefault();

        document.getElementById('couponCode').textContent = couponCode;
        document.getElementById('couponName').textContent = couponName;
        document.getElementById('storeImage').src = storeImage;
        document.getElementById('couponUrl').href = destinationUrl;
        document.getElementById('couponUrl').textContent = storeName;
        document.getElementById('storeLink').href = destinationUrl;

        updateClickCount(couponId);

        if (couponModal) {
            couponModal.show();
            setTimeout(function () {
                window.open(destinationUrl, '_blank');
            }, 500);
        } else {
            window.open(destinationUrl, '_blank');
        }
    }

    function updateClickCount(couponId) {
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
                const usedCountElement = document.getElementById('usedCount' + couponId);
                if (usedCountElement) {
                    usedCountElement.innerHTML =
                        '<i class="bi bi-people"></i> @lang("welcome.used") ' + data.clicks + ' times';
                }
            }
        })
        .catch(error => console.error('Error:', error));
    }

    function copyToClipboard() {
        const code = document.getElementById('couponCode').textContent;
        navigator.clipboard.writeText(code).then(() => {
            const copyMessage = document.getElementById('copyMessage');
            copyMessage.style.display = 'block';
            setTimeout(() => {
                copyMessage.style.display = 'none';
            }, 3000);
        });
    }
</script>
@endpush