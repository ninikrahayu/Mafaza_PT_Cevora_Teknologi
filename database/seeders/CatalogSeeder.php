<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Size;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            return;
        }

        $categories = collect(config('catalog.categories', []))
            ->values()
            ->mapWithKeys(function (array $category, int $index): array {
                $model = Category::updateOrCreate(
                    ['slug' => $category['slug']],
                    [
                        'name' => $category['name'],
                        'description' => $category['caption'] ?? null,
                        'image' => $category['image'] ?? null,
                        'sort_order' => $index,
                        'is_active' => true,
                    ]
                );

                return [$category['slug'] => $model];
            });

        $colors = collect([
            'Hitam' => '#111111',
            'Putih' => '#FAFAF8',
            'Cream' => '#F3E8DC',
            'Ivory' => '#F5EFE8',
            'Beige' => '#D8C3B2',
            'Taupe' => '#A58F82',
            'Soft Rose' => '#D8AFA3',
            'Espresso' => '#3E312B',
            'Silver' => '#C9C9C7',
            'Oat' => '#DED2C2',
            'Merah' => '#B6483C',
            'Biru' => '#536D84',
            'Hijau' => '#6F8065',
        ])->mapWithKeys(fn (string $hex, string $name): array => [
            $name => Color::updateOrCreate(['name' => $name], ['hex_code' => $hex]),
        ]);

        $sizes = collect(['XS', 'S', 'M', 'L', 'XL', 'XXL', 'All Size'])
            ->values()
            ->mapWithKeys(fn (string $name, int $index): array => [
                $name => Size::updateOrCreate(['name' => $name], ['sort_order' => $index]),
            ]);

        $catalogProducts = collect(config('catalog.products', []))->keyBy('slug');

        $definitions = [
            'ivory-sleeveless-dress' => [
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['color' => 'Ivory', 'size' => 'M', 'price' => 329000, 'stock' => 8, 'sku' => 'MAF-DRS-IVO-M'],
                    ['color' => 'Soft Rose', 'size' => 'M', 'price' => 339000, 'stock' => 4, 'sku' => 'MAF-DRS-ROS-M'],
                ],
            ],
            'beige-collared-knit' => [
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['color' => 'Beige', 'size' => 'S', 'price' => 249000, 'stock' => 10, 'sku' => 'MAF-TOP-BEI-S'],
                    ['color' => 'Beige', 'size' => 'M', 'price' => 249000, 'stock' => 12, 'sku' => 'MAF-TOP-BEI-M'],
                    ['color' => 'Cream', 'size' => 'M', 'price' => 259000, 'stock' => 6, 'sku' => 'MAF-TOP-CRM-M'],
                ],
            ],
            'cream-wide-leg-trousers' => [
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['color' => 'Cream', 'size' => 'M', 'price' => 279000, 'stock' => 0, 'sku' => 'MAF-BTM-CRM-M'],
                    ['color' => 'Taupe', 'size' => 'M', 'price' => 279000, 'stock' => 0, 'sku' => 'MAF-BTM-TPE-M'],
                ],
            ],
            'beige-knit-lounge-set' => [
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['color' => 'Beige', 'size' => 'M', 'price' => 399000, 'stock' => 5, 'sku' => 'MAF-SET-BEI-M'],
                ],
            ],
            'ivory-leather-handbag' => [
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['color' => 'Ivory', 'size' => null, 'price' => 459000, 'stock' => 6, 'sku' => 'MAF-BAG-IVO-OS'],
                    ['color' => 'Silver', 'size' => null, 'price' => 469000, 'stock' => 3, 'sku' => 'MAF-BAG-SLV-OS'],
                ],
            ],
            'soft-wool-coat' => [
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['color' => 'Taupe', 'size' => 'M', 'price' => 529000, 'stock' => 3, 'sku' => 'MAF-OTR-TPE-M'],
                    ['color' => 'Espresso', 'size' => 'M', 'price' => 549000, 'stock' => 2, 'sku' => 'MAF-OTR-ESP-M'],
                ],
            ],
            'cream-silk-pajama-set' => [
                'is_active' => false,
                'is_featured' => false,
                'variants' => [
                    ['color' => 'Cream', 'size' => 'M', 'price' => 359000, 'stock' => 4, 'sku' => 'MAF-SET-CRM-M'],
                ],
            ],
            'white-mini-bag' => [
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['color' => null, 'size' => null, 'price' => 299000, 'stock' => 7, 'sku' => 'MAF-BAG-WHT-OS'],
                ],
            ],
            'white-tailored-trousers' => [
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['color' => 'Putih', 'size' => 'M', 'price' => 259000, 'stock' => 9, 'sku' => 'MAF-BTM-WHT-M'],
                    ['color' => 'Ivory', 'size' => 'L', 'price' => 259000, 'stock' => 4, 'sku' => 'MAF-BTM-IVO-L'],
                ],
            ],
        ];

        foreach ($definitions as $slug => $definition) {
            $source = $catalogProducts->get($slug);
            $category = $source ? $categories->get($source['category_slug']) : null;

            if (! $source || ! $category) {
                continue;
            }

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $category->id,
                    'name' => $source['name'],
                    'short_description' => $source['short_description'] ?? null,
                    'description' => $source['description'] ?? null,
                    'is_active' => $definition['is_active'],
                    'is_featured' => $definition['is_featured'],
                ]
            );

            ProductImage::query()->where('product_id', $product->id)->update(['is_primary' => null]);
            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'image_path' => $source['image']],
                [
                    'alt_text' => $source['alt'] ?? $source['name'],
                    'is_primary' => true,
                    'sort_order' => 0,
                ]
            );

            foreach ($definition['variants'] as $variant) {
                $colorId = $variant['color'] ? $colors->get($variant['color'])?->id : null;
                $sizeId = $variant['size'] ? $sizes->get($variant['size'])?->id : null;
                $variantKey = $product->id.':'.($colorId ?? 'none').':'.($sizeId ?? 'none');

                ProductVariant::updateOrCreate(
                    ['variant_key' => $variantKey],
                    [
                        'product_id' => $product->id,
                        'color_id' => $colorId,
                        'size_id' => $sizeId,
                        'sku' => $variant['sku'],
                        'price' => $variant['price'],
                        'stock' => $variant['stock'],
                        'is_active' => $definition['is_active'],
                    ]
                );
            }
        }

        $hero = config('catalog.hero');
        $promo = config('catalog.banner');

        Banner::updateOrCreate(
            ['placement' => 'hero', 'sort_order' => 0],
            [
                'title' => $hero['title'],
                'subtitle' => $hero['eyebrow'],
                'description' => $hero['description'],
                'image_path' => $hero['image'],
                'button_text' => $hero['primary_cta'],
                'button_link' => '/produk',
                'is_active' => true,
            ]
        );

        Banner::updateOrCreate(
            ['placement' => 'promo', 'sort_order' => 0],
            [
                'title' => null,
                'subtitle' => null,
                'description' => null,
                'image_path' => $promo['image'],
                'button_text' => null,
                'button_link' => null,
                'is_active' => true,
            ]
        );
    }
}
