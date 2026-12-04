@php
    $nav = [
        ['label' => __('New In'), 'route' => route('catalog.new')],
        ['label' => __('Collections'), 'route' => route('collections.index')],
        ['label' => __('Dresses'), 'route' => route('catalog.category', 'dresses')],
        ['label' => __('Tailoring'), 'route' => route('catalog.category', 'tailoring')],
        ['label' => __('Knitwear'), 'route' => route('catalog.category', 'knitwear')],
        ['label' => __('Outerwear'), 'route' => route('catalog.category', 'outerwear')],
        ['label' => __('Accessories'), 'route' => route('catalog.category', 'accessories')],
    ];
@endphp

<header class="relative z-40 border-b border-taupe/30 bg-ivory/95 backdrop-blur-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-3 items-center gap-4 py-4 sm:py-5">
            <nav class="hidden lg:flex items-center gap-5 text-[10px] uppercase tracking-nav text-espresso/80">
                @foreach ($nav as $item)
                    <a href="{{ $item['route'] }}" class="hover:text-espresso transition-colors duration-300 whitespace-nowrap">{{ $item['label'] }}</a>
                @endforeach
            </nav>

            <button type="button" class="lg:hidden justify-self-start text-[10px] uppercase tracking-nav" onclick="document.getElementById('mobile-nav').classList.toggle('hidden')">
                Menu
            </button>

            <a href="{{ route('home') }}" class="justify-self-center text-center editorial-fade group">
                <img src="{{ asset('brand/orvessa-logo-stacked.jpg') }}" alt="ORVESSA" class="mx-auto h-12 sm:h-14 w-auto object-contain">
                <div class="mt-1 font-display text-lg sm:text-xl tracking-brand text-espresso">ORVESSA</div>
                <div class="text-[9px] uppercase tracking-nav text-olive">{{ __('Luxury Contemporary Womenswear') }}</div>
            </a>

            <div class="justify-self-end flex items-center gap-3 sm:gap-4 text-[10px] uppercase tracking-nav">
                <form action="{{ route('catalog.search') }}" method="get" class="hidden md:block">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search') }}"
                           class="w-28 border-0 border-b border-taupe/50 bg-transparent px-0 py-1 text-[10px] tracking-nav uppercase placeholder:text-olive/70 focus:border-espresso focus:ring-0">
                </form>
                <a href="{{ route('locale.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="hover:text-olive transition-colors">
                    {{ app()->getLocale() === 'ar' ? 'EN' : 'AR' }}
                </a>
                @auth
                    <a href="{{ route('wishlist.index') }}" class="hover:text-olive transition-colors hidden sm:inline">{{ __('Wishlist') }}</a>
                @endauth
                <a href="{{ auth()->check() ? route('account.index') : route('login') }}" class="hover:text-olive transition-colors">{{ __('Account') }}</a>
                <a href="{{ route('cart.index') }}" class="hover:text-olive transition-colors">{{ __('Bag') }} ({{ $cartCount }})</a>
            </div>
        </div>
    </div>

    <div id="mobile-nav" class="hidden lg:hidden border-t border-taupe/30 bg-cream">
        <div class="px-4 py-4 flex flex-col gap-3 text-[11px] uppercase tracking-nav">
            @foreach ($nav as $item)
                <a href="{{ $item['route'] }}">{{ $item['label'] }}</a>
            @endforeach
            @auth
                <a href="{{ route('wishlist.index') }}">{{ __('Wishlist') }}</a>
                <a href="{{ route('account.profile') }}">{{ __('Profile') }}</a>
            @endauth
            <form action="{{ route('catalog.search') }}" method="get" class="pt-2">
                <input type="search" name="q" placeholder="{{ __('Search') }}"
                       class="w-full border border-taupe/40 bg-ivory px-3 py-2 text-[11px] tracking-nav uppercase focus:border-espresso focus:ring-0">
            </form>
        </div>
    </div>
</header>
