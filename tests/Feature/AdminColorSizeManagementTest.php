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

class AdminColorSizeManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    private function variantUsing(?Color $color = null, ?Size $size = null): ProductVariant
    {
        $category = Category::create([
            'name' => 'Atasan',
            'slug' => 'atasan',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Kemeja Linen',
            'slug' => 'kemeja-linen',
            'is_active' => true,
            'is_featured' => false,
        ]);

        return ProductVariant::create([
            'product_id' => $product->id,
            'color_id' => $color?->id,
            'size_id' => $size?->id,
            'sku' => null,
            'price' => 150000,
            'stock' => 5,
            'is_active' => true,
        ]);
    }

    public function test_guest_cannot_access_color_and_size_management(): void
    {
        $this->get(route('admin.colors.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.sizes.index'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_create_and_update_color(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.colors.store'), ['name' => 'Rose', 'hex_code' => 'd8b4a0'])
            ->assertRedirect(route('admin.colors.index'))
            ->assertSessionHas('status');

        $color = Color::where('name', 'Rose')->firstOrFail();
        $this->assertSame('#D8B4A0', $color->hex_code);

        $this->put(route('admin.colors.update', $color), ['name' => 'Soft Rose', 'hex_code' => '#D8B4A0'])
            ->assertRedirect(route('admin.colors.index'));

        $this->assertDatabaseHas('colors', ['id' => $color->id, 'name' => 'Soft Rose']);
    }

    public function test_color_name_must_be_unique_and_hex_valid(): void
    {
        Color::create(['name' => 'Beige']);

        $this->actingAs($this->admin())
            ->from(route('admin.colors.create'))
            ->post(route('admin.colors.store'), ['name' => 'Beige', 'hex_code' => 'bukan-hex'])
            ->assertRedirect(route('admin.colors.create'))
            ->assertSessionHasErrors(['name', 'hex_code']);
    }

    public function test_color_used_by_variant_cannot_be_deleted(): void
    {
        $color = Color::create(['name' => 'Beige']);
        $this->variantUsing($color);

        $this->actingAs($this->admin())
            ->delete(route('admin.colors.destroy', $color))
            ->assertRedirect(route('admin.colors.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('colors', ['id' => $color->id]);
    }

    public function test_admin_can_create_update_and_delete_size(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.sizes.store'), ['name' => 'XL', 'sort_order' => 4])
            ->assertRedirect(route('admin.sizes.index'));

        $size = Size::where('name', 'XL')->firstOrFail();

        $this->put(route('admin.sizes.update', $size), ['name' => 'XXL', 'sort_order' => 5])
            ->assertRedirect(route('admin.sizes.index'));

        $this->assertDatabaseHas('sizes', ['id' => $size->id, 'name' => 'XXL', 'sort_order' => 5]);

        $this->delete(route('admin.sizes.destroy', $size))
            ->assertRedirect(route('admin.sizes.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('sizes', ['id' => $size->id]);
    }

    public function test_size_used_by_variant_cannot_be_deleted(): void
    {
        $size = Size::create(['name' => 'M', 'sort_order' => 1]);
        $this->variantUsing(null, $size);

        $this->actingAs($this->admin())
            ->delete(route('admin.sizes.destroy', $size))
            ->assertRedirect(route('admin.sizes.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('sizes', ['id' => $size->id]);
    }
}