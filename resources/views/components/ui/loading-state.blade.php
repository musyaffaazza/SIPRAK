@props(['title' => 'Memuat data...', 'message' => 'Mohon tunggu sebentar.'])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-slate-200 bg-white px-6 py-12 text-center']) }} role="status" aria-live="polite">
    <span class="mx-auto block h-6 w-6 animate-spin rounded-full border-2 border-slate-200 border-t-[#1d516b]" aria-hidden="true"></span>
    <h3 class="mt-4 text-sm font-extrabold text-slate-800">{{ $title }}</h3>
    <p class="mt-2 text-xs text-slate-500">{{ $message }}</p>
</div>
