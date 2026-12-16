@props([
    'product',
    'badge' => null,
])

@php
    $imageUrl = $product->primary_image_url;
    $categoryName = $product->category?->name;
@endphp

<article class='group flex h-full flex-col'>
    <a href='{{ route('products.show', ['slug' => $product->slug]) }}' class='flex h-full flex-col'>
        <div class='relative overflow-hidden rounded-[1.75rem] border border-brand-sand/60 bg-brand-blush'>
            <x-ui.image-placeholder
                :src='$imageUrl'
                :alt='$product->name'
                :label='$product->name'
                image-class='object-cover object-center transition duration-700 group-hover:scale-[1.03]'
                class='aspect-[4/5] w-full'
            />

            @if ($badge)
                <span class='absolute left-3 top-3 rounded-full bg-brand-cream/90 px-3 py-1.5 text-[9px] uppercase tracking-[0.18em] text-brand-espresso backdrop-blur'>
                    {{ $badge }}
                </span>
            @endif

            @if (! $product->is_available)
                <span class='absolute right-3 top-3 rounded-full bg-brand-espresso/90 px-3 py-1.5 text-[9px] uppercase tracking-[0.18em] text-brand-cream backdrop-blur'>
                    Stok habis
                </span>
            @endif

            <span class='absolute inset-x-3 bottom-3 translate-y-3 rounded-full bg-brand-espresso/90 px-4 py-2.5 text-center text-[9px] uppercase tracking-[0.2em] text-brand-cream opacity-0 backdrop-blur transition duration-300 group-hover:translate-y-0 group-hover:opacity-100'>
                Lihat detail
            </span>
        </div>

        <div class='mt-4 flex flex-1 items-start justify-between gap-3'>
            <div class='min-w-0'>
                @if ($categoryName)
                    <p class='text-[10px] uppercase tracking-[0.22em] text-brand-mocha'>{{ $categoryName }}</p>
                @endif
                <h3 class='mt-1 font-display text-xl font-medium leading-tight text-brand-espresso'>{{ $product->name }}</h3>
            </div>
            <p class='shrink-0 pt-1 text-right text-[11px] font-medium leading-5 tracking-wide text-brand-mocha'>{{ $product->price_label }}</p>
        </div>
    </a>
</article>