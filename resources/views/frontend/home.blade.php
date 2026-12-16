@php
    $storeName = $store?->store_name ?? 'Mafaza';
    $storeDescription = $store?->store_description;
    $catalogUrl = route('products.index');
    $heroTitle = $hero?->title ?: $storeName;
    $heroEyebrow = $hero?->subtitle;
    $heroDescription = $hero?->description ?: $storeDescription;
    $heroImage = $hero?->image_url;
    $heroImageAlt = $hero?->title ?: $storeName;
    $heroButtonText = $hero?->button_text ?: 'Lihat Katalog';
    $isExternalLink = fn (string $link): bool => str_starts_with($link, 'http://') || str_starts_with($link, 'https://');
    $heroButtonUrl = $hero?->button_link
        ? ($isExternalLink($hero->button_link) ? $hero->button_link : url($hero->button_link))
        : $catalogUrl;

    $promoImage = $promo?->image_url;
    $promoTitle = $promo?->title;
    $promoDescription = $promo?->description;
    $promoButtonText = $promo?->button_text;
    $promoButtonUrl = $promo?->button_link
        ? ($isExternalLink($promo->button_link) ? $promo->button_link : url($promo->button_link))
        : null;
    $promoHasText = filled($promoTitle) || filled($promoDescription) || (filled($promoButtonText) && filled($promoButtonUrl));
    $promoHasImage = filled($promoImage);
@endphp

<x-layouts.frontend title='Beranda' :store='$store'>
    <section class='relative overflow-hidden border-b border-brand-sand/60 bg-brand-cream'>
        <div class='pointer-events-none absolute -left-24 top-20 h-64 w-64 rounded-full bg-brand-rose/15 blur-3xl'></div>
        <div class='pointer-events-none absolute -right-20 bottom-0 h-72 w-72 rounded-full bg-brand-blush blur-3xl'></div>

        <div class='relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-14 sm:px-6 lg:grid-cols-[0.88fr_1.12fr] lg:px-8 lg:py-20'>
            <div class='min-w-0'>
                @if ($heroEyebrow)
                    <p class='flex items-center gap-3 text-[10px] font-medium uppercase tracking-[0.28em] text-brand-mocha'>
                        <span class='h-px w-8 shrink-0 bg-brand-taupe'></span>
                        {{ $heroEyebrow }}
                    </p>
                @endif

                <h1 class='mt-6 max-w-xl text-balance font-display text-5xl font-medium leading-[0.95] tracking-tight text-brand-espresso sm:text-6xl lg:text-7xl'>
                    {{ $heroTitle }}
                </h1>

                @if ($heroDescription)
                    <p class='mt-6 max-w-lg text-sm leading-7 text-brand-mocha sm:text-base'>
                        {{ $heroDescription }}
                    </p>
                @endif

                <div class='mt-8 flex flex-wrap items-center gap-3'>
                    <a href='{{ $heroButtonUrl }}' class='inline-flex items-center gap-3 rounded-full bg-brand-espresso px-6 py-3.5 text-[10px] uppercase tracking-[0.2em] text-brand-cream transition hover:bg-brand-mocha'>
                        {{ $heroButtonText }}
                        <span aria-hidden='true'>&rarr;</span>
                    </a>
                    @if ($categories->isNotEmpty())
                        <a href='#kategori' class='inline-flex items-center gap-3 rounded-full border border-brand-sand px-6 py-3.5 text-[10px] uppercase tracking-[0.2em] text-brand-espresso transition hover:border-brand-taupe hover:bg-brand-blush'>
                            Kategori
                        </a>
                    @endif
                </div>
            </div>

            <figure class='min-w-0'>
                <div class='relative mx-auto max-w-xl lg:max-w-none'>
                    <div class='absolute -left-5 top-10 hidden h-32 w-32 rounded-full border border-brand-taupe/40 sm:block'></div>
                    <div class='relative overflow-hidden rounded-[2rem] border border-brand-cream bg-brand-blush lg:rounded-[2.5rem]'>
                        @if ($heroImage)
                            <img
                                src='{{ $heroImage }}'
                                alt='{{ $heroImageAlt }}'
                                fetchpriority='high'
                                decoding='async'
                                class='aspect-[4/3] w-full object-cover object-center sm:aspect-[3/2]'
                            >
                        @else
                            <div class='flex aspect-[4/3] w-full items-center justify-center bg-brand-blush p-8 text-center sm:aspect-[3/2]'>
                                <span class='font-display text-4xl font-medium text-brand-mocha'>{{ $storeName }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </figure>
        </div>
    </section>

    @if ($categories->isNotEmpty())
        <section id='kategori' class='mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20'>
            <div class='flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between'>
                <h2 class='max-w-xl font-display text-4xl font-medium leading-tight text-brand-espresso sm:text-5xl'>Kategori Produk</h2>
                <a href='{{ $catalogUrl }}' class='inline-flex items-center gap-2 text-[10px] uppercase tracking-[0.2em] text-brand-mocha transition hover:text-brand-espresso'>
                    Semua produk
                    <span aria-hidden='true'>&rarr;</span>
                </a>
            </div>

            <div class='mt-10 grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-3 xl:grid-cols-6'>
                @foreach ($categories as $category)
                    <x-frontend.category-card
                        :category='$category'
                        :href="route('products.index', ['category' => $category->slug])"
                    />
                @endforeach
            </div>
        </section>
    @endif

    @if ($featuredProducts->isNotEmpty())
        <section id='produk-unggulan' class='border-y border-brand-sand/60 bg-brand-cream'>
            <div class='mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20'>
                <div class='flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between'>
                    <h2 class='max-w-xl font-display text-4xl font-medium leading-tight text-brand-espresso sm:text-5xl'>Produk Unggulan</h2>
                    <a href='{{ $catalogUrl }}' class='inline-flex items-center gap-2 text-[10px] uppercase tracking-[0.2em] text-brand-mocha transition hover:text-brand-espresso'>
                        Semua produk
                        <span aria-hidden='true'>&rarr;</span>
                    </a>
                </div>

                <div class='mt-10 grid gap-x-5 gap-y-10 sm:grid-cols-2 lg:grid-cols-4'>
                    @foreach ($featuredProducts as $product)
                        <x-frontend.product-card :product='$product' />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($promo)
        <section class='mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20'>
            @if ($promoHasText)
                <div class='grid overflow-hidden rounded-[2rem] border border-brand-sand bg-brand-blush lg:rounded-[2.5rem] {{ $promoHasImage ? 'lg:grid-cols-[0.95fr_1.05fr]' : '' }}'>
                    <div class='flex min-w-0 flex-col justify-center px-6 py-10 sm:px-10 lg:px-14 lg:py-16'>
                        @if ($promoTitle)
                            <h2 class='max-w-lg font-display text-4xl font-medium leading-[0.98] text-brand-espresso sm:text-5xl'>{{ $promoTitle }}</h2>
                        @endif
                        @if ($promoDescription)
                            <p class='mt-5 max-w-md text-sm leading-7 text-brand-mocha'>{{ $promoDescription }}</p>
                        @endif
                        @if ($promoButtonText && $promoButtonUrl)
                            <a href='{{ $promoButtonUrl }}' class='mt-8 inline-flex w-fit items-center gap-3 rounded-full bg-brand-espresso px-6 py-3.5 text-[10px] uppercase tracking-[0.2em] text-brand-cream transition hover:bg-brand-mocha'>
                                {{ $promoButtonText }}
                                <span aria-hidden='true'>&rarr;</span>
                            </a>
                        @endif
                    </div>

                    @if ($promoHasImage)
                        <div class='min-h-[280px] min-w-0 lg:min-h-full'>
                            <img
                                src='{{ $promoImage }}'
                                alt='{{ $promoTitle ?: $storeName }}'
                                loading='lazy'
                                decoding='async'
                                class='h-full w-full object-cover object-center'
                            >
                        </div>
                    @endif
                </div>
            @elseif ($promoHasImage)
                <div class='overflow-hidden rounded-[2rem] lg:rounded-[2.5rem]'>
                    <img
                        src='{{ $promoImage }}'
                        alt='{{ $storeName }}'
                        loading='lazy'
                        decoding='async'
                        class='h-full w-full object-cover object-center'
                    >
                </div>
            @endif
        </section>
    @endif
</x-layouts.frontend>