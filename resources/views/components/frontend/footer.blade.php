<footer id="kontak" class="border-t border-brand-sand bg-brand-cream">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 py-16 sm:px-6 lg:grid-cols-[1.4fr_1fr_1fr_1.2fr] lg:px-8 lg:py-20">
        <div>
            <a href="{{ route('home') }}" class="inline-flex items-baseline gap-2">
                <span class="font-display text-3xl font-semibold tracking-[0.16em] text-brand-espresso">MAFAZA</span>
                <span class="text-[9px] uppercase tracking-[0.3em] text-brand-mocha">Studio</span>
            </a>
            <p class="mt-5 max-w-sm text-sm leading-7 text-brand-mocha">
                Fashion yang lembut, terkurasi, dan dibuat untuk menemani hari-hari Anda. Temukan potongan favorit, lalu pesan langsung melalui WhatsApp.
            </p>
            <div class="mt-6 flex items-center gap-5 text-[10px] uppercase tracking-[0.2em] text-brand-mocha">
                <a href="#" class="transition hover:text-brand-espresso">Instagram</a>
                <a href="#" class="transition hover:text-brand-espresso">TikTok</a>
                <a href="#" class="transition hover:text-brand-espresso">Facebook</a>
            </div>
        </div>

        <div>
            <p class="text-[10px] uppercase tracking-[0.26em] text-brand-espresso">Jelajahi</p>
            <div class="mt-5 flex flex-col gap-3 text-sm text-brand-mocha">
                <a href="{{ route('home') }}" class="transition hover:text-brand-espresso">Beranda</a>
                <a href="{{ route('products.index') }}" class="transition hover:text-brand-espresso">Katalog</a>
                <a href="{{ route('home') }}#kategori" class="transition hover:text-brand-espresso">Kategori</a>
                <a href="{{ route('home') }}#keunggulan" class="transition hover:text-brand-espresso">Tentang Kami</a>
            </div>
        </div>

        <div>
            <p class="text-[10px] uppercase tracking-[0.26em] text-brand-espresso">Layanan</p>
            <div class="mt-5 flex flex-col gap-3 text-sm text-brand-mocha">
                <span>Panduan ukuran</span>
                <span>Perawatan produk</span>
                <span>Pengiriman &amp; retur</span>
                <a href="{{ route('admin.login') }}" class="transition hover:text-brand-espresso">Login admin</a>
            </div>
        </div>

        <div>
            <p class="text-[10px] uppercase tracking-[0.26em] text-brand-espresso">Hubungi Kami</p>
            <div class="mt-5 space-y-4 text-sm leading-6 text-brand-mocha">
                <p>
                    <span class="block text-[9px] uppercase tracking-[0.2em] text-brand-taupe">WhatsApp</span>
                    +62 800 0000 0000
                </p>
                <p>
                    <span class="block text-[9px] uppercase tracking-[0.2em] text-brand-taupe">Email</span>
                    hello@mafaza.example
                </p>
                <p>
                    <span class="block text-[9px] uppercase tracking-[0.2em] text-brand-taupe">Lokasi</span>
                    Indonesia
                </p>
                <p>
                    <span class="block text-[9px] uppercase tracking-[0.2em] text-brand-taupe">Jam Operasional</span>
                    Senin–Sabtu, 09.00–18.00 WIB
                </p>
            </div>
        </div>
    </div>

    <div class="border-t border-brand-sand">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-6 text-[10px] uppercase tracking-[0.18em] text-brand-mocha sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <p>&copy; {{ date('Y') }} Mafaza. Semua hak dilindungi.</p>
            <p>Dirancang dengan sentuhan hangat untuk gaya sehari-hari.</p>
        </div>
    </div>
</footer>