<x-layouts.admin title='Ubah Varian'>
    <div class='space-y-6'>
        <div>
            <a href='{{ route('admin.products.variants.index', $product) }}' class='text-[9px] uppercase tracking-[0.26em] text-brand-mocha transition hover:text-brand-espresso'>&larr; Varian</a>
            <h2 class='mt-2 font-display text-3xl text-brand-espresso'>Ubah varian</h2>
            <p class='mt-1 text-sm text-brand-mocha'>{{ $product->name }}</p>
        </div>

        @include('admin.products.variants._form', [
            'action' => route('admin.products.variants.update', [$product, $variant]),
            'method' => 'PUT',
            'variant' => $variant,
            'submitLabel' => 'Perbarui varian',
        ])
    </div>
</x-layouts.admin>