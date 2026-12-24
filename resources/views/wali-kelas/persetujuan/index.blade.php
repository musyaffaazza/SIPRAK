@extends('layouts.wali-kelas')

@section('title', 'Persetujuan PKL Siswa — ' . ($rombelAktifNama ?? 'XII RPL 2') . ' | SIPRAK')

@section('content')
@php $isPending = $activeTab === 'menunggu'; @endphp
<div class="space-y-4">
    <nav class="flex items-center gap-2 text-xs font-semibold text-slate-400"><span class="text-slate-500">Wali Kelas</span><span>›</span><span class="text-slate-500">Rombel {{ $rombelAktifNama }}</span><span>›</span><span class="text-slate-900">Persetujuan PKL</span></nav>

    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
        <div><h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900">Persetujuan PKL Siswa</h1><p class="mt-1 max-w-3xl text-xs leading-relaxed text-slate-500">Tinjau dan setujui berkas pengajuan Praktik Kerja Lapangan kelas {{ $rombelAktifNama }} sebelum diteruskan ke Kaprog.</p></div>
        @if($menungguTabCount > 0)
            <form action="{{ route('wali-kelas.persetujuan.batch-approve') }}" method="POST">@csrf<button class="inline-flex items-center gap-2 rounded-xl bg-[#061b31] px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-[#0f2942]">✥ Setujui Semua ({{ $menungguTabCount }} Berkas)</button></form>
        @endif
    </div>

    <div class="flex flex-col gap-3 border-b border-slate-200 pb-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="inline-flex w-fit items-center gap-1 rounded-xl bg-[#eef3fc] p-1 text-xs font-bold">
            <a href="{{ route('wali-kelas.persetujuan.index', ['tab' => 'menunggu']) }}" class="rounded-lg px-4 py-2 {{ $isPending ? 'bg-white text-slate-950 shadow-sm' : 'text-slate-600' }}">Menunggu Tinjauan ({{ $menungguTabCount }})</a>
            <a href="{{ route('wali-kelas.persetujuan.index', ['tab' => 'semua']) }}" class="rounded-lg px-4 py-2 {{ $activeTab === 'semua' ? 'bg-white text-slate-950 shadow-sm' : 'text-slate-600' }}">Semua ({{ $menungguTabCount + $disetujuiTabCount + $ditolakTabCount }})</a>
            <a href="{{ route('wali-kelas.persetujuan.index', ['tab' => 'disetujui']) }}" class="rounded-lg px-4 py-2 {{ $activeTab === 'disetujui' ? 'bg-white text-slate-950 shadow-sm' : 'text-slate-600' }}">Sudah Disetujui ({{ $disetujuiTabCount }})</a>
        </div>
        @if($menungguTabCount > 0)<div class="flex items-center gap-2 text-xs text-slate-600"><span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>{{ $menungguTabCount }} berkas memerlukan verifikasi Anda</div>@endif
    </div>

    <form method="GET" action="{{ route('wali-kelas.persetujuan.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <input type="hidden" name="tab" value="{{ $activeTab }}">
        <div class="relative w-full max-w-md">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">⌕</span>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa atau NISN..." class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-4 text-xs text-slate-800 shadow-2xs outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/10">
        </div>
        <button type="submit" class="rounded-xl bg-[#0f2942] px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-slate-800">Cari Siswa</button>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
        <div class="overflow-x-auto"><table class="w-full min-w-[900px] text-left">
            <thead class="bg-[#eef3fc] text-[11px] font-bold uppercase tracking-wider text-slate-500"><tr><th class="px-5 py-3.5">Nama Siswa / NISN</th><th class="px-5 py-3.5">Mitra Industri & Pembimbing</th><th class="px-5 py-3.5">Berkas Pengajuan</th><th class="px-5 py-3.5">Status</th><th class="px-5 py-3.5 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($pengajuans as $p)
                @php $siswa = $p->siswa; $ind = $p->industri; $name = $siswa?->nama ?? 'Siswa PKL'; $initials = collect(explode(' ', $name))->filter()->map(fn($word) => strtoupper(substr($word, 0, 1)))->take(2)->join(''); $pending = in_array($p->status, ['menunggu_walikelas', 'menunggu'], true); $approved = in_array($p->status, ['disetujui', 'menunggu_kaprog', 'menunggu_hubinmas'], true); @endphp
                <tr class="align-middle hover:bg-slate-50/70">
                    <td class="px-5 py-4"><div class="flex items-center gap-3"><div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-sky-100 text-xs font-extrabold text-sky-700">{{ $initials ?: 'S' }}</div><div><div class="text-sm font-bold text-slate-900">{{ $name }}</div><div class="mt-0.5 font-mono text-xs text-slate-500">NISN: {{ $siswa?->nisn ?? '-' }}</div></div></div></td>
                    <td class="px-5 py-4"><div class="text-sm font-bold text-slate-900">{{ $ind?->nama ?? 'Mitra Industri' }}</div><div class="mt-0.5 text-xs text-slate-500">{{ $ind?->bidang_usaha ?? 'Teknologi Informasi' }} · Pembimbing: <span class="text-slate-800">{{ $p->penugasan?->pembimbing?->nama ?? 'Belum Ditugaskan' }}</span></div></td>
                    <td class="px-5 py-4"><div class="flex items-start gap-1.5 text-sm font-semibold text-slate-900">▤ <span>Form 1A & Surat Ketersediaan</span></div><div class="mt-0.5 text-xs text-slate-500">Kesesuaian: <span class="text-emerald-700">98% Relevan</span></div></td>
                    <td class="px-5 py-4">@if($pending)<span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700"><span class="h-2 w-2 rounded-full bg-amber-500"></span>Menunggu Tinjauan</span>@elseif($approved)<span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Sudah Disetujui</span>@else<span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-rose-700">Ditolak</span>@endif</td>
                    <td class="px-5 py-4 text-right whitespace-nowrap">@if($pending)<a href="{{ route('wali-kelas.persetujuan.show', $p->uuid ?? $p->id) }}" class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-xl bg-amber-600 px-3.5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-amber-700"><svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg><span>Tinjau Berkas</span></a>@else<a href="{{ route('wali-kelas.persetujuan.show', $p->uuid ?? $p->id) }}" class="text-xs font-bold text-slate-900 hover:text-sky-700">Detail Murid →</a>@endif</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-12 text-center text-xs text-slate-500">Tidak ada berkas pada tab ini.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <x-slide-pagination
            :paginator="$pengajuans"
            :label="'siswa kelas ' . $rombelAktifNama"
            wrapper-class="px-5 py-3.5 bg-[#eef3fc]"
        />
    </div>

    <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white px-5 py-3.5 text-xs text-slate-600 shadow-2xs"><span>✓ Tervalidasi dengan e-Sign digital resmi <strong class="text-slate-900">SMK Negeri 1 Gunungputri</strong> sesuai pedoman vokasi Kemendikbudristek RI.</span><a href="{{ route('wali-kelas.murid.export') }}" class="rounded-lg bg-[#e5edff] px-3.5 py-2 font-bold text-slate-800">↓ Unduh Rekap Form 1A</a></div>
</div>
@endsection
