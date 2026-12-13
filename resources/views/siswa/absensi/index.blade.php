@extends('layouts.siswa')

@section('title', 'Absensi Siswa - SIPRAK')

@section('content')
@php
    $todayDate = now()->toDateString();
    $today = $items->firstWhere('tanggal', $todayDate);
    $industri = $siswa->pengajuanPkl?->industri;

    $totalAbsensi = $items->count();
    $hadirCount = $items->where('status', 'hadir')->count();
    $persentaseKehadiran = $totalAbsensi > 0 ? round(($hadirCount / $totalAbsensi) * 100, 1) : 0;

    $jamTampil = $today?->jam_masuk ? substr($today->jam_masuk, 0, 5) : now()->format('H:i');
    $isLate = $today?->jam_masuk ? substr($today->jam_masuk, 0, 5) > '08:15' : now()->format('H:i') > '08:15';
@endphp

<div class="space-y-5">
    {{-- Top Breadcrumb & Timestamp Pill --}}
    <div>
        <div class="flex flex-wrap items-center justify-between gap-2">
            <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500" aria-label="Breadcrumb">
                <a href="{{ route('siswa.dashboard') }}" class="hover:text-slate-800 transition">Beranda</a>
                <span aria-hidden="true">›</span>
                <span class="hover:text-slate-800">Absensi Siswa</span>
                <span aria-hidden="true">›</span>
                <span class="font-semibold text-slate-800">
                    {{ session('izin_terkirim') ? 'Permohonan Izin Terkirim' : (session('sakit_terkirim') ? 'Keterangan Sakit Terkirim' : 'Form Presensi Harian') }}
                </span>
            </nav>

            <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50/70 px-3.5 py-1 text-xs font-semibold text-emerald-800">
                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ now()->locale('id')->translatedFormat('l, d M Y') }} · {{ $jamTampil }} WIB</span>
                <span class="rounded bg-emerald-600 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-white">
                    {{ $isLate ? 'Shift Aktif' : 'Tepat Waktu' }}
                </span>
            </div>
        </div>

        {{-- Title & Location Pills --}}
        <div class="mt-2.5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-tight text-slate-900">Absensi Siswa</h1>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                    <span>Tepat Waktu (Batas Masuk: 08:00 WIB)</span>
                </span>
            </div>

            <span class="inline-flex items-center gap-1.5 self-start lg:self-auto rounded-full border {{ $hasPenempatanPkl ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-amber-200 bg-amber-50 text-amber-800' }} px-3 py-1 text-xs font-bold">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                <span>
                    @if($hasPenempatanPkl)
                        {{ $industri?->nama }} (Radius {{ $industri?->radius_meter ?? 15 }}m) · Lokasi terverifikasi ✓
                    @else
                        Belum ada penempatan PKL
                    @endif
                </span>
            </span>
        </div>

        <p class="mt-1.5 text-xs sm:text-sm text-slate-500 max-w-2xl leading-relaxed">
            @if($today)
                Status presensi Anda hari ini tercatat sebagai <strong class="text-slate-700">{{ ucfirst($today->status) }}</strong>{{ $today->jam_masuk ? ' pada pukul ' . substr($today->jam_masuk, 0, 5) . ' WIB' : '' }}. Verifikasi lokasi dan jadwal shift terkonfirmasi valid.
            @else
                Lakukan presensi kehadiran harian sesuai jadwal shift pagi (sebelum 08:00 WIB), atau ajukan permohonan izin dan sakit.
            @endif
        </p>
    </div>

    {{-- Feedback Alerts --}}
    @if(session('izin_terkirim'))
        <section class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 text-xs">
            <h2 class="text-sm font-extrabold text-emerald-800">✓ Permohonan Izin Berhasil Terkirim</h2>
            <p class="mt-1 text-emerald-700">Pengajuan izin Anda sudah tercatat dan menunggu verifikasi pembimbing serta wali kelas.</p>
        </section>
    @endif

    @if(session('sakit_terkirim'))
        <section class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 text-xs">
            <h2 class="text-sm font-extrabold text-emerald-800">✓ Keterangan Sakit Berhasil Terkirim</h2>
            <p class="mt-1 text-emerald-700">Surat keterangan sakit Anda sudah diterima sistem dan diteruskan ke pembimbing serta DU/DI.</p>
        </section>
    @endif

    {{-- Weekly attendance history --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5 shadow-2xs">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="inline-flex items-center gap-2 text-sm font-extrabold text-slate-900">
                <svg class="h-4 w-4 text-[#1d516b]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Riwayat Presensi Pekan Ini
            </h2>
            <span class="text-xs font-medium text-slate-500">Total Kehadiran: <strong class="text-slate-700">{{ $persentasePekanIni }}%</strong></span>
        </div>

        @if($riwayatPekanIni->isNotEmpty())
            <div class="mt-3 flex gap-3 overflow-x-auto pb-1">
                @foreach($riwayatPekanIni as $riwayat)
                    @php
                        $tanggalRiwayat = \Carbon\Carbon::parse($riwayat->tanggal)->locale('id');
                        $statusRiwayat = match ($riwayat->status) {
                            'hadir' => $riwayat->tanggal === $todayDate ? 'Hari ini (Hadir)' : 'Selesai (Hadir)',
                            'izin' => 'Izin',
                            'sakit' => 'Sakit',
                            default => 'Tidak Hadir',
                        };
                        $statusClass = match ($riwayat->status) {
                            'hadir' => 'border-l-emerald-500 bg-[#eef4ff] text-emerald-700',
                            'izin' => 'border-l-sky-500 bg-sky-50 text-sky-700',
                            'sakit' => 'border-l-rose-500 bg-rose-50 text-rose-700',
                            default => 'border-l-slate-400 bg-slate-50 text-slate-700',
                        };
                    @endphp
                    <div class="min-w-[250px] flex-1 rounded-xl border border-slate-200 border-l-2 {{ $statusClass }} px-3.5 py-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs font-extrabold text-slate-900">{{ $tanggalRiwayat->translatedFormat('l, d M Y') }}</p>
                                <p class="mt-0.5 text-xs text-slate-600">
                                    Masuk: {{ $riwayat->jam_masuk ? substr($riwayat->jam_masuk, 0, 5) . ' WIB' : '-' }}
                                    <span aria-hidden="true">•</span>
                                    Pulang: {{ $riwayat->jam_keluar ? substr($riwayat->jam_keluar, 0, 5) : '-' }}
                                </p>
                            </div>
                            <span class="shrink-0 rounded-md bg-white/70 px-2 py-1 text-[11px] font-bold">{{ $statusRiwayat }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="mt-3 rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-5 text-center text-xs text-slate-500">Belum ada riwayat presensi pekan ini.</p>
        @endif
    </section>

    {{-- Main Card: Status Kehadiran --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900">Status Kehadiran</h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    @if($today)
                        Status kehadiran hari ini terkonfirmasi ({{ ucfirst($today->status) }}).
                    @else
                        Pilih salah satu status kehadiran untuk sesi kerja hari ini.
                    @endif
                </p>
            </div>

            <span class="rounded-md border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-800">
                Sesi: Masuk Shift Pagi
            </span>
        </div>

        {{-- 3 Attendance Mode Cards --}}
        <div class="mt-5 grid grid-cols-3 gap-3 sm:gap-4">
            <button type="button"
                    @if($hasPenempatanPkl) data-absen-tab="hadir" @else data-placement-alert @endif
                    class="relative overflow-hidden rounded-xl border border-slate-200 bg-white hover:border-emerald-400 p-5 text-center transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d516b]">
                <span data-hadir-tag class="hidden absolute top-0 right-0 rounded-bl-lg bg-emerald-600 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-white">
                    Tepat Waktu
                </span>
                <span data-tab-icon="hadir" class="mx-auto w-9 h-9 rounded-full {{ $today?->status === 'hadir' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }} flex items-center justify-center" aria-hidden="true">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
                <p class="mt-2.5 text-sm font-extrabold text-slate-900">Hadir</p>
                <p class="mt-0.5 text-xs {{ $today?->status === 'hadir' ? 'font-semibold text-emerald-700' : 'text-slate-500' }}">
                    {{ $today?->status === 'hadir' ? 'Tepat Waktu (' . substr($today->jam_masuk ?? '07:45', 0, 5) . ' WIB)' : 'Shift Pagi (08:00 - 17:00)' }}
                </p>
            </button>

            <button type="button"
                    @if($hasPenempatanPkl) data-absen-tab="izin" @else data-placement-alert @endif
                    class="relative overflow-hidden rounded-xl border border-slate-200 bg-white hover:border-[#1d516b]/60 p-5 text-center transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d516b]">
                <span data-izin-tag class="hidden absolute top-0 right-0 rounded-bl-lg bg-[#1d516b] px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-white">
                    Dipilih
                </span>
                <span data-tab-icon="izin" class="mx-auto w-9 h-9 rounded-full {{ $today?->status === 'izin' ? 'bg-[#eef5f8] text-[#1d516b]' : 'bg-slate-100 text-slate-600' }} flex items-center justify-center" aria-hidden="true">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </span>
                <p class="mt-2.5 text-sm font-extrabold text-slate-900">Izin</p>
                <p class="mt-0.5 text-xs {{ $today?->status === 'izin' ? 'font-semibold text-[#1d516b]' : 'text-slate-500' }}">
                    {{ $today?->status === 'izin' ? 'Izin Tercatat' : 'Surat Keterangan' }}
                </p>
            </button>

            <button type="button"
                    @if($hasPenempatanPkl) data-absen-tab="sakit" @else data-placement-alert @endif
                    class="relative overflow-hidden rounded-xl border border-slate-200 bg-white hover:border-rose-300 p-5 text-center transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d516b]">
                <span data-sakit-tag class="hidden absolute top-0 right-0 rounded-bl-lg bg-rose-600 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-white">
                    Dipilih
                </span>
                <span data-tab-icon="sakit" class="mx-auto w-9 h-9 rounded-full {{ $today?->status === 'sakit' ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-600' }} flex items-center justify-center" aria-hidden="true">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 4v16m8-8H4"/>
                    </svg>
                </span>
                <p class="mt-2.5 text-sm font-extrabold text-slate-900">Sakit</p>
                <p class="mt-0.5 text-xs {{ $today?->status === 'sakit' ? 'font-semibold text-rose-700' : 'text-slate-500' }}">
                    {{ $today?->status === 'sakit' ? 'Sakit Tercatat' : 'Surat Dokter' }}
                </p>
            </button>
        </div>

        {{-- Expandable Form: Hadir --}}
        <div id="panel-hadir" class="hidden mt-5 pt-5 border-t border-slate-100">
            @php
                $latDisplay = $industri?->latitude ?: '-6.5971';
                $lngDisplay = $industri?->longitude ?: '106.8060';
                $radiusMax = $industri?->radius_meter ?? 50;
                $mentorIndustriNama = $industri?->pembimbing_nama ?? $industri?->kontak_nama ?? 'Mentor DU/DI';
                $pembimbingSekolahNama = $siswa->penugasanPembimbing?->pembimbing?->nama ?? 'Guru Pembimbing';
            @endphp
            <form id="form-hadir" method="POST" action="{{ route('siswa.absensi.hadir') }}" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 items-start">
                    {{-- Left Column: Live Webcam + Photo Controls + Location Summary --}}
                    <div class="space-y-3">
                        <div class="rounded-2xl bg-white p-3.5 text-slate-900 border border-slate-200 shadow-2xs">
                            <div class="flex items-center justify-between gap-2 text-[11px] font-bold mb-2.5">
                                <span class="inline-flex items-center gap-1.5 text-slate-700">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400" aria-hidden="true"></span>
                                    <span>SELFIE PRESENSI · <span id="webcam-clock">{{ now()->format('H:i') }} WIB</span></span>
                                </span>
                                <span class="inline-flex items-center gap-1 rounded bg-emerald-600 px-2 py-0.5 text-[10px] font-bold text-white">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>Tepat Waktu</span>
                                </span>
                            </div>

                            <div id="selfie-frame" class="relative aspect-[4/3] w-full rounded-xl border border-slate-200 bg-slate-100 flex flex-col items-center justify-center overflow-hidden">
                                <video id="webcam-video" autoplay playsinline muted class="hidden w-full h-full object-cover"></video>
                                <canvas id="webcam-canvas" class="hidden w-full h-full object-cover"></canvas>
                                <div id="webcam-placeholder" class="px-4 text-center text-xs text-slate-400">
                                    Kamera siap untuk verifikasi wajah presensi
                                </div>
                                <div id="selfie-focus-frame" class="hidden absolute inset-[16%] pointer-events-none">
                                    <span class="absolute top-0 left-0 w-8 h-8 border-t-2 border-l-2 border-slate-400 transition-colors"></span>
                                    <span class="absolute top-0 right-0 w-8 h-8 border-t-2 border-r-2 border-slate-400 transition-colors"></span>
                                    <span class="absolute bottom-0 left-0 w-8 h-8 border-b-2 border-l-2 border-slate-400 transition-colors"></span>
                                    <span class="absolute bottom-0 right-0 w-8 h-8 border-b-2 border-r-2 border-slate-400 transition-colors"></span>
                                </div>
                                <div id="selfie-flash" class="hidden absolute inset-0 bg-white pointer-events-none"></div>

                                <div class="absolute bottom-3 inset-x-3 flex justify-center pointer-events-none">
                                    <span class="rounded-lg bg-white/95 border border-slate-200 px-3 py-1.5 text-[10px] font-medium text-slate-600 shadow-sm">
                                        Arahkan wajah ke kamera untuk mengambil selfie presensi
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <button type="button"
                                    id="btn-ambil-foto"
                                    class="flex-1 inline-flex items-center justify-center gap-2 rounded-xl border border-sky-200 bg-[#eef5f8] hover:bg-[#e1edf3] px-4 py-2.5 text-xs font-bold text-[#1d516b] transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0118.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span id="selfie-button-label">Ambil Selfie</span>
                            </button>

                        </div>

                        <div class="rounded-xl border border-sky-100 bg-[#f4f8fb] p-4 space-y-2 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500">Lokasi Presensi:</span>
                                <strong class="text-slate-900 text-right">{{ $industri?->nama ?? 'Belum ada penempatan' }}</strong>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500">Koordinat GPS:</span>
                                <span class="font-mono text-slate-700 text-right">{{ $latDisplay }}, {{ $lngDisplay }} (Akurasi 4m)</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500">Status Verifikasi:</span>
                                <span class="font-bold text-emerald-700 text-right">● Memenuhi Radius Kantor (&lt; {{ $radiusMax }}m) ✓</span>
                            </div>
                        </div>
                    </div>

                    {{-- Right Column: Session Info, Agenda, Discipline, Notification --}}
                    <div class="space-y-4">
                        <div class="rounded-xl border border-sky-100 bg-[#f4f8fb] p-4 space-y-3 text-xs">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2 font-extrabold text-slate-900">
                                    <svg class="w-4 h-4 text-[#1d516b]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Informasi Sesi Kehadiran</span>
                                </div>
                                <span class="rounded-md border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700">
                                    Shift Pagi Valid
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <p class="text-slate-500">Jadwal Shift:</p>
                                    <p class="mt-0.5 font-extrabold text-slate-900">Shift Pagi (08:00 - 17:00 WIB)</p>
                                </div>
                                <div>
                                    <p class="text-slate-500">Waktu Datang:</p>
                                    <p class="mt-0.5 font-extrabold text-emerald-700">✓ {{ now()->format('H:i:s') }} WIB</p>
                                </div>
                            </div>

                            <div class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-[11px] font-semibold text-emerald-700 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Status: Tidak memerlukan formulir dispensasi keterlambatan</span>
                            </div>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-white p-4 space-y-2 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-extrabold text-slate-900">Kedisiplinan Presensi Bulan Ini</span>
                                <span class="font-bold text-emerald-700">{{ $persentaseKehadiran }}% Tepat Waktu</span>
                            </div>
                            <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full bg-emerald-500 transition-all duration-300" style="width: {{ min(100, max(0, $persentaseKehadiran)) }}%;"></div>
                            </div>
                            <p class="text-[11px] text-slate-500">
                                {{ $hadirCount }} dari {{ max(1, $totalAbsensi) }} hari presensi hadir tepat waktu. Pertahankan rekor kedisiplinan Anda!
                            </p>
                        </div>


                        <div class="rounded-xl border border-slate-200 bg-white p-4 text-xs">
                            <div class="flex items-center gap-2 font-extrabold text-slate-900">
                                <svg class="w-4 h-4 text-[#1d516b]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Catatan Presensi Hari Ini</span>
                            </div>
                            <p class="mt-2 text-slate-600 leading-relaxed">Pastikan wajah terlihat jelas, kamera aktif, dan Anda berada dalam radius lokasi industri sebelum mengirim presensi.</p>
                        </div>
                    </div>
                </div>

                {{-- Bottom Action Bar inside #panel-hadir --}}
                <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <button type="button"
                                id="btn-kirim-hadir-confirm"
                                class="inline-flex items-center gap-2 rounded-xl bg-[#0b1f33] hover:bg-[#132f4c] px-5 py-2.5 text-xs sm:text-sm font-bold text-white shadow-2xs transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Kirim Presensi Sekarang</span>
                        </button>

                        <button type="submit"
                                class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2.5 text-xs font-bold text-slate-700 transition">
                            Simpan Draf
                        </button>

                        <button type="button"
                                data-absen-close
                                class="px-3 py-2.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                            Batal
                        </button>
                    </div>

                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <span>Waktu server: <strong id="panel-server-clock" class="text-slate-800 tabular-nums">{{ now()->format('H:i:s') }} WIB</strong></span>
                        <span aria-hidden="true">·</span>
                        <span class="font-semibold text-emerald-700">● Status: Terverifikasi</span>
                    </div>
                </div>
            </form>
        </div>

        {{-- Modal Konfirmasi Presensi Hadir --}}
        <div id="modal-konfirmasi-hadir"
             role="dialog"
             aria-modal="true"
             aria-labelledby="modal-hadir-title"
             class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
            <div id="modal-hadir-panel" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 id="modal-hadir-title" class="text-base font-extrabold text-slate-900">Konfirmasi Kirim Presensi</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Pastikan lokasi dan foto presensi hari ini sudah sesuai.</p>
                    </div>
                    <button type="button" id="btn-close-hadir-modal" aria-label="Tutup dialog" class="p-1 rounded-lg text-slate-400 hover:text-slate-700">×</button>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 space-y-2 text-xs">
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Status</span>
                        <strong class="text-emerald-700">Hadir Masuk Shift Pagi</strong>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Lokasi</span>
                        <strong class="text-slate-900 text-right">{{ $industri?->nama ?? '-' }}</strong>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Waktu</span>
                        <strong class="text-slate-900">{{ now()->format('H:i') }} WIB</strong>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2">
                    <button type="button" id="btn-batal-hadir-modal" class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2 text-xs font-bold text-slate-700">
                        Periksa Kembali
                    </button>
                    <button type="button" id="btn-submit-hadir-modal" class="rounded-xl bg-[#0b1f33] hover:bg-[#132f4c] px-4 py-2 text-xs font-bold text-white shadow-2xs">
                        Ya, Kirim Presensi
                    </button>
                </div>
            </div>
        </div>

        {{-- Expandable Form: Izin --}}
        <div id="panel-izin" class="hidden mt-5 pt-5 border-t border-slate-100">
            <form id="form-izin" method="POST" action="{{ route('siswa.absensi.izin') }}" enctype="multipart/form-data" class="space-y-5 text-xs">
                @csrf
                <div class="grid grid-cols-1 gap-6 items-start">
                    {{-- Left Column: Detail Permohonan Izin --}}
                    <div class="space-y-4">
                        <h3 class="flex items-center gap-2 text-sm font-extrabold text-slate-900">
                            <svg class="w-4 h-4 text-[#1d516b]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Detail Permohonan Izin</span>
                        </h3>

                        <div>
                            <label for="jenis-izin" class="block font-bold text-slate-700 mb-1.5">Jenis Izin <span class="text-rose-500">*</span></label>
                            <select id="jenis-izin" name="jenis_izin" required class="w-full rounded-xl border border-slate-200 bg-[#f4f8fb] px-3.5 py-2.5 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#1d516b] focus:outline-none focus:ring-2 focus:ring-[#1d516b]/15">
                                <option>Urusan Keluarga Mendesak</option>
                                <option>Keperluan Sekolah</option>
                                <option>Keperluan Pribadi</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="mulai-izin" class="block font-bold text-slate-700 mb-1.5">Tanggal Mulai <span class="text-rose-500">*</span></label>
                                <input id="mulai-izin" type="date" name="tanggal_mulai" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-slate-200 bg-[#f4f8fb] px-3.5 py-2.5 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#1d516b] focus:outline-none">
                            </div>
                            <div>
                                <label for="selesai-izin" class="block font-bold text-slate-700 mb-1.5">Tanggal Selesai <span class="text-rose-500">*</span></label>
                                <input id="selesai-izin" type="date" name="tanggal_selesai" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-slate-200 bg-[#f4f8fb] px-3.5 py-2.5 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#1d516b] focus:outline-none">
                            </div>
                        </div>

                        <div class="rounded-xl border border-sky-100 bg-[#f4f8fb] px-3.5 py-2.5 flex items-center gap-2 text-xs text-slate-600">
                            <svg class="w-4 h-4 text-[#1d516b] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>
                                Durasi permohonan: <strong id="izin-durasi-text" class="text-slate-900">1 Hari Kerja</strong>
                                <span id="izin-durasi-range" class="text-slate-500">({{ now()->locale('id')->translatedFormat('l, d M Y') }})</span>
                            </span>
                        </div>

                        <div>
                            <label for="keterangan-izin" class="block font-bold text-slate-700 mb-1.5">Alasan / Keterangan Rinci <span class="text-rose-500">*</span></label>
                            <textarea id="keterangan-izin"
                                      name="keterangan"
                                      rows="4"
                                      required
                                      placeholder="Jelaskan alasan pengajuan izin secara jelas..."
                                      class="w-full rounded-xl border border-slate-200 bg-[#f4f8fb] p-3.5 text-xs text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-[#1d516b] focus:outline-none focus:ring-2 focus:ring-[#1d516b]/15 leading-relaxed"></textarea>
                        </div>
                    </div>

                    {{-- Right Column: Unggah Dokumen Bukti --}}
                    <div class="space-y-4">
                        <h3 class="flex items-center gap-2 text-sm font-extrabold text-slate-900">
                            <svg class="w-4 h-4 text-[#1d516b]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                            </svg>
                            <span>Unggah Dokumen Bukti</span>
                        </h3>

                        <div>
                            <label for="dokumen-izin" class="block font-bold text-slate-700 mb-1.5">
                                Surat Permohonan / Bukti Pendukung <span class="text-rose-500">*</span>
                            </label>

                            <div id="izin-dropzone" class="rounded-xl border-2 border-dashed border-slate-300 bg-slate-50/60 p-4 space-y-3">
                                <input id="dokumen-izin" type="file" name="dokumen_izin" accept=".pdf,.jpg,.jpeg,.png" required class="sr-only">

                                <label id="izin-empty-prompt" for="dokumen-izin" class="flex flex-col items-center justify-center py-4 text-center cursor-pointer">
                                    <span class="w-9 h-9 rounded-full bg-white border border-slate-200 text-[#1d516b] flex items-center justify-center shadow-2xs" aria-hidden="true">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                        </svg>
                                    </span>
                                    <span class="mt-2 font-bold text-[#1d516b]">Klik untuk unggah surat izin</span>
                                    <span class="mt-0.5 text-[11px] text-slate-500">atau seret berkas ke area ini</span>
                                </label>

                                <div id="izin-file-card" class="hidden rounded-xl border border-slate-200 bg-white p-3 items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span id="izin-file-badge" class="w-9 h-9 rounded-lg bg-rose-50 border border-rose-200 text-rose-600 font-extrabold text-[11px] flex items-center justify-center shrink-0">
                                            PDF
                                        </span>
                                        <div class="min-w-0">
                                            <p id="izin-file-name" class="font-bold text-slate-900 truncate">-</p>
                                            <p class="text-[11px] text-slate-500">
                                                <span id="izin-file-size">0 KB</span> · <span class="font-semibold text-emerald-700">Terunggah &amp; Valid ✓</span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1 shrink-0">
                                        <button type="button" id="btn-preview-izin" aria-label="Pratinjau dokumen" class="p-1.5 rounded-lg text-slate-500 hover:text-[#1d516b] hover:bg-slate-100 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                        <button type="button" id="btn-remove-izin" aria-label="Hapus dokumen" class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-2 pt-1 text-[11px] text-slate-500">
                                    <span>Format PDF, JPG, atau PNG (Maks. 5 MB)</span>
                                    <label for="dokumen-izin" class="font-bold text-[#1d516b] hover:underline cursor-pointer">+ Ganti Berkas</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bottom Action Bar inside #panel-izin --}}
                <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <button type="button"
                                id="btn-kirim-izin-confirm"
                                class="inline-flex items-center gap-2 rounded-xl bg-[#1d516b] hover:bg-[#153e52] px-5 py-2.5 text-xs sm:text-sm font-bold text-white shadow-2xs transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                            <span>Kirim Permohonan Izin</span>
                        </button>

                        <button type="button"
                                data-absen-close
                                class="px-4 py-2.5 text-xs font-bold text-slate-700 hover:text-slate-900 transition">
                            Batal
                        </button>
                    </div>

                    <div class="text-xs text-slate-500">
                        Waktu server: <strong id="izin-server-clock" class="text-slate-800 tabular-nums">{{ now()->format('H:i:s') }} WIB</strong>
                    </div>
                </div>
            </form>
        </div>

        {{-- Modal Konfirmasi Permohonan Izin --}}
        <div id="modal-konfirmasi-izin"
             role="dialog"
             aria-modal="true"
             aria-labelledby="modal-izin-title"
             class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
            <div id="modal-izin-panel" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 id="modal-izin-title" class="text-base font-extrabold text-slate-900">Konfirmasi Pengiriman Izin</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Pastikan jenis izin, rentang tanggal, dan berkas bukti sudah sesuai.</p>
                    </div>
                    <button type="button" id="btn-close-izin-modal" aria-label="Tutup dialog" class="p-1 rounded-lg text-slate-400 hover:text-slate-700">×</button>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 space-y-2 text-xs">
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Jenis Izin</span>
                        <strong id="konf-izin-jenis" class="text-slate-900 text-right">-</strong>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Periode</span>
                        <strong id="konf-izin-periode" class="text-slate-900 text-right">-</strong>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Dokumen</span>
                        <strong id="konf-izin-dokumen" class="text-emerald-700 text-right truncate">-</strong>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2">
                    <button type="button" id="btn-batal-izin-modal" class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2 text-xs font-bold text-slate-700">
                        Periksa Kembali
                    </button>
                    <button type="button" id="btn-submit-izin-modal" class="rounded-xl bg-[#1d516b] hover:bg-[#153e52] px-4 py-2 text-xs font-bold text-white shadow-2xs">
                        Ya, Kirim Permohonan
                    </button>
                </div>
            </div>
        </div>

        {{-- Expandable Form: Sakit --}}
        <div id="panel-sakit" class="hidden mt-5 pt-5 border-t border-slate-100">
            <form id="form-sakit" method="POST" action="{{ route('siswa.absensi.sakit') }}" enctype="multipart/form-data" class="space-y-5 text-xs">
                @csrf
                <div class="grid grid-cols-1 gap-6 items-start">
                    {{-- Left Column: Detail Keterangan Sakit --}}
                    <div class="space-y-4">
                        <h3 class="flex items-center gap-2 text-sm font-extrabold text-slate-900">
                            <svg class="w-4 h-4 text-[#1d516b]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Detail Keterangan Sakit</span>
                        </h3>

                        <div>
                            <label for="faskes-sakit" class="block font-bold text-slate-700 mb-1.5">Nama Faskes / Dokter <span class="text-rose-500">*</span></label>
                            <input id="faskes-sakit"
                                   type="text"
                                   name="faskes"
                                   required
                                   placeholder="Contoh: Klinik Pratama / dr. Anwar"
                                   class="w-full rounded-xl border border-slate-200 bg-[#f4f8fb] px-3.5 py-2.5 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#1d516b] focus:outline-none focus:ring-2 focus:ring-[#1d516b]/15">
                        </div>

                        <div>
                            <label for="diagnosa-sakit" class="block font-bold text-slate-700 mb-1.5">Diagnosa / Keluhan <span class="text-rose-500">*</span></label>
                            <input id="diagnosa-sakit"
                                   type="text"
                                   name="diagnosa"
                                   required
                                   placeholder="Contoh: Demam &amp; Flu"
                                   class="w-full rounded-xl border border-slate-200 bg-[#f4f8fb] px-3.5 py-2.5 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#1d516b] focus:outline-none focus:ring-2 focus:ring-[#1d516b]/15">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="mulai-sakit" class="block font-bold text-slate-700 mb-1.5">Mulai Istirahat <span class="text-rose-500">*</span></label>
                                <input id="mulai-sakit" type="date" name="tanggal_mulai" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-slate-200 bg-[#f4f8fb] px-3.5 py-2.5 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#1d516b] focus:outline-none">
                            </div>
                            <div>
                                <label for="selesai-sakit" class="block font-bold text-slate-700 mb-1.5">Selesai Istirahat <span class="text-rose-500">*</span></label>
                                <input id="selesai-sakit" type="date" name="tanggal_selesai" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-slate-200 bg-[#f4f8fb] px-3.5 py-2.5 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#1d516b] focus:outline-none">
                            </div>
                        </div>

                        <div class="rounded-xl border border-sky-100 bg-[#f4f8fb] px-3.5 py-2.5 flex items-center gap-2 text-xs text-slate-600">
                            <svg class="w-4 h-4 text-[#1d516b] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>
                                Masa istirahat: <strong id="sakit-durasi-text" class="text-slate-900">1 Hari</strong>
                                <span id="sakit-durasi-range" class="text-slate-500">({{ now()->locale('id')->translatedFormat('l, d M Y') }})</span>
                            </span>
                        </div>

                        <div>
                            <label for="catatan-sakit" class="block font-bold text-slate-700 mb-1.5">Catatan Tambahan</label>
                            <textarea id="catatan-sakit"
                                      name="catatan"
                                      rows="3"
                                      placeholder="Catatan saran dokter atau lama istirahat..."
                                      class="w-full rounded-xl border border-slate-200 bg-[#f4f8fb] p-3.5 text-xs text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-[#1d516b] focus:outline-none focus:ring-2 focus:ring-[#1d516b]/15 leading-relaxed"></textarea>
                        </div>

                    </div>

                    {{-- Right Column: Unggah Dokumen Bukti Medis --}}
                    <div class="space-y-4">
                        <h3 class="flex items-center gap-2 text-sm font-extrabold text-slate-900">
                            <svg class="w-4 h-4 text-[#1d516b]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                            </svg>
                            <span>Unggah Dokumen Bukti Medis</span>
                        </h3>

                        <div>
                            <label for="dokumen-sakit" class="block font-bold text-slate-700 mb-1.5">
                                Unggah surat keterangan dokter <span class="text-rose-500">*</span>
                            </label>

                            <div id="sakit-dropzone" class="rounded-xl border-2 border-dashed border-slate-300 bg-slate-50/60 p-4 space-y-3">
                                <input id="dokumen-sakit" type="file" name="dokumen_sakit" accept=".pdf,.jpg,.jpeg,.png" required class="sr-only">

                                <label id="sakit-empty-prompt" for="dokumen-sakit" class="flex flex-col items-center justify-center py-4 text-center cursor-pointer">
                                    <span class="w-9 h-9 rounded-full bg-white border border-slate-200 text-[#1d516b] flex items-center justify-center shadow-2xs" aria-hidden="true">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                        </svg>
                                    </span>
                                    <span class="mt-2 font-bold text-[#1d516b]">Unggah surat keterangan dokter</span>
                                    <span class="mt-0.5 text-[11px] text-slate-500">Format PDF, JPG, atau PNG (maks. 5 MB)</span>
                                </label>

                                <div id="sakit-file-card" class="hidden rounded-xl border border-slate-200 bg-white p-3 items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span id="sakit-file-badge" class="w-9 h-9 rounded-lg bg-rose-50 border border-rose-200 text-rose-600 font-extrabold text-[11px] flex items-center justify-center shrink-0">
                                            PDF
                                        </span>
                                        <div class="min-w-0">
                                            <p id="sakit-file-name" class="font-bold text-slate-900 truncate">-</p>
                                            <p class="text-[11px] text-slate-500">
                                                <span id="sakit-file-size">0 KB</span> · <span class="font-semibold text-emerald-700">Terunggah &amp; Valid ✓</span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1 shrink-0">
                                        <button type="button" id="btn-preview-sakit" aria-label="Pratinjau dokumen" class="p-1.5 rounded-lg text-slate-500 hover:text-[#1d516b] hover:bg-slate-100 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                        <button type="button" id="btn-remove-sakit" aria-label="Hapus dokumen" class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-2 pt-1 text-[11px] text-slate-500">
                                    <span>Format PDF, JPG, atau PNG (maks. 5 MB)</span>
                                    <label for="dokumen-sakit" class="font-bold text-[#1d516b] hover:underline cursor-pointer">+ Ganti Berkas</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bottom Action Bar inside #panel-sakit --}}
                <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <button type="button"
                                id="btn-kirim-sakit-confirm"
                                class="inline-flex items-center gap-2 rounded-xl bg-[#1d516b] hover:bg-[#153e52] px-5 py-2.5 text-xs sm:text-sm font-bold text-white shadow-2xs transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                            <span>Kirim Keterangan Sakit</span>
                        </button>

                        <button type="button"
                                data-absen-close
                                class="px-4 py-2.5 text-xs font-bold text-slate-700 hover:text-slate-900 transition">
                            Batal
                        </button>
                    </div>

                    <div class="text-xs text-slate-500">
                        Waktu server: <strong id="sakit-server-clock" class="text-slate-800 tabular-nums">{{ now()->format('H:i:s') }} WIB</strong>
                    </div>
                </div>
            </form>
        </div>

        {{-- Modal Konfirmasi Keterangan Sakit --}}
        <div id="modal-konfirmasi-sakit"
             role="dialog"
             aria-modal="true"
             aria-labelledby="modal-sakit-title"
             class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
            <div id="modal-sakit-panel" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 id="modal-sakit-title" class="text-base font-extrabold text-slate-900">Konfirmasi Keterangan Sakit</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Pastikan data faskes, masa istirahat, dan berkas surat medis sudah sesuai.</p>
                    </div>
                    <button type="button" id="btn-close-sakit-modal" aria-label="Tutup dialog" class="p-1 rounded-lg text-slate-400 hover:text-slate-700">×</button>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 space-y-2 text-xs">
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Faskes / Dokter</span>
                        <strong id="konf-sakit-faskes" class="text-slate-900 text-right">-</strong>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Diagnosa</span>
                        <strong id="konf-sakit-diagnosa" class="text-slate-900 text-right">-</strong>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Periode</span>
                        <strong id="konf-sakit-periode" class="text-slate-900 text-right">-</strong>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Dokumen</span>
                        <strong id="konf-sakit-dokumen" class="text-emerald-700 text-right truncate">-</strong>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2">
                    <button type="button" id="btn-batal-sakit-modal" class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2 text-xs font-bold text-slate-700">
                        Periksa Kembali
                    </button>
                    <button type="button" id="btn-submit-sakit-modal" class="rounded-xl bg-[#1d516b] hover:bg-[#153e52] px-4 py-2 text-xs font-bold text-white shadow-2xs">
                        Ya, Kirim Keterangan Sakit
                    </button>
                </div>
            </div>
        </div>

        {{-- Card Footer: Server Time & Verification Status --}}
        <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
            <div class="flex flex-wrap items-center gap-2">
                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/>
                </svg>
                <span>Waktu server: <strong id="server-clock" class="text-slate-800 tabular-nums">{{ now()->format('H:i:s') }} WIB</strong></span>
                <span aria-hidden="true">·</span>
                <span class="inline-flex items-center gap-1.5 font-semibold {{ $today ? 'text-emerald-700' : 'text-amber-700' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $today ? 'bg-emerald-500' : 'bg-amber-500' }}" aria-hidden="true"></span>
                    <span>Status: {{ $today ? 'Terverifikasi' : 'Menunggu Presensi' }}</span>
                </span>
            </div>

            @if(!$today)
                <span class="text-[11px] text-slate-500">{{ $hasPenempatanPkl ? 'Klik kartu Hadir, Izin, atau Sakit untuk mengisi presensi' : 'Ajukan tempat PKL sebelum mengisi presensi.' }}</span>
            @endif
        </div>
    </section>

</div>

@if(!$hasPenempatanPkl)
    <div id="modal-penempatan-absensi" role="dialog" aria-modal="true" aria-labelledby="modal-penempatan-absensi-title" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs">
        <div class="w-full max-w-sm rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-amber-200 bg-amber-50 text-amber-700" aria-hidden="true">!</span>
                <div>
                    <h2 id="modal-penempatan-absensi-title" class="text-base font-extrabold text-slate-900">Presensi belum tersedia</h2>
                    <p class="mt-1 text-xs leading-relaxed text-slate-600">Silakan ajukan tempat PKL terlebih dahulu.</p>
                </div>
            </div>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" data-close-placement-alert class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">Nanti</button>
                <a href="{{ route('siswa.ajukan-pkl') }}" class="rounded-xl bg-[#1d516b] px-4 py-2 text-xs font-bold text-white hover:bg-[#153e52]">Ajukan PKL</a>
            </div>
        </div>
    </div>
@endif

<script>
    (function () {
        const placementModal = document.getElementById('modal-penempatan-absensi');
        const placementTriggers = document.querySelectorAll('[data-placement-alert]');

        placementTriggers.forEach((trigger) => trigger.addEventListener('click', () => {
            placementModal?.classList.remove('hidden');
            placementModal?.querySelector('[data-close-placement-alert]')?.focus();
        }));
        placementModal?.querySelector('[data-close-placement-alert]')?.addEventListener('click', () => placementModal.classList.add('hidden'));
        placementModal?.addEventListener('click', (event) => {
            if (event.target === placementModal) placementModal.classList.add('hidden');
        });

        const panels = {
            hadir: document.getElementById('panel-hadir'),
            izin: document.getElementById('panel-izin'),
            sakit: document.getElementById('panel-sakit'),
        };
        const tabButtons = document.querySelectorAll('[data-absen-tab]');
        const hadirTag = document.querySelector('[data-hadir-tag]');
        const izinTag = document.querySelector('[data-izin-tag]');
        const sakitTag = document.querySelector('[data-sakit-tag]');
        const footerBar = document.getElementById('server-clock')?.closest('.mt-5');

        const videoEl = document.getElementById('webcam-video');
        const canvasEl = document.getElementById('webcam-canvas');
        const placeholderEl = document.getElementById('webcam-placeholder');
        const selfieFrame = document.getElementById('selfie-focus-frame');
        const selfieFlash = document.getElementById('selfie-flash');
        const btnAmbilFoto = document.getElementById('btn-ambil-foto');
        const selfieButtonLabel = document.getElementById('selfie-button-label');
        let mediaStream = null;
        let snapshotTaken = false;

        async function startWebcam() {
            if (!videoEl || !navigator.mediaDevices?.getUserMedia || mediaStream) return;
            try {
                mediaStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
                videoEl.srcObject = mediaStream;
                videoEl.classList.remove('hidden');
                canvasEl?.classList.add('hidden');
                placeholderEl?.classList.add('hidden');
                selfieFrame?.classList.remove('hidden');
                snapshotTaken = false;
            } catch (err) {
                // Camera not available or permission declined; fallback placeholder stays visible
            }
        }

        function stopWebcam() {
            if (mediaStream) {
                mediaStream.getTracks().forEach((t) => t.stop());
                mediaStream = null;
            }
        }

        btnAmbilFoto?.addEventListener('click', () => {
            if (!videoEl || !canvasEl || !mediaStream) {
                startWebcam();
                return;
            }
            if (!snapshotTaken) {
                canvasEl.width = videoEl.videoWidth || 640;
                canvasEl.height = videoEl.videoHeight || 480;
                const ctx = canvasEl.getContext('2d');
                if (ctx) ctx.drawImage(videoEl, 0, 0, canvasEl.width, canvasEl.height);
                canvasEl.classList.remove('hidden');
                videoEl.classList.add('hidden');
                selfieFrame?.classList.add('hidden');
                if (selfieFlash) {
                    selfieFlash.classList.remove('hidden');
                    selfieFlash.animate([{ opacity: 0 }, { opacity: 0.95 }, { opacity: 0 }], { duration: 220, easing: 'ease-out' });
                    setTimeout(() => selfieFlash.classList.add('hidden'), 240);
                }
                if (selfieButtonLabel) selfieButtonLabel.textContent = 'Ulangi Selfie';
                snapshotTaken = true;
            } else {
                canvasEl.classList.add('hidden');
                videoEl.classList.remove('hidden');
                selfieFrame?.classList.remove('hidden');
                if (selfieButtonLabel) selfieButtonLabel.textContent = 'Ambil Selfie';
                snapshotTaken = false;
            }
        });

        function closeAllPanels() {
            Object.values(panels).forEach((p) => p?.classList.add('hidden'));
            tabButtons.forEach((b) => {
                b.classList.remove('border-emerald-500', 'bg-emerald-50/40', 'border-[#1d516b]', 'bg-[#eef5f8]/60', 'border-rose-400', 'bg-rose-50/40', 'border-2');
                b.classList.add('border-slate-200', 'bg-white');
            });
            hadirTag?.classList.add('hidden');
            izinTag?.classList.add('hidden');
            sakitTag?.classList.add('hidden');
            footerBar?.classList.remove('hidden');
            stopWebcam();
        }

        tabButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const key = btn.getAttribute('data-absen-tab');
                const target = panels[key];
                if (!target) return;
                const isHidden = target.classList.contains('hidden');
                closeAllPanels();
                if (isHidden) {
                    target.classList.remove('hidden');
                    btn.classList.remove('border-slate-200', 'bg-white');
                    if (key === 'hadir') {
                        btn.classList.add('border-2', 'border-emerald-500', 'bg-emerald-50/40');
                        hadirTag?.classList.remove('hidden');
                        footerBar?.classList.add('hidden');
                        startWebcam();
                    } else if (key === 'izin') {
                        btn.classList.add('border-2', 'border-[#1d516b]', 'bg-[#eef5f8]/60');
                        izinTag?.classList.remove('hidden');
                        footerBar?.classList.add('hidden');
                    } else if (key === 'sakit') {
                        btn.classList.add('border-2', 'border-rose-400', 'bg-rose-50/40');
                        sakitTag?.classList.remove('hidden');
                        footerBar?.classList.add('hidden');
                    }
                    target.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });
        });

        document.querySelectorAll('[data-absen-close]').forEach((btn) => {
            btn.addEventListener('click', closeAllPanels);
        });

        const modalHadir = document.getElementById('modal-konfirmasi-hadir');
        const panelHadirModal = document.getElementById('modal-hadir-panel');
        const btnOpenHadirModal = document.getElementById('btn-kirim-hadir-confirm');
        const btnCloseHadirModal = document.getElementById('btn-close-hadir-modal');
        const btnBatalHadirModal = document.getElementById('btn-batal-hadir-modal');
        const btnSubmitHadirModal = document.getElementById('btn-submit-hadir-modal');
        const formHadir = document.getElementById('form-hadir');

        function closeHadirModal() {
            modalHadir?.classList.add('hidden');
            btnOpenHadirModal?.focus();
        }

        btnOpenHadirModal?.addEventListener('click', () => {
            modalHadir?.classList.remove('hidden');
            btnSubmitHadirModal?.focus();
        });
        btnCloseHadirModal?.addEventListener('click', closeHadirModal);
        btnBatalHadirModal?.addEventListener('click', closeHadirModal);
        btnSubmitHadirModal?.addEventListener('click', () => formHadir?.submit());
        modalHadir?.addEventListener('click', (e) => {
            if (panelHadirModal && !panelHadirModal.contains(e.target)) closeHadirModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && placementModal && !placementModal.classList.contains('hidden')) {
                placementModal.classList.add('hidden');
            }
            if (e.key === 'Escape' && modalHadir && !modalHadir.classList.contains('hidden')) {
                closeHadirModal();
            }
            if (e.key === 'Escape' && modalIzin && !modalIzin.classList.contains('hidden')) {
                closeIzinModal();
            }
            if (e.key === 'Escape' && modalSakit && !modalSakit.classList.contains('hidden')) {
                closeSakitModal();
            }
        });

        // Izin form helpers (duration, file dropzone/preview, confirmation modal)
        const mulaiIzin = document.getElementById('mulai-izin');
        const selesaiIzin = document.getElementById('selesai-izin');
        const durasiText = document.getElementById('izin-durasi-text');
        const durasiRange = document.getElementById('izin-durasi-range');

        function formatShortIndo(dateStr) {
            if (!dateStr) return '-';
            const dt = new Date(dateStr + 'T00:00:00');
            if (Number.isNaN(dt.getTime())) return dateStr;
            return dt.toLocaleDateString('id-ID', { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' });
        }

        function syncIzinDuration() {
            if (!mulaiIzin?.value || !selesaiIzin?.value || !durasiText || !durasiRange) return;
            const d1 = new Date(mulaiIzin.value + 'T00:00:00');
            const d2 = new Date(selesaiIzin.value + 'T00:00:00');
            const days = Math.max(1, Math.round((d2 - d1) / (1000 * 60 * 60 * 24)) + 1);
            durasiText.textContent = `${days} Hari Kerja`;
            durasiRange.textContent = d1.getTime() === d2.getTime()
                ? `(${formatShortIndo(mulaiIzin.value)})`
                : `(${formatShortIndo(mulaiIzin.value)} - ${formatShortIndo(selesaiIzin.value)})`;
        }
        mulaiIzin?.addEventListener('change', syncIzinDuration);
        selesaiIzin?.addEventListener('change', syncIzinDuration);
        syncIzinDuration();

        const izinDropzone = document.getElementById('izin-dropzone');
        const izinFileInput = document.getElementById('dokumen-izin');
        const izinEmptyPrompt = document.getElementById('izin-empty-prompt');
        const izinFileCard = document.getElementById('izin-file-card');
        const izinFileBadge = document.getElementById('izin-file-badge');
        const izinFileName = document.getElementById('izin-file-name');
        const izinFileSize = document.getElementById('izin-file-size');
        const btnPreviewIzin = document.getElementById('btn-preview-izin');
        const btnRemoveIzin = document.getElementById('btn-remove-izin');
        let izinPreviewUrl = null;

        function showIzinFile(file) {
            if (!file) return;
            if (izinPreviewUrl) URL.revokeObjectURL(izinPreviewUrl);
            izinPreviewUrl = URL.createObjectURL(file);
            const ext = (file.name.split('.').pop() || 'FILE').toUpperCase().slice(0, 4);
            izinFileBadge.textContent = ext;
            izinFileName.textContent = file.name;
            izinFileSize.textContent = file.size < 1024 * 1024
                ? `${Math.max(1, Math.round(file.size / 1024))} KB`
                : `${(file.size / (1024 * 1024)).toFixed(1)} MB`;
            izinEmptyPrompt?.classList.add('hidden');
            izinFileCard?.classList.remove('hidden');
            izinFileCard?.classList.add('flex');
        }

        izinFileInput?.addEventListener('change', () => {
            if (izinFileInput.files?.[0]) showIzinFile(izinFileInput.files[0]);
        });

        if (izinDropzone && izinFileInput) {
            ['dragenter', 'dragover'].forEach((evt) => {
                izinDropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    izinDropzone.classList.add('border-[#1d516b]', 'bg-[#eef5f8]/50');
                });
            });
            ['dragleave', 'drop'].forEach((evt) => {
                izinDropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    izinDropzone.classList.remove('border-[#1d516b]', 'bg-[#eef5f8]/50');
                });
            });
            izinDropzone.addEventListener('drop', (e) => {
                const files = e.dataTransfer?.files;
                if (files && files.length > 0) {
                    const dt = new DataTransfer();
                    dt.items.add(files[0]);
                    izinFileInput.files = dt.files;
                    showIzinFile(files[0]);
                }
            });
        }

        btnPreviewIzin?.addEventListener('click', () => {
            if (izinPreviewUrl) window.open(izinPreviewUrl, '_blank', 'noopener,noreferrer');
        });

        btnRemoveIzin?.addEventListener('click', () => {
            if (izinFileInput) izinFileInput.value = '';
            if (izinPreviewUrl) {
                URL.revokeObjectURL(izinPreviewUrl);
                izinPreviewUrl = null;
            }
            izinFileCard?.classList.add('hidden');
            izinFileCard?.classList.remove('flex');
            izinEmptyPrompt?.classList.remove('hidden');
        });

        const formIzin = document.getElementById('form-izin');
        const modalIzin = document.getElementById('modal-konfirmasi-izin');
        const panelIzinModal = document.getElementById('modal-izin-panel');
        const btnOpenIzinModal = document.getElementById('btn-kirim-izin-confirm');
        const btnCloseIzinModal = document.getElementById('btn-close-izin-modal');
        const btnBatalIzinModal = document.getElementById('btn-batal-izin-modal');
        const btnSubmitIzinModal = document.getElementById('btn-submit-izin-modal');
        const jenisIzinEl = document.getElementById('jenis-izin');
        const konfIzinJenis = document.getElementById('konf-izin-jenis');
        const konfIzinPeriode = document.getElementById('konf-izin-periode');
        const konfIzinDokumen = document.getElementById('konf-izin-dokumen');

        function closeIzinModal() {
            modalIzin?.classList.add('hidden');
            btnOpenIzinModal?.focus();
        }

        btnOpenIzinModal?.addEventListener('click', () => {
            if (!formIzin) return;
            if (!formIzin.reportValidity()) return;
            konfIzinJenis.textContent = jenisIzinEl?.value || '-';
            konfIzinPeriode.textContent = `${mulaiIzin?.value || '-'} s.d. ${selesaiIzin?.value || '-'}`;
            konfIzinDokumen.textContent = izinFileInput?.files?.[0]?.name || '-';
            modalIzin?.classList.remove('hidden');
            btnSubmitIzinModal?.focus();
        });
        btnCloseIzinModal?.addEventListener('click', closeIzinModal);
        btnBatalIzinModal?.addEventListener('click', closeIzinModal);
        btnSubmitIzinModal?.addEventListener('click', () => formIzin?.submit());
        modalIzin?.addEventListener('click', (e) => {
            if (panelIzinModal && !panelIzinModal.contains(e.target)) closeIzinModal();
        });

        // Sakit form helpers (duration, file dropzone/preview, confirmation modal)
        const mulaiSakit = document.getElementById('mulai-sakit');
        const selesaiSakit = document.getElementById('selesai-sakit');
        const sakitDurasiText = document.getElementById('sakit-durasi-text');
        const sakitDurasiRange = document.getElementById('sakit-durasi-range');

        function syncSakitDuration() {
            if (!mulaiSakit?.value || !selesaiSakit?.value || !sakitDurasiText || !sakitDurasiRange) return;
            const d1 = new Date(mulaiSakit.value + 'T00:00:00');
            const d2 = new Date(selesaiSakit.value + 'T00:00:00');
            const days = Math.max(1, Math.round((d2 - d1) / (1000 * 60 * 60 * 24)) + 1);
            sakitDurasiText.textContent = `${days} Hari`;
            sakitDurasiRange.textContent = d1.getTime() === d2.getTime()
                ? `(${formatShortIndo(mulaiSakit.value)})`
                : `(${formatShortIndo(mulaiSakit.value)} - ${formatShortIndo(selesaiSakit.value)})`;
        }
        mulaiSakit?.addEventListener('change', syncSakitDuration);
        selesaiSakit?.addEventListener('change', syncSakitDuration);
        syncSakitDuration();

        const sakitDropzone = document.getElementById('sakit-dropzone');
        const sakitFileInput = document.getElementById('dokumen-sakit');
        const sakitEmptyPrompt = document.getElementById('sakit-empty-prompt');
        const sakitFileCard = document.getElementById('sakit-file-card');
        const sakitFileBadge = document.getElementById('sakit-file-badge');
        const sakitFileName = document.getElementById('sakit-file-name');
        const sakitFileSize = document.getElementById('sakit-file-size');
        const btnPreviewSakit = document.getElementById('btn-preview-sakit');
        const btnRemoveSakit = document.getElementById('btn-remove-sakit');
        let sakitPreviewUrl = null;

        function showSakitFile(file) {
            if (!file) return;
            if (sakitPreviewUrl) URL.revokeObjectURL(sakitPreviewUrl);
            sakitPreviewUrl = URL.createObjectURL(file);
            const ext = (file.name.split('.').pop() || 'FILE').toUpperCase().slice(0, 4);
            sakitFileBadge.textContent = ext;
            sakitFileName.textContent = file.name;
            sakitFileSize.textContent = file.size < 1024 * 1024
                ? `${Math.max(1, Math.round(file.size / 1024))} KB`
                : `${(file.size / (1024 * 1024)).toFixed(1)} MB`;
            sakitEmptyPrompt?.classList.add('hidden');
            sakitFileCard?.classList.remove('hidden');
            sakitFileCard?.classList.add('flex');
        }

        sakitFileInput?.addEventListener('change', () => {
            if (sakitFileInput.files?.[0]) showSakitFile(sakitFileInput.files[0]);
        });

        if (sakitDropzone && sakitFileInput) {
            ['dragenter', 'dragover'].forEach((evt) => {
                sakitDropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    sakitDropzone.classList.add('border-[#1d516b]', 'bg-[#eef5f8]/50');
                });
            });
            ['dragleave', 'drop'].forEach((evt) => {
                sakitDropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    sakitDropzone.classList.remove('border-[#1d516b]', 'bg-[#eef5f8]/50');
                });
            });
            sakitDropzone.addEventListener('drop', (e) => {
                const files = e.dataTransfer?.files;
                if (files && files.length > 0) {
                    const dt = new DataTransfer();
                    dt.items.add(files[0]);
                    sakitFileInput.files = dt.files;
                    showSakitFile(files[0]);
                }
            });
        }

        btnPreviewSakit?.addEventListener('click', () => {
            if (sakitPreviewUrl) window.open(sakitPreviewUrl, '_blank', 'noopener,noreferrer');
        });

        btnRemoveSakit?.addEventListener('click', () => {
            if (sakitFileInput) sakitFileInput.value = '';
            if (sakitPreviewUrl) {
                URL.revokeObjectURL(sakitPreviewUrl);
                sakitPreviewUrl = null;
            }
            sakitFileCard?.classList.add('hidden');
            sakitFileCard?.classList.remove('flex');
            sakitEmptyPrompt?.classList.remove('hidden');
        });

        const formSakit = document.getElementById('form-sakit');
        const modalSakit = document.getElementById('modal-konfirmasi-sakit');
        const panelSakitModal = document.getElementById('modal-sakit-panel');
        const btnOpenSakitModal = document.getElementById('btn-kirim-sakit-confirm');
        const btnCloseSakitModal = document.getElementById('btn-close-sakit-modal');
        const btnBatalSakitModal = document.getElementById('btn-batal-sakit-modal');
        const btnSubmitSakitModal = document.getElementById('btn-submit-sakit-modal');
        const faskesSakitEl = document.getElementById('faskes-sakit');
        const diagnosaSakitEl = document.getElementById('diagnosa-sakit');
        const konfSakitFaskes = document.getElementById('konf-sakit-faskes');
        const konfSakitDiagnosa = document.getElementById('konf-sakit-diagnosa');
        const konfSakitPeriode = document.getElementById('konf-sakit-periode');
        const konfSakitDokumen = document.getElementById('konf-sakit-dokumen');

        function closeSakitModal() {
            modalSakit?.classList.add('hidden');
            btnOpenSakitModal?.focus();
        }

        btnOpenSakitModal?.addEventListener('click', () => {
            if (!formSakit) return;
            if (!formSakit.reportValidity()) return;
            konfSakitFaskes.textContent = faskesSakitEl?.value || '-';
            konfSakitDiagnosa.textContent = diagnosaSakitEl?.value || '-';
            konfSakitPeriode.textContent = `${mulaiSakit?.value || '-'} s.d. ${selesaiSakit?.value || '-'}`;
            konfSakitDokumen.textContent = sakitFileInput?.files?.[0]?.name || '-';
            modalSakit?.classList.remove('hidden');
            btnSubmitSakitModal?.focus();
        });
        btnCloseSakitModal?.addEventListener('click', closeSakitModal);
        btnBatalSakitModal?.addEventListener('click', closeSakitModal);
        btnSubmitSakitModal?.addEventListener('click', () => formSakit?.submit());
        modalSakit?.addEventListener('click', (e) => {
            if (panelSakitModal && !panelSakitModal.contains(e.target)) closeSakitModal();
        });

        const clockEl = document.getElementById('server-clock');
        const panelClockEl = document.getElementById('panel-server-clock');
        const izinClockEl = document.getElementById('izin-server-clock');
        const sakitClockEl = document.getElementById('sakit-server-clock');
        const webcamSecEl = document.getElementById('webcam-sec');
        const webcamClockEl = document.getElementById('webcam-clock');

        let serverNow = {{ now()->timestamp }} * 1000;
        const jakartaTime = (timestamp) => Object.fromEntries(new Intl.DateTimeFormat('en-GB', {
            timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false,
        }).formatToParts(new Date(timestamp)).filter(({ type }) => type !== 'literal').map(({ type, value }) => [type, value]));
        const updateClocks = () => {
            const now = jakartaTime(serverNow);
            const hh = now.hour;
            const mm = now.minute;
            const ss = now.second;
            const full = `${hh}:${mm}:${ss} WIB`;
            if (clockEl) clockEl.textContent = full;
            if (panelClockEl) panelClockEl.textContent = full;
            if (izinClockEl) izinClockEl.textContent = full;
            if (sakitClockEl) sakitClockEl.textContent = full;
            if (webcamSecEl) webcamSecEl.textContent = `${hh}:${mm}:${ss}`;
            if (webcamClockEl) webcamClockEl.textContent = `${hh}:${mm} WIB`;
            serverNow += 1000;
        };
        updateClocks();
        setInterval(updateClocks, 1000);
    })();
</script>
@endsection
