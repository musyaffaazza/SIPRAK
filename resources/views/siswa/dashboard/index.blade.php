@extends('layouts.siswa')

@section('title', 'Dashboard Siswa - SIPRAK')

@section('content')
@php
    $pengajuan = $siswa->pengajuanPkl;
    $industri = $pengajuan?->industri;
    $pembimbingSekolah = $siswa->penugasanPembimbing?->pembimbing ?? $industri?->pembimbingGuru;

    $totalAbsensi = $absensi->count();
    $hadirCount = $absensi->where('status', 'hadir')->count();
    $izinSakitCount = $absensi->whereIn('status', ['izin', 'sakit'])->count();
    $persentaseKehadiran = $totalAbsensi > 0 ? round(($hadirCount / $totalAbsensi) * 100, 1) : 0;

    if ($totalAbsensi === 0) {
        $kehadiranLabel = 'Belum Ada Data';
        $kehadiranBadgeClass = 'bg-slate-100 text-slate-600 border-slate-200';
    } elseif ($persentaseKehadiran >= 90) {
        $kehadiranLabel = 'Sangat Baik';
        $kehadiranBadgeClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
    } elseif ($persentaseKehadiran >= 75) {
        $kehadiranLabel = 'Baik';
        $kehadiranBadgeClass = 'bg-sky-50 text-sky-700 border-sky-200';
    } else {
        $kehadiranLabel = 'Perlu Perhatian';
        $kehadiranBadgeClass = 'bg-amber-50 text-amber-800 border-amber-200';
    }

    $todayDate = now()->toDateString();
    $todayAbsensi = $absensi->firstWhere('tanggal', $todayDate);
    $yesterdayAbsensi = $absensi->where('tanggal', '<', $todayDate)->first();

    $isAktifPkl = $pengajuan?->status === 'disetujui' || in_array($siswa->status_pkl, ['Sedang PKL', 'Aktif Magang', 'Berjalan']);
    if ($isAktifPkl) {
        $statusLabel = 'Berjalan';
        $statusDot = 'bg-emerald-500';
        $statusPill = 'bg-emerald-50 text-emerald-700 border-emerald-200';
        $penempatanBadge = 'Aktif Magang (Terverifikasi)';
        $penempatanBadgeClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
    } elseif ($pengajuan?->status === 'ditolak') {
        $statusLabel = 'Perlu Revisi';
        $statusDot = 'bg-rose-500';
        $statusPill = 'bg-rose-50 text-rose-700 border-rose-200';
        $penempatanBadge = 'Perlu Revisi Pengajuan';
        $penempatanBadgeClass = 'bg-rose-50 text-rose-700 border-rose-200';
    } elseif ($pengajuan) {
        $statusLabel = 'Menunggu Verifikasi';
        $statusDot = 'bg-amber-500';
        $statusPill = 'bg-amber-50 text-amber-800 border-amber-200';
        $penempatanBadge = 'Menunggu Persetujuan';
        $penempatanBadgeClass = 'bg-amber-50 text-amber-800 border-amber-200';
    } else {
        $statusLabel = 'Belum Mengajukan';
        $statusDot = 'bg-slate-400';
        $statusPill = 'bg-slate-100 text-slate-600 border-slate-200';
        $penempatanBadge = 'Belum Ditempatkan';
        $penempatanBadgeClass = 'bg-slate-100 text-slate-600 border-slate-200';
    }

    $pendingDatesText = '';
    if (isset($jurnalPending) && $jurnalPending->isNotEmpty()) {
        $pendingDatesText = $jurnalPending
            ->take(2)
            ->map(fn ($item) => \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('d M Y'))
            ->implode(' & ');
    }

    $formatWaUrl = function (?string $phone): ?string {
        if (!$phone) return null;
        $digits = preg_replace('/[^0-9]/', '', $phone);
        if ($digits === '') return null;
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }
        return 'https://wa.me/' . $digits;
    };

    $pembimbingWa = $formatWaUrl($pembimbingSekolah?->no_hp);
    $pembimbingEmail = $pembimbingSekolah?->email;
    $mentorWa = $formatWaUrl($industri?->kontak_no_hp);
    $mentorEmail = $industri?->kontak_email;
@endphp

<div class="space-y-5">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-tight text-slate-900">Dashboard</h1>
            <p class="mt-0.5 text-xs sm:text-sm text-slate-500">
                {{ $siswa->nama }} · Kelas {{ $siswa->rombel?->nama_kode ?? $siswa->rombel?->nama_rombel ?? '-' }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <span class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-bold {{ $statusPill }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $statusDot }}" aria-hidden="true"></span>
                <span>{{ $statusLabel }}</span>
            </span>

            <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 shadow-2xs">
                <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <span>{{ $industri?->nama ?? 'Belum Ada Penempatan' }}</span>
            </span>
        </div>
    </div>

    @if($hasPenempatanPkl)
    {{-- Top 2-Column Stat Cards --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {{-- Card 1: Persentase Kehadiran --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Persentase Kehadiran</h2>
                    <span class="w-8 h-8 rounded-lg bg-[#f1f6fa] border border-sky-100 text-[#1d516b] flex items-center justify-center shrink-0" aria-hidden="true">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <strong class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight tabular-nums">{{ $persentaseKehadiran }}%</strong>
                    <span class="rounded-md border px-2.5 py-1 text-[11px] font-bold {{ $kehadiranBadgeClass }}">
                        {{ $kehadiranLabel }}
                    </span>
                </div>

                <div class="mt-4 h-2.5 w-full rounded-full bg-slate-100 overflow-hidden" role="progressbar" aria-valuenow="{{ $persentaseKehadiran }}" aria-valuemin="0" aria-valuemax="100" aria-label="Persentase kehadiran">
                    <div class="h-full rounded-full bg-[#1b4d63] transition-all duration-300" style="width: {{ min(100, max(0, $persentaseKehadiran)) }}%;"></div>
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-3 text-xs text-slate-500">
                <span>Hadir: <strong class="text-slate-800">{{ $hadirCount }} hari</strong> / {{ $totalAbsensi }} hari kerja</span>
                <span>Izin/Sakit: <strong class="text-slate-800">{{ $izinSakitCount }} hari</strong></span>
            </div>
        </section>

        {{-- Card 2: Status Jurnal Harian --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Status Jurnal Harian</h2>
                    @if($jurnalBelum > 0)
                        <span class="w-8 h-8 rounded-lg bg-rose-50 border border-rose-100 text-rose-500 flex items-center justify-center shrink-0" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </span>
                    @else
                        <span class="w-8 h-8 rounded-lg bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </span>
                    @endif
                </div>

                <div class="mt-4 flex flex-wrap items-baseline gap-2">
                    @if($jurnalBelum > 0)
                        <strong class="text-3xl sm:text-4xl font-extrabold text-rose-600 tracking-tight tabular-nums">{{ $jurnalBelum }} Hari</strong>
                        <span class="text-base font-bold text-slate-800">Belum Diisi</span>
                    @else
                        <strong class="text-3xl sm:text-4xl font-extrabold text-emerald-600 tracking-tight">Lengkap</strong>
                        <span class="text-base font-bold text-slate-800">Semua Terisi</span>
                    @endif
                </div>

                <p class="mt-2.5 text-xs text-slate-500 leading-relaxed">
                    @if($jurnalBelum > 0)
                        @if($pendingDatesText !== '')
                            Entri logbook tanggal <strong class="text-slate-700">{{ $pendingDatesText }}</strong> membutuhkan dokumentasi sebelum ditutup sistem.
                        @else
                            Terdapat entri logbook yang masih berstatus draf atau perlu perbaikan sebelum ditutup sistem.
                        @endif
                    @else
                        Seluruh entri logbook harian Anda sudah tercatat dan dikirim ke sistem.
                    @endif
                </p>
            </div>

            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-3 text-xs">
                @if($jurnalBelum > 0)
                    <span class="inline-flex items-center gap-1.5 font-semibold text-rose-600">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500" aria-hidden="true"></span>
                        <span>Batas kirim: Hari ini 23:59</span>
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-600">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                        <span>Semua jurnal telah lengkap</span>
                    </span>
                @endif

                <a href="{{ route('siswa.jurnal') }}" class="font-bold text-[#1d516b] hover:text-[#0f2942] transition whitespace-nowrap">
                    Isi Jurnal Sekarang →
                </a>
            </div>
        </section>
    </div>

    {{-- Middle Card: Absensi Hari Ini --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-[#f1f6fa] border border-sky-100 text-[#1d516b] flex items-center justify-center shrink-0" aria-hidden="true">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                    <h2 class="text-lg font-extrabold text-slate-900">Absensi Hari Ini</h2>
                    <span class="px-2.5 py-1 rounded-md bg-slate-100 border border-slate-200 text-xs font-semibold text-slate-600">
                        {{ now()->locale('id')->translatedFormat('l, d M Y') }}
                    </span>
                </div>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <div>
                            <div class="font-bold text-slate-800">
                                Titik Presensi {{ $industri?->nama ?? 'Belum Ditentukan' }}
                            </div>
                            <div class="text-slate-500 mt-0.5">
                                @if($industri)
                                    Radius GPS: Terverifikasi ({{ $industri->radius_meter ?? 15 }}m dari kantor)
                                @else
                                    Menunggu penempatan mitra industri
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-slate-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <div>
                            <div class="font-bold text-slate-800">Jadwal Shift: Pagi</div>
                            <div class="text-slate-500 mt-0.5">08.00 - 17.00 WIB (Toleransi 15 Menit)</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:border-l lg:border-slate-200 lg:pl-6 flex flex-col items-start lg:items-end gap-2.5 shrink-0">
                @if($todayAbsensi)
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                        <span>Sudah Presensi ({{ ucfirst($todayAbsensi->status) }})</span>
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-bold text-amber-800">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500" aria-hidden="true"></span>
                        <span>Belum Melakukan Presensi</span>
                    </span>
                @endif

                <a href="{{ route('siswa.absensi') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0f2942] hover:bg-[#1a3a58] text-white font-bold text-xs sm:text-sm px-5 py-2.5 shadow-2xs transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0f2942]">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>{{ $todayAbsensi ? 'Lihat Detail Absensi' : 'Absen Masuk' }}</span>
                </a>

                <div class="flex items-center gap-1 text-[11px] font-medium text-amber-700">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Batas absen masuk: 08.00 WIB (Toleransi 15 Menit)</span>
                </div>

                <p class="text-[11px] text-slate-500">
                    Status: <strong class="text-slate-700">{{ $todayAbsensi ? 'Sudah Check-in' . ($todayAbsensi->jam_masuk ? ' (' . substr($todayAbsensi->jam_masuk, 0, 5) . ' WIB)' : '') : 'Menunggu Check-in Siswa' }}</strong>
                    @if($yesterdayAbsensi)
                        · Presensi kemarin: {{ \Carbon\Carbon::parse($yesterdayAbsensi->tanggal)->locale('id')->translatedFormat('D, d M Y') }}@if($yesterdayAbsensi->jam_masuk) ({{ substr($yesterdayAbsensi->jam_masuk, 0, 5) }} WIB)@endif
                    @endif
                </p>
            </div>
        </div>
    </section>
    @endif

    {{-- Bottom Card: Informasi Penempatan & Pembimbing PKL --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 border-b border-slate-100">
            <div class="flex items-start gap-3">
                <span class="w-9 h-9 rounded-xl bg-[#f1f6fa] border border-sky-100 text-[#1d516b] flex items-center justify-center shrink-0" aria-hidden="true">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </span>
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900 leading-tight">Informasi Penempatan &amp; Pembimbing PKL</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Detail mitra industri tempat pelaksanaan PKL serta kontak pembimbing sekolah dan mentor lapangan.</p>
                </div>
            </div>

            <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-bold shrink-0 {{ $penempatanBadgeClass }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $statusDot }}" aria-hidden="true"></span>
                <span>{{ $penempatanBadge }}</span>
            </span>
        </div>

        <div class="mt-5 grid grid-cols-1 lg:grid-cols-3 gap-4">
            {{-- Sub-card 1: Mitra Industri DU/DI --}}
            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-600 flex items-center justify-center shrink-0" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Mitra Industri DU/DI</p>
                            <p class="text-sm font-extrabold text-slate-900 truncate">{{ $industri?->nama ?? 'Belum Ada Penempatan' }}</p>
                        </div>
                    </div>

                    <div class="mt-3.5 rounded-xl border border-slate-200/80 bg-white p-3.5 space-y-3 text-xs">
                        <div class="flex items-start gap-2 text-slate-600">
                            <svg class="w-3.5 h-3.5 text-slate-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="leading-relaxed">{{ $industri?->alamat ?? 'Ajukan PKL untuk melihat alamat mitra industri.' }}</span>
                        </div>

                        <div class="flex items-center justify-between gap-2 pt-2.5 border-t border-slate-100">
                            <span class="text-slate-500 shrink-0">Divisi Penempatan</span>
                            <span class="px-2.5 py-1 rounded-md bg-[#eef5f8] text-[#1d516b] font-bold text-[11px] text-right">
                                {{ $industri?->bidang_usaha ?? 'Belum ditentukan' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-3.5 flex items-center gap-1.5 text-[11px] font-medium text-emerald-700">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ $industri?->no_mou ? 'MoU Resmi (' . $industri->no_mou . ')' : 'MoU & Kerjasama Industri Resmi' }}</span>
                </div>
            </div>

            {{-- Sub-card 2: Pembimbing Sekolah --}}
            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-600 flex items-center justify-center shrink-0" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Pembimbing Sekolah</p>
                            <p class="text-sm font-extrabold text-slate-900 truncate">{{ $pembimbingSekolah?->nama ?? 'Belum Ditugaskan' }}</p>
                        </div>
                    </div>

                    <div class="mt-3.5 rounded-xl border border-slate-200/80 bg-white p-3.5 space-y-2 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500">NIP</span>
                            <span class="font-semibold text-slate-800 tabular-nums">{{ $pembimbingSekolah?->nip ?? '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500">Peran</span>
                            <span class="font-semibold text-slate-800 text-right">{{ $pembimbingSekolah?->keterangan_diampu ?? 'Guru Kejuruan ' . ($siswa->jurusan?->singkatan ?? 'RPL') }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500">Unit</span>
                            <span class="font-semibold text-slate-800">SMKN 1 Gunungputri</span>
                        </div>
                    </div>
                </div>

                <div class="mt-3.5 grid grid-cols-2 gap-2">
                    @if($pembimbingWa)
                        <a href="{{ $pembimbingWa }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold transition">
                            <span>WhatsApp</span>
                        </a>
                    @else
                        <button type="button" disabled title="Nomor WhatsApp belum tersedia"
                                class="inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg bg-slate-100 text-slate-400 border border-slate-200 text-xs font-bold cursor-not-allowed">
                            <span>WhatsApp</span>
                        </button>
                    @endif

                    @if($pembimbingEmail)
                        <a href="mailto:{{ $pembimbingEmail }}"
                           class="inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold transition">
                            <span>Email</span>
                        </a>
                    @else
                        <button type="button" disabled title="Alamat email belum tersedia"
                                class="inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg bg-slate-100 text-slate-400 border border-slate-200 text-xs font-bold cursor-not-allowed">
                            <span>Email</span>
                        </button>
                    @endif
                </div>
            </div>

            {{-- Sub-card 3: Pembimbing Industri --}}
            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-600 flex items-center justify-center shrink-0" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Pembimbing Industri</p>
                            <p class="text-sm font-extrabold text-slate-900 truncate">{{ $industri?->pembimbing_nama ?? $industri?->kontak_nama ?? 'Belum Ditentukan' }}</p>
                        </div>
                    </div>

                    <div class="mt-3.5 rounded-xl border border-slate-200/80 bg-white p-3.5 space-y-2 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500">Posisi</span>
                            <span class="font-semibold text-slate-800 text-right">{{ $industri?->kontak_jabatan ?? 'Mentor Lapangan' }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500">Perusahaan</span>
                            <span class="font-semibold text-slate-800 text-right truncate">{{ $industri?->nama ?? '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500">Status Bimbingan</span>
                            <span class="font-bold {{ $isAktifPkl ? 'text-emerald-700' : 'text-slate-600' }}">
                                {{ $isAktifPkl ? 'Aktif Bimbingan' : ($pengajuan ? 'Menunggu Persetujuan' : 'Belum Aktif') }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-3.5">
                    @if($mentorWa)
                        <a href="{{ $mentorWa }}" target="_blank" rel="noopener noreferrer"
                           class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg bg-[#eef5f8] hover:bg-[#dfeaf0] text-[#1d516b] border border-sky-100 text-xs font-bold transition">
                            <span>Hubungi Mentor / WhatsApp</span>
                        </a>
                    @elseif($mentorEmail)
                        <a href="mailto:{{ $mentorEmail }}"
                           class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg bg-[#eef5f8] hover:bg-[#dfeaf0] text-[#1d516b] border border-sky-100 text-xs font-bold transition">
                            <span>Hubungi Mentor / Email</span>
                        </a>
                    @else
                        <button type="button" disabled title="Kontak mentor industri belum tersedia"
                                class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg bg-slate-100 text-slate-400 border border-slate-200 text-xs font-bold cursor-not-allowed">
                            <span>Hubungi Mentor / WhatsApp</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
