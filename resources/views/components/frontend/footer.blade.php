@php
    $store = config('catalog.store');
@endphp

<footer id='kontak' class='border-t border-brand-sand bg-brand-cream'>
    <div class='mx-auto grid max-w-7xl gap-12 px-4 py-16 sm:px-6 lg:grid-cols-[1.4fr_1fr_1fr_1.2fr] lg:px-8 lg:py-20'>
        <div>
            <a href='{{ route('home') }}' class='inline-flex items-baseline gap-2'>
                <span class='font-display text-3xl font-semibold tracking-[0.16em] text-brand-espresso'>MAFAZA</span>
                <span class='text-[9px] uppercase tracking-[0.3em] text-brand-mocha'>Studio</span>
            </a>
            <p class='mt-5 max-w-sm text-sm leading-7 text-brand-mocha'>
                {{ $store['description'] }}
            </p>
            <p class='mt-5 text-[10px] uppercase tracking-[0.2em] text-brand-taupe'>Media sosial belum tersedia</p>
        </div>

        <div>
            <p class='text-[10px] uppercase tracking-[0.26em] text-brand-espresso'>Jelajahi</p>
            <div class='mt-5 flex flex-col gap-3 text-sm text-brand-mocha'>
                <a href='{{ route('home') }}' class='transition hover:text-brand-espresso'>Beranda</a>
                <a href='{{ route('products.index') }}' class='transition hover:text-brand-espresso'>Katalog</a>
                <a href='{{ route('home') }}#kategori' class='transition hover:text-brand-espresso'>Kategori</a>
                <a href='{{ route('home') }}#keunggulan' class='transition hover:text-brand-espresso'>Keunggulan</a>
            </div>
        </div>

        <div>
            <p class='text-[10px] uppercase tracking-[0.26em] text-brand-espresso'>Layanan</p>
            <div class='mt-5 flex flex-col gap-3 text-sm text-brand-mocha'>
                <span>Pakaian &amp; tas</span>
                <span>Varian warna &amp; ukuran</span>
                <span>Pemesanan via WhatsApp</span>
                <a href='{{ route('admin.login') }}' class='transition hover:text-brand-espresso'>Login admin</a>
            </div>
        </div>

        <div>
            <p class='text-[10px] uppercase tracking-[0.26em] text-brand-espresso'>Hubungi Kami</p>
            <div class='mt-5 space-y-4 text-sm leading-6 text-brand-mocha'>
                <p>
                    <span class='block text-[9px] uppercase tracking-[0.2em] text-brand-taupe'>WhatsApp</span>
                    {{ $store['whatsapp_number'] ?? 'Belum tersedia' }}
                </p>
                <p>
                    <span class='block text-[9px] uppercase tracking-[0.2em] text-brand-taupe'>Email</span>
                    {{ $store['email'] ?? 'Belum tersedia' }}
                </p>
                <p>
                    <span class='block text-[9px] uppercase tracking-[0.2em] text-brand-taupe'>Lokasi</span>
                    {{ $store['address'] ?? 'Belum tersedia' }}
                </p>
                <p>
                    <span class='block text-[9px] uppercase tracking-[0.2em] text-brand-taupe'>Jam Operasional</span>
                    {{ $store['operating_hours'] ?? 'Belum tersedia' }}
                </p>
                <p class='text-xs italic leading-5 text-brand-taupe'>{{ $store['contact_note'] }}</p>
            </div>
        </div>
    </div>

    <div class='border-t border-brand-sand'>
        <div class='mx-auto flex max-w-7xl flex-col gap-3 px-4 py-6 text-[10px] uppercase tracking-[0.18em] text-brand-mocha sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8'>
            <p>&copy; {{ date('Y') }} Mafaza. Semua hak dilindungi.</p>
            <p>Dirancang dengan sentuhan hangat untuk gaya sehari-hari.</p>
        </div>
    </div>
</footer>
