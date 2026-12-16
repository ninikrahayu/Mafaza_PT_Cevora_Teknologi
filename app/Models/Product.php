<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'is_active',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    /**
     * @return Collection<int, ProductVariant>
     */
    public function getActiveVariantsAttribute(): Collection
    {
        return $this->variants
            ->where('is_active', true)
            ->sortBy('price')
            ->values();
    }

    public function getMinPriceAttribute(): ?int
    {
        return $this->active_variants->min('price');
    }

    public function getMaxPriceAttribute(): ?int
    {
        return $this->active_variants->max('price');
    }

    public function getPriceLabelAttribute(): string
    {
        $min = $this->min_price;
        $max = $this->max_price;

        if ($min === null) {
            return 'Harga belum tersedia';
        }

        if ($min === $max) {
            return 'Rp '.number_format($min, 0, ',', '.');
        }

        return 'Rp '.number_format($min, 0, ',', '.').' '."\u{2013}".' Rp '.number_format($max, 0, ',', '.');
    }

    public function getIsAvailableAttribute(): bool
    {
        return $this->active_variants->contains(fn (ProductVariant $variant): bool => $variant->stock > 0);
    }

    public function getTotalStockAttribute(): int
    {
        return (int) $this->active_variants->sum('stock');
    }

    public function getPrimaryImageUrlAttribute(): ?string
    {
        return $this->primaryImage?->image_url;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereHas('category', fn (Builder $query) => $query->where('is_active', true));
    }
}