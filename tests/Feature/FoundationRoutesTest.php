<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FoundationRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_frontend_pages_are_accessible(): void
    {
        $this->get('/')->assertOk()->assertViewIs('frontend.home');
        $this->get('/produk')->assertOk()->assertViewIs('frontend.products.index');
        $this->get('/produk/ivory-sleeveless-dress')->assertOk()->assertViewIs('frontend.products.show');
        $this->get('/produk/produk-tidak-dikenal')->assertNotFound();
    }

    public function test_admin_login_page_is_accessible(): void
    {
        $this->get('/admin/login')->assertOk()->assertViewIs('admin.auth.login');
    }

    public function test_admin_dashboard_requires_authentication(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
    }
}