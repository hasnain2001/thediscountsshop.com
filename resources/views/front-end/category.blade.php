@extends('layouts.master')

@section('title', 'Explore Topics & Categories | ' . config('app.name'))
@section('description', 'Browse all topics and categories — stories, guides and inspiration across ' . config('app.name') . '.')
@section('keywords', 'categories, topics, stories, guides, ' . config('app.name'))
@section('author', config('app.name'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/categories.css') }}">
@endpush

@section('content')
<main class="journal-categories">

    {{-- ================= HEADER ================= --}}
    <header class="j-cat-index-header">
        <div class="container text-center position-relative">

            {{-- Schema.org Breadcrumb --}}
            <nav aria-label="breadcrumb" itemscope itemtype="https://schema.org/BreadcrumbList">
                <ol class="j-breadcrumb" itemscope>
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <a href="{{ url(app()->getLocale() . '/') }}" itemprop="item">
                            <i class="bi bi-house-door"></i>
                            <span itemprop="name">@lang('nav.home')</span>
                        </a>
                        <meta itemprop="position" content="1" />
                    </li>
                    <li class="sep">/</li>
                    <li class="current" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <span itemprop="name">@lang('nav.cateories')</span>
                        <meta itemprop="position" content="2" />
                    </li>
                </ol>
            </nav>

            <span class="j-section-label">Browse by topic</span>
            <h1 itemprop="headline">Explore the journal</h1>
            <p class="j-cat-index-lead" itemprop="description">
                Every story we publish lives inside one of these topics — pick a thread and follow it.
            </p>

            {{-- Stats strip --}}
            <div class="j-cat-stats">
                <div class="j-cat-stat">
                    <div class="j-cat-stat-icon">
                        <i class="bi bi-grid-3x3-gap"></i>
                    </div>
                    <div>
                        <div class="j-cat-stat-num">{{ count($categories) }}</div>
                        <div class="j-cat-stat-label">Categories</div>
                    </div>
                </div>
                <div class="j-cat-stat">
                    <div class="j-cat-stat-icon j-cat-stat-icon-forest">
                        <i class="bi bi-journal-text"></i>
                    </div>
                    <div>
                        <div class="j-cat-stat-num">{{ $totalBlogs ?? $categories->sum(fn($c) => $c->blogs()->count()) }}</div>
                        <div class="j-cat-stat-label">Stories</div>
                    </div>
                </div>
                <div class="j-cat-stat">
                    <div class="j-cat-stat-icon">
                        <i class="bi bi-book"></i>
                    </div>
                    <div>
                        <div class="j-cat-stat-num">Weekly</div>
                        <div class="j-cat-stat-label">New posts</div>
                    </div>
                </div>
            </div>

        </div>
    </header>

    <div class="container pb-5">

        {{-- ================= CATEGORIES GRID ================= --}}
        <section itemscope itemtype="https://schema.org/ItemList">

            @if($categories->count())
                <div class="row g-4">
                    @foreach($categories as $category)
                        <div class="col-12 col-sm-6 col-lg-4 col-xl-3 reveal"
                             style="transition-delay: {{ min($loop->index * 55, 400) }}ms">

                            <article class="j-cat-card"
                                     itemprop="itemListElement"
                                     itemscope
                                     itemtype="https://schema.org/CategoryCode">

                                <div class="j-cat-media">
                                    @if($category->image)
                                        <img src="{{ $category->image_url }}"
                                             alt="{{ $category->name }}"
                                             itemprop="image"
                                             loading="lazy"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='grid';">
                                        <span class="j-cat-fallback" style="display:none;">
                                            <i class="bi bi-tag"></i>
                                        </span>
                                    @else
                                        <span class="j-cat-fallback">
                                            <i class="bi bi-tag"></i>
                                        </span>
                                    @endif
                                </div>

                                <div class="j-cat-body">
                                    <h2 class="j-cat-name" itemprop="name">{{ $category->name }}</h2>

                                    <div class="j-cat-count">
                                        <i class="bi bi-journal-text"></i>
                                        <span>
                                            {{ $category->blogs()->count() }} {{ Str::plural('story', $category->blogs()->count()) }}
                                        </span>
                                    </div>

                                    @if($category->description)
                                        <p class="j-cat-desc">{{ Str::limit($category->description, 80) }}</p>
                                    @endif

                                    <meta itemprop="url" content="{{ route('category.detail', ['slug' => $category->slug]) }}">

                                    <a href="{{ route('category.detail', ['slug' => $category->slug]) }}"
                                       class="j-cat-link"
                                       aria-label="Explore {{ $category->name }}"
                                       itemprop="url">
                                        @lang('message.View more')
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </article>

                        </div>
                    @endforeach
                </div>
            @else
                {{-- ================= EMPTY STATE ================= --}}
                <div class="j-empty-state reveal">
                    <div class="j-empty-icon">
                        <i class="bi bi-grid-3x3-gap"></i>
                    </div>
                    <h4>No categories yet</h4>
                    <p>We haven't organised our stories into topics yet — check back soon.</p>
                    <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}" class="btn-primary-custom mt-3">
                        <i class="bi bi-book"></i> Browse all stories
                    </a>
                </div>
            @endif

        </section>

        {{-- ================= SEO CONTENT ================= --}}
        <section class="j-seo-content reveal" aria-labelledby="seo-title">
            <span class="j-section-label">About the journal</span>
            <h2 id="seo-title" class="j-seo-title">A quiet corner of the web</h2>
            <div class="j-seo-text">
                <p>
                    {{ config('app.name') }} is a journal built on curiosity, clarity and care. Every story
                    we publish lives inside one of the topics above — from slow rituals and home design to
                    travel notes, culture, and practical guides.
                </p>
                <p>
                    Pick a thread that sounds interesting, or browse everything we've written so far.
                    New stories are added weekly, always edited for clarity and accuracy before they
                    reach you.
                </p>
            </div>
            <div class="j-seo-cta">
                <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}" class="btn-primary-custom">
                    <i class="bi bi-book"></i> Browse all stories
                </a>
                <a href="{{ url(app()->getLocale() . '/') }}" class="btn-outline-custom">
                    <i class="bi bi-house-door"></i> Back to homepage
                </a>
            </div>
        </section>

    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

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

        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    } else {
        document.querySelectorAll('.reveal').forEach(el => el.classList.add('in'));
    }

});
</script>
@endpush