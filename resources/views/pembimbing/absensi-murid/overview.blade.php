@extends('layouts.pembimbing')

@section('title', 'Rekap Absensi Siswa PKL - SIPRAK')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-950">Rekap Absensi Siswa PKL</h1>
            <p class="mt-1.5 text-sm text-slate-600">
                Daftar rekapitulasi kehadiran seluruh siswa binaan PKL lintas kelas &amp; jurusan yang ditugaskan kepada Anda.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <x-ui.export-button :href="route('pembimbing.murid.export')" />
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rata-rata Kehadiran</div>
            <div class="mt-2 text-3xl font-black text-slate-900 tabular-nums">{{ $averageAttendance }}%</div>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Siswa Binaan</div>
            <div class="mt-2 text-3xl font-black text-slate-900 tabular-nums">
                {{ $paginatedRows->total() }} <span class="text-base font-bold text-slate-500">Siswa</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-2xs">
        <form method="GET" action="{{ route('pembimbing.absensi.index') }}" class="admin-filter-form space-y-3">
            <div class="relative w-full">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama siswa, NISN, kelas, atau industri..."
                       aria-label="Cari absensi siswa"
                       class="w-full h-12 pl-10 pr-4 bg-slate-50/80 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
            </div>
            <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <select aria-label="Urutkan daftar absensi"
                            name="sort"
                            onchange="this.form.submit()"
                            class="h-12 px-4 rounded-xl border text-xs transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs {{ request()->filled('sort') ? 'border-sky-300 bg-sky-50/90 text-sky-900 font-bold ring-1 ring-sky-300/50' : 'border-slate-200 bg-slate-50/80 text-slate-700 font-semibold hover:bg-slate-100/70' }}">
                        <option value="">Urutkan: Default</option>
                        <option value="nama_asc" @selected(request('sort') === 'nama_asc')>Urutkan: A-Z</option>
                        <option value="nama_desc" @selected(request('sort') === 'nama_desc')>Urutkan: Z-A</option>
                    </select>

                    <button type="submit"
                            class="inline-flex h-12 items-center justify-center px-5 rounded-xl bg-[#0f2942] text-white text-xs font-bold hover:bg-slate-800 transition shadow-2xs">
                        Cari
                    </button>
                    @if(request()->filled('search'))
                        <a href="{{ route('pembimbing.absensi.index') }}"
                           class="inline-flex h-12 items-center justify-center px-4 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition shadow-2xs">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1040px] text-left border-collapse">
                <thead class="bg-slate-50/80 border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-4 py-4">Data Siswa Binaan</th>
                        <th class="px-4 py-4">Tempat PKL &amp; Divisi</th>
                        <th class="px-4 py-4 text-center">Hadir</th>
                        <th class="px-4 py-4 text-center">Izin / Sakit</th>
                        <th class="px-4 py-4 text-center">Alpa</th>
                        <th class="px-4 py-4">Persentase Kehadiran</th>
                        <th class="px-6 py-4 text-right">Aksi Pembimbing</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($paginatedRows as $index => $row)
                    @php
                        $hasData = $row['total'] > 0;
                        $isLow = $hasData && $row['persen'] < 85;
                        $number = $paginatedRows->firstItem() + $index;
                    @endphp
                    <tr class="{{ $isLow ? 'bg-rose-50/30' : '' }} hover:bg-slate-50/70 transition">
                        <td class="px-6 py-5 font-bold {{ $isLow ? 'text-rose-700' : 'text-slate-500' }}">{{ $number }}</td>
                        <td class="px-4 py-5">
                            <div class="flex items-center gap-3.5">
                                <div class="flex h-10 w-10 items-center justify-center rounded-full {{ $isLow ? 'bg-rose-100 text-rose-700' : 'bg-sky-100 text-sky-800' }} text-xs font-extrabold shrink-0">
                                    {{ $row['initials'] }}
                                </div>
                                <div>
                                    <div class="text-sm font-extrabold {{ $isLow ? 'text-rose-700' : 'text-slate-950' }}">{{ $row['nama'] }}</div>
                                    <div class="mt-0.5 font-mono text-[11px] text-slate-500">NISN: {{ $row['nisn'] }} · {{ $row['kelas'] }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-5">
                            <div class="text-sm font-extrabold text-slate-950">{{ $row['industri'] }}</div>
                            <div class="mt-0.5 text-xs text-slate-500">{{ $row['bidang'] }}</div>
                        </td>
                        <td class="px-4 py-5 text-center">
                            <strong class="text-base font-extrabold text-slate-950 tabular-nums">{{ $row['hadir'] }}</strong>
                            <div class="text-[11px] text-slate-500">Hari</div>
                        </td>
                        <td class="px-4 py-5 text-center">
                            <strong class="text-base font-extrabold text-sky-700 tabular-nums">{{ $row['izin_sakit'] }}</strong>
                            <div class="text-[11px] text-slate-500">Hari</div>
                        </td>
                        <td class="px-4 py-5 text-center">
                            <strong class="text-base font-extrabold tabular-nums {{ $row['alpa'] > 0 ? 'text-rose-700' : 'text-slate-700' }}">{{ $row['alpa'] }}</strong>
                            <div class="text-[11px] text-slate-500">Hari</div>
                        </td>
                        <td class="px-4 py-5">
                            <div class="flex items-center gap-2 text-sm font-extrabold {{ $isLow ? 'text-rose-700' : 'text-slate-950' }}">
                                <span class="tabular-nums">{{ $row['persen'] }}%</span>
                                @if($hasData)
                                    <span class="text-[11px] font-semibold {{ $isLow ? 'text-rose-700' : 'text-emerald-600' }}">
                                        {{ $isLow ? '< Batas 85%' : 'Disiplin Tinggi' }}
                                    </span>
                                @else
                                    <span class="text-[11px] font-medium text-slate-400">Belum ada data</span>
                                @endif
                            </div>
                            <div class="mt-1.5 h-1.5 w-44 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full {{ !$hasData ? 'bg-slate-300' : ($isLow ? 'bg-rose-600' : 'bg-emerald-500') }}" style="width: {{ min($row['persen'], 100) }}%"></div>
                            </div>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <a href="{{ route('pembimbing.absensi.index', ['siswa_id' => $row['id']]) }}"
                               class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-[#0f2942] hover:text-white hover:border-[#0f2942] px-4 py-2 text-xs font-bold text-slate-700 transition whitespace-nowrap">
                                <span>Lihat Rekap Absensi</span>
                                <span aria-hidden="true">→</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-sm text-slate-500">
                            {{ request()->filled('search') ? 'Siswa tidak ditemukan.' : 'Belum ada siswa bimbingan yang ditugaskan.' }}
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <x-slide-pagination
            :paginator="$paginatedRows"
            label="siswa binaan PKL"
            wrapper-class="px-5 py-3.5 bg-white border-t border-slate-100"
        />
    </div>
</div>
@endsection
