<x-layouts.admin title='Tambah Warna'>
    <div class='space-y-6'>
        <div>

            <h2 class='font-display text-3xl text-brand-espresso'>Tambah warna</h2>
        </div>

        @include('admin.colors._form', [
            'action' => route('admin.colors.store'),
            'method' => 'POST',
            'color' => null,
            'submitLabel' => 'Simpan warna',
        ])
    </div>
</x-layouts.admin>