<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIPRAK SMKN 1 GUNUNGPUTRI')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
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
    $headerUser = \Illuminate\Support\Facades\Auth::user() ?: \App\Models\User::where('username', 'admin')->first();
    $headerInitials = strtoupper(substr($headerUser?->username ?? 'AD', 0, 2));
$headerName = $headerUser?->name ?: ($headerUser?->username ?: 'Admin Sistem');
@endphp
<body class="bg-[#f8fafc] text-slate-900 antialiased min-h-screen flex flex-col" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    <a href="#admin-main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-3 focus:text-sm focus:font-bold focus:text-slate-900">Lewati ke konten utama</a>

    <header class="min-h-16 bg-white border-b border-slate-200 px-3 sm:px-6 py-2 flex items-center justify-between gap-2 sticky top-0 z-40">
        <div class="flex items-center gap-3">
<button type="button"
                    @click="sidebarOpen = !sidebarOpen"
                    aria-label="Buka menu navigasi"
                    aria-controls="admin-sidebar"
                    :aria-expanded="sidebarOpen ? 'true' : 'false'"
                    class="lg:hidden inline-flex h-11 w-11 items-center justify-center rounded-lg text-slate-600 hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d516b]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <a href="{{ route('admin.jurusan.index') }}" class="flex items-center gap-2.5">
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

         <div class="flex items-center gap-2 sm:gap-3">
             <button type="button" onclick="toggleTheme()" class="theme-toggle inline-flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50" aria-label="Ganti mode terang atau gelap" title="Ganti mode tampilan">
                 <span class="text-lg" aria-hidden="true">☾</span>
             </button>

            <div class="relative" x-data="{ notifOpen: false }" @keydown.escape.window="notifOpen = false">
                <button type="button"
                        @click="notifOpen = !notifOpen"
                        aria-label="Notifikasi admin"
                        aria-haspopup="true"
                        :aria-expanded="notifOpen ? 'true' : 'false'"
                        class="relative inline-flex h-11 w-11 items-center justify-center rounded-xl text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d516b]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    
                </button>
                <div x-show="notifOpen" x-cloak @click.outside="notifOpen = false"
                     class="absolute right-0 mt-2 w-72 bg-white border border-slate-200 rounded-2xl shadow-lg p-3.5 z-40 text-xs">
                    <div class="font-bold text-slate-900 pb-2 border-b border-slate-100">Informasi Sistem</div>
                    <div class="pt-2.5 space-y-2 text-slate-600">
                        <p>Pantau aktivitas sistem, data master, serta pemetaan pembimbing PKL siswa.</p>
                        <a href="{{ route('admin.log-aktivitas.index') }}" class="inline-block font-bold text-[#1d516b] hover:underline">Buka Log Aktivitas →</a>
                    </div>
                </div>
            </div>

            <a href="{{ route('admin.profile') }}" class="inline-flex min-h-11 items-center gap-2.5 rounded-xl px-2 py-1.5 hover:bg-slate-50 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d516b]" aria-label="Buka profil {{ $headerName }}">
                 <div class="w-9 h-9 rounded-full bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0">
                     {{ $headerInitials }}
                 </div>
                <div class="hidden sm:block text-left">
                    <div class="text-xs font-bold text-slate-900 leading-tight">{{ $headerName }}</div>
                </div>
            </a>
        </div>
    </header>

    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/40 z-20 lg:hidden"></div>

    <div class="flex flex-1 min-h-0">
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 top-16 z-30 w-60 bg-white border-r border-slate-200 flex flex-col justify-between transform transition-transform duration-200 lg:sticky lg:top-16 lg:h-[calc(100vh-4rem)] lg:translate-x-0 shrink-0"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <div class="p-4 overflow-y-auto">
                <p class="px-3 pb-2.5 text-[10px] font-bold tracking-wider uppercase text-slate-400">MENU ADMIN</p>
                <nav class="space-y-1" aria-label="Menu Admin">
                    <a href="{{ route('admin.jurusan.index') }}"
                       class="flex min-h-11 items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition {{ request()->routeIs('admin.jurusan.*') ? 'bg-[#eef5f8] text-[#1d516b] font-bold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.jurusan.*') ? 'text-[#1d516b]' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                        </svg>
                        <span>Master Data Jurusan</span>
                    </a>

                    <a href="{{ route('admin.rombel.index') }}"
                       class="flex min-h-11 items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition {{ request()->routeIs('admin.rombel.*') ? 'bg-[#eef5f8] text-[#1d516b] font-bold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.rombel.*') ? 'text-[#1d516b]' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                        <span>Master Data Rombel</span>
                    </a>

                    <a href="{{ route('admin.siswa.index') }}"
                       class="flex min-h-11 items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition {{ request()->routeIs('admin.siswa.*') ? 'bg-[#eef5f8] text-[#1d516b] font-bold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.siswa.*') ? 'text-[#1d516b]' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span>Master Data Siswa</span>
                    </a>

                    <a href="{{ route('admin.guru.index') }}"
                       class="flex min-h-11 items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition {{ request()->routeIs('admin.guru.*') ? 'bg-[#eef5f8] text-[#1d516b] font-bold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.guru.*') ? 'text-[#1d516b]' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>Master Data Guru</span>
                    </a>

                    <a href="{{ route('admin.industri.index') }}"
                       class="flex min-h-11 items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition {{ request()->routeIs('admin.industri.*') ? 'bg-[#eef5f8] text-[#1d516b] font-bold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.industri.*') ? 'text-[#1d516b]' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>Master Data Industri</span>
                    </a>

                    <a href="{{ route('admin.mapping-pembimbing.index') }}"
                       class="flex min-h-11 items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition {{ request()->routeIs('admin.mapping-pembimbing.*') ? 'bg-[#eef5f8] text-[#1d516b] font-bold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.mapping-pembimbing.*') ? 'text-[#1d516b]' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                        </svg>
                        <span>Mapping Pembimbing</span>
                    </a>

                    <a href="{{ route('admin.log-aktivitas.index') }}"
                       class="flex min-h-11 items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition {{ request()->routeIs('admin.log-aktivitas.*') ? 'bg-[#eef5f8] text-[#1d516b] font-bold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.log-aktivitas.*') ? 'text-[#1d516b]' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Log Aktivitas</span>
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-slate-100 shrink-0">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex min-h-11 items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] font-semibold text-rose-600 hover:bg-rose-50 transition">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar Akun</span>
                    </button>
                </form>
            </div>
        </aside>

        <main id="admin-main" class="flex-1 min-w-0 p-4 sm:p-6 md:p-8">
            <div class="w-full">
                @if(session('success'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800 flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup pesan" class="text-emerald-600 hover:text-emerald-800 font-bold">×</button>
                    </div>
                @endif

                @if(session('info'))
                    <div role="alert" class="mb-5 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-xs font-semibold text-blue-800 flex items-center justify-between">
                        <span>{{ session('info') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup pesan" class="text-blue-600 hover:text-blue-800 font-bold">×</button>
                    </div>
                @endif

                @if(isset($errors) && $errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-800">
                        {{ $errors->first() }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <div id="deleteConfirmModal" class="fixed inset-0 z-[100] hidden" role="alertdialog" aria-modal="true" aria-labelledby="deleteConfirmTitle" aria-describedby="deleteConfirmMessage">
        <div data-delete-cancel class="absolute inset-0 bg-slate-900/60"></div>
        <div class="relative flex min-h-screen items-center justify-center p-4">
            <div class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-6 text-center shadow-2xl sm:p-8">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-50 text-rose-600">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" /></svg>
                </div>
                <h2 id="deleteConfirmTitle" class="mt-4 text-lg font-extrabold text-slate-900">Hapus Data?</h2>
                <p id="deleteConfirmMessage" class="mt-2 text-sm leading-relaxed text-slate-500">Data yang dihapus tidak dapat dipulihkan.</p>
                <div class="mt-7 flex gap-3">
                    <button type="button" data-delete-cancel class="flex-1 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-100">Batal</button>
                    <button id="deleteConfirmSubmit" type="button" class="flex-1 rounded-xl bg-rose-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-rose-700">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const modal = document.getElementById('deleteConfirmModal');
            const message = document.getElementById('deleteConfirmMessage');
            const submit = document.getElementById('deleteConfirmSubmit');
            let pendingForm = null;

            const close = () => {
                modal.classList.add('hidden');
                if (pendingForm?.dataset.deleteTemporary === 'true') pendingForm.remove();
                pendingForm = null;
            };

            window.confirmDeleteAction = (form, text = 'Data yang dihapus tidak dapat dipulihkan.') => {
                pendingForm = form;
                message.textContent = text;
                modal.classList.remove('hidden');
                submit.focus();
                return false;
            };

            modal.querySelectorAll('[data-delete-cancel]').forEach((button) => button.addEventListener('click', close));
            submit.addEventListener('click', () => {
                const form = pendingForm;
                pendingForm = null;
                modal.classList.add('hidden');
                form?.submit();
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) close();
            });
        })();
    </script>

    <script>
        (() => {
            let activeDialog = null;
            let opener = null;
            const focusable = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';
            const closeDialog = () => {
                if (!activeDialog) return;
                const close = activeDialog.querySelector('[data-dialog-close]');
                close?.click();
                opener?.focus();
                activeDialog = null;
                opener = null;
            };
            const sync = () => {
                document.querySelectorAll('[role="dialog"] button').forEach((button) => {
                    if (button.getAttribute('aria-label')?.toLowerCase().includes('tutup') || button.textContent.trim() === '×') button.dataset.dialogClose = 'true';
                });
                const dialogs = [...document.querySelectorAll('[role="dialog"][aria-modal="true"]')].filter((dialog) => {
                    const style = getComputedStyle(dialog);
                    return style.display !== 'none' && style.visibility !== 'hidden';
                });
                const next = dialogs.at(-1);
                if (next === activeDialog) return;
                if (next) {
                    activeDialog = next;
                    opener = document.activeElement;
                    requestAnimationFrame(() => next.querySelector(focusable)?.focus());
                } else {
                    const previousOpener = opener;
                    activeDialog = null;
                    opener = null;
                    previousOpener?.focus();
                }
            };
            document.addEventListener('keydown', (event) => {
                if (!activeDialog) return;
                if (event.key === 'Escape') {
                    event.preventDefault();
                    closeDialog();
                    return;
                }
                if (event.key !== 'Tab') return;
                const items = [...activeDialog.querySelectorAll(focusable)];
                if (!items.length) return;
                const first = items[0];
                const last = items.at(-1);
                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            });
            new MutationObserver(sync).observe(document.body, { attributes: true, subtree: true, attributeFilter: ['style', 'class'] });
            document.addEventListener('click', (event) => {
                const button = event.target.closest('[data-dialog-close]');
                if (button && activeDialog) {
                    opener?.focus();
                    activeDialog = null;
                    opener = null;
                }
            });
            sync();
        })();
    </script>
    @stack('scripts')
</body>
</html>
