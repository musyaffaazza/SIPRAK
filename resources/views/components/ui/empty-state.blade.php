@props([
    'title' => 'Tidak ada data',
    'message' => 'Belum ada data untuk ditampilkan.',
    'action' => null,
    'actionLabel' => null,
])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center']) }} role="status">
    <h3 class="text-sm font-extrabold text-slate-800">{{ $title }}</h3>
    <p class="mx-auto mt-2 max-w-md text-xs leading-relaxed text-slate-500">{{ $message }}</p>
    @if($action && $actionLabel)
        <a href="{{ $action }}" class="mt-4 inline-flex min-h-11 items-center justify-center rounded-xl bg-[#1d516b] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#153e52]">
            {{ $actionLabel }}
        </a>
    @endif
</div>
