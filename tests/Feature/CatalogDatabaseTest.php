<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\StoreSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class CatalogDatabaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_catalog_seed_creates_expected_records(): void
    {
        $this->assertDatabaseCount('categories', 6);
        $this->assertDatabaseCount('products', 9);
        $this->assertDatabaseCount('banners', 2);
        $this->assertDatabaseCount('store_settings', 1);
        $this->assertGreaterThanOrEqual(10, Color::count());
        $this->assertSame(7, Size::count());
    }

    public function test_product_relationships_and_variant_shapes_are_valid(): void
    {
        $dress = Product::where('slug', 'ivory-sleeveless-dress')->firstOrFail();
        $this->assertSame('dress', $dress->category->slug);
        $this->assertTrue($dress->variants->contains(fn (ProductVariant $variant): bool => $variant->color_id !== null && $variant->size_id !== null));

        $bag = Product::where('slug', 'ivory-leather-handbag')->firstOrFail();
        $this->assertTrue($bag->variants->contains(fn (ProductVariant $variant): bool => $variant->color_id !== null && $variant->size_id === null));

        $defaultBag = Product::where('slug', 'white-mini-bag')->firstOrFail();
        $this->assertCount(1, $defaultBag->variants);
        $this->assertNull($defaultBag->variants->first()->color_id);
        $this->assertNull($defaultBag->variants->first()->size_id);
    }

    public function test_product_flags_images_and_stock_examples_are_present(): void
    {
        $this->assertTrue(Product::where('slug', 'ivory-sleeveless-dress')->firstOrFail()->is_featured);
        $this->assertFalse(Product::where('slug', 'cream-silk-pajama-set')->firstOrFail()->is_active);
        $this->assertTrue(Product::featured()->exists());

        $soldOut = Product::where('slug', 'cream-wide-leg-trousers')->firstOrFail();
        $this->assertTrue($soldOut->variants->every(fn (ProductVariant $variant): bool => $variant->stock === 0));

        Product::with('images')->get()->each(function (Product $product): void {
            $this->assertLessThanOrEqual(1, $product->images->filter(fn ($image): bool => $image->is_primary === true)->count());
        });
    }

    public function test_banners_and_store_settings_support_optional_content(): void
    {
        $hero = Banner::placement('hero')->firstOrFail();
        $promo = Banner::placement('promo')->firstOrFail();

        $this->assertNotNull($hero->title);
        $this->assertNull($promo->title);
        $this->assertNotNull($promo->image_path);

        $store = StoreSetting::current();
        $this->assertNotNull($store);
        $this->assertSame('Mafaza', $store->store_name);
        $this->assertNull($store->whatsapp_number);
        $this->assertNull($store->address);
    }

    public function test_negative_variant_values_are_rejected(): void
    {
        $product = Product::where('slug', 'ivory-sleeveless-dress')->firstOrFail();

        $this->expectException(InvalidArgumentException::class);

        ProductVariant::create([
            'product_id' => $product->id,
            'color_id' => null,
            'size_id' => null,
            'sku' => 'MAF-NEGATIVE-TEST',
            'price' => -1,
            'stock' => 1,
            'is_active' => true,
        ]);
    }
}
