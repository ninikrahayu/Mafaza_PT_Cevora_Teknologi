<x-layouts.admin title='Tambah Warna'>
    <div class='space-y-6'>
        <div>
            <p class='text-[9px] uppercase tracking-[0.26em] text-brand-mocha'>Produk</p>
            <h2 class='mt-1 font-display text-3xl text-brand-espresso'>Tambah warna</h2>
        </div>

        @include('admin.colors._form', [
            'action' => route('admin.colors.store'),
            'method' => 'POST',
            'color' => null,
            'submitLabel' => 'Simpan warna',
        ])
    </div>
</x-layouts.admin>