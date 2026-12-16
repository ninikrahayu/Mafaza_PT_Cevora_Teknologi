<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_guest_cannot_access_category_management(): void
    {
        $this->get(route('admin.categories.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.categories.create'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.categories.store'), [])->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_paginated_category_list(): void
    {
        $admin = $this->admin();

        foreach (range(1, 11) as $index) {
            Category::create([
                'name' => 'Kategori '.$index,
                'slug' => 'kategori-'.$index,
                'sort_order' => $index,
                'is_active' => true,
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertViewIs('admin.categories.index')
            ->assertSee('Kategori 1')
            ->assertSee('Tambah kategori')
            ->assertViewHas('categories', fn ($categories): bool => $categories->total() === 11 && $categories->perPage() === 10);
    }

    public function test_category_list_shows_empty_state(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Belum ada kategori.');
    }

    public function test_admin_can_create_category_with_generated_slug(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.categories.store'), [
                'name' => 'Tas Kulit',
                'slug' => '',
                'description' => 'Tas kulit untuk kebutuhan sehari-hari.',
                'sort_order' => 3,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('categories', [
            'name' => 'Tas Kulit',
            'slug' => 'tas-kulit',
            'sort_order' => 3,
            'is_active' => 1,
        ]);
    }

    public function test_category_is_inactive_when_checkbox_is_unchecked(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.categories.store'), [
                'name' => 'Rajutan',
                'slug' => 'rajutan',
                'sort_order' => 0,
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'slug' => 'rajutan',
            'is_active' => 0,
        ]);
    }

    public function test_admin_can_upload_category_image(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post(route('admin.categories.store'), [
                'name' => 'Tas Kulit',
                'slug' => 'tas-kulit',
                'sort_order' => 1,
                'is_active' => '1',
                'image' => UploadedFile::fake()->image('tas-kulit.jpg', 640, 480),
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::where('slug', 'tas-kulit')->firstOrFail();

        $this->assertNotNull($category->image);
        $this->assertStringStartsWith('categories/', $category->image);
        Storage::disk('public')->assertExists($category->image);
    }

    public function test_category_validation_rejects_duplicate_slug_and_invalid_image(): void
    {
        Category::create([
            'name' => 'Atasan',
            'slug' => 'atasan',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->from(route('admin.categories.create'))
            ->post(route('admin.categories.store'), [
                'name' => 'Atasan Lain',
                'slug' => 'atasan',
                'sort_order' => 0,
                'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect(route('admin.categories.create'))
            ->assertSessionHasErrors(['slug', 'image']);

        $this->assertDatabaseCount('categories', 1);
    }

    public function test_admin_can_update_category_and_keep_its_own_slug(): void
    {
        $category = Category::create([
            'name' => 'Atasan',
            'slug' => 'atasan',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.categories.update', $category), [
                'name' => 'Atasan Baru',
                'slug' => 'atasan',
                'description' => 'Deskripsi baru.',
                'sort_order' => 5,
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('status');

        $category->refresh();

        $this->assertSame('Atasan Baru', $category->name);
        $this->assertSame('atasan', $category->slug);
        $this->assertSame(5, $category->sort_order);
        $this->assertFalse($category->is_active);
    }

    public function test_replacing_image_removes_previous_upload(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('categories/lama.jpg', 'gambar lama');

        $category = Category::create([
            'name' => 'Atasan',
            'slug' => 'atasan',
            'image' => 'categories/lama.jpg',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.categories.update', $category), [
                'name' => 'Atasan',
                'slug' => 'atasan',
                'sort_order' => 0,
                'is_active' => '1',
                'image' => UploadedFile::fake()->image('baru.jpg', 640, 480),
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category->refresh();

        Storage::disk('public')->assertMissing('categories/lama.jpg');
        Storage::disk('public')->assertExists($category->image);
    }

    public function test_admin_can_remove_category_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('categories/hapus.jpg', 'gambar');

        $category = Category::create([
            'name' => 'Atasan',
            'slug' => 'atasan',
            'image' => 'categories/hapus.jpg',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.categories.update', $category), [
                'name' => 'Atasan',
                'slug' => 'atasan',
                'sort_order' => 0,
                'is_active' => '1',
                'remove_image' => '1',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertNull($category->fresh()->image);
        Storage::disk('public')->assertMissing('categories/hapus.jpg');
    }

    public function test_admin_can_delete_category_and_its_uploaded_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('categories/hapus.jpg', 'gambar');

        $category = Category::create([
            'name' => 'Atasan',
            'slug' => 'atasan',
            'image' => 'categories/hapus.jpg',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        Storage::disk('public')->assertMissing('categories/hapus.jpg');
    }

    public function test_deleting_category_does_not_remove_static_asset(): void
    {
        $staticPath = 'assets/images/beige-collared-knit.webp';
        $this->assertFileExists(public_path($staticPath));

        $category = Category::create([
            'name' => 'Atasan',
            'slug' => 'atasan',
            'image' => $staticPath,
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        $this->assertFileExists(public_path($staticPath));
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $this->seed();

        $category = Category::whereHas('products')->firstOrFail();

        $this->actingAs($this->admin())
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }
}