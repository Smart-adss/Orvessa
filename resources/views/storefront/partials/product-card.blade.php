@php
    $image = $product->primaryImage();
@endphp
<a href="{{ route('products.show', $product->slug) }}" class="group block">
    <div class="aspect-[3/4] overflow-hidden bg-cream">
        @if ($image)
            <img src="{{ $image->url() }}" alt="{{ $image->localizedAlt() ?: $product->localizedName() }}"
                 class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
        @else
            <div class="h-full w-full bg-gradient-to-br from-champagne/40 via-ivory to-taupe/50"></div>
        @endif
    </div>
    <div class="mt-4 space-y-1">
        <h3 class="text-sm tracking-wide text-espresso">{{ $product->localizedName() }}</h3>
        <p class="text-xs text-olive">{{ $product->formattedPrice() }}</p>
    </div>
</a>
