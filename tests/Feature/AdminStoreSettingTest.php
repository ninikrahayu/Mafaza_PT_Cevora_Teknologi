<?php

namespace Tests\Feature;

use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStoreSettingTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_guest_cannot_access_store_settings(): void
    {
        $this->get(route('admin.settings.edit'))->assertRedirect(route('admin.login'));
        $this->put(route('admin.settings.update'), [])->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_current_store_settings(): void
    {
        StoreSetting::create([
            'store_name' => 'Mafaza',
            'whatsapp_number' => null,
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertViewIs('admin.settings.edit')
            ->assertSee('Mafaza')
            ->assertSee('Pengaturan toko');
    }

    public function test_admin_can_update_store_settings(): void
    {
        $store = StoreSetting::create(['store_name' => 'Mafaza Lama']);

        $this->actingAs($this->admin())
            ->put(route('admin.settings.update'), [
                'store_name' => 'Mafaza',
                'store_description' => 'Toko pakaian dan tas.',
                'whatsapp_number' => '0812-3456-7890',
                'email' => 'toko@example.test',
                'phone' => '021-123456',
                'address' => 'Jakarta',
                'instagram' => '@mafaza',
                'facebook' => 'mafaza',
                'tiktok' => '@mafaza',
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHas('status');

        $this->assertSame(1, StoreSetting::count());
        $this->assertDatabaseHas('store_settings', [
            'id' => $store->id,
            'store_name' => 'Mafaza',
            'whatsapp_number' => '0812-3456-7890',
            'instagram' => '@mafaza',
        ]);
    }

    public function test_settings_row_is_created_when_missing(): void
    {
        $this->assertSame(0, StoreSetting::count());

        $this->actingAs($this->admin())
            ->put(route('admin.settings.update'), [
                'store_name' => 'Mafaza',
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertSame(1, StoreSetting::count());
        $this->assertSame('Mafaza', StoreSetting::current()->store_name);
    }

    public function test_store_name_is_required_and_email_must_be_valid(): void
    {
        $this->actingAs($this->admin())
            ->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), [
                'store_name' => '',
                'email' => 'bukan-email',
                'whatsapp_number' => 'abc',
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHasErrors(['store_name', 'email', 'whatsapp_number']);
    }
}