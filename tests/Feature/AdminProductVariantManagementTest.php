<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProductVariantManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    private function product(string $slug = 'kemeja-linen'): Product
    {
        $category = Category::create([
            'name' => 'Atasan',
            'slug' => 'atasan-'.$slug,
            'sort_order' => 0,
            'is_active' => true,
        ]);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Kemeja Linen',
            'slug' => $slug,
            'is_active' => true,
            'is_featured' => false,
        ]);
    }

    public function test_guest_cannot_access_variant_management(): void
    {
        $product = $this->product();

        $this->get(route('admin.products.variants.index', $product))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_create_clothing_variant_with_color_and_size(): void
    {
        $product = $this->product();
        $color = Color::create(['name' => 'Beige']);
        $size = Size::create(['name' => 'M', 'sort_order' => 1]);

        $this->actingAs($this->admin())
            ->post(route('admin.products.variants.store', $product), [
                'color_id' => $color->id,
                'size_id' => $size->id,
                'sku' => 'MAF-001',
                'price' => 250000,
                'stock' => 8,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.products.variants.index', $product))
            ->assertSessionHas('status');

        $variant = ProductVariant::firstOrFail();

        $this->assertSame($product->id.':'.$color->id.':'.$size->id, $variant->variant_key);
        $this->assertSame(250000, $variant->price);
        $this->assertSame(8, $variant->stock);
        $this->assertTrue($variant->is_active);
    }

    public function test_bag_variant_can_have_color_without_size(): void
    {
        $product = $this->product('tas-kulit');
        $color = Color::create(['name' => 'Ivory']);

        $this->actingAs($this->admin())
            ->post(route('admin.products.variants.store', $product), [
                'color_id' => $color->id,
                'size_id' => '',
                'price' => 300000,
                'stock' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.products.variants.index', $product));

        $variant = ProductVariant::firstOrFail();

        $this->assertSame($color->id, $variant->color_id);
        $this->assertNull($variant->size_id);
        $this->assertSame($product->id.':'.$color->id.':none', $variant->variant_key);
    }

    public function test_default_variant_can_have_no_color_or_size(): void
    {
        $product = $this->product();

        $this->actingAs($this->admin())
            ->post(route('admin.products.variants.store', $product), [
                'color_id' => '',
                'size_id' => '',
                'price' => 100000,
                'stock' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.products.variants.index', $product));

        $variant = ProductVariant::firstOrFail();

        $this->assertNull($variant->color_id);
        $this->assertNull($variant->size_id);
        $this->assertSame($product->id.':none:none', $variant->variant_key);
    }

    public function test_duplicate_variant_combination_is_rejected(): void
    {
        $product = $this->product();
        $color = Color::create(['name' => 'Beige']);
        $size = Size::create(['name' => 'M', 'sort_order' => 1]);

        ProductVariant::create([
            'product_id' => $product->id,
            'color_id' => $color->id,
            'size_id' => $size->id,
            'price' => 150000,
            'stock' => 3,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->from(route('admin.products.variants.create', $product))
            ->post(route('admin.products.variants.store', $product), [
                'color_id' => $color->id,
                'size_id' => $size->id,
                'price' => 175000,
                'stock' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.products.variants.create', $product))
            ->assertSessionHasErrors('color_id');

        $this->assertDatabaseCount('product_variants', 1);
    }

    public function test_sku_must_be_unique_and_price_stock_must_be_nonnegative(): void
    {
        $product = $this->product();

        ProductVariant::create([
            'product_id' => $product->id,
            'color_id' => null,
            'size_id' => null,
            'sku' => 'MAF-001',
            'price' => 150000,
            'stock' => 3,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->from(route('admin.products.variants.create', $product))
            ->post(route('admin.products.variants.store', $product), [
                'sku' => 'MAF-001',
                'price' => -1,
                'stock' => -5,
                'is_active' => '1',
            ])
            ->assertSessionHasErrors(['sku', 'price', 'stock']);

        $this->assertDatabaseCount('product_variants', 1);
    }

    public function test_updating_variant_recalculates_variant_key(): void
    {
        $product = $this->product();
        $beige = Color::create(['name' => 'Beige']);
        $rose = Color::create(['name' => 'Rose']);
        $small = Size::create(['name' => 'S', 'sort_order' => 1]);
        $medium = Size::create(['name' => 'M', 'sort_order' => 2]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'color_id' => $beige->id,
            'size_id' => $small->id,
            'price' => 150000,
            'stock' => 3,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.products.variants.update', [$product, $variant]), [
                'color_id' => $rose->id,
                'size_id' => $medium->id,
                'price' => 165000,
                'stock' => 4,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.products.variants.index', $product));

        $variant->refresh();

        $this->assertSame($product->id.':'.$rose->id.':'.$medium->id, $variant->variant_key);
        $this->assertSame(165000, $variant->price);
    }

    public function test_variant_from_another_product_is_not_accessible(): void
    {
        $first = $this->product('produk-pertama');
        $second = $this->product('produk-kedua');

        $variant = ProductVariant::create([
            'product_id' => $second->id,
            'color_id' => null,
            'size_id' => null,
            'price' => 150000,
            'stock' => 3,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.products.variants.edit', [$first, $variant]))
            ->assertNotFound();
    }

    public function test_admin_can_delete_variant(): void
    {
        $product = $this->product();

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'color_id' => null,
            'size_id' => null,
            'price' => 150000,
            'stock' => 3,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.products.variants.destroy', [$product, $variant]))
            ->assertRedirect(route('admin.products.variants.index', $product))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('product_variants', ['id' => $variant->id]);
    }
}