@extends('layouts.storefront')

@section('title', $product->metaTitle())
@section('meta_description', $product->metaDescription())

@section('content')
@php
    $colors = collect($product->availableColors());
    $sizes = $product->availableSizes();
    $variants = $product->variants->where('is_active', true)->values();
@endphp
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 lg:py-16">
    <div class="grid gap-10 lg:grid-cols-2 lg:gap-16">
        <div class="space-y-3">
            @forelse ($product->images as $image)
                <div class="aspect-[3/4] overflow-hidden bg-cream {{ $loop->first ? 'editorial-fade' : '' }}">
                    <img src="{{ $image->url() }}" alt="{{ $image->localizedAlt() ?: $product->localizedName() }}" class="h-full w-full object-cover">
                </div>
            @empty
                <div class="aspect-[3/4] bg-gradient-to-br from-champagne/50 to-taupe/40"></div>
            @endforelse
        </div>

        <div class="lg:sticky lg:top-10 lg:self-start editorial-rise">
            <p class="text-[10px] uppercase tracking-nav text-olive">{{ $product->category?->localizedName() }}</p>
            <h1 class="mt-3 font-display text-3xl sm:text-4xl tracking-wide">{{ $product->localizedName() }}</h1>
            <p class="mt-4 text-sm text-espresso">{{ $product->formattedPrice() }}</p>
            <p class="mt-6 text-sm leading-relaxed text-olive">{{ $product->localizedDescription() }}</p>

            <form action="{{ route('cart.store') }}" method="post" class="mt-10 space-y-8" id="pdp-form">
                @csrf
                <input type="hidden" name="variant_id" id="variant_id" value="{{ $variants->first()?->id }}">

                @if ($colors->isNotEmpty())
                    <div>
                        <p class="text-[11px] uppercase tracking-nav mb-3">{{ __('Color') }}</p>
                        <div class="flex flex-wrap gap-3" id="color-swatches">
                            @foreach ($colors as $color)
                                <button type="button"
                                    data-color="{{ $color->color_en }}"
                                    class="color-swatch h-8 w-8 border border-taupe/60 {{ $loop->first ? 'ring-1 ring-espresso ring-offset-2 ring-offset-ivory' : '' }}"
                                    style="background: {{ $color->color_hex ?: '#B9AA96' }}"
                                    aria-label="{{ $color->localizedColor() }}"></button>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (count($sizes))
                    <div>
                        <p class="text-[11px] uppercase tracking-nav mb-3">{{ __('Size') }}</p>
                        <div class="grid grid-cols-4 gap-2" id="size-grid">
                            @foreach ($sizes as $size)
                                <button type="button" data-size="{{ $size }}"
                                    class="size-btn border border-taupe/50 py-3 text-xs tracking-wide hover:border-espresso {{ $loop->first ? 'bg-espresso text-ivory border-espresso' : 'bg-transparent' }}">
                                    {{ $size }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <button type="submit" class="w-full bg-espresso text-ivory py-4 text-[11px] uppercase tracking-nav hover:bg-espresso/90 transition-colors">
                    {{ __('ADD TO BAG') }}
                </button>
            </form>

            @auth
                @php $saved = auth()->user()->wishlistProducts()->where('product_id', $product->id)->exists(); @endphp
                @if ($saved)
                    <form action="{{ route('wishlist.destroy', $product->slug) }}" method="post" class="mt-3">
                        @csrf
                        @method('DELETE')
                        <button class="w-full border border-taupe/50 py-3 text-[11px] uppercase tracking-nav">{{ __('Remove from wishlist') }}</button>
                    </form>
                @else
                    <form action="{{ route('wishlist.store', $product->slug) }}" method="post" class="mt-3">
                        @csrf
                        <button class="w-full border border-espresso py-3 text-[11px] uppercase tracking-nav">{{ __('Save to wishlist') }}</button>
                    </form>
                @endif
            @else
                <p class="mt-4 text-center text-xs text-olive">
                    <a href="{{ route('login') }}" class="underline">{{ __('Login') }}</a> {{ __('to save to wishlist') }}
                </p>
            @endauth

            @if ($product->localizedCare())
                <div class="mt-10 border-t border-taupe/30 pt-6">
                    <p class="text-[11px] uppercase tracking-nav">{{ __('Care') }}</p>
                    <p class="mt-2 text-sm text-olive">{{ $product->localizedCare() }}</p>
                </div>
            @endif
        </div>
    </div>

    @if ($related->isNotEmpty())
        <div class="mt-24">
            <h2 class="text-center font-display text-2xl tracking-wide">{{ __('You may also like') }}</h2>
            <div class="mt-10 grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($related as $item)
                    @include('storefront.partials.product-card', ['product' => $item])
                @endforeach
            </div>
        </div>
    @endif
</section>

<script>
    (() => {
        const variants = @json($variantPayload);
        const variantInput = document.getElementById('variant_id');
        let selectedColor = variants[0]?.color || null;
        let selectedSize = variants[0]?.size || null;

        const sync = () => {
            const match = variants.find(v =>
                (!selectedColor || v.color === selectedColor) &&
                (!selectedSize || v.size === selectedSize)
            );
            if (match) variantInput.value = match.id;
        };

        document.querySelectorAll('.color-swatch').forEach(btn => {
            btn.addEventListener('click', () => {
                selectedColor = btn.dataset.color;
                document.querySelectorAll('.color-swatch').forEach(b => b.classList.remove('ring-1', 'ring-espresso', 'ring-offset-2', 'ring-offset-ivory'));
                btn.classList.add('ring-1', 'ring-espresso', 'ring-offset-2', 'ring-offset-ivory');
                sync();
            });
        });

        document.querySelectorAll('.size-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                selectedSize = btn.dataset.size;
                document.querySelectorAll('.size-btn').forEach(b => {
                    b.classList.remove('bg-espresso', 'text-ivory', 'border-espresso');
                    b.classList.add('bg-transparent');
                });
                btn.classList.add('bg-espresso', 'text-ivory', 'border-espresso');
                btn.classList.remove('bg-transparent');
                sync();
            });
        });
    })();
</script>
@endsection
