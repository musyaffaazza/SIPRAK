<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIPRAK - Portal Siswa')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        .shadow-2xs {
            box-shadow: 0 1px 2px rgba(15, 41, 66, 0.04), 0 6px 18px rgba(15, 41, 66, 0.03);
        }
        a[href], button:not(:disabled), select:not(:disabled) {
            cursor: pointer;
        }
    </style>
</head>
@php
    $siswa = $siswa ?? auth()->user()?->siswa;
    $siswaNama = $siswa?->nama ?? (auth()->user()?->username ?? 'Siswa');
    $siswaInitials = $siswa?->initials ?? strtoupper(substr($siswaNama, 0, 2));
    $siswaKelas = $siswa?->rombel?->nama_kode ?? $siswa?->rombel?->nama_rombel ?? '-';
    $siswaNis = $siswa?->nis ?? '-';
@endphp
<body class="bg-[#f8fafc] text-slate-900 antialiased min-h-screen flex flex-col">

    <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-40">
        <div class="flex items-center gap-3">
            <button type="button"
                    id="siswa-menu-toggle"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d516b]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <a href="{{ route('siswa.dashboard') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('image/logo_skiell.jpeg') }}"
                     alt="Logo SMK Negeri 1 Gunungputri"
                     width="34"
                     height="34"
                     class="w-8 h-8 rounded-full object-cover border border-slate-200 shrink-0"
                     onerror="this.onerror=null; this.src='{{ asset('images/logo.png') }}';">
                <span class="text-base font-extrabold tracking-tight text-[#0f2942]">SIPRAK</span>
            </a>

            <span class="hidden xs:inline-flex items-center px-2 py-0.5 text-[11px] font-semibold bg-slate-50 border border-slate-200 rounded-md text-slate-600">
                Sistem PKL
            </span>
            <span class="hidden sm:block h-4 w-px bg-slate-200" aria-hidden="true"></span>
            <span class="hidden sm:inline text-xs font-medium text-slate-500">SMK Negeri 1 Gunungputri</span>
        </div>

        <div class="flex items-center gap-3 sm:gap-4">
            <div class="relative">
                <button type="button"
                        id="siswa-notif-toggle"
                        aria-label="Notifikasi siswa"
                        aria-expanded="false"
                        class="relative p-2 rounded-xl text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d516b]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-emerald-500 ring-2 ring-white"></span>
                </button>
                <div id="siswa-notif-menu"
                     class="hidden absolute right-0 mt-2 w-72 bg-white border border-slate-200 rounded-2xl shadow-lg p-3.5 z-40 text-xs">
                    <div class="font-bold text-slate-900 pb-2 border-b border-slate-100">Informasi PKL</div>
                    <div class="pt-2.5 space-y-2 text-slate-600">
                        <p>Pastikan absensi masuk dilakukan sebelum pukul <strong class="text-slate-800">08.00 WIB</strong> dan jurnal harian diisi setiap hari kerja.</p>
                        <a href="{{ route('siswa.jurnal') }}" class="inline-block font-bold text-[#1d516b] hover:underline">Buka Jurnal Harian →</a>
                    </div>
                </div>
            </div>

            <a href="{{ route('siswa.profil') }}" class="flex items-center gap-2.5 rounded-xl px-2 py-1.5 hover:bg-slate-50 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d516b]" aria-label="Buka profil siswa">
                @if($siswa?->user?->avatar_url)
                    <img src="{{ asset('storage/' . $siswa->user->avatar_url) }}" alt="Foto {{ $siswaNama }}" width="36" height="36" class="w-9 h-9 rounded-full object-cover border border-slate-200 shrink-0">
                @else
                    <div class="w-9 h-9 rounded-full bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0">
                        {{ $siswaInitials }}
                    </div>
                @endif
                <div class="hidden sm:block text-left">
                    <div class="text-xs font-bold text-slate-900 leading-tight">{{ $siswaNama }}</div>
                    <div class="text-[11px] font-medium text-slate-500 leading-tight mt-0.5">Siswa · {{ $siswaKelas }}</div>
                </div>
            </a>
        </div>
    </header>

    <div id="siswa-backdrop" class="hidden fixed inset-0 bg-slate-900/40 z-20 lg:hidden"></div>

    <div class="flex flex-1 min-h-0">
        <aside id="siswa-sidebar"
               class="fixed inset-y-0 left-0 top-16 z-30 w-60 bg-white border-r border-slate-200 flex flex-col justify-between transform -translate-x-full transition-transform duration-200 lg:sticky lg:top-16 lg:h-[calc(100vh-4rem)] lg:translate-x-0 shrink-0">
            <div class="p-4 overflow-y-auto">
                <p class="px-3 pb-2.5 text-[10px] font-bold tracking-wider uppercase text-slate-400">MENU SISWA</p>
                <nav class="space-y-1" aria-label="Menu Siswa">
                    @php
                        $navItems = [
                            [
                                'route' => 'siswa.dashboard',
                                'active' => request()->routeIs('siswa.dashboard'),
                                'label' => 'Dashboard',
                                'icon' => 'dashboard',
                            ],
                            [
                                'route' => 'siswa.ajukan-pkl',
                                'active' => request()->routeIs('siswa.ajukan-pkl*'),
                                'label' => 'Ajukan PKL',
                                'icon' => 'briefcase',
                            ],
                            [
                                'route' => 'siswa.jurnal',
                                'active' => request()->routeIs('siswa.jurnal*'),
                                'label' => 'Jurnal',
                                'icon' => 'journal',
                            ],
                            [
                                'route' => 'siswa.absensi',
                                'active' => request()->routeIs('siswa.absensi*'),
                                'label' => 'Absensi',
                                'icon' => 'attendance',
                            ],
                            [
                                'route' => 'siswa.nilai',
                                'active' => request()->routeIs('siswa.nilai*'),
                                'label' => 'Nilai',
                                'icon' => 'certificate',
                            ],
                        ];
                    @endphp

                    @foreach($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d516b] {{ $item['active'] ? 'bg-[#eef5f8] text-[#1d516b] font-bold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' }}">
                            <x-icons.icon name="{{ $item['icon'] }}" class="w-4 h-4 shrink-0 {{ $item['active'] ? 'text-[#1d516b]' : 'text-slate-500' }}" />
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach

                    <div class="pt-2 mt-2 border-t border-slate-100">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] font-semibold text-rose-600 hover:bg-rose-50 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-600">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                <span>Keluar Akun</span>
                            </button>
                        </form>
                    </div>
                </nav>
            </div>

        </aside>

        <main class="flex-1 min-w-0 p-5 sm:p-6 lg:p-8">
            <div class="max-w-6xl mx-auto">
                @if(session('success'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800 flex items-center justify-between">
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
            const toggleBtn = document.getElementById('siswa-menu-toggle');
            const sidebar = document.getElementById('siswa-sidebar');
            const backdrop = document.getElementById('siswa-backdrop');
            const notifBtn = document.getElementById('siswa-notif-toggle');
            const notifMenu = document.getElementById('siswa-notif-menu');

            function setSidebar(open) {
                if (!sidebar || !backdrop || !toggleBtn) return;
                sidebar.classList.toggle('-translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
                toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', () => {
                    const isOpen = !sidebar.classList.contains('-translate-x-full');
                    setSidebar(!isOpen);
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', () => setSidebar(false));
            }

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
                        if (notifBtn) notifBtn.setAttribute('aria-expanded', 'false');
                    }
                }
            });
        })();
    </script>
</body>
</html>
