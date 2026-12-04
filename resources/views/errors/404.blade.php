<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 | ORVESSA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ivory text-espresso flex flex-col items-center justify-center px-6 text-center">
    <img src="{{ asset('brand/orvessa-logo-stacked.jpg') }}" alt="ORVESSA" class="h-16 w-auto object-contain">
    <p class="mt-8 font-display text-5xl tracking-brand">404</p>
    <p class="mt-4 text-sm text-olive max-w-sm">{{ __('This page could not be found.') }}</p>
    <a href="{{ url('/') }}" class="mt-10 border border-espresso px-8 py-3 text-[11px] uppercase tracking-nav">{{ __('Continue Shopping') }}</a>
</body>
</html>
