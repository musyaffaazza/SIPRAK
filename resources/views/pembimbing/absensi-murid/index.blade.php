@extends('layouts.pembimbing')

@section('title', 'Rekap Absensi — ' . ($student->nama ?? 'Siswa') . ' | SIPRAK')

@section('content')
@php
    $industri = $student->pengajuanPkl?->industri;
    $industriNama = $industri?->nama ?? 'Belum ada penempatan';
    $kelasNama = $student->rombel?->nama_kode ?? $student->rombel?->nama_rombel ?? '-';
    $nisSiswa = $student->nis ?? '-';
    $isDisiplin = $totalHadir + $totalIzinSakit + $totalAlpa > 0 && $persenHadir >= 85;
@endphp

<div class="space-y-6">
    <!-- Top Breadcrumb & Actions Bar -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-400 mb-1.5" aria-label="Breadcrumb">
                <span>Guru Pembimbing</span>
                <span class="text-slate-300">›</span>
                <a href="{{ route('pembimbing.absensi.index') }}" class="text-slate-500 hover:text-slate-800 transition">Absensi Murid</a>
                <span class="text-slate-300">›</span>
                <span class="text-sky-600 font-bold">{{ $student->nama }}</span>
            </nav>

            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                Rekap Absensi — {{ $student->nama }}
            </h1>

            <div class="flex flex-wrap items-center gap-2.5 mt-2.5 text-xs">
                <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 text-xs sm:text-sm text-slate-700 font-semibold shadow-xs">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                    </svg>
                    <span>NIS: <strong class="font-bold text-slate-900 font-mono">{{ $nisSiswa }}</strong></span>
                </span>

                <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 text-xs sm:text-sm text-slate-700 font-semibold shadow-xs">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                    </svg>
                    <span>Kelas: <strong class="font-bold text-slate-900">{{ $kelasNama }}</strong></span>
                </span>

                <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 text-xs sm:text-sm text-slate-700 font-semibold shadow-xs">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span>Mitra: <strong class="font-bold text-slate-900">{{ $industriNama }}</strong></span>
                </span>

                <div class="relative" x-data="{ openSiswa: false, searchSiswa: '' }" @keydown.escape.window="openSiswa = false">
                    <button type="button"
                            @click="openSiswa = !openSiswa"
                            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-sky-50 border border-sky-200 text-xs sm:text-sm font-bold text-sky-700 hover:bg-sky-100 transition shadow-xs">
                        <span>Pilih Siswa Lain</span>
                        <svg class="w-4 h-4 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="openSiswa"
                         x-cloak
                         @click.away="openSiswa = false"
                         class="absolute left-0 mt-2 w-72 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl z-30">
                        <div class="sticky top-0 z-10 border-b border-slate-100 bg-white p-3">
                            <div class="mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">Pilih Siswa Bimbingan</div>
                            <div class="relative">
                                <svg class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m2.1-5.4a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z"/>
                                </svg>
                                <input type="search"
                                       x-model="searchSiswa"
                                       @click.stop
                                       placeholder="Cari nama atau NISN..."
                                       class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2 pl-9 pr-3 text-xs text-slate-700 outline-none transition focus:border-sky-500 focus:bg-white focus:ring-2 focus:ring-sky-500/10">
                            </div>
                        </div>
                        <div class="max-h-64 overflow-y-auto divide-y divide-slate-100">
                            @foreach($students as $s)
                                <a href="{{ route('pembimbing.absensi.index', ['siswa_id' => $s->id, 'periode' => $periode]) }}"
                                   data-search="{{ strtolower($s->nama . ' ' . $s->nisn) }}"
                                   x-show="!searchSiswa || $el.dataset.search.includes(searchSiswa.toLowerCase())"
                                   class="flex items-center justify-between px-3 py-2 text-xs hover:bg-slate-50 {{ $s->id === $student->id ? 'bg-sky-50 font-bold text-sky-800' : 'text-slate-700' }}">
                                    <span>{{ $s->nama }}</span>
                                    <span class="text-[10px] text-slate-400 font-mono">{{ $s->nisn }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Month Navigation & Back Button -->
        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="flex items-center bg-white border border-slate-200/90 rounded-xl p-1 shadow-xs">
                <a href="{{ route('pembimbing.absensi.index', array_merge(request()->query(), ['siswa_id' => $student->id, 'periode' => $prevPeriode])) }}"
                   title="Bulan Sebelumnya"
                   class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="px-3 text-center min-w-[130px]">
                    <div class="text-xs font-black text-slate-900 leading-tight">{{ $periodeTitle }}</div>
                    <div class="text-[10px] font-semibold text-slate-400">{{ $periodeGasalGenap }}</div>
                </div>
                <a href="{{ route('pembimbing.absensi.index', array_merge(request()->query(), ['siswa_id' => $student->id, 'periode' => $nextPeriode])) }}"
                   title="Bulan Berikutnya"
                   class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            <a href="{{ route('pembimbing.absensi.index') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-800 text-xs font-bold shadow-xs transition">
                <span aria-hidden="true">←</span>
                <span>Kembali ke Rekap</span>
            </a>
        </div>
    </div>

    <!-- Attendance Stats Row (5 Cards) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-4">
        <div class="lg:col-span-4 bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">KEHADIRAN BULAN INI</span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $isDisiplin ? 'bg-sky-50 text-sky-700 border border-sky-100' : 'bg-amber-50 text-amber-700 border border-amber-100' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $isDisiplin ? 'bg-sky-500' : 'bg-amber-500' }}"></span>
                        {{ $totalHadir + $totalIzinSakit + $totalAlpa === 0 ? 'Belum Ada Data' : ($isDisiplin ? 'Disiplin Baik' : 'Perlu Pantauan') }}
                    </span>
                </div>

                <div class="mt-3 flex items-baseline gap-2">
                    <span class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight tabular-nums">{{ $persenHadir }}%</span>
                    <span class="text-xs font-bold text-slate-400">/ 100% Target</span>
                </div>
                <div class="text-xs text-slate-500 font-medium mt-1">{{ $kehadiranHariText }}</div>

                <div class="w-full bg-slate-100 rounded-full h-2.5 mt-3 overflow-hidden">
                    <div class="bg-sky-600 h-2.5 rounded-full transition-all duration-500" style="width: {{ min($persenHadir, 100) }}%"></div>
                </div>

                <div class="flex items-center justify-between text-[11px] font-bold mt-2">
                    <span class="text-slate-400">Ambang Kelulusan: 85%</span>
                    <span class="{{ $persenHadir >= 85 ? 'text-emerald-600' : 'text-amber-600' }}">{{ $marginText }}</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">HADIR TEPAT</span>
                    <div class="w-5 h-5 rounded-full bg-sky-50 text-sky-600 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </div>
                <div class="text-3xl font-black text-slate-900 tracking-tight mt-3 tabular-nums">{{ $totalHadir }}</div>
                <div class="text-xs text-slate-500 font-medium mt-1">Hari Kerja</div>
            </div>
            <div class="mt-4">
                <span class="inline-block px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 text-[11px] font-bold">Presensi Hadir</span>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">IZIN / SAKIT</span>
                    <div class="w-5 h-5 rounded-full bg-indigo-50 text-indigo-500 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                </div>
                <div class="text-3xl font-black text-slate-900 tracking-tight mt-3 tabular-nums">{{ $totalIzinSakit }}</div>
                <div class="text-xs text-slate-500 font-medium mt-1">Hari Tercatat</div>
            </div>
            <div class="mt-4">
                <span class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-[11px] font-bold">Surat Keterangan</span>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">ALPA</span>
                    <div class="w-5 h-5 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="text-3xl font-black text-slate-900 tracking-tight mt-3 tabular-nums">{{ $totalAlpa }}</div>
                <div class="text-xs text-slate-500 font-medium mt-1">Hari</div>
            </div>
            <div class="mt-4">
                <span class="inline-block px-2.5 py-1 rounded-lg {{ $totalAlpa > 0 ? 'bg-rose-50 text-rose-700' : 'bg-sky-50 text-sky-700' }} text-[11px] font-bold">
                    {{ $totalAlpa > 0 ? 'Ada Alpa' : 'Tanpa Alpa' }}
                </span>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">RATA-RATA</span>
                    <div class="w-5 h-5 rounded-full bg-sky-50 text-sky-600 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="text-3xl font-black text-slate-900 tracking-tight mt-3 tabular-nums">{{ $rataJamText }}</div>
                <div class="text-xs text-slate-500 font-medium mt-1">Jam / Hari</div>
            </div>
            <div class="mt-4">
                <span class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-[11px] font-bold">{{ $rataMasukText }}</span>
            </div>
        </div>
    </div>

    <!-- Calendar Matrix Card -->
    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-700 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Matriks Kehadiran Bulanan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Klik tanggal pada kalender untuk melihat detail harian dan memverifikasi presensi.</p>
                </div>
            </div>

            <div class="flex items-center bg-slate-100 p-1 rounded-xl text-xs font-semibold self-start sm:self-auto">
                @foreach($monthTabs as $tab)
                    @if($tab['is_active'])
                        <span class="px-3.5 py-1.5 rounded-lg bg-white text-slate-900 font-bold shadow-xs transition">
                            {{ $tab['label'] }}
                        </span>
                    @else
                        <a href="{{ route('pembimbing.absensi.index', array_merge(request()->query(), ['siswa_id' => $student->id, 'periode' => $tab['periode']])) }}"
                           class="px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition">
                            {{ $tab['label'] }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="p-5 sm:p-6 overflow-x-auto">
            <div class="min-w-[700px]">
                <div class="grid grid-cols-7 gap-3 mb-3 text-center">
                    <div class="text-[11px] font-black text-slate-400 uppercase tracking-wider py-1">SEN</div>
                    <div class="text-[11px] font-black text-slate-400 uppercase tracking-wider py-1">SEL</div>
                    <div class="text-[11px] font-black text-slate-400 uppercase tracking-wider py-1">RAB</div>
                    <div class="text-[11px] font-black text-slate-400 uppercase tracking-wider py-1">KAM</div>
                    <div class="text-[11px] font-black text-slate-400 uppercase tracking-wider py-1">JUM</div>
                    <div class="text-[11px] font-black text-slate-400 uppercase tracking-wider py-1">SAB</div>
                    <div class="text-[11px] font-black text-slate-400 uppercase tracking-wider py-1">MIN</div>
                </div>

                <div class="grid grid-cols-7 gap-3">
                    @foreach($calendarGrid as $cell)
                        @php $isDaySelected = ($cell['date'] === $selectedDate); @endphp

                        @if($cell['status'] === 'prev_month')
                            <div class="p-3 rounded-xl bg-slate-50/60 border border-slate-100 flex flex-col justify-between min-h-[88px] opacity-40">
                                <div class="text-xs font-bold text-slate-400">{{ $cell['day'] }}</div>
                                <div class="text-[10px] text-slate-400 font-medium">{{ $cell['sub_text'] }}</div>
                            </div>
                        @elseif($cell['status'] === 'weekend')
                            <div class="p-3 rounded-xl bg-slate-50/70 border border-slate-100 flex flex-col justify-between min-h-[88px]">
                                <div class="text-xs font-bold text-slate-400">{{ $cell['day'] }}</div>
                                <div class="text-[10px] text-slate-400 font-medium">Akhir Pekan</div>
                            </div>
                        @elseif($cell['status'] === 'terjadwal')
                            <div class="p-3 rounded-xl bg-white border border-dashed border-slate-200 flex flex-col justify-between min-h-[88px]">
                                <div class="text-xs font-bold text-slate-400">{{ $cell['day'] }}</div>
                                <div class="text-[10px] text-slate-400 font-medium">Terjadwal</div>
                            </div>
                        @elseif($isDaySelected)
                            <a href="{{ route('pembimbing.absensi.index', ['siswa_id' => $student->id, 'periode' => $periode, 'tanggal' => $cell['date']]) }}"
                               class="p-3 rounded-xl bg-[#0f2942] text-white border-2 border-[#143657] shadow-md flex flex-col justify-between min-h-[88px] transition ring-2 ring-[#0f2942]/30">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-black text-white">{{ $cell['day'] }}</span>
                                    <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                                </div>
                                <div>
                                    <div class="text-[11px] font-bold text-white tracking-tight">{{ $cell['main_text'] ?? $cell['sub_text'] }}</div>
                                    <div class="text-[9px] font-bold text-sky-300 mt-0.5">Aktif Terpilih</div>
                                </div>
                            </a>
                        @elseif($cell['status'] === 'sakit')
                            <a href="{{ route('pembimbing.absensi.index', ['siswa_id' => $student->id, 'periode' => $periode, 'tanggal' => $cell['date']]) }}"
                               class="p-3 rounded-xl bg-indigo-50/60 border border-indigo-200 flex flex-col justify-between min-h-[88px] hover:border-indigo-400 transition">
                                <div class="text-xs font-black text-indigo-900">{{ $cell['day'] }}</div>
                                <div>
                                    <div class="text-[11px] font-bold text-indigo-900 leading-tight">{{ $cell['main_text'] }}</div>
                                    <div class="text-[9px] text-indigo-600 font-medium mt-0.5">{{ $cell['sub_text'] }}</div>
                                </div>
                            </a>
                        @elseif($cell['status'] === 'alpa')
                            <a href="{{ route('pembimbing.absensi.index', ['siswa_id' => $student->id, 'periode' => $periode, 'tanggal' => $cell['date']]) }}"
                               class="p-3 rounded-xl bg-rose-50/70 border border-rose-200 flex flex-col justify-between min-h-[88px] hover:border-rose-400 transition">
                                <div class="text-xs font-black text-rose-900">{{ $cell['day'] }}</div>
                                <div>
                                    <div class="text-[11px] font-bold text-rose-800 leading-tight">Alpa</div>
                                    <div class="text-[9px] text-rose-600 font-medium mt-0.5">Tanpa Keterangan</div>
                                </div>
                            </a>
                        @else
                            <a href="{{ route('pembimbing.absensi.index', ['siswa_id' => $student->id, 'periode' => $periode, 'tanggal' => $cell['date']]) }}"
                               class="p-3 rounded-xl bg-sky-50/40 border border-sky-100 hover:border-sky-300 hover:bg-sky-50/80 flex flex-col justify-between min-h-[88px] transition">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-black text-slate-800">{{ $cell['day'] }}</span>
                                    <span class="w-4 h-4 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center text-[10px]">✓</span>
                                </div>
                                <div>
                                    <div class="text-[11px] font-bold text-slate-800 tracking-tight leading-tight">{{ $cell['main_text'] }}</div>
                                    <div class="text-[9px] font-semibold text-sky-700 mt-0.5">{{ $cell['sub_text'] }}</div>
                                </div>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Selected Day Banner -->
        <div class="mx-5 sm:mx-6 mb-5 p-4 rounded-2xl bg-linear-to-r from-sky-50/70 to-slate-50/80 border border-sky-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-xl bg-white border border-sky-200/80 shadow-xs flex flex-col items-center justify-center shrink-0">
                    <span class="text-[9px] font-extrabold uppercase text-sky-600">{{ $selectedCarbon->translatedFormat('D') }}</span>
                    <span class="text-base font-black text-slate-900 leading-none">{{ $selectedCarbon->format('d') }}</span>
                </div>

                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">
                            Detail Harian: {{ $selectedCarbon->translatedFormat('l, d F Y') }}
                        </h3>
                        @if($selectedRecord)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-sky-100 text-sky-800 border border-sky-200">
                                {{ ucfirst($selectedRecord->status) }} · {{ ucfirst($selectedRecord->status_verifikasi) }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                Tidak Ada Entri
                            </span>
                        @endif
                    </div>
                    <div class="text-xs text-slate-600 mt-0.5">
                        Check-in: <strong class="font-bold text-slate-900">{{ $checkInText }}</strong> ·
                        Check-out: <strong class="font-bold text-slate-900">{{ $checkOutText }}</strong>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 self-end md:self-auto shrink-0">
                <a href="{{ route('pembimbing.jurnal.index', ['siswa_id' => $student->id, 'tanggal' => $selectedDate]) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-800 hover:bg-slate-50 shadow-xs transition">
                    <span>Lihat Log Jurnal Siswa</span>
                </a>
            </div>
        </div>

        <div class="px-5 sm:px-6 py-4 bg-slate-50/50 border-t border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-3 text-xs">
            <div class="flex flex-wrap items-center gap-4">
                <div class="flex items-center gap-1.5 text-slate-600 font-semibold">
                    <span class="w-3 h-3 rounded-md bg-[#0f2942]"></span>
                    <span>Terpilih</span>
                </div>
                <div class="flex items-center gap-1.5 text-slate-600 font-semibold">
                    <span class="w-3 h-3 rounded-md bg-sky-100 border border-sky-200"></span>
                    <span>Hadir</span>
                </div>
                <div class="flex items-center gap-1.5 text-slate-600 font-semibold">
                    <span class="w-3 h-3 rounded-md bg-indigo-100 border border-indigo-200"></span>
                    <span>Izin / Sakit</span>
                </div>
                <div class="flex items-center gap-1.5 text-slate-600 font-semibold">
                    <span class="w-3 h-3 rounded-md bg-rose-100 border border-rose-200"></span>
                    <span>Alpa</span>
                </div>
                <div class="flex items-center gap-1.5 text-slate-600 font-semibold">
                    <span class="w-3 h-3 rounded-md bg-slate-200"></span>
                    <span>Akhir Pekan</span>
                </div>
            </div>

            <div class="text-[11px] text-slate-400 italic">
                *Standar kehadiran PKL ≥ 85%.
            </div>
        </div>
    </div>

    <!-- Detailed Attendance List Table -->
    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Daftar Detail Presensi Harian</h3>
                <p class="text-xs text-slate-500 mt-0.5">Verifikasi kehadiran harian siswa binaan pada periode {{ $periodeTitle }}</p>
            </div>

            <form action="{{ route('pembimbing.absensi.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
                <input type="hidden" name="siswa_id" value="{{ $student->id }}">
                <input type="hidden" name="periode" value="{{ $periode }}">
                <div class="relative">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari tanggal / keterangan..."
                           class="pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0f2942]/20 w-48 sm:w-56 transition">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7.5 7.5 0 11-14 0 7.5 7.5 0 0114 0z"/>
                        </svg>
                    </div>
                </div>

                <select name="status"
                        onchange="this.form.submit()"
                        aria-label="Filter status absensi"
                        class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 outline-none">
                    <option value="">Semua Status</option>
                    <option value="hadir" @selected(request('status') === 'hadir')>Hadir</option>
                    <option value="izin" @selected(request('status') === 'izin')>Izin</option>
                    <option value="sakit" @selected(request('status') === 'sakit')>Sakit</option>
                    <option value="alpa" @selected(request('status') === 'alpa')>Alpa</option>
                </select>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-400 font-bold uppercase text-[10px] tracking-wider">
                        <th class="py-3.5 px-5">Tanggal</th>
                        <th class="py-3.5 px-4">Check-in</th>
                        <th class="py-3.5 px-4">Check-out</th>
                        <th class="py-3.5 px-4">Durasi</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Verifikasi</th>
                        <th class="py-3.5 px-4">Keterangan / Berkas</th>
                        <th class="py-3.5 px-5 text-right">Aksi Pembimbing</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $row)
                        @php
                            $cDate = \Carbon\Carbon::parse($row->tanggal)->locale('id');
                            $statusVerifikasi = $row->status_verifikasi ?? 'menunggu';
                            $verifikasiCatatan = $row->verifikasi_catatan ?? null;
                            $isVerified = in_array($statusVerifikasi, ['disetujui', 'ditolak'], true);
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-4 px-5 whitespace-nowrap">
                                <div class="font-extrabold text-slate-900">{{ $cDate->translatedFormat('l, d M Y') }}</div>
                            </td>
                            <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap">
                                {{ $row->jam_masuk ? substr($row->jam_masuk, 0, 5) . ' WIB' : '—' }}
                            </td>
                            <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap">
                                {{ $row->jam_keluar ? substr($row->jam_keluar, 0, 5) . ' WIB' : '—' }}
                            </td>
                            <td class="py-4 px-4 text-slate-600 font-semibold whitespace-nowrap">
                                @if($row->jam_masuk && $row->jam_keluar)
                                    @php
                                        $diffMinutes = \Carbon\Carbon::parse($row->jam_masuk)->diffInMinutes(\Carbon\Carbon::parse($row->jam_keluar));
                                    @endphp
                                    {{ floor($diffMinutes / 60) }}j {{ sprintf('%02d', $diffMinutes % 60) }}m
                                @else
                                    —
                                @endif
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if(in_array($row->status, ['izin', 'sakit'], true))
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        {{ ucfirst($row->status) }}
                                    </span>
                                @elseif($row->status === 'alpa')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        Alpa
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                        Hadir
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $statusVerifikasi === 'disetujui' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($statusVerifikasi === 'ditolak' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                                    {{ ucfirst($statusVerifikasi) }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                @if(!empty($row->bukti_url))
                                    <a href="{{ route('files.absensi', $row->uuid ?? $row->id) }}" target="_blank" rel="noopener noreferrer" class="font-bold text-sky-700 hover:underline">
                                        {{ basename($row->bukti_url) }}
                                    </a>
                                @else
                                    <span class="text-slate-700">{{ $row->keterangan ?: '-' }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                @if($isVerified)
                                    <span class="text-xs text-slate-500">{{ $verifikasiCatatan ?: 'Sudah diverifikasi.' }}</span>
                                @else
                                    <form method="POST" action="{{ route('pembimbing.absensi.verifikasi', $row->uuid ?? $row->id) }}" class="inline-flex gap-1.5 items-center">
                                        @csrf
                                        <input name="catatan" placeholder="Catatan" class="w-28 border border-slate-200 rounded-lg px-2 py-1 text-xs">
                                        <button name="status_verifikasi" value="disetujui" class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">Setujui</button>
                                        <button name="status_verifikasi" value="ditolak" class="px-2.5 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition">Tolak</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400 text-xs font-semibold">
                                Belum ada data absensi siswa pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-slide-pagination
            :paginator="$items"
            label="entri absensi"
            wrapper-class="px-5 py-4 bg-slate-50/70 border-t border-slate-100"
        />
    </div>
</div>
@endsection
