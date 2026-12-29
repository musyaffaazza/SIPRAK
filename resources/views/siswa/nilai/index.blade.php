@extends('layouts.siswa')

@section('title', 'Nilai PKL - SIPRAK')

@section('content')
@php
    $pengajuan = $hasPenempatanPkl ? $siswa->pengajuanPkl : null;
    $industri = $pengajuan?->industri;
    $penilaian = $items->first();
    $nilaiAkhir = $penilaian?->nilai_akhir !== null ? (float) $penilaian->nilai_akhir : null;
    $nilaiPembimbing = $penilaian?->nilai_pembimbing !== null ? (float) $penilaian->nilai_pembimbing : null;
    $nilaiIndustri = $penilaian?->nilai_industri !== null ? (float) $penilaian->nilai_industri : null;
    $hasScore = $nilaiAkhir !== null || $nilaiPembimbing !== null || $nilaiIndustri !== null;
    $scoreDisplay = $nilaiAkhir !== null ? rtrim(rtrim(number_format($nilaiAkhir, 2, '.', ''), '0'), '.') : '-';
    $scoreLabel = $nilaiAkhir === null ? 'Belum Dinilai' : ($nilaiAkhir >= 85 ? 'Sangat Memuaskan (A)' : ($nilaiAkhir >= 75 ? 'Memuaskan (B)' : 'Perlu Penguatan'));
    $scoreClass = $nilaiAkhir === null ? 'text-slate-500' : ($nilaiAkhir >= 85 ? 'text-emerald-700' : 'text-amber-700');
    $komponenTeknis = $nilaiAkhir !== null ? round($nilaiAkhir) : null;
    $komponenSikap = $nilaiPembimbing !== null ? round($nilaiPembimbing) : null;
    $komponenDisiplin = $nilaiIndustri !== null ? round($nilaiIndustri) : null;
    $komponen = [
        ['title' => 'Kompetensi Teknis', 'weight' => '50%', 'score' => $komponenTeknis, 'color' => 'bg-[#1d516b]', 'description' => 'Kemampuan menyelesaikan pekerjaan teknis, pemecahan masalah, dan penerapan kompetensi keahlian.'],
        ['title' => 'Sikap & Etos Kerja', 'weight' => '30%', 'score' => $komponenSikap, 'color' => 'bg-emerald-500', 'description' => 'Inisiatif, komunikasi, tanggung jawab, kepatuhan K3, dan kerja sama.'],
        ['title' => 'Kedisiplinan & Kehadiran', 'weight' => '20%', 'score' => $komponenDisiplin, 'color' => 'bg-amber-500', 'description' => 'Kehadiran, ketepatan waktu, dan kepatuhan terhadap jam kerja.'],
    ];
@endphp

<div class="space-y-5">
    <div>
        <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500" aria-label="Breadcrumb">
            <a href="{{ route('siswa.dashboard') }}" class="hover:text-slate-800">Beranda</a>
            <span aria-hidden="true">›</span>
            <span class="font-semibold text-slate-800">Nilai PKL</span>
        </nav>
        <div class="mt-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-tight text-slate-900">Nilai</h1>
                <p class="mt-0.5 text-xs sm:text-sm text-slate-500">Laporan resmi hasil evaluasi dan penilaian akhir pelaksanaan Praktik Kerja Lapangan.</p>
            </div>
            <span class="inline-flex items-center gap-1.5 self-start rounded-full border {{ $hasScore ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-amber-200 bg-amber-50 text-amber-800' }} px-3.5 py-1.5 text-xs font-bold">
                <span class="w-1.5 h-1.5 rounded-full {{ $hasScore ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                {{ $hasScore ? 'Nilai Telah Disahkan (Final)' : 'Menunggu Penilaian' }}
            </span>
        </div>
    </div>

    <div class="rounded-xl border border-sky-200 bg-[#eef5f8] px-4 py-3 text-xs text-slate-600 flex items-start gap-2.5">
        <svg class="w-4 h-4 text-[#1d516b] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span>Halaman ini bersifat read-only. Lembar evaluasi akhir ditandatangani secara digital oleh Pembimbing Industri DU/DI dan Guru Pembimbing sekolah.</span>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-5">
            <div class="flex items-start gap-3.5">
                <span class="w-11 h-11 rounded-xl bg-[#0f2942] text-white flex items-center justify-center shrink-0" aria-hidden="true">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </span>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Industri Mitra (DUDI)</p>
                        @if($industri)
                            <span class="rounded bg-sky-100 px-2 py-0.5 text-[10px] font-bold text-[#1d516b]">Mitra Resmi SIPRAK</span>
                        @endif
                    </div>
                    <h2 class="mt-1 text-base sm:text-lg font-extrabold text-slate-900">{{ $industri?->nama ?? 'Belum ada penempatan industri' }}</h2>
                    <p class="mt-0.5 text-xs text-slate-500">{{ $industri?->bidang_usaha ?? 'Bidang kompetensi belum ditentukan' }} · {{ $industri?->alamat ?? 'Alamat belum tersedia' }}</p>
                </div>
            </div>
            <div class="rounded-xl border border-slate-200 bg-slate-50/70 px-5 py-3 text-right shrink-0">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Periode Pelaksanaan</p>
                <p class="mt-1 text-xs font-extrabold text-slate-900">{{ $pengajuan?->tanggal_mulai?->locale('id')->translatedFormat('d M Y') ?? '-' }} – {{ $pengajuan?->tanggal_selesai?->locale('id')->translatedFormat('d M Y') ?? '-' }}</p>
                @if($pengajuan)
                    <p class="mt-0.5 text-[11px] font-semibold text-emerald-700">Durasi PKL: 4 Bulan</p>
                @endif
            </div>
        </div>
        <div class="mt-5 pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
            <div><p class="text-slate-500">Siswa Praktik:</p><strong class="text-slate-900">{{ $siswa->nama }} (NIS: {{ $siswa->nis ?? '-' }})</strong></div>
            <div><p class="text-slate-500">Pembimbing Industri (DUDI):</p><strong class="text-slate-900">{{ $industri?->pembimbing_nama ?? $industri?->kontak_nama ?? 'Belum ditugaskan' }}</strong></div>
            <div><p class="text-slate-500">Guru Pembimbing Sekolah:</p><strong class="text-slate-900">{{ $siswa->penugasanPembimbing?->pembimbing?->nama ?? 'Belum ditugaskan' }}</strong></div>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
        <div class="p-5 sm:p-6 bg-[#f8fafc] border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-block rounded bg-sky-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-[#1d516b]">Hasil Rekapitulasi Pembimbing</span>
                <h2 class="mt-2 text-base font-extrabold text-slate-900">Nilai Akhir</h2>
                <p class="mt-0.5 text-xs text-slate-500">Gabungan evaluasi teknis lapangan, etos kerja, dan kedisiplinan.</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-center shadow-2xs">
                <p class="text-4xl font-extrabold {{ $scoreClass }}">{{ $scoreDisplay }}<span class="text-lg text-slate-400">/100</span></p>
                <p class="text-[11px] font-bold {{ $scoreClass }}">{{ $scoreLabel }}</p>
            </div>
        </div>

        <div class="p-5 sm:p-6">
            <div class="flex items-center gap-2 text-xs font-bold text-[#1d516b] pb-3 border-b border-slate-100">
                <span>▥</span><span>Rincian Komponen Nilai</span>
            </div>
            <p class="mt-4 text-[11px] text-slate-500">Penilaian mengacu pada standar kurikulum Merdeka Vokasi dengan bobot akumulasi:</p>
            <div class="mt-3 grid grid-cols-1 md:grid-cols-3 gap-3">
                @foreach($komponen as $component)
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-600">Bobot {{ $component['weight'] }}</span>
                            <span class="rounded bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-700">Skor: {{ $component['score'] ?? '-' }}</span>
                        </div>
                        <h3 class="mt-2 text-xs font-extrabold text-slate-900">{{ $component['title'] }}</h3>
                        <p class="mt-1 min-h-12 text-[11px] leading-relaxed text-slate-500">{{ $component['description'] }}</p>
                        <div class="mt-3 h-1.5 rounded-full bg-slate-200 overflow-hidden">
                            <div class="h-full rounded-full {{ $component['color'] }}" style="width: {{ $component['score'] ?? 0 }}%;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($hasScore)
                <p class="mt-3 text-right text-[10px] font-mono text-slate-400">Kalkulasi nilai tercatat pada sistem SIPRAK.</p>
            @endif
        </div>
    </section>

    <section class="rounded-2xl border border-amber-200 bg-amber-50/40 p-5 sm:p-6 shadow-2xs">
        <div class="flex items-start gap-3">
            <span class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 border border-slate-200/80 flex items-center justify-center shrink-0" aria-hidden="true">▤</span>
            <div class="flex-1">
                <h2 class="text-sm font-extrabold text-slate-900">Catatan &amp; Ulasan Pembimbing Industri</h2>
                <p class="text-[11px] text-slate-500 mt-0.5">Evaluasi langsung dari mentor lapangan di {{ $industri?->nama ?? 'mitra industri' }}</p>
                <blockquote class="mt-4 rounded-xl border border-amber-200 bg-white/80 p-4 text-xs italic leading-relaxed text-slate-700">
                    “{{ $penilaian?->catatan ?? 'Belum ada catatan atau ulasan pembimbing industri.' }}”
                </blockquote>
                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500">
                    <span><strong class="text-slate-800">{{ $industri?->pembimbing_nama ?? $industri?->kontak_nama ?? 'Pembimbing Industri' }}</strong> · Pembimbing Lapangan</span>
                    <span>{{ $penilaian?->dinilai_pada ? \Carbon\Carbon::parse($penilaian->dinilai_pada)->locale('id')->translatedFormat('d M Y') : 'Belum ditinjau' }}</span>
                </div>
            </div>
        </div>
    </section>

    <div class="flex flex-wrap items-center gap-3">
        <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2.5 text-xs font-bold text-slate-700 transition">
            <span>▧</span><span>Cetak / Unduh PDF</span>
        </button>
        <span class="text-[11px] text-slate-500">Format PDF resmi dilengkapi QR-Code sertifikat pengesahan sekolah.</span>
    </div>
</div>
@endsection
