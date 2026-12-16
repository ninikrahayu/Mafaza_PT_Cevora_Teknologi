<x-layouts.admin title='Produk'>
    <div class='space-y-6'>
        <div class='flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between'>
            <div>
                <p class='text-[9px] uppercase tracking-[0.26em] text-brand-mocha'>Katalog</p>
                <h2 class='mt-1 font-display text-3xl text-brand-espresso sm:text-4xl'>Produk</h2>
            </div>

            <a href='{{ route('admin.products.create') }}' class='inline-flex shrink-0 items-center justify-center gap-3 self-start rounded-full bg-brand-espresso px-5 py-3 text-[9px] uppercase tracking-[0.18em] text-brand-cream transition hover:bg-brand-espresso/90 sm:self-auto'>
                Tambah produk
                <span aria-hidden='true'>&rarr;</span>
            </a>
        </div>

        @if (session('status'))
            <x-admin.alert>{{ session('status') }}</x-admin.alert>
        @endif

        @if (session('error'))
            <x-admin.alert variant='error'>{{ session('error') }}</x-admin.alert>
        @endif

        <form method='GET' action='{{ route('admin.products.index') }}' class='flex flex-col gap-3 sm:flex-row sm:items-center'>
            <div class='relative flex-1'>
                <label for='q' class='sr-only'>Cari produk</label>
                <input id='q' name='q' type='search' value='{{ $search }}' placeholder='Cari nama atau slug produk'
                    class='w-full rounded-full border border-brand-sand bg-brand-cream px-5 py-3.5 text-sm text-brand-espresso outline-none transition placeholder:text-brand-mocha/50 focus:border-brand-taupe focus:ring-2 focus:ring-brand-rose/20'>
            </div>

            <button type='submit' class='rounded-full bg-brand-espresso px-6 py-3.5 text-[9px] uppercase tracking-[0.18em] text-brand-cream transition hover:bg-brand-espresso/90'>
                Cari
            </button>

            @if ($search !== '')
                <a href='{{ route('admin.products.index') }}' class='rounded-full border border-brand-sand px-6 py-3.5 text-center text-[9px] uppercase tracking-[0.18em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>
                    Hapus pencarian
                </a>
            @endif
        </form>

        <section class='overflow-hidden rounded-[2rem] border border-brand-sand bg-brand-cream'>
            @if ($products->isEmpty())
                <div class='flex min-h-64 flex-col items-center justify-center px-6 py-16 text-center'>
                    @if ($search !== '')
                        <p class='font-display text-2xl text-brand-espresso'>Produk tidak ditemukan.</p>
                        <p class='mt-2 max-w-sm text-sm leading-6 text-brand-mocha'>Tidak ada produk yang cocok dengan pencarian "{{ $search }}".</p>
                        <a href='{{ route('admin.products.index') }}' class='mt-6 inline-flex items-center gap-3 rounded-full border border-brand-sand px-5 py-3 text-[9px] uppercase tracking-[0.18em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>
                            Hapus pencarian
                        </a>
                    @else
                        <p class='font-display text-2xl text-brand-espresso'>Belum ada produk.</p>
                        <p class='mt-2 max-w-sm text-sm leading-6 text-brand-mocha'>Tambahkan produk pertama untuk mulai mengelola katalog.</p>
                        <a href='{{ route('admin.products.create') }}' class='mt-6 inline-flex items-center gap-3 rounded-full border border-brand-sand px-5 py-3 text-[9px] uppercase tracking-[0.18em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>
                            Tambah produk
                            <span aria-hidden='true'>&rarr;</span>
                        </a>
                    @endif
                </div>
            @else
                <div class='overflow-x-auto'>
                    <table class='w-full min-w-[48rem] text-left text-sm'>
                        <thead class='border-b border-brand-sand text-[9px] uppercase tracking-[0.18em] text-brand-mocha'>
                            <tr>
                                <th scope='col' class='px-5 py-4 font-medium sm:px-6'>Produk</th>
                                <th scope='col' class='px-5 py-4 font-medium'>Kategori</th>
                                <th scope='col' class='px-5 py-4 font-medium'>Varian</th>
                                <th scope='col' class='px-5 py-4 font-medium'>Status</th>
                                <th scope='col' class='px-5 py-4 font-medium'>Diperbarui</th>
                                <th scope='col' class='px-5 py-4 text-right font-medium sm:px-6'>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class='divide-y divide-brand-sand'>
                            @foreach ($products as $product)
                                <tr class='align-middle'>
                                    <td class='px-5 py-4 sm:px-6'>
                                        <p class='font-medium text-brand-espresso'>{{ $product->name }}</p>
                                        <p class='mt-1 text-[10px] text-brand-mocha'>/{{ $product->slug }}</p>
                                    </td>
                                    <td class='px-5 py-4 text-brand-mocha'>{{ $product->category?->name ?? 'Tanpa kategori' }}</td>
                                    <td class='px-5 py-4 text-brand-mocha'>{{ $product->variants_count }}</td>
                                    <td class='px-5 py-4'>
                                        <div class='flex flex-wrap items-center gap-2'>
                                            @if ($product->is_active)
                                                <span class='inline-flex rounded-full border border-brand-sand px-3 py-1 text-[9px] uppercase tracking-[0.14em] text-brand-espresso'>Aktif</span>
                                            @else
                                                <span class='inline-flex rounded-full border border-brand-sand/70 px-3 py-1 text-[9px] uppercase tracking-[0.14em] text-brand-mocha/70'>Nonaktif</span>
                                            @endif

                                            @if ($product->is_featured)
                                                <span class='inline-flex rounded-full bg-brand-blush px-3 py-1 text-[9px] uppercase tracking-[0.14em] text-brand-espresso'>Unggulan</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class='px-5 py-4 text-[10px] uppercase tracking-[0.12em] text-brand-mocha/80'>{{ $product->updated_at?->format('d M Y') }}</td>
                                    <td class='px-5 py-4 sm:px-6'>
                                        <div class='flex items-center justify-end gap-2'>
                                            <a href='{{ route('admin.products.images.index', $product) }}' class='rounded-full border border-brand-sand px-3 py-2 text-[9px] uppercase tracking-[0.14em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>Foto</a>
                                            <a href='{{ route('admin.products.variants.index', $product) }}' class='rounded-full border border-brand-sand px-3 py-2 text-[9px] uppercase tracking-[0.14em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>Varian</a>
                                            <a href='{{ route('admin.products.edit', $product) }}' class='rounded-full border border-brand-sand px-3 py-2 text-[9px] uppercase tracking-[0.14em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>Ubah</a>
                                            <form method='POST' action='{{ route('admin.products.destroy', $product) }}' onsubmit="return confirm('Hapus produk ini beserta varian dan fotonya?')">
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
                    {{ $products->links() }}
                </div>
            @endif
        </section>
    </div>
</x-layouts.admin>