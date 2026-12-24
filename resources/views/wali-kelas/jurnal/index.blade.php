@extends('layouts.wali-kelas')

@section('title', 'Jurnal Kegiatan Murid — ' . ($selectedSiswa->nama ?? 'Raka Pratama') . ' | SIPRAK')

@section('content')
<div class="space-y-6" x-data="{
    activeTab: '{{ $selectedDate ?? '' }}',
    openMurid: false,
    catatanInput: '{{ addslashes($activeJurnal->catatan_pembimbing ?? '') }}',
    addQuickNote(text) {
        if (!this.catatanInput.trim()) {
            this.catatanInput = text;
        } else {
            this.catatanInput += ' ' + text;
        }
    }
}">

    <!-- Alert Success / Info -->
    @if(session('success'))
    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between text-emerald-800 text-xs font-semibold shadow-2xs">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" @click="$el.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">✕</button>
    </div>
    @endif

    <!-- Top Navigation & Breadcrumbs -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500">
            <a href="{{ route('wali-kelas.murid.index') }}" class="hover:text-slate-800 flex items-center gap-1.5 transition">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Wali Kelas</span>
            </a>
            <span class="text-slate-300">›</span>
            <a href="{{ route('wali-kelas.jurnal.index') }}" class="text-slate-500 hover:text-slate-800 transition">Jurnal Murid</a>
            <span class="text-slate-300">›</span>
            <span class="text-slate-900 font-extrabold">{{ $selectedSiswa->nama ?? 'Raka Pratama' }}</span>
        </nav>

        <div class="flex items-center gap-3">
            <!-- Student Selector Dropdown -->
            <div class="relative" x-data="{ searchMurid: '' }">
                <button @click="openMurid = !openMurid"
                        class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50 shadow-2xs transition">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>Ganti Siswa</span>
                    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="openMurid"
                     x-cloak
                     @click.away="openMurid = false"
                     class="absolute right-0 mt-2 w-72 bg-white border border-slate-200 rounded-xl shadow-xl z-30 overflow-hidden">
                    <div class="sticky top-0 z-10 bg-white p-3 border-b border-slate-100">
                        <div class="mb-2 text-[10px] font-bold uppercase text-slate-400 tracking-wider">Pilih Siswa Rombel</div>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m2.1-5.4a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z"/>
                            </svg>
                            <input type="search"
                                   x-model="searchMurid"
                                   @click.stop
                                   placeholder="Cari nama atau NISN..."
                                   class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2 pl-9 pr-3 text-xs text-slate-700 outline-none transition focus:border-sky-500 focus:bg-white focus:ring-2 focus:ring-sky-500/10">
                        </div>
                    </div>
                    <div class="max-h-64 overflow-y-auto divide-y divide-slate-100">
                    @foreach($rombelStudents as $s)
                    <a href="{{ route('wali-kelas.jurnal.index', ['siswa_id' => $s->id]) }}"
                       data-search="{{ strtolower($s->nama . ' ' . $s->nisn) }}"
                       x-show="!searchMurid || $el.dataset.search.includes(searchMurid.toLowerCase())"
                       class="flex items-center justify-between px-3 py-2 text-xs hover:bg-slate-50 {{ $s->id == $selectedSiswa->id ? 'bg-sky-50/70 font-bold text-sky-800' : 'text-slate-700' }}">
                        <span>{{ $s->nama }}</span>
                        <span class="text-[10px] text-slate-400 font-mono">{{ $s->nisn }}</span>
                    </a>
                    @endforeach
                    <div x-show="searchMurid && !Array.from($el.parentElement.children).some((item) => item.matches('a') && item.offsetParent !== null)" class="px-3 py-6 text-center text-xs text-slate-400">Siswa tidak ditemukan.</div>
                    </div>
                </div>
            </div>

            <!-- Back to Journal List Button -->
            <a href="{{ route('wali-kelas.jurnal.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 hover:text-slate-900 hover:bg-slate-50 shadow-2xs transition">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke Daftar Jurnal</span>
            </a>
        </div>
    </div>

    <!-- Student Profile Header Banner -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="flex items-start sm:items-center gap-4">
            <!-- Avatar Initials -->
            <div class="w-14 h-14 rounded-full bg-sky-100 border border-sky-200 flex items-center justify-center shrink-0 text-sky-700 font-extrabold text-xl shadow-xs">
                @php
                    $nameWords = explode(' ', preg_replace('/[^a-zA-Z\s]/', '', $selectedSiswa->nama));
                    $initials = '';
                    foreach ($nameWords as $w) {
                        if ($w) { $initials .= strtoupper($w[0]); if(strlen($initials)>=2) break; }
                    }
                    if (!$initials) $initials = 'RP';
                @endphp
                {{ $initials }}
            </div>

            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                        {{ $selectedSiswa->nama }}
                    </h1>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Aktif Magang
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-200/60">
                        {{ $rombelAktifNama ?? 'XII RPL 2' }}
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-500 leading-relaxed">
                    <span>NISN: <span class="font-mono font-medium text-slate-700">{{ $selectedSiswa->nisn }}</span></span>
                    <span class="text-slate-300">•</span>
                    <span>Industri: <strong class="text-slate-800 font-semibold">{{ $industriNama }}</strong>@if($selectedSiswa->pengajuanPkl?->industri?->bidang_usaha) ({{ $selectedSiswa->pengajuanPkl->industri->bidang_usaha }})@endif</span>
                    <span class="text-slate-300">•</span>
                    <span>Guru Pembimbing: <strong class="text-slate-800 font-semibold">{{ $pembimbingNama }}</strong></span>
                </div>
            </div>
        </div>

        <!-- Right Quick Stats Pills (Real Data) -->
        <div class="flex items-center gap-3 shrink-0 pt-3 lg:pt-0 border-t lg:border-t-0 border-slate-100">
            <div class="px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200/80 text-left">
                <div class="text-[9px] font-extrabold uppercase tracking-wider text-slate-400">TOTAL LOGBOOK</div>
                <div class="text-sm font-extrabold {{ $totalLogbook > 0 ? 'text-slate-900' : 'text-slate-500' }} mt-0.5">{{ $totalLogbook }} / {{ $targetLogbook }} Hari</div>
            </div>
            <div class="px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200/80 text-left">
                <div class="text-[9px] font-extrabold uppercase tracking-wider text-slate-400">PRESENSI</div>
                <div class="text-sm font-extrabold {{ $presensiPersen > 0 ? 'text-emerald-600' : 'text-slate-500' }} mt-0.5">{{ $presensiPersen }}%</div>
            </div>
        </div>
    </div>

    <!-- Date Selection & Jump Bar -->
    @if(count($datesList) > 0)
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Jump to Date Dropdown -->
        <div class="flex items-center gap-3">
            <label for="date-jump" class="text-xs font-bold text-slate-600 whitespace-nowrap">
                Lompat ke tanggal:
            </label>
            <div class="relative">
                <select id="date-jump"
                        onchange="location.href = this.value"
                        class="appearance-none pl-3.5 pr-8 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0f2942]/20 cursor-pointer">
                    @foreach($datesList as $d)
                    <option value="{{ route('wali-kelas.jurnal.index', ['siswa_id' => $selectedSiswa->id, 'tanggal' => $d['tanggal']]) }}"
                            {{ $selectedDate === $d['tanggal'] ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::parse($d['tanggal'])->translatedFormat('l, d M Y') }} ({{ $d['sub'] }}) {{ $d['is_today'] ? '— Terbaru' : '' }}
                    </option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2.5 text-slate-400">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Horizontal Date Pills (Real DB Dates) -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0 scrollbar-none">
            @foreach($datesList as $d)
                @php $isActive = ($selectedDate === $d['tanggal']); @endphp
                <a href="{{ route('wali-kelas.jurnal.index', ['siswa_id' => $selectedSiswa->id, 'tanggal' => $d['tanggal']]) }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold transition shrink-0 {{ $isActive ? 'bg-[#0f2942] text-white shadow-xs font-bold' : 'bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    @if($isActive)
                        <svg class="w-3.5 h-3.5 text-sky-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>{{ $d['label'] }}{{ $d['is_today'] ? ' (Terbaru)' : '' }}</span>
                        <span class="px-1.5 py-0.5 rounded-md bg-white/20 text-[10px] text-white font-mono">{{ $d['sub'] }}</span>
                    @else
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                        <span>{{ $d['label'] }}</span>
                        <span class="text-[10px] text-slate-400 font-mono">{{ $d['sub'] }}</span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
    @else
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-2xs flex items-center gap-3">
        <span class="text-xs font-bold text-slate-600 whitespace-nowrap">Lompat ke tanggal:</span>
        <span class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs font-medium text-slate-400">
            Belum ada tanggal jurnal tercatat
        </span>
    </div>
    @endif

    @if(!$activeJurnal)
    <!-- Empty State Card -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-2xs px-6 py-16 sm:py-20 text-center">
        <div class="mx-auto w-16 h-16 rounded-full bg-slate-100 border border-slate-200/60 flex items-center justify-center text-slate-400">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 4h8a2 2 0 012 2v12a2 2 0 01-2 2H8a2 2 0 01-2-2V6a2 2 0 012-2zm-2 4h2m-2 4h2m-2 4h2"/>
            </svg>
        </div>

        <h2 class="mt-5 text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
            Belum Ada Jurnal Kegiatan
        </h2>
        <p class="mt-2 max-w-md mx-auto text-xs sm:text-sm text-slate-500 leading-relaxed">
            {{ $selectedSiswa->nama }} belum membuat atau mengirimkan logbook harian PKL. Jurnal akan tampil secara otomatis di halaman ini setelah siswa mulai mengisi laporan.
        </p>

        <div class="mt-4">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-slate-50 border border-slate-200/80 text-[11px] font-semibold text-slate-600">
                Total 0 Logbook • Menunggu Laporan Pertama
            </span>
        </div>

        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('wali-kelas.jurnal.index') }}"
               class="inline-flex items-center justify-center rounded-xl bg-[#0f2942] hover:bg-[#143657] px-5 py-2.5 text-xs font-bold text-white shadow-xs transition">
                Kembali ke Daftar Jurnal
            </a>
            <button type="button"
                    @click="openMurid = true; window.scrollTo({ top: 0, behavior: 'smooth' })"
                    class="inline-flex items-center justify-center rounded-xl bg-white border border-slate-200 hover:bg-slate-50 px-5 py-2.5 text-xs font-bold text-slate-700 shadow-2xs transition cursor-pointer">
                Lihat Siswa Lain
            </button>
        </div>
    </div>
    @else
    <!-- Main Journal Report Card (Real DB Data) -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-2xs overflow-hidden">
        <!-- Card Header Banner -->
        <div class="p-5 sm:p-6 border-b border-slate-100 bg-linear-to-r from-slate-50/50 to-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200/60">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l, d F Y') }} • {{ $activeJurnal->dibuat_pada ? \Carbon\Carbon::parse($activeJurnal->dibuat_pada, 'UTC')->setTimezone('Asia/Jakarta')->format('H:i') : '-' }} WIB</span>
                </span>
            </div>

            <!-- Status Badge -->
            <div class="flex flex-wrap items-center gap-2">
                @if($activeJurnal->status === 'disetujui')
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        ✓ Disetujui / Terverifikasi
                    </span>
                @elseif($activeJurnal->status === 'ditolak')
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                        Perlu Revisi
                    </span>
                @elseif($activeJurnal->status === 'draft')
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                        Draft Siswa
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        Menunggu Tinjauan
                    </span>
                @endif
            </div>
        </div>

        <!-- Journal Content Body -->
        <div class="p-6 sm:p-8 space-y-6">
            <!-- Journal Title -->
            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">JUDUL KEGIATAN LOGBOOK</span>
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight mt-1 leading-snug">
                    {{ $activeJurnal->kegiatan }}
                </h2>
            </div>

            <!-- Info Meta Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Mitra Industri</div>
                    <div class="text-xs font-extrabold text-slate-900 mt-1">{{ $industriNama }}</div>
                    @if($selectedSiswa->pengajuanPkl?->industri?->bidang_usaha)
                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $selectedSiswa->pengajuanPkl->industri->bidang_usaha }}</div>
                    @endif
                </div>

                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Guru Pembimbing</div>
                    <div class="text-xs font-extrabold text-slate-900 mt-1">{{ $pembimbingNama }}</div>
                </div>
            </div>

            <!-- Activity Description -->
            <div class="space-y-3">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">
                    Rincian Aktivitas &amp; Pekerjaan yang Dilakukan:
                </h3>
                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ $activeJurnal->deskripsi ?: 'Tidak ada rincian deskripsi tambahan.' }}
                </p>

                @if(!empty($activeJurnal->hasil))
                <div class="p-4 rounded-xl bg-emerald-50/60 border border-emerald-100 text-xs leading-relaxed">
                    <div class="font-bold text-emerald-900">Hasil Pekerjaan:</div>
                    <div class="text-emerald-800 mt-0.5 whitespace-pre-line">{{ $activeJurnal->hasil }}</div>
                </div>
                @endif

                @if(!empty($activeJurnal->kendala) || !empty($activeJurnal->solusi))
                <div class="p-4 rounded-xl bg-sky-50/70 border border-sky-100 flex items-start gap-3">
                    <div class="w-7 h-7 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="text-xs leading-relaxed space-y-1">
                        <div class="font-bold text-sky-900">Kendala &amp; Solusi:</div>
                        @if(!empty($activeJurnal->kendala))
                            <div class="text-sky-800">{{ $activeJurnal->kendala }}</div>
                        @endif
                        @if(!empty($activeJurnal->solusi))
                            <div class="text-sky-700"><strong>Solusi:</strong> {{ $activeJurnal->solusi }}</div>
                        @endif
                    </div>
                </div>
                @endif
            </div>

            <!-- Real Photo Documentation (Only if uploaded) -->
            @if(!empty($activeJurnal->bukti_url))
            <div class="pt-6 border-t border-slate-100 space-y-3">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">
                    Foto Dokumentasi Lapangan
                </h3>
                <div class="max-w-md overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                    <img src="{{ route('files.jurnal', $activeJurnal->uuid ?? $activeJurnal->id) }}"
                         alt="Bukti kegiatan {{ $selectedSiswa->nama }}"
                         class="w-full h-auto object-cover">
                </div>
            </div>
            @endif

            <!-- Existing Review Note (Only if present) -->
            @if(!empty($activeJurnal->catatan_pembimbing))
            <div class="p-4 rounded-2xl bg-emerald-50/50 border border-emerald-200/80 space-y-2">
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                    <strong class="font-extrabold text-slate-900">Catatan Pembimbing</strong>
                    @if(!empty($activeJurnal->ditinjau_pada))
                        <span class="text-[11px] text-slate-500">
                            {{ \Carbon\Carbon::parse($activeJurnal->ditinjau_pada, 'UTC')->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y • H:i') }} WIB
                        </span>
                    @endif
                </div>
                <div class="p-3 rounded-xl bg-white border border-emerald-200/60 text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $activeJurnal->catatan_pembimbing }}</div>
            </div>
            @endif

            <!-- Catatan Wali Kelas Section -->
            <div class="pt-6 border-t border-slate-100">
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-2xs space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-[#0f2942]/10 text-[#0f2942] flex items-center justify-center font-bold">
                                💬
                            </div>
                            <h3 class="text-sm font-extrabold text-slate-900">
                                Catatan Pembinaan untuk Siswa
                            </h3>
                        </div>
                        <div class="text-[11px] text-slate-400">
                            Ditinjau oleh: <strong class="text-slate-700 font-semibold">{{ \Illuminate\Support\Facades\Auth::user()?->guru?->nama ?: ($rombel->waliKelas?->nama ?? (\Illuminate\Support\Facades\Auth::user()?->username ?? 'Wali Kelas')) }}</strong> (Wali Kelas)
                        </div>
                    </div>

                    <!-- Quick Suggestions Pills -->
                    <div class="space-y-1.5">
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            TEMPLATE CATATAN CEPAT:
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button"
                                    @click="addQuickNote('Sangat baik, lanjutkan ketelitian kerja!')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-50 border border-slate-200 text-slate-700 hover:bg-slate-100 hover:border-slate-300 transition cursor-pointer">
                                + Sangat baik, lanjutkan ketelitian kerja!
                            </button>
                            <button type="button"
                                    @click="addQuickNote('Pastikan dokumentasi kegiatan dicantumkan.')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-50 border border-slate-200 text-slate-700 hover:bg-slate-100 hover:border-slate-300 transition cursor-pointer">
                                + Pastikan dokumentasi kegiatan dicantumkan
                            </button>
                            <button type="button"
                                    @click="addQuickNote('Jaga stamina dan kepatuhan K3 di lokasi magang.')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-50 border border-slate-200 text-slate-700 hover:bg-slate-100 hover:border-slate-300 transition cursor-pointer">
                                + Jaga stamina dan kepatuhan K3
                            </button>
                        </div>
                    </div>

                    <!-- Form submission -->
                    <form action="{{ route('wali-kelas.jurnal.catatan', $activeJurnal->uuid ?? $activeJurnal->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <textarea name="catatan"
                                      rows="3"
                                      x-model="catatanInput"
                                      placeholder="Tuliskan catatan apresiasi, masukan teknis, atau instruksi pembinaan untuk jurnal ini..."
                                      class="w-full px-4 py-3 text-xs sm:text-sm text-slate-800 bg-slate-50/50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0f2942]/20 focus:border-[#0f2942] transition leading-relaxed"></textarea>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-2 border-t border-slate-100">
                            <div class="text-[11px] text-slate-400 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Catatan akan langsung muncul pada aplikasi siswa dan tersimpan dalam rekap bimbingan.</span>
                            </div>

                            <div class="flex items-center gap-2.5 self-end sm:self-auto">
                                <button type="submit"
                                        class="px-5 py-2 rounded-xl bg-[#0f2942] hover:bg-[#143657] text-white text-xs font-bold shadow-xs transition flex items-center gap-2 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                    </svg>
                                    <span>Kirim Catatan</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
