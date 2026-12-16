<x-layouts.frontend title="Katalog Produk">
    @php
        $products = [
            ['slug' => 'soft-tailored-blazer', 'name' => 'Soft Tailored Blazer', 'category' => 'Outerwear', 'price' => 'Rp 459.000', 'badge' => 'Best Seller'],
            ['slug' => 'rose-linen-dress', 'name' => 'Rose Linen Dress', 'category' => 'Dress', 'price' => 'Rp 329.000', 'badge' => 'New'],
            ['slug' => 'nude-pleated-hijab', 'name' => 'Nude Pleated Hijab', 'category' => 'Hijab', 'price' => 'Rp 129.000', 'badge' => null],
            ['slug' => 'crescent-mini-bag', 'name' => 'Crescent Mini Bag', 'category' => 'Aksesoris', 'price' => 'Rp 279.000', 'badge' => 'Edisi Terbatas'],
            ['slug' => 'cream-knit-cardigan', 'name' => 'Cream Knit Cardigan', 'category' => 'Outerwear', 'price' => 'Rp 299.000', 'badge' => null],
            ['slug' => 'sand-wide-trousers', 'name' => 'Sand Wide Trousers', 'category' => 'Bawahan', 'price' => 'Rp 249.000', 'badge' => 'New'],
            ['slug' => 'petal-satin-skirt', 'name' => 'Petal Satin Skirt', 'category' => 'Bawahan', 'price' => 'Rp 239.000', 'badge' => null],
            ['slug' => 'blush-pearl-necklace', 'name' => 'Blush Pearl Necklace', 'category' => 'Aksesoris', 'price' => 'Rp 159.000', 'badge' => 'Best Seller'],
        ];

        $filters = ['Semua', 'Dress', 'Hijab', 'Outer', 'Bawahan', 'Aksesoris'];
    @endphp

    <section class="border-b border-brand-sand/60 bg-brand-cream">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
            <nav class="flex items-center gap-2 text-[9px] uppercase tracking-[0.22em] text-brand-mocha" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="transition hover:text-brand-espresso">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-brand-espresso">Katalog</span>
            </nav>

            <div class="mt-8 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[10px] uppercase tracking-[0.32em] text-brand-mocha">The Collection</p>
                    <h1 class="mt-3 font-display text-5xl font-medium leading-none text-brand-espresso sm:text-6xl">Semua koleksi.</h1>
                    <p class="mt-4 max-w-xl text-sm leading-7 text-brand-mocha">
                        Halaman katalog masih berupa fondasi. Grid, pencarian, filter, dan pagination akan dihubungkan pada tahap berikutnya.
                    </p>
                </div>
                <p class="text-[10px] uppercase tracking-[0.2em] text-brand-mocha">8 produk contoh</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="flex flex-col gap-5 border-b border-brand-sand pb-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap gap-2" aria-label="Filter kategori (placeholder)">
                @foreach ($filters as $filter)
                    <span class="rounded-full px-4 py-2 text-[10px] uppercase tracking-[0.18em] {{ $loop->first ? 'bg-brand-espresso text-brand-cream' : 'border border-brand-sand bg-brand-cream text-brand-mocha' }}">
                        {{ $filter }}
                    </span>
                @endforeach
            </div>

            <div class="flex items-center gap-2 text-[10px] uppercase tracking-[0.18em] text-brand-mocha">
                <span>Urutkan</span>
                <span class="rounded-full border border-brand-sand bg-brand-cream px-4 py-2 text-brand-espresso">Terbaru</span>
            </div>
        </div>

        <div class="mt-10 grid gap-x-5 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($products as $product)
                <x-frontend.product-card
                    :slug="$product['slug']"
                    :name="$product['name']"
                    :category="$product['category']"
                    :price="$product['price']"
                    :badge="$product['badge']"
                />
            @endforeach
        </div>

        <div class="mt-14 flex flex-col items-center gap-4">
            <div class="flex items-center gap-1" aria-label="Pagination placeholder">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-espresso text-[10px] text-brand-cream">1</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-full border border-brand-sand bg-brand-cream text-[10px] text-brand-mocha">2</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-full border border-brand-sand bg-brand-cream text-[10px] text-brand-mocha">3</span>
            </div>
            <p class="text-[9px] uppercase tracking-[0.18em] text-brand-mocha">Pagination aktif setelah data produk terhubung</p>
        </div>
    </section>
</x-layouts.frontend>