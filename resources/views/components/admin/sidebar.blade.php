@php
    $navigation = [
        ['label' => 'Ringkasan', 'href' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard'), 'enabled' => true],
        ['label' => 'Produk', 'href' => route('admin.products.index'), 'active' => request()->routeIs('admin.products.*'), 'enabled' => true],
        ['label' => 'Kategori', 'href' => route('admin.categories.index'), 'active' => request()->routeIs('admin.categories.*'), 'enabled' => true],
        ['label' => 'Warna', 'href' => route('admin.colors.index'), 'active' => request()->routeIs('admin.colors.*'), 'enabled' => true],
        ['label' => 'Ukuran', 'href' => route('admin.sizes.index'), 'active' => request()->routeIs('admin.sizes.*'), 'enabled' => true],
        ['label' => 'Banner', 'href' => route('admin.banners.index'), 'active' => request()->routeIs('admin.banners.*'), 'enabled' => true],
        ['label' => 'Pengaturan', 'href' => route('admin.settings.edit'), 'active' => request()->routeIs('admin.settings.*'), 'enabled' => true],
    ];
@endphp

<aside class="flex flex-col border-b border-white/10 bg-brand-espresso text-brand-cream lg:sticky lg:top-0 lg:h-screen lg:border-b-0 lg:border-r">
    <div class="flex h-20 items-center justify-between gap-4 px-4 sm:px-6 lg:h-24 lg:px-7">
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-baseline gap-2">
            <span class="font-display text-2xl font-semibold tracking-[0.16em]">MAFAZA</span>
            <span class="text-[8px] uppercase tracking-[0.28em] text-brand-rose">CMS</span>
        </a>

        <a href="{{ route('home') }}" class="rounded-full border border-white/15 px-3 py-2 text-[9px] uppercase tracking-[0.18em] text-brand-cream/70 transition hover:border-white/30 hover:text-brand-cream">
            Lihat toko
        </a>
    </div>

    <nav class="flex gap-2 overflow-x-auto px-4 pb-5 sm:px-6 lg:flex-col lg:gap-1 lg:overflow-visible lg:px-4 lg:pb-8" aria-label="Navigasi admin">
        @foreach ($navigation as $item)
            @if ($item['enabled'])
                <a href="{{ $item['href'] }}" @if ($item['active']) aria-current="page" @endif class="flex shrink-0 items-center gap-3 rounded-2xl px-3 py-2.5 text-[10px] uppercase tracking-[0.18em] transition {{ $item['active'] ? 'bg-brand-cream text-brand-espresso' : 'text-brand-cream/65 hover:bg-white/5 hover:text-brand-cream' }}">
                    <span class="text-[9px] tracking-[0.16em] {{ $item['active'] ? 'text-brand-taupe' : 'text-brand-rose/70' }}">0{{ $loop->iteration }}</span>
                    {{ $item['label'] }}
                </a>
            @else
                <span class="flex shrink-0 cursor-not-allowed items-center gap-3 rounded-2xl px-3 py-2.5 text-[10px] uppercase tracking-[0.18em] text-brand-cream/35" title="Tersedia pada tahap berikutnya" aria-disabled="true">
                    <span class="text-[9px] tracking-[0.16em] text-brand-cream/25">0{{ $loop->iteration }}</span>
                    {{ $item['label'] }}
                </span>
            @endif
        @endforeach
    </nav>

    <div class="mt-auto hidden p-4 lg:block">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
            <p class="text-[9px] uppercase tracking-[0.22em] text-brand-rose">Tampilan toko</p>
            <p class="mt-2 font-display text-xl leading-tight">Lihat sisi pelanggan</p>
            <a href="{{ route('home') }}" class="mt-4 inline-flex items-center gap-2 text-[9px] uppercase tracking-[0.18em] text-brand-cream/70 transition hover:text-brand-cream">
                Buka toko
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</aside>