@extends('layouts.master')

@section('title', $blog->name . ' | ' . config('app.name'))
@section('description', Str::limit(strip_tags($blog->description ?? $blog->content ?? $blog->name), 155))
@section('keywords', $blog->meta_keyword ?? ($blog->keywords ?? 'blog, story, ' . config('app.name')))
@section('author', $blog->user->title ?? $blog->user->name ?? 'Editorial Team')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/blog-detail.css') }}">
@endpush

@section('content')
@php
    /* ---- Content fallback: content -> description -> name ---- */
    $rawContent = trim((string) ($blog->content ?? ''));
    if ($rawContent === '') {
        $rawContent = trim((string) ($blog->description ?? ''));
    }
    if ($rawContent === '') {
        $rawContent = '<p>' . e($blog->name) . '</p>';
    }

    $hasHtml = $rawContent !== strip_tags($rawContent);
    $plainText = trim(preg_replace('/\s+/', ' ', strip_tags($rawContent)));
    $readTime = max(1, ceil(str_word_count($plainText) / 200));

    $shareUrl   = url()->current();
    $shareTitle = $blog->name;

    $authorName    =  'Editorial Team';
    $authorRole    = $blog->user->role ?? 'Contributor';
    $authorInitial = strtoupper(mb_substr($authorName, 0, 1));
@endphp

<main class="journal-article">

    {{-- ================= HEADER ================= --}}
    <header class="j-article-header">
        <div class="container position-relative">
            <div class="text-center j-article-head-inner">

                @if($blog->category)
                    <a href="{{ route('category.detail', ['slug' => $blog->category->slug]) }}"
                       class="j-article-cat">
                        <i class="bi bi-tag"></i> {{ $blog->category->name }}
                    </a>
                @endif

                <h1 class="j-article-title">{{ $blog->name }}</h1>

                <div class="j-article-meta">
                    <span><i class="bi bi-calendar3"></i> {{ $blog->created_at->format('M d, Y') }}</span>
                    <span class="sep">·</span>
                    <span><i class="bi bi-person"></i> {{ $authorName }}</span>
                    <span class="sep">·</span>
                    <span><i class="bi bi-clock"></i> {{ $readTime }} min read</span>
                </div>

            </div>
        </div>
    </header>

    <div class="container pb-5">

        {{-- ================= BREADCRUMB ================= --}}
        <nav aria-label="breadcrumb">
            <ol class="j-breadcrumb">
                <li>
                    <a href="{{ url(app()->getLocale() . '/') }}">
                        <i class="bi bi-house-door"></i> @lang('nav.home')
                    </a>
                </li>
                <li class="sep">/</li>
                <li>
                    <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}">
                        <i class="bi bi-journal-text"></i> @lang('nav.blogs')
                    </a>
                </li>
                <li class="sep">/</li>
                <li class="current" aria-current="page">{{ Str::limit($blog->name, 60) }}</li>
            </ol>
        </nav>

        <div class="row g-4 g-lg-5">

            {{-- ================= MAIN ARTICLE ================= --}}
            <div class="col-12 col-lg-8">
                <article class="j-article-card">

                    {{-- Hero image --}}
                    <div class="j-article-media">
                        <img src="{{ $blog->image_url }}"
                             alt="{{ $blog->name }}"
                             loading="eager"
                             onerror="this.src='{{ asset('assets/img/no-image-found.png') }}'">
                    </div>

                    {{-- Reading toolbar --}}
                    <div class="j-article-toolbar">
                        <div class="j-toolbar-left">
                            <span class="j-toolbar-label">Text size</span>
                            <button type="button" class="j-font-btn" onclick="changeFontSize(-1)" aria-label="Decrease text size">A−</button>
                            <button type="button" class="j-font-btn" onclick="changeFontSize(0)" aria-label="Reset text size">A</button>
                            <button type="button" class="j-font-btn" onclick="changeFontSize(1)" aria-label="Increase text size">A+</button>
                        </div>
                        <div class="j-toolbar-right">
                            <button type="button" class="j-toolbar-share" onclick="shareArticle('copy')">
                                <i class="bi bi-link-45deg"></i> Copy link
                            </button>
                        </div>
                    </div>

                    {{-- Body --}}
                    <div class="j-article-body" id="articleBody">
                        @if($hasHtml)
                            {!! $rawContent !!}
                        @else
                            {!! nl2br(e($rawContent)) !!}
                        @endif
                    </div>

                    {{-- Footer: share + back --}}
                    <div class="j-article-footer">
                        <div class="j-share">
                            <span class="j-share-label">Share</span>
                            <button type="button" class="j-share-btn" onclick="shareArticle('x')" aria-label="Share on X">
                                <i class="bi bi-twitter-x"></i>
                            </button>
                            <button type="button" class="j-share-btn" onclick="shareArticle('facebook')" aria-label="Share on Facebook">
                                <i class="bi bi-facebook"></i>
                            </button>
                            <button type="button" class="j-share-btn" onclick="shareArticle('copy')" aria-label="Copy link">
                                <i class="bi bi-link-45deg"></i>
                            </button>
                            <span class="j-share-toast" id="shareToast">Link copied!</span>
                        </div>

                        <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}" class="j-back-link">
                            <i class="bi bi-arrow-left"></i> Back to all stories
                        </a>
                    </div>

                </article>
            </div>

            {{-- ================= SIDEBAR ================= --}}
            <aside class="col-12 col-lg-4">
                <div class="j-sidebar-sticky">

                    {{-- Author card --}}
                    <div class="j-side-card">
                        <div class="j-author-card">
                            <div class="j-author-avatar">{{ $authorInitial }}</div>
                            <div>
                                <div class="j-author-label">Written by</div>
                                <div class="j-author-name">{{ $authorName }}</div>
                                <div class="j-author-role">{{ ucfirst($authorRole) }}</div>
                            </div>
                        </div>
                        <p class="j-author-bio">
                            Part of the {{ config('app.name') }} editorial team — writing about the things worth paying attention to.
                        </p>
                    </div>

                    {{-- Related blogs --}}
                    <div class="j-side-card">
                        <div class="j-side-head">
                            <span class="j-section-label">Keep reading</span>
                            <h3 class="j-side-title">@lang('message.related blogs')</h3>
                        </div>

                        @forelse($relatedBlogs as $relatedBlog)
                            <a href="{{ route('blog.detail', ['slug' => Str::slug($relatedBlog->slug)]) }}"
                               class="j-related-item">
                                <div class="j-related-thumb">
                                    <img src="{{ $relatedBlog->image_url }}"
                                         alt="{{ $relatedBlog->name }}"
                                         loading="lazy"
                                         onerror="this.src='{{ asset('assets/img/no-image-found.png') }}'">
                                </div>
                                <div class="j-related-info">
                                    <h4>{{ Str::limit($relatedBlog->name, 55) }}</h4>
                                    <small>
                                        <i class="bi bi-calendar3"></i>
                                        {{ $relatedBlog->created_at->format('M d, Y') }}
                                    </small>
                                </div>
                            </a>
                        @empty
                            <div class="j-side-empty">
                                <i class="bi bi-journal-x"></i>
                                <p>@lang('message.No related blogs found.')</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Back to blogs --}}
                    <div class="j-side-card j-side-cta">
                        <span class="j-section-label">Explore more</span>
                        <h3 class="j-side-title">More stories from the journal</h3>
                        <p class="j-side-cta-text">Thoughtful essays, practical guides, and quiet inspiration — delivered weekly.</p>
                        <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}" class="btn-primary-custom w-100 justify-content-center">
                            <i class="bi bi-book"></i> Browse all stories
                        </a>
                    </div>

                </div>
            </aside>

        </div>
    </div>
</main>

{{-- ================= IMAGE LIGHTBOX MODAL ================= --}}
<div class="modal fade" id="imageLightbox" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content j-lightbox-content">
            <button type="button" class="btn-close btn-close-white j-lightbox-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <img src="" alt="Article image preview" id="lightboxImage" class="j-lightbox-img">
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ---------- Share handler ---------- */
    window.shareArticle = function (network) {
        const url   = @json($shareUrl);
        const title = @json($shareTitle);

        if (network === 'copy') {
            navigator.clipboard.writeText(url).then(function () {
                const toast = document.getElementById('shareToast');
                if (toast) {
                    toast.classList.add('show');
                    setTimeout(function () { toast.classList.remove('show'); }, 2000);
                }
            });
            return;
        }

        const encodedUrl = encodeURIComponent(url);
        const encodedTitle = encodeURIComponent(title);
        const shareUrls = {
            x:        'https://twitter.com/intent/tweet?text=' + encodedTitle + '&url=' + encodedUrl,
            facebook: 'https://www.facebook.com/sharer/sharer.php?u=' + encodedUrl,
            linkedin: 'https://www.linkedin.com/sharing/share-offsite/?url=' + encodedUrl
        };

        if (shareUrls[network]) {
            window.open(shareUrls[network], '_blank', 'width=600,height=500,noopener');
        }
    };

    /* ---------- Font size controls ---------- */
    const articleBody = document.getElementById('articleBody');
    const sizes = [15, 17, 19]; // px
    let currentSizeIndex = 1;

    try {
        const saved = localStorage.getItem('journal-article-font');
        if (saved !== null && !isNaN(saved)) currentSizeIndex = parseInt(saved, 10);
    } catch (e) {}

    function applyFontSize() {
        if (!articleBody) return;
        const px = sizes[Math.max(0, Math.min(sizes.length - 1, currentSizeIndex))];
        articleBody.style.fontSize = px + 'px';
    }
    window.changeFontSize = function (delta) {
        if (delta === 0) {
            currentSizeIndex = 1;
        } else {
            currentSizeIndex = Math.max(0, Math.min(sizes.length - 1, currentSizeIndex + delta));
        }
        applyFontSize();
        try { localStorage.setItem('journal-article-font', currentSizeIndex); } catch (e) {}
    };
    applyFontSize();

    /* ---------- Image lightbox ---------- */
    const lightboxEl = document.getElementById('imageLightbox');
    const lightboxImg = document.getElementById('lightboxImage');

    if (lightboxEl && lightboxImg && articleBody) {
        const lightbox = new bootstrap.Modal(lightboxEl);
        articleBody.querySelectorAll('img').forEach(function (img) {
            img.style.cursor = 'zoom-in';
            img.addEventListener('click', function () {
                lightboxImg.src = this.src;
                lightboxImg.alt = this.alt || '';
                lightbox.show();
            });
        });
    }

    /* ---------- Wrap tables in scrollable container ---------- */
    if (articleBody) {
        articleBody.querySelectorAll('table').forEach(function (table) {
            if (table.parentElement && table.parentElement.classList.contains('j-table-scroll')) return;
            const wrap = document.createElement('div');
            wrap.className = 'j-table-scroll';
            table.parentNode.insertBefore(wrap, table);
            wrap.appendChild(table);
        });

        /* ---------- Add loading=lazy to content images ---------- */
        articleBody.querySelectorAll('img').forEach(function (img) {
            if (!img.hasAttribute('loading')) img.setAttribute('loading', 'lazy');
        });
    }

});
</script>
@endpush