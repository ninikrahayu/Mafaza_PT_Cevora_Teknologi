<x-layouts.admin title='Ubah Kategori'>
    <div class='space-y-6'>
        <div>

            <h2 class='font-display text-3xl text-brand-espresso'>Ubah kategori</h2>
            <p class='mt-2 text-sm text-brand-mocha'>{{ $category->name }}</p>
        </div>

        @include('admin.categories._form', [
            'action' => route('admin.categories.update', $category),
            'method' => 'PUT',
            'category' => $category,
            'submitLabel' => 'Perbarui kategori',
        ])
    </div>
</x-layouts.admin>