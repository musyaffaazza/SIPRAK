@extends('layouts.pembimbing')
@section('title', 'Jurnal Murid - SIPRAK')
@section('content')
@if(!$student)
@php
    $rombels = $rombels ?? collect();
    $journalStats = $journalStats ?? [];
    $attendanceStats = $attendanceStats ?? [];
    $avatarThemes = [
        'bg-sky-100 text-sky-700',
        'bg-pink-100 text-pink-700',
        'bg-amber-100 text-amber-700',
        'bg-rose-100 text-rose-700',
        'bg-teal-100 text-teal-700',
        'bg-indigo-100 text-indigo-700',
    ];
    $classThemes = [
        'border-sky-200 bg-sky-50/70 text-[#1d516b]',
        'border-indigo-200 bg-indigo-50/70 text-indigo-700',
        'border-amber-200 bg-amber-50/70 text-amber-800',
        'border-emerald-200 bg-emerald-50/70 text-emerald-700',
        'border-violet-200 bg-violet-50/70 text-violet-700',
    ];
    $hasActiveFilter = request()->filled('search') || request()->filled('status_jurnal') || request()->filled('rombel_id');
@endphp

<div>
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-400" aria-label="Breadcrumb">
                <span>Guru Pembimbing</span>
                <span aria-hidden="true">›</span>
                <span class="font-semibold text-[#1d516b]">Pilih Murid untuk Review Jurnal</span>
            </nav>
            <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-slate-900 mt-1.5">Jurnal Murid</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Pilih siswa binaan PKL untuk membaca logbook harian, melihat dokumentasi, dan memberikan catatan pembimbing.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="inline-flex items-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0" aria-hidden="true"></span>
                <div class="flex items-baseline text-slate-900 tabular-nums">
                    <span class="text-xs font-medium text-slate-500">Total Bimbingan:</span>
                    <b class="ml-2 text-2xl">{{ $totalStudents ?? $studentDirectory->total() }}</b>
                    <span class="ml-1.5 text-xs font-bold text-slate-700">Siswa</span>
                </div>
            </div>

            <div class="inline-flex items-center gap-2.5 rounded-2xl border {{ ($totalPendingJournals ?? 0) > 0 ? 'border-amber-200 bg-amber-50/70' : 'border-slate-200 bg-white' }} px-4 py-3 shadow-xs">
                <span class="w-2 h-2 rounded-full {{ ($totalPendingJournals ?? 0) > 0 ? 'bg-amber-500' : 'bg-slate-300' }} shrink-0" aria-hidden="true"></span>
                <div class="flex items-baseline text-slate-900 tabular-nums">
                    <span class="text-xs font-medium {{ ($totalPendingJournals ?? 0) > 0 ? 'text-amber-800' : 'text-slate-500' }}">Menunggu Review:</span>
                    <b class="ml-2 text-xl {{ ($totalPendingJournals ?? 0) > 0 ? 'text-amber-800' : 'text-slate-900' }}">{{ $totalPendingJournals ?? 0 }}</b>
                    <span class="ml-1 text-xs font-bold {{ ($totalPendingJournals ?? 0) > 0 ? 'text-amber-800' : 'text-slate-600' }}">Jurnal</span>
                </div>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('pembimbing.jurnal.index') }}" class="bg-white border border-slate-200 rounded-2xl p-3.5 mb-5 flex flex-col lg:flex-row gap-3 items-stretch lg:items-center shadow-xs">
        <div class="relative flex-1">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m2.1-5.4a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"/>
            </svg>
            <input
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama murid, NISN, kelas, atau nama industri..."
                class="w-full pl-10 pr-4 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 outline-none focus:bg-white focus:border-[#1d516b] focus:ring-2 focus:ring-[#1d516b]/15 transition"
            >
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <div class="flex items-center gap-2">
                <label for="filter-status-jurnal" class="text-xs font-medium text-slate-500">Jurnal:</label>
                <select id="filter-status-jurnal"
                        name="status_jurnal"
                        onchange="this.form.submit()"
                        class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 outline-none focus:border-[#1d516b] focus:ring-2 focus:ring-[#1d516b]/15">
                    <option value="">Semua Status Jurnal</option>
                    <option value="perlu_tinjau" @selected(request('status_jurnal') === 'perlu_tinjau')>Ada Menunggu Review</option>
                    <option value="sudah_ditinjau" @selected(request('status_jurnal') === 'sudah_ditinjau')>Semua Sudah Ditinjau</option>
                </select>
            </div>

            <select aria-label="Filter kelas"
                    name="rombel_id"
                    onchange="this.form.submit()"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 outline-none focus:border-[#1d516b] focus:ring-2 focus:ring-[#1d516b]/15">
                <option value="">Semua Kelas</option>
                @foreach($rombels as $rombel)
                    <option value="{{ $rombel->id }}" @selected((int) request('rombel_id') === (int) $rombel->id)>
                        {{ $rombel->nama_kode ?? $rombel->nama_rombel }}
                    </option>
                @endforeach
            </select>

            @if($hasActiveFilter)
                <a href="{{ route('pembimbing.jurnal.index') }}"
                   class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-5">Nama</th>
                        <th class="py-3.5 px-4">Kelas</th>
                        <th class="py-3.5 px-4">Industri</th>
                        <th class="py-3.5 px-4">Progres Jurnal</th>
                        <th class="py-3.5 px-4">Status Review</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($studentDirectory as $index => $item)
                        @php
                            $kelasNama = $item->rombel?->nama_kode ?? $item->rombel?->nama_rombel ?? '-';
                            $industriNama = $item->pengajuanPkl?->industri?->nama ?? 'Belum ada penempatan';
                            $bidangUsaha = $item->pengajuanPkl?->industri?->bidang_usaha ?? 'Praktik Kerja Lapangan';
                            $jStat = $journalStats[$item->id] ?? ['total' => 0, 'pending' => 0, 'disetujui' => 0, 'ditolak' => 0];
                            $reviewedCount = $jStat['disetujui'] + $jStat['ditolak'];
                            $reviewPct = $jStat['total'] > 0 ? (int) round(($reviewedCount / $jStat['total']) * 100) : 0;
                            $avatarClass = $avatarThemes[$index % count($avatarThemes)];
                            $classBadgeClass = $classThemes[((int) ($item->rombel_id ?? $index)) % count($classThemes)];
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
                                <span class="inline-flex items-center rounded-lg border px-2.5 py-1 text-[11px] font-bold {{ $classBadgeClass }}">
                                    {{ $kelasNama }}
                                </span>
                            </td>

                            <td class="py-4 px-4">
                                <p class="font-bold text-slate-900 text-[13px]">{{ $industriNama }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $bidangUsaha }}</p>
                            </td>

                            <td class="py-4 px-4 min-w-[175px]">
                                <div class="flex items-center justify-between gap-3 text-[11px]">
                                    <strong class="font-extrabold tabular-nums text-slate-900">{{ $jStat['total'] }} Entri</strong>
                                    <span class="text-slate-400 tabular-nums">{{ $reviewedCount }} / {{ $jStat['total'] }} ditinjau</span>
                                </div>
                                <div class="mt-1.5 h-1.5 w-full rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full {{ $jStat['total'] === 0 ? 'bg-slate-300' : ($jStat['pending'] > 0 ? 'bg-amber-500' : 'bg-emerald-500') }}" style="width: {{ min(100, max(0, $reviewPct)) }}%"></div>
                                </div>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                @if($jStat['total'] === 0)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-100 px-3 py-1 text-[11px] font-semibold text-slate-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400" aria-hidden="true"></span>
                                        <span>Belum Ada Jurnal</span>
                                    </span>
                                @elseif($jStat['pending'] > 0)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-[11px] font-bold text-amber-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500" aria-hidden="true"></span>
                                        <span>{{ $jStat['pending'] }} Menunggu Review</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-bold text-emerald-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                                        <span>Semua Ditinjau</span>
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <a href="{{ route('pembimbing.jurnal.index', ['siswa_id' => $item->id]) }}"
                                   class="inline-flex items-center justify-center gap-1 rounded-xl border border-slate-200 bg-white hover:bg-[#0f2942] hover:text-white hover:border-[#0f2942] px-3.5 py-2 text-xs font-bold text-slate-700 transition">
                                    <span>Buka Jurnal</span>
                                    <span aria-hidden="true">→</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-6 text-center text-slate-500">
                                {{ $hasActiveFilter ? 'Tidak ada murid yang cocok dengan pencarian atau filter.' : 'Belum ada murid bimbingan.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @php
            $current = $studentDirectory->currentPage();
            $last = max(1, $studentDirectory->lastPage());
            $windowStart = max(2, $current - 1);
            $windowEnd = min($last - 1, $current + 1);
            if ($windowStart === 3) {
                $windowStart = 2;
            }
            if ($windowEnd === $last - 2) {
                $windowEnd = $last - 1;
            }
        @endphp

        <div class="px-5 py-3.5 bg-white border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-slate-500"
             data-slide-pagination
             data-slide-prev="{{ $studentDirectory->previousPageUrl() ?? '' }}"
             data-slide-next="{{ $studentDirectory->nextPageUrl() ?? '' }}">
            <div class="flex flex-wrap items-center gap-2.5">
                <span>
                    Menampilkan <strong class="text-slate-800">{{ $studentDirectory->firstItem() ?? 0 }}–{{ $studentDirectory->lastItem() ?? 0 }}</strong> dari <strong class="text-slate-800">{{ $studentDirectory->total() }}</strong> siswa bimbingan
                </span>
                <span class="px-2.5 py-0.5 rounded-full bg-slate-50 border border-slate-200 text-[11px] font-bold text-slate-600">
                    Slide {{ $current }} / {{ $last }}
                </span>
            </div>

            <nav aria-label="Navigasi daftar jurnal murid" class="flex items-center gap-1.5 self-end sm:self-auto">
                @if($studentDirectory->onFirstPage())
                    <span class="w-8 h-8 flex items-center justify-center text-slate-400 bg-white border border-slate-200 rounded-lg cursor-not-allowed" aria-disabled="true" aria-label="Sebelumnya"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></span>
                @else
                    <a href="{{ $studentDirectory->previousPageUrl() }}" aria-label="Sebelumnya" title="Sebelumnya" class="w-8 h-8 flex items-center justify-center text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></a>
                @endif

                @if($current === 1)
                    <span class="w-8 h-8 flex items-center justify-center text-xs font-bold text-white bg-[#0f2942] rounded-lg" aria-current="page">1</span>
                @else
                    <a href="{{ $studentDirectory->url(1) }}" class="w-8 h-8 flex items-center justify-center text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg transition">1</a>
                @endif

                @if($windowStart > 2)
                    <span class="px-1 text-slate-400">...</span>
                @endif

                @for($page = $windowStart; $page <= $windowEnd; $page++)
                    @if($page === $current)
                        <span class="w-8 h-8 flex items-center justify-center text-xs font-bold text-white bg-[#0f2942] rounded-lg" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $studentDirectory->url($page) }}" class="w-8 h-8 flex items-center justify-center text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg transition">{{ $page }}</a>
                    @endif
                @endfor

                @if($windowEnd < $last - 1)
                    <span class="px-1 text-slate-400">...</span>
                @endif

                @if($last > 1)
                    @if($current === $last)
                        <span class="w-8 h-8 flex items-center justify-center text-xs font-bold text-white bg-[#0f2942] rounded-lg" aria-current="page">{{ $last }}</span>
                    @else
                        <a href="{{ $studentDirectory->url($last) }}" class="w-8 h-8 flex items-center justify-center text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg transition">{{ $last }}</a>
                    @endif
                @endif

                @if($studentDirectory->hasMorePages())
                    <a href="{{ $studentDirectory->nextPageUrl() }}" aria-label="Selanjutnya" title="Selanjutnya" class="w-8 h-8 flex items-center justify-center text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></a>
                @else
                    <span class="w-8 h-8 flex items-center justify-center text-slate-400 bg-white border border-slate-200 rounded-lg cursor-not-allowed" aria-disabled="true" aria-label="Selanjutnya"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></span>
                @endif
            </nav>
        </div>
    </div>
</div>

<script>
document.addEventListener('keydown', function (e) {
    if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return;
    if (e.target.closest('input, textarea, select, [contenteditable="true"]')) return;
    if (document.querySelector('.fixed.inset-0:not(.hidden):not([style*="display: none"])')) return;
    const nav = document.querySelector('[data-slide-pagination]');
    if (!nav) return;
    const target = e.key === 'ArrowLeft' ? nav.dataset.slidePrev : nav.dataset.slideNext;
    if (target) window.location.href = target;
});
</script>
@else
@php
    $industri = $student?->pengajuanPkl?->industri;
    $kelasNama = $student?->rombel?->nama_kode ?? $student?->rombel?->nama_rombel ?? '-';
    $isFinished = $student && (($student->status_pkl === 'Selesai')
        || ($student->pengajuanPkl?->tanggal_selesai && $student->pengajuanPkl->tanggal_selesai->isPast()));
    $attendancePct = $attendanceStats['pct'] ?? 0;
    $totalEntries = $items->count();
    $guruNama = ($guru ?? auth()->user()?->guru)?->nama ?? 'Guru Pembimbing';
    $activeCarbon = $active ? \Carbon\Carbon::parse($active->tanggal)->locale('id') : null;
    $jamKerja = ($activeAbsensi && $activeAbsensi->jam_masuk)
        ? substr($activeAbsensi->jam_masuk, 0, 5) . ($activeAbsensi->jam_keluar ? ' – ' . substr($activeAbsensi->jam_keluar, 0, 5) : '') . ' WIB'
        : null;
@endphp

<div class="space-y-5" x-data="{ showPicker: false, lightboxOpen: false }">
    {{-- Top Breadcrumb & Back --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-400" aria-label="Breadcrumb">
            <span>Guru Pembimbing</span>
            <span aria-hidden="true">›</span>
            <a href="{{ route('pembimbing.jurnal.index') }}" class="hover:text-slate-700 transition">Jurnal Murid</a>
            @if($student)
                <span aria-hidden="true">›</span>
                <span class="font-bold text-slate-800">{{ $student->nama }}</span>
            @endif
        </nav>

        <div class="flex items-center gap-2">
            @if($students->count() > 1)
                <button type="button"
                        @click="showPicker = !showPicker"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-700 shadow-xs transition">
                    <span>Ganti Siswa</span>
                </button>
            @endif
            <a href="{{ route('pembimbing.jurnal.index') }}"
               class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-700 shadow-xs transition">
                <span aria-hidden="true">←</span>
                <span>Kembali ke Daftar Jurnal Murid</span>
            </a>
        </div>
    </div>

    <div x-show="showPicker" x-cloak x-transition>
        <x-pembimbing.student-picker :students="$students" :student="$student" />
    </div>

    {{-- Student Summary Card --}}
    @if($student)
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="flex items-start sm:items-center gap-4">
            <span class="w-12 h-12 rounded-full bg-sky-100 text-[#1d516b] font-extrabold text-sm flex items-center justify-center shrink-0">
                {{ $student->initials }}
            </span>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900">Jurnal — {{ $student->nama }}</h1>
                    @if($isFinished)
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-sky-200 bg-sky-50 px-2.5 py-0.5 text-[11px] font-bold text-blue-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600" aria-hidden="true"></span>
                            <span>Selesai PKL</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                            <span>Aktif Magang</span>
                        </span>
                    @endif
                    <span class="inline-flex items-center rounded-lg border border-indigo-200 bg-indigo-50/70 px-2.5 py-0.5 text-[11px] font-bold text-indigo-700">
                        {{ $kelasNama }}
                    </span>
                </div>
                <p class="mt-1 text-xs text-slate-500">
                    NISN: <strong class="font-semibold text-slate-700">{{ $student->nisn ?? '-' }}</strong>
                    <span class="mx-1.5 text-slate-300">·</span>
                    Industri: <strong class="font-semibold text-slate-700">{{ $industri?->nama ?? 'Belum ada penempatan' }}</strong>
                    @if($industri?->bidang_usaha)
                        <span class="mx-1.5 text-slate-300">·</span>
                        <span>Divisi: {{ $industri->bidang_usaha }}</span>
                    @endif
                </p>
            </div>
        </div>

        <div class="flex items-center gap-6 lg:border-l lg:border-slate-200 lg:pl-6 shrink-0">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Logbook Diisi</p>
                <p class="mt-0.5 text-xl font-extrabold text-slate-900 tabular-nums">
                    {{ $totalEntries }} <span class="text-xs font-medium text-slate-400">Entri</span>
                </p>
            </div>
            <div class="border-l border-slate-200 pl-6">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Kehadiran</p>
                <p class="mt-0.5 text-xl font-extrabold tabular-nums {{ $attendancePct >= 90 ? 'text-emerald-600' : 'text-amber-600' }}">
                    {{ $attendancePct }}%
                </p>
            </div>
        </div>
    </section>
    @endif

    @if($items->isNotEmpty() && $active)
    {{-- Date Picker Strip --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5 shadow-xs space-y-3.5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-xs">
                <svg class="w-4 h-4 text-slate-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="font-bold text-slate-800">Pilih Tanggal Jurnal Harian</span>
                <span class="text-slate-400">(Bulan {{ $activeCarbon->translatedFormat('F Y') }})</span>
            </div>

            <div class="flex items-center gap-2">
                <label for="jump-jurnal-date" class="text-xs text-slate-500 shrink-0">Lompat ke tanggal:</label>
                <select id="jump-jurnal-date"
                        onchange="if (this.value) window.location.href = this.value"
                        class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 outline-none focus:border-[#0f2942] focus:ring-2 focus:ring-[#0f2942]/15">
                    @foreach($items as $idx => $entry)
                        @php
                            $hariKe = $totalEntries - $idx;
                            $entryCarbon = \Carbon\Carbon::parse($entry->tanggal)->locale('id');
                            $entryUrl = route('pembimbing.jurnal.index', ['siswa_id' => $student->id, 'jurnal_id' => $entry->id, 'tanggal' => $entry->tanggal]);
                        @endphp
                        <option value="{{ $entryUrl }}" @selected((int) $entry->id === (int) $active->id)>
                            {{ $entryCarbon->translatedFormat('D, d M Y') }} (Entri ke-{{ $hariKe }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex items-center gap-2.5 overflow-x-auto pb-1">
            @foreach($items as $idx => $entry)
                @php
                    $hariKe = $totalEntries - $idx;
                    $entryCarbon = \Carbon\Carbon::parse($entry->tanggal)->locale('id');
                    $isCurrent = (int) $entry->id === (int) $active->id;
                    $entryUrl = route('pembimbing.jurnal.index', ['siswa_id' => $student->id, 'jurnal_id' => $entry->id, 'tanggal' => $entry->tanggal]);
                    $dotColor = match ($entry->status) {
                        'disetujui' => 'bg-emerald-500',
                        'ditolak' => 'bg-rose-500',
                        default => 'bg-amber-500',
                    };
                @endphp
                <a href="{{ $entryUrl }}"
                   class="inline-flex items-center gap-2 rounded-xl border px-3.5 py-2 text-xs font-bold whitespace-nowrap shrink-0 transition {{ $isCurrent ? 'bg-[#0f2942] border-[#0f2942] text-white shadow-xs' : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }}" aria-hidden="true"></span>
                    <span>{{ $entryCarbon->translatedFormat('d M Y') }}</span>
                    <span class="rounded px-1.5 py-0.5 text-[10px] font-semibold {{ $isCurrent ? 'bg-white/15 text-slate-100' : 'bg-slate-100 text-slate-500' }}">
                        Entri ke-{{ $hariKe }}
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    @php
        $catatanPembimbing = $active->catatan_pembimbing ?? $active->solusi ?? null;
        $isReviewed = in_array($active->status, ['disetujui', 'ditolak'], true);
        $isEditing = request()->boolean('edit');
        $statusBadgeLabel = match ($active->status) {
            'disetujui' => 'Terverifikasi Pembimbing',
            'ditolak' => 'Perlu Perbaikan',
            'draft' => 'Draf Siswa',
            default => 'Menunggu Catatan Pembimbing',
        };
        $statusBadgeClass = match ($active->status) {
            'disetujui' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
            'ditolak' => 'border-rose-200 bg-rose-50 text-rose-700',
            default => 'border-amber-200 bg-amber-50 text-amber-800',
        };
        $statusDotClass = match ($active->status) {
            'disetujui' => 'bg-emerald-500',
            'ditolak' => 'bg-rose-500',
            default => 'bg-amber-500',
        };
        $reviewerName = $active->reviewer_nama ?? $guruNama;
        $reviewerInitials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $reviewerName) ?: 'GP', 0, 2));
        $ditinjauFormatted = !empty($active->ditinjau_pada)
            ? \Carbon\Carbon::parse($active->ditinjau_pada, 'UTC')->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y · H:i') . ' WIB'
            : null;
    @endphp

    {{-- Main Journal Detail Card --}}
    <article class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-xs space-y-6">
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                    <span class="inline-flex items-center rounded-md border border-sky-200 bg-sky-50 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-[#1d516b]">
                        Laporan Jurnal Harian
                    </span>
                    <span aria-hidden="true">•</span>
                    <span>{{ $activeCarbon->translatedFormat('l, d F Y') }}</span>
                    @if($jamKerja)
                        <span aria-hidden="true">•</span>
                        <span class="font-mono text-[11px] text-slate-500">{{ $jamKerja }}</span>
                    @endif
                </div>
                <h2 class="mt-2.5 text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900 leading-snug">
                    {{ $active->kegiatan }}
                </h2>
            </div>

            <div class="shrink-0 md:text-right">
                <p class="text-[11px] font-medium text-slate-400">Status Verifikasi</p>
                <span class="mt-1 inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-bold {{ $statusBadgeClass }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $statusDotClass }}" aria-hidden="true"></span>
                    <span>{{ $statusBadgeLabel }}</span>
                </span>
            </div>
        </div>

        {{-- 3 Context Meta Boxes --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 px-4 py-3">
                <p class="text-[11px] font-medium text-slate-400">Mitra Industri / Unit</p>
                <p class="mt-0.5 text-xs font-extrabold text-slate-900">{{ $industri?->nama ?? '-' }}</p>
            </div>
            <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 px-4 py-3">
                <p class="text-[11px] font-medium text-slate-400">Pembimbing Lapangan (Industri)</p>
                <p class="mt-0.5 text-xs font-extrabold text-slate-900">{{ $industri?->pembimbing_nama ?? $industri?->kontak_nama ?? '-' }}</p>
            </div>
            <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 px-4 py-3">
                <p class="text-[11px] font-medium text-slate-400">Kategori Kompetensi Kejuruan</p>
                <p class="mt-0.5 text-xs font-extrabold text-slate-900">{{ $student?->jurusan?->nama ?? ($industri?->bidang_usaha ?? '-') }}</p>
            </div>
        </div>

        {{-- Rincian Aktivitas --}}
        <section>
            <h3 class="flex items-center gap-2 text-xs font-extrabold text-slate-900">
                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Rincian Aktivitas &amp; Capaian Pembelajaran Siswa</span>
            </h3>
            <div class="mt-3 rounded-xl border border-slate-200/80 bg-slate-50/50 p-4 sm:p-5 text-xs sm:text-[13px] text-slate-700 leading-relaxed space-y-3">
                <div class="whitespace-pre-line">{{ $active->deskripsi ?? $active->kegiatan }}</div>

                @if(!empty($active->hasil))
                    <p class="pt-2 border-t border-slate-200/80"><strong class="text-slate-900">Hasil:</strong> {{ $active->hasil }}</p>
                @endif

                @if(!empty($active->kendala))
                    <p class="pt-2 border-t border-slate-200/80 italic text-slate-500">
                        Kendala yang dihadapi: {{ $active->kendala }}
                    </p>
                @endif
            </div>
        </section>

        {{-- Foto Dokumentasi --}}
        <section>
            <h3 class="flex items-center gap-2 text-xs font-extrabold text-slate-900">
                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Foto Dokumentasi Lapangan</span>
            </h3>

            @if(!empty($active->bukti_url))
                <div class="mt-3 rounded-xl border border-slate-200/80 bg-slate-50/50 p-4 flex flex-col sm:flex-row sm:items-center gap-4">
                    <button type="button"
                            @click="lightboxOpen = true"
                            class="relative group w-full sm:w-52 h-32 rounded-xl overflow-hidden bg-slate-900 shrink-0 text-left">
<img src="{{ route('files.jurnal', $active->uuid ?? $active->id) }}"
                             alt="Dokumentasi {{ $active->kegiatan }}"
                             class="w-full h-full object-cover opacity-90 group-hover:opacity-100 transition">
                        <span class="absolute bottom-2 left-2 inline-flex items-center gap-1 rounded-md bg-slate-900/75 px-2 py-1 text-[10px] font-semibold text-white">
                            Klik untuk memperbesar foto
                        </span>
                    </button>
                    <div class="min-w-0">
                        <p class="text-xs font-extrabold text-slate-900 truncate">{{ basename($active->bukti_url) }}</p>
                        <p class="mt-1 text-[11px] text-slate-500">
                            Diunggah pada jurnal tanggal {{ $activeCarbon->translatedFormat('d F Y') }}.
                        </p>
                        <a href="{{ route('files.jurnal', $active->uuid ?? $active->id) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="mt-2.5 inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700 hover:bg-emerald-100 transition">
                            ✓ Buka Foto Lampiran
                        </a>
                    </div>
                </div>
            @else
                <div class="mt-3 rounded-xl border border-dashed border-slate-200 bg-slate-50/40 px-4 py-4 text-xs text-slate-500">
                    Siswa tidak melampirkan foto dokumentasi pada entri jurnal ini.
                </div>
            @endif
        </section>

        {{-- Riwayat Komentar Pembimbing --}}
        @if($catatanPembimbing)
        <section>
            <h3 class="flex items-center gap-2 text-xs font-extrabold text-slate-900">
                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
                <span>Riwayat Komentar / Tanggapan Pembimbing</span>
            </h3>
            <div class="mt-3 rounded-xl border border-slate-200/80 bg-slate-50/60 p-4 flex items-start gap-3">
                <span class="w-9 h-9 rounded-full bg-[#1d516b] text-white font-bold text-xs flex items-center justify-center shrink-0">
                    {{ $reviewerInitials }}
                </span>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs font-extrabold text-slate-900">{{ $reviewerName }}</p>
                        @if($ditinjauFormatted)
                            <span class="text-[11px] text-slate-400">{{ $ditinjauFormatted }}</span>
                        @endif
                    </div>
                    <p class="mt-1.5 text-xs text-slate-600 italic whitespace-pre-line">“{{ $catatanPembimbing }}”</p>
                </div>
            </div>
        </section>
        @endif
    </article>

    {{-- Catatan untuk siswa Card --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-xs space-y-4"
             x-data="{
                 catatan: @js($catatanPembimbing ?? ''),
                 appendSaran(text) {
                     this.catatan = this.catatan ? (this.catatan.trim() + '\n' + text) : text;
                 }
             }">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
            <div>
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Catatan untuk siswa</h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Berikan catatan bimbingan, evaluasi teknis, atau feedback pembinaan untuk jurnal harian {{ $student->nama }}.
                </p>
            </div>
            <span class="text-[11px] text-slate-400 shrink-0">Ditinjau oleh: {{ $guruNama }}</span>
        </div>

        @if($isReviewed && ! $isEditing)
            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 text-xs text-slate-700 whitespace-pre-line">
                {{ $catatanPembimbing ?: 'Jurnal telah ditinjau tanpa catatan tambahan.' }}
            </div>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <a href="{{ request()->fullUrlWithQuery(['edit' => 1]) }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-[#0f2942] hover:bg-slate-800 px-4 py-2.5 text-xs font-bold text-white transition">
                    Edit Tinjauan
                </a>
                <span class="inline-flex items-center gap-1.5 text-[11px] text-slate-500">
                    <span class="w-2 h-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                    <span>Tersinkronisasi otomatis ke akun siswa {{ $student->nama }}</span>
                </span>
            </div>
        @else
            <form method="POST" action="{{ route('pembimbing.jurnal.review', $active->uuid ?? $active->id) }}" class="space-y-4">
                @csrf
                <textarea name="catatan"
                          rows="4"
                          x-model="catatan"
                          class="w-full rounded-xl border border-slate-200 bg-white p-4 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 outline-none focus:border-[#0f2942] focus:ring-2 focus:ring-[#0f2942]/15 transition"
                          placeholder="Tuliskan catatan arahan atau apresiasi untuk logbook harian siswa ini..."></textarea>

                <div class="flex flex-wrap items-center gap-2 text-[11px]">
                    <span class="text-slate-400 mr-1">Saran cepat:</span>
                    @foreach([
                        'Laporan logbook sangat detail & sesuai silabus',
                        'Tambahkan detail kendala teknis serta solusi yang diterapkan',
                        'Pertahankan ketelitian dan kerapian dokumentasi kerja',
                    ] as $saran)
                        <button type="button"
                                @click="appendSaran(@js($saran))"
                                class="rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 px-2.5 py-1 font-medium text-slate-600 transition">
                            + {{ $saran }}
                        </button>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <button type="submit"
                                name="status"
                                value="disetujui"
                                class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-5 py-2.5 text-xs sm:text-sm font-bold text-white shadow-sm transition">
                            <span aria-hidden="true">✓</span>
                            <span>Setujui &amp; Tandatangani Jurnal</span>
                        </button>

                        <button type="submit"
                                name="status"
                                value="ditolak"
                                class="inline-flex items-center gap-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 px-4 py-2.5 text-xs sm:text-sm font-bold text-rose-700 transition">
                            <span aria-hidden="true">×</span>
                            <span>Tolak Jurnal</span>
                        </button>

                        @if($isEditing)
                            <a href="{{ request()->fullUrlWithQuery(['edit' => null]) }}"
                               class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2.5 text-xs font-bold text-slate-600 transition">
                                Batal
                            </a>
                        @endif
                    </div>

                    <span class="inline-flex items-center gap-1.5 text-[11px] text-slate-500">
                        <span class="w-2 h-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                        <span>Tersinkronisasi otomatis ke akun siswa {{ $student->nama }}</span>
                    </span>
                </div>
            </form>
        @endif
    </section>

    @if(!empty($active->bukti_url))
    <div x-show="lightboxOpen"
         x-cloak
         @keydown.escape.window="lightboxOpen = false"
         @click="lightboxOpen = false"
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/80 p-4 backdrop-blur-xs">
        <div @click.stop class="relative max-w-3xl w-full rounded-2xl bg-white p-3 shadow-2xl">
            <button type="button"
                    @click="lightboxOpen = false"
                    aria-label="Tutup pratinjau foto"
                    class="absolute -top-3 -right-3 w-8 h-8 rounded-full bg-white text-slate-700 font-bold shadow-md hover:bg-slate-100">×</button>
            <img src="{{ route('files.jurnal', $active->uuid ?? $active->id) }}"
                 alt="Dokumentasi {{ $active->kegiatan }}"
                 class="w-full max-h-[80vh] object-contain rounded-xl bg-slate-100">
        </div>
    </div>
    @endif

    @else
    <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500">
        {{ $student ? 'Belum ada jurnal harian yang dikirim oleh ' . $student->nama . '.' : 'Belum ada siswa bimbingan yang ditugaskan kepada Anda.' }}
    </div>
    @endif
</div>
@endif
@endsection
