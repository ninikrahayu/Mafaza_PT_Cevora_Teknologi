<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Support\ProductImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductImageController extends Controller
{
    public function index(Product $product): View
    {
        $images = $product->images()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.products.images.index', compact('product', 'images'));
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'images.required' => 'Pilih minimal satu foto.',
            'images.array' => 'Foto yang dipilih tidak valid.',
            'images.*.image' => 'Setiap berkas harus berupa gambar.',
            'images.*.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WebP.',
            'images.*.max' => 'Ukuran setiap foto maksimal 4 MB.',
        ]);

        $sortOrder = (int) $product->images()->max('sort_order');
        $hasPrimary = $product->images()->where('is_primary', true)->exists();

        foreach ($validated['images'] as $file) {
            $sortOrder++;

            $product->images()->create([
                'image_path' => ProductImageStorage::store($file, $product->id),
                'alt_text' => $product->name,
                'is_primary' => ! $hasPrimary,
                'sort_order' => $sortOrder,
            ]);

            $hasPrimary = true;
        }

        return redirect()
            ->route('admin.products.images.index', $product)
            ->with('status', 'Foto produk berhasil diunggah.');
    }

    public function update(Request $request, Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 404);

        $validated = $request->validate([
            'alt_text' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_primary' => ['boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'alt_text.max' => 'Teks alternatif maksimal 255 karakter.',
            'sort_order.required' => 'Urutan wajib diisi.',
            'sort_order.integer' => 'Urutan harus berupa angka bulat.',
            'sort_order.min' => 'Urutan tidak boleh negatif.',
            'image.image' => 'Berkas pengganti harus berupa gambar.',
            'image.mimes' => 'Foto pengganti harus berformat JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran foto pengganti maksimal 4 MB.',
        ]);

        $oldPath = $image->image_path;
        $data = [
            'alt_text' => $validated['alt_text'] ?? null,
            'sort_order' => $validated['sort_order'],
            'is_primary' => $request->boolean('is_primary') ? true : null,
        ];

        if ($request->hasFile('image')) {
            $data['image_path'] = ProductImageStorage::store($request->file('image'), $product->id);
        }

        $image->update($data);

        if ($oldPath !== $image->image_path) {
            ProductImageStorage::deleteIfUnused($oldPath, $image->id);
        }

        return redirect()
            ->route('admin.products.images.index', $product)
            ->with('status', 'Foto produk berhasil diperbarui.');
    }

    public function destroy(Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 404);

        $path = $image->image_path;
        $wasPrimary = $image->is_primary;

        $image->delete();
        ProductImageStorage::deleteIfUnused($path);

        if ($wasPrimary) {
            $product->images()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->first()
                ?->update(['is_primary' => true]);
        }

        return redirect()
            ->route('admin.products.images.index', $product)
            ->with('status', 'Foto produk berhasil dihapus.');
    }
}