@extends('layouts.master')

@section('title', __('contact.title') . ' | ' . config('app.name'))
@section('description', __('contact.meta_description'))
@section('keywords', 'contact, support, inquiries, editorial, ' . config('app.name'))
@section('author', config('app.name'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/contact.css') }}">
@endpush

@section('content')
<main class="journal-contact">

    {{-- ================= HEADER ================= --}}
    <header class="j-contact-header">
        <div class="container text-center position-relative">
            <span class="j-section-label">@lang('contact.eyebrow')</span>
            <h1>@lang('contact.title')</h1>
            <p class="j-contact-lead">@lang('contact.lead')</p>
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
                <li class="current" aria-current="page">@lang('nav.contact')</li>
            </ol>
        </nav>

        {{-- ================= ALERTS ================= --}}
        @if(session('success'))
            <div class="j-alert j-alert-success alert-dismissible fade show reveal" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="j-alert j-alert-danger alert-dismissible fade show reveal" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>@lang('contact.errors_heading')</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- ================= MAIN GRID ================= --}}
        <div class="row g-4 g-lg-5 align-items-start">

            {{-- LEFT: FORM CARD --}}
            <div class="col-lg-7 reveal">
                <div class="j-contact-card">

                    <div class="j-contact-card-head">
                        <span class="j-section-label">@lang('contact.form_label')</span>
                        <h2 class="j-contact-heading">@lang('contact.form_heading')</h2>
                        <p class="j-contact-sub">@lang('contact.form_lead')</p>
                    </div>

                    <form action="{{ route('contact.store') }}" method="POST" id="contactForm" novalidate>
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="j-form-label">
                                    @lang('contact.Name') <span class="req">*</span>
                                </label>
                                <input type="text"
                                       class="j-form-input @error('name') is-invalid @enderror"
                                       id="name"
                                       name="name"
                                       value="{{ old('name') }}"
                                       required
                                       placeholder="@lang('contact.Your name')">
                                @error('name')
                                    <div class="j-invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="j-form-label">
                                    @lang('contact.Email') <span class="req">*</span>
                                </label>
                                <input type="email"
                                       class="j-form-input @error('email') is-invalid @enderror"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       required
                                       placeholder="you@example.com">
                                @error('email')
                                    <div class="j-invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="subject" class="j-form-label">
                                    @lang('contact.Subject')
                                </label>
                                <input type="text"
                                       class="j-form-input @error('subject') is-invalid @enderror"
                                       id="subject"
                                       name="subject"
                                       value="{{ old('subject') }}"
                                       placeholder="@lang('contact.Subject placeholder')">
                                @error('subject')
                                    <div class="j-invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="message" class="j-form-label">
                                    @lang('contact.Message') <span class="req">*</span>
                                </label>
                                <textarea class="j-form-input j-form-textarea @error('message') is-invalid @enderror"
                                          id="message"
                                          name="message"
                                          rows="6"
                                          required
                                          placeholder="@lang('contact.Message placeholder')">{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="j-invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 d-flex flex-wrap align-items-center justify-content-between gap-3 pt-2">
                                <small class="j-privacy-note">
                                    <i class="bi bi-shield-check"></i> @lang('contact.Privacy note')
                                </small>

                                <button type="submit" class="btn-primary-custom j-submit-btn">
                                    <i class="bi bi-send"></i>
                                    <span class="btn-label">@lang('contact.Send Message')</span>
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>

            {{-- RIGHT: CONTACT INFO SIDEBAR --}}
            <aside class="col-lg-5 reveal">
                <div class="j-contact-side-head">
                    <span class="j-section-label">@lang('contact.info_label')</span>
                    <h2 class="j-contact-heading">@lang('contact.info_heading')</h2>
                    <p class="j-contact-sub">@lang('contact.info_lead')</p>
                </div>

                {{-- Location --}}
                <div class="j-info-card">
                    <div class="j-info-icon">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div>
                        <h4 class="j-info-title">@lang('contact.Our Location')</h4>
                        <p class="j-info-text">
                            @lang('contact.location_line_1')<br>
                            @lang('contact.location_line_2')
                        </p>
                    </div>
                </div>

                {{-- Call --}}
                <div class="j-info-card">
                    <div class="j-info-icon j-info-icon-forest">
                        <i class="bi bi-telephone"></i>
                    </div>
                    <div>
                        <h4 class="j-info-title">@lang('contact.Call Us')</h4>
                        <p class="j-info-text">
                            @lang('contact.phone_line_1')<br>
                            @lang('contact.phone_line_2')
                        </p>
                    </div>
                </div>

                {{-- Email --}}
                <div class="j-info-card">
                    <div class="j-info-icon">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <div>
                        <h4 class="j-info-title">@lang('contact.email us')</h4>
                        <p class="j-info-text">
                            <a href="mailto:@lang('contact.email_primary')" class="j-info-link">
                                @lang('contact.email_primary')
                            </a>
                            <br>
                            <a href="mailto:@lang('contact.email_support')" class="j-info-link">
                                @lang('contact.email_support')
                            </a>
                        </p>
                    </div>
                </div>

                {{-- Response time --}}
                <div class="j-info-card j-info-card-highlight">
                    <div class="j-info-icon j-info-icon-forest">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <h4 class="j-info-title">@lang('contact.Response time')</h4>
                        <p class="j-info-text">@lang('contact.response_text')</p>
                    </div>
                </div>
            </aside>

        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('contactForm');
    if (!form) return;

    /* ---------- Form submit loading state ---------- */
    form.addEventListener('submit', function () {
        const btn = this.querySelector('button[type="submit"]');
        if (!btn || btn.disabled) return;

        const label = btn.querySelector('.btn-label');
        const icon  = btn.querySelector('i');

        btn.disabled = true;
        if (icon) {
            icon.className = 'bi bi-arrow-repeat j-spin';
        }
        if (label) {
            label.textContent = @json(__('contact.Sending'));
        }
    });

    /* ---------- Input focus highlight ---------- */
    const inputs = form.querySelectorAll('.j-form-input');
    inputs.forEach(input => {
        input.addEventListener('focus', () => input.parentElement.classList.add('is-focused'));
        input.addEventListener('blur',  () => input.parentElement.classList.remove('is-focused'));
    });

    /* ---------- Reveal on scroll (fallback if journal.js not loaded) ---------- */
    if ('IntersectionObserver' in window && !document.querySelector('.reveal.in')) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });

        document.querySelectorAll('.reveal').forEach((el, i) => {
            el.style.transitionDelay = (i % 4) * 60 + 'ms';
            observer.observe(el);
        });
    }
});
</script>
@endpush