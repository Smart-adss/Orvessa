@extends('layouts.storefront')

@section('title', __('Order Confirmation').' | ORVESSA')

@section('content')
<section class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 py-20 text-center">
    <p class="text-[11px] uppercase tracking-nav text-olive editorial-fade">ORVESSA</p>
    <h1 class="mt-4 font-display text-4xl tracking-wide editorial-rise">{{ __('Thank you for your order') }}</h1>
    <p class="mt-4 text-sm text-olive">{{ __('Order') }} <span class="text-espresso">{{ $order->number }}</span></p>
    <p class="mt-2 text-sm">{{ __('Status') }}: {{ ucfirst($order->status) }} · {{ __('Cash on Delivery') }}</p>

    <div class="mt-12 border border-taupe/30 bg-cream p-8 text-start space-y-4">
        @foreach ($order->items as $item)
            <div class="flex justify-between text-sm gap-4">
                <div>
                    <p>{{ $item->product_name }}</p>
                    <p class="text-xs text-olive">{{ $item->variant_label }} × {{ $item->quantity }}</p>
                </div>
                <p>{{ number_format($item->line_total, 0) }} {{ __('EGP') }}</p>
            </div>
        @endforeach
        <div class="border-t border-taupe/30 pt-4 space-y-2 text-sm">
            <div class="flex justify-between"><span>{{ __('Subtotal') }}</span><span>{{ number_format($order->subtotal, 0) }}</span></div>
            <div class="flex justify-between"><span>{{ __('Shipping') }}</span><span>{{ number_format($order->shipping_fee, 0) }}</span></div>
            @if ($order->discount > 0)
                <div class="flex justify-between"><span>{{ __('Discount') }}</span><span>-{{ number_format($order->discount, 0) }}</span></div>
            @endif
            <div class="flex justify-between font-medium"><span>{{ __('Total') }}</span><span>{{ number_format($order->total, 0) }} {{ __('EGP') }}</span></div>
        </div>
        <div class="border-t border-taupe/30 pt-4 text-sm text-olive">
            <p>{{ $order->customer_name }} · {{ $order->customer_phone }}</p>
            <p>{{ $order->address_line }}, {{ $order->city }}, {{ $order->governorate }}</p>
        </div>
    </div>

    <a href="{{ route('home') }}" class="mt-10 inline-flex border border-espresso px-8 py-3 text-[11px] uppercase tracking-nav">{{ __('Continue Shopping') }}</a>
</section>
@endsection
