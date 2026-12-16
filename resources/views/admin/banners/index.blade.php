<x-layouts.admin title='Banner'>
    <div class='space-y-6'>
        <div class='flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between'>
            <div>
                <p class='text-[9px] uppercase tracking-[0.26em] text-brand-mocha'>Tampilan toko</p>
                <h2 class='mt-1 font-display text-3xl text-brand-espresso sm:text-4xl'>Banner</h2>
            </div>

            <a href='{{ route('admin.banners.create') }}' class='inline-flex shrink-0 items-center justify-center gap-3 self-start rounded-full bg-brand-espresso px-5 py-3 text-[9px] uppercase tracking-[0.18em] text-brand-cream transition hover:bg-brand-espresso/90 sm:self-auto'>
                Tambah banner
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
            @if ($banners->isEmpty())
                <div class='flex min-h-56 flex-col items-center justify-center px-6 py-14 text-center'>
                    <p class='font-display text-2xl text-brand-espresso'>Belum ada banner.</p>
                    <a href='{{ route('admin.banners.create') }}' class='mt-6 inline-flex items-center gap-3 rounded-full border border-brand-sand px-5 py-3 text-[9px] uppercase tracking-[0.18em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>
                        Tambah banner
                        <span aria-hidden='true'>&rarr;</span>
                    </a>
                </div>
            @else
                <div class='overflow-x-auto'>
                    <table class='w-full min-w-[44rem] text-left text-sm'>
                        <thead class='border-b border-brand-sand text-[9px] uppercase tracking-[0.18em] text-brand-mocha'>
                            <tr>
                                <th scope='col' class='px-5 py-4 font-medium sm:px-6'>Banner</th>
                                <th scope='col' class='px-5 py-4 font-medium'>Penempatan</th>
                                <th scope='col' class='px-5 py-4 font-medium'>Urutan</th>
                                <th scope='col' class='px-5 py-4 font-medium'>Status</th>
                                <th scope='col' class='px-5 py-4 text-right font-medium sm:px-6'>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class='divide-y divide-brand-sand'>
                            @foreach ($banners as $banner)
                                <tr>
                                    <td class='px-5 py-4 sm:px-6'>
                                        <div class='flex items-center gap-3'>
                                            <div class='h-14 w-20 shrink-0 overflow-hidden rounded-xl bg-brand-linen'>
                                                @if ($banner->image_url)
                                                    <img src='{{ $banner->image_url }}' alt='' class='h-full w-full object-cover' loading='lazy'>
                                                @endif
                                            </div>
                                            <div class='min-w-0'>
                                                <p class='truncate font-medium text-brand-espresso'>{{ $banner->title ?: 'Tanpa judul' }}</p>
                                                <p class='mt-1 truncate text-[10px] text-brand-mocha'>{{ $banner->button_text ?: 'Tanpa tombol' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class='px-5 py-4 text-brand-mocha'>{{ $banner->placement_label }}</td>
                                    <td class='px-5 py-4 text-brand-mocha'>{{ $banner->sort_order }}</td>
                                    <td class='px-5 py-4'>
                                        @if ($banner->is_active)
                                            <span class='inline-flex rounded-full border border-brand-sand px-3 py-1 text-[9px] uppercase tracking-[0.14em] text-brand-espresso'>Aktif</span>
                                        @else
                                            <span class='inline-flex rounded-full border border-brand-sand/70 px-3 py-1 text-[9px] uppercase tracking-[0.14em] text-brand-mocha/70'>Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class='px-5 py-4 sm:px-6'>
                                        <div class='flex items-center justify-end gap-2'>
                                            <a href='{{ route('admin.banners.edit', $banner) }}' class='rounded-full border border-brand-sand px-3 py-2 text-[9px] uppercase tracking-[0.14em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>Ubah</a>
                                            <form method='POST' action='{{ route('admin.banners.destroy', $banner) }}' onsubmit="return confirm('Hapus banner ini?')">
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
                    {{ $banners->links() }}
                </div>
            @endif
        </section>
    </div>
</x-layouts.admin>