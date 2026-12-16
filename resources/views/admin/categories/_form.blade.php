@php
    $isEdit = isset($category) && $category !== null;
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
            <h3 class='font-display text-2xl text-brand-espresso'>Informasi kategori</h3>

            <div>
                <label for='name' class='{{ $labelClass }}'>Nama kategori</label>
                <input id='name' name='name' type='text' value='{{ old('name', $category?->name) }}' required maxlength='150' autofocus
                    class='{{ $inputClass }}'>
                @error('name')
                    <p class='{{ $errorClass }}'>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for='slug' class='{{ $labelClass }}'>Slug</label>
                <input id='slug' name='slug' type='text' value='{{ old('slug', $category?->slug) }}' maxlength='255'
                    class='{{ $inputClass }}'>
                <p class='{{ $hintClass }}'>Kosongkan untuk membuat slug otomatis dari nama.</p>
                @error('slug')
                    <p class='{{ $errorClass }}'>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for='description' class='{{ $labelClass }}'>Deskripsi</label>
                <textarea id='description' name='description' rows='5' maxlength='2000'
                    class='{{ $inputClass }}'>{{ old('description', $category?->description) }}</textarea>
                @error('description')
                    <p class='{{ $errorClass }}'>{{ $message }}</p>
                @enderror
            </div>
        </section>

        <aside class='space-y-6'>
            <section class='space-y-4 rounded-[2rem] border border-brand-sand bg-brand-cream p-5 sm:p-6'>
                <h3 class='font-display text-2xl text-brand-espresso'>Gambar</h3>

                @if ($category?->image_url)
                    <div class='overflow-hidden rounded-2xl border border-brand-sand bg-brand-linen'>
                        <img src='{{ $category->image_url }}' alt='Foto kategori {{ $category->name }}' class='h-40 w-full object-cover'>
                    </div>

                    <label class='flex items-center gap-2 text-[10px] text-brand-mocha'>
                        <input type='checkbox' name='remove_image' value='1' @checked(old('remove_image')) class='h-4 w-4 rounded border-brand-sand accent-brand-espresso'>
                        Hapus gambar saat ini
                    </label>
                @endif

                <div>
                    <label for='image' class='{{ $labelClass }}'>Unggah gambar</label>
                    <input id='image' name='image' type='file' accept='image/jpeg,image/png,image/webp'
                        class='mt-2 block w-full text-xs text-brand-mocha file:mr-3 file:rounded-full file:border-0 file:bg-brand-espresso file:px-4 file:py-2 file:text-[9px] file:uppercase file:tracking-[0.14em] file:text-brand-cream'>
                    <p class='{{ $hintClass }}'>JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                    @error('image')
                        <p class='{{ $errorClass }}'>{{ $message }}</p>
                    @enderror
                </div>
            </section>

            <section class='space-y-5 rounded-[2rem] border border-brand-sand bg-brand-cream p-5 sm:p-6'>
                <h3 class='font-display text-2xl text-brand-espresso'>Tampilan</h3>

                <div>
                    <label for='sort_order' class='{{ $labelClass }}'>Urutan tampil</label>
                    <input id='sort_order' name='sort_order' type='number' min='0' max='9999' value='{{ old('sort_order', $category?->sort_order ?? 0) }}' required
                        class='{{ $inputClass }}'>
                    @error('sort_order')
                        <p class='{{ $errorClass }}'>{{ $message }}</p>
                    @enderror
                </div>

                <label class='flex items-center gap-3 rounded-2xl border border-brand-sand bg-brand-linen px-4 py-3 text-xs text-brand-espresso'>
                    <input type='hidden' name='is_active' value='0'>
                    <input type='checkbox' name='is_active' value='1' @checked(old('is_active', $category?->is_active ?? true)) class='h-4 w-4 rounded border-brand-sand accent-brand-espresso'>
                    Tampilkan kategori di katalog
                </label>
            </section>
        </aside>
    </div>

    <div class='flex flex-wrap items-center gap-3'>
        <button type='submit' class='inline-flex items-center gap-3 rounded-full bg-brand-espresso px-6 py-3.5 text-[9px] uppercase tracking-[0.18em] text-brand-cream transition hover:bg-brand-espresso/90'>
            {{ $submitLabel }}
            <span aria-hidden='true'>&rarr;</span>
        </button>

        <a href='{{ route('admin.categories.index') }}' class='rounded-full border border-brand-sand px-6 py-3.5 text-[9px] uppercase tracking-[0.18em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>
            Batal
        </a>
    </div>
</form>