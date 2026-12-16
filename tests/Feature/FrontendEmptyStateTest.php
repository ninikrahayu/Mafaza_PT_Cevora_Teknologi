<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendEmptyStateTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_and_catalog_render_without_data(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Mafaza')
            ->assertDontSee('Kategori Produk')
            ->assertDontSee('Produk Unggulan');

        $this->get('/produk')
            ->assertOk()
            ->assertSee('Belum ada produk.');
    }
}