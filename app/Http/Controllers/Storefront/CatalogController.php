<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function newIn(): View
    {
        $products = Product::query()
            ->with(['images', 'variants', 'category'])
            ->where('is_active', true)
            ->where('is_new', true)
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('storefront.catalog', [
            'title' => __('New In'),
            'products' => $products,
            'entity' => null,
        ]);
    }

    public function category(string $slug): View
    {
        $category = Category::query()->where('slug', $slug)->where('is_active', true)->firstOrFail();

        $products = Product::query()
            ->with(['images', 'variants'])
            ->where('is_active', true)
            ->where('category_id', $category->id)
            ->orderBy('sort_order')
            ->paginate(12);

        return view('storefront.catalog', [
            'title' => $category->localizedName(),
            'products' => $products,
            'entity' => $category,
        ]);
    }

    public function collection(string $slug): View
    {
        $collection = Collection::query()->where('slug', $slug)->where('is_active', true)->firstOrFail();

        $products = $collection->products()
            ->with(['images', 'variants'])
            ->where('is_active', true)
            ->paginate(12);

        return view('storefront.catalog', [
            'title' => $collection->localizedName(),
            'products' => $products,
            'entity' => $collection,
        ]);
    }

    public function collections(): View
    {
        $collections = Collection::query()->where('is_active', true)->orderBy('sort_order')->get();

        return view('storefront.collections', compact('collections'));
    }

    public function search(Request $request): View
    {
        $q = trim((string) $request->get('q', ''));

        $products = Product::query()
            ->with(['images', 'variants'])
            ->where('is_active', true)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('name_en', 'like', "%{$q}%")
                        ->orWhere('name_ar', 'like', "%{$q}%")
                        ->orWhere('sku', 'like', "%{$q}%");
                });
            })
            ->paginate(12)
            ->withQueryString();

        return view('storefront.catalog', [
            'title' => $q !== '' ? __('Search: :q', ['q' => $q]) : __('Search'),
            'products' => $products,
            'entity' => null,
        ]);
    }
}
