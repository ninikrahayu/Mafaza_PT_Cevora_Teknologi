<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductImageManagementTest extends TestCase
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

    public function test_guest_cannot_access_product_images(): void
    {
        $product = $this->product();

        $this->get(route('admin.products.images.index', $product))->assertRedirect(route('admin.login'));
        $this->post(route('admin.products.images.store', $product), [])->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_upload_multiple_images_and_first_becomes_primary(): void
    {
        Storage::fake('public');

        $product = $this->product();

        $this->actingAs($this->admin())
            ->post(route('admin.products.images.store', $product), [
                'images' => [
                    UploadedFile::fake()->image('satu.jpg', 600, 800),
                    UploadedFile::fake()->image('dua.jpg', 600, 800),
                ],
            ])
            ->assertRedirect(route('admin.products.images.index', $product))
            ->assertSessionHas('status');

        $images = $product->images()->orderBy('sort_order')->get();

        $this->assertCount(2, $images);
        $this->assertTrue($images[0]->is_primary);
        $this->assertNull($images[1]->is_primary);
        $this->assertSame([1, 2], $images->pluck('sort_order')->all());

        foreach ($images as $image) {
            Storage::disk('public')->assertExists($image->image_path);
        }
    }

    public function test_new_upload_is_not_primary_when_primary_already_exists(): void
    {
        Storage::fake('public');

        $product = $this->product();
        $primary = ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/1/lama.jpg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($this->admin())
            ->post(route('admin.products.images.store', $product), [
                'images' => [UploadedFile::fake()->image('baru.jpg', 600, 800)],
            ])
            ->assertRedirect(route('admin.products.images.index', $product));

        $this->assertTrue($primary->fresh()->is_primary);
        $this->assertSame(1, $product->images()->where('is_primary', true)->count());
    }

    public function test_setting_primary_image_clears_previous_primary(): void
    {
        Storage::fake('public');

        $product = $this->product();
        $first = ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/1/satu.jpg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);
        $second = ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/1/dua.jpg',
            'is_primary' => null,
            'sort_order' => 2,
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.products.images.update', [$product, $second]), [
                'alt_text' => 'Foto kedua',
                'sort_order' => 2,
                'is_primary' => '1',
            ])
            ->assertRedirect(route('admin.products.images.index', $product));

        $this->assertNull($first->fresh()->is_primary);
        $this->assertTrue($second->fresh()->is_primary);
        $this->assertSame('Foto kedua', $second->fresh()->alt_text);
    }

    public function test_replacing_image_file_removes_old_upload(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/1/lama.jpg', 'gambar lama');

        $product = $this->product();
        $image = ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/1/lama.jpg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.products.images.update', [$product, $image]), [
                'alt_text' => 'Foto baru',
                'sort_order' => 1,
                'is_primary' => '1',
                'image' => UploadedFile::fake()->image('baru.jpg', 600, 800),
            ])
            ->assertRedirect(route('admin.products.images.index', $product));

        $image->refresh();

        Storage::disk('public')->assertMissing('products/1/lama.jpg');
        Storage::disk('public')->assertExists($image->image_path);
    }

    public function test_deleting_primary_image_removes_file_and_promotes_next(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/1/utama.jpg', 'gambar');

        $product = $this->product();
        $primary = ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/1/utama.jpg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);
        $next = ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/1/berikutnya.jpg',
            'is_primary' => null,
            'sort_order' => 2,
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.products.images.destroy', [$product, $primary]))
            ->assertRedirect(route('admin.products.images.index', $product));

        Storage::disk('public')->assertMissing('products/1/utama.jpg');
        $this->assertTrue($next->fresh()->is_primary);
    }

    public function test_deleting_product_cleans_uploaded_files_but_keeps_static_asset(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/1/upload.jpg', 'gambar');

        $product = $this->product();

        ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/1/upload.jpg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);
        ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'assets/images/hero-editorial.webp',
            'is_primary' => null,
            'sort_order' => 2,
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        Storage::disk('public')->assertMissing('products/1/upload.jpg');
        $this->assertFileExists(public_path('assets/images/hero-editorial.webp'));
    }

    public function test_invalid_image_upload_is_rejected(): void
    {
        Storage::fake('public');

        $product = $this->product();

        $this->actingAs($this->admin())
            ->from(route('admin.products.images.index', $product))
            ->post(route('admin.products.images.store', $product), [
                'images' => [UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf')],
            ])
            ->assertRedirect(route('admin.products.images.index', $product))
            ->assertSessionHasErrors('images.0');

        $this->assertDatabaseCount('product_images', 0);
    }
}