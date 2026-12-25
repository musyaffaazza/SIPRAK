@props([
    'paginator',
    'label' => 'data',
    'perPageOptions' => [7, 10, 15, 25],
    'wrapperClass' => 'px-5 py-4 bg-slate-50/70 border-t border-slate-100',
])

@php
    $current = $paginator->currentPage();
    $last = max(1, $paginator->lastPage());
    $windowStart = max(2, $current - 1);
    $windowEnd = min($last - 1, $current + 1);
    if ($windowStart === 3) {
        $windowStart = 2;
    }
    if ($windowEnd === $last - 2) {
        $windowEnd = $last - 1;
    }
@endphp

<div
    {{ $attributes->merge(['class' => $wrapperClass . ' flex items-center justify-center sm:justify-end gap-4']) }}
    data-slide-pagination
    data-slide-prev="{{ $paginator->previousPageUrl() ?? '' }}"
    data-slide-next="{{ $paginator->nextPageUrl() ?? '' }}"
>
    <nav aria-label="Navigasi slide {{ $label }}" class="flex items-center gap-1.5">
        @if($paginator->onFirstPage())
            <span class="w-8 h-8 flex items-center justify-center text-slate-400 bg-white border border-slate-200 rounded-lg cursor-not-allowed" aria-disabled="true" aria-label="Sebelumnya"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" aria-label="Sebelumnya" title="Sebelumnya" class="w-8 h-8 flex items-center justify-center text-slate-700 bg-white border border-slate-200 hover:bg-slate-100 rounded-lg transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></a>
        @endif

        @if($current === 1)
                 <span aria-current="page" class="w-8 h-8 flex items-center justify-center text-xs font-bold text-white bg-[#0f2942] rounded-lg">1</span>
        @else
            <a href="{{ $paginator->url(1) }}" class="w-8 h-8 flex items-center justify-center text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-100 rounded-lg transition">1</a>
        @endif

        @if($windowStart > 2)
            <span class="px-1.5 text-xs font-bold text-slate-400">...</span>
        @endif

        @for($page = $windowStart; $page <= $windowEnd; $page++)
            @if($page === $current)
                <span class="w-8 h-8 flex items-center justify-center text-xs font-bold text-white bg-[#0f2942] rounded-lg">{{ $page }}</span>
            @else
                <a href="{{ $paginator->url($page) }}" class="w-8 h-8 flex items-center justify-center text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-100 rounded-lg transition">{{ $page }}</a>
            @endif
        @endfor

        @if($windowEnd < $last - 1)
            <span class="px-1.5 text-xs font-bold text-slate-400">...</span>
        @endif

        @if($last > 1)
            @if($current === $last)
                <span class="w-8 h-8 flex items-center justify-center text-xs font-bold text-white bg-[#0f2942] rounded-lg">{{ $last }}</span>
            @else
                <a href="{{ $paginator->url($last) }}" class="w-8 h-8 flex items-center justify-center text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-100 rounded-lg transition">{{ $last }}</a>
            @endif
        @endif

        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" aria-label="Selanjutnya" title="Selanjutnya" class="w-8 h-8 flex items-center justify-center text-slate-700 bg-white border border-slate-200 hover:bg-slate-100 rounded-lg transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></a>
        @else
            <span class="w-8 h-8 flex items-center justify-center text-slate-400 bg-white border border-slate-200 rounded-lg cursor-not-allowed" aria-disabled="true" aria-label="Selanjutnya"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></span>
        @endif
    </nav>
</div>

@once
<script>
document.addEventListener('keydown', function (e) {
    if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return;
    if (e.target.closest('input, textarea, select, [contenteditable="true"]')) return;
    if (document.querySelector('.fixed.inset-0:not(.hidden):not([style*="display: none"])')) return;
    const nav = document.querySelector('[data-slide-pagination]');
    if (!nav) return;
    const target = e.key === 'ArrowLeft' ? nav.dataset.slidePrev : nav.dataset.slideNext;
    if (target) window.location.href = target;
});
</script>
@endonce
