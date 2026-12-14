<footer class="footer">
    <div class="container">
        <div class="row g-4">

            {{-- Brand column --}}
            <div class="col-lg-4">
                <a href="{{ url('/') }}" class="footer-brand">
                    {{-- <span class="brand-mark">D</span>
                    {{ config('app.name', 'The Discount Shop') }} --}}
                     <x-application-logo class="logo" />
                </a>
                <p class="mt-3 mb-3 footer-tagline">
                    Stories, guides and small inspirations for everyday living published with care.
                </p>
                <div class="social-links">
                      <a href="https://www.facebook.com/profile.php?id=61594661630701" aria-label="Facebook">
                        <!-- Fallback to Font Awesome if Bootstrap Icons fail -->
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://www.tiktok.com/@thediscountsshops" aria-label="TikTok">
                        <i class="bi bi-tiktok"></i>
                    </a>
                    <a href="https://www.instagram.com/thediscountsshops/" aria-label="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                </div>
            </div>

            {{-- Read column --}}
            <div class="col-6 col-lg-2">
                <h6>Read</h6>
                <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}">Stories</a>
                <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}">Guides</a>
                <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}">Lifestyle</a>
                <a href="{{ route('blogs.index', ['lang' => app()->getLocale()]) }}">Archive</a>
            </div>

            {{-- About column --}}
            <div class="col-6 col-lg-2">
                <h6>About</h6>
                <a href="{{ route('about', ['lang' => app()->getLocale()]) }}">Our story</a>
                <a href="{{ route('contributors', ['lang' => app()->getLocale()]) }}">Contributors</a>
                <a href="{{ route('contact', ['lang' => app()->getLocale()]) }}">Contact</a>
                <a href="{{ route('privacy', ['lang' => app()->getLocale()]) }}">Privacy</a>
            </div>

            {{-- Elsewhere column --}}
            <div class="col-lg-4">
                <h6>Elsewhere</h6>
                <p class="footer-tagline" style="margin-bottom:.8rem;">
                    Follow along for new stories.
                </p>
                <a href="#" class="link-arrow">
                    Read on Substack <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} {{ config('app.name', 'The Discount Shop') }}. All rights reserved.</span>
            <span>Made with care · Bootstrap 5</span>
        </div>
    </div>
</footer>