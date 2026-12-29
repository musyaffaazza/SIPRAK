<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIPRAK - Hubin')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-siprak.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        [x-cloak] { display: none !important; }
        .shadow-2xs {
            box-shadow: 0 1px 2px rgba(15, 41, 66, 0.04), 0 6px 18px rgba(15, 41, 66, 0.03);
        }
        a[href], button:not(:disabled), select:not(:disabled) { cursor: pointer; }
        main table th { white-space: nowrap; }
        main table td { vertical-align: middle; }
    </style>
</head>
@php
    $hubinUser = auth()->user();
    $hubinGuru = $hubinUser?->guru;
    $hubinNama = $hubinGuru?->nama ?? ($hubinUser?->username ?? 'Koordinator Hubin');
    $hubinInitials = $hubinGuru?->initials ?? strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $hubinNama) ?: 'HB', 0, 2));
    $hubinAvatar = $hubinUser?->avatar_url ? asset('storage/' . $hubinUser->avatar_url) : ($hubinGuru?->avatar_url ? asset('storage/' . $hubinGuru->avatar_url) : null);
@endphp
<body class="bg-[#f8fafc] text-slate-900 antialiased min-h-screen flex flex-col" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">

    <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-40">
        <div class="flex items-center gap-3">
            <button type="button"
                    @click="sidebarOpen = !sidebarOpen"
                    aria-label="Buka menu navigasi"
                    :aria-expanded="sidebarOpen ? 'true' : 'false'"
                    class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0f2942]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <a href="{{ route('hubin.persetujuan.index') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-siprak.png') }}"
                     alt="Logo SIPRAK SMK Negeri 1 Gunungputri"
                     width="36"
                     height="36"
                     class="w-9 h-9 object-contain shrink-0">
                <span class="text-base font-extrabold tracking-tight text-[#0f2942]">SIPRAK</span>
            </a>

            <span class="hidden sm:block h-4 w-px bg-slate-200" aria-hidden="true"></span>
            <span class="hidden sm:inline text-xs font-medium text-slate-500">SMK Negeri 1 Gunungputri</span>
        </div>

        <div class="flex items-center gap-3 sm:gap-4">
            <button type="button" onclick="toggleTheme()" class="theme-toggle h-10 w-10 rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50" aria-label="Ganti mode terang atau gelap" title="Ganti mode tampilan">
                <span class="text-lg" aria-hidden="true">&#9790;</span>
            </button>

            <a href="{{ route('hubin.profile') }}" class="flex items-center gap-2.5 rounded-xl px-2 py-1.5 hover:bg-slate-50 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0f2942]" aria-label="Buka profil {{ $hubinNama }}">
                @if($hubinAvatar)
                    <img src="{{ $hubinAvatar }}" alt="Foto {{ $hubinNama }}" width="36" height="36" class="w-9 h-9 rounded-full object-cover border border-slate-200 shrink-0">
                @else
                    <div class="w-9 h-9 rounded-full bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0">
                        {{ $hubinInitials }}
                    </div>
                @endif
                <div class="hidden sm:block text-left">
                    <div class="text-xs font-bold text-slate-900 leading-tight">{{ $hubinNama }}</div>
                    <div class="text-[11px] font-medium text-slate-500 leading-tight mt-0.5">Pokja Hubin</div>
                </div>
            </a>
        </div>
    </header>

    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/40 z-20 lg:hidden"></div>

    <div class="flex flex-1 min-h-0">
        <aside class="fixed inset-y-0 left-0 top-16 z-30 w-60 bg-white border-r border-slate-200 flex flex-col justify-between transform transition-transform duration-200 lg:sticky lg:top-16 lg:h-[calc(100vh-4rem)] lg:translate-x-0 shrink-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <div class="p-4 overflow-y-auto">
                <p class="px-3 pb-2.5 text-[10px] font-bold tracking-wider uppercase text-slate-400">MENU HUBIN</p>
                <nav class="space-y-1" aria-label="Menu Hubin">
                    <a href="{{ route('hubin.persetujuan.index') }}"
                       class="flex min-h-11 items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition {{ request()->routeIs('hubin.persetujuan.*') ? 'bg-[#eef5f8] text-[#1d516b] font-bold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('hubin.persetujuan.*') ? 'text-[#1d516b]' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Persetujuan Akhir</span>
                    </a>

                    <a href="{{ route('hubin.monitoring.index') }}"
                       class="flex min-h-11 items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition {{ request()->routeIs('hubin.monitoring.*') ? 'bg-[#eef5f8] text-[#1d516b] font-bold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('hubin.monitoring.*') ? 'text-[#1d516b]' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Monitoring Siswa</span>
                    </a>

                    <a href="{{ route('hubin.industri.index') }}"
                       class="flex min-h-11 items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition {{ request()->routeIs('hubin.industri.*') ? 'bg-[#eef5f8] text-[#1d516b] font-bold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('hubin.industri.*') ? 'text-[#1d516b]' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>Mitra &amp; MoU</span>
                    </a>

                    <a href="{{ route('hubin.laporan.index') }}"
                       class="flex min-h-11 items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition {{ request()->routeIs('hubin.laporan.*') ? 'bg-[#eef5f8] text-[#1d516b] font-bold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('hubin.laporan.*') ? 'text-[#1d516b]' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Rekap &amp; Laporan</span>
                    </a>

                    <a href="{{ route('hubin.surat.index') }}"
                       class="flex min-h-11 items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition {{ request()->routeIs('hubin.surat.*') ? 'bg-[#eef5f8] text-[#1d516b] font-bold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('hubin.surat.*') ? 'text-[#1d516b]' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Surat &amp; Dokumen</span>
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-slate-100 shrink-0">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] font-semibold text-rose-600 hover:bg-rose-50 transition">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar Akun</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 min-w-0 p-5 sm:p-6 md:p-8">
            <div class="w-full">
                @if(session('success'))
                    <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800 flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup pesan" class="text-emerald-600 hover:text-emerald-800 font-bold">x</button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-800">
                        {{ $errors->first() }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
