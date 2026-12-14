@extends('layouts.master')
@section('title', 'Our Contributors | ' . config('app.name', 'The Discount Shop'))
@section('description', 'Meet the talented individuals who contribute to our platform.')
@section('keywords', 'contributors, team, talent, writers, editors, creators, ' . config('app.name', 'The Discount Shop'))
@section('author', 'John Doe')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/contributors.css') }}">
@endpush

@section('content')
<section class="content">
    <div class="container py-4">
        <header class="page-header">
            <h1 class="page-title">@lang('contributors.h1')</h1>
            <p class="page-subtitle">@lang('contributors.p1')</p>
        </header>

        <div class="contributors-grid">
            @foreach($contributors as $contributor)
                <div class="contributor-card">
                    <img src="{{ $contributor->profile_picture_url }}" alt="{{ $contributor->name }}" class="contributor-image">
                    <h2 class="contributor-name">{{ $contributor->name }}</h2>
                    <p class="contributor-bio">{{ $contributor->bio }}</p>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pagination-wrapper mt-4">
            {{ $contributors->links() }}
        </div>
    </div>
</section>
@endsection

@push('scripts')

@endpush