<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->active()
            ->ordered()
            ->get();

        $featuredProducts = Product::query()
            ->visible()
            ->featured()
            ->with([
                'category',
                'primaryImage',
                'variants' => fn ($query) => $query->where('is_active', true)->orderBy('price'),
            ])
            ->latest('id')
            ->take(4)
            ->get();

        $hero = Banner::query()
            ->active()
            ->placement('hero')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();

        $promo = Banner::query()
            ->active()
            ->placement('promo')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();

        $store = StoreSetting::current();

        return view('frontend.home', compact('categories', 'featuredProducts', 'hero', 'promo', 'store'));
    }
}
