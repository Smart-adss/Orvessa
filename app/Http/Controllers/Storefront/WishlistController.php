<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $products = $request->user()
            ->wishlistProducts()
            ->with(['images', 'variants'])
            ->where('is_active', true)
            ->get();

        return view('storefront.wishlist', compact('products'));
    }

    public function store(Request $request, string $slug): RedirectResponse
    {
        $product = Product::query()->where('slug', $slug)->where('is_active', true)->firstOrFail();

        Wishlist::query()->firstOrCreate([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
        ]);

        return back()->with('success', __('Saved to wishlist.'));
    }

    public function destroy(Request $request, string $slug): RedirectResponse
    {
        $product = Product::query()->where('slug', $slug)->firstOrFail();

        Wishlist::query()
            ->where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->delete();

        return back()->with('success', __('Removed from wishlist.'));
    }
}
