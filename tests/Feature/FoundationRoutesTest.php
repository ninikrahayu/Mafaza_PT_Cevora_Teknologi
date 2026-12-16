<?php

namespace Tests\Feature;

use Tests\TestCase;

class FoundationRoutesTest extends TestCase
{
    public function test_frontend_pages_are_accessible(): void
    {
        $this->get('/')->assertOk()->assertViewIs('frontend.home');
        $this->get('/produk')->assertOk()->assertViewIs('frontend.products.index');
        $this->get('/produk/contoh-produk')->assertOk()->assertViewIs('frontend.products.show');
    }

    public function test_admin_pages_are_accessible(): void
    {
        $this->get('/admin/login')->assertOk()->assertViewIs('admin.auth.login');
        $this->get('/admin/dashboard')->assertOk()->assertViewIs('admin.dashboard');
    }
}
