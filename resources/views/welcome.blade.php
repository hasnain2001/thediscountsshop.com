@extends('layouts.master')

@section('title', config('app.name') . ' — Stories, Guides & Everyday Inspiration')
@section('description', 'Stories, guides and small inspirations for everyday living from ' . config('app.name') . '.')
@section('keywords', 'blog, stories, guides, lifestyle, home, wellbeing, ' . config('app.name'))
@section('author', 'The Discounts Shop')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/welcome.css') }}">
@endpush

@section('content')
<main class="journal-home">

    {{-- ================= HERO ================= --}}
    <section class="hero">
        <div class="container position-relative">
            <div class="row align-items-center g-4 g-lg-5">

                <div class="col-lg-6 reveal">
                    <span class="eyebrow"><span class="dot"></span> New stories every week</span>
                    <h1>Everyday living,<br><span class="italic-accent">considered.</span></h1>
                    <p class="lead">
                        A journal of stories, guides and small inspirations — for a slower,
                        more intentional everyday.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}"
                           class="btn-primary-custom">
                            Start reading <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="{{ route('category.index', ['lang' => app()->getLocale()]) }}" class="btn-outline-custom">Browse topics</a>
                    </div>
                    <div class="hero-stats d-flex align-items-center gap-4 mt-5">
                        <div>
                            <div class="stat-num">{{ $blogs->count() }}+</div>
                            <div class="stat-label">Stories</div>
                        </div>
                        <div class="vr opacity-25" style="height:34px;"></div>
                        <div>
                            <div class="stat-num">{{ $categories->count() }}</div>
                            <div class="stat-label">Topics</div>
                        </div>
                        <div class="vr opacity-25" style="height:34px;"></div>
                        <div>
                            <div class="stat-num">24k</div>
                            <div class="stat-label">Readers</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 reveal">
                    <div class="hero-visual">
                        @if($heroBlog)
                            <a href="{{ route('blog.detail', ['slug' => $heroBlog->slug]) }}" class="hero-card">
                                <img src="{{ $heroBlog->image_url }}"
                                     alt="{{ $heroBlog->name }}"
                                     loading="lazy"
                                     onerror="this.src='{{ asset('assets/img/no-image-found.png') }}'">
                                <div class="hero-overlay">
                                    <span class="hero-tag">{{ $heroBlog->category->name ?? 'Featured' }}</span>
                                    <h3>{{ $heroBlog->name }}</h3>
                                    <div class="hero-meta">
                                        <i class="bi bi-clock"></i>
                                        {{ max(1, ceil(str_word_count(strip_tags($heroBlog->description ?? '')) / 200)) }} min read
                                        <span class="opacity-50">·</span>
                                        {{ $heroBlog->created_at->format('M d') }}
                                    </div>
                                </div>
                            </a>
                        @endif
                        <div class="float-chip chip-1"><i class="bi bi-bookmark-star"></i> Most read</div>
                        <div class="float-chip chip-2"><i class="bi bi-feather"></i> New essay</div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ================= MARQUEE ================= --}}
    <div class="marquee-wrap">
        <div class="marquee" id="marquee">
            @forelse($categories as $cat)
                <span class="marquee-item"><i class="bi bi-bookmark-star"></i> {{ $cat->name }}</span>
            @empty
                <span class="marquee-item"><i class="bi bi-book"></i> Slow living</span>
                <span class="marquee-item"><i class="bi bi-house-heart"></i> Home &amp; space</span>
                <span class="marquee-item"><i class="bi bi-cup-hot"></i> Morning rituals</span>
                <span class="marquee-item"><i class="bi bi-journal-text"></i> Personal essays</span>
            @endforelse
        </div>
    </div>

    {{-- ================= FEATURED ================= --}}
    @if($featured)
    <section class="section">
        <div class="container">
            <div class="section-head reveal">
                <div>
                    <div class="section-label">Featured this week</div>
                    <h2>Editor's selection</h2>
                </div>
                <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}" class="link-arrow">
                    View all <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="row g-4">

                {{-- Big feature --}}
                <div class="col-lg-7 reveal">
                    <a href="{{ route('blog.detail', ['slug' => $featured->slug]) }}" class="feature-card">
                        <img src="{{ $featured->image_url }}"
                             alt="{{ $featured->name }}"
                             loading="lazy"
                             onerror="this.src='{{ asset('assets/img/no-image-found.png') }}'">
                        <div class="feature-overlay">
                            <span class="feature-tag">{{ $featured->category->name ?? 'Story' }}</span>
                            <h3 class="feature-title">{{ $featured->name }}</h3>
                            @if($featured->description)
                                <p class="feature-excerpt">{{ Str::limit(strip_tags($featured->description), 140) }}</p>
                            @endif
                            <div class="feature-meta">
                                <span>
                                    <i class="bi bi-clock"></i>
                                    {{ max(1, ceil(str_word_count(strip_tags($featured->description ?? '')) / 200)) }} min read
                                </span>
                                <span>
                                    <i class="bi bi-calendar3"></i>
                                    {{ $featured->created_at->format('M d, Y') }}
                                </span>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- Two minis --}}
                <div class="col-lg-5">
                    <div class="d-flex flex-column gap-3 h-100">
                        @foreach($miniBlogs as $mini)
                            <a href="{{ route('blog.detail', ['slug' => $mini->slug]) }}" class="feature-mini reveal">
                                <img src="{{ $mini->image_url }}"
                                     alt="{{ $mini->name }}"
                                     loading="lazy"
                                     onerror="this.src='{{ asset('assets/img/no-image-found.png') }}'">
                                <div>
                                    <span class="mini-tag">{{ $mini->category->name ?? 'Story' }}</span>
                                    <h4>{{ Str::limit($mini->name, 60) }}</h4>
                                    <small>
                                        <i class="bi bi-clock me-1"></i>
                                        {{ max(1, ceil(str_word_count(strip_tags($mini->description ?? '')) / 200)) }} min
                                        · {{ $mini->created_at->format('M d') }}
                                    </small>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </section>
    @endif

    {{-- ================= BLOGS BY CATEGORY ================= --}}
    @if(isset($categorySections) && $categorySections->count())
        @foreach($categorySections as $section)
            <section class="section pt-0">
                <div class="container">
                    <div class="section-head reveal">
                        <div>
                            <div class="section-label">{{ $section['category']->name }}</div>
                            <h2>{{ $section['category']->name }} stories</h2>
                        </div>
                        <a href="{{ route('category.detail', ['slug' => $section['category']->slug]) }}"
                           class="link-arrow">
                            View all <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    <div class="row g-4">
                        @foreach($section['blogs'] as $blog)
                            <div class="col-12 col-md-6 col-lg-4 reveal">
                                <a href="{{ route('blog.detail', ['slug' => $blog->slug]) }}" class="post-card">
                                    <div class="post-media">
                                        <img src="{{ $blog->image_url }}"
                                             alt="{{ $blog->name }}"
                                             loading="lazy"
                                             onerror="this.src='{{ asset('assets/img/no-image-found.png') }}'">
                                    </div>
                                    <div class="post-body">
                                        <div class="post-tag">{{ $section['category']->name }}</div>
                                        <h3 class="post-title">{{ Str::limit($blog->name, 70) }}</h3>
                                        @if($blog->description)
                                            <p class="post-excerpt">{{ Str::limit(strip_tags($blog->description), 100) }}</p>
                                        @endif
                                        <div class="post-meta">
                                            <span class="author-dot">{{ strtoupper(substr(config('app.name'), 0, 2)) }}</span>
                                            <span>{{ config('app.name') }}</span>
                                            <span class="opacity-50">·</span>
                                            <span>{{ max(1, ceil(str_word_count(strip_tags($blog->description ?? '')) / 200)) }} min</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endforeach
    @endif

    {{-- ================= LATEST ================= --}}
    <section class="section pt-0" id="latest-stories">
        <div class="container">
            <div class="section-head reveal">
                <div>
                    <div class="section-label">Fresh from the journal</div>
                    <h2>Latest stories</h2>
                </div>
                <div class="filter-pills reveal">
                    <a href="{{ url(app()->getLocale().'/') }}" class="pill active">All</a>
                    @foreach($categories as $cat)
                        <a href="{{ route('category.detail', ['slug' => $cat->slug]) }}" class="pill">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="row g-4">
                @forelse($latest as $blog)
                    <div class="col-12 col-md-6 col-lg-4 reveal">
                        <a href="{{ route('blog.detail', ['slug' => $blog->slug]) }}" class="post-card">
                            <div class="post-media">
                                <img src="{{ $blog->image_url }}"
                                     alt="{{ $blog->name }}"
                                     loading="lazy"
                                     onerror="this.src='{{ asset('assets/img/no-image-found.png') }}'">
                            </div>
                            <div class="post-body">
                                <div class="post-tag">{{ $blog->category->name ?? 'General' }}</div>
                                <h3 class="post-title">{{ Str::limit($blog->name, 70) }}</h3>
                                @if($blog->description)
                                    <p class="post-excerpt">{{ Str::limit(strip_tags($blog->description), 100) }}</p>
                                @endif
                                <div class="post-meta">
                                    <span class="author-dot">{{ strtoupper(substr(config('app.name'), 0, 2)) }}</span>
                                    <span>{{ config('app.name') }}</span>
                                    <span class="opacity-50">·</span>
                                    <span>{{ max(1, ceil(str_word_count(strip_tags($blog->description ?? '')) / 200)) }} min</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="bi bi-journal-x"></i>
                            <p>No stories yet — check back soon.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($blogs->count() > 4)
                <div class="text-center mt-5 reveal">
                    <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}" class="btn-outline-custom">
                        <i class="bi bi-book"></i> View all stories
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- ================= NEWSLETTER ================= --}}
    <div class="container">
        <div class="newsletter reveal">
            <h2>Letters from the journal.</h2>
            <p>One thoughtful email every Sunday — new stories, quiet recommendations, and nothing else.</p>
            <form class="newsletter-form" id="newsletterForm">
                <input type="email" placeholder="you@example.com" required aria-label="Email address">
                <button type="submit">Subscribe</button>
            </form>
            <div class="form-note" id="formNote">Join 24,000+ readers. Unsubscribe anytime.</div>
            <div class="success-msg d-none" id="successMsg">
                <i class="bi bi-check-circle-fill me-1"></i> You're in. See you Sunday.
            </div>
        </div>
    </div>

</main>
@endsection

@push('scripts')
    <script>
        /* Seamless marquee — duplicates the content for infinite scroll */
        (function () {
            var marquee = document.getElementById('marquee');
            if (marquee) marquee.innerHTML += marquee.innerHTML;
        })();

        /* Newsletter demo */
        (function () {
            var form = document.getElementById('newsletterForm');
            if (!form) return;
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                document.getElementById('formNote').classList.add('d-none');
                document.getElementById('successMsg').classList.remove('d-none');
                this.reset();
                setTimeout(function () {
                    document.getElementById('successMsg').classList.add('d-none');
                    document.getElementById('formNote').classList.remove('d-none');
                }, 4000);
            });
        })();
    </script>
@endpush