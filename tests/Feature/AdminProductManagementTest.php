<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProductManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    private function category(array $attributes = []): Category
    {
        return Category::create(array_merge([
            'name' => 'Atasan',
            'slug' => 'atasan',
            'sort_order' => 0,
            'is_active' => true,
        ], $attributes));
    }

    private function product(Category $category, array $attributes = []): Product
    {
        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Kemeja Linen',
            'slug' => 'kemeja-linen',
            'is_active' => true,
            'is_featured' => false,
        ], $attributes));
    }

    public function test_guest_cannot_access_product_management(): void
    {
        $this->get(route('admin.products.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.products.create'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.products.store'), [])->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_paginated_product_list(): void
    {
        $category = $this->category();

        foreach (range(1, 11) as $index) {
            $this->product($category, [
                'name' => 'Produk '.$index,
                'slug' => 'produk-'.$index,
            ]);
        }

        $this->actingAs($this->admin())
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertViewIs('admin.products.index')
            ->assertSee('Produk 11')
            ->assertSee('Atasan')
            ->assertSee('Tambah produk')
            ->assertViewHas('products', fn ($products): bool => $products->total() === 11 && $products->perPage() === 10);
    }

    public function test_product_list_shows_empty_state(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Belum ada produk.');
    }

    public function test_product_search_filters_by_name_and_slug(): void
    {
        $category = $this->category();
        $this->product($category, ['name' => 'Kemeja Linen', 'slug' => 'kemeja-linen']);
        $this->product($category, ['name' => 'Tas Kulit', 'slug' => 'tas-kulit']);

        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.products.index', ['q' => 'kemeja']))
            ->assertOk()
            ->assertSee('Kemeja Linen')
            ->assertDontSee('Tas Kulit');

        $this->get(route('admin.products.index', ['q' => 'tas-kulit']))
            ->assertOk()
            ->assertSee('Tas Kulit')
            ->assertDontSee('Kemeja Linen');
    }

    public function test_admin_can_create_product_with_generated_slug(): void
    {
        $category = $this->category();

        $this->actingAs($this->admin())
            ->post(route('admin.products.store'), [
                'category_id' => $category->id,
                'name' => 'Dress Sutra',
                'slug' => '',
                'short_description' => 'Dress ringan.',
                'description' => 'Deskripsi lengkap produk.',
                'is_active' => '1',
                'is_featured' => '1',
            ])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('products', [
            'category_id' => $category->id,
            'name' => 'Dress Sutra',
            'slug' => 'dress-sutra',
            'is_active' => 1,
            'is_featured' => 1,
        ]);
    }

    public function test_product_is_inactive_and_not_featured_when_checkboxes_are_unchecked(): void
    {
        $category = $this->category();

        $this->actingAs($this->admin())
            ->post(route('admin.products.store'), [
                'category_id' => $category->id,
                'name' => 'Rajut Tipis',
                'slug' => 'rajut-tipis',
                'is_active' => '0',
                'is_featured' => '0',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'slug' => 'rajut-tipis',
            'is_active' => 0,
            'is_featured' => 0,
        ]);
    }

    public function test_product_validation_rejects_missing_category_and_duplicate_slug(): void
    {
        $category = $this->category();
        $this->product($category);

        $this->actingAs($this->admin())
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'category_id' => 999,
                'name' => '',
                'slug' => 'kemeja-linen',
            ])
            ->assertRedirect(route('admin.products.create'))
            ->assertSessionHasErrors(['category_id', 'name', 'slug']);

        $this->assertDatabaseCount('products', 1);
    }

    public function test_admin_can_update_product_and_keep_its_own_slug(): void
    {
        $category = $this->category();
        $bags = $this->category(['name' => 'Tas', 'slug' => 'tas']);
        $product = $this->product($category);

        $this->actingAs($this->admin())
            ->put(route('admin.products.update', $product), [
                'category_id' => $bags->id,
                'name' => 'Tas Kulit Baru',
                'slug' => 'kemeja-linen',
                'short_description' => 'Tas kulit.',
                'is_active' => '1',
                'is_featured' => '1',
            ])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('status');

        $product->refresh();

        $this->assertSame('Tas Kulit Baru', $product->name);
        $this->assertSame('kemeja-linen', $product->slug);
        $this->assertSame($bags->id, $product->category_id);
        $this->assertTrue($product->is_active);
        $this->assertTrue($product->is_featured);
    }

    public function test_admin_can_delete_product_with_its_variants_and_images(): void
    {
        $category = $this->category();
        $product = $this->product($category);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'color_id' => null,
            'size_id' => null,
            'sku' => null,
            'price' => 150000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $image = ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'assets/images/ivory-sleeveless-dress.webp',
            'alt_text' => 'Foto produk',
            'is_primary' => true,
            'sort_order' => 0,
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseMissing('product_variants', ['id' => $variant->id]);
        $this->assertDatabaseMissing('product_images', ['id' => $image->id]);
    }

    public function test_create_page_shows_category_hint_when_no_category_exists(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('Belum ada kategori.');

        $this->category();

        $this->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('Atasan')
            ->assertDontSee('Belum ada kategori.');
    }
}