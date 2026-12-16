<x-layouts.admin title='Ubah Warna'>
    <div class='space-y-6'>
        <div>
            <p class='text-[9px] uppercase tracking-[0.26em] text-brand-mocha'>Produk</p>
            <h2 class='mt-1 font-display text-3xl text-brand-espresso'>Ubah warna</h2>
        </div>

        @include('admin.colors._form', [
            'action' => route('admin.colors.update', $color),
            'method' => 'PUT',
            'color' => $color,
            'submitLabel' => 'Perbarui warna',
        ])
    </div>
</x-layouts.admin>