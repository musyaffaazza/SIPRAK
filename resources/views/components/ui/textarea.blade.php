@props(['name', 'label' => null, 'error' => null])

<div>
    @if($label)
        <label for="{{ $name }}" class="mb-1.5 block text-xs font-bold text-slate-700">{{ $label }}</label>
    @endif
    <textarea id="{{ $name }}" name="{{ $name }}" {{ $attributes->merge(['class' => 'w-full rounded-xl border border-slate-300 bg-white p-3.5 text-xs text-slate-900 transition focus:border-[#1d516b] focus:outline-none focus:ring-2 focus:ring-[#1d516b]/20']) }}>{{ old($name) }}</textarea>
    @if($error)
        <p class="mt-1 text-xs text-rose-600">{{ $error }}</p>
    @endif
</div>
