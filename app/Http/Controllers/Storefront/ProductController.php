<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(string $slug): View
    {
        $product = Product::query()
            ->with(['images', 'variants', 'category'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $related = Product::query()
            ->with(['images'])
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        $variantPayload = $product->variants
            ->where('is_active', true)
            ->values()
            ->map(fn ($variant) => [
                'id' => $variant->id,
                'color' => $variant->color_en,
                'size' => $variant->size,
                'stock' => $variant->stock,
            ]);

        return view('storefront.product', compact('product', 'related', 'variantPayload'));
    }
}
