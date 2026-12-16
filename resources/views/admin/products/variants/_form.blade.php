@php
    $inputClass = 'mt-2 w-full rounded-2xl border border-brand-sand bg-brand-linen px-4 py-3 text-sm text-brand-espresso outline-none transition placeholder:text-brand-mocha/50 focus:border-brand-taupe focus:ring-2 focus:ring-brand-rose/20';
    $labelClass = 'text-[9px] uppercase tracking-[0.22em] text-brand-espresso';
    $errorClass = 'mt-2 text-xs text-red-700';
    $hintClass = 'mt-2 text-[10px] leading-5 text-brand-mocha/80';
@endphp

<form method='POST' action='{{ $action }}' class='space-y-6'>
    @csrf

    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <x-admin.alert variant='error'>Periksa kembali isian formulir.</x-admin.alert>
    @endif

    <div class='grid gap-6 xl:grid-cols-[minmax(0,1fr)_21rem]'>
        <section class='space-y-5 rounded-[2rem] border border-brand-sand bg-brand-cream p-5 sm:p-6'>
            <h3 class='font-display text-2xl text-brand-espresso'>Pilihan varian</h3>

            <div class='grid gap-5 sm:grid-cols-2'>
                <div>
                    <label for='color_id' class='{{ $labelClass }}'>Warna</label>
                    <select id='color_id' name='color_id' class='{{ $inputClass }}'>
                        <option value=''>Tanpa warna</option>
                        @foreach ($colors as $color)
                            <option value='{{ $color->id }}' @selected((string) old('color_id', $variant?->color_id) === (string) $color->id)>{{ $color->name }}</option>
                        @endforeach
                    </select>
                    @if ($colors->isEmpty())
                        <p class='{{ $hintClass }}'>Belum ada warna. <a href='{{ route('admin.colors.create') }}' class='underline underline-offset-2'>Tambahkan warna</a>.</p>
                    @endif
                    @error('color_id')
                        <p class='{{ $errorClass }}'>{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for='size_id' class='{{ $labelClass }}'>Ukuran</label>
                    <select id='size_id' name='size_id' class='{{ $inputClass }}'>
                        <option value=''>Tanpa ukuran</option>
                        @foreach ($sizes as $size)
                            <option value='{{ $size->id }}' @selected((string) old('size_id', $variant?->size_id) === (string) $size->id)>{{ $size->name }}</option>
                        @endforeach
                    </select>
                    @if ($sizes->isEmpty())
                        <p class='{{ $hintClass }}'>Belum ada ukuran. <a href='{{ route('admin.sizes.create') }}' class='underline underline-offset-2'>Tambahkan ukuran</a>.</p>
                    @endif
                    @error('size_id')
                        <p class='{{ $errorClass }}'>{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <p class='{{ $hintClass }}'>Warna dan ukuran bersifat opsional. Kosongkan keduanya untuk varian default.</p>

            <div>
                <label for='sku' class='{{ $labelClass }}'>Kode varian</label>
                <input id='sku' name='sku' type='text' value='{{ old('sku', $variant?->sku) }}' maxlength='100'
                    class='{{ $inputClass }}'>
                @error('sku')
                    <p class='{{ $errorClass }}'>{{ $message }}</p>
                @enderror
            </div>
        </section>

        <aside class='space-y-6'>
            <section class='space-y-5 rounded-[2rem] border border-brand-sand bg-brand-cream p-5 sm:p-6'>
                <h3 class='font-display text-2xl text-brand-espresso'>Harga dan stok</h3>

                <div>
                    <label for='price' class='{{ $labelClass }}'>Harga</label>
                    <input id='price' name='price' type='number' min='0' step='1' value='{{ old('price', $variant?->price) }}' required
                        class='{{ $inputClass }}'>
                    @error('price')
                        <p class='{{ $errorClass }}'>{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for='stock' class='{{ $labelClass }}'>Stok</label>
                    <input id='stock' name='stock' type='number' min='0' step='1' value='{{ old('stock', $variant?->stock ?? 0) }}' required
                        class='{{ $inputClass }}'>
                    @error('stock')
                        <p class='{{ $errorClass }}'>{{ $message }}</p>
                    @enderror
                </div>

                <label class='flex items-center gap-3 rounded-2xl border border-brand-sand bg-brand-linen px-4 py-3 text-xs text-brand-espresso'>
                    <input type='hidden' name='is_active' value='0'>
                    <input type='checkbox' name='is_active' value='1' @checked(old('is_active', $variant?->is_active ?? true)) class='h-4 w-4 rounded border-brand-sand accent-brand-espresso'>
                    Tampilkan varian ini
                </label>
            </section>
        </aside>
    </div>

    <div class='flex flex-wrap items-center gap-3'>
        <button type='submit' class='inline-flex items-center gap-3 rounded-full bg-brand-espresso px-6 py-3.5 text-[9px] uppercase tracking-[0.18em] text-brand-cream transition hover:bg-brand-espresso/90'>
            {{ $submitLabel }}
            <span aria-hidden='true'>&rarr;</span>
        </button>

        <a href='{{ route('admin.products.variants.index', $product) }}' class='rounded-full border border-brand-sand px-6 py-3.5 text-[9px] uppercase tracking-[0.18em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>
            Batal
        </a>
    </div>
</form>