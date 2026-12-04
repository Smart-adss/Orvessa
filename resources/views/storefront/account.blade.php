@extends('layouts.storefront')

@section('title', __('Account').' | ORVESSA')

@section('content')
<section class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-14">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="font-display text-3xl tracking-wide">{{ __('Account') }}</h1>
            <p class="mt-2 text-sm text-olive">{{ $user->name }} · {{ $user->email }}</p>
            <div class="mt-4 flex flex-wrap gap-4 text-[11px] uppercase tracking-nav">
                <a href="{{ route('account.profile') }}" class="underline">{{ __('Profile') }}</a>
                <a href="{{ route('wishlist.index') }}" class="underline">{{ __('Wishlist') }}</a>
            </div>
        </div>
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button class="text-[11px] uppercase tracking-nav underline">{{ __('Logout') }}</button>
        </form>
    </div>

    <h2 class="mt-12 text-[11px] uppercase tracking-nav">{{ __('Order history') }}</h2>
    <div class="mt-4 divide-y divide-taupe/30 border-y border-taupe/30">
        @forelse ($orders as $order)
            <a href="{{ route('account.orders.show', $order->number) }}" class="flex items-center justify-between py-4 text-sm hover:bg-cream/60 px-2">
                <div>
                    <p>{{ $order->number }}</p>
                    <p class="text-xs text-olive">{{ $order->created_at->format('d M Y') }}</p>
                </div>
                <div class="text-end">
                    <p>{{ number_format($order->total, 0) }} {{ __('EGP') }}</p>
                    <p class="text-xs text-olive">{{ ucfirst($order->status) }}</p>
                </div>
            </a>
        @empty
            <p class="py-8 text-sm text-olive">{{ __('No orders yet.') }}</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
</section>
@endsection
