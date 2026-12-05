@props(['type' => 'button', 'variant' => 'primary', 'class' => ''])

@php
    $variants = [
        'primary' => 'bg-[#1d516b] hover:bg-[#153e52] text-white',
        'dark' => 'bg-[#0f2942] hover:bg-[#1a3a58] text-white',
        'secondary' => 'border border-slate-200 bg-white hover:bg-slate-50 text-slate-700',
        'danger' => 'bg-rose-600 hover:bg-rose-700 text-white',
    ];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-xs font-bold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d516b] ' . ($variants[$variant] ?? $variants['primary']) . ' ' . $class]) }}>
    {{ $slot }}
</button>
