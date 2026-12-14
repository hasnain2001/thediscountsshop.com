@extends('layouts.master')

@section('title', __('privacy.title') . ' | ' . config('app.name'))
@section('description', __('privacy.meta_description'))
@section('keywords', 'privacy policy, data protection, cookies, ' . config('app.name'))
@section('author', config('app.name'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/privacy.css') }}">
@endpush

@section('content')
<main class="journal-privacy">

    {{-- ================= HEADER ================= --}}
    <header class="j-legal-header">
        <div class="container text-center position-relative">
            <span class="j-section-label">@lang('privacy.eyebrow')</span>
            <h1>@lang('privacy.title')</h1>
            <p class="j-legal-lead">@lang('privacy.lead')</p>

            <div class="j-updated-pill">
                <i class="bi bi-calendar3"></i>
                @lang('privacy.last_updated', ['date' => now()->format('F d, Y')])
            </div>
        </div>
    </header>

    <div class="container pb-5">

        {{-- ================= BREADCRUMB ================= --}}
        <nav aria-label="breadcrumb" class="reveal">
            <ol class="j-breadcrumb">
                <li>
                    <a href="{{ url(app()->getLocale().'/') }}">
                        <i class="bi bi-house-door"></i> @lang('nav.home')
                    </a>
                </li>
                <li class="sep">/</li>
                <li class="current" aria-current="page">@lang('privacy.title')</li>
            </ol>
        </nav>

        <div class="row g-4 g-lg-5">

            {{-- ================= STICKY TOC (Desktop) ================= --}}
            <aside class="col-lg-3 d-none d-lg-block reveal">
                <div class="j-toc" id="policyToc">
                    <span class="j-toc-label">@lang('privacy.toc_title')</span>
                    <nav class="j-toc-nav">
                        <a href="#sec-collect"    class="j-toc-link active">@lang('privacy.toc_collect')</a>
                        <a href="#sec-use"        class="j-toc-link">@lang('privacy.toc_use')</a>
                        <a href="#sec-security"   class="j-toc-link">@lang('privacy.toc_security')</a>
                        <a href="#sec-cookies"    class="j-toc-link">@lang('privacy.toc_cookies')</a>
                        <a href="#sec-thirdparty" class="j-toc-link">@lang('privacy.toc_thirdparty')</a>
                        <a href="#sec-updates"    class="j-toc-link">@lang('privacy.toc_updates')</a>
                        <a href="#sec-contact"    class="j-toc-link">@lang('privacy.toc_contact')</a>
                    </nav>
                </div>
            </aside>

            {{-- ================= MAIN CONTENT ================= --}}
            <div class="col-12 col-lg-9">

                <article class="j-policy-card reveal">

                    {{-- Card Head --}}
                    <div class="j-policy-card-head">
                        <div class="j-policy-shield">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <h2>@lang('privacy.card_title')</h2>
                    </div>

                    {{-- Transparency Alert --}}
                    <div class="j-policy-alert">
                        <i class="bi bi-info-circle-fill"></i>
                        <p>
                            <strong>@lang('privacy.alert_title')</strong>
                            @lang('privacy.alert_text')
                        </p>
                    </div>

                    {{-- 1. Information We Collect --}}
                    <section class="j-policy-section" id="sec-collect">
                        <div class="j-sec-head">
                            <div class="j-sec-icon">
                                <i class="bi bi-database"></i>
                            </div>
                            <h3>@lang('privacy.sec1_title')</h3>
                        </div>
                        <div class="j-sec-body">
                            <p>@lang('privacy.sec1_intro')</p>
                            <ul class="j-policy-list">
                                <li><strong>@lang('privacy.sec1_li_1_t')</strong> @lang('privacy.sec1_li_1_d')</li>
                                <li><strong>@lang('privacy.sec1_li_2_t')</strong> @lang('privacy.sec1_li_2_d')</li>
                                <li><strong>@lang('privacy.sec1_li_3_t')</strong> @lang('privacy.sec1_li_3_d')</li>
                                <li><strong>@lang('privacy.sec1_li_4_t')</strong> @lang('privacy.sec1_li_4_d')</li>
                            </ul>
                            <p class="mb-0">@lang('privacy.sec1_outro')</p>
                        </div>
                    </section>

                    {{-- 2. How We Use It --}}
                    <section class="j-policy-section" id="sec-use">
                        <div class="j-sec-head">
                            <div class="j-sec-icon j-sec-icon-forest">
                                <i class="bi bi-sliders"></i>
                            </div>
                            <h3>@lang('privacy.sec2_title')</h3>
                        </div>
                        <div class="j-sec-body">
                            <p>@lang('privacy.sec2_intro')</p>
                            <ul class="j-policy-list">
                                <li>@lang('privacy.sec2_li_1')</li>
                                <li>@lang('privacy.sec2_li_2')</li>
                                <li>@lang('privacy.sec2_li_3')</li>
                                <li>@lang('privacy.sec2_li_4')</li>
                                <li>@lang('privacy.sec2_li_5')</li>
                                <li>@lang('privacy.sec2_li_6')</li>
                            </ul>
                            <p class="j-highlight-text mb-0">
                                <i class="bi bi-check2-circle me-1"></i> @lang('privacy.sec2_highlight')
                            </p>
                        </div>
                    </section>

                    {{-- 3. Data Security --}}
                    <section class="j-policy-section" id="sec-security">
                        <div class="j-sec-head">
                            <div class="j-sec-icon">
                                <i class="bi bi-lock"></i>
                            </div>
                            <h3>@lang('privacy.sec3_title')</h3>
                        </div>
                        <div class="j-sec-body">
                            <p>@lang('privacy.sec3_intro')</p>
                            <ul class="j-policy-list">
                                <li><strong>@lang('privacy.sec3_li_1_t')</strong> @lang('privacy.sec3_li_1_d')</li>
                                <li><strong>@lang('privacy.sec3_li_2_t')</strong> @lang('privacy.sec3_li_2_d')</li>
                                <li><strong>@lang('privacy.sec3_li_3_t')</strong> @lang('privacy.sec3_li_3_d')</li>
                                <li><strong>@lang('privacy.sec3_li_4_t')</strong> @lang('privacy.sec3_li_4_d')</li>
                                <li><strong>@lang('privacy.sec3_li_5_t')</strong> @lang('privacy.sec3_li_5_d')</li>
                            </ul>
                            <p class="mb-0">@lang('privacy.sec3_outro')</p>
                        </div>
                    </section>

                    {{-- 4. Cookies --}}
                    <section class="j-policy-section" id="sec-cookies">
                        <div class="j-sec-head">
                            <div class="j-sec-icon j-sec-icon-forest">
                                <i class="bi bi-cookie"></i>
                            </div>
                            <h3>@lang('privacy.sec4_title')</h3>
                        </div>
                        <div class="j-sec-body">
                            <p>@lang('privacy.sec4_intro')</p>
                            <ul class="j-policy-list">
                                <li><strong>@lang('privacy.sec4_li_1_t')</strong> @lang('privacy.sec4_li_1_d')</li>
                                <li><strong>@lang('privacy.sec4_li_2_t')</strong> @lang('privacy.sec4_li_2_d')</li>
                                <li><strong>@lang('privacy.sec4_li_3_t')</strong> @lang('privacy.sec4_li_3_d')</li>
                                <li><strong>@lang('privacy.sec4_li_4_t')</strong> @lang('privacy.sec4_li_4_d')</li>
                            </ul>
                            <p class="mb-0">@lang('privacy.sec4_outro')</p>
                        </div>
                    </section>

                    {{-- 5. Third-Party Links --}}
                    <section class="j-policy-section" id="sec-thirdparty">
                        <div class="j-sec-head">
                            <div class="j-sec-icon">
                                <i class="bi bi-box-arrow-up-right"></i>
                            </div>
                            <h3>@lang('privacy.sec5_title')</h3>
                        </div>
                        <div class="j-sec-body">
                            <p>@lang('privacy.sec5_intro')</p>
                            <ul class="j-policy-list">
                                <li>@lang('privacy.sec5_li_1')</li>
                                <li>@lang('privacy.sec5_li_2')</li>
                                <li>@lang('privacy.sec5_li_3')</li>
                                <li>@lang('privacy.sec5_li_4')</li>
                            </ul>
                            <p class="mb-0">@lang('privacy.sec5_outro')</p>
                        </div>
                    </section>

                    {{-- 6. Policy Updates --}}
                    <section class="j-policy-section" id="sec-updates">
                        <div class="j-sec-head">
                            <div class="j-sec-icon j-sec-icon-forest">
                                <i class="bi bi-arrow-repeat"></i>
                            </div>
                            <h3>@lang('privacy.sec6_title')</h3>
                        </div>
                        <div class="j-sec-body">
                            <p>@lang('privacy.sec6_intro')</p>
                            <ul class="j-policy-list">
                                <li>@lang('privacy.sec6_li_1')</li>
                                <li>@lang('privacy.sec6_li_2')</li>
                                <li>@lang('privacy.sec6_li_3')</li>
                                <li>@lang('privacy.sec6_li_4')</li>
                            </ul>
                            <p class="mb-0">@lang('privacy.sec6_outro')</p>
                        </div>
                    </section>

                    {{-- 7. Contact --}}
                    <section class="j-policy-section j-policy-contact mb-0" id="sec-contact">
                        <div class="j-sec-head">
                            <div class="j-sec-icon">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <h3>@lang('privacy.sec7_title')</h3>
                        </div>
                        <div class="j-sec-body">
                            <p>@lang('privacy.sec7_intro')</p>
                            <ul class="j-policy-list">
                                <li>
                                    <strong>@lang('privacy.sec7_li_1_t')</strong>
                                    <a href="mailto:@lang('privacy.sec7_li_1_d')" class="j-contact-link">
                                        @lang('privacy.sec7_li_1_d')
                                    </a>
                                </li>
                                <li><strong>@lang('privacy.sec7_li_2_t')</strong> @lang('privacy.sec7_li_2_d')</li>
                                <li><strong>@lang('privacy.sec7_li_3_t')</strong> @lang('privacy.sec7_li_3_d')</li>
                                <li><strong>@lang('privacy.sec7_li_4_t')</strong> @lang('privacy.sec7_li_4_d')</li>
                            </ul>
                            <p class="mb-0">@lang('privacy.sec7_outro')</p>
                        </div>
                    </section>

                    {{-- Back to Home --}}
                    <div class="j-policy-footer">
                        <a href="{{ url(app()->getLocale() . '/') }}" class="btn-outline-custom">
                            <i class="bi bi-arrow-left"></i> @lang('privacy.back_home')
                        </a>
                    </div>

                </article>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ---------- Reveal on scroll (fallback) ---------- */
    if ('IntersectionObserver' in window && !document.querySelector('.reveal.in')) {
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });

        document.querySelectorAll('.reveal').forEach((el, i) => {
            el.style.transitionDelay = (i % 4) * 60 + 'ms';
            revealObserver.observe(el);
        });
    }

    /* ---------- Sticky TOC active-link highlighting ---------- */
    const tocLinks = document.querySelectorAll('.j-toc-link');
    const sections = Array.from(tocLinks).map(link => {
        const id = link.getAttribute('href');
        return document.querySelector(id);
    }).filter(Boolean);

    if (sections.length && 'IntersectionObserver' in window) {
        const tocObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const id = '#' + entry.target.id;
                    tocLinks.forEach(l => {
                        l.classList.toggle('active', l.getAttribute('href') === id);
                    });
                }
            });
        }, {
            rootMargin: '-20% 0px -65% 0px',
            threshold: 0
        });

        sections.forEach(sec => tocObserver.observe(sec));
    }

    /* ---------- Smooth scroll for TOC links ---------- */
    tocLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (!target) return;
            e.preventDefault();
            const offset = 90; // sticky navbar offset
            const y = target.getBoundingClientRect().top + window.scrollY - offset;
            window.scrollTo({ top: y, behavior: 'smooth' });
        });
    });

    /* ---------- Back button subtle tap ---------- */
    const backBtn = document.querySelector('.j-policy-footer .btn-outline-custom');
    if (backBtn) {
        backBtn.addEventListener('mousedown', function () {
            this.style.transform = 'scale(0.97)';
        });
        ['mouseup', 'mouseleave'].forEach(evt => {
            backBtn.addEventListener(evt, function () {
                this.style.transform = '';
            });
        });
    }
});
</script>
@endpush