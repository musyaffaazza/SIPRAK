@extends('layouts.hubin')

@section('title', 'Rekap & Laporan PKL - SIPRAK')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#0f2942]">Rekap &amp; Laporan</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Ringkasan penempatan, kehadiran, dan kelengkapan penilaian PKL lintas seluruh jurusan.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <x-ui.export-button :href="route('hubin.laporan.export')" />
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Siswa</div>
            <div class="mt-2 text-2xl font-black text-slate-900 tabular-nums">{{ $summary['total_siswa'] }}</div>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Sudah Ditempatkan</div>
            <div class="mt-2 text-2xl font-black text-emerald-700 tabular-nums">{{ $summary['ditempatkan'] }}</div>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Sudah Dinilai</div>
            <div class="mt-2 text-2xl font-black text-[#0f2942] tabular-nums">{{ $summary['sudah_dinilai'] }}</div>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rata-rata Kehadiran</div>
            <div class="mt-2 text-2xl font-black text-slate-900 tabular-nums">{{ $summary['rata_kehadiran'] }}%</div>
        </div>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[780px] text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-5">Program Keahlian</th>
                        <th class="py-3.5 px-4 text-center">Total Siswa</th>
                        <th class="py-3.5 px-4 text-center">Ditempatkan</th>
                        <th class="py-3.5 px-4 text-center">Belum Ditempatkan</th>
                        <th class="py-3.5 px-4 text-center">Sudah Dinilai</th>
                        <th class="py-3.5 px-5 text-center">Rata-rata Kehadiran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($rekapJurusan as $row)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-5">
                                <p class="font-bold text-slate-900 text-[13px]">{{ $row['nama'] }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Kode: {{ $row['kode'] }}</p>
                            </td>
                            <td class="py-4 px-4 text-center font-bold text-slate-900 tabular-nums">{{ $row['total_siswa'] }}</td>
                            <td class="py-4 px-4 text-center font-bold text-emerald-700 tabular-nums">{{ $row['ditempatkan'] }}</td>
                            <td class="py-4 px-4 text-center font-bold text-amber-700 tabular-nums">{{ $row['belum_ditempatkan'] }}</td>
                            <td class="py-4 px-4 text-center font-bold text-[#0f2942] tabular-nums">{{ $row['sudah_dinilai'] }}</td>
                            <td class="py-4 px-5 text-center font-bold text-slate-900 tabular-nums">{{ $row['rata_kehadiran'] }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-6 text-center text-slate-500">
                                Belum ada data jurusan untuk dilaporkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
