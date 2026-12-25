@props(['title' => 'SIPRAK'])

<header {{ $attributes->merge(['class' => 'sticky top-0 z-40 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6']) }}>
    <div class="flex items-center gap-3">
        <button type="button" data-layout-menu-toggle aria-label="Buka menu navigasi" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden">
            <x-icons.icon name="dashboard" class="h-5 w-5" />
        </button>
        <a href="{{ route('siswa.dashboard') }}" class="flex items-center gap-2.5">
            <img src="{{ asset('images/logo-siprak.png') }}" alt="Logo SIPRAK" width="36" height="36" class="h-9 w-9 object-contain shrink-0">
            <span class="text-base font-extrabold tracking-tight text-[#0f2942]">{{ $title }}</span>
        </a>
    </div>
    {{ $slot }}
</header>
