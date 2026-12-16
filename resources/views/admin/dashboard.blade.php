<x-layouts.admin title="Dashboard">
    @php
        $stats = [
            ['label' => 'Kategori', 'value' => '0', 'hint' => 'Menunggu modul kategori'],
            ['label' => 'Produk', 'value' => '0', 'hint' => 'Menunggu modul produk'],
            ['label' => 'Varian', 'value' => '0', 'hint' => 'Menunggu modul varian'],
            ['label' => 'Banner', 'value' => '0', 'hint' => 'Menunggu modul banner'],
        ];

        $quickActions = ['Tambah produk', 'Tambah kategori', 'Atur banner', 'Pengaturan toko'];
    @endphp

    <div class="space-y-6">
        <section class="relative overflow-hidden rounded-[2rem] bg-brand-espresso p-6 text-brand-cream sm:p-8">
            <div class="pointer-events-none absolute -right-20 -top-20 h-56 w-56 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-24 right-24 h-56 w-56 rounded-full bg-brand-rose/20 blur-3xl"></div>

            <div class="relative flex flex-col gap-8 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[9px] uppercase tracking-[0.28em] text-brand-rose">Ringkasan toko</p>
                    <h2 class="mt-3 max-w-lg font-display text-3xl font-medium leading-tight sm:text-4xl">Selamat datang di studio.</h2>
                    <p class="mt-3 max-w-xl text-sm leading-7 text-brand-cream/60">Fondasi CMS sudah siap. Data ringkasan akan terisi setelah modul katalog dan pengaturan toko dibuat.</p>
                </div>

                <a href="{{ route('home') }}" class="inline-flex shrink-0 items-center gap-3 self-start rounded-full bg-brand-cream px-5 py-3 text-[9px] uppercase tracking-[0.18em] text-brand-espresso transition hover:bg-brand-rose sm:self-auto">
                    Buka toko
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </section>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan data">
            @foreach ($stats as $stat)
                <article class="rounded-3xl border border-brand-sand bg-brand-cream p-5">
                    <div class="flex items-start justify-between gap-3">
                        <p class="text-[9px] uppercase tracking-[0.22em] text-brand-mocha">{{ $stat['label'] }}</p>
                        <span class="h-2 w-2 rounded-full bg-brand-rose"></span>
                    </div>
                    <p class="mt-8 font-display text-5xl leading-none text-brand-espresso">{{ $stat['value'] }}</p>
                    <p class="mt-3 text-[9px] uppercase tracking-[0.16em] text-brand-mocha/70">{{ $stat['hint'] }}</p>
                </article>
            @endforeach
        </section>

        <div class="grid gap-6 xl:grid-cols-[1.4fr_1fr]">
            <section class="rounded-[2rem] border border-brand-sand bg-brand-cream">
                <div class="flex items-center justify-between gap-4 border-b border-brand-sand px-5 py-4 sm:px-6">
                    <div>
                        <p class="text-[9px] uppercase tracking-[0.22em] text-brand-mocha">Katalog</p>
                        <h2 class="mt-1 font-display text-2xl text-brand-espresso">Produk terbaru</h2>
                    </div>
                    <span class="rounded-full border border-brand-sand px-3 py-1.5 text-[8px] uppercase tracking-[0.16em] text-brand-mocha/60">Segera</span>
                </div>

                <div class="flex min-h-64 flex-col items-center justify-center px-6 py-12 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full border border-brand-sand bg-brand-linen text-brand-taupe">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7.5h16M6.5 4h11A2.5 2.5 0 0 1 20 6.5v11a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 17.5v-11A2.5 2.5 0 0 1 6.5 4Z" />
                            <path stroke-linecap="round" d="M8 12h8M8 16h5" />
                        </svg>
                    </span>
                    <p class="mt-5 font-display text-2xl text-brand-espresso">Belum ada produk.</p>
                    <p class="mt-2 max-w-sm text-sm leading-6 text-brand-mocha">Daftar produk akan tampil di sini setelah tabel dan modul manajemen produk dibuat.</p>
                </div>
            </section>

            <section class="rounded-[2rem] border border-brand-sand bg-brand-cream p-5 sm:p-6">
                <p class="text-[9px] uppercase tracking-[0.22em] text-brand-mocha">Navigasi cepat</p>
                <h2 class="mt-1 font-display text-2xl text-brand-espresso">Aksi berikutnya</h2>

                <div class="mt-6 space-y-2">
                    @foreach ($quickActions as $action)
                        <span class="flex cursor-not-allowed items-center justify-between gap-3 rounded-2xl border border-brand-sand/70 bg-brand-linen px-4 py-3 text-[10px] uppercase tracking-[0.16em] text-brand-mocha/55" title="Tersedia pada tahap berikutnya" aria-disabled="true">
                            {{ $action }}
                            <span aria-hidden="true">+</span>
                        </span>
                    @endforeach
                </div>

                <div class="mt-6 rounded-2xl bg-brand-blush p-4">
                    <p class="text-[9px] uppercase tracking-[0.2em] text-brand-mocha">Catatan</p>
                    <p class="mt-2 text-xs leading-6 text-brand-espresso/75">Autentikasi admin dan data ringkasan akan diaktifkan pada tahap pengembangan berikutnya.</p>
                </div>
            </section>
        </div>
    </div>
</x-layouts.admin>