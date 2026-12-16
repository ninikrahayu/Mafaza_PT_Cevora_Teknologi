<x-layouts.frontend title="Beranda">
    @php
        $categories = [
            ['name' => 'Dress', 'count' => '12 koleksi', 'caption' => 'Siluet lembut untuk setiap momen.'],
            ['name' => 'Hijab', 'count' => '08 koleksi', 'caption' => 'Warna hangat dengan bahan yang nyaman.'],
            ['name' => 'Outer', 'count' => '10 koleksi', 'caption' => 'Lapisan ringan untuk gaya sehari-hari.'],
            ['name' => 'Aksesoris', 'count' => '15 koleksi', 'caption' => 'Detail kecil yang membuat berbeda.'],
        ];

        $featuredProducts = [
            ['slug' => 'soft-tailored-blazer', 'name' => 'Soft Tailored Blazer', 'category' => 'Outerwear', 'price' => 'Rp 459.000', 'badge' => 'Best Seller'],
            ['slug' => 'rose-linen-dress', 'name' => 'Rose Linen Dress', 'category' => 'Dress', 'price' => 'Rp 329.000', 'badge' => 'New'],
            ['slug' => 'nude-pleated-hijab', 'name' => 'Nude Pleated Hijab', 'category' => 'Hijab', 'price' => 'Rp 129.000', 'badge' => null],
            ['slug' => 'crescent-mini-bag', 'name' => 'Crescent Mini Bag', 'category' => 'Aksesoris', 'price' => 'Rp 279.000', 'badge' => 'Edisi Terbatas'],
        ];

        $advantages = [
            ['number' => '01', 'title' => 'Kurasi yang tenang', 'description' => 'Setiap produk dipilih dengan perhatian pada bahan, potongan, dan detail yang bertahan lama.'],
            ['number' => '02', 'title' => 'Pesan personal', 'description' => 'Tim kami membantu memilih ukuran dan warna yang tepat melalui percakapan WhatsApp.'],
            ['number' => '03', 'title' => 'Dikemas dengan cinta', 'description' => 'Pesanan disiapkan rapi dan aman, siap menemani momen pertama Anda saat membuka paket.'],
        ];
    @endphp

    <section class="relative overflow-hidden border-b border-brand-sand/60 bg-brand-cream">
        <div class="pointer-events-none absolute -left-24 top-20 h-64 w-64 rounded-full bg-brand-rose/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-20 bottom-0 h-72 w-72 rounded-full bg-brand-blush blur-3xl"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-4 py-16 sm:px-6 lg:grid-cols-[1.05fr_0.95fr] lg:px-8 lg:py-24">
            <div>
                <p class="flex items-center gap-3 text-[10px] font-medium uppercase tracking-[0.32em] text-brand-mocha">
                    <span class="h-px w-8 bg-brand-taupe"></span>
                    Koleksi Musim Ini
                </p>

                <h1 class="mt-6 max-w-xl font-display text-6xl font-medium leading-[0.92] tracking-tight text-brand-espresso sm:text-7xl lg:text-[5.5rem]">
                    Elevate Your <span class="italic text-brand-taupe">Everyday</span> Style
                </h1>

                <p class="mt-7 max-w-lg text-sm leading-7 text-brand-mocha sm:text-base">
                    Temukan potongan fashion yang lembut, elegan, dan mudah dipadukan. Dirancang untuk membuat Anda merasa nyaman di kulit sendiri.
                </p>

                <div class="mt-9 flex flex-wrap items-center gap-3">
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-3 rounded-full bg-brand-espresso px-6 py-3.5 text-[10px] uppercase tracking-[0.2em] text-brand-cream transition hover:bg-brand-mocha">
                        Jelajahi Koleksi
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="#kategori" class="inline-flex items-center gap-3 rounded-full border border-brand-sand px-6 py-3.5 text-[10px] uppercase tracking-[0.2em] text-brand-espresso transition hover:border-brand-taupe hover:bg-brand-blush">
                        Lihat Kategori
                    </a>
                </div>

                <div class="mt-12 grid max-w-lg grid-cols-3 gap-4 border-t border-brand-sand pt-6">
                    <div>
                        <p class="font-display text-2xl text-brand-espresso">100%</p>
                        <p class="mt-1 text-[9px] uppercase tracking-[0.18em] text-brand-mocha">Terkurasi</p>
                    </div>
                    <div>
                        <p class="font-display text-2xl text-brand-espresso">7+</p>
                        <p class="mt-1 text-[9px] uppercase tracking-[0.18em] text-brand-mocha">Kategori</p>
                    </div>
                    <div>
                        <p class="font-display text-2xl text-brand-espresso">1:1</p>
                        <p class="mt-1 text-[9px] uppercase tracking-[0.18em] text-brand-mocha">Konsultasi</p>
                    </div>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-md lg:max-w-none">
                <div class="absolute -left-6 top-12 h-36 w-36 rounded-full border border-brand-taupe/40"></div>
                <div class="absolute -right-8 bottom-20 h-48 w-48 rounded-full bg-brand-rose/20 blur-2xl"></div>

                <x-ui.image-placeholder label="Editorial utama" class="relative aspect-[4/5] rounded-[2.5rem] border border-white/60 shadow-2xl shadow-brand-sand/70" />

                <div class="absolute -bottom-6 left-4 rounded-3xl bg-brand-espresso px-5 py-4 text-brand-cream shadow-xl sm:left-8">
                    <p class="text-[9px] uppercase tracking-[0.28em] text-brand-rose">New Arrival</p>
                    <p class="mt-1 font-display text-xl">Soft tailoring</p>
                </div>

                <div class="absolute -right-2 top-6 rounded-full border border-brand-sand bg-brand-cream/90 px-4 py-2 text-[9px] uppercase tracking-[0.24em] text-brand-mocha backdrop-blur">
                    Edisi terbatas
                </div>
            </div>
        </div>
    </section>

    <section id="kategori" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] uppercase tracking-[0.32em] text-brand-mocha">Kategori Pilihan</p>
                <h2 class="mt-3 max-w-xl font-display text-4xl font-medium leading-tight text-brand-espresso sm:text-5xl">Temukan gaya yang paling Anda cintai.</h2>
            </div>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-[10px] uppercase tracking-[0.2em] text-brand-mocha transition hover:text-brand-espresso">
                Lihat semua
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $category)
                <a href="{{ route('products.index') }}" class="group">
                    <div class="relative overflow-hidden rounded-[2rem]">
                        <x-ui.image-placeholder :label="$category['name']" class="aspect-[4/5] transition duration-700 group-hover:scale-[1.03]" />
                        <div class="absolute inset-x-4 bottom-4 rounded-2xl bg-brand-cream/90 px-4 py-3 backdrop-blur">
                            <p class="font-display text-xl text-brand-espresso">{{ $category['name'] }}</p>
                            <p class="mt-1 text-[9px] uppercase tracking-[0.2em] text-brand-mocha">{{ $category['count'] }}</p>
                        </div>
                    </div>
                    <p class="mt-3 px-1 text-xs leading-5 text-brand-mocha">{{ $category['caption'] }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <section class="border-y border-brand-sand/60 bg-brand-cream">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[10px] uppercase tracking-[0.32em] text-brand-mocha">Best Seller</p>
                    <h2 class="mt-3 font-display text-4xl font-medium leading-tight text-brand-espresso sm:text-5xl">Favorit yang terus dipilih.</h2>
                </div>
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-[10px] uppercase tracking-[0.2em] text-brand-mocha transition hover:text-brand-espresso">
                    Semua produk
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div class="mt-10 grid gap-x-5 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($featuredProducts as $product)
                    <x-frontend.product-card
                        :slug="$product['slug']"
                        :name="$product['name']"
                        :category="$product['category']"
                        :price="$product['price']"
                        :badge="$product['badge']"
                    />
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="relative overflow-hidden rounded-[2.5rem] bg-brand-espresso px-6 py-14 text-brand-cream sm:px-10 lg:px-16 lg:py-20">
            <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-28 right-20 h-64 w-64 rounded-full bg-brand-rose/20 blur-3xl"></div>

            <div class="relative max-w-xl">
                <p class="text-[10px] uppercase tracking-[0.32em] text-brand-rose">Private Sale</p>
                <h2 class="mt-4 font-display text-4xl font-medium leading-[0.95] sm:text-5xl lg:text-6xl">Layers that feel like you.</h2>
                <p class="mt-5 max-w-md text-sm leading-7 text-brand-cream/70">
                    Potongan ringan, warna netral, dan detail yang tenang. Temukan lapisan favorit untuk hari yang ingin Anda jalani dengan lebih pelan.
                </p>
                <a href="{{ route('products.index') }}" class="mt-8 inline-flex items-center gap-3 rounded-full bg-brand-cream px-6 py-3.5 text-[10px] uppercase tracking-[0.2em] text-brand-espresso transition hover:bg-brand-rose">
                    Lihat koleksi
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    </section>

    <section id="keunggulan" class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8 lg:pb-24">
        <div class="max-w-xl">
            <p class="text-[10px] uppercase tracking-[0.32em] text-brand-mocha">Mengapa Mafaza</p>
            <h2 class="mt-3 font-display text-4xl font-medium leading-tight text-brand-espresso sm:text-5xl">Detail kecil, perhatian besar.</h2>
        </div>

        <div class="mt-10 grid gap-4 md:grid-cols-3">
            @foreach ($advantages as $advantage)
                <article class="rounded-[2rem] border border-brand-sand bg-brand-cream p-6 sm:p-8">
                    <p class="text-[10px] uppercase tracking-[0.28em] text-brand-taupe">{{ $advantage['number'] }}</p>
                    <h3 class="mt-8 font-display text-2xl text-brand-espresso">{{ $advantage['title'] }}</h3>
                    <p class="mt-3 text-sm leading-7 text-brand-mocha">{{ $advantage['description'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
</x-layouts.frontend>