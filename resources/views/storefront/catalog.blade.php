@extends('layouts.storefront')

@section('title', $title.' | ORVESSA')

@section('content')
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14">
    <div class="text-center editorial-rise">
        <h1 class="font-display text-4xl tracking-wide">{{ $title }}</h1>
        @if ($entity && method_exists($entity, 'localizedDescription') && $entity->localizedDescription())
            <p class="mt-4 mx-auto max-w-xl text-sm text-olive leading-relaxed">{{ $entity->localizedDescription() }}</p>
        @endif
    </div>

    <form method="get" class="mt-10 grid gap-4 border border-taupe/30 bg-cream/60 p-4 md:grid-cols-6 md:items-end">
        @if (request()->routeIs('catalog.search'))
            <input type="hidden" name="q" value="{{ $filters['q'] ?? '' }}">
        @endif
        <div>
            <label class="text-[10px] uppercase tracking-nav text-olive">{{ __('Size') }}</label>
            <select name="size" class="mt-1 w-full border border-taupe/40 bg-ivory px-2 py-2 text-sm focus:border-espresso focus:ring-0">
                <option value="">{{ __('All') }}</option>
                @foreach ($filterSizes as $size)
                    <option value="{{ $size }}" @selected(($filters['size'] ?? '') === $size)>{{ $size }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-[10px] uppercase tracking-nav text-olive">{{ __('Color') }}</label>
            <select name="color" class="mt-1 w-full border border-taupe/40 bg-ivory px-2 py-2 text-sm focus:border-espresso focus:ring-0">
                <option value="">{{ __('All') }}</option>
                @foreach ($filterColors as $color)
                    <option value="{{ $color->color_en }}" @selected(($filters['color'] ?? '') === $color->color_en)>{{ $color->color_en }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-[10px] uppercase tracking-nav text-olive">{{ __('Min price') }}</label>
            <input type="number" name="min_price" value="{{ $filters['min_price'] ?? '' }}" class="mt-1 w-full border border-taupe/40 bg-ivory px-2 py-2 text-sm focus:border-espresso focus:ring-0">
        </div>
        <div>
            <label class="text-[10px] uppercase tracking-nav text-olive">{{ __('Max price') }}</label>
            <input type="number" name="max_price" value="{{ $filters['max_price'] ?? '' }}" class="mt-1 w-full border border-taupe/40 bg-ivory px-2 py-2 text-sm focus:border-espresso focus:ring-0">
        </div>
        <div>
            <label class="text-[10px] uppercase tracking-nav text-olive">{{ __('Sort') }}</label>
            <select name="sort" class="mt-1 w-full border border-taupe/40 bg-ivory px-2 py-2 text-sm focus:border-espresso focus:ring-0">
                <option value="newest" @selected(($filters['sort'] ?? '') === 'newest')>{{ __('Newest') }}</option>
                <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>{{ __('Price: Low to High') }}</option>
                <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>{{ __('Price: High to Low') }}</option>
                <option value="name" @selected(($filters['sort'] ?? '') === 'name')>{{ __('Name') }}</option>
            </select>
        </div>
        <button class="bg-espresso text-ivory px-4 py-2.5 text-[11px] uppercase tracking-nav">{{ __('Filter') }}</button>
    </form>

    <div class="mt-12 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 md:gap-8">
        @forelse ($products as $product)
            @include('storefront.partials.product-card', ['product' => $product])
        @empty
            <p class="col-span-full text-center text-olive py-20">{{ __('No products found.') }}</p>
        @endforelse
    </div>

    <div class="mt-12">
        {{ $products->links() }}
    </div>
</section>
@endsection
