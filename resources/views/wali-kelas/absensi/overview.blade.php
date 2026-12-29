@extends('layouts.wali-kelas')

@section('title', 'Rekap Absensi Siswa PKL | SIPRAK')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-950">Rekap Absensi Siswa PKL</h1>
            <p class="mt-1.5 text-sm text-slate-600">Daftar rekapitulasi kehadiran siswa perwalian kelas {{ $rombelAktifNama ?? 'Rombel Aktif' }} semester berjalan.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <x-ui.export-button :href="route('wali-kelas.absensi.export')" size="md" />
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid gap-4 md:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Rata-rata Kehadiran</div>
            <div class="mt-2.5 text-2xl font-extrabold text-slate-950">{{ $averageAttendance }}%</div>
            <div class="mt-1 text-xs text-slate-500">Akumulasi seluruh siswa binaan</div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Total Siswa Binaan</div>
            <div class="mt-2.5 text-2xl font-extrabold text-slate-950">{{ $paginatedRows->total() }} Siswa</div>
            <div class="mt-1 text-xs text-slate-500">Kelas {{ $rombelAktifNama ?? 'Rombel Aktif' }}</div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-2xs">
        <form method="GET" action="{{ route('wali-kelas.absensi.index') }}" class="flex flex-col lg:flex-row lg:items-center gap-3">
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

            <div class="w-full lg:w-52 shrink-0">
                <select name="kehadiran"
                        onchange="this.form.submit()"
                        aria-label="Filter persentase kehadiran"
                        class="w-full h-12 px-4 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition cursor-pointer">
                    <option value="semua" {{ ($kehadiranFilter ?? 'semua') === 'semua' ? 'selected' : '' }}>Semua Kehadiran</option>
                    <option value="tinggi" {{ ($kehadiranFilter ?? '') === 'tinggi' ? 'selected' : '' }}>Kehadiran &ge; 85%</option>
                    <option value="rendah" {{ ($kehadiranFilter ?? '') === 'rendah' ? 'selected' : '' }}>Kehadiran &lt; 85%</option>
                </select>
            </div>

            <div class="w-full lg:w-52 shrink-0">
                <select name="sort"
                        onchange="this.form.submit()"
                        aria-label="Urutkan daftar absensi"
                        class="w-full h-12 px-4 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition cursor-pointer">
                    <option value="nama_asc" {{ ($sort ?? 'nama_asc') === 'nama_asc' ? 'selected' : '' }}>Urutkan: A-Z</option>
                    <option value="nama_desc" {{ ($sort ?? '') === 'nama_desc' ? 'selected' : '' }}>Urutkan: Z-A</option>
                    <option value="persen_desc" {{ ($sort ?? '') === 'persen_desc' ? 'selected' : '' }}>Kehadiran Tertinggi</option>
                    <option value="persen_asc" {{ ($sort ?? '') === 'persen_asc' ? 'selected' : '' }}>Kehadiran Terendah</option>
                </select>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('wali-kelas.absensi.index') }}"
                   title="Reset filter"
                   aria-label="Reset filter"
                   class="h-12 w-12 inline-flex items-center justify-center text-slate-500 hover:text-slate-900 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                </a>
            </div>
        </form>
    </div>

    <!-- Attendance Recap Table -->
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[960px] text-left">
                <thead>
                    <tr class="bg-slate-50/40 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-4 pl-6 pr-3 w-14">NO</th>
                        <th class="px-5 py-4">NAMA SISWA</th>
                        <th class="px-5 py-4">TEMPAT PKL &amp; DIVISI</th>
                        <th class="px-5 py-4 text-center">HADIR</th>
                        <th class="px-5 py-4 text-center">IZIN / SAKIT</th>
                        <th class="px-5 py-4 text-center">ALPA</th>
                        <th class="px-5 py-4">KEHADIRAN</th>
                        <th class="px-6 py-4 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($paginatedRows as $index => $row)
                    @php
                        $hasData = ($row['total_recorded'] ?? ($row['hadir'] + $row['izin_sakit'] + $row['alpa'])) > 0;
                        $isLow = $hasData && $row['persen'] < 85;
                        $number = str_pad((string) ($paginatedRows->firstItem() + $index), 2, '0', STR_PAD_LEFT);
                    @endphp
                    <tr class="{{ $isLow ? 'bg-rose-50/20' : '' }} hover:bg-slate-50/60 transition">
                        <td class="py-4 pl-6 pr-3 text-xs font-semibold text-slate-400 tabular-nums">{{ $number }}</td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3.5">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $isLow ? 'bg-rose-50 border border-rose-200/70 text-rose-700' : 'bg-sky-50 border border-sky-200/70 text-[#1d516b]' }} text-xs font-bold">
                                    {{ $row['initials'] }}
                                </div>
                                <div>
                                    <div class="font-bold text-slate-900 text-sm">{{ $row['nama'] }}</div>
                                    <div class="mt-0.5 text-xs text-slate-400 tabular-nums">NISN: {{ $row['nisn'] }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="font-bold text-slate-900 text-sm">{{ $row['industri'] }}</div>
                            <div class="mt-0.5 text-xs text-slate-500">{{ $row['bidang'] }}</div>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <strong class="text-sm font-bold text-slate-900 tabular-nums">{{ $row['hadir'] }}</strong>
                            <div class="text-[11px] text-slate-400">Hari</div>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <strong class="text-sm font-bold text-slate-700 tabular-nums">{{ $row['izin_sakit'] }}</strong>
                            <div class="text-[11px] text-slate-400">Hari</div>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <strong class="text-sm font-bold {{ $row['alpa'] > 0 ? 'text-rose-700' : 'text-slate-700' }} tabular-nums">{{ $row['alpa'] }}</strong>
                            <div class="text-[11px] text-slate-400">Hari</div>
                        </td>
                        <td class="px-5 py-4">
                            @if(!$hasData)
                                <span class="text-xs font-semibold text-slate-400">-</span>
                            @else
                                <div class="flex items-center gap-3">
                                    <div class="h-2 w-24 overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full {{ $isLow ? 'bg-rose-500' : 'bg-emerald-500' }}" style="width: {{ min($row['persen'], 100) }}%"></div>
                                    </div>
                                    <span class="text-xs font-bold {{ $isLow ? 'text-rose-700' : 'text-slate-800' }} tabular-nums">{{ number_format($row['persen'], 1) }}%</span>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <a href="{{ route('wali-kelas.absensi.index', ['siswa_id' => $row['id']]) }}"
                               class="inline-flex items-center gap-1.5 rounded-xl bg-[#e5edff] px-4 py-2 text-xs font-bold text-slate-900 hover:bg-[#d9e6ff] transition">
                                <svg class="w-3.5 h-3.5 text-[#1d516b]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Lihat Rekap</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-14 text-center text-sm text-slate-500">
                            Siswa tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <x-slide-pagination
            :paginator="$paginatedRows"
            label="siswa binaan PKL"
            wrapper-class="px-5 py-4 bg-white border-t border-slate-100"
        />
    </div>
</div>
@endsection
