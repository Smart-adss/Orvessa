@extends('layouts.storefront')

@section('title', __('Collections').' | ORVESSA')

@section('content')
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14">
    <h1 class="text-center font-display text-4xl tracking-wide">{{ __('Collections') }}</h1>
    <div class="mt-12 grid gap-8 md:grid-cols-2">
        @foreach ($collections as $collection)
            <a href="{{ route('collections.show', $collection->slug) }}" class="group relative block overflow-hidden bg-cream min-h-[420px]">
                @if ($collection->image_path)
                    <img src="{{ str_starts_with($collection->image_path, '/') ? $collection->image_path : Storage::url($collection->image_path) }}"
                         alt="{{ $collection->localizedName() }}"
                         class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
                @else
                    <div class="absolute inset-0 bg-gradient-to-br from-espresso via-olive to-champagne"></div>
                @endif
                <div class="absolute inset-0 bg-espresso/35"></div>
                <div class="relative flex h-full min-h-[420px] flex-col items-center justify-end p-10 text-center text-ivory">
                    <h2 class="font-display text-3xl tracking-wide">{{ $collection->localizedName() }}</h2>
                    <span class="mt-4 text-[11px] uppercase tracking-nav border border-ivory px-6 py-2">{{ __('View collection') }}</span>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endsection
