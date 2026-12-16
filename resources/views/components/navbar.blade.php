<nav class="navbar navbar-expand-lg nav-wrap py-2" id="journalNavbar">
    <div class="container">

        {{-- ================= Brand ================= --}}
        <a class="brand" href="{{ url(app()->getLocale().'/') }}">
            <x-application-logo class="logo" />
        </a>

        {{-- ================= Right-side controls ================= --}}
        <div class="d-flex align-items-center gap-2 gap-md-3 order-lg-3">

            {{-- Group 1: Icons (Search, Lang, Theme) --}}
            <div class="d-flex align-items-center gap-1 gap-md-2">
                {{-- Search trigger --}}
                <button class="icon-btn d-none d-md-grid" type="button"
                        data-bs-toggle="modal" data-bs-target="#searchModal"
                        aria-label="Search">
                    <i class="bi bi-search"></i>
                </button>

                {{-- Language selector --}}
                @if(isset($langs) && $langs->count())
                    <div class="nav-dropdown-wrap d-none d-md-block">
                        <button class="icon-btn" type="button" aria-label="Language">
                            <i class="bi bi-globe2"></i>
                        </button>
                        <div class="nav-dropdown-menu dropdown-align-end">
                            @foreach ($langs as $lang)
                                <a href="{{ url('/' . $lang->code) }}"
                                   class="nav-dropdown-item {{ app()->getLocale() === $lang->code ? 'is-active' : '' }}">
                                    <span class="lang-code">{{ strtoupper($lang->code) }}</span>
                                    <span class="lang-name">{{ $lang->name }}</span>
                                    @if(app()->getLocale() === $lang->code)
                                        <i class="bi bi-check2 ms-auto check-mark"></i>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Theme toggle --}}
                <button class="icon-btn" id="themeToggle" type="button" aria-label="Toggle theme">
                    <i class="bi bi-moon-stars" id="themeIcon"></i>
                </button>
            </div>

            {{-- Divider --}}
            <div class="vr d-none d-lg-block opacity-25" style="height: 24px;"></div>

            {{-- Group 2: Auth links (desktop only) --}}
            <div class="nav-auth d-none d-lg-flex align-items-center gap-2">
                @auth
                    <a href="{{ auth()->user()->role === 'admin'
                        ? route('admin.dashboard')
                        : (auth()->user()->role === 'employee' ? route('employee.dashboard') : route('dashboard')) }}"
                       class="btn-outline-custom btn-sm-custom">
                        <i class="bi bi-speedometer2"></i>
                        @lang('nav.Dashboard')
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-primary-custom btn-sm-custom{{ request()->is('*/login*') ? 'active' : '' }}">
                        @lang('nav.Login')
                    </a>
                    <a href="{{ route('register') }}" class="btn-primary-custom btn-sm-custom {{ request()->is('*/register*') ? 'active' : '' }}">
                        @lang('nav.register')
                    </a>
                @endauth
            </div>

            {{-- Mobile menu toggle --}}
            <button class="icon-btn d-lg-none ms-1" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navMenu"
                    aria-controls="navMenu" aria-expanded="false" aria-label="Menu">
                <i class="bi bi-list fs-4" id="mobileMenuIcon"></i>
            </button>
        </div>

        {{-- ================= Collapsible menu ================= --}}
        <div class="collapse navbar-collapse order-lg-2" id="navMenu">

            {{-- Nav links --}}
            <div class="mx-lg-auto d-flex flex-column flex-lg-row align-items-lg-center pt-3 pt-lg-0 gap-lg-1">
                
                <a class="nav-link-custom {{ request()->is(app()->getLocale()) || request()->is(app()->getLocale().'/') ? 'active' : '' }}"
                   href="{{ url(app()->getLocale().'/') }}">
                    <i class="bi bi-house-door d-lg-none me-2"></i>@lang('nav.home')
                </a>

                {{-- Categories --}}
                @if(isset($allcategories) && $allcategories->count())
                    <div class="nav-dropdown-wrap">
                        <a class="nav-link-custom {{ request()->is('*/category*') ? 'active' : '' }}"
                           href="{{ route('category.index', ['lang' => app()->getLocale()]) }}">
                            <i class="bi bi-grid-3x3-gap-fill d-lg-none me-2"></i>@lang('nav.cateories')
                            <i class="bi bi-chevron-down dropdown-chevron d-none d-lg-inline"></i>
                        </a>
                        <div class="nav-dropdown-menu">
                            @foreach ($allcategories->take(8) as $category)
                                <a href="{{ route('category.detail', ['slug' => Str::slug($category->slug)]) }}"
                                   class="nav-dropdown-item">
                                    @if($category->icon)
                                        <img src="{{ $category->icon }}" alt=""
                                             class="nav-dropdown-icon"
                                             onerror="this.style.display='none'">
                                    @else
                                        <i class="bi bi-tag-fill nav-dropdown-icon-fallback"></i>
                                    @endif
                                    <span>{{ $category->name }}</span>
                                </a>
                            @endforeach
                            <a href="{{ route('category.index', ['lang' => app()->getLocale()]) }}"
                               class="nav-dropdown-item nav-dropdown-all">
                                View all categories <i class="bi bi-arrow-right ms-auto"></i>
                            </a>
                        </div>
                    </div>
                @else
                    <a class="nav-link-custom {{ request()->is('*/category*') ? 'active' : '' }}"
                       href="{{ route('category.index', ['lang' => app()->getLocale()]) }}">
                        <i class="bi bi-grid-3x3-gap-fill d-lg-none me-2"></i>@lang('nav.cateories')
                    </a>
                @endif

                {{-- Stories, Guides, Lifestyle --}}
                <a class="nav-link-custom {{ request()->is('*/blog*') ? 'active' : '' }}"
                   href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}">
                    <i class="bi bi-journal-text d-lg-none me-2"></i>@lang('nav.stories')
                </a>
                <a class="nav-link-custom {{ request()->is('*/guides*') ? 'active' : '' }}"
                   href="{{ route('guides.index', ['lang' => app()->getLocale()]) }}">
                    <i class="bi bi-journal-text d-lg-none me-2"></i>@lang('nav.guides')
                </a>
                <a class="nav-link-custom {{ request()->is('*/lifestyle*') ? 'active' : '' }}"
                   href="{{ route('lifestyle.index', ['lang' => app()->getLocale()]) }}">
                    <i class="bi bi-journal-text d-lg-none me-2"></i>@lang('nav.Lifestyle')
                </a>
                
                {{-- About --}}
                <a class="nav-link-custom {{ request()->is('*/about*') ? 'active' : '' }}"
                   href="{{ route('about', ['lang' => app()->getLocale()]) }}">
                    <i class="bi bi-info-circle d-lg-none me-2"></i>@lang('nav.about')
                </a>
            </div>

            {{-- ---------- Mobile-only extras ---------- --}}
            <div class="d-lg-none mobile-nav-extras mt-3 pt-4 border-top">
                {{-- Search --}}
                <form action="{{ route('search') }}" method="GET" class="d-flex gap-2 mb-4">
                    <input type="search" name="query" class="form-control search-modal-input"
                           placeholder="@lang('nav.Search here')" aria-label="Search">
                    <button type="submit" class="btn-primary-custom px-3" aria-label="Search">
                        <i class="bi bi-search"></i>
                    </button>
                </form>

                {{-- Language chips --}}
                @if(isset($langs) && $langs->count())
                    <div class="mb-4">
                        <small class="mobile-section-label">Language</small>
                        <div class="mobile-lang-grid">
                            @foreach ($langs as $lang)
                                <a href="{{ url('/' . $lang->code) }}"
                                   class="mobile-lang-chip {{ app()->getLocale() === $lang->code ? 'active' : '' }}">
                                    {{ strtoupper($lang->code) }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Auth --}}
                @auth
                    <a href="{{ auth()->user()->role === 'admin'
                        ? route('admin.dashboard')
                        : (auth()->user()->role === 'employee' ? route('employee.dashboard') : route('dashboard')) }}"
                       class="btn-primary-custom w-100 justify-content-center py-2">
                        <i class="bi bi-speedometer2"></i> @lang('nav.Dashboard')
                    </a>
                @else
                    <div class="d-flex gap-2">
                        <a href="{{ route('login') }}" class="btn-ghost-custom flex-fill justify-content-center py-2">
                            @lang('nav.Login')
                        </a>
                        <a href="{{ route('register') }}" class="btn-primary-custom flex-fill justify-content-center py-2">
                            @lang('nav.register')
                        </a>
                    </div>
                @endauth
            </div>

        </div>
    </div>
</nav>

{{-- ================= Search Modal ================= --}}
<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content search-modal-content">
            <div class="modal-body p-4">
                <form action="{{ route('search') }}" method="GET" class="d-flex gap-2">
                    <input type="search" name="query"
                           class="form-control search-modal-input"
                           placeholder="Search stories, guides, topics…" required autofocus>
                    <button type="submit" class="btn-primary-custom" aria-label="Search">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>