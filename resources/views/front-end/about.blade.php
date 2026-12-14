@extends('layouts.master')

@section('title', __('about.title') . ' — ' . date('Y') . ' | ' . config('app.name'))
@section('description', __('about.lead'))
@section('keywords', 'about us, our story, editorial journal, blog, ' . config('app.name'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/about.css') }}">
@endpush

@section('content')
<main class="journal-about">

    {{-- ================= HEADER ================= --}}
    <header class="j-about-header">
        <div class="container text-center position-relative">
            <span class="j-section-label">@lang('about.eyebrow')</span>
            <h1>@lang('about.title')</h1>
            <p class="j-about-lead">@lang('about.lead')</p>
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
                <li class="current" aria-current="page">@lang('nav.about')</li>
            </ol>
        </nav>

        {{-- ================= INTRO ================= --}}
        <section class="j-about-card reveal">
            <span class="j-section-label">@lang('about.intro_label')</span>
            <h2 class="j-about-heading">@lang('about.intro_heading')</h2>
            <div class="j-about-text">
                <h3>@lang('about.intro_subheading')</h3>
                <p>@lang('about.intro_paragraph')</p>
            </div>
        </section>

        {{-- ================= MISSION & VISION ================= --}}
        <div class="row g-4 my-2">
            <div class="col-md-6 reveal">
                <div class="j-mv-card">
                    <div class="j-mv-icon">
                        <i class="bi bi-bullseye"></i>
                    </div>
                    <h3>@lang('about.mission_title')</h3>
                    <p>@lang('about.mission_text')</p>
                </div>
            </div>
            <div class="col-md-6 reveal">
                <div class="j-mv-card">
                    <div class="j-mv-icon">
                        <i class="bi bi-eye"></i>
                    </div>
                    <h3>@lang('about.vision_title')</h3>
                    <p>@lang('about.vision_text')</p>
                </div>
            </div>
        </div>

        {{-- ================= WHAT SETS US APART ================= --}}
        <section class="j-about-card reveal">
            <span class="j-section-label">@lang('about.difference_label')</span>
            <h2 class="j-about-heading">@lang('about.difference_heading')</h2>
            <p class="j-about-lead-text">@lang('about.difference_lead')</p>

            <div class="j-about-grid">
                <div class="j-about-block">
                    <h3>@lang('about.block_1_title')</h3>
                    <p>@lang('about.block_1_text')</p>
                </div>
                <div class="j-about-block">
                    <h3>@lang('about.block_2_title')</h3>
                    <p>@lang('about.block_2_text')</p>
                </div>
                <div class="j-about-block">
                    <h3>@lang('about.block_3_title')</h3>
                    <p>@lang('about.block_3_text')</p>
                </div>
                <div class="j-about-block">
                    <h3>@lang('about.block_4_title')</h3>
                    <p>@lang('about.block_4_text_1')</p>
                    <p>@lang('about.block_4_text_2')</p>
                </div>
            </div>
        </section>

        {{-- ================= WHY READERS STAY ================= --}}
        <section class="j-about-card reveal">
            <span class="j-section-label">@lang('about.why_label')</span>
            <h2 class="j-about-heading">@lang('about.why_heading')</h2>
            <p class="j-about-lead-text">@lang('about.why_lead')</p>

            <ul class="j-feature-list">
                <li>
                    <span class="check"><i class="bi bi-check-lg"></i></span>
                    @lang('about.why_point_1')
                </li>
                <li>
                    <span class="check"><i class="bi bi-check-lg"></i></span>
                    @lang('about.why_point_2')
                </li>
                <li>
                    <span class="check"><i class="bi bi-check-lg"></i></span>
                    @lang('about.why_point_3')
                </li>
                <li>
                    <span class="check"><i class="bi bi-check-lg"></i></span>
                    @lang('about.why_point_4')
                </li>
            </ul>
        </section>

        {{-- ================= STATS ================= --}}
        <section class="j-stats-section reveal">
            <div class="text-center mb-4">
                <span class="j-section-label" style="color: rgba(255,255,255,.7);">@lang('about.stats_label')</span>
                <h2 class="j-stats-heading">@lang('about.stats_heading')</h2>
                <p class="j-stats-sub">@lang('about.stats_lead')</p>
            </div>

            <div class="j-stats-grid">
                <div class="j-stat">
                    <div class="j-stat-num" data-count="10000">10,000+</div>
                    <div class="j-stat-label">@lang('about.stat_1_label')</div>
                </div>
                <div class="j-stat">
                    <div class="j-stat-num" data-count="5000">5,000+</div>
                    <div class="j-stat-label">@lang('about.stat_2_label')</div>
                </div>
                <div class="j-stat">
                    <div class="j-stat-num" data-count="1000">1M+</div>
                    <div class="j-stat-label">@lang('about.stat_3_label')</div>
                </div>
                <div class="j-stat">
                    <div class="j-stat-num" data-count="200">200+</div>
                    <div class="j-stat-label">@lang('about.stat_4_label')</div>
                </div>
            </div>
        </section>

        {{-- ================= VALUES ================= --}}
        <section class="j-about-card reveal">
            <span class="j-section-label">@lang('about.values_label')</span>
            <h2 class="j-about-heading">@lang('about.values_heading')</h2>

            <div class="row g-4 mt-2">
                <div class="col-12 col-sm-6 col-lg-3 reveal">
                    <div class="j-value-card">
                        <div class="j-value-icon"><i class="bi bi-heart"></i></div>
                        <h4>@lang('about.value_1_title')</h4>
                        <p>@lang('about.value_1_text')</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3 reveal">
                    <div class="j-value-card">
                        <div class="j-value-icon"><i class="bi bi-shield-check"></i></div>
                        <h4>@lang('about.value_2_title')</h4>
                        <p>@lang('about.value_2_text')</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3 reveal">
                    <div class="j-value-card">
                        <div class="j-value-icon"><i class="bi bi-people"></i></div>
                        <h4>@lang('about.value_3_title')</h4>
                        <p>@lang('about.value_3_text')</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3 reveal">
                    <div class="j-value-card">
                        <div class="j-value-icon"><i class="bi bi-lightbulb"></i></div>
                        <h4>@lang('about.value_4_title')</h4>
                        <p>@lang('about.value_4_text')</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- ================= CTA ================= --}}
        <section class="j-cta-section reveal">
            <div class="j-cta-inner">
                <span class="j-section-label">@lang('about.cta_label')</span>
                <h3>@lang('about.cta_heading')</h3>
                <p>@lang('about.cta_lead')</p>
                <div class="j-cta-buttons">
                    <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}" class="btn-primary-custom">
                        <i class="bi bi-book"></i> @lang('about.cta_btn_stories')
                    </a>
                    <a href="{{ route('category.index', ['lang' => app()->getLocale()]) }}" class="btn-outline-custom">
                        <i class="bi bi-grid-3x3-gap"></i> @lang('about.cta_btn_topics')
                    </a>
                </div>
            </div>
        </section>

    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ---------- Animated stat counters ---------- */
    const statNumbers = document.querySelectorAll('.j-stat-num');

    const animateValue = (element, start, end, duration) => {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const value = Math.floor(progress * (end - start) + start);
            element.textContent = value.toLocaleString() + '+';
            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                element.textContent = element.getAttribute('data-final') || (value.toLocaleString() + '+');
            }
        };
        window.requestAnimationFrame(step);
    };

    statNumbers.forEach(stat => {
        stat.setAttribute('data-final', stat.textContent.trim());

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = parseInt(entry.target.getAttribute('data-count'));
                    if (!isNaN(target)) animateValue(entry.target, 0, target, 1800);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        observer.observe(stat);
    });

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
});
</script>
@endpush