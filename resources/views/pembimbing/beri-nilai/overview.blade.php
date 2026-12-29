@extends('layouts.pembimbing')
@section('title', 'Beri Nilai - SIPRAK')
@section('content')
@php
    $rombels = $rombels ?? collect();
    $penilaianMap = $penilaianMap ?? [];
    $attendanceStats = $attendanceStats ?? [];
    $hasActiveFilter = request()->filled('search') || request()->filled('status_nilai') || request()->filled('rombel_id');
    $avatarThemes = [
        'bg-sky-100 text-sky-700',
        'bg-pink-100 text-pink-700',
        'bg-amber-100 text-amber-700',
        'bg-rose-100 text-rose-700',
        'bg-teal-100 text-teal-700',
        'bg-indigo-100 text-indigo-700',
    ];
@endphp

<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#0f2942]">Beri Nilai</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Pilih siswa binaan PKL untuk mengisi atau memperbarui penilaian akhir bersama instruktur industri.
            </p>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Siswa Binaan</div>
            <div class="mt-1.5 text-2xl font-black text-slate-900 tabular-nums">{{ $totalStudents }} <span class="text-sm font-bold text-slate-500">Siswa</span></div>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Sudah Dinilai</div>
            <div class="mt-1.5 text-2xl font-black text-emerald-700 tabular-nums">{{ $totalGraded }} <span class="text-sm font-bold text-slate-500">Siswa</span></div>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Belum Dinilai</div>
            <div class="mt-1.5 text-2xl font-black text-amber-700 tabular-nums">{{ $totalUngraded }} <span class="text-sm font-bold text-slate-500">Siswa</span></div>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rata-rata Nilai Akhir</div>
            <div class="mt-1.5 text-2xl font-black text-[#0f2942] tabular-nums">{{ $averageScore !== null ? number_format($averageScore, 1) : '-' }}</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-2xs">
        <form method="GET" action="{{ route('pembimbing.nilai.index') }}" class="admin-filter-form space-y-3">
            <div class="relative w-full">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama murid, NISN, kelas, atau nama industri..."
                       aria-label="Cari murid untuk dinilai"
                       class="w-full h-12 pl-10 pr-4 bg-slate-50/80 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
            </div>

            <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <select aria-label="Filter status penilaian"
                            name="status_nilai"
                            onchange="this.form.submit()"
                            class="h-12 px-4 rounded-xl border text-xs transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs {{ request()->filled('status_nilai') ? 'border-sky-300 bg-sky-50/90 text-sky-900 font-bold ring-1 ring-sky-300/50' : 'border-slate-200 bg-slate-50/80 text-slate-700 font-semibold hover:bg-slate-100/70' }}">
                        <option value="">Semua Status Nilai</option>
                        <option value="belum" @selected(request('status_nilai') === 'belum')>Belum Dinilai</option>
                        <option value="sudah" @selected(request('status_nilai') === 'sudah')>Sudah Dinilai</option>
                    </select>

                    <select aria-label="Filter kelas"
                            name="rombel_id"
                            onchange="this.form.submit()"
                            class="h-12 px-4 rounded-xl border text-xs transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs {{ request()->filled('rombel_id') ? 'border-sky-300 bg-sky-50/90 text-sky-900 font-bold ring-1 ring-sky-300/50' : 'border-slate-200 bg-slate-50/80 text-slate-700 font-semibold hover:bg-slate-100/70' }}">
                        <option value="">Semua Kelas</option>
                        @foreach($rombels as $rombel)
                            <option value="{{ $rombel->id }}" @selected((int) request('rombel_id') === (int) $rombel->id)>
                                {{ $rombel->nama_kode ?? $rombel->nama_rombel }}
                            </option>
                        @endforeach
                    </select>

                    <select aria-label="Urutkan daftar nilai"
                            name="sort"
                            onchange="this.form.submit()"
                            class="h-12 px-4 rounded-xl border text-xs transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs {{ request()->filled('sort') ? 'border-sky-300 bg-sky-50/90 text-sky-900 font-bold ring-1 ring-sky-300/50' : 'border-slate-200 bg-slate-50/80 text-slate-700 font-semibold hover:bg-slate-100/70' }}">
                        <option value="">Urutkan: Default</option>
                        <option value="nama_asc" @selected(request('sort') === 'nama_asc')>Urutkan: A-Z</option>
                        <option value="nama_desc" @selected(request('sort') === 'nama_desc')>Urutkan: Z-A</option>
                    </select>

                    @if($hasActiveFilter)
                        <a href="{{ route('pembimbing.nilai.index') }}"
                           class="inline-flex h-12 items-center justify-center px-4 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition shadow-2xs">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-5">Nama</th>
                        <th class="py-3.5 px-4">Kelas</th>
                        <th class="py-3.5 px-4">Industri</th>
                        <th class="py-3.5 px-4 text-center">Kehadiran</th>
                        <th class="py-3.5 px-4 text-center">Nilai Akhir</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($studentDirectory as $index => $item)
                        @php
                            $kelasNama = $item->rombel?->nama_kode ?? $item->rombel?->nama_rombel ?? '-';
                            $industriNama = $item->pengajuanPkl?->industri?->nama ?? 'Belum ada penempatan';
                            $bidangUsaha = $item->pengajuanPkl?->industri?->bidang_usaha ?? 'Praktik Kerja Lapangan';
                            $stat = $attendanceStats[$item->id] ?? ['total' => 0, 'hadir' => 0, 'pct' => 0];
                            $nilaiRow = $penilaianMap[$item->id] ?? null;
                            $isGraded = $nilaiRow !== null && $nilaiRow->nilai_akhir !== null;
                            $avatarClass = $avatarThemes[$index % count($avatarThemes)];
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-5 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <span class="w-10 h-10 rounded-full {{ $avatarClass }} font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ $item->initials }}
                                    </span>
                                    <div>
                                        <p class="font-bold text-slate-900 text-[13px]">{{ $item->nama }}</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">NISN: {{ $item->nisn ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="text-xs font-semibold text-slate-700">{{ $kelasNama }}</span>
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-slate-900 text-[13px]">{{ $industriNama }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $bidangUsaha }}</p>
                            </td>
                            <td class="py-4 px-4 text-center tabular-nums">
                                @if($stat['total'] > 0)
                                    <strong class="text-sm font-extrabold text-slate-900">{{ $stat['pct'] }}%</strong>
                                    <div class="text-[11px] text-slate-400">{{ $stat['hadir'] }} / {{ $stat['total'] }} hari</div>
                                @else
                                    <span class="text-[11px] text-slate-400">Belum ada data</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center tabular-nums">
                                @if($isGraded)
                                    <strong class="text-base font-black text-[#0f2942]">{{ number_format((float) $nilaiRow->nilai_akhir, 1) }}</strong>
                                @else
                                    <span class="text-slate-400 font-semibold">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if($isGraded)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-bold text-emerald-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                                        <span>Sudah Dinilai</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-[11px] font-bold text-amber-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500" aria-hidden="true"></span>
                                        <span>Belum Dinilai</span>
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <a href="{{ route('pembimbing.nilai.index', ['siswa_id' => $item->id]) }}"
                                   class="inline-flex items-center justify-center gap-1 rounded-xl border border-slate-200 bg-white hover:bg-[#0f2942] hover:text-white hover:border-[#0f2942] px-3.5 py-2 text-xs font-bold text-slate-700 transition">
                                    <span>{{ $isGraded ? 'Edit Nilai' : 'Beri Nilai' }}</span>
                                    <span aria-hidden="true">→</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-6 text-center text-slate-500">
                                {{ $hasActiveFilter ? 'Tidak ada murid yang cocok dengan pencarian atau filter.' : 'Belum ada murid bimbingan.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-slide-pagination
            :paginator="$studentDirectory"
            label="siswa bimbingan"
            wrapper-class="px-5 py-3.5 bg-white border-t border-slate-100"
        />
    </div>
</div>
@endsection
