@props(['title' => 'SIPRAK'])

<header {{ $attributes->merge(['class' => 'sticky top-0 z-40 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6']) }}>
    <div class="flex items-center gap-3">
        <button type="button" data-layout-menu-toggle aria-label="Buka menu navigasi" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden">
            <x-icons.icon name="dashboard" class="h-5 w-5" />
        </button>
        <a href="{{ route('siswa.dashboard') }}" class="flex items-center gap-2.5">
            <img src="{{ asset('image/logo_skiell.jpeg') }}" alt="Logo SIPRAK" width="34" height="34" class="h-8 w-8 rounded-full border border-slate-200 object-cover">
            <span class="text-base font-extrabold tracking-tight text-[#0f2942]">{{ $title }}</span>
        </a>
    </div>
    {{ $slot }}
</header>
