<x-layouts.frontend title='Katalog Produk' description='Katalog pakaian dan tas Mafaza.' :store='$store'>
    @php
        $hasFilter = $search !== '' || $selectedCategory !== null;
        $resetUrl = route('products.index');
    @endphp

    <section class='border-b border-brand-sand/60 bg-brand-cream'>
        <div class='mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20'>
            <nav class='flex items-center gap-2 text-[9px] uppercase tracking-[0.22em] text-brand-mocha' aria-label='Breadcrumb'>
                <a href='{{ route('home') }}' class='transition hover:text-brand-espresso'>Beranda</a>
                <span aria-hidden='true'>/</span>
                <span class='text-brand-espresso'>Katalog</span>
            </nav>

            <div class='mt-8 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between'>
                <h1 class='font-display text-5xl font-medium leading-none text-brand-espresso sm:text-6xl'>Katalog</h1>
                <p class='text-[10px] uppercase tracking-[0.2em] text-brand-mocha'>{{ $products->total() }} produk</p>
            </div>

            <form method='GET' action='{{ route('products.index') }}' role='search' class='mt-8 flex max-w-xl items-center gap-2'>
                @if ($selectedCategory)
                    <input type='hidden' name='category' value='{{ $selectedCategory->slug }}'>
                @endif

                <label for='product-search' class='sr-only'>Cari produk</label>
                <input
                    id='product-search'
                    type='search'
                    name='q'
                    value='{{ $search }}'
                    placeholder='Cari produk'
                    class='min-w-0 flex-1 rounded-full border border-brand-sand bg-brand-linen px-5 py-3 text-sm text-brand-espresso placeholder:text-brand-mocha/70 focus:border-brand-taupe focus:outline-none'
                >
                <button type='submit' class='rounded-full bg-brand-espresso px-5 py-3 text-[10px] uppercase tracking-[0.18em] text-brand-cream transition hover:bg-brand-mocha'>
                    Cari
                </button>
                @if ($hasFilter)
                    <a href='{{ $resetUrl }}' class='shrink-0 rounded-full border border-brand-sand px-4 py-3 text-[10px] uppercase tracking-[0.16em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>
                        Reset
                    </a>
                @endif
            </form>

            @if ($categories->isNotEmpty())
                <div class='mt-6 flex flex-wrap gap-2'>
                    <a
                        href='{{ $search !== '' ? route('products.index', ['q' => $search]) : $resetUrl }}'
                        @class(['rounded-full border px-4 py-2 text-[10px] uppercase tracking-[0.14em] transition', 'border-brand-espresso bg-brand-espresso text-brand-cream' => $selectedCategory === null, 'border-brand-sand bg-brand-cream text-brand-mocha hover:border-brand-taupe hover:text-brand-espresso' => $selectedCategory !== null])
                    >
                        Semua
                    </a>
                    @foreach ($categories as $category)
                        <a
                            href='{{ route('products.index', array_filter(['category' => $category->slug, 'q' => $search !== '' ? $search : null])) }}'
                            @class(['rounded-full border px-4 py-2 text-[10px] uppercase tracking-[0.14em] transition', 'border-brand-espresso bg-brand-espresso text-brand-cream' => $selectedCategory?->id === $category->id, 'border-brand-sand bg-brand-cream text-brand-mocha hover:border-brand-taupe hover:text-brand-espresso' => $selectedCategory?->id !== $category->id])
                        >
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section id='katalog' class='mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16'>
        @if ($products->isEmpty())
            <div class='mx-auto max-w-md py-12 text-center'>
                <h2 class='font-display text-3xl font-medium text-brand-espresso'>
                    {{ $hasFilter ? 'Produk tidak ditemukan.' : 'Belum ada produk.' }}
                </h2>
                @if ($hasFilter)
                    <p class='mt-4 text-sm leading-7 text-brand-mocha'>Coba kata kunci lain atau lihat seluruh produk.</p>
                    <a href='{{ $resetUrl }}' class='mt-6 inline-flex items-center gap-3 rounded-full bg-brand-espresso px-6 py-3.5 text-[10px] uppercase tracking-[0.2em] text-brand-cream transition hover:bg-brand-mocha'>
                        Lihat semua produk
                        <span aria-hidden='true'>&rarr;</span>
                    </a>
                @endif
            </div>
        @else
            <div class='grid gap-x-5 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4'>
                @foreach ($products as $product)
                    <x-frontend.product-card :product='$product' />
                @endforeach
            </div>

            <div class='mt-14'>
                {{ $products->links() }}
            </div>
        @endif
    </section>
</x-layouts.frontend>