@extends('layouts.storefront')

@section('title', __('Profile').' | ORVESSA')

@section('content')
<section class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-14">
    <div class="flex items-center justify-between gap-4">
        <h1 class="font-display text-3xl tracking-wide">{{ __('Profile') }}</h1>
        <a href="{{ route('account.index') }}" class="text-[11px] uppercase tracking-nav text-olive">{{ __('My Orders') }}</a>
    </div>

    <form method="post" action="{{ route('account.profile.update') }}" class="mt-10 grid gap-5 md:grid-cols-2 border border-taupe/30 bg-cream p-6">
        @csrf
        @method('PUT')
        <div>
            <label class="text-[11px] uppercase tracking-nav">{{ __('Name') }}</label>
            <input name="name" value="{{ old('name', $user->name) }}" required class="mt-2 w-full border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
        </div>
        <div>
            <label class="text-[11px] uppercase tracking-nav">{{ __('Phone') }}</label>
            <input name="phone" value="{{ old('phone', $user->phone) }}" class="mt-2 w-full border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
        </div>
        <div>
            <label class="text-[11px] uppercase tracking-nav">{{ __('Email') }}</label>
            <input value="{{ $user->email }}" disabled class="mt-2 w-full border border-taupe/30 bg-ivory/60 px-3 py-2.5 text-sm text-olive">
        </div>
        <div>
            <label class="text-[11px] uppercase tracking-nav">{{ __('Language') }}</label>
            <select name="locale" class="mt-2 w-full border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
                <option value="en" @selected(old('locale', $user->locale) === 'en')>English</option>
                <option value="ar" @selected(old('locale', $user->locale) === 'ar')>العربية</option>
            </select>
        </div>
        <div class="md:col-span-2">
            <button class="bg-espresso text-ivory px-8 py-3 text-[11px] uppercase tracking-nav">{{ __('Save') }}</button>
        </div>
    </form>

    <h2 class="mt-14 text-[11px] uppercase tracking-nav">{{ __('Addresses') }}</h2>
    <div class="mt-4 space-y-4">
        @forelse ($addresses as $address)
            <div class="flex items-start justify-between gap-4 border border-taupe/30 p-4 text-sm">
                <div>
                    <p class="font-medium">{{ $address->label ?: __('Address') }} @if($address->is_default)<span class="text-olive">({{ __('Default') }})</span>@endif</p>
                    <p class="mt-1 text-olive">{{ $address->full_name }} · {{ $address->phone }}</p>
                    <p class="text-olive">{{ $address->address_line }}, {{ $address->city }}, {{ $address->governorate }}</p>
                </div>
                <form method="post" action="{{ route('account.addresses.destroy', $address) }}">
                    @csrf
                    @method('DELETE')
                    <button class="text-[10px] uppercase tracking-nav text-olive underline">{{ __('Remove') }}</button>
                </form>
            </div>
        @empty
            <p class="text-sm text-olive">{{ __('No saved addresses yet.') }}</p>
        @endforelse
    </div>

    <form method="post" action="{{ route('account.addresses.store') }}" class="mt-8 grid gap-4 border border-taupe/30 bg-cream p-6 md:grid-cols-2">
        @csrf
        <div class="md:col-span-2 text-[11px] uppercase tracking-nav">{{ __('Add address') }}</div>
        <input name="label" placeholder="{{ __('Label') }}" class="border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
        <input name="full_name" required placeholder="{{ __('Full name') }}" class="border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
        <input name="phone" required placeholder="{{ __('Phone') }}" class="border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
        <select name="governorate" required class="border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
            <option value="">{{ __('Governorate') }}</option>
            @foreach ($zones as $zone)
                <option value="{{ $zone->code }}">{{ $zone->localizedName() }}</option>
            @endforeach
        </select>
        <input name="city" required placeholder="{{ __('City') }}" class="border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
        <input name="address_line" required placeholder="{{ __('Address') }}" class="md:col-span-2 border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
        <input name="building" placeholder="{{ __('Building') }}" class="border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
        <input name="apartment" placeholder="{{ __('Apartment') }}" class="border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
        <label class="md:col-span-2 flex items-center gap-2 text-xs text-olive">
            <input type="checkbox" name="is_default" value="1" class="border-taupe text-espresso focus:ring-espresso"> {{ __('Default') }}
        </label>
        <button class="md:col-span-2 border border-espresso px-6 py-3 text-[11px] uppercase tracking-nav w-fit">{{ __('Save') }}</button>
    </form>
</section>
@endsection
