<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIPRAK - Guru Pembimbing')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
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
    </style>
</head>
@php
    $guruUser = auth()->user();
    $guruProfile = $guruUser?->guru;
    $guruNama = $guruProfile?->nama ?? ($guruUser?->username ?? 'Guru Pembimbing');
    $guruNip = $guruProfile?->nip ?? '-';
    $guruInitials = $guruProfile?->initials ?? strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $guruNama) ?: 'GP', 0, 2));
    $guruAvatar = $guruUser?->avatar_url ? asset('storage/' . $guruUser->avatar_url) : ($guruProfile?->avatar_url ? asset('storage/' . $guruProfile->avatar_url) : null);
@endphp
<body class="bg-[#f8fafc] text-slate-900 antialiased min-h-screen flex flex-col">

    <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-40">
        <div class="flex items-center gap-3">
            <button type="button"
                    id="pembimbing-menu-toggle"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d516b]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <a href="{{ route('pembimbing.murid.index') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('image/logo_skiell.jpeg') }}"
                     alt="Logo SMK Negeri 1 Gunungputri"
                     width="34"
                     height="34"
                     class="w-8 h-8 rounded-full object-cover border border-slate-200 shrink-0"
                     onerror="this.onerror=null; this.src='{{ asset('images/logo.png') }}';">
                <span class="text-base font-extrabold tracking-tight text-[#0f2942]">SIPRAK</span>
            </a>

            <span class="hidden sm:block h-4 w-px bg-slate-200" aria-hidden="true"></span>
            <span class="hidden sm:inline text-xs font-medium text-slate-500">SMK Negeri 1 Gunungputri</span>
        </div>

         <div class="flex items-center gap-3 sm:gap-4">
             <button type="button" onclick="toggleTheme()" class="theme-toggle h-10 w-10 rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50" aria-label="Ganti mode terang atau gelap" title="Ganti mode tampilan">
                 <span class="text-lg" aria-hidden="true">☾</span>
             </button>

            <div class="relative">
                <button type="button"
                        id="pembimbing-notif-toggle"
                        aria-label="Notifikasi pembimbing"
                        aria-expanded="false"
                        class="relative p-2 rounded-xl text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d516b]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-emerald-500 ring-2 ring-white"></span>
                </button>
                <div id="pembimbing-notif-menu"
                     class="hidden absolute right-0 mt-2 w-72 bg-white border border-slate-200 rounded-2xl shadow-lg p-3.5 z-40 text-xs">
                    <div class="font-bold text-slate-900 pb-2 border-b border-slate-100">Aktivitas Bimbingan</div>
                    <div class="pt-2.5 space-y-2 text-slate-600">
                        <p>Periksa jurnal harian serta verifikasi kehadiran siswa binaan Anda secara berkala.</p>
                        <a href="{{ route('pembimbing.jurnal.index') }}" class="inline-block font-bold text-[#1d516b] hover:underline">Buka Jurnal Murid →</a>
                    </div>
                </div>
            </div>

            <a href="{{ route('pembimbing.profile') }}" class="flex items-center gap-2.5 rounded-xl px-2 py-1.5 hover:bg-slate-50 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d516b]" aria-label="Buka profil {{ $guruNama }}">
                @if($guruAvatar)
                    <img src="{{ $guruAvatar }}" alt="Foto {{ $guruNama }}" width="36" height="36" class="w-9 h-9 rounded-full object-cover border border-slate-200 shrink-0">
                @else
                    <div class="w-9 h-9 rounded-full bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0">
                        {{ $guruInitials }}
                    </div>
                @endif
                <div class="hidden sm:block text-left">
                    <div class="text-xs font-bold text-slate-900 leading-tight">{{ $guruNama }}</div>
                    <div class="text-[11px] font-medium text-slate-500 leading-tight mt-0.5">Pembimbing PKL · NIP {{ $guruNip }}</div>
                </div>
            </a>
        </div>
    </header>

    <div id="pembimbing-backdrop" class="hidden fixed inset-0 bg-slate-900/40 z-20 lg:hidden"></div>

    <div class="flex flex-1 min-h-0">
        <aside id="pembimbing-sidebar"
               class="fixed inset-y-0 left-0 top-16 z-30 w-60 bg-white border-r border-slate-200 flex flex-col justify-between transform -translate-x-full transition-transform duration-200 lg:sticky lg:top-16 lg:h-[calc(100vh-4rem)] lg:translate-x-0 shrink-0">
            <div class="p-4 overflow-y-auto">
                <p class="px-3 pb-2.5 text-[10px] font-bold tracking-wider uppercase text-slate-400">MENU PEMBIMBING</p>
                <nav class="space-y-1" aria-label="Menu Pembimbing">
                    <a href="{{ route('pembimbing.murid.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition {{ request()->routeIs('pembimbing.murid.*') ? 'bg-[#eef5f8] text-[#1d516b] font-bold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('pembimbing.murid.*') ? 'text-[#1d516b]' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Daftar Murid</span>
                    </a>

                    <a href="{{ route('pembimbing.jurnal.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition {{ request()->routeIs('pembimbing.jurnal.*') ? 'bg-[#eef5f8] text-[#1d516b] font-bold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('pembimbing.jurnal.*') ? 'text-[#1d516b]' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span>Jurnal Murid</span>
                    </a>

                    <a href="{{ route('pembimbing.absensi.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition {{ request()->routeIs('pembimbing.absensi.*') ? 'bg-[#eef5f8] text-[#1d516b] font-bold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('pembimbing.absensi.*') ? 'text-[#1d516b]' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                        <span>Absensi Murid</span>
                    </a>

                    <a href="{{ route('pembimbing.nilai.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition {{ request()->routeIs('pembimbing.nilai.*') ? 'bg-[#eef5f8] text-[#1d516b] font-bold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('pembimbing.nilai.*') ? 'text-[#1d516b]' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                        <span>Beri Nilai</span>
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
                    <div id="success-toast" role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800 flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup pesan" class="text-emerald-600 hover:text-emerald-800 font-bold">×</button>
                    </div>
                @endif
                @if(session('info'))
                    <div role="alert" class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs font-semibold text-amber-800 flex items-center justify-between">
                        <span>{{ session('info') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup pesan" class="text-amber-700 hover:text-amber-900 font-bold">×</button>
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

    <script>
        (function () {
            const toggleBtn = document.getElementById('pembimbing-menu-toggle');
            const sidebar = document.getElementById('pembimbing-sidebar');
            const backdrop = document.getElementById('pembimbing-backdrop');
            const notifBtn = document.getElementById('pembimbing-notif-toggle');
            const notifMenu = document.getElementById('pembimbing-notif-menu');

            function setSidebar(open) {
                if (!sidebar || !backdrop || !toggleBtn) return;
                sidebar.classList.toggle('-translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
                toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            toggleBtn?.addEventListener('click', () => {
                const isOpen = !sidebar.classList.contains('-translate-x-full');
                setSidebar(!isOpen);
            });

            backdrop?.addEventListener('click', () => setSidebar(false));

            if (notifBtn && notifMenu) {
                notifBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const hidden = notifMenu.classList.toggle('hidden');
                    notifBtn.setAttribute('aria-expanded', hidden ? 'false' : 'true');
                });
                document.addEventListener('click', (e) => {
                    if (!notifMenu.contains(e.target) && !notifBtn.contains(e.target)) {
                        notifMenu.classList.add('hidden');
                        notifBtn.setAttribute('aria-expanded', 'false');
                    }
                });
            }

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    setSidebar(false);
                    if (notifMenu && !notifMenu.classList.contains('hidden')) {
                        notifMenu.classList.add('hidden');
                        notifBtn?.setAttribute('aria-expanded', 'false');
                    }
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
