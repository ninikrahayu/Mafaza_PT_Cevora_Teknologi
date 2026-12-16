@props([
    'src' => null,
    'alt' => 'Gambar produk',
    'label' => 'Gambar produk',
    'loading' => 'lazy',
    'fetchpriority' => null,
    'imageClass' => 'object-cover object-center',
])

<div {{ $attributes->class(['relative overflow-hidden bg-gradient-to-br from-brand-blush via-brand-sand to-brand-rose']) }}>
    @if ($src)
        <img
            src='{{ $src }}'
            alt='{{ $alt }}'
            loading='{{ $loading }}'
            @if ($fetchpriority) fetchpriority='{{ $fetchpriority }}' @endif
            decoding='async'
            class='h-full w-full {{ $imageClass }}'
        >
    @else
        <div class='absolute -left-10 -top-10 h-40 w-40 rounded-full bg-white/30 blur-2xl'></div>
        <div class='absolute -bottom-16 -right-8 h-48 w-48 rounded-full bg-brand-mocha/10 blur-2xl'></div>

        <div class='absolute inset-0 flex flex-col items-center justify-center gap-3 p-6 text-center'>
            <span class='flex h-11 w-11 items-center justify-center rounded-full border border-white/60 bg-white/35 text-brand-mocha backdrop-blur-sm'>
                <svg class='h-5 w-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' aria-hidden='true'>
                    <rect x='3.5' y='5' width='17' height='14' rx='2.5' />
                    <circle cx='9' cy='10' r='1.5' />
                    <path stroke-linecap='round' stroke-linejoin='round' d='m5 17 4.5-4.5 3 3 2.5-2.5L19 17' />
                </svg>
            </span>
            <span class='max-w-[12rem] text-[10px] uppercase tracking-[0.28em] text-brand-mocha'>{{ $label }}</span>
        </div>
    @endif
</div>
