@extends('layouts.wali-kelas')

@section('title', 'Jurnal Kegiatan Murid - ' . ($selectedSiswa->nama ?? 'Siswa') . ' | SIPRAK')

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

    <!-- Top Navigation (Split Left-Right) -->
    <div class="flex items-center justify-between gap-4">
        <!-- Back to Journal List Link -->
        <a href="{{ route('wali-kelas.jurnal.index') }}"
           class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-600 hover:text-slate-900 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Daftar Jurnal</span>
        </a>

        <!-- Student Selector Dropdown -->
        <div class="relative shrink-0" x-data="{ searchMurid: '' }">
            <button type="button"
                    @click="openMurid = !openMurid"
                    :aria-expanded="openMurid ? 'true' : 'false'"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-[#0f2942] hover:bg-[#1d516b] rounded-xl text-xs font-bold text-white shadow-2xs transition">
                <svg class="w-3.5 h-3.5 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span>Ganti Siswa</span>
                <svg class="w-3.5 h-3.5 text-slate-200 transition-transform" :class="openMurid ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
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
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m2.1-5.4a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z"/>
                        </svg>
                        <input type="search"
                               x-model="searchMurid"
                               @click.stop
                               placeholder="Cari nama atau NISN..."
                               aria-label="Cari nama atau NISN siswa"
                               class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2 pl-9 pr-3 text-xs text-slate-700 outline-none transition focus:border-[#1d516b] focus:bg-white focus:ring-2 focus:ring-[#1d516b]/15">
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
                        {{ $rombelAktifNama ?? 'Rombel Aktif' }}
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

    <!-- Date Stepper Bar -->
    @if(count($datesList) > 0)
    @php
        $totalDates = count($datesList);
        $activeIdx = collect($datesList)->search(fn ($d) => $d['tanggal'] === $selectedDate);
        if ($activeIdx === false) {
            $activeIdx = 0;
        }
        // $datesList ordered newest-first: index+1 is older (prev), index-1 is newer (next)
        $olderDate = $datesList[$activeIdx + 1] ?? null;
        $newerDate = $datesList[$activeIdx - 1] ?? null;
        $positionNumber = $totalDates - $activeIdx;
    @endphp
    <div class="bg-white border border-slate-200/80 rounded-2xl p-3 sm:p-4 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-2 min-w-0 flex-1">
            @if($olderDate)
                <a href="{{ route('wali-kelas.jurnal.index', ['siswa_id' => $selectedSiswa->id, 'tanggal' => $olderDate['tanggal']]) }}"
                   title="Jurnal sebelumnya ({{ \Carbon\Carbon::parse($olderDate['tanggal'])->locale('id')->translatedFormat('d M Y') }})"
                   aria-label="Jurnal sebelumnya"
                   class="h-10 w-10 shrink-0 inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
            @else
                <button type="button" disabled
                        aria-label="Tidak ada jurnal sebelumnya"
                        class="h-10 w-10 shrink-0 inline-flex items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-300 cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
            @endif

            <div class="min-w-0 flex-1 sm:max-w-md">
                <select id="date-jump"
                        data-searchable
                        onchange="location.href = this.value"
                        aria-label="Pilih tanggal jurnal"
                        class="w-full h-10 px-3.5 bg-white border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition cursor-pointer">
                    @foreach($datesList as $d)
                        <option value="{{ route('wali-kelas.jurnal.index', ['siswa_id' => $selectedSiswa->id, 'tanggal' => $d['tanggal']]) }}"
                                {{ $selectedDate === $d['tanggal'] ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::parse($d['tanggal'])->locale('id')->translatedFormat('l, d M Y') }} ({{ $d['sub'] }})
                        </option>
                    @endforeach
                </select>
            </div>

            @if($newerDate)
                <a href="{{ route('wali-kelas.jurnal.index', ['siswa_id' => $selectedSiswa->id, 'tanggal' => $newerDate['tanggal']]) }}"
                   title="Jurnal berikutnya ({{ \Carbon\Carbon::parse($newerDate['tanggal'])->locale('id')->translatedFormat('d M Y') }})"
                   aria-label="Jurnal berikutnya"
                   class="h-10 w-10 shrink-0 inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            @else
                <button type="button" disabled
                        aria-label="Tidak ada jurnal berikutnya"
                        class="h-10 w-10 shrink-0 inline-flex items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-300 cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            @endif
        </div>

        <div class="flex items-center justify-between sm:justify-end gap-2.5 shrink-0">
            <span class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-700">
                <span>{{ $positionNumber }} / {{ $totalDates }} entri</span>
            </span>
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
                            <div class="w-7 h-7 rounded-lg bg-[#0f2942]/10 text-[#0f2942] flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                </svg>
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
