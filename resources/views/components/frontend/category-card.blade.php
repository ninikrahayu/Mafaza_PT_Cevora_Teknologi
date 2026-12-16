@props([
    'name',
    'caption',
    'image',
    'alt',
    'href',
])

<a href='{{ $href }}' class='group block'>
    <div class='aspect-[3/4] overflow-hidden rounded-b-[1.25rem] rounded-t-full bg-brand-blush'>
        <img
            src='{{ asset($image) }}'
            alt='{{ $alt }}'
            loading='lazy'
            decoding='async'
            class='h-full w-full object-cover object-center transition duration-700 group-hover:scale-[1.04]'
        >
    </div>

    <div class='mt-4 flex items-start justify-between gap-3 px-1'>
        <div>
            <h3 class='font-display text-2xl font-medium leading-none text-brand-espresso'>{{ $name }}</h3>
            <p class='mt-2 text-xs leading-5 text-brand-mocha'>{{ $caption }}</p>
        </div>
        <span class='mt-1 text-brand-taupe transition group-hover:translate-x-1 group-hover:text-brand-espresso' aria-hidden='true'>&rarr;</span>
    </div>
</a>
