<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('frontend.products.index', [
            'products' => config('catalog.products'),
            'categories' => config('catalog.categories'),
        ]);
    }

    public function show(string $slug): View
    {
        $product = collect(config('catalog.products'))->firstWhere('slug', $slug);

        abort_if($product === null, 404);

        return view('frontend.products.show', [
            'product' => $product,
            'slug' => $slug,
        ]);
    }
}
