@extends('layouts.storefront')

@section('title', __('Checkout').' | ORVESSA')

@section('content')
<section class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-14">
    <h1 class="text-center font-display text-4xl tracking-wide">{{ __('Checkout') }}</h1>
    <p class="mt-3 text-center text-sm text-olive">{{ __('Cash on Delivery') }} · {{ __('Egypt local shipping only') }}</p>

    <form action="{{ route('checkout.store') }}" method="post" class="mt-12 grid gap-12 lg:grid-cols-[1.2fr_0.8fr]">
        @csrf
        <div class="space-y-5">
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="text-[11px] uppercase tracking-nav">{{ __('Full name') }}</label>
                    <input name="customer_name" value="{{ old('customer_name', $defaultAddress?->full_name ?? $user?->name) }}" required class="mt-2 w-full border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
                    @error('customer_name') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-[11px] uppercase tracking-nav">{{ __('Phone') }}</label>
                    <input name="customer_phone" value="{{ old('customer_phone', $defaultAddress?->phone ?? $user?->phone) }}" required class="mt-2 w-full border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
                    @error('customer_phone') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label class="text-[11px] uppercase tracking-nav">{{ __('Email') }}</label>
                <input type="email" name="customer_email" value="{{ old('customer_email', $user?->email) }}" required class="mt-2 w-full border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
                @error('customer_email') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="text-[11px] uppercase tracking-nav">{{ __('Governorate') }}</label>
                    <select name="governorate" required class="mt-2 w-full border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
                        <option value="">—</option>
                        @foreach ($zones as $zone)
                            <option value="{{ $zone->code }}" @selected(old('governorate', $defaultAddress?->governorate) === $zone->code)>
                                {{ $zone->localizedName() }} — {{ number_format($zone->fee, 0) }} {{ __('EGP') }}
                            </option>
                        @endforeach
                    </select>
                    @error('governorate') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-[11px] uppercase tracking-nav">{{ __('City') }}</label>
                    <input name="city" value="{{ old('city', $defaultAddress?->city) }}" required class="mt-2 w-full border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
                </div>
            </div>
            <div>
                <label class="text-[11px] uppercase tracking-nav">{{ __('Address') }}</label>
                <input name="address_line" value="{{ old('address_line', $defaultAddress?->address_line) }}" required class="mt-2 w-full border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
            </div>
            <div class="grid gap-5 md:grid-cols-3">
                <div>
                    <label class="text-[11px] uppercase tracking-nav">{{ __('Building') }}</label>
                    <input name="building" value="{{ old('building', $defaultAddress?->building) }}" class="mt-2 w-full border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
                </div>
                <div>
                    <label class="text-[11px] uppercase tracking-nav">{{ __('Apartment') }}</label>
                    <input name="apartment" value="{{ old('apartment', $defaultAddress?->apartment) }}" class="mt-2 w-full border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
                </div>
                <div>
                    <label class="text-[11px] uppercase tracking-nav">{{ __('Postal code') }}</label>
                    <input name="postal_code" value="{{ old('postal_code', $defaultAddress?->postal_code) }}" class="mt-2 w-full border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
                </div>
            </div>
            <div>
                <label class="text-[11px] uppercase tracking-nav">{{ __('Order notes') }}</label>
                <textarea name="notes" rows="3" class="mt-2 w-full border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">{{ old('notes') }}</textarea>
            </div>

            <div class="border border-taupe/40 bg-cream p-5">
                <p class="text-[11px] uppercase tracking-nav">{{ __('Payment') }}</p>
                <p class="mt-2 text-sm text-olive">{{ __('Cash on Delivery') }} — {{ __('Pay with cash when your order arrives in Egypt.') }}</p>
            </div>
        </div>

        <aside class="border border-taupe/30 bg-cream p-6 h-fit space-y-4">
            @foreach ($items as $item)
                <div class="flex justify-between gap-4 text-sm">
                    <div>
                        <p>{{ $item['product']->localizedName() }}</p>
                        <p class="text-xs text-olive">{{ $item['variant']->label() }} × {{ $item['quantity'] }}</p>
                    </div>
                    <p>{{ number_format($item['line_total'], 0) }}</p>
                </div>
            @endforeach
            <div class="border-t border-taupe/30 pt-4 space-y-2 text-sm">
                <div class="flex justify-between"><span>{{ __('Subtotal') }}</span><span>{{ number_format($totals['subtotal'], 0) }} {{ __('EGP') }}</span></div>
                @if ($totals['discount'] > 0)
                    <div class="flex justify-between text-olive"><span>{{ __('Discount') }}</span><span>-{{ number_format($totals['discount'], 0) }}</span></div>
                @endif
                <div class="flex justify-between"><span>{{ __('Shipping') }}</span><span class="text-olive text-xs">{{ __('Governorate') }}</span></div>
                <div class="flex justify-between font-medium border-t border-taupe/30 pt-3"><span>{{ __('Total') }}</span><span>{{ number_format($totals['total'], 0) }} {{ __('EGP') }}+</span></div>
            </div>
            <button class="w-full bg-espresso py-4 text-[11px] uppercase tracking-nav text-ivory">{{ __('Place Order') }}</button>
        </aside>
    </form>
</section>
@endsection
