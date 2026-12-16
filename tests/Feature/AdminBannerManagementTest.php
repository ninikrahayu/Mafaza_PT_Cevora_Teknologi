<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBannerManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_guest_cannot_access_banner_management(): void
    {
        $this->get(route('admin.banners.index'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.banners.store'), [])->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_banner_list(): void
    {
        Banner::create([
            'title' => 'Koleksi Baru',
            'image_path' => 'assets/images/hero-editorial.webp',
            'placement' => 'hero',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.banners.index'))
            ->assertOk()
            ->assertSee('Koleksi Baru')
            ->assertSee('Banner utama');
    }

    public function test_admin_can_create_banner_with_image_and_optional_text(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post(route('admin.banners.store'), [
                'placement' => 'promo',
                'sort_order' => 2,
                'is_active' => '1',
                'image' => UploadedFile::fake()->image('banner.jpg', 1200, 600),
            ])
            ->assertRedirect(route('admin.banners.index'))
            ->assertSessionHas('status');

        $banner = Banner::firstOrFail();

        $this->assertNull($banner->title);
        $this->assertNull($banner->button_text);
        $this->assertSame('promo', $banner->placement);
        $this->assertTrue($banner->is_active);
        Storage::disk('public')->assertExists($banner->image_path);

        $this->actingAs($this->admin())
            ->get(route('admin.banners.edit', $banner))
            ->assertOk();
    }

    public function test_banner_requires_image_and_valid_placement(): void
    {
        $this->actingAs($this->admin())
            ->from(route('admin.banners.create'))
            ->post(route('admin.banners.store'), [
                'placement' => 'lainnya',
                'sort_order' => 0,
            ])
            ->assertRedirect(route('admin.banners.create'))
            ->assertSessionHasErrors(['image', 'placement']);

        $this->assertDatabaseCount('banners', 0);
    }

    public function test_admin_can_update_banner_without_replacing_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('banners/lama.jpg', 'gambar');

        $banner = Banner::create([
            'title' => 'Judul Lama',
            'image_path' => 'banners/lama.jpg',
            'placement' => 'hero',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.banners.update', $banner), [
                'title' => 'Judul Baru',
                'subtitle' => 'Subjudul',
                'description' => 'Deskripsi banner.',
                'button_text' => 'Lihat koleksi',
                'button_link' => '/produk',
                'placement' => 'promo',
                'sort_order' => 3,
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.banners.index'));

        $banner->refresh();

        $this->assertSame('Judul Baru', $banner->title);
        $this->assertSame('banners/lama.jpg', $banner->image_path);
        $this->assertSame('promo', $banner->placement);
        $this->assertSame(3, $banner->sort_order);
        $this->assertFalse($banner->is_active);
        Storage::disk('public')->assertExists('banners/lama.jpg');
    }

    public function test_replacing_banner_image_removes_old_upload(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('banners/lama.jpg', 'gambar');

        $banner = Banner::create([
            'image_path' => 'banners/lama.jpg',
            'placement' => 'hero',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.banners.update', $banner), [
                'placement' => 'hero',
                'sort_order' => 0,
                'is_active' => '1',
                'image' => UploadedFile::fake()->image('baru.jpg', 1200, 600),
            ])
            ->assertRedirect(route('admin.banners.index'));

        $banner->refresh();

        Storage::disk('public')->assertMissing('banners/lama.jpg');
        Storage::disk('public')->assertExists($banner->image_path);
    }

    public function test_deleting_banner_removes_upload_but_keeps_static_asset(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('banners/hapus.jpg', 'gambar');

        $uploaded = Banner::create([
            'image_path' => 'banners/hapus.jpg',
            'placement' => 'hero',
            'is_active' => true,
            'sort_order' => 0,
        ]);
        $static = Banner::create([
            'image_path' => 'assets/images/banner-editorial-bag.webp',
            'placement' => 'promo',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $admin = $this->admin();

        $this->actingAs($admin)
            ->delete(route('admin.banners.destroy', $uploaded))
            ->assertRedirect(route('admin.banners.index'));

        $this->actingAs($admin)
            ->delete(route('admin.banners.destroy', $static))
            ->assertRedirect(route('admin.banners.index'));

        Storage::disk('public')->assertMissing('banners/hapus.jpg');
        $this->assertFileExists(public_path('assets/images/banner-editorial-bag.webp'));
        $this->assertDatabaseCount('banners', 0);
    }
}