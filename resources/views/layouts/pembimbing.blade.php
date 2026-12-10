<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pembimbing PKL')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>body{font-family:'Plus Jakarta Sans',sans-serif}</style>
</head>
<body class="bg-slate-50 text-slate-900">
<header class="h-20 bg-white border-b flex items-center justify-between px-8">
    <div class="flex items-center gap-3"><img src="{{ asset('image/logo_skiell.jpeg') }}" class="w-10 h-10 rounded-full"><div><b class="text-xl text-[#0f2942]">SIPRAK</b><span class="ml-2 px-2 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-bold">GURU PEMBIMBING</span><p class="text-xs text-slate-400">SMKN 1 Gunungputri · Kab. Bogor</p></div></div>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-sm text-red-600">Keluar</button></form>
</header>
<div class="flex min-h-[calc(100vh-5rem)]">
    <aside class="w-64 bg-white border-r p-5"><p class="text-xs font-bold tracking-wider text-slate-400 mb-4">MENU PEMBIMBING</p>@foreach([['pembimbing.murid.index','Daftar Murid'],['pembimbing.jurnal.index','Jurnal Murid'],['pembimbing.absensi.index','Absensi Murid'],['pembimbing.nilai.index','Beri Nilai']] as [$route,$label])<a href="{{ route($route) }}" class="block rounded-xl px-4 py-3 mb-1 {{ request()->routeIs($route) ? 'bg-[#0f2942] text-white font-bold' : 'text-slate-600' }}">{{ $label }}</a>@endforeach</aside>
    <main class="flex-1 p-8 max-w-7xl">
        @if(session('success'))
            <div id="success-toast" role="status" class="mb-5 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-white px-4 py-3 text-emerald-800 shadow-lg shadow-emerald-900/5 transition duration-300" style="animation: toast-in .25s ease-out">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600" aria-hidden="true">✓</span>
                <span class="font-semibold">{{ session('success') }}</span>
                <button type="button" onclick="document.getElementById('success-toast').remove()" class="ml-auto rounded-lg p-1 text-emerald-500 transition hover:bg-emerald-50 hover:text-emerald-700" aria-label="Tutup notifikasi">×</button>
            </div>
            <style>@keyframes toast-in{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}</style>
            <script>setTimeout(() => document.getElementById('success-toast')?.remove(), 3000);</script>
        @endif
        @if($errors->any())<div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-rose-800">{{ $errors->first() }}</div>@endif
        @yield('content')
    </main>
</div>
</body></html>
