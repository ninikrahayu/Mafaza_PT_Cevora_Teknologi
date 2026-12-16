<x-layouts.admin title='Tambah Kategori'>
    <div class='space-y-6'>
        <div>
            <p class='text-[9px] uppercase tracking-[0.26em] text-brand-mocha'>Katalog</p>
            <h2 class='mt-1 font-display text-3xl text-brand-espresso'>Tambah kategori</h2>
        </div>

        @include('admin.categories._form', [
            'action' => route('admin.categories.store'),
            'method' => 'POST',
            'category' => null,
            'submitLabel' => 'Simpan kategori',
        ])
    </div>
</x-layouts.admin>