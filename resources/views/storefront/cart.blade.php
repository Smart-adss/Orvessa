@extends('layouts.storefront')

@section('title', __('Your Bag').' | ORVESSA')

@section('content')
<section class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-14">
    <h1 class="text-center font-display text-4xl tracking-wide">{{ __('Your Bag') }}</h1>

    @if ($items->isEmpty())
        <p class="mt-16 text-center text-olive">{{ __('Empty bag') }}</p>
        <div class="mt-8 text-center">
            <a href="{{ route('catalog.new') }}" class="inline-flex border border-espresso px-8 py-3 text-[11px] uppercase tracking-nav">{{ __('Continue Shopping') }}</a>
        </div>
    @else
        <div class="mt-12 space-y-8">
            @foreach ($items as $item)
                <div class="grid grid-cols-[96px_1fr] gap-5 border-b border-taupe/30 pb-8 md:grid-cols-[120px_1fr_auto]">
                    <div class="aspect-[3/4] overflow-hidden bg-cream">
                        @if ($item['product']->primaryImage())
                            <img src="{{ $item['product']->primaryImage()->url() }}" alt="" class="h-full w-full object-cover">
                        @endif
                    </div>
                    <div>
                        <h2 class="text-sm tracking-wide">{{ $item['product']->localizedName() }}</h2>
                        <p class="mt-1 text-xs text-olive">{{ $item['variant']->label() }}</p>
                        <p class="mt-2 text-xs">{{ number_format($item['unit_price'], 0) }} {{ __('EGP') }}</p>
                        <form action="{{ route('cart.update', $item['variant_id']) }}" method="post" class="mt-4 flex items-center gap-3">
                            @csrf
                            @method('PATCH')
                            <label class="text-[10px] uppercase tracking-nav">{{ __('Quantity') }}</label>
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="0" max="10"
                                   class="w-16 border border-taupe/40 bg-ivory px-2 py-1 text-sm focus:border-espresso focus:ring-0">
                            <button class="text-[10px] uppercase tracking-nav underline">{{ __('Update') }}</button>
                        </form>
                        <form action="{{ route('cart.destroy', $item['variant_id']) }}" method="post" class="mt-2">
                            @csrf
                            @method('DELETE')
                            <button class="text-[10px] uppercase tracking-nav text-olive">{{ __('Remove') }}</button>
                        </form>
                    </div>
                    <div class="hidden md:block text-sm">{{ number_format($item['line_total'], 0) }} {{ __('EGP') }}</div>
                </div>
            @endforeach
        </div>

        <div class="mt-10 grid gap-8 md:grid-cols-2">
            <form action="{{ route('cart.promo') }}" method="post" class="space-y-3">
                @csrf
                <label class="text-[11px] uppercase tracking-nav">{{ __('Promo code') }}</label>
                <div class="flex gap-2">
                    <input type="text" name="code" value="{{ $promo }}" class="flex-1 border border-taupe/40 bg-ivory px-3 py-2 text-sm focus:border-espresso focus:ring-0">
                    <button class="border border-espresso px-5 text-[11px] uppercase tracking-nav">{{ __('Apply') }}</button>
                </div>
                @error('code') <p class="text-xs text-red-700">{{ $message }}</p> @enderror
            </form>

            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span>{{ __('Subtotal') }}</span><span>{{ number_format($subtotal, 0) }} {{ __('EGP') }}</span></div>
                @if ($discount > 0)
                    <div class="flex justify-between text-olive"><span>{{ __('Discount') }}</span><span>-{{ number_format($discount, 0) }} {{ __('EGP') }}</span></div>
                @endif
                <div class="flex justify-between border-t border-taupe/30 pt-3 font-medium"><span>{{ __('Total') }}</span><span>{{ number_format($total, 0) }} {{ __('EGP') }}</span></div>
                <a href="{{ route('checkout.show') }}" class="mt-6 flex w-full items-center justify-center bg-espresso py-4 text-[11px] uppercase tracking-nav text-ivory">{{ __('Checkout') }}</a>
            </div>
        </div>
    @endif
</section>
@endsection
