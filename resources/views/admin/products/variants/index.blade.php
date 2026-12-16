<x-layouts.admin title='Varian Produk'>
    <div class='space-y-6'>
        <div class='flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between'>
            <div>
                <a href='{{ route('admin.products.index') }}' class='text-[9px] uppercase tracking-[0.26em] text-brand-mocha transition hover:text-brand-espresso'>&larr; Produk</a>
                <h2 class='mt-2 font-display text-3xl text-brand-espresso sm:text-4xl'>{{ $product->name }}</h2>
                <p class='mt-1 text-sm text-brand-mocha'>Harga dan stok dikelola per varian.</p>
            </div>

            <a href='{{ route('admin.products.variants.create', $product) }}' class='inline-flex shrink-0 items-center justify-center gap-3 self-start rounded-full bg-brand-espresso px-5 py-3 text-[9px] uppercase tracking-[0.18em] text-brand-cream transition hover:bg-brand-espresso/90 sm:self-auto'>
                Tambah varian
                <span aria-hidden='true'>&rarr;</span>
            </a>
        </div>

        @if (session('status'))
            <x-admin.alert>{{ session('status') }}</x-admin.alert>
        @endif

        @if (session('error'))
            <x-admin.alert variant='error'>{{ session('error') }}</x-admin.alert>
        @endif

        <section class='overflow-hidden rounded-[2rem] border border-brand-sand bg-brand-cream'>
            @if ($variants->isEmpty())
                <div class='flex min-h-56 flex-col items-center justify-center px-6 py-14 text-center'>
                    <p class='font-display text-2xl text-brand-espresso'>Belum ada varian.</p>
                    <p class='mt-2 max-w-md text-sm leading-6 text-brand-mocha'>Tambahkan minimal satu varian agar produk memiliki harga dan stok. Produk tanpa pilihan warna atau ukuran tetap memerlukan satu varian.</p>
                    <a href='{{ route('admin.products.variants.create', $product) }}' class='mt-6 inline-flex items-center gap-3 rounded-full border border-brand-sand px-5 py-3 text-[9px] uppercase tracking-[0.18em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>
                        Tambah varian
                        <span aria-hidden='true'>&rarr;</span>
                    </a>
                </div>
            @else
                <div class='overflow-x-auto'>
                    <table class='w-full min-w-[44rem] text-left text-sm'>
                        <thead class='border-b border-brand-sand text-[9px] uppercase tracking-[0.18em] text-brand-mocha'>
                            <tr>
                                <th scope='col' class='px-5 py-4 font-medium sm:px-6'>Warna</th>
                                <th scope='col' class='px-5 py-4 font-medium'>Ukuran</th>
                                <th scope='col' class='px-5 py-4 font-medium'>Kode varian</th>
                                <th scope='col' class='px-5 py-4 font-medium'>Harga</th>
                                <th scope='col' class='px-5 py-4 font-medium'>Stok</th>
                                <th scope='col' class='px-5 py-4 font-medium'>Status</th>
                                <th scope='col' class='px-5 py-4 text-right font-medium sm:px-6'>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class='divide-y divide-brand-sand'>
                            @foreach ($variants as $variant)
                                <tr>
                                    <td class='px-5 py-4 sm:px-6'>
                                        @if ($variant->color)
                                            <span class='inline-flex items-center gap-2 text-brand-espresso'>
                                                <span class='h-4 w-4 rounded-full border border-brand-sand' style='background-color: {{ $variant->color->hex_code ?: '#F3E4DC' }}'></span>
                                                {{ $variant->color->name }}
                                            </span>
                                        @else
                                            <span class='text-brand-mocha/60'>—</span>
                                        @endif
                                    </td>
                                    <td class='px-5 py-4 text-brand-mocha'>{{ $variant->size?->name ?? '—' }}</td>
                                    <td class='px-5 py-4 text-[10px] uppercase tracking-[0.1em] text-brand-mocha'>{{ $variant->sku ?: '—' }}</td>
                                    <td class='px-5 py-4 text-brand-espresso'>Rp {{ number_format($variant->price, 0, ',', '.') }}</td>
                                    <td class='px-5 py-4 text-brand-mocha'>{{ $variant->stock }}</td>
                                    <td class='px-5 py-4'>
                                        @if ($variant->is_active)
                                            <span class='inline-flex rounded-full border border-brand-sand px-3 py-1 text-[9px] uppercase tracking-[0.14em] text-brand-espresso'>Aktif</span>
                                        @else
                                            <span class='inline-flex rounded-full border border-brand-sand/70 px-3 py-1 text-[9px] uppercase tracking-[0.14em] text-brand-mocha/70'>Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class='px-5 py-4 sm:px-6'>
                                        <div class='flex items-center justify-end gap-2'>
                                            <a href='{{ route('admin.products.variants.edit', [$product, $variant]) }}' class='rounded-full border border-brand-sand px-3 py-2 text-[9px] uppercase tracking-[0.14em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>Ubah</a>
                                            <form method='POST' action='{{ route('admin.products.variants.destroy', [$product, $variant]) }}' onsubmit="return confirm('Hapus varian ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type='submit' class='rounded-full border border-brand-sand px-3 py-2 text-[9px] uppercase tracking-[0.14em] text-brand-mocha transition hover:border-red-300 hover:text-red-700'>Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class='border-t border-brand-sand px-5 py-4 sm:px-6'>
                    {{ $variants->links() }}
                </div>
            @endif
        </section>
    </div>
</x-layouts.admin>