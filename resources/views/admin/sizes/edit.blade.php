<x-layouts.admin title='Ubah Ukuran'>
    <div class='space-y-6'>
        <div>
            <p class='text-[9px] uppercase tracking-[0.26em] text-brand-mocha'>Produk</p>
            <h2 class='mt-1 font-display text-3xl text-brand-espresso'>Ubah ukuran</h2>
        </div>

        @include('admin.sizes._form', [
            'action' => route('admin.sizes.update', $size),
            'method' => 'PUT',
            'size' => $size,
            'submitLabel' => 'Perbarui ukuran',
        ])
    </div>
</x-layouts.admin>