@php
    $productName = $product['name'];
    $productDescription = $product['short_description'];
    $priceLabel = 'Rp '.number_format($product['price'], 0, ',', '.');
    $contactUrl = route('home').'#kontak';
@endphp

<x-layouts.frontend :title='$productName' :description='$productDescription'>
    <section class='mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12'>
        <nav class='flex flex-wrap items-center gap-2 text-[9px] uppercase tracking-[0.22em] text-brand-mocha' aria-label='Breadcrumb'>
            <a href='{{ route('home') }}' class='transition hover:text-brand-espresso'>Beranda</a>
            <span aria-hidden='true'>/</span>
            <a href='{{ route('products.index') }}' class='transition hover:text-brand-espresso'>Katalog</a>
            <span aria-hidden='true'>/</span>
            <span class='text-brand-espresso'>{{ $productName }}</span>
        </nav>

        <div class='mt-8 grid gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-16'>
            <div class='min-w-0'>
                <div class='overflow-hidden rounded-[2rem] border border-brand-sand/60 bg-brand-blush'>
                    <img
                        src='{{ asset($product['image']) }}'
                        alt='{{ $product['alt'] }}'
                        decoding='async'
                        class='aspect-[4/5] w-full object-cover object-center'
                    >
                </div>
                <p class='mt-4 text-[9px] uppercase tracking-[0.18em] text-brand-taupe'>Foto contoh dari aset katalog Mafaza</p>
            </div>

            <div class='min-w-0 lg:py-4'>
                <p class='text-[10px] uppercase tracking-[0.28em] text-brand-mocha'>Katalog / {{ $product['category'] }}</p>
                <h1 class='mt-4 font-display text-4xl font-medium leading-tight text-brand-espresso sm:text-5xl'>{{ $productName }}</h1>
                <p class='mt-4 text-lg tracking-wide text-brand-mocha'>{{ $priceLabel }}</p>

                <p class='mt-6 max-w-lg text-sm leading-7 text-brand-mocha'>{{ $product['short_description'] }}</p>

                <div class='mt-8 border-t border-brand-sand pt-7'>
                    <p class='text-[10px] uppercase tracking-[0.24em] text-brand-espresso'>Warna</p>
                    <div class='mt-3 flex flex-wrap gap-2'>
                        @foreach ($product['colors'] as $color)
                            <span class='rounded-full border border-brand-sand bg-brand-cream px-4 py-2 text-[10px] text-brand-mocha'>{{ $color }}</span>
                        @endforeach
                    </div>
                </div>

                <div class='mt-6'>
                    <p class='text-[10px] uppercase tracking-[0.24em] text-brand-espresso'>Ukuran</p>
                    <div class='mt-3 flex flex-wrap gap-2'>
                        @forelse ($product['sizes'] as $size)
                            <span class='flex h-10 min-w-10 items-center justify-center rounded-full border border-brand-sand bg-brand-cream px-3 text-[10px] text-brand-mocha'>{{ $size }}</span>
                        @empty
                            <p class='text-sm leading-6 text-brand-mocha'>Tidak ada pilihan ukuran untuk kategori tas.</p>
                        @endforelse
                    </div>
                </div>

                <a href='{{ $contactUrl }}' class='mt-8 flex w-full items-center justify-center gap-3 rounded-full bg-brand-espresso px-6 py-4 text-[10px] uppercase tracking-[0.22em] text-brand-cream transition hover:bg-brand-mocha'>
                    <svg class='h-4 w-4' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.7' aria-hidden='true'>
                        <path stroke-linecap='round' stroke-linejoin='round' d='M8.6 19.1 4 20l.9-4.5a8 8 0 1 1 3.7 3.6Z' />
                        <path stroke-linecap='round' stroke-linejoin='round' d='M9 9.5c.2 2.2 1.8 3.8 4 4l.8-1.3 1.7.8c-.2 1.1-1.1 1.8-2.2 1.7-2.8-.2-5-2.4-5.2-5.2-.1-1.1.6-2 1.7-2.2l.8 1.7L9 9.5Z' />
                    </svg>
                    Tanya via WhatsApp
                </a>
                <p class='mt-3 text-center text-[9px] uppercase tracking-[0.18em] text-brand-taupe'>Integrasi WhatsApp aktif pada tahap berikutnya</p>

                <div class='mt-8 divide-y divide-brand-sand border-y border-brand-sand'>
                    <details class='group py-4' open>
                        <summary class='flex cursor-pointer list-none items-center justify-between gap-4 text-[10px] uppercase tracking-[0.22em] text-brand-espresso [&::-webkit-details-marker]:hidden'>
                            Deskripsi Produk
                            <span class='text-brand-taupe transition group-open:rotate-45' aria-hidden='true'>+</span>
                        </summary>
                        <p class='mt-3 text-sm leading-7 text-brand-mocha'>{{ $product['description'] }}</p>
                    </details>
                    <details class='group py-4'>
                        <summary class='flex cursor-pointer list-none items-center justify-between gap-4 text-[10px] uppercase tracking-[0.22em] text-brand-espresso [&::-webkit-details-marker]:hidden'>
                            Catatan Katalog
                            <span class='text-brand-taupe transition group-open:rotate-45' aria-hidden='true'>+</span>
                        </summary>
                        <p class='mt-3 text-sm leading-7 text-brand-mocha'>Data pada halaman ini masih berupa data contoh. Harga, ketersediaan, dan varian akan dihubungkan ke database pada tahap berikutnya.</p>
                    </details>
                </div>
            </div>
        </div>
    </section>
</x-layouts.frontend>
