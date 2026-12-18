@extends('layouts.pembimbing')

@section('title', 'Rekap Absensi Siswa PKL - SIPRAK')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
        <div>
            <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-400 mb-1.5" aria-label="Breadcrumb">
                <span>Guru Pembimbing</span>
                <span aria-hidden="true">›</span>
                <span class="font-semibold text-[#1d516b]">Absensi Murid</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-950">Rekap Absensi Siswa PKL</h1>
            <p class="mt-1.5 text-sm text-slate-600">
                Daftar rekapitulasi kehadiran seluruh siswa binaan PKL lintas kelas &amp; jurusan yang ditugaskan kepada Anda.
            </p>
        </div>

        <a href="{{ route('pembimbing.murid.export') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0f2942] px-5 py-3 text-xs sm:text-sm font-bold text-white shadow-sm hover:bg-slate-800 transition shrink-0">
            <span aria-hidden="true">↓</span>
            <span>Unduh Rekap Seluruh Siswa</span>
        </a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-sky-100 bg-white p-6 shadow-xs">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Rata-rata Kehadiran</div>
            <div class="mt-4 text-4xl font-extrabold text-slate-950 tabular-nums">{{ $averageAttendance }}%</div>
        </div>
        <div class="rounded-2xl border border-sky-100 bg-white p-6 shadow-xs">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Siswa Binaan</div>
            <div class="mt-4 text-4xl font-extrabold text-slate-950 tabular-nums">
                {{ $paginatedRows->total() }} <span class="text-lg font-bold text-slate-600">Siswa</span>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('pembimbing.absensi.index') }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs flex flex-col sm:flex-row gap-3 sm:items-center">
        <div class="relative flex-1 max-w-xl">
            <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m2.1-5.4a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z"/>
            </svg>
            <input type="search"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama siswa, NISN, kelas, atau industri..."
                   class="w-full rounded-xl border border-slate-200 bg-[#edf3ff]/60 py-2.5 pl-11 pr-4 text-sm text-slate-800 outline-none focus:bg-white focus:border-[#0f2942] focus:ring-2 focus:ring-sky-500/20 transition">
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#0f2942] text-white text-xs font-bold hover:bg-slate-800 transition">Cari</button>
            @if(request()->filled('search'))
                <a href="{{ route('pembimbing.absensi.index') }}" class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">Reset</a>
            @endif
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1040px] text-left border-collapse">
                <thead class="bg-[#edf3ff] text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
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
                            <div class="mt-1.5 h-2 w-44 overflow-hidden rounded-full bg-sky-100">
                                <div class="h-full rounded-full {{ !$hasData ? 'bg-slate-300' : ($isLow ? 'bg-rose-600' : 'bg-emerald-500') }}" style="width: {{ min($row['persen'], 100) }}%"></div>
                            </div>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <a href="{{ route('pembimbing.absensi.index', ['siswa_id' => $row['id']]) }}"
                               class="inline-flex items-center gap-1.5 rounded-xl bg-[#e5edff] hover:bg-[#d9e6ff] px-4 py-2.5 text-xs font-bold text-slate-900 transition whitespace-nowrap">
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
            wrapper-class="px-6 py-4 bg-[#f3f6fc] border-t border-slate-100"
        />
    </div>
</div>
@endsection
