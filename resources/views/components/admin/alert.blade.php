@props(['variant' => 'success'])

@php
    $styles = [
        'success' => 'border-brand-sand bg-brand-cream text-brand-espresso',
        'error' => 'border-red-200 bg-red-50 text-red-800',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border px-4 py-3 text-sm '.($styles[$variant] ?? $styles['success'])]) }} role='alert'>
    {{ $slot }}
</div>