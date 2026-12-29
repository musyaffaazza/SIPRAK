@extends('layouts.hubin')

@section('title', 'Monitoring Siswa PKL - SIPRAK')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#0f2942]">Monitoring Siswa PKL</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Pantau status penempatan, kehadiran, dan guru pembimbing seluruh siswa kelas XII lintas jurusan.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <x-ui.export-button :href="route('hubin.monitoring.export', request()->query())" />
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Siswa</div>
            <div class="mt-2 text-2xl font-black text-slate-900 tabular-nums">{{ $totalSiswa }}</div>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Aktif / Disahkan</div>
            <div class="mt-2 text-2xl font-black text-emerald-700 tabular-nums">{{ $totalAktif }}</div>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Proses Pengajuan</div>
            <div class="mt-2 text-2xl font-black text-amber-700 tabular-nums">{{ $totalMenunggu }}</div>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Belum Mengajukan</div>
            <div class="mt-2 text-2xl font-black text-slate-700 tabular-nums">{{ $totalBelum }}</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-2xs">
        <form method="GET" action="{{ route('hubin.monitoring.index') }}" class="admin-filter-form space-y-3">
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
                       aria-label="Cari siswa PKL"
                       class="w-full h-12 pl-10 pr-4 bg-slate-50/80 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
            </div>

            <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <select name="jurusan_id" onchange="this.form.submit()" aria-label="Filter jurusan"
                            class="h-12 px-4 rounded-xl border text-xs transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs {{ request()->filled('jurusan_id') ? 'border-sky-300 bg-sky-50/90 text-sky-900 font-bold' : 'border-slate-200 bg-slate-50/80 text-slate-700 font-semibold' }}">
                        <option value="">Semua Jurusan</option>
                        @foreach($jurusans as $jurusan)
                            <option value="{{ $jurusan->id }}" @selected((int) request('jurusan_id') === (int) $jurusan->id)>
                                {{ $jurusan->singkatan ?: $jurusan->kode }}
                            </option>
                        @endforeach
                    </select>

                    <select name="rombel_id" onchange="this.form.submit()" aria-label="Filter kelas"
                            class="h-12 px-4 rounded-xl border text-xs transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs {{ request()->filled('rombel_id') ? 'border-sky-300 bg-sky-50/90 text-sky-900 font-bold' : 'border-slate-200 bg-slate-50/80 text-slate-700 font-semibold' }}">
                        <option value="">Semua Kelas</option>
                        @foreach($rombels as $rombel)
                            <option value="{{ $rombel->id }}" @selected((int) request('rombel_id') === (int) $rombel->id)>
                                {{ $rombel->nama_kode ?? $rombel->nama_rombel }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status" onchange="this.form.submit()" aria-label="Filter status PKL"
                            class="h-12 px-4 rounded-xl border text-xs transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs {{ request()->filled('status') ? 'border-sky-300 bg-sky-50/90 text-sky-900 font-bold' : 'border-slate-200 bg-slate-50/80 text-slate-700 font-semibold' }}">
                        <option value="">Semua Status</option>
                        <option value="disetujui" @selected(request('status') === 'disetujui')>Aktif / Disahkan</option>
                        <option value="menunggu" @selected(request('status') === 'menunggu')>Proses Pengajuan</option>
                        <option value="selesai" @selected(request('status') === 'selesai')>Selesai PKL</option>
                        <option value="belum" @selected(request('status') === 'belum')>Belum Mengajukan</option>
                    </select>

                    <select name="sort" onchange="this.form.submit()" aria-label="Urutkan siswa"
                            class="h-12 px-4 rounded-xl border text-xs transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs {{ request()->filled('sort') ? 'border-sky-300 bg-sky-50/90 text-sky-900 font-bold' : 'border-slate-200 bg-slate-50/80 text-slate-700 font-semibold' }}">
                        <option value="">Urutkan: Default</option>
                        <option value="nama_asc" @selected(request('sort') === 'nama_asc')>Urutkan: A-Z</option>
                        <option value="nama_desc" @selected(request('sort') === 'nama_desc')>Urutkan: Z-A</option>
                    </select>

                    @if(request()->filled('search') || request()->filled('jurusan_id') || request()->filled('rombel_id') || request()->filled('status') || request()->filled('sort'))
                        <a href="{{ route('hubin.monitoring.index') }}"
                           class="inline-flex h-12 items-center justify-center px-4 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-600 hover:bg-slate-50 transition shadow-2xs">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1080px] text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-5">Nama Siswa</th>
                        <th class="py-3.5 px-4">Kelas</th>
                        <th class="py-3.5 px-4">Mitra Industri</th>
                        <th class="py-3.5 px-4">Pembimbing</th>
                        <th class="py-3.5 px-4">Periode PKL</th>
                        <th class="py-3.5 px-4 text-center">Kehadiran</th>
                        <th class="py-3.5 px-5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($siswas as $siswa)
                        @php
                            $stat = $attendanceStats[$siswa->id] ?? ['total' => 0, 'hadir' => 0, 'pct' => 0];
                            $pengajuan = $siswa->pengajuanPkl;
                            $pengajuanStatus = $pengajuan?->status;
                            $statusText = $siswa->status_pkl ?: ($pengajuanStatus ? ucwords(str_replace('_', ' ', $pengajuanStatus)) : 'Belum Mengajukan');
                            $mulai = $pengajuan?->tanggal_mulai?->locale('id')->translatedFormat('d M Y');
                            $selesai = $pengajuan?->tanggal_selesai?->locale('id')->translatedFormat('d M Y');
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-5">
                                <p class="font-bold text-slate-900 text-[13px]">{{ $siswa->nama }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">NISN: {{ $siswa->nisn ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-4 font-semibold text-slate-700">
                                {{ $siswa->rombel?->nama_kode ?? $siswa->rombel?->nama_rombel ?? '-' }}
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-slate-900">{{ $pengajuan?->industri?->nama ?? 'Belum Ditempatkan' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $pengajuan?->industri?->bidang_usaha ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-4 text-slate-700">
                                {{ $siswa->penugasanPembimbing?->pembimbing?->nama ?? '-' }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if($mulai || $selesai)
                                    <p class="font-semibold text-slate-800">{{ $mulai ?? '-' }}</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">s.d. {{ $selesai ?? '-' }}</p>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center tabular-nums">
                                @if($stat['total'] > 0)
                                    <strong class="font-extrabold {{ $stat['pct'] < 85 ? 'text-rose-700' : 'text-slate-900' }}">{{ $stat['pct'] }}%</strong>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-[11px] font-semibold text-slate-700">
                                    {{ $statusText }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-6 text-center text-slate-500">
                                Tidak ada data siswa yang cocok dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-slide-pagination
            :paginator="$siswas"
            label="siswa PKL"
            wrapper-class="px-5 py-3.5 bg-white border-t border-slate-100"
        />
    </div>
</div>
@endsection
