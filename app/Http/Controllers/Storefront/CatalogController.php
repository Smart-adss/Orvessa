<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function newIn(Request $request): View
    {
        return $this->listing(
            $request,
            Product::query()->where('is_active', true)->where('is_new', true),
            __('New In'),
        );
    }

    public function category(Request $request, string $slug): View
    {
        $category = Category::query()->where('slug', $slug)->where('is_active', true)->firstOrFail();

        return $this->listing(
            $request,
            Product::query()->where('is_active', true)->where('category_id', $category->id),
            $category->localizedName(),
            $category,
        );
    }

    public function collection(Request $request, string $slug): View
    {
        $collection = Collection::query()->where('slug', $slug)->where('is_active', true)->firstOrFail();

        $query = $collection->products()->getQuery()->where('products.is_active', true);

        return $this->listing(
            $request,
            $query,
            $collection->localizedName(),
            $collection,
        );
    }

    public function collections(): View
    {
        $collections = Collection::query()->where('is_active', true)->orderBy('sort_order')->get();

        return view('storefront.collections', compact('collections'));
    }

    public function search(Request $request): View
    {
        $q = trim((string) $request->get('q', ''));

        $builder = Product::query()->where('is_active', true)->when($q !== '', function ($query) use ($q) {
            $query->where(function ($inner) use ($q) {
                $inner->where('name_en', 'like', "%{$q}%")
                    ->orWhere('name_ar', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%");
            });
        });

        return $this->listing(
            $request,
            $builder,
            $q !== '' ? __('Search: :q', ['q' => $q]) : __('Search'),
        );
    }

    private function listing(Request $request, Builder $builder, string $title, mixed $entity = null): View
    {
        $builder->with(['images', 'variants', 'category']);

        if ($size = $request->string('size')->toString()) {
            $builder->whereHas('variants', fn (Builder $q) => $q->where('size', $size)->where('is_active', true));
        }

        if ($color = $request->string('color')->toString()) {
            $builder->whereHas('variants', fn (Builder $q) => $q->where('color_en', $color)->where('is_active', true));
        }

        if ($request->filled('min_price')) {
            $builder->where('price', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $builder->where('price', '<=', (float) $request->input('max_price'));
        }

        if ($request->filled('category') && ! $entity instanceof Category) {
            $builder->whereHas('category', fn (Builder $q) => $q->where('slug', $request->input('category')));
        }

        $sort = $request->string('sort')->toString() ?: 'newest';
        match ($sort) {
            'price_asc' => $builder->orderBy('price'),
            'price_desc' => $builder->orderByDesc('price'),
            'name' => $builder->orderBy(app()->getLocale() === 'ar' ? 'name_ar' : 'name_en'),
            default => $builder->orderByDesc('created_at'),
        };

        $products = $builder->paginate(12)->withQueryString();

        $filterSizes = ProductVariant::query()
            ->where('is_active', true)
            ->whereNotNull('size')
            ->distinct()
            ->orderBy('size')
            ->pluck('size');

        $filterColors = ProductVariant::query()
            ->where('is_active', true)
            ->whereNotNull('color_en')
            ->select('color_en', 'color_hex')
            ->distinct()
            ->get()
            ->unique('color_en')
            ->values();

        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->get();

        return view('storefront.catalog', [
            'title' => $title,
            'products' => $products,
            'entity' => $entity,
            'filterSizes' => $filterSizes,
            'filterColors' => $filterColors,
            'categories' => $categories,
            'filters' => [
                'size' => $request->input('size'),
                'color' => $request->input('color'),
                'min_price' => $request->input('min_price'),
                'max_price' => $request->input('max_price'),
                'category' => $request->input('category'),
                'sort' => $sort,
                'q' => $request->input('q'),
            ],
        ]);
    }
}
