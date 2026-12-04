@extends('layouts.storefront')

@section('title', __('Order').' '.$order->number.' | ORVESSA')

@section('content')
<section class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 py-14">
    <a href="{{ route('account.index') }}" class="text-[11px] uppercase tracking-nav text-olive">{{ __('Back to account') }}</a>
    <h1 class="mt-4 font-display text-3xl tracking-wide">{{ __('Order') }} {{ $order->number }}</h1>
    <p class="mt-2 text-sm text-olive">{{ __('Status') }}: {{ ucfirst($order->status) }}</p>

    <div class="mt-8 space-y-4 border border-taupe/30 bg-cream p-6">
        @foreach ($order->items as $item)
            <div class="flex justify-between text-sm gap-4">
                <div>
                    <p>{{ $item->product_name }}</p>
                    <p class="text-xs text-olive">{{ $item->variant_label }} × {{ $item->quantity }}</p>
                </div>
                <p>{{ number_format($item->line_total, 0) }} {{ __('EGP') }}</p>
            </div>
        @endforeach
        <div class="border-t border-taupe/30 pt-4 flex justify-between text-sm font-medium">
            <span>{{ __('Total') }}</span>
            <span>{{ number_format($order->total, 0) }} {{ __('EGP') }}</span>
        </div>
    </div>
</section>
@endsection
