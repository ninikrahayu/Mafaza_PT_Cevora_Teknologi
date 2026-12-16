<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_creates_admin_with_hashed_password(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Nama administrator', 'Admin Mafaza')
            ->expectsQuestion('Email administrator', 'Admin@Mafaza.test')
            ->expectsQuestion('Password (minimal 10 karakter, huruf dan angka)', 'rahasiaaman123')
            ->expectsQuestion('Ulangi password', 'rahasiaaman123')
            ->expectsOutput('Akun administrator berhasil dibuat: admin@mafaza.test')
            ->assertSuccessful();

        $admin = User::where('email', 'admin@mafaza.test')->firstOrFail();

        $this->assertSame('Admin Mafaza', $admin->name);
        $this->assertNotSame('rahasiaaman123', $admin->password);
        $this->assertTrue(Hash::check('rahasiaaman123', $admin->password));
    }

    public function test_command_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'admin@mafaza.test']);

        $this->artisan('admin:create')
            ->expectsQuestion('Nama administrator', 'Admin Kedua')
            ->expectsQuestion('Email administrator', 'admin@mafaza.test')
            ->expectsOutput('Email tersebut sudah digunakan.')
            ->assertFailed();

        $this->assertDatabaseCount('users', 1);
    }

    public function test_command_rejects_weak_password_without_creating_user(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Nama administrator', 'Admin Mafaza')
            ->expectsQuestion('Email administrator', 'admin@mafaza.test')
            ->expectsQuestion('Password (minimal 10 karakter, huruf dan angka)', 'pendek')
            ->expectsQuestion('Ulangi password', 'pendek')
            ->assertFailed();

        $this->assertDatabaseMissing('users', ['email' => 'admin@mafaza.test']);
    }

    public function test_command_rejects_password_confirmation_mismatch(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Nama administrator', 'Admin Mafaza')
            ->expectsQuestion('Email administrator', 'admin@mafaza.test')
            ->expectsQuestion('Password (minimal 10 karakter, huruf dan angka)', 'rahasiaaman123')
            ->expectsQuestion('Ulangi password', 'rahasiaaman124')
            ->expectsOutput('Konfirmasi password tidak sesuai.')
            ->assertFailed();

        $this->assertDatabaseMissing('users', ['email' => 'admin@mafaza.test']);
    }
}