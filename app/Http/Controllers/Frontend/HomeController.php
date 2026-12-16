<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $catalog = config('catalog');
        $products = collect($catalog['products'])->keyBy('slug');

        $featuredProducts = collect($catalog['featured_product_slugs'])
            ->map(fn (string $slug) => $products->get($slug))
            ->filter()
            ->values()
            ->all();

        return view('frontend.home', [
            'hero' => $catalog['hero'],
            'categories' => $catalog['categories'],
            'featuredProducts' => $featuredProducts,
            'banner' => $catalog['banner'],
            'advantages' => $catalog['advantages'],
        ]);
    }
}
