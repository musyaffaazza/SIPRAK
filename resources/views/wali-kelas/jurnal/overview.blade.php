@extends('layouts.wali-kelas')

@section('title', 'Jurnal Kegiatan Murid | SIPRAK')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500">
        <a href="{{ route('wali-kelas.murid.index') }}" class="hover:text-slate-800 flex items-center gap-1.5 transition">
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span>Wali Kelas</span>
        </a>
        <span class="text-slate-300">›</span>
        <span class="text-slate-900 font-extrabold">Jurnal Murid</span>
    </nav>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-950">Jurnal Kegiatan Murid</h1>
            <p class="mt-1.5 text-sm text-slate-600">Pilih siswa kelas {{ $rombelAktifNama }} untuk memantau dan meninjau logbook harian PKL.</p>
        </div>
        <a href="{{ route('wali-kelas.murid.export') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0f2942] px-5 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-slate-800 transition shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/>
            </svg>
            <span>Unduh Rekap</span>
        </a>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-2xl border border-sky-100 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Total Siswa Binaan</div>
            <div class="mt-2.5 text-2xl font-extrabold text-slate-950">{{ $totalSiswa }} Siswa</div>
            <div class="mt-1 text-xs text-slate-500">Kelas {{ $rombelAktifNama }}</div>
        </div>
        <div class="rounded-2xl border border-sky-100 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Menunggu Tinjauan</div>
            <div class="mt-2.5 text-2xl font-extrabold text-amber-600">{{ $totalMenungguTinjauan }} Jurnal</div>
            <div class="mt-1 text-xs text-slate-500">Butuh verifikasi</div>
        </div>
        <div class="rounded-2xl border border-sky-100 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Rata-rata Pengisian</div>
            <div class="mt-2.5 text-2xl font-extrabold text-emerald-600">{{ $rataRataPengisian }}%</div>
            <div class="mt-1 text-xs text-slate-500">Logbook terisi</div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <form method="GET" action="{{ route('wali-kelas.jurnal.index') }}"
          class="rounded-2xl border border-slate-100 bg-white p-4 shadow-2xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <input type="hidden" name="status" value="{{ $statusFilter }}">
        <div class="relative w-full lg:max-w-md">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m2.1-5.4a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z"/>
            </svg>
            <input type="search"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama siswa atau NISN..."
                   class="w-full rounded-xl border border-sky-100 bg-[#edf3ff] py-2.5 pl-10 pr-4 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 outline-none transition focus:border-sky-400 focus:bg-white focus:ring-2 focus:ring-sky-500/15">
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @php
                $baseQuery = array_filter(['search' => request('search'), 'per_page' => request('per_page')]);
            @endphp
            <a href="{{ route('wali-kelas.jurnal.index', array_merge($baseQuery, ['status' => 'semua'])) }}"
               class="rounded-full px-4 py-2 text-xs font-bold transition {{ $statusFilter === 'semua' ? 'bg-[#0f2942] text-white shadow-2xs' : 'bg-slate-50 border border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                Semua ({{ $countSemua }})
            </a>
            <a href="{{ route('wali-kelas.jurnal.index', array_merge($baseQuery, ['status' => 'menunggu'])) }}"
               class="rounded-full px-4 py-2 text-xs font-bold transition {{ $statusFilter === 'menunggu' ? 'bg-[#0f2942] text-white shadow-2xs' : 'bg-slate-50 border border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                Menunggu Tinjauan ({{ $countMenunggu }})
            </a>
            <a href="{{ route('wali-kelas.jurnal.index', array_merge($baseQuery, ['status' => 'terverifikasi'])) }}"
               class="rounded-full px-4 py-2 text-xs font-bold transition {{ $statusFilter === 'terverifikasi' ? 'bg-[#0f2942] text-white shadow-2xs' : 'bg-slate-50 border border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                Terverifikasi ({{ $countTerverifikasi }})
            </a>
        </div>
    </form>

    <!-- Student Journal Table -->
    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[960px] text-left">
                <thead class="bg-[#edf3ff] text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-5 py-4">Data Siswa</th>
                        <th class="px-5 py-4">Tempat PKL &amp; Divisi</th>
                        <th class="px-5 py-4">Progres Logbook</th>
                        <th class="px-5 py-4">Status Tinjauan</th>
                        <th class="px-5 py-4">Jurnal Terakhir</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($paginatedRows as $index => $row)
                        @php
                            $number = $paginatedRows->firstItem() + $index;
                            $barColor = $row['progress_pct'] >= 75
                                ? 'bg-emerald-500'
                                : ($row['progress_pct'] >= 40 ? 'bg-sky-500' : 'bg-amber-500');
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4 font-bold text-slate-500">{{ $number }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3.5">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-sky-100 text-xs font-extrabold text-sky-800">
                                        {{ $row['initials'] }}
                                    </div>
                                    <div>
                                        <div class="font-extrabold text-slate-900">{{ $row['nama'] }}</div>
                                        <div class="mt-0.5 font-mono text-xs text-slate-500">NISN: {{ $row['nisn'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-bold text-slate-900">{{ $row['industri'] }}</div>
                                <div class="mt-0.5 text-xs text-slate-500">{{ $row['bidang'] }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="text-xs font-extrabold text-slate-900">{{ $row['total'] }} / {{ $row['target'] }} Hari</div>
                                <div class="mt-1.5 h-2 w-32 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $row['progress_pct'] }}%"></div>
                                </div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($row['review_state'] === 'menunggu')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 border border-amber-200 px-3 py-1 text-xs font-bold text-amber-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        {{ $row['pending'] }} Menunggu
                                    </span>
                                @elseif($row['review_state'] === 'terverifikasi')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-3 py-1 text-xs font-bold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Terverifikasi
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 border border-rose-200 px-3 py-1 text-xs font-bold text-rose-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                        Belum Update
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs font-semibold text-slate-600 whitespace-nowrap">
                                {{ $row['last_date'] }}
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('wali-kelas.jurnal.index', ['siswa_id' => $row['id']]) }}"
                                   class="inline-flex items-center justify-center rounded-xl bg-[#e5edff] px-4 py-2 text-xs font-bold text-slate-900 hover:bg-[#d9e6ff] transition">
                                    Lihat Jurnal
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center text-sm text-slate-500">
                                Tidak ada siswa yang cocok dengan pencarian atau filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-slide-pagination
            :paginator="$paginatedRows"
            :label="'siswa kelas ' . $rombelAktifNama"
            wrapper-class="px-6 py-4 bg-[#f3f6fc] border-t border-slate-100"
        />
    </div>
</div>
@endsection
