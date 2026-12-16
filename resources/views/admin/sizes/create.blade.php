<x-layouts.admin title='Tambah Ukuran'>
    <div class='space-y-6'>
        <div>
            <p class='text-[9px] uppercase tracking-[0.26em] text-brand-mocha'>Produk</p>
            <h2 class='mt-1 font-display text-3xl text-brand-espresso'>Tambah ukuran</h2>
        </div>

        @include('admin.sizes._form', [
            'action' => route('admin.sizes.store'),
            'method' => 'POST',
            'size' => null,
            'submitLabel' => 'Simpan ukuran',
        ])
    </div>
</x-layouts.admin>