<x-layouts.admin title='Ubah Produk'>
    <div class='space-y-6'>
        <div>
            <p class='text-[9px] uppercase tracking-[0.26em] text-brand-mocha'>Katalog</p>
            <h2 class='mt-1 font-display text-3xl text-brand-espresso'>Ubah produk</h2>
            <p class='mt-2 text-sm text-brand-mocha'>{{ $product->name }}</p>
        </div>

        @include('admin.products._form', [
            'action' => route('admin.products.update', $product),
            'method' => 'PUT',
            'product' => $product,
            'submitLabel' => 'Perbarui produk',
        ])
    </div>
</x-layouts.admin>