@props(['active' => false])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] font-medium transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d516b] ' . ($active ? 'bg-[#eef5f8] text-[#1d516b] font-bold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900')]) }}>
    @isset($icon)
        <span class="shrink-0">{{ $icon }}</span>
    @endisset
    <span>{{ $slot }}</span>
</a>
