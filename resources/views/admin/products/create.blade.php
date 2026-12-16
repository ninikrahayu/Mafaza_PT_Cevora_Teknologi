<x-layouts.admin title='Tambah Produk'>
    <div class='space-y-6'>
        <div>
            <p class='text-[9px] uppercase tracking-[0.26em] text-brand-mocha'>Katalog</p>
            <h2 class='mt-1 font-display text-3xl text-brand-espresso'>Tambah produk</h2>
        </div>

        @include('admin.products._form', [
            'action' => route('admin.products.store'),
            'method' => 'POST',
            'product' => null,
            'submitLabel' => 'Simpan produk',
        ])
    </div>
</x-layouts.admin>