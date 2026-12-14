@extends('layouts.master')

@section('title', 'Latest Stories & Guides ' . date("Y") . ' | ' . config('app.name'))
@section('description', 'Explore our latest stories, guides, and everyday inspirations.')
@section('keywords', 'blogs, stories, guides, lifestyle')
@section('author', config('app.name'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/blog.css') }}">
@endpush

@section('content')
<main class="journal-blog-page">

    <!-- ================= PAGE HEADER ================= -->
    <header class="j-blog-header">
        <div class="container text-center position-relative">
            <span class="j-section-label">The Journal</span>
            <h1 class="j-blog-title">@lang('message.Our Blog')</h1>
            <p class="j-blog-lead">
                @lang('message.Discover the latest insights, tips, and news.')
            </p>
        </div>
    </header>

    <!-- ================= FILTERS & CONTENT ================= -->
    <div class="container pb-5">
        
        <!-- Category Filter Pills -->
        <div class="j-filter-wrap reveal">
            <div class="j-filter-scroll">
                <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}" 
                   class="pill {{ !request('category') ? 'active' : '' }}">
                    All Stories
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('blogs.index', ['lang' => app()->getLocale(), 'category' => $category->slug]) }}" 
                       class="pill {{ request('category') == $category->slug ? 'active' : '' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Blog Grid -->
        <div class="row g-4 mt-2">
            @forelse ($blogs as $blog)
                <div class="col-12 col-md-6 col-lg-4 reveal">
                    <a href="{{ route('blog.detail', ['slug' => $blog->slug]) }}" class="j-post-card">
                        
                        <!-- Image & Category Badge -->
                        <div class="j-post-media">
                            <img src="{{ $blog->image_url }}"
                                 alt="{{ $blog->name }}"
                                 loading="lazy"
                                 onerror="this.src='{{ asset('assets/img/no-image-found.png') }}'">
                            
                            @if($blog->category)
                                <span class="j-post-tag">{{ $blog->category->name }}</span>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="j-post-body">
                            <div class="j-post-meta">
                                <span><i class="bi bi-calendar3"></i> {{ $blog->created_at->format('M d, Y') }}</span>
                                <span><i class="bi bi-clock"></i> {{ max(1, ceil(str_word_count(strip_tags($blog->description ?? '')) / 200)) }} min read</span>
                            </div>
                            
                            <h3 class="j-post-title">{{ Str::limit($blog->name, 70) }}</h3>
                            
                            <p class="j-post-excerpt">
                                {{ Str::limit(strip_tags($blog->description), 100, '...') }}
                            </p>

                            <!-- Author Info -->
                            <div class="j-post-author">
                                <span class="author-dot">{{ substr($blog->user->name ?? 'A', 0, 1) }}</span>
                                <span class="author-name">{{ $blog->user->name ?? 'Admin' }}</span>
                                <span class="j-post-link">Read <i class="bi bi-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <!-- Empty State -->
                <div class="col-12 text-center py-5 reveal">
                    <div class="j-empty-state">
                        <i class="bi bi-journal-x"></i>
                        <h4>No stories found</h4>
                        <p>We couldn't find any articles in this category yet.</p>
                        <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}" class="btn-outline-custom mt-3">
                            View all stories
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if ($blogs->hasPages())
            <div class="d-flex justify-content-center mt-5 reveal">
                {{ $blogs->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</main>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Intersection Observer for blog cards reveal
        if ('IntersectionObserver' in window) {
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