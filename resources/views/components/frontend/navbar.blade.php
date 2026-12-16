@props(['store' => null])

@php
    $storeName = $store?->store_name ?? 'Mafaza';
    $contactUrl = $store?->whatsapp_link_number
        ? 'https://wa.me/'.$store->whatsapp_link_number
        : route('home').'#kontak';
@endphp

<header class='sticky top-0 z-40 border-b border-brand-sand/70 bg-brand-cream/95 backdrop-blur'>
    <div class='mx-auto flex h-20 max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:h-24 lg:px-8'>
        <a href='{{ route('home') }}' class='group inline-flex min-w-0 items-baseline gap-2' aria-label='{{ $storeName }}, kembali ke beranda'>
            <span class='font-display text-3xl font-semibold uppercase tracking-[0.16em] text-brand-espresso transition group-hover:text-brand-taupe'>{{ $storeName }}</span>
            <span class='hidden text-[9px] uppercase tracking-[0.3em] text-brand-mocha sm:block'>Pakaian &amp; Tas</span>
        </a>

        <nav class='hidden items-center gap-8 lg:flex' aria-label='Navigasi utama'>
            <a href='{{ route('home') }}' @if (request()->routeIs('home')) aria-current='page' @endif @class(['text-[11px] uppercase tracking-[0.22em] transition', 'text-brand-espresso' => request()->routeIs('home'), 'text-brand-mocha hover:text-brand-espresso' => ! request()->routeIs('home')])>
                Beranda
            </a>
            <a href='{{ route('products.index') }}' @if (request()->routeIs('products.*')) aria-current='page' @endif @class(['text-[11px] uppercase tracking-[0.22em] transition', 'text-brand-espresso' => request()->routeIs('products.*'), 'text-brand-mocha hover:text-brand-espresso' => ! request()->routeIs('products.*')])>
                Katalog
            </a>
            <a href='{{ route('home') }}#kategori' class='text-[11px] uppercase tracking-[0.22em] text-brand-mocha transition hover:text-brand-espresso'>
                Kategori
            </a>
            <a href='{{ route('home') }}#kontak' class='text-[11px] uppercase tracking-[0.22em] text-brand-mocha transition hover:text-brand-espresso'>
                Kontak
            </a>
        </nav>

        <div class='flex items-center gap-3'>
            <a href='{{ $contactUrl }}' class='hidden items-center gap-2 rounded-full border border-brand-sand px-5 py-3 text-[10px] uppercase tracking-[0.2em] text-brand-espresso transition hover:border-brand-taupe hover:bg-brand-blush sm:inline-flex'>
                <svg class='h-4 w-4' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.7' aria-hidden='true'>
                    <path stroke-linecap='round' stroke-linejoin='round' d='M8.6 19.1 4 20l.9-4.5a8 8 0 1 1 3.7 3.6Z' />
                    <path stroke-linecap='round' stroke-linejoin='round' d='M9 9.5c.2 2.2 1.8 3.8 4 4l.8-1.3 1.7.8c-.2 1.1-1.1 1.8-2.2 1.7-2.8-.2-5-2.4-5.2-5.2-.1-1.1.6-2 1.7-2.2l.8 1.7L9 9.5Z' />
                </svg>
                Hubungi Kami
            </a>

            <details class='group relative lg:hidden'>
                <summary class='flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded-full border border-brand-sand text-brand-espresso transition hover:bg-brand-blush [&::-webkit-details-marker]:hidden'>
                    <span class='sr-only'>Buka menu</span>
                    <svg class='h-5 w-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.7' aria-hidden='true'>
                        <path stroke-linecap='round' d='M4 7h16M4 12h16M4 17h16' />
                    </svg>
                </summary>

                <div class='absolute right-0 top-14 w-64 rounded-3xl border border-brand-sand bg-brand-cream p-3 shadow-xl shadow-brand-espresso/10'>
                    <a href='{{ route('home') }}' class='block rounded-2xl px-4 py-3 text-xs uppercase tracking-[0.18em] text-brand-espresso transition hover:bg-brand-blush'>Beranda</a>
                    <a href='{{ route('products.index') }}' class='block rounded-2xl px-4 py-3 text-xs uppercase tracking-[0.18em] text-brand-espresso transition hover:bg-brand-blush'>Katalog</a>
                    <a href='{{ route('home') }}#kategori' class='block rounded-2xl px-4 py-3 text-xs uppercase tracking-[0.18em] text-brand-espresso transition hover:bg-brand-blush'>Kategori</a>
                    <a href='{{ $contactUrl }}' class='mt-2 block rounded-2xl bg-brand-espresso px-4 py-3 text-center text-[10px] uppercase tracking-[0.2em] text-brand-cream'>Hubungi Kami</a>
                </div>
            </details>
        </div>
    </div>
</header>