@props([
    'href' => null,
    'label' => 'Ekspor Excel',
    'size' => 'md',
    'align' => 'center',
])

@php
    $sizeClasses = match ($size) {
        'xs' => 'gap-1.5 px-3 py-1.5 text-xs',
        'sm' => 'gap-2 px-4 py-2.5 text-xs',
        default => 'h-12 gap-2.5 px-4 text-sm',
    };

    $iconClasses = match ($size) {
        'xs' => 'h-3.5 w-3.5',
        'sm' => 'h-4 w-4',
        default => 'h-[18px] w-[18px]',
    };

    $alignment = $align === 'start' ? 'justify-start' : 'justify-center';

    $classes = 'inline-flex shrink-0 items-center whitespace-nowrap rounded-xl border border-slate-200 bg-white font-semibold text-[#0f2942] shadow-2xs transition hover:bg-slate-50 active:scale-98 ' . $alignment . ' ' . $sizeClasses;
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        <svg class="{{ $iconClasses }} shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
        </svg>
        <span>{{ $label }}</span>
    </a>
@else
    <button type="button" {{ $attributes->merge(['class' => $classes]) }}>
        <svg class="{{ $iconClasses }} shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
        </svg>
        <span>{{ $label }}</span>
    </button>
@endif
