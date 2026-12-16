@props(['store' => null])

@php
    $storeName = $store?->store_name ?? 'Mafaza';
    $contactItems = collect([
        'WhatsApp' => $store?->whatsapp_number,
        'Email' => $store?->email,
        'Telepon' => $store?->phone,
        'Alamat' => $store?->address,
    ])->filter();
    $socialItems = collect([
        'Instagram' => $store?->instagram,
        'Facebook' => $store?->facebook,
        'TikTok' => $store?->tiktok,
    ])->filter();
    $hasContact = $contactItems->isNotEmpty() || $socialItems->isNotEmpty();
    $gridClass = $hasContact
        ? 'lg:grid-cols-[1.4fr_1fr_1fr_1.2fr]'
        : 'lg:grid-cols-[1.4fr_1fr_1fr]';
@endphp

<footer id='kontak' class='border-t border-brand-sand bg-brand-cream'>
    <div class='mx-auto grid max-w-7xl gap-12 px-4 py-16 sm:px-6 {{ $gridClass }} lg:px-8 lg:py-20'>
        <div>
            <a href='{{ route('home') }}' class='inline-flex items-baseline gap-2'>
                <span class='font-display text-3xl font-semibold uppercase tracking-[0.16em] text-brand-espresso'>{{ $storeName }}</span>
                <span class='text-[9px] uppercase tracking-[0.3em] text-brand-mocha'>Studio</span>
            </a>

            @if ($store?->store_description)
                <p class='mt-5 max-w-sm text-sm leading-7 text-brand-mocha'>{{ $store->store_description }}</p>
            @endif
        </div>

        <div>
            <p class='text-[10px] uppercase tracking-[0.26em] text-brand-espresso'>Jelajahi</p>
            <div class='mt-5 flex flex-col gap-3 text-sm text-brand-mocha'>
                <a href='{{ route('home') }}' class='transition hover:text-brand-espresso'>Beranda</a>
                <a href='{{ route('products.index') }}' class='transition hover:text-brand-espresso'>Katalog</a>
                <a href='{{ route('home') }}#kategori' class='transition hover:text-brand-espresso'>Kategori</a>
            </div>
        </div>

        <div>
            <p class='text-[10px] uppercase tracking-[0.26em] text-brand-espresso'>Layanan</p>
            <div class='mt-5 flex flex-col gap-3 text-sm text-brand-mocha'>
                <span>Pakaian &amp; tas</span>
                <span>Varian warna &amp; ukuran</span>
                <span>Pemesanan via WhatsApp</span>
            </div>
        </div>

        @if ($hasContact)
            <div>
                <p class='text-[10px] uppercase tracking-[0.26em] text-brand-espresso'>Hubungi Kami</p>
                <div class='mt-5 space-y-4 text-sm leading-6 text-brand-mocha'>
                    @foreach ($contactItems as $label => $value)
                        <p>
                            <span class='block text-[9px] uppercase tracking-[0.2em] text-brand-taupe'>{{ $label }}</span>

                            @if ($label === 'WhatsApp' && $store->whatsapp_link_number)
                                <a href='https://wa.me/{{ $store->whatsapp_link_number }}' class='transition hover:text-brand-espresso'>{{ $value }}</a>
                            @elseif ($label === 'Email')
                                <a href='mailto:{{ $value }}' class='transition hover:text-brand-espresso'>{{ $value }}</a>
                            @elseif ($label === 'Telepon')
                                <a href='tel:{{ preg_replace('/[^0-9+]/', '', $value) }}' class='transition hover:text-brand-espresso'>{{ $value }}</a>
                            @else
                                {{ $value }}
                            @endif
                        </p>
                    @endforeach

                    @if ($socialItems->isNotEmpty())
                        <div class='flex flex-wrap gap-2 pt-1'>
                            @foreach ($socialItems as $label => $value)
                                @if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://'))
                                    <a href='{{ $value }}' target='_blank' rel='noopener' class='rounded-full border border-brand-sand px-3 py-1.5 text-[9px] uppercase tracking-[0.14em] transition hover:border-brand-taupe hover:text-brand-espresso'>{{ $label }}</a>
                                @else
                                    <span class='rounded-full border border-brand-sand px-3 py-1.5 text-[9px] uppercase tracking-[0.14em]'>{{ $label }}: {{ $value }}</span>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <div class='border-t border-brand-sand'>
        <div class='mx-auto flex max-w-7xl flex-col gap-3 px-4 py-6 text-[10px] uppercase tracking-[0.18em] text-brand-mocha sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8'>
            <p>&copy; {{ date('Y') }} {{ $storeName }}.</p>
            <div class='flex flex-wrap items-center gap-4'>
                <a href='{{ route('admin.login') }}' class='transition hover:text-brand-espresso'>Masuk admin</a>
                @if ($store?->whatsapp_link_number)
                    <a href='https://wa.me/{{ $store->whatsapp_link_number }}' class='transition hover:text-brand-espresso'>WhatsApp</a>
                @endif
            </div>
        </div>
    </div>
</footer>