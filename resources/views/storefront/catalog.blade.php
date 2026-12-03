@extends('layouts.storefront')

@section('title', $title.' | ORVESSA')

@section('content')
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14">
    <div class="text-center editorial-rise">
        <h1 class="font-display text-4xl tracking-wide">{{ $title }}</h1>
        @if ($entity && method_exists($entity, 'localizedDescription') && $entity->localizedDescription())
            <p class="mt-4 mx-auto max-w-xl text-sm text-olive leading-relaxed">{{ $entity->localizedDescription() }}</p>
        @endif
    </div>

    <div class="mt-12 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 md:gap-8">
        @forelse ($products as $product)
            @include('storefront.partials.product-card', ['product' => $product])
        @empty
            <p class="col-span-full text-center text-olive py-20">—</p>
        @endforelse
    </div>

    <div class="mt-12">
        {{ $products->links() }}
    </div>
</section>
@endsection
