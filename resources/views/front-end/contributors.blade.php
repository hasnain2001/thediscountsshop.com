@extends('layouts.master')

@section('title', 'Our Contributors | ' . config('app.name', 'The Discount Shop'))
@section('description', 'Meet the writers, editors, and creators behind our journal.')
@section('keywords', 'contributors, team, writers, editors, creators, ' . config('app.name', 'The Discount Shop'))
@section('author', config('app.name', 'The Discount Shop'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/contributors.css') }}">
@endpush

@section('content')
@php
    // ============================================================
    // TEMPORARY DATA (Hardcoded for preview — remove when connecting DB)
    // ============================================================
    $featuredContributor = [
        'name'     => 'Elena Marchetti',
        'role'     => 'Editor-in-Chief',
        'location' => 'Milan, Italy',
        'image'    => 'https://picsum.photos/seed/contrib-featured/800/900',
        'bio'      => 'Elena founded the journal with a simple belief: everyday living deserves thoughtful attention. She has spent a decade editing independent lifestyle publications and writes about slow rituals, design, and the art of paying attention.',
        'topics'   => ['Slow Living', 'Culture', 'Essays'],
        'articles' => 42,
        'socials'  => [
            'twitter'  => '#',
            'linkedin' => '#',
            'website'  => '#',
        ],
    ];

    $contributors = [
        [
            'name'     => 'Jonah Tate',
            'role'     => 'Senior Features Writer',
            'location' => 'Portland, OR',
            'image'    => 'https://picsum.photos/seed/contrib-1/600/700',
            'bio'      => 'Jonah explores the intersection of home, architecture, and quiet daily habits. He believes a well-lit room can change an entire evening.',
            'topics'   => ['Home & Space', 'Design'],
            'articles' => 28,
            'socials'  => ['twitter' => '#', 'linkedin' => '#'],
        ],
        [
            'name'     => 'Sara Reyes',
            'role'     => 'Lifestyle Columnist',
            'location' => 'Lisbon, Portugal',
            'image'    => 'https://picsum.photos/seed/contrib-2/600/700',
            'bio'      => 'Sara writes about weekly digital sabbaths, intentional weekends, and small routines that make ordinary days feel spacious.',
            'topics'   => ['Wellbeing', 'Rituals'],
            'articles' => 35,
            'socials'  => ['twitter' => '#', 'website' => '#'],
        ],
        [
            'name'     => 'Maya Chen',
            'role'     => 'Food & Rituals Editor',
            'location' => 'Vancouver, Canada',
            'image'    => 'https://picsum.photos/seed/contrib-3/600/700',
            'bio'      => 'Maya is obsessed with pour-over coffee, seasonal cooking, and the quiet joy of a properly set table. She tests every recipe three times.',
            'topics'   => ['Food & Drink', 'Guides'],
            'articles' => 19,
            'socials'  => ['twitter' => '#', 'linkedin' => '#'],
        ],
        [
            'name'     => 'Anna Lindqvist',
            'role'     => 'Essayist & Book Reviewer',
            'location' => 'Stockholm, Sweden',
            'image'    => 'https://picsum.photos/seed/contrib-4/600/700',
            'bio'      => 'Anna keeps a stack of commonplace books by her desk and writes personal essays on memory, reading, and handwritten letters.',
            'topics'   => ['Essays', 'Books'],
            'articles' => 24,
            'socials'  => ['website' => '#', 'twitter' => '#'],
        ],
        [
            'name'     => 'David Park',
            'role'     => 'Contributing Photographer',
            'location' => 'Seoul, South Korea',
            'image'    => 'https://picsum.photos/seed/contrib-5/600/700',
            'bio'      => 'David captures the quiet corners of city life — morning light on kitchen tiles, rain on windowpanes, the stillness before a room wakes up.',
            'topics'   => ['Photography', 'Visuals'],
            'articles' => 16,
            'socials'  => ['twitter' => '#', 'linkedin' => '#'],
        ],
        [
            'name'     => 'Noah Bennett',
            'role'     => 'Travel & City Guides',
            'location' => 'Melbourne, Australia',
            'image'    => 'https://picsum.photos/seed/contrib-6/600/700',
            'bio'      => 'Noah walks every city he writes about — no tour buses, no checklists. Just long walks, small bookshops, and neighborhood bakeries.',
            'topics'   => ['Travel', 'City Guides'],
            'articles' => 21,
            'socials'  => ['twitter' => '#', 'website' => '#'],
        ],
        [
            'name'     => 'Clara Osei',
            'role'     => 'Digital Editor & Curator',
            'location' => 'London, UK',
            'image'    => 'https://picsum.photos/seed/contrib-7/600/700',
            'bio'      => 'Clara curates our weekly Sunday letter, weaving together reader notes, quiet recommendations, and overlooked stories from the archive.',
            'topics'   => ['Community', 'Letters'],
            'articles' => 30,
            'socials'  => ['twitter' => '#', 'linkedin' => '#'],
        ],
        [
            'name'     => 'Liam O’Connor',
            'role'     => 'Music & Culture Writer',
            'location' => 'Dublin, Ireland',
            'image'    => 'https://picsum.photos/seed/contrib-8/600/700',
            'bio'      => 'Liam writes about ambient records, vinyl rituals, and the role of quiet sound in a noisy world. He still owns a working cassette deck.',
            'topics'   => ['Culture', 'Music'],
            'articles' => 14,
            'socials'  => ['twitter' => '#', 'website' => '#'],
        ],
    ];
@endphp

<main class="journal-contributors">

    {{-- ================= HEADER ================= --}}
    <header class="j-contrib-header">
        <div class="container text-center position-relative">
            <span class="j-section-label">The People Behind The Journal</span>
            <h1>Our Contributors</h1>
            <p class="j-contrib-lead">
                Meet the writers, editors, and photographers who bring thoughtful stories to life every week.
            </p>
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
                <li class="current" aria-current="page">Contributors</li>
            </ol>
        </nav>

        {{-- ================= FEATURED CONTRIBUTOR ================= --}}
        <section class="j-featured-contrib reveal">
            <div class="row g-0 align-items-stretch">

                <div class="col-md-5">
                    <div class="j-featured-media">
                        <img src="{{ $featuredContributor['image'] }}"
                             alt="{{ $featuredContributor['name'] }}"
                             loading="lazy"
                             onerror="this.src='{{ asset('assets/img/no-image-found.png') }}'">
                        <span class="j-featured-badge">
                            <i class="bi bi-star-fill"></i> Featured
                        </span>
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="j-featured-body">
                        <span class="j-section-label">Editor-in-Chief</span>
                        <h2 class="j-featured-name">{{ $featuredContributor['name'] }}</h2>
                        <p class="j-featured-role">
                            <i class="bi bi-geo-alt"></i> {{ $featuredContributor['location'] }}
                            <span class="dot">·</span>
                            <i class="bi bi-journal-text"></i> {{ $featuredContributor['articles'] }} articles
                        </p>

                        <p class="j-featured-bio">{{ $featuredContributor['bio'] }}</p>

                        <div class="j-topic-tags">
                            @foreach($featuredContributor['topics'] as $topic)
                                <span class="j-topic-tag">{{ $topic }}</span>
                            @endforeach
                        </div>

                        <div class="j-featured-socials">
                            @if(!empty($featuredContributor['socials']['twitter']))
                                <a href="{{ $featuredContributor['socials']['twitter'] }}" aria-label="Twitter">
                                    <i class="bi bi-twitter-x"></i>
                                </a>
                            @endif
                            @if(!empty($featuredContributor['socials']['linkedin']))
                                <a href="{{ $featuredContributor['socials']['linkedin'] }}" aria-label="LinkedIn">
                                    <i class="bi bi-linkedin"></i>
                                </a>
                            @endif
                            @if(!empty($featuredContributor['socials']['website']))
                                <a href="{{ $featuredContributor['socials']['website'] }}" aria-label="Website">
                                    <i class="bi bi-globe2"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </section>

        {{-- ================= CONTRIBUTORS GRID ================= --}}
        <section class="mt-5">
            <div class="j-section-head reveal">
                <div>
                    <span class="j-section-label">Our Team</span>
                    <h2>Writers &amp; Editors</h2>
                </div>
            </div>

            <div class="row g-4">
                @foreach($contributors as $index => $contributor)
                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3 reveal">
                        <article class="j-contrib-card">

                            <div class="j-contrib-media">
                                <img src="{{ $contributor['image'] }}"
                                     alt="{{ $contributor['name'] }}"
                                     loading="lazy"
                                     onerror="this.src='{{ asset('assets/img/no-image-found.png') }}'">
                                <span class="j-contrib-articles">
                                    {{ $contributor['articles'] }} stories
                                </span>
                            </div>

                            <div class="j-contrib-body">
                                <span class="j-contrib-role">{{ $contributor['role'] }}</span>
                                <h3 class="j-contrib-name">{{ $contributor['name'] }}</h3>
                                <p class="j-contrib-location">
                                    <i class="bi bi-geo-alt"></i> {{ $contributor['location'] }}
                                </p>
                                <p class="j-contrib-bio">{{ $contributor['bio'] }}</p>

                                <div class="j-contrib-topics">
                                    @foreach(array_slice($contributor['topics'], 0, 2) as $topic)
                                        <span>{{ $topic }}</span>
                                    @endforeach
                                </div>

                                <div class="j-contrib-footer">
                                    <div class="j-contrib-socials">
                                        @if(!empty($contributor['socials']['twitter']))
                                            <a href="{{ $contributor['socials']['twitter'] }}" aria-label="Twitter">
                                                <i class="bi bi-twitter-x"></i>
                                            </a>
                                        @endif
                                        @if(!empty($contributor['socials']['linkedin']))
                                            <a href="{{ $contributor['socials']['linkedin'] }}" aria-label="LinkedIn">
                                                <i class="bi bi-linkedin"></i>
                                            </a>
                                        @endif
                                        @if(!empty($contributor['socials']['website']))
                                            <a href="{{ $contributor['socials']['website'] }}" aria-label="Website">
                                                <i class="bi bi-globe2"></i>
                                            </a>
                                        @endif
                                    </div>
                                    <span class="j-contrib-arrow">
                                        <i class="bi bi-arrow-up-right"></i>
                                    </span>
                                </div>
                            </div>

                        </article>
                    </div>
                @endforeach
            </div>

            {{-- Dummy Pagination (for visual preview) --}}
            <div class="j-pagination-wrapper reveal">
                <div class="j-pagination-info">
                    Showing <span>1</span> to <span>8</span> of <span>24</span> contributors
                </div>
                <ul class="pagination j-pagination m-0">
                    <li class="page-item disabled">
                        <span class="page-link"><i class="bi bi-chevron-left"></i></span>
                    </li>
                    <li class="page-item active"><span class="page-link">1</span></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#"><i class="bi bi-chevron-right"></i></a>
                    </li>
                </ul>
            </div>
        </section>

        {{-- ================= JOIN THE TEAM CTA ================= --}}
        <section class="j-join-cta reveal">
            <div class="j-join-inner">
                <div class="j-join-icon">
                    <i class="bi bi-feather"></i>
                </div>
                <span class="j-section-label">Write With Us</span>
                <h3>Have a story worth telling?</h3>
                <p>
                    We’re always open to new voices — essays, practical guides, photo stories, and quiet reflections. Pitch us your idea and we’ll get back to you within a week.
                </p>
                <div class="j-join-buttons">
                    <a href="{{ route('contact', ['lang' => app()->getLocale()]) }}" class="btn-primary-custom">
                        <i class="bi bi-envelope"></i> Pitch a Story
                    </a>
                    <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}" class="btn-outline-custom">
                        <i class="bi bi-book"></i> Read Recent Work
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