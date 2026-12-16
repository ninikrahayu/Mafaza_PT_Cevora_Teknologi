@props([
    'title' => null,
    'description' => 'Katalog fashion pilihan dengan nuansa elegan, hangat, dan modern feminine.',
    'store' => null,
])

@php
    $pageTitle = $title ? $title.' | Mafaza' : 'Mafaza | Fashion & Lifestyle';
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <x-layouts.head :title="$pageTitle" :description="$description" />
</head>
<body class="min-h-screen bg-brand-linen font-sans text-brand-espresso antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-brand-espresso focus:px-5 focus:py-3 focus:text-sm focus:text-brand-cream">
        Lewati ke konten utama
    </a>

    <div class="flex min-h-screen flex-col">
        <x-frontend.topbar :store="$store" />
        <x-frontend.navbar :store="$store" />

        <main id="main-content" class="flex-1">
            {{ $slot }}
        </main>

        <x-frontend.footer :store="$store" />
    </div>
</body>
</html>