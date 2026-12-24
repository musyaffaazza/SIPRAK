@props(['message' => null, 'type' => 'error'])

@php
    $styles = [
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'error' => 'border-rose-200 bg-rose-50 text-rose-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-900',
        'info' => 'border-sky-200 bg-sky-50 text-sky-900',
    ];
    $role = in_array($type, ['error', 'warning'], true) ? 'alert' : 'status';
@endphp

@if($message)
    <div {{ $attributes->merge(['class' => 'mb-5 rounded-xl border px-4 py-3 text-xs font-semibold ' . ($styles[$type] ?? $styles['info'])]) }} role="{{ $role }}" aria-live="{{ $type === 'error' ? 'assertive' : 'polite' }}">
        {{ $message }}
    </div>
@endif
