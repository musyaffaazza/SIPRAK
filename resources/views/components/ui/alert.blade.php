@props(['message' => session('success'), 'type' => 'success'])

@if($message)
    @php
        $styles = [
            'success' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
            'error' => 'bg-rose-50 border-rose-200 text-rose-800',
            'info' => 'bg-sky-50 border-sky-200 text-sky-800',
        ];
    @endphp
    <div {{ $attributes->merge(['class' => 'mb-5 flex items-center justify-between rounded-xl border px-4 py-3 text-xs font-semibold ' . ($styles[$type] ?? $styles['info'])]) }}>
        <span>{{ $message }}</span>
        <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi" class="ml-3 font-bold opacity-70 hover:opacity-100">×</button>
    </div>
@endif
