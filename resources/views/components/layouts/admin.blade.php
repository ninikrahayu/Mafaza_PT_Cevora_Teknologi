@props([
    'title' => 'Dashboard',
    'guest' => false,
])

@php
    $pageTitle = $title.' | Mafaza CMS';
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <x-layouts.head :title="$pageTitle" description="Panel administrasi Mafaza untuk mengelola katalog fashion." />
</head>
<body class="min-h-screen bg-brand-linen font-sans text-brand-espresso antialiased">
    @if ($guest)
        <main class="min-h-screen">
            {{ $slot }}
        </main>
    @else
        <div class="min-h-screen bg-brand-linen lg:grid lg:grid-cols-[17rem_minmax(0,1fr)]">
            <x-admin.sidebar />

            <div class="flex min-h-screen min-w-0 flex-col">
                <x-admin.topbar :title="$title" />

                <main class="flex-1 p-4 sm:p-6 lg:p-8">
                    {{ $slot }}
                </main>
            </div>
        </div>
    @endif
</body>
</html>