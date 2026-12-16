<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StoreSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendStorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_homepage_uses_active_database_content(): void
    {
        $hero = Banner::placement('hero')->firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertSee($hero->title)
            ->assertSee('Kategori Produk')
            ->assertSee('Produk Unggulan')
            ->assertSee('Ivory Sleeveless Dress')
            ->assertDontSee('Cream Silk Pajama Set');
    }

    public function test_homepage_hides_inactive_banner(): void
    {
        Banner::create([
            'title' => 'Banner Tidak Aktif',
            'image_path' => 'assets/images/ivory-sleeveless-dress.webp',
            'placement' => 'hero',
            'is_active' => false,
            'sort_order' => -1,
        ]);

        $this->get('/')->assertOk()->assertDontSee('Banner Tidak Aktif');
    }

    public function test_catalog_search_and_category_filter_use_database(): void
    {
        $this->get('/produk?q=Ivory')
            ->assertOk()
            ->assertSee('Ivory Sleeveless Dress')
            ->assertSee('Ivory Leather Handbag')
            ->assertDontSee('Beige Collared Knit');

        $this->get('/produk?category=tas')
            ->assertOk()
            ->assertSee('Ivory Leather Handbag')
            ->assertSee('White Mini Bag')
            ->assertDontSee('Soft Wool Coat');
    }

    public function test_catalog_hides_inactive_products_and_categories(): void
    {
        $this->get('/produk')->assertOk()->assertDontSee('Cream Silk Pajama Set');

        Category::where('slug', 'tas')->update(['is_active' => false]);

        $this->get('/produk')
            ->assertOk()
            ->assertDontSee('Ivory Leather Handbag')
            ->assertDontSee('White Mini Bag');

        $this->get('/produk?category=tas')
            ->assertOk()
            ->assertDontSee('Ivory Leather Handbag');
    }

    public function test_catalog_pagination_keeps_search_query(): void
    {
        $category = Category::where('slug', 'atasan')->firstOrFail();

        foreach (range(1, 13) as $index) {
            Product::create([
                'category_id' => $category->id,
                'name' => 'Kemeja Uji '.$index,
                'slug' => 'kemeja-uji-'.$index,
                'is_active' => true,
                'is_featured' => false,
            ]);
        }

        $this->get('/produk?q=Kemeja Uji')
            ->assertOk()
            ->assertSee('q=Kemeja%20Uji');
    }

    public function test_catalog_shows_price_range_and_sold_out_badge(): void
    {
        $this->get('/produk')
            ->assertOk()
            ->assertSee('Rp 329.000')
            ->assertSee('Rp 339.000')
            ->assertSee('Stok habis');
    }

    public function test_catalog_shows_empty_state_when_search_has_no_match(): void
    {
        $this->get('/produk?q=tidak-ada-produk-ini')
            ->assertOk()
            ->assertSee('Produk tidak ditemukan.');
    }

    public function test_product_detail_shows_relevant_variant_options(): void
    {
        $this->get('/produk/ivory-sleeveless-dress')
            ->assertOk()
            ->assertSee('Ivory Sleeveless Dress')
            ->assertSee('color-options', false)
            ->assertSee('size-options', false);

        $this->get('/produk/ivory-leather-handbag')
            ->assertOk()
            ->assertSee('color-options', false)
            ->assertDontSee('size-options', false);

        $this->get('/produk/white-mini-bag')
            ->assertOk()
            ->assertDontSee('color-options', false)
            ->assertDontSee('size-options', false);
    }

    public function test_product_detail_returns_not_found_for_inactive_product_or_category(): void
    {
        $this->get('/produk/cream-silk-pajama-set')->assertNotFound();

        Category::where('slug', 'dress')->update(['is_active' => false]);

        $this->get('/produk/ivory-sleeveless-dress')->assertNotFound();
    }

    public function test_product_detail_only_uses_active_variants(): void
    {
        $dress = Product::where('slug', 'ivory-sleeveless-dress')->firstOrFail();
        $variant = $dress->variants()
            ->whereHas('color', fn ($query) => $query->where('name', 'Soft Rose'))
            ->firstOrFail();

        $variant->update(['is_active' => false]);

        $this->get('/produk/ivory-sleeveless-dress')
            ->assertOk()
            ->assertDontSee('Soft Rose');
    }

    public function test_whatsapp_number_is_normalized_for_wa_me(): void
    {
        $cases = [
            '0812-3456-7890' => '6281234567890',
            '+62 812 3456 7890' => '6281234567890',
            '81234567890' => '6281234567890',
            '6281234567890' => '6281234567890',
        ];

        foreach ($cases as $input => $expected) {
            $store = new StoreSetting(['whatsapp_number' => $input]);

            $this->assertSame($expected, $store->whatsapp_link_number);
        }
    }

    public function test_product_page_exposes_whatsapp_number_and_does_not_change_stock(): void
    {
        StoreSetting::current()->update(['whatsapp_number' => '0812-3456-7890']);

        $variant = ProductVariant::query()
            ->whereHas('product', fn ($query) => $query->where('slug', 'ivory-sleeveless-dress'))
            ->orderBy('id')
            ->firstOrFail();
        $stock = $variant->stock;

        $this->get('/produk/ivory-sleeveless-dress')
            ->assertOk()
            ->assertSee('6281234567890');

        $this->assertSame($stock, $variant->fresh()->stock);
    }

    public function test_product_page_explains_when_whatsapp_is_not_configured(): void
    {
        StoreSetting::current()->update(['whatsapp_number' => null]);

        $this->get('/produk/ivory-sleeveless-dress')
            ->assertOk()
            ->assertSee('Pemesanan melalui WhatsApp belum tersedia.');
    }
}