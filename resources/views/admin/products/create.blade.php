<x-layouts.admin title='Tambah Produk'>
    <div class='space-y-6'>
        <div>

            <h2 class='font-display text-3xl text-brand-espresso'>Tambah produk</h2>
        </div>

        @include('admin.products._form', [
            'action' => route('admin.products.store'),
            'method' => 'POST',
            'product' => null,
            'submitLabel' => 'Simpan produk',
        ])
    </div>
</x-layouts.admin>