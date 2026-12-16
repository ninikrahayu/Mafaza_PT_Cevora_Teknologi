@props([
    'category',
    'href',
])

<a href='{{ $href }}' class='group block'>
    <div class='aspect-[3/4] overflow-hidden rounded-b-[1.25rem] rounded-t-full bg-brand-blush'>
        @if ($category->image_url)
            <img
                src='{{ $category->image_url }}'
                alt='{{ $category->name }}'
                loading='lazy'
                decoding='async'
                class='h-full w-full object-cover object-center transition duration-700 group-hover:scale-[1.04]'
            >
        @else
            <div class='flex h-full items-center justify-center p-6 text-center'>
                <span class='font-display text-xl leading-tight text-brand-mocha'>{{ $category->name }}</span>
            </div>
        @endif
    </div>

    <div class='mt-4 flex items-start justify-between gap-3 px-1'>
        <h3 class='font-display text-2xl font-medium leading-none text-brand-espresso'>{{ $category->name }}</h3>
        <span class='mt-1 text-brand-taupe transition group-hover:translate-x-1 group-hover:text-brand-espresso' aria-hidden='true'>&rarr;</span>
    </div>
</a>