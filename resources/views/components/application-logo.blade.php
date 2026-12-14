{{-- <Span>{{ config('app.name') }}</Span> --}}
<img src="{{ asset('assets/img/logo.jpg') }}" alt="{{ config('app.name') }}" {{ $attributes->merge(['class' => 'w-20 h-20 fill-current text-gray-500']) }}>
