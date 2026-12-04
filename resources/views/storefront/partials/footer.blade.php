<footer class="mt-24 border-t border-taupe/30 bg-cream">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 grid gap-10 md:grid-cols-4">
        <div>
            <img src="{{ asset('brand/orvessa-logo-stacked.jpg') }}" alt="ORVESSA" class="h-14 w-auto object-contain">
            <div class="mt-3 font-display text-xl tracking-brand">ORVESSA</div>
            <p class="mt-4 text-sm text-olive leading-relaxed max-w-xs">{{ __('Luxury Contemporary Womenswear') }}. {{ __('Egypt local shipping only') }}.</p>
        </div>
        <div class="text-sm text-espresso/80 space-y-2">
            <p class="text-[11px] uppercase tracking-nav text-olive mb-3">{{ __('Shop') }}</p>
            <a class="block hover:text-espresso" href="{{ route('catalog.new') }}">{{ __('New In') }}</a>
            <a class="block hover:text-espresso" href="{{ route('collections.index') }}">{{ __('Collections') }}</a>
            <a class="block hover:text-espresso" href="{{ route('cart.index') }}">{{ __('Bag') }}</a>
        </div>
        <div class="text-sm text-espresso/80 space-y-2">
            <p class="text-[11px] uppercase tracking-nav text-olive mb-3">{{ __('Help') }}</p>
            <a class="block hover:text-espresso" href="{{ route('pages.show', 'about') }}">{{ __('About') }}</a>
            <a class="block hover:text-espresso" href="{{ route('pages.show', 'contact') }}">{{ __('Contact') }}</a>
            <a class="block hover:text-espresso" href="{{ route('pages.show', 'shipping-returns') }}">{{ __('Shipping & Returns') }}</a>
            <a class="block hover:text-espresso" href="{{ route('pages.show', 'privacy') }}">{{ __('Privacy') }}</a>
        </div>
        <div>
            <p class="text-[11px] uppercase tracking-nav text-olive">{{ __('Newsletter') }}</p>
            <p class="mt-2 text-sm text-olive">{{ __('Quiet updates. No noise.') }}</p>
            <form action="{{ route('newsletter.store') }}" method="post" class="mt-4 flex gap-2">
                @csrf
                <input type="email" name="email" required placeholder="{{ __('Email') }}"
                       class="flex-1 border border-taupe/40 bg-ivory px-3 py-2 text-sm focus:border-espresso focus:ring-0">
                <button class="border border-espresso px-4 text-[10px] uppercase tracking-nav">{{ __('Join') }}</button>
            </form>
            <p class="mt-6 text-sm text-olive">{{ __('Cash on Delivery') }} · EGP</p>
        </div>
    </div>
</footer>
