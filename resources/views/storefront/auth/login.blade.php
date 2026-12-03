@extends('layouts.storefront')

@section('title', __('Login').' | ORVESSA')

@section('content')
<section class="mx-auto max-w-md px-4 py-20">
    <h1 class="text-center font-display text-3xl tracking-wide">{{ __('Login') }}</h1>
    <form method="post" action="{{ route('login') }}" class="mt-10 space-y-5">
        @csrf
        <div>
            <label class="text-[11px] uppercase tracking-nav">{{ __('Email') }}</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="mt-2 w-full border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
            @error('email') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="text-[11px] uppercase tracking-nav">{{ __('Password') }}</label>
            <input type="password" name="password" required class="mt-2 w-full border border-taupe/40 bg-ivory px-3 py-2.5 text-sm focus:border-espresso focus:ring-0">
        </div>
        <label class="flex items-center gap-2 text-xs text-olive">
            <input type="checkbox" name="remember" class="border-taupe text-espresso focus:ring-espresso"> {{ __('Remember me') }}
        </label>
        <button class="w-full bg-espresso py-3 text-[11px] uppercase tracking-nav text-ivory">{{ __('Login') }}</button>
    </form>
    <p class="mt-6 text-center text-sm text-olive">{{ __('Need an account?') }} <a href="{{ route('register') }}" class="underline text-espresso">{{ __('Register') }}</a></p>
</section>
@endsection
