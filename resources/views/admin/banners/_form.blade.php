@php
    $inputClass = 'mt-2 w-full rounded-2xl border border-brand-sand bg-brand-linen px-4 py-3 text-sm text-brand-espresso outline-none transition placeholder:text-brand-mocha/50 focus:border-brand-taupe focus:ring-2 focus:ring-brand-rose/20';
    $labelClass = 'text-[9px] uppercase tracking-[0.22em] text-brand-espresso';
    $errorClass = 'mt-2 text-xs text-red-700';
    $hintClass = 'mt-2 text-[10px] leading-5 text-brand-mocha/80';
@endphp

<form method='POST' action='{{ $action }}' enctype='multipart/form-data' class='space-y-6'>
    @csrf

    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <x-admin.alert variant='error'>Periksa kembali isian formulir.</x-admin.alert>
    @endif

    <div class='grid gap-6 xl:grid-cols-[minmax(0,1fr)_21rem]'>
        <section class='space-y-5 rounded-[2rem] border border-brand-sand bg-brand-cream p-5 sm:p-6'>
            <h3 class='font-display text-2xl text-brand-espresso'>Gambar dan teks</h3>

            <div>
                <label for='image' class='{{ $labelClass }}'>Gambar banner</label>

                @if ($banner?->image_url)
                    <div class='mt-3 overflow-hidden rounded-2xl border border-brand-sand bg-brand-linen'>
                        <img src='{{ $banner->image_url }}' alt='Gambar banner {{ $banner->title }}' class='h-48 w-full object-cover'>
                    </div>
                @endif

                <input id='image' name='image' type='file' accept='image/jpeg,image/png,image/webp'
                    class='mt-2 block w-full text-xs text-brand-mocha file:mr-3 file:rounded-full file:border-0 file:bg-brand-espresso file:px-4 file:py-2 file:text-[9px] file:uppercase file:tracking-[0.14em] file:text-brand-cream'>
                <p class='{{ $hintClass }}'>JPG, PNG, atau WebP, maksimal 4 MB.{{ $banner?->image_url ? ' Biarkan kosong untuk mempertahankan gambar saat ini.' : '' }}</p>
                @error('image')
                    <p class='{{ $errorClass }}'>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for='title' class='{{ $labelClass }}'>Judul</label>
                <input id='title' name='title' type='text' value='{{ old('title', $banner?->title) }}' maxlength='255'
                    class='{{ $inputClass }}'>
                @error('title')
                    <p class='{{ $errorClass }}'>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for='subtitle' class='{{ $labelClass }}'>Subjudul</label>
                <input id='subtitle' name='subtitle' type='text' value='{{ old('subtitle', $banner?->subtitle) }}' maxlength='255'
                    class='{{ $inputClass }}'>
                @error('subtitle')
                    <p class='{{ $errorClass }}'>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for='description' class='{{ $labelClass }}'>Deskripsi</label>
                <textarea id='description' name='description' rows='4' maxlength='2000'
                    class='{{ $inputClass }}'>{{ old('description', $banner?->description) }}</textarea>
                @error('description')
                    <p class='{{ $errorClass }}'>{{ $message }}</p>
                @enderror
            </div>
        </section>

        <aside class='space-y-6'>
            <section class='space-y-5 rounded-[2rem] border border-brand-sand bg-brand-cream p-5 sm:p-6'>
                <h3 class='font-display text-2xl text-brand-espresso'>Tombol</h3>

                <div>
                    <label for='button_text' class='{{ $labelClass }}'>Teks tombol</label>
                    <input id='button_text' name='button_text' type='text' value='{{ old('button_text', $banner?->button_text) }}' maxlength='100'
                        class='{{ $inputClass }}'>
                    @error('button_text')
                        <p class='{{ $errorClass }}'>{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for='button_link' class='{{ $labelClass }}'>Tautan tombol</label>
                    <input id='button_link' name='button_link' type='text' value='{{ old('button_link', $banner?->button_link) }}' maxlength='255' placeholder='/produk'
                        class='{{ $inputClass }}'>
                    @error('button_link')
                        <p class='{{ $errorClass }}'>{{ $message }}</p>
                    @enderror
                </div>
            </section>

            <section class='space-y-5 rounded-[2rem] border border-brand-sand bg-brand-cream p-5 sm:p-6'>
                <h3 class='font-display text-2xl text-brand-espresso'>Tampilan</h3>

                <div>
                    <label for='placement' class='{{ $labelClass }}'>Penempatan</label>
                    <select id='placement' name='placement' required class='{{ $inputClass }}'>
                        <option value='hero' @selected(old('placement', $banner?->placement ?? 'hero') === 'hero')>Banner utama</option>
                        <option value='promo' @selected(old('placement', $banner?->placement) === 'promo')>Banner promosi</option>
                    </select>
                    @error('placement')
                        <p class='{{ $errorClass }}'>{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for='sort_order' class='{{ $labelClass }}'>Urutan</label>
                    <input id='sort_order' name='sort_order' type='number' min='0' max='9999' value='{{ old('sort_order', $banner?->sort_order ?? 0) }}' required
                        class='{{ $inputClass }}'>
                    @error('sort_order')
                        <p class='{{ $errorClass }}'>{{ $message }}</p>
                    @enderror
                </div>

                <label class='flex items-center gap-3 rounded-2xl border border-brand-sand bg-brand-linen px-4 py-3 text-xs text-brand-espresso'>
                    <input type='hidden' name='is_active' value='0'>
                    <input type='checkbox' name='is_active' value='1' @checked(old('is_active', $banner?->is_active ?? true)) class='h-4 w-4 rounded border-brand-sand accent-brand-espresso'>
                    Tampilkan banner ini
                </label>
            </section>
        </aside>
    </div>

    <div class='flex flex-wrap items-center gap-3'>
        <button type='submit' class='inline-flex items-center gap-3 rounded-full bg-brand-espresso px-6 py-3.5 text-[9px] uppercase tracking-[0.18em] text-brand-cream transition hover:bg-brand-espresso/90'>
            {{ $submitLabel }}
            <span aria-hidden='true'>&rarr;</span>
        </button>

        <a href='{{ route('admin.banners.index') }}' class='rounded-full border border-brand-sand px-6 py-3.5 text-[9px] uppercase tracking-[0.18em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>
            Batal
        </a>
    </div>
</form>