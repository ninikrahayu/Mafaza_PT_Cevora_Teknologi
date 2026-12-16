<x-layouts.admin title='Ukuran'>
    <div class='space-y-6'>
        <div class='flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between'>
            <div>
                <p class='text-[9px] uppercase tracking-[0.26em] text-brand-mocha'>Produk</p>
                <h2 class='mt-1 font-display text-3xl text-brand-espresso sm:text-4xl'>Ukuran</h2>
            </div>

            <a href='{{ route('admin.sizes.create') }}' class='inline-flex shrink-0 items-center justify-center gap-3 self-start rounded-full bg-brand-espresso px-5 py-3 text-[9px] uppercase tracking-[0.18em] text-brand-cream transition hover:bg-brand-espresso/90 sm:self-auto'>
                Tambah ukuran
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
            @if ($sizes->isEmpty())
                <div class='flex min-h-56 flex-col items-center justify-center px-6 py-14 text-center'>
                    <p class='font-display text-2xl text-brand-espresso'>Belum ada ukuran.</p>
                    <a href='{{ route('admin.sizes.create') }}' class='mt-6 inline-flex items-center gap-3 rounded-full border border-brand-sand px-5 py-3 text-[9px] uppercase tracking-[0.18em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>
                        Tambah ukuran
                        <span aria-hidden='true'>&rarr;</span>
                    </a>
                </div>
            @else
                <div class='overflow-x-auto'>
                    <table class='w-full min-w-[32rem] text-left text-sm'>
                        <thead class='border-b border-brand-sand text-[9px] uppercase tracking-[0.18em] text-brand-mocha'>
                            <tr>
                                <th scope='col' class='px-5 py-4 font-medium sm:px-6'>Ukuran</th>
                                <th scope='col' class='px-5 py-4 font-medium'>Urutan</th>
                                <th scope='col' class='px-5 py-4 font-medium'>Dipakai</th>
                                <th scope='col' class='px-5 py-4 text-right font-medium sm:px-6'>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class='divide-y divide-brand-sand'>
                            @foreach ($sizes as $size)
                                <tr>
                                    <td class='px-5 py-4 font-medium text-brand-espresso sm:px-6'>{{ $size->name }}</td>
                                    <td class='px-5 py-4 text-brand-mocha'>{{ $size->sort_order }}</td>
                                    <td class='px-5 py-4 text-brand-mocha'>{{ $size->variants_count }} varian</td>
                                    <td class='px-5 py-4 sm:px-6'>
                                        <div class='flex items-center justify-end gap-2'>
                                            <a href='{{ route('admin.sizes.edit', $size) }}' class='rounded-full border border-brand-sand px-3 py-2 text-[9px] uppercase tracking-[0.14em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>Ubah</a>
                                            <form method='POST' action='{{ route('admin.sizes.destroy', $size) }}' onsubmit="return confirm('Hapus ukuran ini?')">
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
                    {{ $sizes->links() }}
                </div>
            @endif
        </section>
    </div>
</x-layouts.admin>