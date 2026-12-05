@props(['title' => 'Memuat halaman...'])

<div {{ $attributes->merge(['class' => 'hidden fixed inset-0 z-[60] items-center justify-center bg-slate-900/30']) }} data-loading-state>
    <div class="rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-xl">
        <div class="flex items-center gap-3 text-xs font-semibold text-slate-700">
            <span class="h-4 w-4 animate-spin rounded-full border-2 border-slate-200 border-t-[#1d516b]"></span>
            <span>{{ $title }}</span>
        </div>
    </div>
</div>
