@props(['class' => ''])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-slate-200 bg-white shadow-2xs ' . $class]) }}>
    {{ $slot }}
</div>
