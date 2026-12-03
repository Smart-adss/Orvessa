<footer class="mt-24 border-t border-taupe/30 bg-cream">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 grid gap-10 md:grid-cols-3">
        <div>
            <div class="font-display text-xl tracking-brand">ORVESSA</div>
            <p class="mt-4 text-sm text-olive leading-relaxed max-w-xs">{{ __('Luxury Contemporary Womenswear') }}. {{ __('Egypt local shipping only') }}.</p>
        </div>
        <div class="text-sm text-espresso/80 space-y-2">
            <a class="block hover:text-espresso" href="{{ route('catalog.new') }}">{{ __('New In') }}</a>
            <a class="block hover:text-espresso" href="{{ route('collections.index') }}">{{ __('Collections') }}</a>
            <a class="block hover:text-espresso" href="{{ route('cart.index') }}">{{ __('Bag') }}</a>
        </div>
        <div class="text-sm text-olive">
            <p>{{ __('Cash on Delivery') }} · EGP</p>
            <p class="mt-2">Cairo · Alexandria · Nationwide Egypt</p>
        </div>
    </div>
</footer>
