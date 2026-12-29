@extends('layouts.siswa')

@section('title', 'Jurnal Siswa - SIPRAK')

@section('content')
@php
    $totalCount = $totalCount ?? $items->count();
    $ditinjauCount = $ditinjauCount ?? $items->where('status', 'disetujui')->count();
    $tertundaCount = $tertundaCount ?? $items->whereIn('status', ['draft', 'ditolak'])->count();
    $industri = $siswa->pengajuanPkl?->industri;
    $pembimbingDefault = $siswa->penugasanPembimbing?->pembimbing?->nama ?? $industri?->pembimbing_nama ?? 'Guru Pembimbing';
    $jurusanNama = $siswa->jurusan?->nama ?? 'Rekayasa Perangkat Lunak';
    $kelasKode = $siswa->rombel?->nama_kode ?? $siswa->rombel?->nama_rombel ?? '-';
    $entriesById = [];
@endphp

<div class="space-y-5">
    {{-- Breadcrumb & Header --}}
    <div>
        <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500" aria-label="Breadcrumb">
            <a href="{{ route('siswa.dashboard') }}" class="hover:text-slate-800 transition">Beranda</a>
            <span aria-hidden="true">›</span>
            <span class="font-semibold text-slate-800">Jurnal Siswa</span>
        </nav>

        <div class="mt-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-tight text-slate-900">Jurnal</h1>
                <p class="mt-0.5 text-xs sm:text-sm text-slate-500">
                    Catat dan pantau riwayat kegiatan harian selama pelaksanaan Praktik Kerja Lapangan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto shrink-0">
                @if($hasPenempatanPkl && $tertundaCount > 0)
                    <button type="button"
                            data-open-tertunda
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-amber-300 bg-amber-50 hover:bg-amber-100 px-4 py-2.5 text-xs sm:text-sm font-bold text-amber-900 shadow-2xs transition">
                        <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Lengkapi Jurnal</span>
                        <span class="inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full bg-amber-500 text-white text-[11px] font-extrabold tabular-nums">{{ $tertundaCount }}</span>
                    </button>
                @endif

                @if($hasPenempatanPkl && !empty($jurnalBlockedReason))
                    <button type="button" disabled title="{{ $jurnalBlockedReason }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-200 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-500 cursor-not-allowed">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Tulis Jurnal</span>
                    </button>
                @else
                    <a href="{{ $hasPenempatanPkl ? route('siswa.jurnal.tulis', ['baru' => 1]) : '#' }}"
                       @unless($hasPenempatanPkl) data-placement-alert @endunless
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#1d516b] hover:bg-[#153e52] px-4 py-2.5 text-xs sm:text-sm font-bold text-white shadow-2xs transition">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Tulis Jurnal</span>
                    </a>
                @endif
            </div>
        </div>

        @if($hasPenempatanPkl && !empty($jurnalBlockedReason))
            <div class="mt-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-xs font-medium text-amber-900 flex flex-wrap items-center justify-between gap-2">
                <span>{{ $jurnalBlockedReason }}</span>
                <a href="{{ route('siswa.absensi') }}" class="font-bold text-[#1d516b] hover:underline whitespace-nowrap">Ke Halaman Absensi →</a>
            </div>
        @endif
    </div>

    {{-- 3 Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs flex items-center justify-between gap-3">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Total Entri Jurnal</p>
                <p class="mt-1.5 text-2xl sm:text-3xl font-extrabold text-slate-900 tabular-nums">{{ $totalCount }} Hari</p>
            </div>
            <span class="w-9 h-9 rounded-lg bg-slate-100 border border-slate-200/80 text-slate-600 flex items-center justify-center shrink-0" aria-hidden="true">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </span>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs flex items-center justify-between gap-3">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Ditinjau Pembimbing</p>
                <p class="mt-1.5 text-2xl sm:text-3xl font-extrabold text-emerald-700 tabular-nums">{{ $ditinjauCount }} Entri</p>
            </div>
            <span class="w-9 h-9 rounded-lg bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0" aria-hidden="true">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                </svg>
            </span>
        </div>

        @if($hasPenempatanPkl && $tertundaCount > 0)
            <button type="button"
                    data-open-tertunda
                    class="w-full text-left rounded-2xl border border-amber-300 bg-amber-50/35 hover:bg-amber-50/75 p-5 shadow-2xs flex items-center justify-between gap-3 transition">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-amber-800">Perlu Diisi (Tertunda)</p>
                    <p class="mt-1.5 text-2xl sm:text-3xl font-extrabold text-amber-700 tabular-nums">{{ $tertundaCount }} Hari</p>
                    <p class="mt-1 text-[11px] font-semibold text-amber-800 underline">Lihat daftar tanggal ›</p>
                </div>
                <span class="w-9 h-9 rounded-lg bg-amber-100/80 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0" aria-hidden="true">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </button>
        @else
            <div class="rounded-2xl border border-amber-300 bg-amber-50/35 p-5 shadow-2xs flex items-center justify-between gap-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-amber-800">Perlu Diisi (Tertunda)</p>
                    <p class="mt-1.5 text-2xl sm:text-3xl font-extrabold text-amber-700 tabular-nums">{{ $tertundaCount }} Hari</p>
                </div>
                <span class="w-9 h-9 rounded-lg bg-amber-100/80 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0" aria-hidden="true">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </div>
        @endif
    </div>

    {{-- Table Card: Riwayat Entri Jurnal Harian --}}
    <section class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-sm font-extrabold text-slate-900">Riwayat Entri Jurnal Harian</h2>

            <div class="flex flex-wrap items-center gap-4 text-[11px] font-medium text-slate-500">
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-[#1d516b]" aria-hidden="true"></span>
                    <span>Ada Komentar Pembimbing</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-slate-300" aria-hidden="true"></span>
                    <span>Belum Ditinjau</span>
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-5 sm:px-6 whitespace-nowrap">Tanggal</th>
                        <th class="py-3.5 px-4">Ringkasan Kegiatan</th>
                        <th class="py-3.5 px-4 text-center whitespace-nowrap">Catatan Pembimbing</th>
                        <th class="py-3.5 px-5 sm:px-6 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($items as $item)
                        @php
                            $catatanPembimbing = $item->catatan_pembimbing ?? $item->solusi ?? null;
                            $ditinjauPada = $item->ditinjau_pada ?? null;
                            $hasCatatan = !empty($catatanPembimbing);
                            $tanggalFormatted = \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('l, d M Y');
                            $tanggalLengkap = \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('l, d F Y');
                            $waktuFormatted = $item->dibuat_pada
                                ? \Carbon\Carbon::parse($item->dibuat_pada, 'UTC')->setTimezone('Asia/Jakarta')->format('H:i')
                                : '-';
                            $waktuTinjauFormatted = $ditinjauPada
                                ? \Carbon\Carbon::parse($ditinjauPada, 'UTC')->setTimezone('Asia/Jakarta')->format('H:i')
                                : $waktuFormatted;
                            $tanggalTinjauLengkap = $ditinjauPada
                                ? \Carbon\Carbon::parse($ditinjauPada, 'UTC')->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y')
                                : $tanggalLengkap;
                            $absRecord = isset($absensiByDate) ? $absensiByDate->get($item->tanggal) : null;
                            $waktuKehadiran = ($absRecord && $absRecord->jam_masuk)
                                ? substr($absRecord->jam_masuk, 0, 5) . ($absRecord->jam_keluar ? ' - ' . substr($absRecord->jam_keluar, 0, 5) : '') . ' WIB'
                                : '08:00 - 17:00 WIB';
                            $statusKehadiran = match ($absRecord?->status) {
                                'izin' => 'Izin Tercatat',
                                'sakit' => 'Sakit Tercatat',
                                'alpa' => 'Tidak Hadir',
                                default => 'Hadir Tepat Waktu',
                            };
                            $entriesById[(string) $item->id] = [
                                'id' => $item->id,
                                'tanggal' => $item->tanggal,
                                'tanggal_lengkap' => $tanggalLengkap,
                                'waktu' => $waktuFormatted,
                                'kegiatan' => $item->kegiatan,
                                'deskripsi' => ($item->deskripsi ?? null) ?: $item->kegiatan,
                                'hasil' => $item->hasil ?? null,
                                'kendala' => $item->kendala ?? null,
                                'solusi' => $item->solusi ?? null,
                                'catatan_pembimbing' => $catatanPembimbing,
                                'status' => $item->status,
                                'has_catatan' => $hasCatatan,
                                'tanggal_tinjau' => $tanggalTinjauLengkap,
                                'waktu_tinjau' => $waktuTinjauFormatted,
                                'reviewer' => $item->reviewer_nama ?: $pembimbingDefault,
                                'bukti_url' => $item->bukti_url ? asset('storage/' . $item->bukti_url) : null,
                                'bukti_name' => $item->bukti_url ? basename($item->bukti_url) : null,
                                'bukti_ext' => $item->bukti_url ? strtoupper(pathinfo($item->bukti_url, PATHINFO_EXTENSION)) : 'IMG',
                                'waktu_hadir' => $waktuKehadiran,
                                'status_hadir' => $statusKehadiran,
                                'edit_url' => route('siswa.jurnal.tulis', ['id' => $item->id, 'tanggal' => $item->tanggal]),
                                'cetak_url' => route('siswa.jurnal.cetak', $item->uuid ?? $item->id),
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-5 sm:px-6 whitespace-nowrap align-middle">
                                <div class="font-bold text-slate-900 text-[13px]">{{ $tanggalFormatted }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Pukul {{ $waktuFormatted }} WIB</div>
                            </td>

                            <td class="py-4 px-4 max-w-xl align-middle">
                                <p class="text-[13px] text-slate-700 leading-relaxed">{{ $item->kegiatan }}</p>
                                @if($item->status === 'draft' || $item->status === 'ditolak')
                                    <span class="mt-1 inline-block rounded px-2 py-0.5 text-[10px] font-bold {{ $item->status === 'ditolak' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                        {{ $item->status === 'ditolak' ? 'Perlu Perbaikan' : 'Draf' }}
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-4 text-center whitespace-nowrap align-middle">
                                @if($hasCatatan)
                                    <button type="button"
                                            data-jurnal-id="{{ $item->id }}"
                                            class="inline-flex items-center gap-1.5 rounded-full border border-sky-100 bg-[#eef5f8] hover:bg-[#e1edf3] px-3 py-1.5 text-[11px] font-bold text-[#1d516b] transition cursor-pointer">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                        </svg>
                                        <span>Ada Catatan</span>
                                    </button>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-100 px-3 py-1.5 text-[11px] font-semibold text-slate-600">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                        </svg>
                                        <span>Tanpa Catatan</span>
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-5 sm:px-6 text-right whitespace-nowrap align-middle">
                                <button type="button"
                                        data-jurnal-id="{{ $item->id }}"
                                        class="inline-flex items-center gap-1 font-bold text-slate-700 hover:text-[#1d516b] transition cursor-pointer">
                                    <span>Buka</span>
                                    <span aria-hidden="true">›</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-5">
                                <x-ui.empty-state
                                    title="Belum ada entri jurnal"
                                    message="Catat kegiatan PKL untuk mulai membangun riwayat jurnal Anda."
                                    :action="route('siswa.jurnal.tulis')"
                                    action-label="Tulis jurnal" />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 sm:px-6 py-3.5 border-t border-slate-100 bg-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-slate-500">
            <div>
                Menampilkan <strong class="text-slate-800">{{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }}</strong> dari <strong class="text-slate-800">{{ $items->total() }}</strong> total entri jurnal
            </div>

            @if($items->hasPages())
                <nav class="flex items-center gap-1 self-end sm:self-auto" aria-label="Navigasi halaman jurnal">
                    @if($items->onFirstPage())
                        <span class="w-8 h-8 rounded-lg border border-slate-200 text-slate-300 flex items-center justify-center cursor-not-allowed" aria-disabled="true">‹</span>
                    @else
                        <a href="{{ $items->previousPageUrl() }}" aria-label="Halaman sebelumnya"
                           class="w-8 h-8 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 flex items-center justify-center transition">‹</a>
                    @endif

                    @foreach($items->getUrlRange(1, $items->lastPage()) as $page => $url)
                        @if($page === $items->currentPage())
                            <span class="w-8 h-8 rounded-lg bg-[#1d516b] text-white font-bold flex items-center justify-center shadow-2xs" aria-current="page">{{ $page }}</span>
                        @elseif($page === 1 || $page === $items->lastPage() || abs($page - $items->currentPage()) <= 1)
                            <a href="{{ $url }}"
                               class="w-8 h-8 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 font-semibold flex items-center justify-center transition">{{ $page }}</a>
                        @elseif($page === 2 || $page === $items->lastPage() - 1)
                            <span class="px-1 text-slate-400">...</span>
                        @endif
                    @endforeach

                    @if($items->hasMorePages())
                        <a href="{{ $items->nextPageUrl() }}" aria-label="Halaman berikutnya"
                           class="w-8 h-8 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 flex items-center justify-center transition">›</a>
                    @else
                        <span class="w-8 h-8 rounded-lg border border-slate-200 text-slate-300 flex items-center justify-center cursor-not-allowed" aria-disabled="true">›</span>
                    @endif
                </nav>
            @endif
        </div>
    </section>
</div>

@if(!$hasPenempatanPkl)
    <x-siswa.placement-modal
        id="modal-penempatan-jurnal"
        icon="lock"
        badge="Akses Jurnal Terkunci"
        title="Jurnal belum tersedia"
        description="Silakan ajukan tempat PKL terlebih dahulu agar fitur pencatatan jurnal harian dapat diaktifkan."
        step2="Menu jurnal otomatis terbuka setelah pengajuan disetujui"
    />
@endif

{{-- Modal Detail Jurnal Harian Siswa --}}
<div id="modal-detail-jurnal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-jurnal-title"
     class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div id="modal-detail-panel"
         class="bg-white rounded-2xl max-w-3xl w-full max-h-[90vh] flex flex-col shadow-2xl border border-slate-200 overflow-hidden">
        {{-- Modal Header --}}
        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-start justify-between gap-4 shrink-0">
            <div class="flex items-start gap-3">
                <span class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200/80 text-slate-600 flex items-center justify-center shrink-0" aria-hidden="true">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </span>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 id="modal-jurnal-title" class="text-base font-extrabold text-slate-900">Detail Jurnal Harian Siswa</h2>
                        <span id="modal-catatan-pill" class="hidden inline-flex items-center gap-1 rounded-full border border-sky-200 bg-[#eef5f8] px-2.5 py-0.5 text-[11px] font-bold text-[#1d516b]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#1d516b]" aria-hidden="true"></span>
                            <span>Ada Catatan Pembimbing</span>
                        </span>
                        <span id="modal-status-pill" class="inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-[11px] font-bold"></span>
                    </div>
                    <p id="modal-jurnal-meta" class="mt-1 text-xs text-slate-500">-</p>
                </div>
            </div>

            <button type="button"
                    id="btn-close-jurnal-modal"
                    aria-label="Tutup detail jurnal"
                    class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Modal Scrollable Body --}}
        <div class="p-5 sm:p-6 overflow-y-auto space-y-5 text-xs">
            {{-- Section 1: Informasi Jurnal & Siswa --}}
            <section>
                <h3 class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>Informasi Jurnal &amp; Siswa</span>
                </h3>
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Nama Lengkap Siswa</p>
                        <p class="mt-1 text-sm font-extrabold text-slate-900">{{ $siswa->nama }}</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">NIS: {{ $siswa->nis ?? '-' }} · {{ $kelasKode }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Tempat Praktik (DUDI)</p>
                        <p class="mt-1 text-sm font-extrabold text-slate-900">{{ $industri?->nama ?? 'Belum ada penempatan' }}</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">
                            {{ $industri?->wilayah ?? 'Bogor' }}{{ $industri?->bidang_usaha ? ' · Divisi ' . $industri->bidang_usaha : '' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Waktu &amp; Kehadiran</p>
                        <p id="modal-waktu-hadir" class="mt-1 text-sm font-extrabold text-emerald-700">08:00 - 17:00 WIB</p>
                        <p id="modal-status-hadir" class="mt-0.5 text-[11px] font-semibold text-emerald-700">● Hadir Tepat Waktu</p>
                    </div>
                </div>
            </section>

            {{-- Section 2: Aktivitas & Ringkasan Kegiatan --}}
            <section>
                <h3 class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <span>Aktivitas &amp; Ringkasan Kegiatan</span>
                </h3>
                <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-3">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Judul Pekerjaan</p>
                        <p id="modal-judul" class="mt-1 text-sm font-extrabold text-slate-900">-</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Uraian Lengkap Kegiatan</p>
                        <div id="modal-deskripsi" class="mt-1.5 rounded-lg border border-slate-200 bg-white p-3.5 text-xs text-slate-700 leading-relaxed whitespace-pre-line"></div>
                    </div>
                    <div id="modal-extra-notes" class="hidden space-y-1.5 text-xs text-slate-700"></div>
                    <div class="flex items-center gap-2 text-[11px] text-slate-600 pt-1">
                        <svg class="w-4 h-4 text-[#1d516b] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                        </svg>
                        <span>Kompetensi / Capaian Pembelajaran: <strong class="text-slate-800">{{ $jurusanNama }}</strong></span>
                    </div>
                </div>
            </section>

            {{-- Section 3: Dokumentasi Kegiatan (Lampiran Foto) --}}
            <section id="modal-dokumentasi-section">
                <div class="flex items-center justify-between gap-2 mb-2.5">
                    <h3 class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Dokumentasi Kegiatan (Lampiran Foto)</span>
                    </h3>
                    <span id="modal-foto-count" class="text-[11px] font-semibold text-slate-500">0 Berkas</span>
                </div>

                <div id="modal-foto-card" class="hidden rounded-xl border border-slate-200 bg-white overflow-hidden max-w-sm">
                    <img id="modal-foto-img" src="" alt="Lampiran foto kegiatan jurnal" class="w-full h-36 object-cover bg-slate-100">
                    <div class="p-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p id="modal-foto-name" class="text-xs font-bold text-slate-900 truncate">-</p>
                            <p id="modal-foto-ext" class="text-[10px] text-slate-500 uppercase">PNG</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a id="modal-foto-lihat" href="#" target="_blank" rel="noopener noreferrer"
                               class="text-xs font-bold text-[#1d516b] hover:underline">Lihat</a>
                            <a id="modal-foto-unduh" href="#" download
                               aria-label="Unduh foto dokumentasi"
                               class="p-1.5 rounded-lg text-slate-500 hover:text-[#1d516b] hover:bg-slate-100 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div id="modal-foto-empty" class="rounded-xl border border-dashed border-slate-200 bg-slate-50/60 px-4 py-4 text-center text-xs text-slate-500">
                    Tidak ada foto dokumentasi yang dilampirkan pada entri jurnal ini.
                </div>
            </section>

            {{-- Section 4: Review & Catatan Guru Pembimbing / Mentor --}}
            <section>
                <h3 class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                    <span>Review &amp; Catatan Guru Pembimbing / Mentor</span>
                </h3>
                <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#1d516b]" aria-hidden="true"></span>
                            <strong id="modal-reviewer-nama" class="text-slate-900">-</strong>
                            <span class="text-[11px] text-slate-500">(Mentor DUDI &amp; Guru Pembimbing)</span>
                        </div>
                        <span id="modal-review-time" class="text-[11px] text-slate-500">-</span>
                    </div>

                    <div id="modal-review-quote" class="rounded-lg border border-slate-200 bg-white p-3.5 text-xs italic text-slate-700 leading-relaxed">
                        -
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 text-[11px]">
                        <span id="modal-sign-status" class="inline-flex items-center gap-1.5 font-bold text-emerald-700">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Telah Ditandatangani Digital (e-Sign Terverifikasi)</span>
                        </span>
                        <span id="modal-val-id" class="font-mono text-slate-500">ID: #VAL-JRNL-0001</span>
                    </div>
                </div>
            </section>
        </div>

        {{-- Modal Footer --}}
        <div class="px-5 sm:px-6 py-4 border-t border-slate-100 bg-slate-50/60 flex flex-wrap items-center justify-between gap-3 shrink-0">
            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-700">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Data Terverifikasi &amp; Dapodik Sync Aktif</span>
            </span>

            <div class="flex flex-wrap items-center gap-2">
                <a id="modal-edit-link" href="#"
                   class="hidden rounded-xl border border-amber-200 bg-amber-50 hover:bg-amber-100 px-4 py-2 text-xs font-bold text-amber-800 transition">
                    Edit Jurnal
                </a>

                <button type="button"
                        id="btn-tutup-jurnal-modal"
                        class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2 text-xs font-bold text-slate-700 transition">
                    Tutup
                </button>

                <a id="modal-cetak-link"
                   href="#"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 rounded-xl bg-[#1d516b] hover:bg-[#153e52] px-4 py-2 text-xs font-bold text-white shadow-2xs transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>Cetak Entri Jurnal (PDF)</span>
                </a>
            </div>
        </div>
    </div>
</div>

<script id="jurnal-entries-data" type="application/json">@json($entriesById)</script>
<script>
    (function () {
        const rawDataEl = document.getElementById('jurnal-entries-data');
        let entriesMap = {};
        try {
            entriesMap = rawDataEl ? JSON.parse(rawDataEl.textContent || '{}') : {};
        } catch (err) {
            entriesMap = {};
        }

        const modal = document.getElementById('modal-detail-jurnal');
        const panel = document.getElementById('modal-detail-panel');
        const btnClose = document.getElementById('btn-close-jurnal-modal');
        const btnTutup = document.getElementById('btn-tutup-jurnal-modal');

        const catatanPill = document.getElementById('modal-catatan-pill');
        const statusPill = document.getElementById('modal-status-pill');
        const metaEl = document.getElementById('modal-jurnal-meta');
        const waktuHadirEl = document.getElementById('modal-waktu-hadir');
        const statusHadirEl = document.getElementById('modal-status-hadir');
        const judulEl = document.getElementById('modal-judul');
        const deskripsiEl = document.getElementById('modal-deskripsi');
        const extraNotesEl = document.getElementById('modal-extra-notes');
        const fotoCountEl = document.getElementById('modal-foto-count');
        const fotoCard = document.getElementById('modal-foto-card');
        const fotoEmpty = document.getElementById('modal-foto-empty');
        const fotoImg = document.getElementById('modal-foto-img');
        const fotoName = document.getElementById('modal-foto-name');
        const fotoExt = document.getElementById('modal-foto-ext');
        const fotoLihat = document.getElementById('modal-foto-lihat');
        const fotoUnduh = document.getElementById('modal-foto-unduh');
        const reviewerNama = document.getElementById('modal-reviewer-nama');
        const reviewTime = document.getElementById('modal-review-time');
        const reviewQuote = document.getElementById('modal-review-quote');
        const signStatus = document.getElementById('modal-sign-status');
        const valIdEl = document.getElementById('modal-val-id');
        const editLink = document.getElementById('modal-edit-link');
        const cetakLink = document.getElementById('modal-cetak-link');

        let lastTrigger = null;

        function openDetailModal(entry, trigger) {
            lastTrigger = trigger || null;

            metaEl.textContent = `${entry.tanggal_lengkap} · ${entry.waktu} WIB · Entri Jurnal ke-${entry.id}`;
            catatanPill.classList.toggle('hidden', !entry.has_catatan);

            const statusConfig = {
                disetujui: ['✓ Terverifikasi', 'border-emerald-200 bg-emerald-50 text-emerald-700'],
                diajukan: ['Menunggu Tinjauan', 'border-amber-200 bg-amber-50 text-amber-800'],
                ditolak: ['Perlu Revisi', 'border-rose-200 bg-rose-50 text-rose-700'],
                draft: ['Draf', 'border-slate-200 bg-slate-100 text-slate-700'],
            }[entry.status] || ['Menunggu Tinjauan', 'border-slate-200 bg-slate-100 text-slate-700'];

            statusPill.textContent = statusConfig[0];
            statusPill.className = 'inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-[11px] font-bold ' + statusConfig[1];

            waktuHadirEl.textContent = entry.waktu_hadir || '08:00 - 17:00 WIB';
            statusHadirEl.textContent = '● ' + (entry.status_hadir || 'Hadir Tepat Waktu');

            judulEl.textContent = entry.kegiatan || '-';
            deskripsiEl.textContent = entry.deskripsi || entry.kegiatan || '-';

            const extras = [];
            if (entry.hasil) extras.push('Hasil: ' + entry.hasil);
            if (entry.kendala) extras.push('Kendala: ' + entry.kendala);
            if (extras.length > 0) {
                extraNotesEl.textContent = extras.join('\n');
                extraNotesEl.classList.remove('hidden');
            } else {
                extraNotesEl.classList.add('hidden');
            }

            if (entry.bukti_url) {
                fotoCountEl.textContent = '1 Berkas Terunggah';
                fotoImg.src = entry.bukti_url;
                fotoName.textContent = entry.bukti_name || 'Lampiran Kegiatan';
                fotoExt.textContent = entry.bukti_ext || 'IMG';
                fotoLihat.href = entry.bukti_url;
                fotoUnduh.href = entry.bukti_url;
                fotoCard.classList.remove('hidden');
                fotoEmpty.classList.add('hidden');
            } else {
                fotoCountEl.textContent = '0 Berkas';
                fotoImg.src = '';
                fotoCard.classList.add('hidden');
                fotoEmpty.classList.remove('hidden');
            }

            reviewerNama.textContent = entry.reviewer || 'Pembimbing PKL';
            reviewTime.textContent = `${entry.tanggal_tinjau} · ${entry.waktu_tinjau} WIB`;

            if (entry.catatan_pembimbing) {
                reviewQuote.textContent = `“${entry.catatan_pembimbing}”`;
            } else if (entry.status === 'disetujui') {
                reviewQuote.textContent = '“Pekerjaan dan dokumentasi jurnal telah diverifikasi dan disetujui oleh pembimbing.”';
            } else if (entry.status === 'ditolak') {
                reviewQuote.textContent = '“Entri jurnal memerlukan perbaikan. Silakan lengkapi rincian pekerjaan Anda.”';
            } else {
                reviewQuote.textContent = '“Entri jurnal sedang menunggu peninjauan dan catatan dari guru pembimbing.”';
            }

            const signText = signStatus.querySelector('span');
            if (entry.status === 'disetujui') {
                signStatus.className = 'inline-flex items-center gap-1.5 font-bold text-emerald-700';
                if (signText) signText.textContent = 'Telah Ditandatangani Digital (e-Sign Terverifikasi)';
            } else {
                signStatus.className = 'inline-flex items-center gap-1.5 font-bold text-amber-700';
                if (signText) signText.textContent = 'Menunggu Verifikasi & Tanda Tangan Pembimbing';
            }

            valIdEl.textContent = `ID: #VAL-JRNL-${String(entry.id).padStart(4, '0')}`;
            cetakLink.href = entry.cetak_url;

            if (entry.status === 'draft' || entry.status === 'ditolak') {
                editLink.href = entry.edit_url;
                editLink.classList.remove('hidden');
            } else {
                editLink.classList.add('hidden');
            }

            modal.classList.remove('hidden');
            btnTutup?.focus();
        }

        function closeDetailModal() {
            modal?.classList.add('hidden');
            lastTrigger?.focus();
        }

        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('[data-jurnal-id]');
            if (!trigger) return;
            const id = String(trigger.getAttribute('data-jurnal-id'));
            const data = entriesMap[id];
            if (data) {
                openDetailModal(data, trigger);
            }
        });

        btnClose?.addEventListener('click', closeDetailModal);
        btnTutup?.addEventListener('click', closeDetailModal);
        modal?.addEventListener('click', (e) => {
            if (panel && !panel.contains(e.target)) closeDetailModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                closeDetailModal();
            }
        });
    })();
</script>

@if($hasPenempatanPkl && $tertundaCount > 0)
    {{-- Modal Lengkapi Jurnal Tertunda --}}
    <div id="modal-tertunda-jurnal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modal-tertunda-title"
         class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div id="modal-tertunda-panel"
             class="bg-white rounded-2xl max-w-xl w-full max-h-[85vh] flex flex-col shadow-2xl border border-slate-200 overflow-hidden">
            {{-- Header --}}
            <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-start justify-between gap-4 shrink-0">
                <div class="flex items-start gap-3">
                    <span class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200/80 text-slate-600 flex items-center justify-center shrink-0" aria-hidden="true">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 id="modal-tertunda-title" class="text-base font-extrabold text-slate-900">Lengkapi Jurnal Tertunda</h2>
                            <span class="inline-flex items-center rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-[11px] font-bold text-amber-800">
                                {{ $tertundaCount }} Hari
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">
                            Pilih tanggal yang sudah tercatat <strong>Hadir</strong> namun jurnalnya belum selesai diisi.
                        </p>
                    </div>
                </div>
                <button type="button"
                        data-close-tertunda
                        aria-label="Tutup daftar jurnal tertunda"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="p-5 sm:p-6 overflow-y-auto space-y-3 bg-slate-50/50">
                @foreach($tertundaItems as $t)
                    @php
                        $tCarbon = \Carbon\Carbon::parse($t->tanggal);
                        $tHari = $tCarbon->format('d');
                        $tBulan = $tCarbon->locale('id')->translatedFormat('M');
                        $tLengkap = $tCarbon->locale('id')->translatedFormat('l, d M Y');
                        $tSelisih = max(1, (int) $tCarbon->copy()->startOfDay()->diffInDays(now()->startOfDay()));
                        $tJam = $t->jam_masuk ? substr($t->jam_masuk, 0, 5) . ' WIB' : null;
                        $isMissing = $t->tipe === 'belum_diisi';
                        $isDitolak = $t->tipe === 'ditolak';
                    @endphp
                    <div class="rounded-xl border {{ $isMissing ? 'border-amber-200 hover:border-amber-300' : ($isDitolak ? 'border-rose-200 hover:border-rose-300' : 'border-slate-200 hover:border-slate-300') }} bg-white p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition">
                        <div class="flex items-start gap-3">
                            <div class="w-11 h-11 rounded-xl border flex flex-col items-center justify-center shrink-0 {{ $isMissing ? 'bg-amber-50 border-amber-200 text-amber-800' : ($isDitolak ? 'bg-rose-50 border-rose-200 text-rose-700' : 'bg-slate-100 border-slate-200 text-slate-700') }}">
                                <span class="text-xs font-extrabold leading-none">{{ $tHari }}</span>
                                <span class="text-[11px] font-semibold leading-tight">{{ $tBulan }}</span>
                            </div>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-sm font-extrabold text-slate-900">{{ $tLengkap }}</p>
                                    <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-bold {{ $isMissing ? 'border-amber-200 bg-amber-50 text-amber-800' : ($isDitolak ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-slate-200 bg-slate-100 text-slate-700') }}">
                                        {{ $t->label }}
                                    </span>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">
                                    @if($tJam)
                                        Presensi: <strong class="text-emerald-700">Hadir ({{ $tJam }})</strong> ·
                                    @endif
                                    @if($isMissing)
                                        Terlewat {{ $tSelisih }} hari
                                    @elseif($isDitolak)
                                        Perlu perbaikan dari pembimbing
                                    @else
                                        Belum dikirim ke pembimbing
                                    @endif
                                </p>
                            </div>
                        </div>

                        <a href="{{ $t->url }}"
                           class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-xs font-bold shrink-0 transition {{ $isMissing ? 'bg-[#1d516b] hover:bg-[#153e52] text-white' : 'border border-[#1d516b] bg-white hover:bg-[#eef5f8] text-[#1d516b]' }}">
                            <span>{{ $t->action_label }}</span>
                            <span aria-hidden="true">›</span>
                        </a>
                    </div>
                @endforeach
            </div>

            {{-- Footer --}}
            <div class="px-5 sm:px-6 py-3.5 border-t border-slate-100 bg-white flex flex-wrap items-center justify-between gap-2 shrink-0">
                <span class="text-xs text-slate-500">
                    Tanggal <strong>Sakit</strong> atau <strong>Izin</strong> tidak ditampilkan di sini.
                </span>
                <button type="button"
                        data-close-tertunda
                        class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2 text-xs font-bold text-slate-700 transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('modal-tertunda-jurnal');
            const panel = document.getElementById('modal-tertunda-panel');
            if (!modal) return;

            const close = () => modal.classList.add('hidden');
            document.querySelectorAll('[data-open-tertunda]').forEach((el) => {
                el.addEventListener('click', () => modal.classList.remove('hidden'));
            });
            document.querySelectorAll('[data-close-tertunda]').forEach((el) => {
                el.addEventListener('click', close);
            });
            modal.addEventListener('click', (e) => {
                if (panel && !panel.contains(e.target)) close();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) close();
            });
        })();
    </script>
@endif
@endsection
