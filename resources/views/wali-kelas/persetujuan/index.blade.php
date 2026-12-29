@extends('layouts.wali-kelas')

@section('title', 'Persetujuan PKL Siswa - ' . ($rombelAktifNama ?? 'Rombel Aktif') . ' | SIPRAK')

@section('content')
@php $isPending = $activeTab === 'menunggu'; @endphp
<div class="space-y-4" x-data="{ confirmBatch: false }" @open-confirm-batch.window="confirmBatch = true" @keydown.escape.window="confirmBatch = false">
    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
        <div><h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900">Persetujuan PKL Siswa</h1><p class="mt-1 max-w-3xl text-xs leading-relaxed text-slate-500">Tinjau dan setujui berkas pengajuan Praktik Kerja Lapangan kelas {{ $rombelAktifNama }} sebelum diteruskan ke Kaprog.</p></div>
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <x-ui.export-button :href="route('wali-kelas.persetujuan.export')" size="md" />
            @if($menungguTabCount > 0)
                <form action="{{ route('wali-kelas.persetujuan.batch-approve') }}" method="POST" @submit.prevent="$dispatch('open-confirm-batch')">
                    @csrf
                    <button type="submit" class="h-12 inline-flex items-center gap-2 rounded-xl bg-[#061b31] px-4 text-xs font-bold text-white shadow-sm hover:bg-[#0f2942] transition">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Setujui Semua ({{ $menungguTabCount }} Berkas)</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if($menungguTabCount > 0)
        <div class="flex items-center gap-2 text-xs text-slate-600"><span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>{{ $menungguTabCount }} berkas memerlukan verifikasi Anda</div>
    @endif

    <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-2xs">
        <form method="GET" action="{{ route('wali-kelas.persetujuan.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-3">
            <div class="relative min-w-0 flex-1">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search"
                       aria-label="Cari nama siswa atau NISN"
                       class="w-full h-12 pl-10 pr-4 bg-white border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
            </div>

            <div class="w-full lg:w-56 shrink-0">
                <select name="tab"
                        onchange="this.form.submit()"
                        aria-label="Filter status persetujuan"
                        class="w-full h-12 px-4 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition cursor-pointer">
                    <option value="menunggu" {{ $isPending ? 'selected' : '' }}>Menunggu Tinjauan ({{ $menungguTabCount }})</option>
                    <option value="semua" {{ $activeTab === 'semua' ? 'selected' : '' }}>Semua ({{ $menungguTabCount + $disetujuiTabCount + $ditolakTabCount }})</option>
                    <option value="disetujui" {{ $activeTab === 'disetujui' ? 'selected' : '' }}>Sudah Disetujui ({{ $disetujuiTabCount }})</option>
                </select>
            </div>

            <div class="w-full lg:w-52 shrink-0">
                <select name="sort"
                        onchange="this.form.submit()"
                        aria-label="Urutkan daftar persetujuan"
                        class="w-full h-12 px-4 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition cursor-pointer">
                    <option value="">Urutkan: Default</option>
                    <option value="nama_asc" @selected(request('sort') === 'nama_asc')>Urutkan: A-Z</option>
                    <option value="nama_desc" @selected(request('sort') === 'nama_desc')>Urutkan: Z-A</option>
                </select>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xs">
        <div class="overflow-x-auto"><table class="w-full min-w-[900px] text-left">
            <thead>
                <tr class="bg-slate-50/40 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    <th class="py-4 pl-6 pr-3 w-14">NO</th>
                    <th class="px-5 py-4">NAMA SISWA</th>
                    <th class="px-5 py-4">MITRA INDUSTRI &amp; PEMBIMBING</th>
                    <th class="px-5 py-4">BERKAS PENGAJUAN</th>
                    <th class="px-5 py-4">STATUS</th>
                    <th class="px-6 py-4 text-right">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($pengajuans as $index => $p)
                @php
                    $rowNumber = str_pad((string) ($pengajuans->firstItem() + $index), 2, '0', STR_PAD_LEFT);
                    $siswa = $p->siswa;
                    $ind = $p->industri;
                    $name = $siswa?->nama ?? 'Siswa PKL';
                    $initials = collect(explode(' ', $name))->filter()->map(fn($word) => strtoupper(substr($word, 0, 1)))->take(2)->join('');
                    $pending = in_array($p->status, ['menunggu_walikelas', 'menunggu'], true);
                    $approved = in_array($p->status, ['disetujui', 'menunggu_kaprog', 'menunggu_hubinmas'], true);
                @endphp
                <tr class="align-middle hover:bg-slate-50/60 transition">
                    <td class="py-4 pl-6 pr-3 text-xs font-semibold text-slate-400 tabular-nums">{{ $rowNumber }}</td>
                    <td class="px-5 py-4"><div class="flex items-center gap-3.5"><div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-sky-50 border border-sky-200/70 text-xs font-bold text-[#1d516b]">{{ $initials ?: 'S' }}</div><div><div class="text-sm font-bold text-slate-900">{{ $name }}</div><div class="mt-0.5 text-xs text-slate-400 tabular-nums">NISN: {{ $siswa?->nisn ?? '-' }}</div></div></div></td>
                    <td class="px-5 py-4"><div class="text-sm font-bold text-slate-900">{{ $ind?->nama ?? 'Mitra Industri' }}</div><div class="mt-0.5 text-xs text-slate-500">{{ $ind?->bidang_usaha ?? 'Teknologi Informasi' }} · Pembimbing: <span class="text-slate-700">{{ $p->penugasan?->pembimbing?->nama ?? 'Belum Ditugaskan' }}</span></div></td>
                    <td class="px-5 py-4"><div class="flex items-center gap-1.5 text-sm font-semibold text-slate-900"><svg class="w-4 h-4 text-[#1d516b] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg><span>Form 1A &amp; Surat Ketersediaan</span></div><div class="mt-0.5 text-xs text-slate-500">Status berkas: <span class="font-semibold text-slate-700">{{ $p->surat_pengantar_url || $p->surat_balasan_url ? 'Terlampir' : 'Perlu dicek' }}</span></div></td>
                    <td class="px-5 py-4">@if($pending)<span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700"><span class="h-2 w-2 rounded-full bg-amber-500"></span>Menunggu Tinjauan</span>@elseif($approved)<span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Sudah Disetujui</span>@else<span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-rose-700">Ditolak</span>@endif</td>
                    <td class="px-6 py-4 text-right whitespace-nowrap">@if($pending)<a href="{{ route('wali-kelas.persetujuan.show', $p->uuid ?? $p->id) }}" class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-xl bg-amber-600 px-3.5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-amber-700"><svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg><span>Tinjau Berkas</span></a>@else<a href="{{ route('wali-kelas.persetujuan.show', $p->uuid ?? $p->id) }}" class="text-xs font-bold text-slate-900 hover:text-sky-700">Detail Murid</a>@endif</td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-5 py-12 text-center text-xs text-slate-400">Tidak ada berkas pada tab ini.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <x-slide-pagination
            :paginator="$pengajuans"
            :label="'siswa kelas ' . $rombelAktifNama"
            wrapper-class="px-5 py-4 bg-white border-t border-slate-100"
        />
    </div>

    @if($menungguTabCount > 0)
    <div x-show="confirmBatch" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4 backdrop-blur-xs">
        <div @click.away="confirmBatch = false" class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h2 class="text-sm font-extrabold text-slate-900">Konfirmasi Persetujuan Massal</h2>
                <button type="button" @click="confirmBatch = false" aria-label="Tutup konfirmasi" class="p-1 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100">✕</button>
            </div>
            <p class="text-xs leading-relaxed text-slate-600">
                Anda akan menyetujui <strong>{{ $menungguTabCount }} berkas pengajuan PKL</strong> yang sedang menunggu tinjauan dan meneruskannya ke Kepala Program Keahlian. Lanjutkan?
            </p>
            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" @click="confirmBatch = false" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">Batal</button>
                <form action="{{ route('wali-kelas.persetujuan.batch-approve') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-xl bg-[#0f2942] px-4 py-2 text-xs font-bold text-white hover:bg-[#1d516b]">Ya, Setujui Semua</button>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
