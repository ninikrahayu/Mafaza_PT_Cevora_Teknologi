<x-layouts.admin title='Ubah Banner'>
    <div class='space-y-6'>
        <div>
            <a href='{{ route('admin.banners.index') }}' class='text-[9px] uppercase tracking-[0.26em] text-brand-mocha transition hover:text-brand-espresso'>&larr; Banner</a>
            <h2 class='mt-2 font-display text-3xl text-brand-espresso'>Ubah banner</h2>
        </div>

        @include('admin.banners._form', [
            'action' => route('admin.banners.update', $banner),
            'method' => 'PUT',
            'banner' => $banner,
            'submitLabel' => 'Perbarui banner',
        ])
    </div>
</x-layouts.admin>