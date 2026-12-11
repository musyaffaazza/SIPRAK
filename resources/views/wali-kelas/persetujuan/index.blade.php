@extends('layouts.wali-kelas')

@section('title', 'Persetujuan PKL Siswa — ' . ($rombelAktifNama ?? 'XII RPL 2') . ' | SIPRAK')

@section('content')
@php $isPending = $activeTab === 'menunggu'; @endphp
<div class="space-y-5">
    <nav class="flex items-center gap-2 text-sm font-semibold text-slate-400"><span class="text-slate-500">Wali Kelas</span><span>›</span><span class="text-slate-500">Rombel {{ $rombelAktifNama }}</span><span>›</span><span class="text-slate-900">Persetujuan PKL</span></nav>

    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
        <div><h1 class="text-3xl font-extrabold tracking-tight text-slate-950">Persetujuan PKL Siswa</h1><p class="mt-2 max-w-4xl text-base leading-7 text-slate-600">Tinjau dan setujui berkas pengajuan Praktik Kerja Lapangan kelas {{ $rombelAktifNama }} sebelum diteruskan ke Kaprog.</p></div>
        @if($menungguTabCount > 0)
            <form action="{{ route('wali-kelas.persetujuan.batch-approve') }}" method="POST">@csrf<button class="inline-flex items-center gap-2 rounded-xl bg-[#061b31] px-5 py-3 text-sm font-bold text-white shadow-sm hover:bg-[#0f2942]">✥ Setujui Semua ({{ $menungguTabCount }} Berkas)</button></form>
        @endif
    </div>

    <div class="flex flex-col gap-4 border-b border-slate-200 pb-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="inline-flex w-fit items-center gap-1 rounded-xl bg-[#eef3fc] p-1 text-sm font-bold">
            <a href="{{ route('wali-kelas.persetujuan.index', ['tab' => 'menunggu']) }}" class="rounded-lg px-5 py-3 {{ $isPending ? 'bg-white text-slate-950 shadow-sm' : 'text-slate-600' }}">Menunggu Tinjauan ({{ $menungguTabCount }})</a>
            <a href="{{ route('wali-kelas.persetujuan.index', ['tab' => 'semua']) }}" class="rounded-lg px-5 py-3 {{ $activeTab === 'semua' ? 'bg-white text-slate-950 shadow-sm' : 'text-slate-600' }}">Semua ({{ $menungguTabCount + $disetujuiTabCount + $ditolakTabCount }})</a>
            <a href="{{ route('wali-kelas.persetujuan.index', ['tab' => 'disetujui']) }}" class="rounded-lg px-5 py-3 {{ $activeTab === 'disetujui' ? 'bg-white text-slate-950 shadow-sm' : 'text-slate-600' }}">Sudah Disetujui ({{ $disetujuiTabCount }})</a>
        </div>
        @if($menungguTabCount > 0)<div class="flex items-center gap-2 text-sm text-slate-600"><span class="h-3 w-3 rounded-full bg-amber-500"></span>{{ $menungguTabCount }} berkas memerlukan verifikasi Anda</div>@endif
    </div>

    <form method="GET" action="{{ route('wali-kelas.persetujuan.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <input type="hidden" name="tab" value="{{ $activeTab }}">
        <div class="relative w-full max-w-md">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">⌕</span>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa atau NISN..." class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-11 pr-4 text-sm text-slate-800 shadow-sm outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/10">
        </div>
        <button type="submit" class="rounded-xl bg-[#0f2942] px-5 py-3 text-sm font-bold text-white shadow-sm hover:bg-slate-800">Cari Siswa</button>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto"><table class="w-full min-w-[1050px] text-left">
            <thead class="bg-[#eef3fc] text-sm uppercase tracking-wide text-slate-600"><tr><th class="px-8 py-5">Nama Siswa / NISN</th><th class="px-6 py-5">Mitra Industri & Pembimbing</th><th class="px-6 py-5">Berkas Pengajuan</th><th class="px-6 py-5">Status</th><th class="px-8 py-5 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($pengajuans as $p)
                @php $siswa = $p->siswa; $ind = $p->industri; $name = $siswa?->nama ?? 'Siswa PKL'; $initials = collect(explode(' ', $name))->filter()->map(fn($word) => strtoupper(substr($word, 0, 1)))->take(2)->join(''); $pending = in_array($p->status, ['menunggu_walikelas', 'menunggu'], true); $approved = in_array($p->status, ['disetujui', 'menunggu_kaprog', 'menunggu_hubinmas'], true); @endphp
                <tr class="align-middle hover:bg-slate-50/70">
                    <td class="px-8 py-7"><div class="flex items-center gap-4"><div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-sky-100 text-base font-extrabold text-sky-700">{{ $initials ?: 'S' }}</div><div><div class="text-lg font-extrabold text-slate-950">{{ $name }}</div><div class="mt-1 font-mono text-sm text-slate-600">NISN: {{ $siswa?->nisn ?? '-' }}</div></div></div></td>
                    <td class="px-6 py-7"><div class="text-lg font-extrabold text-slate-950">{{ $ind?->nama ?? 'Mitra Industri' }}</div><div class="mt-1 text-sm text-slate-600">{{ $ind?->bidang_usaha ?? 'Teknologi Informasi' }} · Pembimbing: <span class="text-slate-900">{{ $p->penugasan?->pembimbing?->nama ?? 'Belum Ditugaskan' }}</span></div></td>
                    <td class="px-6 py-7"><div class="flex items-start gap-2 text-lg font-semibold text-slate-950">▤ <span>Form 1A & Surat<br>Ketersediaan</span></div><div class="mt-2 text-sm text-slate-600">Kesesuaian: <span class="text-emerald-700">98% Relevan</span></div></td>
                    <td class="px-6 py-7">@if($pending)<span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-4 py-2 text-sm font-bold text-amber-700"><span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>Menunggu Tinjauan</span>@elseif($approved)<span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-sm font-bold text-emerald-700"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>Sudah Disetujui</span>@else<span class="inline-flex items-center gap-2 rounded-full bg-rose-50 px-4 py-2 text-sm font-bold text-rose-700">Ditolak</span>@endif</td>
                    <td class="px-8 py-7 text-right">@if($pending)<a href="{{ route('wali-kelas.persetujuan.show', $p->id) }}" class="inline-flex items-center gap-2 rounded-xl bg-[#cf5b39] px-5 py-3 text-sm font-bold text-white shadow-sm hover:bg-[#b94e30]">▧ Tinjau<br>Berkas</a>@else<a href="{{ route('wali-kelas.persetujuan.show', $p->id) }}" class="text-sm font-bold text-slate-950 hover:text-sky-700">Detail Murid →</a>@endif</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-8 py-16 text-center text-slate-500">Tidak ada berkas pada tab ini.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <div class="flex flex-col gap-4 bg-[#eef3fc] px-8 py-5 text-sm text-slate-600 sm:flex-row sm:items-center sm:justify-between">
            <span>Menampilkan <strong class="text-slate-950">{{ $pengajuans->firstItem() ?? 0 }}–{{ $pengajuans->lastItem() ?? 0 }}</strong> dari {{ $pengajuans->total() }} siswa kelas {{ $rombelAktifNama }}</span>
            @if($pengajuans->hasPages())
                <div class="flex items-center gap-2">
                    @if($pengajuans->onFirstPage())<span class="rounded-lg px-3 py-2 text-slate-400">Sebelumnya</span>@else<a href="{{ $pengajuans->previousPageUrl() }}" class="rounded-lg px-3 py-2 font-bold text-slate-800 hover:bg-white">Sebelumnya</a>@endif
                    <span class="rounded-lg bg-[#061b31] px-3 py-2 font-bold text-white">{{ $pengajuans->currentPage() }}</span>
                    @if($pengajuans->hasMorePages())<a href="{{ $pengajuans->nextPageUrl() }}" class="rounded-lg px-3 py-2 font-bold text-slate-800 hover:bg-white">Selanjutnya</a>@else<span class="rounded-lg px-3 py-2 text-slate-400">Selanjutnya</span>@endif
                </div>
            @endif
        </div>
    </div>

    <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white px-6 py-5 text-sm text-slate-600 shadow-sm"><span>✓ Tervalidasi dengan e-Sign digital resmi <strong class="text-slate-950">SMK Negeri 1 Gunungputri</strong> sesuai pedoman vokasi Kemendikbudristek RI.</span><a href="{{ route('wali-kelas.murid.export') }}" class="rounded-lg bg-[#e5edff] px-4 py-2 font-bold text-slate-800">↓ Unduh Rekap Form 1A</a></div>
</div>
@endsection
