@php
    $isEdit = isset($product) && $product !== null;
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

    @if ($categories->isEmpty())
        <x-admin.alert variant='error'>
            Belum ada kategori.
            <a href='{{ route('admin.categories.create') }}' class='underline underline-offset-2'>Tambahkan kategori</a>
            terlebih dahulu sebelum membuat produk.
        </x-admin.alert>
    @endif

    @if ($errors->any())
        <x-admin.alert variant='error'>Periksa kembali isian formulir.</x-admin.alert>
    @endif

    <div class='grid gap-6 xl:grid-cols-[minmax(0,1fr)_21rem]'>
        <section class='space-y-5 rounded-[2rem] border border-brand-sand bg-brand-cream p-5 sm:p-6'>
            <h3 class='font-display text-2xl text-brand-espresso'>Informasi produk</h3>

            <div>
                <label for='category_id' class='{{ $labelClass }}'>Kategori</label>
                <select id='category_id' name='category_id' required class='{{ $inputClass }}'>
                    <option value=''>Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value='{{ $category->id }}' @selected((string) old('category_id', $product?->category_id) === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class='{{ $errorClass }}'>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for='name' class='{{ $labelClass }}'>Nama produk</label>
                <input id='name' name='name' type='text' value='{{ old('name', $product?->name) }}' required maxlength='150' autofocus
                    class='{{ $inputClass }}'>
                @error('name')
                    <p class='{{ $errorClass }}'>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for='slug' class='{{ $labelClass }}'>Slug</label>
                <input id='slug' name='slug' type='text' value='{{ old('slug', $product?->slug) }}' maxlength='255'
                    class='{{ $inputClass }}'>
                <p class='{{ $hintClass }}'>Kosongkan untuk membuat slug otomatis dari nama.</p>
                @error('slug')
                    <p class='{{ $errorClass }}'>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for='short_description' class='{{ $labelClass }}'>Deskripsi singkat</label>
                <textarea id='short_description' name='short_description' rows='3' maxlength='500'
                    class='{{ $inputClass }}'>{{ old('short_description', $product?->short_description) }}</textarea>
                @error('short_description')
                    <p class='{{ $errorClass }}'>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for='description' class='{{ $labelClass }}'>Deskripsi</label>
                <textarea id='description' name='description' rows='8' maxlength='10000'
                    class='{{ $inputClass }}'>{{ old('description', $product?->description) }}</textarea>
                @error('description')
                    <p class='{{ $errorClass }}'>{{ $message }}</p>
                @enderror
            </div>
        </section>

        <aside class='space-y-6'>
            <section class='space-y-4 rounded-[2rem] border border-brand-sand bg-brand-cream p-5 sm:p-6'>
                <h3 class='font-display text-2xl text-brand-espresso'>Status</h3>

                <label class='flex items-center gap-3 rounded-2xl border border-brand-sand bg-brand-linen px-4 py-3 text-xs text-brand-espresso'>
                    <input type='hidden' name='is_active' value='0'>
                    <input type='checkbox' name='is_active' value='1' @checked(old('is_active', $product?->is_active ?? true)) class='h-4 w-4 rounded border-brand-sand accent-brand-espresso'>
                    Tampilkan produk di katalog
                </label>

                <label class='flex items-center gap-3 rounded-2xl border border-brand-sand bg-brand-linen px-4 py-3 text-xs text-brand-espresso'>
                    <input type='hidden' name='is_featured' value='0'>
                    <input type='checkbox' name='is_featured' value='1' @checked(old('is_featured', $product?->is_featured ?? false)) class='h-4 w-4 rounded border-brand-sand accent-brand-espresso'>
                    Tandai sebagai produk unggulan
                </label>
            </section>
        </aside>
    </div>

    <div class='flex flex-wrap items-center gap-3'>
        <button type='submit' class='inline-flex items-center gap-3 rounded-full bg-brand-espresso px-6 py-3.5 text-[9px] uppercase tracking-[0.18em] text-brand-cream transition hover:bg-brand-espresso/90'>
            {{ $submitLabel }}
            <span aria-hidden='true'>&rarr;</span>
        </button>

        <a href='{{ route('admin.products.index') }}' class='rounded-full border border-brand-sand px-6 py-3.5 text-[9px] uppercase tracking-[0.18em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>
            Batal
        </a>
    </div>
</form>