@props(['store' => null])

@php
    $storeName = $store?->store_name ?? 'Mafaza';
@endphp

<div class='bg-brand-espresso text-brand-cream'>
    <div class='mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2.5 sm:px-6 lg:px-8'>
        <p class='truncate text-[9px] uppercase tracking-[0.22em] sm:text-[10px]'>{{ $storeName }} &middot; Pakaian &amp; Tas</p>
        <p class='shrink-0 text-[9px] uppercase tracking-[0.18em] text-brand-cream/80 sm:text-[10px]'>Pemesanan melalui WhatsApp</p>
    </div>
</div>