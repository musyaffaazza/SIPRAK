@props([
    'paginator',
    'label' => 'data',
    'perPageOptions' => [7, 10, 15, 25],
    'wrapperClass' => 'px-5 py-4 bg-slate-50/70 border-t border-slate-100',
])

@php
    $current = $paginator->currentPage();
    $last = max(1, $paginator->lastPage());
    $perPage = $paginator->perPage();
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
    {{ $attributes->merge(['class' => $wrapperClass . ' flex flex-col sm:flex-row items-center justify-between gap-4']) }}
    data-slide-pagination
    data-slide-prev="{{ $paginator->previousPageUrl() ?? '' }}"
    data-slide-next="{{ $paginator->nextPageUrl() ?? '' }}"
>
    <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 font-medium">
        <span>
            Menampilkan <b class="text-slate-800">{{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }}</b> dari <b class="text-slate-800">{{ $paginator->total() }}</b> {{ $label }}
        </span>
        <span class="px-2.5 py-1 rounded-full bg-white border border-slate-200 text-slate-700 font-bold">
            Slide {{ $current }} / {{ $last }}
        </span>
        @if(!empty($perPageOptions))
            <label class="inline-flex items-center gap-1.5">
                <span class="text-slate-400">Tampil:</span>
                <select
                    onchange="(function(s){const u=new URL(location.href);u.searchParams.set('per_page',s.value);u.searchParams.delete('page');location.href=u.toString();})(this)"
                    class="bg-white border border-slate-200 rounded-lg px-2 py-1 text-xs font-semibold text-slate-700 outline-none focus:ring-2 focus:ring-sky-500 cursor-pointer"
                >
                    @foreach($perPageOptions as $size)
                        <option value="{{ $size }}" {{ $perPage == $size ? 'selected' : '' }}>{{ $size }} / slide</option>
                    @endforeach
                </select>
            </label>
        @endif
    </div>

    <nav aria-label="Navigasi slide {{ $label }}" class="flex items-center gap-1.5">
        @if($paginator->onFirstPage())
            <span class="px-3 py-1.5 text-xs font-semibold text-slate-400 bg-white border border-slate-200 rounded-lg cursor-not-allowed">‹ Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="px-3 py-1.5 text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-100 rounded-lg transition">‹ Sebelumnya</a>
        @endif

        @if($current === 1)
            <span class="w-8 h-8 flex items-center justify-center text-xs font-bold text-white bg-[#0f2942] rounded-lg">1</span>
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
            <a href="{{ $paginator->nextPageUrl() }}" class="px-3 py-1.5 text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-100 rounded-lg transition">Selanjutnya ›</a>
        @else
            <span class="px-3 py-1.5 text-xs font-semibold text-slate-400 bg-white border border-slate-200 rounded-lg cursor-not-allowed">Selanjutnya ›</span>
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
