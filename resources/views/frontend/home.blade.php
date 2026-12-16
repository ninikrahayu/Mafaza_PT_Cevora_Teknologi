<x-layouts.frontend title='Beranda' description='Mafaza menghadirkan katalog pakaian dan tas dengan nuansa hangat, elegan, dan mudah dipadukan.'>
    @php
        $catalogUrl = route('products.index');
    @endphp

    <section class='relative overflow-hidden border-b border-brand-sand/60 bg-brand-cream'>
        <div class='pointer-events-none absolute -left-24 top-20 h-64 w-64 rounded-full bg-brand-rose/15 blur-3xl'></div>
        <div class='pointer-events-none absolute -right-20 bottom-0 h-72 w-72 rounded-full bg-brand-blush blur-3xl'></div>

        <div class='relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-14 sm:px-6 lg:grid-cols-[0.88fr_1.12fr] lg:px-8 lg:py-20'>
            <div class='min-w-0'>
                <p class='flex items-center gap-3 text-[10px] font-medium uppercase tracking-[0.28em] text-brand-mocha'>
                    <span class='h-px w-8 shrink-0 bg-brand-taupe'></span>
                    {{ $hero['eyebrow'] }}
                </p>

                <h1 class='mt-6 max-w-xl text-balance font-display text-5xl font-medium leading-[0.95] tracking-tight text-brand-espresso sm:text-6xl lg:text-7xl'>
                    {{ $hero['title'] }}
                </h1>

                <p class='mt-6 max-w-lg text-sm leading-7 text-brand-mocha sm:text-base'>
                    {{ $hero['description'] }}
                </p>

                <div class='mt-8 flex flex-wrap items-center gap-3'>
                    <a href='{{ $catalogUrl }}' class='inline-flex items-center gap-3 rounded-full bg-brand-espresso px-6 py-3.5 text-[10px] uppercase tracking-[0.2em] text-brand-cream transition hover:bg-brand-mocha'>
                        {{ $hero['primary_cta'] }}
                        <span aria-hidden='true'>&rarr;</span>
                    </a>
                    <a href='#kategori' class='inline-flex items-center gap-3 rounded-full border border-brand-sand px-6 py-3.5 text-[10px] uppercase tracking-[0.2em] text-brand-espresso transition hover:border-brand-taupe hover:bg-brand-blush'>
                        {{ $hero['secondary_cta'] }}
                    </a>
                </div>

                <p class='mt-10 max-w-md border-t border-brand-sand pt-5 text-[10px] uppercase leading-6 tracking-[0.2em] text-brand-taupe'>
                    Pakaian &amp; tas · Warna netral · Pemesanan melalui WhatsApp
                </p>
            </div>

            <figure class='min-w-0'>
                <div class='relative mx-auto max-w-xl lg:max-w-none'>
                    <div class='absolute -left-5 top-10 hidden h-32 w-32 rounded-full border border-brand-taupe/40 sm:block'></div>
                    <div class='relative overflow-hidden rounded-[2rem] border border-brand-cream bg-brand-blush lg:rounded-[2.5rem]'>
                        <img
                            src='{{ asset($hero['image']) }}'
                            alt='{{ $hero['image_alt'] }}'
                            fetchpriority='high'
                            decoding='async'
                            class='aspect-[4/3] w-full object-cover object-center sm:aspect-[3/2]'
                        >
                    </div>
                </div>
                <figcaption class='mt-4 flex items-center justify-between gap-4 px-1 text-[9px] uppercase tracking-[0.2em] text-brand-mocha'>
                    <span>{{ $hero['caption'] }}</span>
                    <span class='shrink-0 text-brand-taupe'>01 / Mafaza</span>
                </figcaption>
            </figure>
        </div>
    </section>

    <section id='kategori' class='mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20'>
        <div class='flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between'>
            <div>
                <p class='text-[10px] uppercase tracking-[0.32em] text-brand-mocha'>Kategori</p>
                <h2 class='mt-3 max-w-xl font-display text-4xl font-medium leading-tight text-brand-espresso sm:text-5xl'>Mulai dari siluet favorit.</h2>
            </div>
            <p class='max-w-sm text-sm leading-7 text-brand-mocha'>Dari atasan hingga tas, temukan potongan yang mudah dipadukan dalam palet hangat Mafaza.</p>
        </div>

        <div class='mt-10 grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-3 xl:grid-cols-6'>
            @foreach ($categories as $category)
                @php
                    $categoryName = $category['name'];
                    $categoryCaption = $category['caption'];
                    $categoryImage = $category['image'];
                    $categoryAlt = $category['alt'];
                @endphp
                <x-frontend.category-card
                    :name='$categoryName'
                    :caption='$categoryCaption'
                    :image='$categoryImage'
                    :alt='$categoryAlt'
                    :href='$catalogUrl'
                />
            @endforeach
        </div>
    </section>

    <section id='produk-unggulan' class='border-y border-brand-sand/60 bg-brand-cream'>
        <div class='mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20'>
            <div class='flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between'>
                <div>
                    <p class='text-[10px] uppercase tracking-[0.32em] text-brand-mocha'>Produk Unggulan</p>
                    <h2 class='mt-3 max-w-xl font-display text-4xl font-medium leading-tight text-brand-espresso sm:text-5xl'>Pilihan yang siap dipadukan.</h2>
                </div>
                <a href='{{ $catalogUrl }}' class='inline-flex items-center gap-2 text-[10px] uppercase tracking-[0.2em] text-brand-mocha transition hover:text-brand-espresso'>
                    Semua produk
                    <span aria-hidden='true'>&rarr;</span>
                </a>
            </div>

            <div class='mt-10 grid gap-x-5 gap-y-10 sm:grid-cols-2 lg:grid-cols-4'>
                @foreach ($featuredProducts as $product)
                    @php
                        $productSlug = $product['slug'];
                        $productName = $product['name'];
                        $productCategory = $product['category'];
                        $productPrice = $product['price'];
                        $productImage = $product['image'];
                        $productAlt = $product['alt'];
                        $productBadge = $product['badge'];
                    @endphp
                    <x-frontend.product-card
                        :slug='$productSlug'
                        :name='$productName'
                        :category='$productCategory'
                        :price='$productPrice'
                        :image='$productImage'
                        :image-alt='$productAlt'
                        :badge='$productBadge'
                    />
                @endforeach
            </div>
        </div>
    </section>

    <section class='mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20'>
        <div class='grid overflow-hidden rounded-[2rem] border border-brand-sand bg-brand-blush lg:grid-cols-[0.95fr_1.05fr] lg:rounded-[2.5rem]'>
            <div class='flex min-w-0 flex-col justify-center px-6 py-10 sm:px-10 lg:px-14 lg:py-16'>
                <p class='text-[10px] uppercase tracking-[0.32em] text-brand-mocha'>{{ $banner['eyebrow'] }}</p>
                <h2 class='mt-4 max-w-lg font-display text-4xl font-medium leading-[0.98] text-brand-espresso sm:text-5xl'>{{ $banner['title'] }}</h2>
                <p class='mt-5 max-w-md text-sm leading-7 text-brand-mocha'>{{ $banner['description'] }}</p>
                <a href='{{ $catalogUrl }}' class='mt-8 inline-flex w-fit items-center gap-3 rounded-full bg-brand-espresso px-6 py-3.5 text-[10px] uppercase tracking-[0.2em] text-brand-cream transition hover:bg-brand-mocha'>
                    {{ $banner['cta'] }}
                    <span aria-hidden='true'>&rarr;</span>
                </a>
            </div>

            <div class='min-h-[280px] min-w-0 lg:min-h-full'>
                <img
                    src='{{ asset($banner['image']) }}'
                    alt='{{ $banner['alt'] }}'
                    loading='lazy'
                    decoding='async'
                    class='h-full w-full object-cover object-center'
                >
            </div>
        </div>
    </section>

    <section id='keunggulan' class='mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8 lg:pb-24'>
        <div class='max-w-xl'>
            <p class='text-[10px] uppercase tracking-[0.32em] text-brand-mocha'>Mengapa Mafaza</p>
            <h2 class='mt-3 font-display text-4xl font-medium leading-tight text-brand-espresso sm:text-5xl'>Detail kecil, perhatian besar.</h2>
        </div>

        <div class='mt-10 grid gap-6 md:grid-cols-3'>
            @foreach ($advantages as $advantage)
                <article class='border-t border-brand-sand pt-6'>
                    <p class='text-[10px] uppercase tracking-[0.28em] text-brand-taupe'>{{ $advantage['number'] }}</p>
                    <h3 class='mt-4 font-display text-2xl text-brand-espresso'>{{ $advantage['title'] }}</h3>
                    <p class='mt-3 text-sm leading-7 text-brand-mocha'>{{ $advantage['description'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
</x-layouts.frontend>
