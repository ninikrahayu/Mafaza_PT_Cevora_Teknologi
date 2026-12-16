<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin/dashboard')
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Email', false)
            ->assertSee('Kata sandi', false);
    }

    public function test_authenticated_user_is_redirected_from_login_to_dashboard(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_can_login_and_visit_dashboard_with_database_counts(): void
    {
        $this->seed();

        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => Hash::make('secure-password-123'),
        ]);

        $response = $this->post(route('admin.login.store'), [
            'email' => 'ADMIN@example.test',
            'password' => 'secure-password-123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewIs('admin.dashboard')
            ->assertSee('Mafaza', false)
            ->assertSee('Produk terbaru', false)
            ->assertSee('Stok rendah', false)
            ->assertViewHas('stats', function (array $stats): bool {
                $values = collect($stats)->pluck('value', 'label');

                return $values['Kategori'] === Category::count()
                    && $values['Produk'] === Product::count()
                    && $values['Varian'] === ProductVariant::count()
                    && $values['Banner'] === Banner::count();
            });
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->create([
            'email' => 'admin@example.test',
            'password' => Hash::make('secure-password-123'),
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => 'admin@example.test',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failures(): void
    {
        try {
            User::factory()->create([
                'email' => 'admin@example.test',
                'password' => Hash::make('secure-password-123'),
            ]);

            foreach (range(1, 5) as $attempt) {
                $this->post(route('admin.login.store'), [
                    'email' => 'admin@example.test',
                    'password' => 'wrong-password-'.$attempt,
                ]);
            }

            $this->from(route('admin.login'))
                ->post(route('admin.login.store'), [
                    'email' => 'admin@example.test',
                    'password' => 'secure-password-123',
                ])
                ->assertRedirect(route('admin.login'))
                ->assertSessionHasErrors('email');

            $this->assertGuest();
        } finally {
            RateLimiter::clear('admin@example.test|127.0.0.1');
        }
    }

    public function test_logout_invalidates_session_and_redirects_to_login(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }
}