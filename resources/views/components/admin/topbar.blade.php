@props(['title' => 'Dashboard'])

@php
    $user = auth()->user();
    $initial = $user ? mb_strtoupper(mb_substr($user->name, 0, 1)) : 'A';
@endphp

<header class='sticky top-0 z-30 border-b border-brand-sand bg-brand-linen/90 backdrop-blur'>
    <div class='flex min-h-20 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8'>
        <div>
            <p class='text-[9px] uppercase tracking-[0.26em] text-brand-mocha'>Admin / {{ $title }}</p>
            <h1 class='mt-1 font-display text-2xl font-medium leading-none text-brand-espresso sm:text-3xl'>{{ $title }}</h1>
        </div>

        <div class='flex items-center gap-2 sm:gap-3'>
            <a href='{{ route('home') }}' class='hidden rounded-full border border-brand-sand px-4 py-2.5 text-[9px] uppercase tracking-[0.18em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso sm:inline-flex'>
                Lihat toko
            </a>

            <div class='flex items-center gap-3 rounded-full border border-brand-sand bg-brand-cream p-1 pr-3'>
                <span class='flex h-9 w-9 items-center justify-center rounded-full bg-brand-espresso text-xs font-medium text-brand-cream'>{{ $initial }}</span>
                <span class='hidden text-left sm:block'>
                    <span class='block text-xs font-medium text-brand-espresso'>{{ $user?->name ?? 'Administrator' }}</span>
                    <span class='block max-w-44 truncate text-[8px] uppercase tracking-[0.14em] text-brand-mocha'>{{ $user?->email ?? 'Admin' }}</span>
                </span>
            </div>

            <form method='POST' action='{{ route('admin.logout') }}'>
                @csrf
                <button type='submit' class='rounded-full border border-brand-sand px-3 py-2.5 text-[9px] uppercase tracking-[0.16em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso sm:px-4'>
                    Keluar
                </button>
            </form>
        </div>
    </div>
</header>