@extends('layouts.storefront')

@section('title', 'ORVESSA — '.__('Luxury Contemporary Womenswear'))
@section('meta_description', __('Luxury Contemporary Womenswear'))

@section('content')
<section class="relative min-h-[88vh] overflow-hidden bg-espresso text-ivory">
    <img
        src="{{ $hero?->imageUrl() ?: asset('brand/orvessa-brand-board.jpg') }}"
        alt="ORVESSA"
        class="absolute inset-0 h-full w-full object-cover editorial-slow opacity-70"
    >
    <div class="absolute inset-0 bg-gradient-to-t from-espresso/70 via-espresso/25 to-espresso/10"></div>
    <div class="relative mx-auto flex min-h-[88vh] max-w-7xl flex-col items-center justify-center px-4 text-center">
        <img src="{{ asset('brand/orvessa-logo-stacked.jpg') }}" alt="" class="editorial-rise h-16 w-auto object-contain opacity-95 mix-blend-lighten brightness-125">
        <h1 class="editorial-rise mt-6 font-display text-4xl sm:text-6xl md:text-7xl tracking-brand">
            {{ $hero?->localizedTitle() ?: 'ORVESSA' }}
        </h1>
        <p class="editorial-rise mt-6 max-w-md text-sm text-ivory/85 leading-relaxed" style="animation-delay:.15s">
            {{ $hero?->localizedBody() ?: __('Luxury Contemporary Womenswear') }}
        </p>
        <a href="{{ $hero?->cta_url ?: route('catalog.new') }}"
           class="editorial-rise mt-10 inline-flex border border-ivory px-10 py-3 text-[11px] uppercase tracking-nav hover:bg-ivory hover:text-espresso transition-colors duration-300"
           style="animation-delay:.28s">
            {{ $hero?->localizedCta() ?: __('Shop Now') }}
        </a>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-20">
    <div class="text-center">
        <h2 class="font-display text-3xl tracking-wide">{{ __('Shop by Category') }}</h2>
    </div>
    <div class="mt-12 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 md:gap-6">
        @foreach ($categories as $category)
            <a href="{{ route('catalog.category', $category->slug) }}" class="group">
                <div class="aspect-[3/4] overflow-hidden bg-cream">
                    @if ($category->imageUrl())
                        <img src="{{ $category->imageUrl() }}"
                             alt="{{ $category->localizedName() }}"
                             class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.04]">
                    @else
                        <div class="h-full w-full bg-gradient-to-b from-taupe/30 to-champagne/40"></div>
                    @endif
                </div>
                <p class="mt-3 text-center text-[11px] uppercase tracking-nav">{{ $category->localizedName() }}</p>
            </a>
        @endforeach
    </div>
</section>

<section class="bg-cream py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="font-display text-3xl tracking-wide">{{ __('Featured') }}</h2>
        </div>
        <div class="mt-12 grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8">
            @foreach ($featured as $product)
                @include('storefront.partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endsection
