<x-layouts.admin title='Ubah Ukuran'>
    <div class='space-y-6'>
        <div>

            <h2 class='font-display text-3xl text-brand-espresso'>Ubah ukuran</h2>
        </div>

        @include('admin.sizes._form', [
            'action' => route('admin.sizes.update', $size),
            'method' => 'PUT',
            'size' => $size,
            'submitLabel' => 'Perbarui ukuran',
        ])
    </div>
</x-layouts.admin>