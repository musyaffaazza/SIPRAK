@extends('layouts.siswa')

@section('title', 'Tulis Jurnal - SIPRAK')

@section('content')
@php
    $industri = $siswa->pengajuanPkl?->industri;
    $jurusanKode = $siswa->jurusan?->singkatan ?? $siswa->jurusan?->kode ?? 'RPL';
    $statusLabel = match ($existingJurnal?->status) {
        'disetujui' => 'Disetujui',
        'diajukan' => 'Diajukan',
        'ditolak' => 'Perlu Revisi',
        'draft' => 'Draf Tersimpan',
        default => 'Draf Baru',
    };
    $existingBuktiUrl = $existingJurnal?->bukti_url ? asset('storage/' . $existingJurnal->bukti_url) : null;
    $existingBuktiName = $existingJurnal?->bukti_url ? basename($existingJurnal->bukti_url) : null;
@endphp

<div class="space-y-5">
    {{-- Breadcrumb & Header --}}
    <div>
        <div class="flex flex-wrap items-center justify-between gap-2">
            <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500" aria-label="Breadcrumb">
                <a href="{{ route('siswa.dashboard') }}" class="hover:text-slate-800 transition">Beranda</a>
                <span aria-hidden="true">›</span>
                <a href="{{ route('siswa.jurnal') }}" class="hover:text-slate-800 transition">Jurnal Siswa</a>
                <span aria-hidden="true">›</span>
                <span class="font-semibold text-slate-800">Tulis Jurnal</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-sky-200 bg-[#eef5f8] px-3 py-1 text-[11px] font-bold text-[#1d516b]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#1d516b]" aria-hidden="true"></span>
                    <span>Jurnal Harian Ke-{{ $hariKe }}</span>
                </span>

                <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1 text-[11px] font-semibold text-slate-700">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span>Status: {{ $statusLabel }}</span>
                </span>
            </div>
        </div>

        <div class="mt-2">
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-tight text-slate-900">
                    Tulis Jurnal - {{ $targetCarbon->locale('id')->translatedFormat('d M Y') }}
                </h1>
                <span class="inline-flex items-center rounded-md border border-sky-200 bg-[#eef5f8] px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-[#1d516b]">
                    Minggu Ke-{{ $mingguKe }} PKL
                </span>
            </div>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-2xl leading-relaxed">
                Catat rincian kegiatan, tugas teknis, dan kompetensi yang dipelajari selama pelaksanaan PKL hari ini untuk dievaluasi oleh Guru &amp; Pembimbing DUDI.
            </p>
        </div>
    </div>

    {{-- Form Card --}}
    <form method="POST"
          action="{{ route('siswa.jurnal.store') }}"
          enctype="multipart/form-data"
          class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs space-y-6">
        @csrf
        @if($existingJurnal)
            <input type="hidden" name="id" value="{{ $existingJurnal->id }}">
        @endif
        <input type="hidden" name="tanggal" value="{{ $targetDate }}">
        <input type="hidden" name="hapus_bukti" id="hapus-bukti" value="0">

        {{-- Context Info Bar (4 Columns) --}}
        <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="flex items-start gap-3">
                <span class="w-8 h-8 rounded-lg bg-[#eef5f8] border border-sky-100 text-[#1d516b] flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Tanggal Pelaksanaan</p>
                    <p class="mt-0.5 text-xs sm:text-[13px] font-extrabold text-slate-900">
                        {{ $targetCarbon->locale('id')->translatedFormat('l, d M Y') }}
                    </p>
                    <p class="text-[11px] text-slate-500">Hari Kerja Aktif</p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <span class="w-8 h-8 rounded-lg bg-[#eef5f8] border border-sky-100 text-[#1d516b] flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Tempat Magang / DUDI</p>
                    <p class="mt-0.5 text-xs sm:text-[13px] font-extrabold text-slate-900 truncate">
                        {{ $industri?->nama ?? 'Belum ada penempatan' }}
                    </p>
                    <p class="text-[11px] text-slate-500 truncate">
                        {{ $industri?->bidang_usaha ? 'Divisi ' . $industri->bidang_usaha : 'Menunggu penempatan' }}
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <span class="w-8 h-8 rounded-lg bg-[#eef5f8] border border-sky-100 text-[#1d516b] flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Pembimbing Industri</p>
                    <p class="mt-0.5 text-xs sm:text-[13px] font-extrabold text-slate-900 truncate">
                        {{ $industri?->pembimbing_nama ?? $industri?->kontak_nama ?? 'Belum Ditentukan' }}
                    </p>
                    <p class="text-[11px] text-slate-500 truncate">
                        {{ $industri?->kontak_jabatan ?? 'Mentor Lapangan' }}
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <span class="w-8 h-8 rounded-lg bg-[#eef5f8] border border-sky-100 text-[#1d516b] flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Jam Operasional</p>
                    <p class="mt-0.5 text-xs sm:text-[13px] font-extrabold text-slate-900">08:00 - 17:00 WIB</p>
                    <p class="text-[11px] font-semibold {{ $absensiHariIni ? 'text-emerald-700' : 'text-slate-500' }} flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full {{ $absensiHariIni ? 'bg-emerald-500' : 'bg-slate-400' }}" aria-hidden="true"></span>
                        <span>{{ $absensiHariIni ? 'Presensi Terverifikasi' : 'Jadwal Shift Pagi' }}</span>
                    </p>
                </div>
            </div>
        </div>

        {{-- Supervisor Comment Alert (if any) --}}
        @php($catatanPembimbing = $existingJurnal?->catatan_pembimbing ?? $existingJurnal?->solusi ?? null)
        @if(!empty($catatanPembimbing))
            <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-4 text-xs text-amber-950">
                <p class="font-bold text-amber-900">Catatan Pembimbing:</p>
                <p class="mt-1 leading-relaxed">{{ $catatanPembimbing }}</p>
            </div>
        @endif

        {{-- Activity Input --}}
        <div>
            <div class="flex flex-wrap items-center justify-between gap-2">
                <label for="kegiatan-input" class="text-sm font-extrabold text-slate-900">
                    Judul Kegiatan <span class="text-rose-500">*</span>
                </label>
                <span class="inline-flex items-center rounded-md border border-sky-200 bg-[#eef5f8] px-2.5 py-1 text-[11px] font-bold text-[#1d516b]">
                    Kompetensi: {{ $jurusanKode }}
                </span>
            </div>

            <p class="mt-1 text-xs text-slate-500">
                Tulis ringkasan singkat pekerjaan utama hari ini.
            </p>

            <input id="kegiatan-input"
                   type="text"
                   name="kegiatan"
                   required
                   maxlength="255"
                   value="{{ old('kegiatan', $existingJurnal?->kegiatan ?? '') }}"
                   placeholder="Contoh: Konfigurasi VLAN pada switch core"
                   class="mt-3 w-full rounded-xl border border-slate-300 bg-white p-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#1d516b] focus:outline-none focus:ring-2 focus:ring-[#1d516b]/20 transition">
        </div>

        <div>
            <div class="flex flex-wrap items-center justify-between gap-2">
                <label for="deskripsi-input" class="text-sm font-extrabold text-slate-900">
                    Rincian Aktivitas <span class="text-rose-500">*</span>
                </label>
            </div>

            <p class="mt-1 text-xs text-slate-500">
                Jelaskan tugas yang diselesaikan, kendala yang dihadapi, solusi teknis yang diterapkan, serta materi atau alat kerja baru yang dipelajari.
            </p>

            <textarea id="deskripsi-input"
                      name="deskripsi"
                      required
                      minlength="50"
                      maxlength="1000"
                      rows="7"
                      placeholder="Contoh: Melakukan pengecekan konfigurasi switch core dan pembagian VLAN untuk ruang server NOC. Mengatasi masalah routing loop pada router mikrotik cabang serta mendokumentasikan topologi jaringan terkini..."
                      class="mt-3 w-full rounded-xl border border-slate-300 bg-white p-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#1d516b] focus:outline-none focus:ring-2 focus:ring-[#1d516b]/20 transition leading-relaxed">{{ old('deskripsi', $existingJurnal?->deskripsi ?? $existingJurnal?->kegiatan ?? '') }}</textarea>

            <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-[#1d516b] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Minimal 50 karakter agar deskripsi kegiatan memenuhi standar penilaian pembimbing industri.</span>
                </span>
                <span class="font-semibold text-slate-700 tabular-nums">
                    <span id="char-count">0</span> / 1000 karakter
                </span>
            </div>
        </div>

        {{-- Kendala yang Dihadapi Input --}}
        <div>
            <div class="flex flex-wrap items-center justify-between gap-2">
                <label for="kendala-input" class="text-sm font-extrabold text-slate-900">
                    Kendala yang Dihadapi <span class="font-normal text-slate-500">(opsional)</span>
                </label>
            </div>

            <p class="mt-1 text-xs text-slate-500">
                Tuliskan hambatan, kendala teknis, atau kesulitan yang kamu temui saat bekerja hari ini (jika ada) beserta langkah penanganannya.
            </p>

            <textarea id="kendala-input"
                      name="kendala"
                      maxlength="1000"
                      rows="4"
                      placeholder="Contoh: Terdapat 1 konektor RJ-45 yang crimping-nya longgar pada port 18 switch B, sudah diterminasi ulang dan diuji normal dengan LAN tester..."
                      class="mt-3 w-full rounded-xl border border-slate-300 bg-white p-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#1d516b] focus:outline-none focus:ring-2 focus:ring-[#1d516b]/20 transition leading-relaxed">{{ old('kendala', $existingJurnal?->kendala ?? '') }}</textarea>

            <div class="mt-2 flex items-center justify-between gap-2 text-[11px] text-slate-500">
                <span>Kosongkan jika tidak ada kendala pada hari ini.</span>
                <span class="font-semibold text-slate-700 tabular-nums">
                    <span id="kendala-char-count">0</span> / 1000 karakter
                </span>
            </div>
        </div>

        {{-- Photo Documentation Upload --}}
        <div>
            <div class="flex flex-wrap items-center justify-between gap-2">
                <label for="bukti-input" class="text-sm font-extrabold text-slate-900">
                    Foto Dokumentasi Kegiatan <span class="font-normal text-slate-500">(opsional)</span>
                </label>
                <span class="text-[11px] text-slate-500">Maksimal 1 berkas foto (hingga 5MB)</span>
            </div>

            <p class="mt-0.5 text-xs text-slate-500">
                Unggah foto kegiatan saat bekerja di industri (format JPG, PNG). Foto kegiatan membantu pembimbing memvalidasi pekerjaanmu.
            </p>

            <label id="jurnal-dropzone"
                   for="bukti-input"
                   class="mt-3 flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50/70 hover:bg-slate-50 hover:border-[#1d516b]/60 px-6 py-8 text-center transition cursor-pointer">
                <span class="w-11 h-11 rounded-full bg-white border border-slate-200 text-[#1d516b] flex items-center justify-center shadow-2xs" aria-hidden="true">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </span>
                <span class="mt-3 text-xs font-medium text-slate-700">
                    <strong>Klik untuk memilih foto</strong> atau <span class="text-[#1d516b] font-bold">seret foto kegiatan ke sini</span>
                </span>
                <span class="mt-1 text-[11px] text-slate-500">Format JPG atau PNG (Maks. 5 MB)</span>
                <input id="bukti-input"
                       type="file"
                       name="bukti"
                       accept=".jpg,.jpeg,.png"
                       class="sr-only">
            </label>

            <div id="bukti-preview"
                 class="mt-3 {{ $existingBuktiName ? 'flex' : 'hidden' }} items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-3 shadow-2xs max-w-md">
                <div class="flex items-center gap-3 min-w-0">
                    <img id="bukti-thumb"
                         src="{{ $existingBuktiUrl ?? '' }}"
                         alt="Pratinjau foto dokumentasi kegiatan"
                         width="64"
                         height="48"
                         class="w-16 h-12 rounded-lg object-cover border border-slate-200 bg-slate-100 shrink-0">
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <p id="bukti-name" class="text-xs font-bold text-slate-900 truncate">{{ $existingBuktiName ?? '' }}</p>
                            <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 inline-flex items-center justify-center shrink-0" aria-hidden="true">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                        </div>
                        <p id="bukti-meta" class="text-[11px] text-slate-500">Tersimpan di sistem</p>
                        <p id="bukti-status" class="text-[11px] font-semibold text-emerald-700">Siap dilampirkan</p>
                    </div>
                </div>

                <button type="button"
                        id="remove-bukti-btn"
                        aria-label="Hapus foto dokumentasi"
                        class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Panduan Pengisian Jurnal Berkualitas --}}
        <div class="rounded-xl border border-sky-200/80 bg-[#eef5f8]/70 p-4 flex items-start gap-3">
            <svg class="w-4 h-4 text-[#1d516b] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
            </svg>
            <div>
                <h2 class="text-xs font-extrabold text-slate-900">Panduan Pengisian Jurnal Berkualitas</h2>
                <p class="mt-1 text-xs text-slate-600 leading-relaxed">
                    Pastikan menyertakan metrik konkret seperti nomor port, spesifikasi perangkat lunak, atau kendala spesifik. Catatan jurnal yang lengkap mempercepat verifikasi oleh Pembimbing DUDI dan Guru Pembimbing sekolah.
                </p>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-wrap items-center gap-3 pt-1">
            <button type="submit"
                    name="mode"
                    value="submitted"
                    class="inline-flex items-center gap-2 rounded-xl bg-[#1d516b] hover:bg-[#153e52] px-5 py-2.5 text-xs sm:text-sm font-bold text-white shadow-2xs transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d516b]">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                </svg>
                <span>Simpan Jurnal</span>
            </button>

            <button type="submit"
                    name="mode"
                    value="draft"
                    formnovalidate
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-5 py-2.5 text-xs sm:text-sm font-semibold text-slate-700 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-400">
                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Simpan sebagai Draf</span>
            </button>

            <a href="{{ route('siswa.jurnal') }}"
               class="px-4 py-2.5 text-xs sm:text-sm font-semibold text-slate-600 hover:text-slate-900 transition">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    (function () {
        const textarea = document.getElementById('deskripsi-input');
        const charCount = document.getElementById('char-count');

        function updateCount() {
            if (!textarea || !charCount) return;
            charCount.textContent = textarea.value.length;
        }
        updateCount();
        textarea?.addEventListener('input', updateCount);

        const kendalaTextarea = document.getElementById('kendala-input');
        const kendalaCharCount = document.getElementById('kendala-char-count');
        function updateKendalaCount() {
            if (!kendalaTextarea || !kendalaCharCount) return;
            kendalaCharCount.textContent = kendalaTextarea.value.length;
        }
        updateKendalaCount();
        kendalaTextarea?.addEventListener('input', updateKendalaCount);

        const dropzone = document.getElementById('jurnal-dropzone');
        const fileInput = document.getElementById('bukti-input');
        const preview = document.getElementById('bukti-preview');
        const thumb = document.getElementById('bukti-thumb');
        const fileName = document.getElementById('bukti-name');
        const fileMeta = document.getElementById('bukti-meta');
        const fileStatus = document.getElementById('bukti-status');
        const removeBtn = document.getElementById('remove-bukti-btn');
        const hapusInput = document.getElementById('hapus-bukti');

        function formatSize(bytes) {
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1024 * 1024) return Math.round(bytes / 1024) + ' KB';
            return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
        }

        function showPreview(file) {
            if (!file) return;
            const ext = (file.name.split('.').pop() || 'IMG').toUpperCase();
            fileName.textContent = file.name;
            fileMeta.textContent = formatSize(file.size) + ' · Gambar ' + ext;
            fileStatus.textContent = 'Siap diunggah';
            hapusInput.value = '0';

            const reader = new FileReader();
            reader.onload = (e) => {
                if (thumb && e.target?.result) {
                    thumb.src = e.target.result;
                }
            };
            reader.readAsDataURL(file);

            preview.classList.remove('hidden');
            preview.classList.add('flex');
        }

        fileInput?.addEventListener('change', () => {
            if (fileInput.files && fileInput.files[0]) {
                showPreview(fileInput.files[0]);
            }
        });

        if (dropzone && fileInput) {
            ['dragenter', 'dragover'].forEach((evt) => {
                dropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    dropzone.classList.add('border-[#1d516b]', 'bg-[#eef5f8]/60');
                });
            });
            ['dragleave', 'drop'].forEach((evt) => {
                dropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    dropzone.classList.remove('border-[#1d516b]', 'bg-[#eef5f8]/60');
                });
            });
            dropzone.addEventListener('drop', (e) => {
                const files = e.dataTransfer?.files;
                if (files && files.length > 0) {
                    const dt = new DataTransfer();
                    dt.items.add(files[0]);
                    fileInput.files = dt.files;
                    showPreview(files[0]);
                }
            });
        }

        removeBtn?.addEventListener('click', () => {
            if (fileInput) fileInput.value = '';
            if (hapusInput) hapusInput.value = '1';
            if (thumb) thumb.src = '';
            preview.classList.add('hidden');
            preview.classList.remove('flex');
        });
    })();
</script>
@endsection
