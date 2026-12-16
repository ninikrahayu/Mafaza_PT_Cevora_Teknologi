@php
    $inputClass = 'mt-2 w-full rounded-2xl border border-brand-sand bg-brand-linen px-4 py-3 text-sm text-brand-espresso outline-none transition placeholder:text-brand-mocha/50 focus:border-brand-taupe focus:ring-2 focus:ring-brand-rose/20';
    $labelClass = 'text-[9px] uppercase tracking-[0.22em] text-brand-espresso';
    $errorClass = 'mt-2 text-xs text-red-700';
@endphp

<form method='POST' action='{{ $action }}' class='space-y-6'>
    @csrf

    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <x-admin.alert variant='error'>Periksa kembali isian formulir.</x-admin.alert>
    @endif

    <section class='max-w-xl space-y-5 rounded-[2rem] border border-brand-sand bg-brand-cream p-5 sm:p-6'>
        <div>
            <label for='name' class='{{ $labelClass }}'>Nama ukuran</label>
            <input id='name' name='name' type='text' value='{{ old('name', $size?->name) }}' required maxlength='50' autofocus
                class='{{ $inputClass }}'>
            @error('name')
                <p class='{{ $errorClass }}'>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for='sort_order' class='{{ $labelClass }}'>Urutan</label>
            <input id='sort_order' name='sort_order' type='number' min='0' max='9999' value='{{ old('sort_order', $size?->sort_order ?? 0) }}' required
                class='{{ $inputClass }}'>
            @error('sort_order')
                <p class='{{ $errorClass }}'>{{ $message }}</p>
            @enderror
        </div>
    </section>

    <div class='flex flex-wrap items-center gap-3'>
        <button type='submit' class='inline-flex items-center gap-3 rounded-full bg-brand-espresso px-6 py-3.5 text-[9px] uppercase tracking-[0.18em] text-brand-cream transition hover:bg-brand-espresso/90'>
            {{ $submitLabel }}
            <span aria-hidden='true'>&rarr;</span>
        </button>

        <a href='{{ route('admin.sizes.index') }}' class='rounded-full border border-brand-sand px-6 py-3.5 text-[9px] uppercase tracking-[0.18em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>
            Batal
        </a>
    </div>
</form>