@php
    $images = $product->images;
    $primaryImage = $images->first();
    $categoryName = $product->category?->name;
    $storeName = $store?->store_name ?? 'Mafaza';
    $whatsappNumber = $store?->whatsapp_link_number;
    $productUrl = route('products.show', ['slug' => $product->slug]);
    $colorOptions = $product->variants->whereNotNull('color_id')->unique('color_id')->sortBy(fn ($variant) => $variant->color?->name)->values();
    $sizeOptions = $product->variants->whereNotNull('size_id')->unique('size_id')->sortBy(fn ($variant) => $variant->size?->sort_order)->values();
    $hasOptions = $colorOptions->isNotEmpty() || $sizeOptions->isNotEmpty();
    $description = $product->short_description ?: $product->name;
@endphp

<x-layouts.frontend :title='$product->name' :description='$description' :store='$store'>
    <section class='mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12'>
        <nav class='flex flex-wrap items-center gap-2 text-[9px] uppercase tracking-[0.22em] text-brand-mocha' aria-label='Breadcrumb'>
            <a href='{{ route('home') }}' class='transition hover:text-brand-espresso'>Beranda</a>
            <span aria-hidden='true'>/</span>
            <a href='{{ route('products.index') }}' class='transition hover:text-brand-espresso'>Katalog</a>
            @if ($product->category)
                <span aria-hidden='true'>/</span>
                <a href='{{ route('products.index', ['category' => $product->category->slug]) }}' class='transition hover:text-brand-espresso'>{{ $categoryName }}</a>
            @endif
            <span aria-hidden='true'>/</span>
            <span class='text-brand-espresso'>{{ $product->name }}</span>
        </nav>

        <div class='mt-8 grid gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-16'>
            <div class='min-w-0'>
                <div class='overflow-hidden rounded-[2rem] border border-brand-sand/60 bg-brand-blush'>
                    @if ($primaryImage?->image_url)
                        <img
                            id='product-main-image'
                            src='{{ $primaryImage->image_url }}'
                            alt='{{ $primaryImage->alt_text ?: $product->name }}'
                            decoding='async'
                            class='aspect-[4/5] w-full object-cover object-center'
                        >
                    @else
                        <x-ui.image-placeholder :label='$product->name' class='aspect-[4/5] w-full' />
                    @endif
                </div>

                @if ($images->count() > 1)
                    <div class='mt-3 grid grid-cols-5 gap-3'>
                        @foreach ($images as $image)
                            <button
                                type='button'
                                data-gallery-thumb
                                data-image-url='{{ $image->image_url }}'
                                data-image-alt='{{ $image->alt_text ?: $product->name }}'
                                aria-pressed='{{ $loop->first ? 'true' : 'false' }}'
                                aria-label='Lihat foto {{ $loop->iteration }}'
                                class='overflow-hidden rounded-xl border border-brand-sand bg-brand-blush transition hover:border-brand-taupe aria-pressed:border-brand-espresso'
                            >
                                <img src='{{ $image->image_url }}' alt='' loading='lazy' decoding='async' class='aspect-square w-full object-cover object-center'>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class='min-w-0 lg:py-4'>
                @if ($product->category)
                    <p class='text-[10px] uppercase tracking-[0.28em] text-brand-mocha'>
                        <a href='{{ route('products.index', ['category' => $product->category->slug]) }}' class='transition hover:text-brand-espresso'>{{ $categoryName }}</a>
                    </p>
                @endif

                <h1 class='mt-4 font-display text-4xl font-medium leading-tight text-brand-espresso sm:text-5xl'>{{ $product->name }}</h1>

                <p id='variant-price' class='mt-4 text-lg tracking-wide text-brand-mocha'>{{ $product->price_label }}</p>
                <p id='variant-stock' class='mt-2 text-[10px] uppercase tracking-[0.18em] text-brand-mocha'>
                    {{ $product->is_available ? 'Stok tersedia' : 'Stok habis' }}
                </p>

                @if ($product->short_description)
                    <p class='mt-6 max-w-lg text-sm leading-7 text-brand-mocha'>{{ $product->short_description }}</p>
                @endif

                @if ($colorOptions->isNotEmpty())
                    <div id='color-options' class='mt-8 border-t border-brand-sand pt-7'>
                        <div class='flex items-center justify-between gap-4'>
                            <p class='text-[10px] uppercase tracking-[0.24em] text-brand-espresso'>Warna</p>
                            <p id='selected-color-label' class='text-[10px] text-brand-mocha'></p>
                        </div>
                        <div class='mt-3 flex flex-wrap gap-2'>
                            @foreach ($colorOptions as $variant)
                                <button
                                    type='button'
                                    data-option='color'
                                    data-value='{{ $variant->color_id }}'
                                    aria-pressed='false'
                                    class='inline-flex items-center gap-2 rounded-full border border-brand-sand bg-brand-cream px-4 py-2 text-[10px] uppercase tracking-[0.14em] text-brand-mocha transition hover:border-brand-taupe aria-pressed:border-brand-espresso aria-pressed:bg-brand-espresso aria-pressed:text-brand-cream disabled:cursor-not-allowed disabled:opacity-40'
                                >
                                    @if ($variant->color?->hex_code)
                                        <span class='h-3 w-3 rounded-full border border-brand-sand' style='background-color: {{ $variant->color->hex_code }}' aria-hidden='true'></span>
                                    @endif
                                    {{ $variant->color?->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($sizeOptions->isNotEmpty())
                    <div id='size-options' class='mt-6 border-t border-brand-sand pt-7'>
                        <div class='flex items-center justify-between gap-4'>
                            <p class='text-[10px] uppercase tracking-[0.24em] text-brand-espresso'>Ukuran</p>
                            <p id='selected-size-label' class='text-[10px] text-brand-mocha'></p>
                        </div>
                        <div class='mt-3 flex flex-wrap gap-2'>
                            @foreach ($sizeOptions as $variant)
                                <button
                                    type='button'
                                    data-option='size'
                                    data-value='{{ $variant->size_id }}'
                                    aria-pressed='false'
                                    class='inline-flex h-10 min-w-10 items-center justify-center rounded-full border border-brand-sand bg-brand-cream px-3 text-[10px] uppercase tracking-[0.14em] text-brand-mocha transition hover:border-brand-taupe aria-pressed:border-brand-espresso aria-pressed:bg-brand-espresso aria-pressed:text-brand-cream disabled:cursor-not-allowed disabled:opacity-40'
                                >
                                    {{ $variant->size?->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class='mt-6 border-t border-brand-sand pt-7'>
                    <p class='text-[10px] uppercase tracking-[0.24em] text-brand-espresso'>Jumlah</p>
                    <div class='mt-3 inline-flex items-center rounded-full border border-brand-sand bg-brand-cream'>
                        <button type='button' id='quantity-minus' class='flex h-10 w-10 items-center justify-center text-brand-mocha transition hover:text-brand-espresso' aria-label='Kurangi jumlah'>&minus;</button>
                        <input
                            id='quantity'
                            type='number'
                            min='1'
                            max='1'
                            value='1'
                            inputmode='numeric'
                            aria-label='Jumlah'
                            class='w-12 border-0 bg-transparent text-center text-sm text-brand-espresso focus:outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none'
                        >
                        <button type='button' id='quantity-plus' class='flex h-10 w-10 items-center justify-center text-brand-mocha transition hover:text-brand-espresso' aria-label='Tambah jumlah'>+</button>
                    </div>
                </div>

                @if ($whatsappNumber)
                    <a
                        id='order-button'
                        href='#'
                        data-whatsapp-number='{{ $whatsappNumber }}'
                        aria-disabled='true'
                        class='mt-8 flex w-full items-center justify-center gap-3 rounded-full bg-brand-espresso px-6 py-4 text-[10px] uppercase tracking-[0.22em] text-brand-cream transition hover:bg-brand-mocha'
                    >
                        <svg class='h-4 w-4' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.7' aria-hidden='true'>
                            <path stroke-linecap='round' stroke-linejoin='round' d='M8.6 19.1 4 20l.9-4.5a8 8 0 1 1 3.7 3.6Z' />
                            <path stroke-linecap='round' stroke-linejoin='round' d='M9 9.5c.2 2.2 1.8 3.8 4 4l.8-1.3 1.7.8c-.2 1.1-1.1 1.8-2.2 1.7-2.8-.2-5-2.4-5.2-5.2-.1-1.1.6-2 1.7-2.2l.8 1.7L9 9.5Z' />
                        </svg>
                        Pesan via WhatsApp
                    </a>
                    <p id='order-note' class='mt-3 text-center text-[10px] uppercase tracking-[0.16em] text-brand-mocha'></p>
                @else
                    <div class='mt-8 flex w-full cursor-not-allowed items-center justify-center gap-3 rounded-full bg-brand-sand px-6 py-4 text-[10px] uppercase tracking-[0.22em] text-brand-mocha' aria-disabled='true'>
                        Pesan via WhatsApp
                    </div>
                    <p class='mt-3 text-center text-[10px] uppercase tracking-[0.16em] text-brand-mocha'>Pemesanan melalui WhatsApp belum tersedia.</p>
                @endif

                <div class='mt-8 divide-y divide-brand-sand border-y border-brand-sand'>
                    @if ($product->description)
                        <details class='group py-4' open>
                            <summary class='flex cursor-pointer list-none items-center justify-between gap-4 text-[10px] uppercase tracking-[0.22em] text-brand-espresso [&::-webkit-details-marker]:hidden'>
                                Deskripsi
                                <span class='text-brand-taupe transition group-open:rotate-45' aria-hidden='true'>+</span>
                            </summary>
                            <p class='mt-3 text-sm leading-7 text-brand-mocha'>{{ $product->description }}</p>
                        </details>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if ($images->count() > 1)
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const mainImage = document.getElementById('product-main-image');
                const thumbnails = Array.from(document.querySelectorAll('[data-gallery-thumb]'));

                if (!mainImage) {
                    return;
                }

                thumbnails.forEach((thumbnail) => {
                    thumbnail.addEventListener('click', () => {
                        mainImage.src = thumbnail.dataset.imageUrl;
                        mainImage.alt = thumbnail.dataset.imageAlt;

                        thumbnails.forEach((item) => {
                            item.setAttribute('aria-pressed', String(item === thumbnail));
                        });
                    });
                });
            });
        </script>
    @endif

    @if ($whatsappNumber)
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const variants = @json($variantOptions);
                const hasColor = {{ $colorOptions->isNotEmpty() ? 'true' : 'false' }};
                const hasSize = {{ $sizeOptions->isNotEmpty() ? 'true' : 'false' }};
                const storeName = @json($storeName);
                const productName = @json($product->name);
                const productUrl = @json($productUrl);
                const whatsappNumber = @json($whatsappNumber);
                const initialPriceLabel = @json($product->price_label);

                const priceElement = document.getElementById('variant-price');
                const stockElement = document.getElementById('variant-stock');
                const quantityInput = document.getElementById('quantity');
                const orderButton = document.getElementById('order-button');
                const orderNote = document.getElementById('order-note');
                const colorButtons = Array.from(document.querySelectorAll('[data-option="color"]'));
                const sizeButtons = Array.from(document.querySelectorAll('[data-option="size"]'));
                const colorLabel = document.getElementById('selected-color-label');
                const sizeLabel = document.getElementById('selected-size-label');

                let selectedColor = null;
                let selectedSize = null;

                const formatRupiah = (value) => 'Rp ' + new Intl.NumberFormat('id-ID').format(value);

                const findVariant = () => {
                    if (!hasColor && !hasSize) {
                        return variants.find((variant) => variant.color_id === null && variant.size_id === null) || variants[0] || null;
                    }

                    if ((hasColor && selectedColor === null) || (hasSize && selectedSize === null)) {
                        return null;
                    }

                    return variants.find((variant) =>
                        (!hasColor || variant.color_id === selectedColor) &&
                        (!hasSize || variant.size_id === selectedSize)
                    ) || null;
                };

                const syncButtons = (buttons, type) => {
                    buttons.forEach((button) => {
                        const value = Number(button.dataset.value);
                        button.disabled = !variants.some((variant) => {
                            const matchesOption = type === 'color'
                                ? variant.color_id === value
                                : variant.size_id === value;
                            const matchesOther = type === 'color'
                                ? (selectedSize === null || variant.size_id === selectedSize)
                                : (selectedColor === null || variant.color_id === selectedColor);

                            return matchesOption && matchesOther;
                        });
                    });
                };

                const setPressed = (buttons, activeValue) => {
                    buttons.forEach((button) => {
                        button.setAttribute('aria-pressed', String(Number(button.dataset.value) === activeValue));
                    });
                };

                const clampQuantity = (max) => {
                    quantityInput.max = max > 0 ? String(max) : '1';

                    let value = parseInt(quantityInput.value, 10);

                    if (Number.isNaN(value) || value < 1) {
                        value = 1;
                    }

                    if (max > 0 && value > max) {
                        value = max;
                    }

                    quantityInput.value = String(value);

                    return value;
                };

                const update = () => {
                    setPressed(colorButtons, selectedColor);
                    setPressed(sizeButtons, selectedSize);
                    syncButtons(colorButtons, 'color');
                    syncButtons(sizeButtons, 'size');

                    colorLabel.textContent = colorButtons.find((button) => Number(button.dataset.value) === selectedColor)?.textContent.trim() ?? '';
                    sizeLabel.textContent = sizeButtons.find((button) => Number(button.dataset.value) === selectedSize)?.textContent.trim() ?? '';

                    const variant = findVariant();

                    if (!variant) {
                        priceElement.textContent = initialPriceLabel;
                        stockElement.textContent = 'Pilih varian untuk melihat stok.';
                        quantityInput.value = '1';
                        quantityInput.max = '1';
                        orderButton.classList.add('pointer-events-none', 'opacity-50');
                        orderButton.setAttribute('aria-disabled', 'true');
                        orderButton.removeAttribute('href');
                        orderNote.textContent = hasColor && hasSize ? 'Pilih warna dan ukuran.' : (hasColor ? 'Pilih warna.' : 'Pilih ukuran.');
                        return;
                    }

                    const quantity = clampQuantity(variant.stock);
                    priceElement.textContent = formatRupiah(variant.price);
                    stockElement.textContent = variant.stock > 0 ? 'Stok tersedia: ' + variant.stock : 'Stok habis';

                    const canOrder = variant.stock > 0 && quantity <= variant.stock;

                    orderButton.classList.toggle('pointer-events-none', !canOrder);
                    orderButton.classList.toggle('opacity-50', !canOrder);
                    orderButton.setAttribute('aria-disabled', String(!canOrder));

                    if (!canOrder) {
                        orderButton.removeAttribute('href');
                        orderNote.textContent = variant.stock > 0 ? 'Jumlah melebihi stok.' : 'Stok habis.';
                        return;
                    }

                    const lines = [
                        'Halo ' + storeName + ', saya ingin memesan:',
                        '',
                        'Produk: ' + productName,
                    ];

                    if (variant.color_name) {
                        lines.push('Warna: ' + variant.color_name);
                    }

                    if (variant.size_name) {
                        lines.push('Ukuran: ' + variant.size_name);
                    }

                    lines.push('Jumlah: ' + quantity);
                    lines.push('Harga: ' + formatRupiah(variant.price));
                    lines.push('Total: ' + formatRupiah(variant.price * quantity));
                    lines.push('');
                    lines.push('Tautan produk: ' + productUrl);

                    orderButton.href = 'https://wa.me/' + whatsappNumber + '?text=' + encodeURIComponent(lines.join('\n'));
                    orderNote.textContent = '';
                };

                colorButtons.forEach((button) => {
                    button.addEventListener('click', () => {
                        selectedColor = Number(button.dataset.value);
                        update();
                    });
                });

                sizeButtons.forEach((button) => {
                    button.addEventListener('click', () => {
                        selectedSize = Number(button.dataset.value);
                        update();
                    });
                });

                document.getElementById('quantity-minus')?.addEventListener('click', () => {
                    quantityInput.value = String(Math.max(1, (parseInt(quantityInput.value, 10) || 1) - 1));
                    update();
                });

                document.getElementById('quantity-plus')?.addEventListener('click', () => {
                    const max = parseInt(quantityInput.max, 10) || 1;
                    quantityInput.value = String(Math.min(max, (parseInt(quantityInput.value, 10) || 1) + 1));
                    update();
                });

                quantityInput.addEventListener('input', update);

                update();
            });
        </script>
    @endif
</x-layouts.frontend>