@extends('layouts.siswa')

@section('title', $showForm ? 'Ajukan PKL - SIPRAK' : 'Status Pengajuan PKL - SIPRAK')

@section('content')
@php
    $pengajuan = $siswa->pengajuanPkl;
    $berkasList = \App\Models\PengajuanPkl::BERKAS_PERSYARATAN;
    $jurusanNama = $siswa->jurusan?->nama ?? 'Rekayasa Perangkat Lunak';
    $jurusanSingkatan = $siswa->jurusan?->singkatan ?? 'RPL';
    $existingDocName = $pengajuan?->dokumen_url ? basename($pengajuan->dokumen_url) : null;
    $existingDocExt = $existingDocName ? strtoupper(pathinfo($existingDocName, PATHINFO_EXTENSION)) : 'PDF';

    if ($pengajuan?->status === 'disetujui') {
        $gelombangLabel = 'Pengajuan Disetujui';
        $gelombangClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
        $gelombangDot = 'bg-emerald-500';
    } elseif ($pengajuan && $pengajuan->status !== 'draft') {
        $gelombangLabel = 'Menunggu Verifikasi';
        $gelombangClass = 'bg-amber-50 text-amber-800 border-amber-200';
        $gelombangDot = 'bg-amber-500';
    } else {
        $gelombangLabel = 'Gelombang 2 Dibuka';
        $gelombangClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
        $gelombangDot = 'bg-emerald-500';
    }
@endphp

@if(!$showForm && $pengajuan)
@php
    $industri = $pengajuan->industri;
    $pembimbingSekolah = $siswa->penugasanPembimbing?->pembimbing ?? $industri?->pembimbingGuru;
    $latestApproval = isset($approvals) ? $approvals->first() : null;
    $waliApproval = isset($approvals) ? $approvals->first(fn ($a) => in_array($a->tahap, ['walikelas', 'wali_kelas'], true)) : null;
    $kaprogApproval = isset($approvals) ? $approvals->firstWhere('tahap', 'kaprog') : null;

    $isApproved = $pengajuan->status === 'disetujui';
    $isRejected = $pengajuan->status === 'ditolak';

    $waliDone = in_array($pengajuan->status, ['menunggu_kaprog', 'menunggu_hubinmas', 'disetujui'], true)
        || $waliApproval?->status === 'disetujui';
    $waliRejected = $isRejected && ($waliApproval?->status === 'ditolak' || (!$waliDone && $kaprogApproval?->status !== 'ditolak'));
    $waliActive = !$waliDone && !$waliRejected;

    $kaprogDone = in_array($pengajuan->status, ['menunggu_hubinmas', 'disetujui'], true)
        || $kaprogApproval?->status === 'disetujui';
    $kaprogRejected = $isRejected && ($kaprogApproval?->status === 'ditolak' || ($waliDone && !$kaprogDone));
    $kaprogActive = !$kaprogDone && !$kaprogRejected && $pengajuan->status === 'menunggu_kaprog';

    $stepperProgressWidth = $isApproved ? '100%' : ($kaprogDone ? '66.6667%' : ($waliDone ? '33.3333%' : '0%'));

    if ($isApproved) {
        $statusBadgeLabel = 'Pengajuan Disetujui';
        $statusBadgeClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
        $statusBadgeDot = 'bg-emerald-500';
    } elseif ($isRejected) {
        $statusBadgeLabel = 'Perlu Revisi Berkas';
        $statusBadgeClass = 'bg-rose-50 text-rose-700 border-rose-200';
        $statusBadgeDot = 'bg-rose-500';
    } else {
        $statusBadgeLabel = match ($pengajuan->status) {
            'menunggu_kaprog' => 'Menunggu Persetujuan Kaprog',
            'menunggu_hubinmas' => 'Menunggu Verifikasi Pokja Hubin',
            default => 'Menunggu Konfirmasi Pembimbing',
        };
        $statusBadgeClass = 'bg-amber-50 text-amber-800 border-amber-200';
        $statusBadgeDot = 'bg-amber-500';
    }

    $tahapText = match ($pengajuan->status) {
        'menunggu_walikelas' => 'Tahap Peninjauan Wali Kelas',
        'menunggu_kaprog' => 'Tahap Peninjauan Kaprog',
        'menunggu_hubinmas' => 'Tahap Peninjauan Pokja',
        'disetujui' => 'Selesai Diverifikasi',
        'ditolak' => 'Perlu Revisi Pengajuan',
        default => 'Tahap Peninjauan Pokja',
    };

    $durasiBulan = ($pengajuan->tanggal_mulai && $pengajuan->tanggal_selesai)
        ? max(1, (int) round($pengajuan->tanggal_mulai->diffInDays($pengajuan->tanggal_selesai) / 30))
        : 4;
    $estimasiJam = $durasiBulan * 160;

    $catatanVerifikator = $latestApproval?->catatan;
    if (!$catatanVerifikator) {
        $catatanVerifikator = $isApproved
            ? 'Selamat! Permohonan PKL di ' . ($industri?->nama ?? 'industri tujuan') . ' telah disetujui resmi. SK Penempatan dan surat pengantar telah terbit. Silakan unduh berkas dan ikuti pembekalan sekolah.'
            : ($isRejected
                ? 'Berkas memerlukan perbaikan. Klik Lihat Detail Formulir untuk memperbarui pengajuan Anda.'
                : 'Berkas pengajuan sedang dalam antrean peninjauan Wali Kelas dan Tim Pokja Hubin.');
    }

    $verifikatorNama = $latestApproval?->guru_nama
        ?? $pembimbingSekolah?->nama
        ?? 'Tim Verifikator Pokja PKL';

    $verifikatorSubtext = $isApproved
        ? 'Disahkan oleh: Kaprog ' . $jurusanSingkatan . ' & Waka Hubinmas'
        : ($isRejected
            ? 'Silakan perbarui data atau dokumen pendukung Anda melalui tombol Lihat Detail Formulir.'
            : 'Siswa dapat menyiapkan surat balasan resmi dari DU/DI setelah proses verifikasi selesai.');

    $pembimbingWa = null;
    if ($pembimbingSekolah?->no_hp) {
        $digits = preg_replace('/[^0-9]/', '', $pembimbingSekolah->no_hp);
        if ($digits !== '') {
            $pembimbingWa = 'https://wa.me/' . (str_starts_with($digits, '0') ? '62' . substr($digits, 1) : $digits);
        }
    }

    $jarakLabel = 'LOKASI MITRA INDUSTRI';
    $mapEmbedUrl = null;
    $googleMapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode(($industri?->nama ?? '') . ' ' . ($industri?->alamat ?? ''));
    if ($industri?->latitude && $industri?->longitude) {
        $lat1 = deg2rad(-6.4472);
        $lon1 = deg2rad(106.9056);
        $lat2 = deg2rad((float) $industri->latitude);
        $lon2 = deg2rad((float) $industri->longitude);
        $dLat = $lat2 - $lat1;
        $dLon = $lon2 - $lon1;
        $a = sin($dLat / 2) ** 2 + cos($lat1) * cos($lat2) * sin($dLon / 2) ** 2;
        $km = round(6371 * 2 * atan2(sqrt($a), sqrt(1 - $a)), 1);
        $jarakLabel = 'JARAK: ±' . $km . ' KM DARI SEKOLAH';
        $delta = 0.018;
        $bbox = ((float) $industri->longitude - $delta) . ',' . ((float) $industri->latitude - $delta) . ',' . ((float) $industri->longitude + $delta) . ',' . ((float) $industri->latitude + $delta);
        $mapEmbedUrl = 'https://www.openstreetmap.org/export/embed.html?bbox=' . urlencode($bbox) . '&layer=mapnik&marker=' . $industri->latitude . ',' . $industri->longitude;
        $googleMapsUrl = 'https://www.google.com/maps?q=' . $industri->latitude . ',' . $industri->longitude;
    }
@endphp

<div class="space-y-5">
    {{-- Breadcrumb & Header --}}
    <div>
        <div class="flex flex-wrap items-center justify-between gap-2">
            <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500" aria-label="Breadcrumb">
                <a href="{{ route('siswa.dashboard') }}" class="hover:text-slate-800 transition">Beranda</a>
                <span aria-hidden="true">›</span>
                <a href="{{ route('siswa.ajukan-pkl') }}" class="hover:text-slate-800 transition">Ajukan PKL</a>
                <span aria-hidden="true">›</span>
                <span class="font-semibold text-slate-800">Status Pengajuan</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1 text-xs font-bold {{ $statusBadgeClass }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $statusBadgeDot }}" aria-hidden="true"></span>
                    <span>{{ $statusBadgeLabel }}</span>
                </span>

                @if($isApproved)
                    <a href="{{ route('siswa.ajukan-pkl', ['status' => 1]) }}"
                       class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-700 shadow-2xs transition">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span>Segarkan Status</span>
                    </a>

                    <button type="button"
                       class="btn-open-detail-formulir inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-700 shadow-2xs transition">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Lihat Detail Formulir</span>
                    </button>
                @endif
            </div>
        </div>

        <div class="mt-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-tight text-slate-900">Status Pengajuan</h1>
                <p class="mt-0.5 text-xs sm:text-sm text-slate-500">
                    Pantau perkembangan verifikasi berkas permohonan PKL secara transparan dan realtime.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                @if($isApproved)
                    <span class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-mono text-xs font-semibold text-slate-700 shadow-2xs">
                        ID: {{ $pengajuan->kode_pengajuan }}
                    </span>
                @else
                    <a href="{{ route('siswa.ajukan-pkl', ['status' => 1]) }}"
                       class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-700 shadow-2xs transition">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span>Segarkan Status</span>
                    </a>

                    <button type="button"
                       class="btn-open-detail-formulir inline-flex items-center gap-1.5 rounded-xl border border-sky-200 bg-[#eef5f8] hover:bg-[#e1edf3] px-3.5 py-2 text-xs font-bold text-[#1d516b] transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Lihat Detail Formulir</span>
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- Stepper Card: Alur Verifikasi Tahapan --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-xs sm:text-sm font-extrabold uppercase tracking-wider text-slate-900">Alur Verifikasi Tahapan</h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Tahapan peninjauan berkas permohonan PKL oleh Tim Hubin dan Guru Pembimbing sekolah.
                </p>
            </div>
            @if($isApproved)
                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-bold text-emerald-700">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Status: Selesai 100% [SK Terbit]</span>
                </span>
            @else
                <div class="text-xs text-slate-500">
                    ID Pengajuan: <strong class="font-mono text-slate-900">{{ $pengajuan->kode_pengajuan }}</strong>
                </div>
            @endif
        </div>

        <div class="mt-7 relative">
            <div class="hidden sm:block absolute top-5 left-[12.5%] right-[12.5%] h-0.5 bg-slate-200" aria-hidden="true">
                <div class="h-full bg-emerald-500 transition-all duration-300" style="width: {{ $stepperProgressWidth }};"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-6 relative">
                {{-- Step 1: Diajukan --}}
                <div class="flex flex-col items-center text-center">
                    <div class="w-10 h-10 rounded-full bg-emerald-500 text-white flex items-center justify-center shadow-2xs ring-4 ring-white relative z-10">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <p class="mt-2.5 text-[10px] font-bold uppercase tracking-wider text-emerald-700">Diajukan</p>
                    <p class="mt-0.5 text-xs font-extrabold text-slate-900">Pengajuan Terdaftar</p>
                    <p class="mt-0.5 text-[11px] {{ $isApproved ? 'text-slate-500 font-medium' : 'text-emerald-700 font-bold' }}">Selesai Diajukan</p>
                    <p class="mt-0.5 text-[10px] text-slate-500">
                        {{ $pengajuan->dibuat_pada ? $pengajuan->dibuat_pada->locale('id')->translatedFormat('l, d M Y · H:i') . ' WIB' : '-' }}
                    </p>
                </div>

                {{-- Step 2: Persetujuan Wali Kelas --}}
                <div class="flex flex-col items-center text-center">
                    @if($waliDone)
                        <div class="w-10 h-10 rounded-full bg-emerald-500 text-white flex items-center justify-center shadow-2xs ring-4 ring-white relative z-10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <p class="mt-2.5 text-[10px] font-bold uppercase tracking-wider text-emerald-700">Wali Kelas</p>
                        <p class="mt-0.5 text-xs font-extrabold text-slate-900">Disetujui Wali Kelas</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">Diteruskan ke Kaprog</p>
                        <p class="mt-0.5 text-[10px] text-slate-500">
                            {{ $waliApproval?->diproses_pada ? \Carbon\Carbon::parse($waliApproval->diproses_pada)->locale('id')->translatedFormat('l, d M Y · H:i') . ' WIB' : ($pengajuan->updated_at ? $pengajuan->updated_at->locale('id')->translatedFormat('l, d M Y · H:i') . ' WIB' : 'Tahap Selesai') }}
                        </p>
                    @elseif($waliRejected)
                        <div class="w-10 h-10 rounded-full bg-rose-500 text-white flex items-center justify-center shadow-2xs ring-4 ring-white relative z-10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v2m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z"/>
                            </svg>
                        </div>
                        <p class="mt-2.5 text-[10px] font-bold uppercase tracking-wider text-rose-700">Wali Kelas</p>
                        <p class="mt-0.5 text-xs font-extrabold text-slate-900">Ditolak Wali Kelas</p>
                        <p class="mt-0.5 text-[11px] font-bold text-rose-700">Memerlukan Perbaikan</p>
                        @if($waliApproval?->diproses_pada)
                            <p class="mt-0.5 text-[10px] text-slate-500">{{ \Carbon\Carbon::parse($waliApproval->diproses_pada)->locale('id')->translatedFormat('l, d M Y · H:i') }} WIB</p>
                        @endif
                    @else
                        <div class="w-10 h-10 rounded-full bg-amber-500 text-white flex items-center justify-center shadow-2xs ring-4 ring-white relative z-10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="mt-2.5 text-[10px] font-bold uppercase tracking-wider text-amber-700">Wali Kelas</p>
                        <p class="mt-0.5 text-xs font-extrabold text-slate-900">Persetujuan Wali Kelas</p>
                        <p class="mt-0.5 text-[11px] font-bold text-amber-700">Sedang Ditinjau</p>
                        <p class="mt-0.5 text-[10px] text-slate-500">Sedang Berlangsung</p>
                    @endif
                </div>

                {{-- Step 3: Persetujuan Kaprog --}}
                <div class="flex flex-col items-center text-center">
                    @if($kaprogDone)
                        <div class="w-10 h-10 rounded-full bg-emerald-500 text-white flex items-center justify-center shadow-2xs ring-4 ring-white relative z-10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <p class="mt-2.5 text-[10px] font-bold uppercase tracking-wider text-emerald-700">Kaprog</p>
                        <p class="mt-0.5 text-xs font-extrabold text-slate-900">Disetujui Kaprog</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">Verifikasi Program Keahlian</p>
                        <p class="mt-0.5 text-[10px] text-slate-500">
                            {{ $kaprogApproval?->diproses_pada ? \Carbon\Carbon::parse($kaprogApproval->diproses_pada)->locale('id')->translatedFormat('l, d M Y · H:i') . ' WIB' : ($pengajuan->updated_at ? $pengajuan->updated_at->locale('id')->translatedFormat('l, d M Y · H:i') . ' WIB' : 'Tahap Selesai') }}
                        </p>
                    @elseif($kaprogRejected)
                        <div class="w-10 h-10 rounded-full bg-rose-500 text-white flex items-center justify-center shadow-2xs ring-4 ring-white relative z-10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v2m0 4h.01M12 3a9 9 0 110 18 9 9 0 010-18z"/>
                            </svg>
                        </div>
                        <p class="mt-2.5 text-[10px] font-bold uppercase tracking-wider text-rose-700">Kaprog</p>
                        <p class="mt-0.5 text-xs font-extrabold text-slate-900">Ditolak Kaprog</p>
                        <p class="mt-0.5 text-[11px] font-bold text-rose-700">Memerlukan Perbaikan</p>
                        @if($kaprogApproval?->diproses_pada)
                            <p class="mt-0.5 text-[10px] text-slate-500">{{ \Carbon\Carbon::parse($kaprogApproval->diproses_pada)->locale('id')->translatedFormat('l, d M Y · H:i') }} WIB</p>
                        @endif
                    @elseif($kaprogActive)
                        <div class="w-10 h-10 rounded-full bg-amber-500 text-white flex items-center justify-center shadow-2xs ring-4 ring-white relative z-10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="mt-2.5 text-[10px] font-bold uppercase tracking-wider text-amber-700">Kaprog</p>
                        <p class="mt-0.5 text-xs font-extrabold text-slate-900">Persetujuan Kaprog</p>
                        <p class="mt-0.5 text-[11px] font-bold text-amber-700">Sedang Ditinjau</p>
                        <p class="mt-0.5 text-[10px] text-slate-500">Sedang Berlangsung</p>
                    @else
                        <div class="w-10 h-10 rounded-full bg-white border-2 border-slate-200 text-slate-400 flex items-center justify-center ring-4 ring-white relative z-10">
                            <span class="w-2.5 h-2.5 rounded-full border-2 border-slate-300"></span>
                        </div>
                        <p class="mt-2.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Kaprog</p>
                        <p class="mt-0.5 text-xs font-extrabold text-slate-500">Persetujuan Kaprog</p>
                        <p class="mt-0.5 text-[11px] font-semibold text-slate-500">Verifikasi Program Keahlian</p>
                        <p class="mt-0.5 text-[10px] text-slate-500">Menunggu Wali Kelas</p>
                    @endif
                </div>

                {{-- Step 4: Disetujui --}}
                <div class="flex flex-col items-center text-center">
                    @if($isApproved)
                        <div class="w-10 h-10 rounded-full bg-emerald-500 text-white flex items-center justify-center shadow-2xs ring-4 ring-white relative z-10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <p class="mt-2.5 text-[10px] font-bold uppercase tracking-wider text-emerald-700">Disetujui</p>
                        <p class="mt-0.5 text-xs font-extrabold text-slate-900">Surat Keputusan Terbit</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">Penerbitan Surat Resmi</p>
                        <p class="mt-0.5 text-[10px] text-slate-500">
                            {{ $pengajuan->updated_at ? $pengajuan->updated_at->locale('id')->translatedFormat('l, d M Y · H:i') . ' WIB' : 'Siap Melaksanakan PKL' }}
                        </p>
                    @else
                        <div class="w-10 h-10 rounded-full bg-white border-2 border-slate-200 text-slate-400 flex items-center justify-center ring-4 ring-white relative z-10">
                            <span class="w-2.5 h-2.5 rounded-full border-2 border-slate-300"></span>
                        </div>
                        <p class="mt-2.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Disetujui</p>
                        <p class="mt-0.5 text-xs font-extrabold text-slate-500">Surat Keputusan Terbit</p>
                        <p class="mt-0.5 text-[11px] font-semibold text-slate-500">Penerbitan Surat Resmi</p>
                        <p class="mt-0.5 text-[10px] text-slate-500">Menunggu Konfirmasi Akhir</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-7 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-[11px] text-slate-600">
            <div class="flex flex-wrap items-center gap-4">
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                    <span>Tahap Selesai</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full {{ $isApproved ? 'bg-sky-500' : 'bg-amber-500' }}" aria-hidden="true"></span>
                    <span>Sedang Diproses</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-slate-300" aria-hidden="true"></span>
                    <span>Tahap Berikutnya</span>
                </span>
            </div>

            <div>
                @if($isApproved)
                    Terakhir diperbarui: <strong class="text-slate-800">{{ $pengajuan->updated_at ? $pengajuan->updated_at->locale('id')->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}</strong>
                @else
                    Estimasi verifikasi: <strong class="text-slate-800">1 - 2 Hari Kerja</strong>
                @endif
            </div>
        </div>
    </section>

    {{-- Catatan Verifikator --}}
    <section class="rounded-2xl border {{ $isApproved ? 'border-emerald-200 bg-emerald-50/70' : ($isRejected ? 'border-rose-200 bg-rose-50/70' : 'border-amber-200 bg-amber-50/70') }} p-5 shadow-2xs">
        <div class="flex items-start gap-3.5">
            <span class="w-9 h-9 rounded-xl {{ $isApproved ? 'bg-emerald-100 text-emerald-700' : ($isRejected ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }} flex items-center justify-center shrink-0" aria-hidden="true">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
            </span>

            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-[11px] font-bold uppercase tracking-wider {{ $isApproved ? 'text-emerald-900' : ($isRejected ? 'text-rose-900' : 'text-amber-900') }}">
                        {{ $isApproved ? 'Catatan Verifikator / Koordinator Pokja Hubin' : 'Catatan Verifikator / Pembimbing Hubin' }}
                    </h2>
                    <span class="text-[11px] font-medium {{ $isApproved ? 'px-2.5 py-0.5 rounded-md bg-emerald-100/80 text-emerald-800 font-semibold' : ($isRejected ? 'text-rose-800' : 'text-amber-800') }}">
                        {{ $latestApproval?->diproses_pada ? \Carbon\Carbon::parse($latestApproval->diproses_pada)->locale('id')->translatedFormat('d M Y · H:i') . ' WIB' : ($pengajuan->updated_at ? $pengajuan->updated_at->locale('id')->translatedFormat('d M Y · H:i') . ' WIB' : '-') }}
                    </span>
                </div>

                <div class="mt-2.5 rounded-xl border {{ $isApproved ? 'border-emerald-200/80 text-slate-800 font-medium' : ($isRejected ? 'border-rose-200/80 text-rose-950 font-bold' : 'border-amber-200/80 text-amber-950 font-bold') }} bg-white/95 px-4 py-3 text-sm">
                    “{{ $catatanVerifikator }}”
                </div>

                <p class="mt-2.5 text-[11px] {{ $isApproved ? 'text-emerald-800' : ($isRejected ? 'text-rose-900' : 'text-amber-900') }}">
                    Oleh: <strong>{{ $verifikatorNama }}</strong> · {{ $verifikatorSubtext }}
                </p>
            </div>
        </div>
    </section>

    @if($isApproved)
        {{-- Approved Layout: Ringkasan Penempatan (with embedded map) + Tindakan Lanjutan & Berkas Resmi --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
            <section class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-slate-800">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>Ringkasan Data Penempatan PKL</span>
                    </div>
                    <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-bold text-emerald-700">
                        {{ $industri?->status_kemitraan ?: 'DUDI Prioritas' }}
                    </span>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Perusahaan Mitra (DU/DI)</p>
                    <p class="mt-1 text-sm font-extrabold text-slate-900">{{ $industri?->nama ?? '-' }}</p>
                    <p class="mt-0.5 text-xs text-slate-600">Divisi: {{ $industri?->bidang_usaha ?? 'Teknologi Informasi' }}</p>
                    <div class="mt-2 flex items-start gap-1.5 text-[11px] text-slate-500">
                        <svg class="w-3.5 h-3.5 text-slate-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ $industri?->alamat ?? '-' }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Periode Pelaksanaan</p>
                        <p class="mt-1.5 text-sm font-extrabold text-slate-900">
                            {{ $pengajuan->tanggal_mulai?->locale('id')->translatedFormat('d M Y') ?? '-' }} - {{ $pengajuan->tanggal_selesai?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                        </p>
                        <p class="mt-0.5 text-[11px] text-slate-500">Durasi: {{ $durasiBulan }} Bulan (~{{ $estimasiJam }} Jam Kerja)</p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Status Kesiapan Siswa</p>
                        <p class="mt-1.5 text-xs font-extrabold text-emerald-700 inline-flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                            <span>Siap Penempatan</span>
                        </p>
                        <p class="mt-1 text-[11px] text-slate-500">Pakta integritas terunggah &amp; valid</p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Pembimbing Sekolah</p>
                        <p class="mt-1.5 text-sm font-extrabold text-slate-900">{{ $pembimbingSekolah?->nama ?? 'Belum Ditugaskan' }}</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">NIP: {{ $pembimbingSekolah?->nip ?? '-' }}</p>
                        <p class="mt-0.5 text-[11px] font-semibold text-slate-600">Guru Kejuruan {{ $jurusanSingkatan }}</p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Pembimbing Industri</p>
                        <p class="mt-1.5 text-sm font-extrabold text-slate-900">{{ $industri?->pembimbing_nama ?? $industri?->kontak_nama ?? 'Belum Ditentukan' }}</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">{{ $industri?->kontak_jabatan ?? 'Mentor Lapangan' }}</p>
                        <p class="mt-0.5 text-[11px] font-semibold text-emerald-700">{{ $industri?->nama ?? '-' }}</p>
                    </div>
                </div>

                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Kelengkapan Berkas Administrasi</p>
                    <div class="flex flex-wrap gap-2 text-[11px] font-bold">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-emerald-700">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                            <span>Portofolio Siswa (Lengkap)</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-emerald-700">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                            <span>Surat Pengantar (Terbit)</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-emerald-700">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                            <span>Surat Balasan Industri (Tervalidasi)</span>
                        </span>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <div class="flex items-center gap-2 text-sm font-bold text-slate-800">
                            <svg class="w-4 h-4 text-slate-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Lokasi Penempatan Industri</span>
                        </div>
                        <span class="font-mono text-[11px] font-semibold uppercase tracking-wider text-slate-600">{{ $jarakLabel }}</span>
                    </div>

                    <div class="relative h-52 rounded-xl overflow-hidden border border-slate-200 bg-gradient-to-br from-sky-50 via-slate-100 to-emerald-50">
                        @if($mapEmbedUrl)
                            <iframe src="{{ $mapEmbedUrl }}"
                                    title="Peta lokasi penempatan industri"
                                    loading="lazy"
                                    class="w-full h-full border-0"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                        @else
                            <div class="absolute inset-0 flex items-center justify-center text-xs font-medium text-slate-500">
                                Pratinjau lokasi {{ $industri?->nama ?? 'industri' }}
                            </div>
                        @endif

                        <div class="absolute bottom-3 left-3 right-3 flex flex-wrap items-center justify-between gap-2 pointer-events-none">
                            <div class="pointer-events-auto inline-flex items-center gap-2 rounded-xl bg-white/95 backdrop-blur-xs border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-800 shadow-sm max-w-full">
                                <svg class="w-3.5 h-3.5 text-[#1d516b] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span class="truncate">{{ $industri?->nama ?? '-' }}</span>
                            </div>

                            <a href="{{ $googleMapsUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="pointer-events-auto inline-flex items-center gap-1 rounded-xl bg-white/95 backdrop-blur-xs border border-slate-200 hover:bg-white px-3 py-1.5 text-xs font-bold text-[#1d516b] shadow-sm transition">
                                <span>Google Maps</span>
                                <span aria-hidden="true">↗</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Right Sidebar: Tindakan Lanjutan & Berkas Resmi --}}
            <aside class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-wider text-slate-800">
                        <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Tindakan Lanjutan &amp; Berkas Resmi</span>
                    </div>
                    <span class="text-[11px] font-semibold text-slate-500 shrink-0">3 Berkas</span>
                </div>

                <p class="text-xs text-slate-600 leading-relaxed">
                    Unduh surat keputusan dan dokumen resmi PKL untuk diserahkan kepada pihak HRD/Pembimbing DU/DI pada hari pertama penempatan.
                </p>

                <div class="space-y-2.5">
                    <a href="{{ route('siswa.ajukan-pkl.surat-pengantar', ['jenis' => 'sk']) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="flex items-center justify-between gap-3 rounded-xl bg-[#0b1f33] hover:bg-[#132f4c] text-white p-3.5 shadow-2xs transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center shrink-0" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs font-bold truncate">Unduh SK Penempatan PKL (PDF)</p>
                                <p class="text-[10px] text-slate-300 mt-0.5">Ber-barcode Resmi · Siap Cetak</p>
                            </div>
                        </div>
                        <svg class="w-4 h-4 shrink-0 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                    </a>

                    <a href="{{ route('siswa.ajukan-pkl.surat-pengantar', ['jenis' => 'pengantar']) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 p-3.5 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center shrink-0" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs font-bold truncate">Unduh Surat Pengantar Sekolah (PDF)</p>
                                <p class="text-[10px] text-slate-500 mt-0.5">Tanda Tangan Kepsek · Siap Cetak</p>
                            </div>
                        </div>
                        <svg class="w-4 h-4 shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                    </a>

                    <a href="{{ route('siswa.ajukan-pkl.surat-pengantar', ['jenis' => 'pedoman']) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 p-3.5 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center shrink-0" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs font-bold truncate">Unduh Buku Pedoman &amp; Logbook Siswa</p>
                                <p class="text-[10px] text-slate-500 mt-0.5">Pedoman PKL {{ date('Y') }} · Ringkasan</p>
                            </div>
                        </div>
                        <svg class="w-4 h-4 shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                    </a>
                </div>

                <div class="pt-3 border-t border-slate-100 space-y-2.5">
                    @if($pembimbingWa)
                        <a href="{{ $pembimbingWa }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="w-full inline-flex items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 px-4 py-2.5 text-xs font-bold text-emerald-700 transition">
                            <span>Hubungi Guru Pembimbing (WhatsApp)</span>
                        </a>
                    @else
                        <button type="button" disabled title="Nomor WhatsApp pembimbing belum tersedia"
                                class="w-full inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-100 px-4 py-2.5 text-xs font-bold text-slate-400 cursor-not-allowed">
                            <span>Hubungi Guru Pembimbing (WhatsApp)</span>
                        </button>
                    @endif

                    <a href="{{ route('siswa.ajukan-pkl.surat-pengantar', ['jenis' => 'semua']) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="w-full inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2.5 text-xs font-bold text-slate-700 transition">
                        <span>Unduh Semua Berkas (.PDF)</span>
                    </a>
                </div>
            </aside>
        </div>
    @else
        {{-- Pending / Rejected Layout: Ringkasan Data Permohonan & Tindakan Lanjutan --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <section class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs">
                <h2 class="text-[11px] font-bold uppercase tracking-wider text-slate-500 pb-4 border-b border-slate-100">
                    Ringkasan Data Permohonan
                </h2>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-5 text-xs">
                    <div>
                        <p class="text-slate-500">Perusahaan Mitra (DUDI):</p>
                        <p class="mt-1 text-sm font-extrabold text-slate-900">{{ $industri?->nama ?? '-' }}</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">Divisi: {{ $industri?->bidang_usaha ?? 'Teknologi Informasi' }}</p>
                    </div>

                    <div>
                        <p class="text-slate-500">Periode Pelaksanaan:</p>
                        <p class="mt-1 text-sm font-extrabold text-slate-900">
                            {{ $pengajuan->tanggal_mulai?->locale('id')->translatedFormat('d M Y') ?? '-' }} - {{ $pengajuan->tanggal_selesai?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                        </p>
                        <p class="mt-0.5 text-[11px] text-slate-500">Durasi: {{ $durasiBulan }} Bulan (~{{ $estimasiJam }} Jam Kerja)</p>
                    </div>

                    <div>
                        <p class="text-slate-500">Berkas Persyaratan:</p>
                        @php
                            $uploadedWajib = collect($berkasList)->where('required', true)->filter(fn ($b) => !empty($pengajuan->{$b['column']}))->count();
                            $totalWajib = collect($berkasList)->where('required', true)->count();
                            $uploadedSemua = collect($berkasList)->filter(fn ($b) => !empty($pengajuan->{$b['column']}))->count();
                        @endphp
                        <p class="mt-1 text-sm font-extrabold {{ $uploadedWajib === $totalWajib ? 'text-emerald-700' : 'text-amber-700' }}">
                            {{ $uploadedWajib }}/{{ $totalWajib }} Berkas Wajib
                        </p>
                        <p class="mt-0.5 text-[11px] text-slate-500">Total {{ $uploadedSemua }}/{{ count($berkasList) }} berkas terunggah</p>
                    </div>

                    <div>
                        <p class="text-slate-500">Guru Pembimbing Sekolah:</p>
                        <p class="mt-1 text-sm font-extrabold text-slate-900">{{ $pembimbingSekolah?->nama ?? 'Belum Ditugaskan' }}</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">NIP: {{ $pembimbingSekolah?->nip ?? '-' }}</p>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs flex flex-col justify-between">
                <div>
                    <h2 class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Tindakan Lanjutan</h2>
                    <p class="mt-2.5 text-xs text-slate-600 leading-relaxed">
                        Segera unggah surat balasan resmi dari <strong class="text-slate-800">{{ $industri?->nama ?? 'mitra industri' }}</strong> setelah dokumen fisik ditandatangani oleh HRD mitra.
                    </p>
                </div>

                <div class="mt-5 space-y-2.5">
                    <button type="button"
                            id="btn-open-surat-balasan"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#1d516b] hover:bg-[#153e52] px-4 py-2.5 text-xs font-bold text-white shadow-2xs transition">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        <span>Unggah Surat Balasan</span>
                    </button>

                    <a href="{{ route('siswa.ajukan-pkl.surat-pengantar') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="w-full inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2.5 text-xs font-bold text-slate-700 transition">
                        <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>Unduh Surat Pengantar Resmi</span>
                    </a>
                </div>
            </section>
        </div>

        {{-- Lokasi Penempatan Industri --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <div class="flex items-center gap-2 text-sm font-bold text-slate-800">
                    <svg class="w-4 h-4 text-slate-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Lokasi Penempatan Industri</span>
                </div>
                <span class="font-mono text-[11px] font-semibold uppercase tracking-wider text-slate-600">{{ $jarakLabel }}</span>
            </div>

            <div class="relative h-56 sm:h-64 rounded-xl overflow-hidden border border-slate-200 bg-gradient-to-br from-sky-50 via-slate-100 to-emerald-50">
                @if($mapEmbedUrl)
                    <iframe src="{{ $mapEmbedUrl }}"
                            title="Peta lokasi penempatan industri"
                            loading="lazy"
                            class="w-full h-full border-0"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                @else
                    <div class="absolute inset-0 flex items-center justify-center text-xs font-medium text-slate-500">
                        Pratinjau lokasi {{ $industri?->nama ?? 'industri' }}
                    </div>
                @endif

                <div class="absolute bottom-3 left-3 right-3 flex flex-wrap items-center justify-between gap-2 pointer-events-none">
                    <div class="pointer-events-auto inline-flex items-center gap-2 rounded-xl bg-white/95 backdrop-blur-xs border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-800 shadow-sm max-w-full">
                        <svg class="w-3.5 h-3.5 text-[#1d516b] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="truncate">{{ $industri?->nama ?? '-' }} · {{ $industri?->alamat ?? '-' }}</span>
                    </div>

                    <a href="{{ $googleMapsUrl }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="pointer-events-auto inline-flex items-center gap-1.5 rounded-xl bg-white/95 backdrop-blur-xs border border-slate-200 hover:bg-white px-3.5 py-2 text-xs font-bold text-[#1d516b] shadow-sm transition">
                        <span>Buka di Google Maps</span>
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>
        </section>
    @endif
</div>

@if(!$showForm && $pengajuan)
{{-- Read-only detail modal for active submissions (pending & approved). --}}
<div id="modal-detail-formulir"
     role="dialog"
     aria-modal="true"
     aria-labelledby="detail-formulir-title"
     class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 p-4 backdrop-blur-sm">
    <div id="detail-formulir-panel" class="mx-auto my-6 w-full max-w-4xl rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <div class="flex items-start justify-between gap-4 border-b border-slate-200 p-6">
            <div class="flex items-start gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-sky-200 bg-sky-50 text-[#1d516b]" aria-hidden="true">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </span>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 id="detail-formulir-title" class="text-xl font-extrabold text-slate-900">Detail Formulir Pengajuan PKL</h2>
                        <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-bold {{ $statusBadgeClass }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $statusBadgeDot }}" aria-hidden="true"></span>
                            <span>{{ $statusBadgeLabel }}</span>
                        </span>
                    </div>
                    <p class="mt-1 font-mono text-xs text-slate-500">ID Pengajuan: {{ $pengajuan->kode_pengajuan }} · Diajukan: {{ $pengajuan->dibuat_pada?->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }} WIB</p>
                </div>
            </div>
            <button type="button" id="btn-close-detail-formulir" aria-label="Tutup detail formulir" class="btn-close-detail-formulir rounded-lg p-2 text-2xl leading-none text-slate-400 hover:bg-slate-100 hover:text-slate-700">&times;</button>
        </div>

        <div class="max-h-[75vh] space-y-6 overflow-y-auto p-6">
            <section>
                <h3 class="mb-3 text-xs font-extrabold uppercase tracking-wider text-slate-700">Data Identitas Siswa</h3>
                <div class="grid gap-4 rounded-xl border border-slate-200 bg-slate-50/70 p-5 sm:grid-cols-2">
                    <div><p class="text-[11px] font-bold uppercase text-slate-400">Nama Lengkap</p><p class="mt-1 font-bold text-slate-900">{{ $siswa->nama }}</p></div>
                    <div><p class="text-[11px] font-bold uppercase text-slate-400">NIS / NISN</p><p class="mt-1 font-mono font-bold text-slate-900">{{ $siswa->nis ?? '-' }} / {{ $siswa->nisn ?? '-' }}</p></div>
                    <div><p class="text-[11px] font-bold uppercase text-slate-400">Kelas &amp; Jurusan</p><p class="mt-1 font-bold text-slate-900">{{ $siswa->rombel?->nama_kode ?? $siswa->rombel?->nama_rombel ?? '-' }} — {{ $jurusanSingkatan }}</p></div>
                    <div><p class="text-[11px] font-bold uppercase text-slate-400">Pembimbing Sekolah</p><p class="mt-1 font-bold text-slate-900">{{ $pembimbingSekolah?->nama ?? 'Belum Ditugaskan' }}</p></div>
                </div>
            </section>

            <section>
                <h3 class="mb-3 text-xs font-extrabold uppercase tracking-wider text-slate-700">Data Mitra Industri (DU/DI) Pilihan</h3>
                <div class="space-y-4 rounded-xl border border-slate-200 bg-slate-50/70 p-5">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div><p class="text-[11px] font-bold uppercase text-slate-400">Perusahaan Mitra</p><p class="mt-1 font-bold text-slate-900">{{ $industri?->nama ?? '-' }}</p></div>
                        <div><p class="text-[11px] font-bold uppercase text-slate-400">Divisi / Bidang</p><p class="mt-1 font-bold text-slate-900">{{ $industri?->bidang_usaha ?? 'Teknologi Informasi' }}</p></div>
                    </div>
                    <div><p class="text-[11px] font-bold uppercase text-slate-400">Alamat Penempatan</p><p class="mt-1 text-slate-700">{{ $industri?->alamat ?? '-' }}</p></div>
                    <div><p class="text-[11px] font-bold uppercase text-slate-400">Periode Pelaksanaan</p><p class="mt-1 inline-flex rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">{{ $pengajuan->tanggal_mulai?->locale('id')->translatedFormat('d M Y') ?? '-' }} – {{ $pengajuan->tanggal_selesai?->locale('id')->translatedFormat('d M Y') ?? '-' }} ({{ $durasiBulan }} Bulan · ~{{ $estimasiJam }} Jam Kerja)</p></div>
                </div>
            </section>

            <section>
                <h3 class="mb-3 text-xs font-extrabold uppercase tracking-wider text-slate-700">Kelengkapan Berkas &amp; Pernyataan</h3>
                @php
                    $hasSuratBalasan = str_contains($pengajuan->dokumen_url ?? '', 'surat-balasan/');
                @endphp
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach($berkasList as $doc)
                        @php $docPath = $pengajuan->{$doc['column']}; @endphp
                        <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 p-4">
                            <div class="min-w-0">
                                <span class="block text-xs font-bold text-slate-800 truncate">{{ $doc['label'] }}</span>
                                <span class="text-[10px] font-semibold {{ $doc['required'] ? 'text-rose-600' : 'text-slate-400' }}">{{ $doc['required'] ? 'Wajib' : 'Opsional' }}</span>
                            </div>
                            @if($docPath)
                                <a href="{{ route('files.pengajuan', [$pengajuan->uuid ?? $pengajuan->id, $doc['key']]) }}" target="_blank" rel="noopener noreferrer" class="shrink-0 rounded-full border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-700 transition">Lihat PDF</a>
                            @else
                                <span class="shrink-0 rounded-full border {{ $doc['required'] ? 'border-amber-200 bg-amber-50 text-amber-700' : 'border-slate-200 bg-slate-50 text-slate-500' }} px-2.5 py-0.5 text-xs font-semibold">{{ $doc['required'] ? 'Belum Ada' : 'Tidak Dilampirkan' }}</span>
                            @endif
                        </div>
                    @endforeach
                    <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 p-4">
                        <span class="text-xs font-bold text-slate-800">Surat Pengantar Sekolah</span>
                        <span class="rounded-full border border-sky-200 bg-sky-50 px-2.5 py-0.5 text-xs font-bold text-[#1d516b]">{{ $isApproved ? 'Terbit' : 'Siap Diunduh' }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 p-4">
                        <span class="text-xs font-bold text-slate-800">Surat Balasan DU/DI</span>
                        @if($isApproved)
                            <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-emerald-700">Terverifikasi</span>
                        @elseif($hasSuratBalasan)
                            <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-emerald-700">Sudah Diunggah</span>
                        @else
                            <span class="rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-xs font-bold text-amber-700">Belum Diunggah</span>
                        @endif
                    </div>
                </div>
            </section>

            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5">
                <span class="text-xs font-semibold {{ $isApproved ? 'text-emerald-700' : 'text-slate-600' }}">
                    {{ $isApproved ? '✓ Data terverifikasi Dapodik & Pokja Hubin' : $tahapText . ' · ' . $statusBadgeLabel }}
                </span>
                <div class="flex items-center gap-2">
                    <button type="button" class="btn-close-detail-formulir rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2 text-xs font-bold text-slate-700 transition">Tutup</button>
                    <a href="{{ route('siswa.ajukan-pkl.surat-pengantar', ['jenis' => $isApproved ? 'semua' : 'pengantar']) }}" target="_blank" rel="noopener noreferrer" class="rounded-xl bg-[#1d516b] hover:bg-[#153e52] px-4 py-2 text-xs font-bold text-white transition">{{ $isApproved ? 'Cetak Formulir Lengkap (PDF)' : 'Unduh Ringkasan (PDF)' }}</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<script>
    (() => {
        const modal = document.getElementById('modal-detail-formulir');
        const panel = document.getElementById('detail-formulir-panel');
        const closePrimary = document.getElementById('btn-close-detail-formulir');
        const closeButtons = document.querySelectorAll('.btn-close-detail-formulir');
        const openers = document.querySelectorAll('.btn-open-detail-formulir');
        const closeModal = () => modal?.classList.add('hidden');
        openers.forEach((button) => button.addEventListener('click', () => {
            modal?.classList.remove('hidden');
            closePrimary?.focus();
        }));
        closeButtons.forEach((button) => button.addEventListener('click', closeModal));
        modal?.addEventListener('click', (event) => {
            if (event.target === modal || !panel?.contains(event.target)) closeModal();
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) closeModal();
        });
    })();
</script>

{{-- Modal Unggah Surat Balasan --}}
<div id="modal-surat-balasan"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-balasan-title"
     class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div id="modal-balasan-panel" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-start justify-between gap-3 pb-3 border-b border-slate-100">
            <div>
                <h2 id="modal-balasan-title" class="text-base font-extrabold text-slate-900">Unggah Surat Balasan Industri</h2>
                <p class="text-xs text-slate-500 mt-0.5">Format PDF, JPG, atau PNG (Maks. 5 MB)</p>
            </div>
            <button type="button"
                    id="btn-close-balasan"
                    aria-label="Tutup dialog"
                    class="p-1 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form method="POST" action="{{ route('siswa.ajukan-pkl.surat-balasan') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
            @csrf
            <div>
                <label for="input-surat-balasan" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Pilih File Surat Balasan Resmi
                </label>
                <input id="input-surat-balasan"
                       type="file"
                       name="surat_balasan"
                       accept=".pdf,.jpg,.jpeg,.png"
                       required
                       class="w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-xs text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-[#1d516b] file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button"
                        id="btn-batal-balasan"
                        class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2 text-xs font-bold text-slate-700">
                    Batal
                </button>
                <button type="submit"
                        class="rounded-xl bg-[#1d516b] hover:bg-[#153e52] px-4 py-2 text-xs font-bold text-white shadow-2xs">
                    Simpan Surat Balasan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('modal-surat-balasan');
        const panel = document.getElementById('modal-balasan-panel');
        const openBtn = document.getElementById('btn-open-surat-balasan');
        const closeBtn = document.getElementById('btn-close-balasan');
        const cancelBtn = document.getElementById('btn-batal-balasan');

        function openModal() {
            modal?.classList.remove('hidden');
            document.getElementById('input-surat-balasan')?.focus();
        }
        function closeModal() {
            modal?.classList.add('hidden');
            openBtn?.focus();
        }

        openBtn?.addEventListener('click', openModal);
        closeBtn?.addEventListener('click', closeModal);
        cancelBtn?.addEventListener('click', closeModal);
        modal?.addEventListener('click', (e) => {
            if (panel && !panel.contains(e.target)) closeModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) closeModal();
        });
    })();
</script>
@else
<div class="space-y-5">
    {{-- Breadcrumb & Header --}}
    <div>
        <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500" aria-label="Breadcrumb">
            <a href="{{ route('siswa.dashboard') }}" class="hover:text-slate-800 transition">Beranda</a>
            <span aria-hidden="true">›</span>
            <span class="font-semibold text-slate-800">Formulir Pengajuan PKL</span>
        </nav>

        <div class="mt-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-tight text-slate-900">Ajukan PKL</h1>
                <p class="mt-0.5 text-xs sm:text-sm text-slate-500">
                    Lengkapi data permohonan tempat Praktik Kerja Lapangan untuk verifikasi Pokja Hubin.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
                @if($pengajuan && $pengajuan->status !== 'draft')
                    <a href="{{ route('siswa.ajukan-pkl', ['status' => 1]) }}"
                       class="inline-flex items-center gap-1.5 rounded-xl border border-sky-200 bg-[#eef5f8] hover:bg-[#e1edf3] px-3.5 py-1.5 text-xs font-bold text-[#1d516b] transition">
                        <span>Lihat Status Pengajuan</span>
                        <span aria-hidden="true">→</span>
                    </a>
                @endif

                <span class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-bold {{ $gelombangClass }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $gelombangDot }}" aria-hidden="true"></span>
                    <span>{{ $gelombangLabel }}</span>
                </span>
            </div>
        </div>
    </div>

    {{-- Top Card: Student Identity (Read-only) --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 border-b border-slate-100">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-full bg-[#0f2942] text-white font-bold text-sm flex items-center justify-center shrink-0">
                    {{ $siswa->initials }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base font-extrabold text-slate-900">{{ $siswa->nama }}</h2>
                        <span class="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Terverifikasi Dapodik</span>
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Siswa Aktif Tingkat Akhir · SMK Negeri 1 Gunungputri</p>
                </div>
            </div>

            <span class="inline-flex items-center gap-1.5 self-start sm:self-auto rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-500 shrink-0">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                <span>Auto-filled (Read-only)</span>
            </span>
        </div>

        <div class="pt-4 grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <p class="text-[11px] font-medium text-slate-500">Nomor Induk Siswa (NIS)</p>
                <p class="mt-1 text-sm font-bold text-slate-900 tabular-nums">{{ $siswa->nis ?? '-' }}</p>
            </div>
            <div>
                <p class="text-[11px] font-medium text-slate-500">NISN Siswa</p>
                <p class="mt-1 text-sm font-bold text-slate-900 tabular-nums">{{ $siswa->nisn ?? '-' }}</p>
            </div>
            <div>
                <p class="text-[11px] font-medium text-slate-500">Kelas &amp; Rombel</p>
                <p class="mt-1 text-sm font-bold text-slate-900">{{ $siswa->rombel?->nama_kode ?? $siswa->rombel?->nama_rombel ?? '-' }}</p>
            </div>
            <div>
                <p class="text-[11px] font-medium text-slate-500">Kompetensi Keahlian</p>
                <p class="mt-1 text-sm font-bold text-[#1d516b]">{{ $jurusanNama }}</p>
            </div>
        </div>
    </section>

    {{-- Main Form Card --}}
    <form id="form-ajukan-pkl"
          method="POST"
          enctype="multipart/form-data"
          action="{{ route('siswa.ajukan-pkl.store') }}"
          class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs space-y-6">
        @csrf
        <input type="hidden" name="action" id="form-action" value="ajukan">

        {{-- Industri Tujuan --}}
        <div>
            <label for="industri" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700">
                Industri Tujuan <span class="text-rose-500">*</span>
            </label>
            <div id="industri-picker" class="relative mt-2">
                <button id="btn-pilih-industri"
                        type="button"
                        aria-expanded="false"
                        aria-controls="daftar-industri"
                        class="flex w-full items-center justify-between gap-3 rounded-xl border border-slate-300 bg-white px-4 py-3 text-left text-sm font-medium text-slate-900 transition focus:border-[#1d516b] focus:outline-none focus:ring-2 focus:ring-[#1d516b]/20">
                    <span id="industri-terpilih" class="truncate">Pilih industri tujuan</span>
                    <svg class="h-4 w-4 shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/>
                    </svg>
                </button>

                <div id="daftar-industri" class="hidden absolute z-30 mt-2 w-full overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">
                    <div class="border-b border-slate-100 bg-white p-3">
                        <p class="mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">Pilih Industri Tujuan</p>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m2.1-5.4a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z"/>
                            </svg>
                            <input id="cari-industri"
                                   type="search"
                                   autocomplete="off"
                                   placeholder="Cari nama, bidang, atau lokasi..."
                                   class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2 pl-9 pr-3 text-xs text-slate-700 outline-none transition focus:border-sky-500 focus:bg-white focus:ring-2 focus:ring-sky-500/10">
                        </div>
                    </div>
                    <div class="max-h-64 overflow-y-auto divide-y divide-slate-100">
                        @forelse($industri as $item)
                            <button type="button"
                                    data-industri-option
                                    data-value="{{ $item->id }}"
                                    data-search="{{ strtolower($item->nama . ' ' . $item->bidang_usaha . ' ' . $item->wilayah . ' ' . $item->alamat) }}"
                                    class="flex w-full flex-col gap-0.5 px-3 py-2.5 text-left text-xs text-slate-700 transition hover:bg-slate-50">
                                <span class="font-bold text-slate-900">{{ $item->nama }}</span>
                                <span class="text-[11px] text-slate-500">{{ $item->bidang_usaha ?: 'Bidang belum tersedia' }}{{ $item->wilayah ? ' · ' . $item->wilayah : '' }}</span>
                            </button>
                        @empty
                            <p class="px-3 py-6 text-center text-xs text-slate-400">Belum ada industri aktif tersedia.</p>
                        @endforelse
                        <p id="industri-tidak-ditemukan" class="hidden px-3 py-6 text-center text-xs text-slate-400">Industri tidak ditemukan.</p>
                    </div>
                </div>

                <select id="industri"
                        name="industri_id"
                        required
                        class="sr-only">
                    @forelse($industri as $item)
                        @php
                            $sisaKuota = max(0, (int) ($item->kuota ?? 0) - (int) ($item->kuota_terisi ?? 0));
                        @endphp
                        <option value="{{ $item->id }}"
                                data-nama="{{ $item->nama }}"
                                data-alamat="{{ $item->alamat }}"
                                data-lat="{{ $item->latitude }}"
                                data-lng="{{ $item->longitude }}"
                                data-kuota="{{ $sisaKuota }}"
                                @selected((int) old('industri_id', $pengajuan?->industri_id) === (int) $item->id)>
                            {{ $item->nama }}{{ $item->bidang_usaha ? ' - ' . $item->bidang_usaha : '' }}
                        </option>
                    @empty
                        <option value="" disabled selected>Belum ada industri aktif tersedia</option>
                    @endforelse
                </select>
            </div>

            <div class="mt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-1.5 text-xs">
                <div class="flex items-center gap-1.5 text-slate-600">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0" aria-hidden="true"></span>
                    <span>Sisa kuota lowongan: <strong id="kuota-industri" class="text-slate-800">-</strong> (Jurusan {{ $jurusanSingkatan }})</span>
                </div>
                <div class="text-slate-500">
                    Lokasi: <span id="alamat-industri">-</span>
                </div>
            </div>
        </div>

        {{-- Tanggal Mulai & Tanggal Selesai --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="tanggal_mulai" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700">
                    Tanggal Mulai <span class="text-rose-500">*</span>
                </label>
                <input id="tanggal_mulai"
                       type="date"
                       name="tanggal_mulai"
                       value="{{ old('tanggal_mulai', $pengajuan?->tanggal_mulai?->format('Y-m-d')) }}"
                       required
                       class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 focus:border-[#1d516b] focus:outline-none focus:ring-2 focus:ring-[#1d516b]/20 transition">
                <p class="mt-1.5 text-[11px] text-slate-500">Sesuai Kalender Akademik Semester Genap</p>
            </div>

            <div>
                <label for="tanggal_selesai" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700">
                    Tanggal Selesai <span class="text-rose-500">*</span>
                </label>
                <input id="tanggal_selesai"
                       type="date"
                       name="tanggal_selesai"
                       value="{{ old('tanggal_selesai', $pengajuan?->tanggal_selesai?->format('Y-m-d')) }}"
                       required
                       class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 focus:border-[#1d516b] focus:outline-none focus:ring-2 focus:ring-[#1d516b]/20 transition">
                <p class="mt-1.5 text-[11px] text-slate-500">Penarikan serentak peserta PKL (Durasi standar 4 bulan / ~640 jam)</p>
            </div>
        </div>

        {{-- Kelengkapan Berkas Persyaratan --}}
        <div>
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <div>
                    <h2 class="text-[11px] font-bold uppercase tracking-wider text-slate-700">
                        Kelengkapan Berkas Persyaratan
                    </h2>
                    <p class="mt-0.5 text-[11px] text-slate-500">
                        Unggah 3 berkas wajib berformat PDF (Maks. 5 MB per berkas). CV &amp; Portofolio bersifat opsional.
                    </p>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-[11px] font-semibold text-slate-600">
                    3 Wajib · 1 Opsional (PDF)
                </span>
            </div>

            <div class="space-y-3">
                @foreach($berkasList as $doc)
                    @php
                        $key = $doc['key'];
                        $existingPath = $pengajuan?->{$doc['column']};
                        $existingName = $existingPath ? basename($existingPath) : null;
                        $isRequired = $doc['required'];
                    @endphp
                    <div data-berkas-card
                         data-berkas-key="{{ $key }}"
                         data-berkas-label="{{ $doc['label'] }}"
                         data-berkas-required="{{ $isRequired ? '1' : '0' }}"
                         class="rounded-xl border {{ $errors->has($key) ? 'border-rose-300 bg-rose-50/40' : ($existingName ? 'border-emerald-200 bg-emerald-50/30' : 'border-slate-200 bg-slate-50/60') }} p-4 transition">
                        <input type="hidden" name="hapus_{{ $key }}" value="0" data-berkas-hapus>

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <label for="berkas-{{ $key }}" class="text-xs sm:text-sm font-bold text-slate-900">
                                        {{ $doc['label'] }}
                                    </label>
                                    @if($isRequired)
                                        <span class="rounded-full bg-rose-50 border border-rose-200 px-2 py-0.5 text-[10px] font-bold text-rose-700">Wajib</span>
                                    @else
                                        <span class="rounded-full bg-slate-100 border border-slate-200 px-2 py-0.5 text-[10px] font-bold text-slate-600">Opsional</span>
                                    @endif
                                </div>
                                <p class="mt-0.5 text-[11px] text-slate-500">{{ $doc['deskripsi'] }} · Maks. 5 MB</p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <label for="berkas-{{ $key }}"
                                       class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 px-3.5 py-2 text-xs font-bold text-[#1d516b] shadow-2xs transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                    </svg>
                                    <span data-berkas-btn-label>{{ $existingName ? 'Ganti PDF' : 'Pilih PDF' }}</span>
                                    <input id="berkas-{{ $key }}"
                                           type="file"
                                           name="{{ $key }}"
                                           accept=".pdf,application/pdf"
                                           @required($isRequired && !$existingName)
                                           data-berkas-input
                                           class="sr-only">
                                </label>
                            </div>
                        </div>

                        <div data-berkas-preview
                             class="mt-3 {{ $existingName ? 'flex' : 'hidden' }} items-center justify-between gap-3 rounded-lg border border-slate-200 bg-white px-3 py-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-8 h-8 rounded-lg bg-rose-50 border border-rose-200 text-rose-600 font-extrabold text-[10px] flex items-center justify-center shrink-0">
                                    PDF
                                </span>
                                <div class="min-w-0">
                                    <p data-berkas-filename class="text-xs font-bold text-slate-900 truncate">{{ $existingName ?? '' }}</p>
                                    <p data-berkas-meta class="text-[10px] text-slate-500">Tersimpan di sistem</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                @if($existingPath)
                                    <a href="{{ route('files.pengajuan', [$pengajuan->uuid ?? $pengajuan->id, $doc['key']]) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       data-berkas-view
                                       class="rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-700 transition">
                                        Lihat
                                    </a>
                                @endif
                                <button type="button"
                                        data-berkas-remove
                                        aria-label="Hapus {{ $doc['label'] }}"
                                        class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        @error($key)
                            <p class="mt-2 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Lokasi Penempatan Industri --}}
        <section class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 sm:p-5">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <div class="flex items-center gap-2 text-sm font-bold text-slate-800">
                    <svg class="w-4 h-4 text-slate-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Lokasi Penempatan Industri</span>
                </div>
                <span id="jarak-sekolah" class="font-mono text-[11px] font-semibold uppercase tracking-wider text-slate-600">
                    LOKASI MITRA INDUSTRI
                </span>
            </div>

            <div class="relative h-56 sm:h-64 rounded-xl overflow-hidden border border-slate-200 bg-gradient-to-br from-sky-50 via-slate-100 to-emerald-50">
                <iframe id="map-iframe"
                        title="Peta lokasi penempatan industri"
                        loading="lazy"
                        class="hidden w-full h-full border-0"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>

                <div id="map-fallback" class="absolute inset-0 flex items-center justify-center text-xs font-medium text-slate-500">
                    Pratinjau koordinat lokasi industri
                </div>

                <div class="absolute bottom-3 left-3 right-3 flex flex-wrap items-center justify-between gap-2 pointer-events-none">
                    <div class="pointer-events-auto inline-flex items-center gap-2 rounded-xl bg-white/95 backdrop-blur-xs border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-800 shadow-sm max-w-full">
                        <svg class="w-3.5 h-3.5 text-[#1d516b] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span id="alamat-peta" class="truncate">-</span>
                    </div>

                    <a id="peta"
                       href="https://www.google.com/maps"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="pointer-events-auto inline-flex items-center gap-1.5 rounded-xl bg-white/95 backdrop-blur-xs border border-slate-200 hover:bg-white px-3.5 py-2 text-xs font-bold text-[#1d516b] shadow-sm transition">
                        <span>Buka di Google Maps</span>
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- Declaration Checkbox --}}
        <label class="flex items-start gap-2.5 text-xs text-slate-600 leading-relaxed cursor-pointer">
            <input type="checkbox"
                   name="pernyataan"
                   required
                   class="mt-0.5 w-4 h-4 rounded border-slate-300 text-[#1d516b] focus:ring-[#1d516b]">
            <span>
                Saya menyatakan bahwa seluruh data yang diisi telah sesuai dengan arahan Guru Pembimbing dan wali murid. Saya bersedia mengikuti seluruh regulasi K3 serta tata tertib di industri tujuan.
            </span>
        </label>

        {{-- Submit Buttons --}}
        <div class="flex flex-wrap items-center gap-3 pt-1">
            <button type="button"
                    id="btn-open-konfirmasi"
                    class="inline-flex items-center gap-2 rounded-xl bg-[#1d516b] hover:bg-[#153e52] px-6 py-2.5 text-xs sm:text-sm font-bold text-white shadow-2xs transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d516b]">
                <span>Ajukan</span>
                <span aria-hidden="true">→</span>
            </button>

            <button type="submit"
                    id="btn-simpan-draft"
                    formnovalidate
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-5 py-2.5 text-xs sm:text-sm font-semibold text-slate-700 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-400">
                Simpan Draf
            </button>
        </div>
    </form>
</div>

{{-- Modal Konfirmasi Pengajuan PKL --}}
<div id="modal-konfirmasi-pkl"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-konfirmasi-title"
     class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div id="modal-konfirmasi-panel"
         class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3">
                <span class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200/80 text-slate-600 flex items-center justify-center shrink-0" aria-hidden="true">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </span>
                <div>
                    <h2 id="modal-konfirmasi-title" class="text-base font-extrabold text-slate-900">Konfirmasi Pengajuan PKL</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Pastikan data dan dokumen yang Anda kirimkan sudah benar dan lengkap.</p>
                </div>
            </div>

            <button type="button"
                    id="btn-close-konfirmasi"
                    aria-label="Tutup dialog"
                    class="p-1 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50/70 p-4 space-y-2.5 text-xs">
            <div class="flex items-start justify-between gap-4">
                <span class="text-slate-500 shrink-0">Siswa Pemohon</span>
                <span class="text-right text-slate-900">
                    <strong>{{ $siswa->nama }}</strong>
                    <span class="text-slate-500">({{ $siswa->rombel?->nama_kode ?? $siswa->rombel?->nama_rombel ?? '-' }} · {{ $siswa->nis ?? '-' }})</span>
                </span>
            </div>

            <div class="flex items-start justify-between gap-4">
                <span class="text-slate-500 shrink-0">Industri Tujuan</span>
                <strong id="konfirmasi-industri" class="text-right text-[#1d516b]">-</strong>
            </div>

            <div class="flex items-start justify-between gap-4">
                <span class="text-slate-500 shrink-0">Periode Pelaksanaan</span>
                <span class="text-right text-slate-900">
                    <strong id="konfirmasi-periode">-</strong>
                    <span id="konfirmasi-durasi" class="text-emerald-700 font-semibold"></span>
                </span>
            </div>

            <div class="flex items-start justify-between gap-4">
                <span class="text-slate-500 shrink-0">Berkas Persyaratan</span>
                <div id="konfirmasi-berkas-list" class="space-y-1 text-right min-w-0"></div>
            </div>
        </div>

        <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50/70 p-3.5 flex items-start gap-2.5 text-xs text-emerald-800 leading-relaxed">
            <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>
                Pengajuan yang telah dikirimkan akan diverifikasi oleh Guru Pembimbing dan Pokja Hubin. Data tujuan industri tidak dapat diubah selama proses verifikasi berlangsung.
            </span>
        </div>

        <div class="mt-5 flex flex-wrap items-center justify-center gap-2.5">
            <button type="button"
                    id="btn-periksa-kembali"
                    class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-5 py-2.5 text-xs font-bold text-slate-700 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-400">
                Periksa Kembali
            </button>

            <button type="button"
                    id="btn-kirim-pengajuan"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#1d516b] hover:bg-[#153e52] px-5 py-2.5 text-xs font-bold text-white shadow-2xs transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d516b]">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/>
                </svg>
                <span>Ya, Kirim Pengajuan</span>
            </button>
        </div>
    </div>
</div>

<script>
    (function () {
        const select = document.getElementById('industri');
        const industryPicker = document.getElementById('industri-picker');
        const industryPickerButton = document.getElementById('btn-pilih-industri');
        const industrySearchInput = document.getElementById('cari-industri');
        const industryList = document.getElementById('daftar-industri');
        const industryOptions = document.querySelectorAll('[data-industri-option]');
        const selectedIndustryLabel = document.getElementById('industri-terpilih');
        const industryEmptyResult = document.getElementById('industri-tidak-ditemukan');
        const kuotaEl = document.getElementById('kuota-industri');
        const alamatEl = document.getElementById('alamat-industri');
        const alamatPetaEl = document.getElementById('alamat-peta');
        const jarakEl = document.getElementById('jarak-sekolah');
        const petaEl = document.getElementById('peta');
        const iframeEl = document.getElementById('map-iframe');
        const fallbackEl = document.getElementById('map-fallback');

        const schoolLat = -6.4472;
        const schoolLng = 106.9056;

        function syncSelectedIndustryLabel() {
            if (!select || select.selectedIndex < 0 || !selectedIndustryLabel) return;
            selectedIndustryLabel.textContent = select.options[select.selectedIndex]?.textContent.trim() || 'Pilih industri tujuan';
        }

        function filterIndustries() {
            if (!select || !industrySearchInput) return;

            const keyword = industrySearchInput.value.trim().toLocaleLowerCase('id-ID');
            let matchCount = 0;

            industryOptions.forEach((option) => {
                const isMatch = !keyword || option.dataset.search.includes(keyword);
                option.classList.toggle('hidden', !isMatch);
                if (isMatch) matchCount += 1;
            });
            industryEmptyResult?.classList.toggle('hidden', matchCount > 0);
        }

        function setIndustryPicker(open) {
            industryList?.classList.toggle('hidden', !open);
            industryPickerButton?.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open) {
                industrySearchInput?.focus();
            } else if (industrySearchInput) {
                industrySearchInput.value = '';
                filterIndustries();
            }
        }

        function calcDistanceKm(lat1, lon1, lat2, lon2) {
            const R = 6371;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) * Math.sin(dLat / 2)
                + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180)
                * Math.sin(dLon / 2) * Math.sin(dLon / 2);
            return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        }

        function syncIndustry() {
            if (!select || select.selectedIndex < 0) return;
            const opt = select.options[select.selectedIndex];
            if (!opt || !opt.value) return;

            const nama = opt.dataset.nama || opt.textContent.trim();
            const alamat = opt.dataset.alamat || 'Alamat belum tersedia';
            const kuota = opt.dataset.kuota ?? '0';
            const lat = parseFloat(opt.dataset.lat);
            const lng = parseFloat(opt.dataset.lng);

            kuotaEl.textContent = kuota + ' Siswa';
            alamatEl.textContent = alamat;
            alamatPetaEl.textContent = nama + ' · ' + alamat;

            if (!Number.isNaN(lat) && !Number.isNaN(lng)) {
                const km = calcDistanceKm(schoolLat, schoolLng, lat, lng).toFixed(1);
                jarakEl.textContent = 'JARAK: ±' + km + ' KM DARI SEKOLAH';
                petaEl.href = `https://www.google.com/maps?q=${lat},${lng}`;

                const delta = 0.018;
                const bbox = `${lng - delta},${lat - delta},${lng + delta},${lat + delta}`;
                iframeEl.src = `https://www.openstreetmap.org/export/embed.html?bbox=${encodeURIComponent(bbox)}&layer=mapnik&marker=${lat},${lng}`;
                iframeEl.classList.remove('hidden');
                fallbackEl.classList.add('hidden');
            } else {
                jarakEl.textContent = 'LOKASI MITRA INDUSTRI';
                petaEl.href = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(nama + ' ' + alamat)}`;
                iframeEl.classList.add('hidden');
                fallbackEl.classList.remove('hidden');
            }
        }

        syncIndustry();
        syncSelectedIndustryLabel();
        if (select) {
            select.addEventListener('change', () => {
                syncIndustry();
                syncSelectedIndustryLabel();
            });
        }
        industryPickerButton?.addEventListener('click', () => setIndustryPicker(industryList?.classList.contains('hidden')));
        industrySearchInput?.addEventListener('input', filterIndustries);
        industryOptions.forEach((option) => option.addEventListener('click', () => {
            if (!select) return;
            select.value = option.dataset.value;
            select.dispatchEvent(new Event('change'));
            setIndustryPicker(false);
        }));
        document.addEventListener('click', (event) => {
            if (industryPicker && !industryPicker.contains(event.target)) setIndustryPicker(false);
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && industryList && !industryList.classList.contains('hidden')) {
                setIndustryPicker(false);
                industryPickerButton?.focus();
            }
        });

        const berkasCards = Array.from(document.querySelectorAll('[data-berkas-card]'));

        function formatBytes(bytes) {
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
            return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
        }

        berkasCards.forEach((card) => {
            const input = card.querySelector('[data-berkas-input]');
            const preview = card.querySelector('[data-berkas-preview]');
            const nameEl = card.querySelector('[data-berkas-filename]');
            const metaEl = card.querySelector('[data-berkas-meta]');
            const removeBtn = card.querySelector('[data-berkas-remove]');
            const hapusInput = card.querySelector('[data-berkas-hapus]');
            const btnLabel = card.querySelector('[data-berkas-btn-label]');
            const viewLink = card.querySelector('[data-berkas-view]');
            const isRequired = card.dataset.berkasRequired === '1';

            input?.addEventListener('change', () => {
                const file = input.files?.[0];
                if (!file) return;
                nameEl.textContent = file.name;
                metaEl.textContent = formatBytes(file.size) + ' · Siap dilampirkan';
                if (hapusInput) hapusInput.value = '0';
                if (btnLabel) btnLabel.textContent = 'Ganti PDF';
                viewLink?.classList.add('hidden');
                preview.classList.remove('hidden');
                preview.classList.add('flex');
                card.classList.remove('border-slate-200', 'bg-slate-50/60', 'border-rose-300', 'bg-rose-50/40');
                card.classList.add('border-emerald-200', 'bg-emerald-50/30');
            });

            removeBtn?.addEventListener('click', () => {
                if (input) {
                    input.value = '';
                    if (isRequired) input.required = true;
                }
                if (hapusInput) hapusInput.value = '1';
                if (btnLabel) btnLabel.textContent = 'Pilih PDF';
                if (nameEl) nameEl.textContent = '';
                viewLink?.classList.add('hidden');
                preview.classList.add('hidden');
                preview.classList.remove('flex');
                card.classList.remove('border-emerald-200', 'bg-emerald-50/30');
                card.classList.add('border-slate-200', 'bg-slate-50/60');
            });
        });

        const form = document.getElementById('form-ajukan-pkl');
        const actionInput = document.getElementById('form-action');
        const btnOpenModal = document.getElementById('btn-open-konfirmasi');
        const btnDraft = document.getElementById('btn-simpan-draft');
        const modal = document.getElementById('modal-konfirmasi-pkl');
        const modalPanel = document.getElementById('modal-konfirmasi-panel');
        const btnCloseModal = document.getElementById('btn-close-konfirmasi');
        const btnPeriksa = document.getElementById('btn-periksa-kembali');
        const btnKirim = document.getElementById('btn-kirim-pengajuan');
        const mulaiInput = document.getElementById('tanggal_mulai');
        const selesaiInput = document.getElementById('tanggal_selesai');

        const konfIndustri = document.getElementById('konfirmasi-industri');
        const konfPeriode = document.getElementById('konfirmasi-periode');
        const konfDurasi = document.getElementById('konfirmasi-durasi');
        const konfBerkasList = document.getElementById('konfirmasi-berkas-list');

        const monthsShort = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        function formatIndoDate(dateStr) {
            if (!dateStr) return '-';
            const parts = dateStr.split('-');
            if (parts.length !== 3) return dateStr;
            const y = parts[0];
            const m = parseInt(parts[1], 10) - 1;
            const d = parts[2].padStart(2, '0');
            return `${d} ${monthsShort[m] ?? parts[1]} ${y}`;
        }

        function calcDurationLabel(startStr, endStr) {
            if (!startStr || !endStr) return '';
            const start = new Date(startStr + 'T00:00:00');
            const end = new Date(endStr + 'T00:00:00');
            const diffDays = Math.round((end - start) / (1000 * 60 * 60 * 24));
            if (Number.isNaN(diffDays) || diffDays <= 0) return '';
            const months = Math.max(1, Math.round(diffDays / 30));
            return `(${months} Bulan)`;
        }

        function openConfirmationModal() {
            if (!form || !modal) return;
            const missingRequired = berkasCards.find((card) => {
                if (card.dataset.berkasRequired !== '1') return false;
                const input = card.querySelector('[data-berkas-input]');
                const preview = card.querySelector('[data-berkas-preview]');
                const hasFile = (input?.files?.length ?? 0) > 0 || !preview?.classList.contains('hidden');
                return !hasFile;
            });
            if (missingRequired) {
                missingRequired.scrollIntoView({ behavior: 'smooth', block: 'center' });
                missingRequired.classList.add('border-rose-400', 'bg-rose-50/50');
                alert(`${missingRequired.dataset.berkasLabel} wajib diunggah (format PDF).`);
                return;
            }
            if (!form.reportValidity()) return;

            const opt = select && select.selectedIndex >= 0 ? select.options[select.selectedIndex] : null;
            konfIndustri.textContent = opt ? (opt.dataset.nama || opt.textContent.trim()) : '-';
            konfPeriode.textContent = `${formatIndoDate(mulaiInput?.value)} - ${formatIndoDate(selesaiInput?.value)}`;
            konfDurasi.textContent = calcDurationLabel(mulaiInput?.value, selesaiInput?.value);

            if (konfBerkasList) {
                konfBerkasList.innerHTML = '';
                berkasCards.forEach((card) => {
                    const input = card.querySelector('[data-berkas-input]');
                    const preview = card.querySelector('[data-berkas-preview]');
                    const nameEl = card.querySelector('[data-berkas-filename]');
                    const fileName = input?.files?.[0]?.name || (!preview?.classList.contains('hidden') ? nameEl?.textContent.trim() : '');
                    const row = document.createElement('div');
                    row.className = 'text-[11px]';
                    const label = card.dataset.berkasLabel.split(':')[0];
                    row.innerHTML = fileName
                        ? `<span class="font-bold text-emerald-700">✓</span> <span class="font-semibold text-slate-800">${label}</span>`
                        : `<span class="text-slate-400 italic">${label} (Opsional - kosong)</span>`;
                    konfBerkasList.appendChild(row);
                });
            }

            modal.classList.remove('hidden');
            btnKirim?.focus();
        }

        function closeConfirmationModal() {
            if (!modal) return;
            modal.classList.add('hidden');
            btnOpenModal?.focus();
        }

        btnOpenModal?.addEventListener('click', openConfirmationModal);
        btnCloseModal?.addEventListener('click', closeConfirmationModal);
        btnPeriksa?.addEventListener('click', closeConfirmationModal);

        btnDraft?.addEventListener('click', () => {
            if (actionInput) actionInput.value = 'draft';
        });

        btnKirim?.addEventListener('click', () => {
            if (actionInput) actionInput.value = 'ajukan';
            form?.submit();
        });

        modal?.addEventListener('click', (e) => {
            if (modalPanel && !modalPanel.contains(e.target)) {
                closeConfirmationModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                closeConfirmationModal();
            }
        });
    })();
</script>
@endif
@endsection
