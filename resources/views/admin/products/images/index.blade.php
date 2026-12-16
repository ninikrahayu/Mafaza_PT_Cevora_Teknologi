<x-layouts.admin title='Foto Produk'>
    <div class='space-y-6'>
        <div>
            <a href='{{ route('admin.products.index') }}' class='text-[9px] uppercase tracking-[0.26em] text-brand-mocha transition hover:text-brand-espresso'>&larr; Produk</a>
            <h2 class='mt-2 font-display text-3xl text-brand-espresso sm:text-4xl'>{{ $product->name }}</h2>
            <p class='mt-1 text-sm text-brand-mocha'>Kelola foto, urutan, dan foto utama produk.</p>
        </div>

        @if (session('status'))
            <x-admin.alert>{{ session('status') }}</x-admin.alert>
        @endif

        @if (session('error'))
            <x-admin.alert variant='error'>{{ session('error') }}</x-admin.alert>
        @endif

        <section class='rounded-[2rem] border border-brand-sand bg-brand-cream p-5 sm:p-6'>
            <h3 class='font-display text-2xl text-brand-espresso'>Unggah foto</h3>

            <form method='POST' action='{{ route('admin.products.images.store', $product) }}' enctype='multipart/form-data' class='mt-4 flex flex-col gap-4 sm:flex-row sm:items-end'>
                @csrf

                <div class='flex-1'>
                    <label for='images' class='text-[9px] uppercase tracking-[0.22em] text-brand-espresso'>Pilih foto</label>
                    <input id='images' name='images[]' type='file' accept='image/jpeg,image/png,image/webp' multiple required
                        class='mt-2 block w-full text-xs text-brand-mocha file:mr-3 file:rounded-full file:border-0 file:bg-brand-espresso file:px-4 file:py-2 file:text-[9px] file:uppercase file:tracking-[0.14em] file:text-brand-cream'>
                    <p class='mt-2 text-[10px] leading-5 text-brand-mocha/80'>Bisa memilih beberapa foto sekaligus. JPG, PNG, atau WebP, maksimal 4 MB per foto.</p>
                    @error('images')
                        <p class='mt-2 text-xs text-red-700'>{{ $message }}</p>
                    @enderror
                    @error('images.*')
                        <p class='mt-2 text-xs text-red-700'>{{ $message }}</p>
                    @enderror
                </div>

                <button type='submit' class='inline-flex items-center justify-center gap-3 rounded-full bg-brand-espresso px-6 py-3.5 text-[9px] uppercase tracking-[0.18em] text-brand-cream transition hover:bg-brand-espresso/90'>
                    Unggah
                    <span aria-hidden='true'>&rarr;</span>
                </button>
            </form>
        </section>

        @if ($images->isEmpty())
            <section class='flex min-h-56 flex-col items-center justify-center rounded-[2rem] border border-brand-sand bg-brand-cream px-6 py-14 text-center'>
                <p class='font-display text-2xl text-brand-espresso'>Belum ada foto.</p>
                <p class='mt-2 max-w-md text-sm leading-6 text-brand-mocha'>Unggah foto produk melalui formulir di atas.</p>
            </section>
        @else
            <section class='grid gap-5 sm:grid-cols-2 xl:grid-cols-3'>
                @foreach ($images as $image)
                    <article class='rounded-3xl border border-brand-sand bg-brand-cream p-4'>
                        <div class='relative aspect-[3/4] overflow-hidden rounded-2xl bg-brand-linen'>
                            <img src='{{ $image->image_url }}' alt='{{ $image->alt_text ?: $product->name }}' class='h-full w-full object-cover' loading='lazy'>

                            @if ($image->is_primary)
                                <span class='absolute left-3 top-3 rounded-full bg-brand-espresso px-3 py-1 text-[8px] uppercase tracking-[0.14em] text-brand-cream'>Foto utama</span>
                            @endif
                        </div>

                        <form method='POST' action='{{ route('admin.products.images.update', [$product, $image]) }}' enctype='multipart/form-data' class='mt-4 space-y-3'>
                            @csrf
                            @method('PUT')

                            <div>
                                <label for='alt-{{ $image->id }}' class='text-[9px] uppercase tracking-[0.18em] text-brand-espresso'>Teks alternatif</label>
                                <input id='alt-{{ $image->id }}' name='alt_text' type='text' value='{{ old('alt_text', $image->alt_text) }}' maxlength='255'
                                    class='mt-1.5 w-full rounded-xl border border-brand-sand bg-brand-linen px-3 py-2.5 text-xs text-brand-espresso outline-none transition focus:border-brand-taupe focus:ring-2 focus:ring-brand-rose/20'>
                            </div>

                            <div class='grid grid-cols-2 gap-3'>
                                <div>
                                    <label for='sort-{{ $image->id }}' class='text-[9px] uppercase tracking-[0.18em] text-brand-espresso'>Urutan</label>
                                    <input id='sort-{{ $image->id }}' name='sort_order' type='number' min='0' max='9999' value='{{ old('sort_order', $image->sort_order) }}' required
                                        class='mt-1.5 w-full rounded-xl border border-brand-sand bg-brand-linen px-3 py-2.5 text-xs text-brand-espresso outline-none transition focus:border-brand-taupe focus:ring-2 focus:ring-brand-rose/20'>
                                </div>

                                <div>
                                    <label for='replace-{{ $image->id }}' class='text-[9px] uppercase tracking-[0.18em] text-brand-espresso'>Ganti foto</label>
                                    <input id='replace-{{ $image->id }}' name='image' type='file' accept='image/jpeg,image/png,image/webp'
                                        class='mt-1.5 block w-full text-[10px] text-brand-mocha file:mr-2 file:rounded-full file:border-0 file:bg-brand-blush file:px-3 file:py-1.5 file:text-[8px] file:uppercase file:tracking-[0.12em] file:text-brand-espresso'>
                                </div>
                            </div>

                            <label class='flex items-center gap-2 text-[10px] text-brand-mocha'>
                                <input type='hidden' name='is_primary' value='0'>
                                <input type='checkbox' name='is_primary' value='1' @checked($image->is_primary) class='h-4 w-4 rounded border-brand-sand accent-brand-espresso'>
                                Jadikan foto utama
                            </label>

                            <button type='submit' class='w-full rounded-full bg-brand-espresso px-4 py-2.5 text-[9px] uppercase tracking-[0.16em] text-brand-cream transition hover:bg-brand-espresso/90'>
                                Simpan perubahan
                            </button>
                        </form>

                        <form method='POST' action='{{ route('admin.products.images.destroy', [$product, $image]) }}' class='mt-2' onsubmit="return confirm('Hapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button type='submit' class='w-full rounded-full border border-brand-sand px-4 py-2.5 text-[9px] uppercase tracking-[0.16em] text-brand-mocha transition hover:border-red-300 hover:text-red-700'>
                                Hapus foto
                            </button>
                        </form>
                    </article>
                @endforeach
            </section>
        @endif
    </div>
</x-layouts.admin>