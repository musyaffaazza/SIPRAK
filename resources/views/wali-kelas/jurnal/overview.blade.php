@extends('layouts.wali-kelas')

@section('title', 'Jurnal Kegiatan Murid | SIPRAK')

@section('content')
<div class="space-y-6"
     x-data="{
         pdfLoading: false,
         openPdf(url) {
             const frame = this.$refs.pdfFrame;
             if (!frame) return;
             this.pdfLoading = true;
             frame.onload = () => {
                 this.pdfLoading = false;
                 if (frame.contentWindow) {
                     frame.contentWindow.focus();
                     frame.contentWindow.print();
                 }
             };
             // Force reload even when printing the same student twice
             const sep = url.includes('?') ? '&' : '?';
             frame.src = url + sep + '_t=' + Date.now();
         }
     }">
    <!-- Page Header -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-950">Jurnal Kegiatan Murid</h1>
            <p class="mt-1.5 text-sm text-slate-600">Pilih siswa kelas {{ $rombelAktifNama }} untuk memantau dan meninjau logbook harian PKL.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <x-ui.export-button :href="route('wali-kelas.jurnal.export')" size="md" />
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Total Siswa Binaan</div>
            <div class="mt-2.5 text-2xl font-extrabold text-slate-950">{{ $totalSiswa }} Siswa</div>
            <div class="mt-1 text-xs text-slate-500">Kelas {{ $rombelAktifNama }}</div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Menunggu Tinjauan</div>
            <div class="mt-2.5 text-2xl font-extrabold text-slate-950">{{ $totalMenungguTinjauan }} Jurnal</div>
            <div class="mt-1 text-xs text-slate-500">Butuh verifikasi</div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Rata-rata Pengisian</div>
            <div class="mt-2.5 text-2xl font-extrabold text-slate-950">{{ $rataRataPengisian }}%</div>
            <div class="mt-1 text-xs text-slate-500">Logbook terisi</div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-2xs">
        <form method="GET" action="{{ route('wali-kelas.jurnal.index') }}" class="flex flex-col lg:flex-row lg:items-center gap-3">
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

            <div class="w-full lg:w-56 shrink-0">
                <select name="status"
                        onchange="this.form.submit()"
                        aria-label="Filter status tinjauan jurnal"
                        class="w-full h-12 px-4 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition cursor-pointer">
                    <option value="semua" {{ $statusFilter === 'semua' ? 'selected' : '' }}>Semua ({{ $countSemua }})</option>
                    <option value="menunggu" {{ $statusFilter === 'menunggu' ? 'selected' : '' }}>Menunggu Tinjauan ({{ $countMenunggu }})</option>
                    <option value="terverifikasi" {{ $statusFilter === 'terverifikasi' ? 'selected' : '' }}>Terverifikasi ({{ $countTerverifikasi }})</option>
                </select>
            </div>

            <div class="w-full lg:w-52 shrink-0">
                <select name="sort"
                        onchange="this.form.submit()"
                        aria-label="Urutkan daftar jurnal"
                        class="w-full h-12 px-4 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition cursor-pointer">
                    <option value="">Urutkan: Default</option>
                    <option value="nama_asc" @selected(request('sort') === 'nama_asc')>Urutkan: A-Z</option>
                    <option value="nama_desc" @selected(request('sort') === 'nama_desc')>Urutkan: Z-A</option>
                </select>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('wali-kelas.jurnal.index') }}"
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

    <!-- Student Journal Table -->
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[960px] text-left">
                <thead>
                    <tr class="bg-slate-50/40 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-4 pl-6 pr-3 w-14">NO</th>
                        <th class="px-5 py-4">NAMA SISWA</th>
                        <th class="px-5 py-4">TEMPAT PKL &amp; DIVISI</th>
                        <th class="px-5 py-4">PROGRES LOGBOOK</th>
                        <th class="px-5 py-4">STATUS TINJAUAN</th>
                        <th class="px-5 py-4">JURNAL TERAKHIR</th>
                        <th class="px-6 py-4 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($paginatedRows as $index => $row)
                        @php
                            $number = str_pad((string) ($paginatedRows->firstItem() + $index), 2, '0', STR_PAD_LEFT);
                            $barColor = $row['progress_pct'] >= 75
                                ? 'bg-emerald-500'
                                : ($row['progress_pct'] >= 40 ? 'bg-sky-500' : 'bg-amber-500');
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-4 pl-6 pr-3 text-xs font-semibold text-slate-400 tabular-nums">{{ $number }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3.5">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-sky-50 border border-sky-200/70 text-xs font-bold text-[#1d516b]">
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
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-2 w-28 overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $row['progress_pct'] }}%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-slate-700 tabular-nums">{{ $row['total'] }}/{{ $row['target'] }}</span>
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
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('wali-kelas.jurnal.index', ['siswa_id' => $row['id']]) }}"
                                       class="inline-flex items-center justify-center rounded-xl bg-[#e5edff] px-3.5 py-2 text-xs font-bold text-slate-900 hover:bg-[#d9e6ff] transition">
                                        Lihat Jurnal
                                    </a>
                                    <button type="button"
                                            @click="openPdf('{{ route('wali-kelas.jurnal.pdf', ['siswa_id' => $row['id'], 'embed' => 1]) }}')"
                                            aria-label="Cetak PDF jurnal {{ $row['nama'] }}"
                                            class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 hover:text-slate-900 shadow-2xs transition cursor-pointer">
                                        <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <span>PDF</span>
                                    </button>
                                </div>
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
            wrapper-class="px-5 py-4 bg-white border-t border-slate-100"
        />
    </div>
    <!-- Hidden iframe to trigger native browser Print / Save as PDF directly -->
    <iframe x-ref="pdfFrame"
            title="Cetak PDF Jurnal Siswa"
            style="position: fixed; right: 0; bottom: 0; width: 0; height: 0; border: 0; visibility: hidden;"
            aria-hidden="true"></iframe>
</div>
@endsection
