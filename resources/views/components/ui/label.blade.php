@props(['for', 'label' => null, 'error' => null])

<label for="{{ $for }}" class="block text-xs font-bold text-slate-700">
    {{ $label ?? $slot }}
</label>
@if($error)
    <p class="mt-1 text-xs text-rose-600">{{ $error }}</p>
@endif
