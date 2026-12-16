@extends('layouts.master')

{{-- ================= PAGE TITLE ================= --}}
@section('title')
    @if (!empty($category->meta_title))
        {{ ucwords($category->meta_title) }} — Stories & Guides | {{ config('app.name') }}
    @elseif (!empty($category->title))
        {{ ucwords($category->title) }} — Stories & Guides | {{ config('app.name') }}
    @else
        {{ ucwords($category->name) }} — Stories & Guides | {{ config('app.name') }}
    @endif
@endsection

{{-- ================= META DESCRIPTION ================= --}}
@section('description')
    @if (!empty($category->meta_description))
        {{ ucfirst($category->meta_description) }}
    @else
        Explore stories, guides and inspiration in {{ ucwords($category->name) }} from {{ config('app.name') }}.
    @endif
@endsection

{{-- ================= META KEYWORDS ================= --}}
@section('keywords')
    @if (!empty($category->meta_keywords))
        {{ strtolower($category->meta_keywords) }}
    @else
        {{ strtolower($category->name) }}, {{ strtolower($category->name) }} stories,
        {{ strtolower($category->name) }} guides, {{ strtolower($category->name) }} articles,
        {{ config('app.name') }}
    @endif
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/category-detail.css') }}">
@endpush

@section('content')
<main class="journal-category">

    {{-- ================= HEADER ================= --}}
    <header class="j-cat-header">
        <div class="container text-center position-relative">

            <nav aria-label="breadcrumb" class="j-cat-breadcrumb">
                <a href="{{ url(app()->getLocale() . '/') }}">
                    <i class="bi bi-house-door"></i> @lang('nav.home')
                </a>
                <span class="sep">/</span>
                <a href="{{ route('category.index', ['lang' => app()->getLocale()]) }}">
                    <i class="bi bi-grid-3x3-gap"></i> @lang('nav.cateories')
                </a>
                <span class="sep">/</span>
                <span class="current">{{ $category->name }}</span>
            </nav>

            <span class="j-section-label">Topic</span>
            <h1>{{ $category->name }}</h1>

            @if($category->description)
                <p class="j-cat-lead">{{ Str::limit($category->description, 200) }}</p>
            @endif

            <div class="j-cat-stats">
                <span class="j-cat-stat">
                    <i class="bi bi-journal-text"></i>
                    {{ $relatedblogs->count() }} {{ Str::plural('story', $relatedblogs->count()) }}
                </span>
            </div>

        </div>
    </header>

    <div class="container pb-5">

        {{-- ================= BLOG LIST ================= --}}
        <section>
            @if($relatedblogs->count() > 0)
                <div class="row g-4">
                    @foreach ($relatedblogs as $blog)
                        <div class="col-12 col-md-6 col-lg-4 reveal"
                             style="transition-delay: {{ min($loop->index * 60, 360) }}ms">
                            <a href="{{ route('blog.detail', ['slug' => Str::slug($blog->slug)]) }}"
                               class="j-blog-card">

                                <div class="j-blog-media">
                                    <img src="{{ $blog->image_url }}"
                                         alt="{{ $blog->name }}"
                                         loading="lazy"
                                         onerror="this.src='{{ asset('assets/img/no-image-found.png') }}'">
                                </div>

                                <div class="j-blog-body">
                                    <div class="j-blog-meta">
                                        <span>
                                            <i class="bi bi-calendar3"></i>
                                            {{ $blog->created_at->format('M d, Y') }}
                                        </span>
                                        <span>
                                            <i class="bi bi-clock"></i>
                                            {{ max(1, ceil(str_word_count(strip_tags($blog->description ?? $blog->content ?? '')) / 200)) }} min
                                        </span>
                                    </div>

                                    <h3 class="j-blog-title">
                                        {{ Str::limit($blog->name ?? $blog->title, 70) }}
                                    </h3>

                                    @if($blog->description)
                                        <p class="j-blog-excerpt">
                                            {{ Str::limit(strip_tags($blog->description), 100) }}
                                        </p>
                                    @endif

                                    <span class="j-blog-link">
                                        @lang('welcome.Read More') <i class="bi bi-arrow-right"></i>
                                    </span>
                                </div>

                            </a>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination if controller uses paginate() --}}
                @if(method_exists($relatedblogs, 'hasPages') && $relatedblogs->hasPages())
                    <div class="j-pagination-wrapper reveal">
                        <div class="j-pagination-info">
                            Showing
                            <span>{{ $relatedblogs->firstItem() }}</span>
                            to
                            <span>{{ $relatedblogs->lastItem() }}</span>
                            of
                            <span>{{ $relatedblogs->total() }}</span>
                        </div>
                        <div>{{ $relatedblogs->links('pagination::bootstrap-5') }}</div>
                    </div>
                @endif

            @else
                {{-- ================= EMPTY STATE ================= --}}
                <div class="j-empty-state reveal">
                    <div class="j-empty-icon">
                        <i class="bi bi-journal-x"></i>
                    </div>
                    <h4>No stories in this category yet</h4>
                    <p>
                        We haven’t published anything in <strong>{{ $category->name }}</strong> yet — check back soon,
                        or browse our latest stories across all topics.
                    </p>
                    <div class="j-empty-actions">
                        <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}" class="btn-primary-custom">
                            <i class="bi bi-book"></i> Browse all stories
                        </a>
                        <a href="{{ route('category.index', ['lang' => app()->getLocale()]) }}" class="btn-outline-custom">
                            <i class="bi bi-grid-3x3-gap"></i> Explore topics
                        </a>
                    </div>
                </div>
            @endif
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

        document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));
    } else {
        document.querySelectorAll('.reveal').forEach(el => el.classList.add('in'));
    }

});
</script>
@endpush