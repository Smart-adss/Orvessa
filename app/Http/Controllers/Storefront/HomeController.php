<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ContentBlock;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $hero = ContentBlock::query()->where('key', 'home_hero')->where('is_active', true)->first();
        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->get();
        $featured = Product::query()
            ->with(['images', 'variants'])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        return view('storefront.home', compact('hero', 'categories', 'featured'));
    }
}
