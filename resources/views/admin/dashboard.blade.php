<x-layouts.admin title='Dashboard'>
    <div class='space-y-6'>
        <section class='relative overflow-hidden rounded-[2rem] bg-brand-espresso p-6 text-brand-cream sm:p-8'>
            <div class='pointer-events-none absolute -right-20 -top-20 h-56 w-56 rounded-full border border-white/10'></div>

            <div class='relative flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between'>
                <div>
                    <p class='text-[9px] uppercase tracking-[0.28em] text-brand-rose'>Ringkasan</p>
                    <h2 class='mt-3 font-display text-3xl font-medium leading-tight sm:text-4xl'>Dashboard katalog</h2>
                    <p class='mt-3 text-sm text-brand-cream/60'>{{ $store?->store_name ?? 'Mafaza' }}</p>
                </div>

                <a href='{{ route('home') }}' class='inline-flex shrink-0 items-center gap-3 self-start rounded-full bg-brand-cream px-5 py-3 text-[9px] uppercase tracking-[0.18em] text-brand-espresso transition hover:bg-brand-rose sm:self-auto'>
                    Lihat toko
                    <span aria-hidden='true'>&rarr;</span>
                </a>
            </div>
        </section>

        <section class='grid gap-4 sm:grid-cols-2 xl:grid-cols-4' aria-label='Ringkasan data'>
            @foreach ($stats as $stat)
                <article class='rounded-3xl border border-brand-sand bg-brand-cream p-5'>
                    <div class='flex items-start justify-between gap-3'>
                        <p class='text-[9px] uppercase tracking-[0.22em] text-brand-mocha'>{{ $stat['label'] }}</p>
                        <span class='h-2 w-2 rounded-full bg-brand-rose'></span>
                    </div>
                    <p class='mt-8 font-display text-5xl leading-none text-brand-espresso'>{{ number_format($stat['value'], 0, ',', '.') }}</p>
                    <p class='mt-3 text-[9px] uppercase tracking-[0.16em] text-brand-mocha/70'>{{ $stat['hint'] }}</p>
                </article>
            @endforeach
        </section>

        <div class='grid gap-6 xl:grid-cols-[1.4fr_1fr]'>
            <section class='rounded-[2rem] border border-brand-sand bg-brand-cream'>
                <div class='flex items-center justify-between gap-4 border-b border-brand-sand px-5 py-4 sm:px-6'>
                    <div>
                        <p class='text-[9px] uppercase tracking-[0.22em] text-brand-mocha'>Katalog</p>
                        <h2 class='mt-1 font-display text-2xl text-brand-espresso'>Produk terbaru</h2>
                    </div>
                </div>

                @if ($latestProducts->isEmpty())
                    <div class='flex min-h-56 flex-col items-center justify-center px-6 py-12 text-center'>
                        <p class='font-display text-2xl text-brand-espresso'>Belum ada produk.</p>
                        <p class='mt-2 max-w-sm text-sm leading-6 text-brand-mocha'>Produk akan tampil di sini setelah ditambahkan melalui CMS.</p>
                    </div>
                @else
                    <ul class='divide-y divide-brand-sand'>
                        @foreach ($latestProducts as $product)
                            <li class='flex items-center justify-between gap-4 px-5 py-4 sm:px-6'>
                                <div class='min-w-0'>
                                    <p class='truncate text-sm font-medium text-brand-espresso'>{{ $product->name }}</p>
                                    <p class='mt-1 text-[9px] uppercase tracking-[0.16em] text-brand-mocha'>
                                        {{ $product->category?->name ?? 'Tanpa kategori' }} &middot; {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </p>
                                </div>
                                <span class='shrink-0 text-[9px] uppercase tracking-[0.14em] text-brand-mocha/70'>{{ $product->created_at?->format('d M Y') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <div class='space-y-6'>
                <section class='rounded-[2rem] border border-brand-sand bg-brand-cream'>
                    <div class='border-b border-brand-sand px-5 py-4 sm:px-6'>
                        <p class='text-[9px] uppercase tracking-[0.22em] text-brand-mocha'>Stok</p>
                        <h2 class='mt-1 font-display text-2xl text-brand-espresso'>Stok rendah</h2>
                    </div>

                    @if ($lowStockVariants->isEmpty())
                        <p class='px-5 py-8 text-sm leading-6 text-brand-mocha sm:px-6'>Tidak ada varian aktif dengan stok 3 atau kurang.</p>
                    @else
                        <ul class='divide-y divide-brand-sand'>
                            @foreach ($lowStockVariants as $variant)
                                <li class='flex items-center justify-between gap-4 px-5 py-4 sm:px-6'>
                                    <div class='min-w-0'>
                                        <p class='truncate text-sm font-medium text-brand-espresso'>{{ $variant->product?->name ?? 'Produk' }}</p>
                                        <p class='mt-1 text-[9px] uppercase tracking-[0.16em] text-brand-mocha'>
                                            {{ collect([$variant->color?->name, $variant->size?->name])->filter()->join(' / ') ?: 'Varian default' }}
                                        </p>
                                    </div>
                                    <span class='shrink-0 rounded-full border border-brand-sand px-3 py-1.5 text-[9px] uppercase tracking-[0.14em] text-brand-mocha'>{{ $variant->stock }} stok</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                <section class='rounded-[2rem] border border-brand-sand bg-brand-cream p-5 sm:p-6'>
                    <p class='text-[9px] uppercase tracking-[0.22em] text-brand-mocha'>Informasi toko</p>
                    <h2 class='mt-1 font-display text-2xl text-brand-espresso'>{{ $store?->store_name ?? 'Mafaza' }}</h2>

                    <dl class='mt-5 space-y-3 text-sm'>
                        <div class='flex items-start justify-between gap-4'>
                            <dt class='text-brand-mocha'>WhatsApp</dt>
                            <dd class='text-right text-brand-espresso'>{{ $store?->whatsapp_number ?: 'Belum diatur' }}</dd>
                        </div>
                        <div class='flex items-start justify-between gap-4'>
                            <dt class='text-brand-mocha'>Email</dt>
                            <dd class='text-right text-brand-espresso'>{{ $store?->email ?: 'Belum diatur' }}</dd>
                        </div>
                        <div class='flex items-start justify-between gap-4'>
                            <dt class='text-brand-mocha'>Alamat</dt>
                            <dd class='text-right text-brand-espresso'>{{ $store?->address ?: 'Belum diatur' }}</dd>
                        </div>
                    </dl>
                </section>
            </div>
        </div>
    </div>
</x-layouts.admin>