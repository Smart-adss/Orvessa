<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ORVESSA')</title>
    <meta name="description" content="@yield('meta_description', __('Luxury Contemporary Womenswear'))">
    <link rel="icon" href="/brand/orvessa-logo-stacked.jpg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">
    @include('storefront.partials.header')

    @if (session('success'))
        <div class="bg-espresso text-ivory text-center text-xs tracking-nav uppercase py-3 editorial-fade">
            {{ session('success') }}
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    @include('storefront.partials.footer')
</body>
</html>
