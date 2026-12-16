<x-layouts.admin title='Tambah Kategori'>
    <div class='space-y-6'>
        <div>

            <h2 class='font-display text-3xl text-brand-espresso'>Tambah kategori</h2>
        </div>

        @include('admin.categories._form', [
            'action' => route('admin.categories.store'),
            'method' => 'POST',
            'category' => null,
            'submitLabel' => 'Simpan kategori',
        ])
    </div>
</x-layouts.admin>