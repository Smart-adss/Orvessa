@extends('layouts.storefront')

@section('title', $page->metaTitle())

@section('content')
<section class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-center font-display text-4xl tracking-wide">{{ $page->localizedTitle() }}</h1>
    <div class="mt-10 prose prose-neutral max-w-none text-sm leading-relaxed text-espresso/90 whitespace-pre-line">
        {{ $page->localizedBody() }}
    </div>
</section>
@endsection
