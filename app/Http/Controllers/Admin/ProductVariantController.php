<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductVariantRequest;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProductVariantController extends Controller
{
    public function index(Product $product): View
    {
        $variants = $product->variants()
            ->with(['color', 'size'])
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.variants.index', compact('product', 'variants'));
    }

    public function create(Product $product): View
    {
        $colors = Color::orderBy('name')->get();
        $sizes = Size::ordered()->get();

        return view('admin.products.variants.create', compact('product', 'colors', 'sizes'));
    }

    public function store(ProductVariantRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $data['product_id'] = $product->id;
        $data['is_active'] = $request->boolean('is_active');

        $product->variants()->create($data);

        return redirect()
            ->route('admin.products.variants.index', $product)
            ->with('status', 'Varian berhasil ditambahkan.');
    }

    public function edit(Product $product, ProductVariant $variant): View
    {
        $colors = Color::orderBy('name')->get();
        $sizes = Size::ordered()->get();

        return view('admin.products.variants.edit', compact('product', 'variant', 'colors', 'sizes'));
    }

    public function update(ProductVariantRequest $request, Product $product, ProductVariant $variant): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $variant->update($data);

        return redirect()
            ->route('admin.products.variants.index', $product)
            ->with('status', 'Varian berhasil diperbarui.');
    }

    public function destroy(Product $product, ProductVariant $variant): RedirectResponse
    {
        $variant->delete();

        return redirect()
            ->route('admin.products.variants.index', $product)
            ->with('status', 'Varian berhasil dihapus.');
    }
}