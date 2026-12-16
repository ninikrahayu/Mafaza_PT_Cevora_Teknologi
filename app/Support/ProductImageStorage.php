<?php

namespace App\Support;

use App\Models\ProductImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProductImageStorage
{
    public static function store(UploadedFile $file, int $productId): string
    {
        return $file->store('products/'.$productId, 'public');
    }

    public static function deleteIfUnused(?string $path, ?int $exceptImageId = null): void
    {
        if (! MediaUrl::isManaged($path)) {
            return;
        }

        $stillUsed = ProductImage::query()
            ->where('image_path', $path)
            ->when($exceptImageId, fn ($query) => $query->whereKeyNot($exceptImageId))
            ->exists();

        if (! $stillUsed) {
            Storage::disk('public')->delete($path);
        }
    }

}