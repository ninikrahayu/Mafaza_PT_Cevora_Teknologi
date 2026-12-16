<x-layouts.admin title='Tambah Banner'>
    <div class='space-y-6'>
        <div>
            <a href='{{ route('admin.banners.index') }}' class='text-[9px] uppercase tracking-[0.26em] text-brand-mocha transition hover:text-brand-espresso'>&larr; Banner</a>
            <h2 class='mt-2 font-display text-3xl text-brand-espresso'>Tambah banner</h2>
        </div>

        @include('admin.banners._form', [
            'action' => route('admin.banners.store'),
            'method' => 'POST',
            'banner' => null,
            'submitLabel' => 'Simpan banner',
        ])
    </div>
</x-layouts.admin>