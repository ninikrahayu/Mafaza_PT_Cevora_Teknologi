@php
    $productName = \Illuminate\Support\Str::headline($slug);
    $sizes = ['XS', 'S', 'M', 'L', 'XL'];
    $colors = [
        ['name' => 'Cream', 'class' => 'bg-[#f5ebe4]'],
        ['name' => 'Soft Rose', 'class' => 'bg-brand-rose'],
        ['name' => 'Taupe', 'class' => 'bg-brand-taupe'],
        ['name' => 'Espresso', 'class' => 'bg-brand-espresso'],
    ];
@endphp

<x-layouts.frontend :title="$productName">
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
        <nav class="flex flex-wrap items-center gap-2 text-[9px] uppercase tracking-[0.22em] text-brand-mocha" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="transition hover:text-brand-espresso">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('products.index') }}" class="transition hover:text-brand-espresso">Katalog</a>
            <span aria-hidden="true">/</span>
            <span class="text-brand-espresso">{{ $productName }}</span>
        </nav>

        <div class="mt-8 grid gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-16">
            <div>
                <x-ui.image-placeholder label="Gambar produk utama" class="aspect-[4/5] rounded-[2rem] border border-brand-sand/60" />

                <div class="mt-4 grid grid-cols-4 gap-3">
                    @for ($i = 1; $i <= 4; $i++)
                        <x-ui.image-placeholder :label="'Foto '.$i" class="aspect-square rounded-2xl border border-brand-sand/60" />
                    @endfor
                </div>
            </div>

            <div class="lg:py-4">
                <p class="text-[10px] uppercase tracking-[0.28em] text-brand-mocha">Katalog / Dress</p>
                <h1 class="mt-4 font-display text-4xl font-medium leading-tight text-brand-espresso sm:text-5xl">{{ $productName }}</h1>
                <p class="mt-4 text-lg tracking-wide text-brand-mocha">Rp 329.000</p>

                <p class="mt-6 max-w-lg text-sm leading-7 text-brand-mocha">
                    Halaman detail masih berupa placeholder. Galeri, harga, deskripsi, pilihan varian, ketersediaan stok, dan tombol WhatsApp akan dihubungkan ke data produk pada tahap berikutnya.
                </p>

                <div class="mt-8 border-t border-brand-sand pt-7">
                    <p class="text-[10px] uppercase tracking-[0.24em] text-brand-espresso">Warna</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($colors as $color)
                            <span class="inline-flex items-center gap-2 rounded-full border border-brand-sand bg-brand-cream px-3 py-2 text-[10px] text-brand-mocha">
                                <span class="h-4 w-4 rounded-full border border-brand-espresso/10 {{ $color['class'] }}"></span>
                                {{ $color['name'] }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-[10px] uppercase tracking-[0.24em] text-brand-espresso">Ukuran</p>
                        <span class="text-[9px] uppercase tracking-[0.18em] text-brand-mocha">Panduan ukuran</span>
                    </div>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($sizes as $size)
                            <span class="flex h-10 min-w-10 items-center justify-center rounded-full border px-3 text-[10px] {{ $size === 'M' ? 'border-brand-espresso bg-brand-espresso text-brand-cream' : 'border-brand-sand bg-brand-cream text-brand-mocha' }}">
                                {{ $size }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="mt-7 flex items-center gap-3 rounded-2xl border border-brand-sand bg-brand-cream px-4 py-3">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    <p class="text-[10px] uppercase tracking-[0.18em] text-brand-mocha">Stok tersedia · siap dipesan</p>
                </div>

                <a href="#kontak" class="mt-6 flex w-full items-center justify-center gap-3 rounded-full bg-brand-espresso px-6 py-4 text-[10px] uppercase tracking-[0.22em] text-brand-cream transition hover:bg-brand-mocha" title="Integrasi WhatsApp diaktifkan pada tahap berikutnya">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.6 19.1 4 20l.9-4.5a8 8 0 1 1 3.7 3.6Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 9.5c.2 2.2 1.8 3.8 4 4l.8-1.3 1.7.8c-.2 1.1-1.1 1.8-2.2 1.7-2.8-.2-5-2.4-5.2-5.2-.1-1.1.6-2 1.7-2.2l.8 1.7L9 9.5Z" />
                    </svg>
                    Pesan via WhatsApp
                </a>

                <div class="mt-8 divide-y divide-brand-sand border-y border-brand-sand">
                    <details class="group py-4" open>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-[10px] uppercase tracking-[0.22em] text-brand-espresso [&::-webkit-details-marker]:hidden">
                            Deskripsi Produk
                            <span class="text-brand-taupe transition group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 text-sm leading-7 text-brand-mocha">Detail bahan, potongan, dan perawatan produk akan tampil di sini setelah data produk tersedia.</p>
                    </details>
                    <details class="group py-4">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-[10px] uppercase tracking-[0.22em] text-brand-espresso [&::-webkit-details-marker]:hidden">
                            Pengiriman &amp; Retur
                            <span class="text-brand-taupe transition group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 text-sm leading-7 text-brand-mocha">Informasi pengiriman dan kebijakan retur akan ditambahkan pada tahap pengaturan toko.</p>
                    </details>
                </div>
            </div>
        </div>
    </section>
</x-layouts.frontend>