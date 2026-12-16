<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StoreSetting;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            [
                'label' => 'Kategori',
                'value' => Category::count(),
                'hint' => Category::active()->count().' aktif',
            ],
            [
                'label' => 'Produk',
                'value' => Product::count(),
                'hint' => Product::active()->count().' aktif',
            ],
            [
                'label' => 'Varian',
                'value' => ProductVariant::count(),
                'hint' => ProductVariant::active()->where('stock', '>', 0)->count().' tersedia',
            ],
            [
                'label' => 'Banner',
                'value' => Banner::count(),
                'hint' => Banner::active()->count().' aktif',
            ],
        ];

        $latestProducts = Product::with(['category', 'primaryImage'])
            ->latest()
            ->take(5)
            ->get();

        $lowStockVariants = ProductVariant::with(['product', 'color', 'size'])
            ->where('is_active', true)
            ->where('stock', '<=', 3)
            ->orderBy('stock')
            ->orderBy('id')
            ->take(5)
            ->get();

        $store = StoreSetting::current();

        return view('admin.dashboard', compact('stats', 'latestProducts', 'lowStockVariants', 'store'));
    }
}
