@extends('layouts.storefront')

@section('title', __('Wishlist').' | ORVESSA')

@section('content')
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14">
    <h1 class="text-center font-display text-4xl tracking-wide">{{ __('Wishlist') }}</h1>
    <div class="mt-12 grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8">
        @forelse ($products as $product)
            <div>
                @include('storefront.partials.product-card', ['product' => $product])
                <form action="{{ route('wishlist.destroy', $product->slug) }}" method="post" class="mt-3 text-center">
                    @csrf
                    @method('DELETE')
                    <button class="text-[10px] uppercase tracking-nav text-olive underline">{{ __('Remove') }}</button>
                </form>
            </div>
        @empty
            <p class="col-span-full text-center text-olive py-16">{{ __('Your wishlist is empty.') }}</p>
        @endforelse
    </div>
</section>
@endsection
