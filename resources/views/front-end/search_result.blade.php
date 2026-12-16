@extends('layouts.master')

@section('title', ($query !== '' ? 'Search: ' . $query : 'Search') . ' | ' . config('app.name'))
@section('description', 'Search results for "' . $query . '" on ' . config('app.name'))
@section('keywords', 'search, ' . $query . ', blogs, categories, ' . config('app.name'))
@section('author', config('app.name'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/search.css') }}">
@endpush

@section('content')
<main class="journal-search">

    {{-- ================= HEADER ================= --}}
    <header class="j-search-header">
        <div class="container position-relative">
            <div class="j-search-head-top">
                <span class="j-section-label">Search the journal</span>
                @if($query !== '')
                    <span class="j-search-summary">
                        <i class="bi bi-collection"></i>
                        {{ $totalBlogs + $totalCategories }} results
                    </span>
                @endif
            </div>

            <h1>
                @if($query !== '')
                    Results for <span class="italic-accent">“{{ $query }}”</span>
                @else
                    What are you looking for?
                @endif
            </h1>

            {{-- Refine search form --}}
            <form action="{{ route('search') }}" method="GET" class="j-search-form" role="search">
                <i class="bi bi-search j-search-icon"></i>
                <input type="search"
                       name="query"
                       id="searchQueryInput"
                       value="{{ $query }}"
                       placeholder="Search stories, guides, topics…"
                       aria-label="Search"
                       autocomplete="off">
                <button type="button"
                        class="j-search-clear {{ $query !== '' ? '' : 'd-none' }}"
                        id="clearSearch"
                        aria-label="Clear search">
                    <i class="bi bi-x-lg"></i>
                </button>
                <button type="submit" class="j-search-submit">
                    Search <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </form>

            {{-- Quick suggestion chips --}}
            <div class="j-search-quick">
                <span>Try:</span>
                <a href="{{ route('search_results', ['query' => 'home']) }}">Home</a>
                <a href="{{ route('search_results', ['query' => 'lifestyle']) }}">Lifestyle</a>
                <a href="{{ route('search_results', ['query' => 'guides']) }}">Guides</a>
                <a href="{{ route('search_results', ['query' => 'wellbeing']) }}">Wellbeing</a>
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
                <li class="current" aria-current="page">Search</li>
            </ol>
        </nav>

        {{-- ================= TABS ================= --}}
        @if($query !== '')
        <div class="j-search-tabs reveal" role="tablist">
            <a href="{{ route('search_results', ['query' => $query, 'type' => 'all']) }}"
               class="j-search-tab {{ $searchType === 'all' ? 'active' : '' }}"
               role="tab" aria-selected="{{ $searchType === 'all' ? 'true' : 'false' }}">
                <i class="bi bi-grid"></i> All
                <span class="j-tab-count">{{ $totalBlogs + $totalCategories }}</span>
            </a>
            <a href="{{ route('search_results', ['query' => $query, 'type' => 'blogs']) }}"
               class="j-search-tab {{ $searchType === 'blogs' ? 'active' : '' }}"
               role="tab" aria-selected="{{ $searchType === 'blogs' ? 'true' : 'false' }}">
                <i class="bi bi-journal-text"></i> Blogs
                <span class="j-tab-count">{{ $totalBlogs }}</span>
            </a>
            <a href="{{ route('search_results', ['query' => $query, 'type' => 'categories']) }}"
               class="j-search-tab {{ $searchType === 'categories' ? 'active' : '' }}"
               role="tab" aria-selected="{{ $searchType === 'categories' ? 'true' : 'false' }}">
                <i class="bi bi-grid-3x3-gap"></i> Categories
                <span class="j-tab-count">{{ $totalCategories }}</span>
            </a>
        </div>
        @endif

        {{-- ================= EMPTY QUERY ================= --}}
        @if($query === '')
            <div class="j-empty-state reveal">
                <div class="j-empty-icon j-float">
                    <i class="bi bi-search"></i>
                </div>
                <h4>Start typing to search</h4>
                <p>Enter a keyword above to explore stories, guides, and topics across the journal.</p>
                <div class="j-empty-actions">
                    <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}" class="btn-primary-custom">
                        <i class="bi bi-book"></i> Browse all stories
                    </a>
                    <a href="{{ route('category.index', ['lang' => app()->getLocale()]) }}" class="btn-outline-custom">
                        <i class="bi bi-grid-3x3-gap"></i> Explore topics
                    </a>
                </div>
            </div>

        {{-- ================= NO RESULTS ================= --}}
        @elseif($searchType === 'all' && $totalBlogs === 0 && $totalCategories === 0)
            <div class="j-empty-state reveal">
                <div class="j-empty-icon j-float">
                    <i class="bi bi-emoji-frown"></i>
                </div>
                <h4>No results for “{{ $query }}”</h4>
                <p>Try a different keyword, check your spelling, or browse our latest stories and topics instead.</p>

                <div class="j-empty-actions">
                    <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}" class="btn-outline-custom">
                        <i class="bi bi-book"></i> Browse blogs
                    </a>
                    <a href="{{ route('category.index', ['lang' => app()->getLocale()]) }}" class="btn-outline-custom">
                        <i class="bi bi-grid-3x3-gap"></i> Browse categories
                    </a>
                </div>

                <div class="j-suggestion-chips">
                    <span>Popular searches:</span>
                    <a href="{{ route('search_results', ['query' => 'stories']) }}">Stories</a>
                    <a href="{{ route('search_results', ['query' => 'guides']) }}">Guides</a>
                    <a href="{{ route('search_results', ['query' => 'home']) }}">Home</a>
                    <a href="{{ route('search_results', ['query' => 'lifestyle']) }}">Lifestyle</a>
                </div>
            </div>

        {{-- ================= RESULTS ================= --}}
        @else

            {{-- ---------- BLOGS ---------- --}}
            @if(in_array($searchType, ['all', 'blogs']))
                <section class="j-search-section">
                    <div class="j-section-head reveal">
                        <div>
                            <span class="j-section-label">Stories &amp; Guides</span>
                            <h2>
                                Blog results
                                <span class="j-head-count">{{ $totalBlogs }}</span>
                            </h2>
                        </div>
                        @if($searchType === 'all' && $totalBlogs > $blogs->count())
                            <a href="{{ route('search_results', ['query' => $query, 'type' => 'blogs']) }}" class="link-arrow">
                                View all {{ $totalBlogs }} <i class="bi bi-arrow-right"></i>
                            </a>
                        @endif
                    </div>

                    @if($blogs->count())
                        <div class="row g-4">
                            @foreach($blogs as $blog)
                                <div class="col-12 col-md-6 col-lg-4 reveal"
                                     style="transition-delay: {{ min($loop->index * 70, 420) }}ms">
                                    <a href="{{ route('blog.detail', ['slug' => $blog->slug]) }}" class="j-post-card">
                                        <div class="j-post-media">
                                            <img src="{{ $blog->image_url }}"
                                                 alt="{{ $blog->name }}"
                                                 loading="lazy"
                                                 onerror="this.src='{{ asset('assets/img/no-image-found.png') }}'">
                                            @if($blog->category)
                                                <span class="j-post-tag">{{ $blog->category->name }}</span>
                                            @endif
                                        </div>
                                        <div class="j-post-body">
                                            <div class="j-post-meta">
                                                <span><i class="bi bi-calendar3"></i> {{ $blog->created_at->format('M d, Y') }}</span>
                                                <span><i class="bi bi-clock"></i> {{ max(1, ceil(str_word_count(strip_tags($blog->description ?? '')) / 200)) }} min</span>
                                            </div>
                                            <h3 class="j-post-title">{{ Str::limit($blog->name, 70) }}</h3>
                                            @if($blog->description)
                                                <p class="j-post-excerpt">{{ Str::limit(strip_tags($blog->description), 100) }}</p>
                                            @endif
                                            <span class="j-post-link">
                                                Read article <i class="bi bi-arrow-right"></i>
                                            </span>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>

                        @if($searchType === 'blogs' && $blogs->hasPages())
                            <div class="j-pagination-wrapper reveal">
                                <div class="j-pagination-info">
                                    Showing <span>{{ $blogs->firstItem() }}</span>
                                    to <span>{{ $blogs->lastItem() }}</span>
                                    of <span>{{ $blogs->total() }}</span>
                                </div>
                                <div>{{ $blogs->links('pagination::bootstrap-5') }}</div>
                            </div>
                        @endif
                    @else
                        <div class="j-empty-inline reveal">
                            <i class="bi bi-journal-x"></i>
                            <p>No blogs matched “{{ $query }}”.</p>
                        </div>
                    @endif
                </section>
            @endif

            {{-- ---------- CATEGORIES ---------- --}}
            @if(in_array($searchType, ['all', 'categories']))
                <section class="j-search-section">
                    <div class="j-section-head reveal">
                        <div>
                            <span class="j-section-label">Topics &amp; Collections</span>
                            <h2>
                                Category results
                                <span class="j-head-count">{{ $totalCategories }}</span>
                            </h2>
                        </div>
                        @if($searchType === 'all' && $totalCategories > $categories->count())
                            <a href="{{ route('search_results', ['query' => $query, 'type' => 'categories']) }}" class="link-arrow">
                                View all {{ $totalCategories }} <i class="bi bi-arrow-right"></i>
                            </a>
                        @endif
                    </div>

                    @if($categories->count())
                        <div class="row g-3 g-md-4">
                            @foreach($categories as $category)
                                <div class="col-6 col-sm-4 col-lg-3 reveal"
                                     style="transition-delay: {{ min($loop->index * 60, 360) }}ms">
                                    <a href="{{ route('category.detail', ['slug' => $category->slug]) }}" class="j-cat-card">
                                        <div class="j-cat-logo">
                                            <img src="{{ $category->image_url }}"
                                                 alt="{{ $category->name }}"
                                                 loading="lazy"
                                                 onerror="this.src='{{ asset('assets/img/no-image-found.png') }}'">
                                        </div>
                                        <h4>{{ $category->name }}</h4>
                                        @if($category->description)
                                            <p>{{ Str::limit($category->description, 60) }}</p>
                                        @endif
                                    </a>
                                </div>
                            @endforeach
                        </div>

                        @if($searchType === 'categories' && $categories->hasPages())
                            <div class="j-pagination-wrapper reveal">
                                <div class="j-pagination-info">
                                    Showing <span>{{ $categories->firstItem() }}</span>
                                    to <span>{{ $categories->lastItem() }}</span>
                                    of <span>{{ $categories->total() }}</span>
                                </div>
                                <div>{{ $categories->links('pagination::bootstrap-5') }}</div>
                            </div>
                        @endif
                    @else
                        <div class="j-empty-inline reveal">
                            <i class="bi bi-grid-3x3-gap"></i>
                            <p>No categories matched “{{ $query }}”.</p>
                        </div>
                    @endif
                </section>
            @endif

        @endif

    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ---------- Search clear button ---------- */
    const searchInput = document.getElementById('searchQueryInput');
    const clearBtn    = document.getElementById('clearSearch');

    if (searchInput && clearBtn) {
        const toggleClear = () => {
            clearBtn.classList.toggle('d-none', searchInput.value.trim() === '');
        };
        searchInput.addEventListener('input', toggleClear);
        clearBtn.addEventListener('click', () => {
            searchInput.value = '';
            toggleClear();
            searchInput.focus();
        });
        toggleClear();
    }

    /* ---------- Reveal on scroll (fallback if journal.js not loaded) ---------- */
    if ('IntersectionObserver' in window) {
        const elements = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

        elements.forEach(el => observer.observe(el));
    } else {
        document.querySelectorAll('.reveal').forEach(el => el.classList.add('in'));
    }

    /* ---------- Smooth scroll to top on pagination click ---------- */
    document.querySelectorAll('.j-pagination-wrapper .page-link').forEach(link => {
        link.addEventListener('click', function () {
            if (this.getAttribute('href') && this.getAttribute('href') !== '#') {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
    });

});
</script>
@endpush