<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $categorySlug = trim((string) $request->query('category'));

        $categories = Category::query()
            ->active()
            ->ordered()
            ->get();

        $selectedCategory = $categories->firstWhere('slug', $categorySlug);

        $products = Product::query()
            ->visible()
            ->with([
                'category',
                'primaryImage',
                'variants' => fn ($query) => $query->where('is_active', true)->orderBy('price'),
            ])
            ->when($search !== '', fn (Builder $query) => $query->where('name', 'like', '%'.$search.'%'))
            ->when($selectedCategory, fn (Builder $query) => $query->where('category_id', $selectedCategory->id))
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $store = StoreSetting::current();

        return view('frontend.products.index', compact(
            'products',
            'categories',
            'selectedCategory',
            'search',
            'store'
        ));
    }

    public function show(string $slug): View
    {
        $product = Product::query()
            ->visible()
            ->where('slug', $slug)
            ->with([
                'category',
                'images' => fn ($query) => $query->orderByDesc('is_primary')->orderBy('sort_order')->orderBy('id'),
                'variants' => fn ($query) => $query
                    ->where('is_active', true)
                    ->with(['color', 'size'])
                    ->orderBy('id'),
            ])
            ->firstOrFail();

        $store = StoreSetting::current();

        $variantOptions = $product->variants
            ->map(fn ($variant) => [
                'id' => $variant->id,
                'color_id' => $variant->color_id,
                'color_name' => $variant->color?->name,
                'size_id' => $variant->size_id,
                'size_name' => $variant->size?->name,
                'price' => $variant->price,
                'stock' => $variant->stock,
            ])
            ->values();

        return view('frontend.products.show', compact('product', 'store', 'variantOptions'));
    }
}
