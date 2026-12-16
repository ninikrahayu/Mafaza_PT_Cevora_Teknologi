<x-layouts.admin title='Ubah Warna'>
    <div class='space-y-6'>
        <div>

            <h2 class='font-display text-3xl text-brand-espresso'>Ubah warna</h2>
        </div>

        @include('admin.colors._form', [
            'action' => route('admin.colors.update', $color),
            'method' => 'PUT',
            'color' => $color,
            'submitLabel' => 'Perbarui warna',
        ])
    </div>
</x-layouts.admin>