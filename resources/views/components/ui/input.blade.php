@props(['type' => 'text', 'name', 'label' => null, 'value' => null, 'error' => null])

<div>
    @if($label)
        <label for="{{ $name }}" class="mb-1.5 block text-xs font-bold text-slate-700">{{ $label }}</label>
    @endif
    <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" {{ $attributes->merge(['class' => 'w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs text-slate-900 transition focus:border-[#1d516b] focus:outline-none focus:ring-2 focus:ring-[#1d516b]/20']) }}>
    @if($error)
        <p class="mt-1 text-xs text-rose-600">{{ $error }}</p>
    @endif
</div>
