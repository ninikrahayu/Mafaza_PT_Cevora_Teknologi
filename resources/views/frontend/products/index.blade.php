<x-layouts.frontend title='Katalog Produk' description='Jelajahi katalog pakaian dan tas Mafaza dengan nuansa warna hangat dan potongan yang mudah dipadukan.'>
    <section class='border-b border-brand-sand/60 bg-brand-cream'>
        <div class='mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20'>
            <nav class='flex items-center gap-2 text-[9px] uppercase tracking-[0.22em] text-brand-mocha' aria-label='Breadcrumb'>
                <a href='{{ route('home') }}' class='transition hover:text-brand-espresso'>Beranda</a>
                <span aria-hidden='true'>/</span>
                <span class='text-brand-espresso'>Katalog</span>
            </nav>

            <div class='mt-8 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between'>
                <div>
                    <p class='text-[10px] uppercase tracking-[0.32em] text-brand-mocha'>The Collection</p>
                    <h1 class='mt-3 font-display text-5xl font-medium leading-none text-brand-espresso sm:text-6xl'>Pakaian &amp; tas.</h1>
                    <p class='mt-4 max-w-xl text-sm leading-7 text-brand-mocha'>Pilih potongan favorit dari koleksi contoh Mafaza. Setiap produk dapat dibuka untuk melihat informasi awal dan pilihan varian.</p>
                </div>
                <p class='text-[10px] uppercase tracking-[0.2em] text-brand-mocha'>{{ count($products) }} produk contoh</p>
            </div>
        </div>
    </section>

    <section id='katalog' class='mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16'>
        <div class='flex flex-col gap-5 border-b border-brand-sand pb-6 sm:flex-row sm:items-center sm:justify-between'>
            <div class='flex flex-wrap gap-2' aria-label='Kategori produk'>
                <span class='rounded-full bg-brand-espresso px-4 py-2 text-[10px] uppercase tracking-[0.18em] text-brand-cream'>Semua</span>
                @foreach ($categories as $category)
                    <span class='rounded-full border border-brand-sand bg-brand-cream px-4 py-2 text-[10px] uppercase tracking-[0.18em] text-brand-mocha'>{{ $category['name'] }}</span>
                @endforeach
            </div>

            <p class='text-[9px] uppercase leading-5 tracking-[0.18em] text-brand-taupe'>Filter dan pencarian aktif pada tahap berikutnya</p>
        </div>

        <div class='mt-10 grid gap-x-5 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4'>
            @foreach ($products as $product)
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
    </section>
</x-layouts.frontend>
