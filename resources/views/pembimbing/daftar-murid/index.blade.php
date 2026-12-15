@extends('layouts.pembimbing')
@section('title', 'Daftar Murid Pembimbing - SIPRAK')
@section('content')
@php
    $rombels = $rombels ?? collect();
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
    $hasActiveFilter = request()->filled('search') || request()->filled('status') || request()->filled('rombel_id');
@endphp

<div x-data="{ open: false, student: null }" @keydown.escape.window="open = false">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-400" aria-label="Breadcrumb">
                <span>Guru Pembimbing</span>
                <span aria-hidden="true">›</span>
                <span class="font-semibold text-[#1d516b]">Siswa Bimbingan Antar-Kelas</span>
            </nav>
            <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-slate-900 mt-1.5">Daftar Murid</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Kelola dan pantau seluruh siswa binaan PKL lintas kelas &amp; jurusan yang ditugaskan kepada Anda.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="inline-flex items-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0" aria-hidden="true"></span>
                <div class="flex items-baseline text-slate-900 tabular-nums">
                    <span class="text-xs font-medium text-slate-500">Total Bimbingan:</span>
                    <b class="ml-2 text-2xl">{{ $totalStudents ?? $students->total() }}</b>
                    <span class="ml-1.5 text-xs font-bold text-slate-700">Siswa</span>
                </div>
            </div>

            <a href="{{ route('pembimbing.murid.export', request()->query()) }}"
               class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-3 text-xs font-bold text-slate-700 shadow-xs transition">
                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                <span>Export Rekap</span>
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('pembimbing.murid.index') }}" class="bg-white border border-slate-200 rounded-2xl p-3.5 mb-5 flex flex-col lg:flex-row gap-3 items-stretch lg:items-center shadow-xs">
        @if(request()->filled('per_page'))
            <input type="hidden" name="per_page" value="{{ $perPage }}">
        @endif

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
                <label for="filter-status" class="text-xs font-medium text-slate-500">Status:</label>
                <select id="filter-status"
                        name="status"
                        onchange="this.form.submit()"
                        class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 outline-none focus:border-[#1d516b] focus:ring-2 focus:ring-[#1d516b]/15">
                    <option value="">Semua Status</option>
                    <option value="aktif" @selected(request('status') === 'aktif')>Aktif Magang</option>
                    <option value="selesai" @selected(request('status') === 'selesai')>Selesai PKL</option>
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
                <a href="{{ route('pembimbing.murid.index', request()->filled('per_page') ? ['per_page' => $perPage] : []) }}"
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
                        <th class="py-3.5 px-4">Kehadiran</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($students as $index => $student)
                        @php
                            $kelasNama = $student->rombel?->nama_kode ?? $student->rombel?->nama_rombel ?? '-';
                            $industriNama = $student->pengajuanPkl?->industri?->nama ?? 'Belum ada penempatan';
                            $bidangUsaha = $student->pengajuanPkl?->industri?->bidang_usaha ?? 'Praktik Kerja Lapangan';
                            $stat = $attendanceStats[$student->id] ?? ['total' => 0, 'hadir' => 0, 'pct' => 0];
                            $isFinished = ($student->status_pkl === 'Selesai')
                                || ($student->pengajuanPkl?->tanggal_selesai && $student->pengajuanPkl->tanggal_selesai->isPast());
                            $barColor = $isFinished
                                ? 'bg-blue-600'
                                : ($stat['total'] === 0 ? 'bg-slate-300' : ($stat['pct'] >= 90 ? 'bg-emerald-500' : 'bg-amber-500'));
                            $pctTextClass = $stat['total'] > 0 && $stat['pct'] < 90 && !$isFinished ? 'text-amber-700' : 'text-slate-900';
                            $avatarClass = $avatarThemes[$index % count($avatarThemes)];
                            $classBadgeClass = $classThemes[((int) ($student->rombel_id ?? $index)) % count($classThemes)];
                            $mulaiStr = $student->pengajuanPkl?->tanggal_mulai?->locale('id')->translatedFormat('d M Y') ?? '-';
                            $selesaiStr = $student->pengajuanPkl?->tanggal_selesai?->locale('id')->translatedFormat('d M Y') ?? '-';
                            $hadirLabel = $stat['total'] > 0 ? "{$stat['pct']}% ({$stat['hadir']} / {$stat['total']} hari)" : 'Belum ada data absensi';
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-5 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <span class="w-10 h-10 rounded-full {{ $avatarClass }} font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ $student->initials }}
                                    </span>
                                    <div>
                                        <p class="font-bold text-slate-900 text-[13px]">{{ $student->nama }}</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">NISN: {{ $student->nisn ?? '-' }}</p>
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

                            <td class="py-4 px-4 min-w-[165px]">
                                <div class="flex items-center justify-between gap-3 text-[11px]">
                                    <strong class="font-extrabold tabular-nums {{ $pctTextClass }}">{{ $stat['pct'] }}%</strong>
                                    <span class="text-slate-400 tabular-nums">{{ $stat['hadir'] }} / {{ $stat['total'] }} hari</span>
                                </div>
                                <div class="mt-1.5 h-1.5 w-full rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full {{ $barColor }}" style="width: {{ min(100, max(0, $stat['pct'])) }}%"></div>
                                </div>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                @if($isFinished)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-sky-200 bg-sky-50 px-3 py-1 text-[11px] font-bold text-blue-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600" aria-hidden="true"></span>
                                        <span>Selesai PKL</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-bold text-emerald-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                                        <span>Aktif Magang</span>
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                @if($isFinished)
                                    <a href="{{ route('pembimbing.nilai.index', ['siswa_id' => $student->id]) }}"
                                       class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-sky-50/70 hover:bg-sky-100 px-3.5 py-2 text-xs font-bold text-[#1d516b] transition">
                                        Lihat Nilai
                                    </a>
                                @else
                                    <button type="button"
                                            @click="student={{ Js::from([
                                                'id' => $student->id,
                                                'nama' => $student->nama,
                                                'nisn' => $student->nisn ?? '-',
                                                'nis' => $student->nis ?? '-',
                                                'kelas' => $kelasNama,
                                                'industri' => $industriNama,
                                                'bidang' => $bidangUsaha,
                                                'pembimbing' => $student->penugasanPembimbing?->pembimbing?->nama ?? '-',
                                                'hadir' => $hadirLabel,
                                                'periode' => $mulaiStr . ' – ' . $selesaiStr,
                                            ]) }}; open=true"
                                            class="inline-flex items-center justify-center gap-1 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-700 transition">
                                        <span>Detail</span>
                                        <span aria-hidden="true">→</span>
                                    </button>
                                @endif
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
            $current = $students->currentPage();
            $last = max(1, $students->lastPage());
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
             data-slide-prev="{{ $students->previousPageUrl() ?? '' }}"
             data-slide-next="{{ $students->nextPageUrl() ?? '' }}">
            <div class="flex flex-wrap items-center gap-2.5">
                <span>
                    Menampilkan <strong class="text-slate-800">{{ $students->firstItem() ?? 0 }}–{{ $students->lastItem() ?? 0 }}</strong> dari <strong class="text-slate-800">{{ $students->total() }}</strong> siswa bimbingan
                </span>
                <span class="px-2.5 py-0.5 rounded-full bg-slate-50 border border-slate-200 text-[11px] font-bold text-slate-600">
                    Slide {{ $current }} / {{ $last }}
                </span>
            </div>

            <nav aria-label="Navigasi daftar murid" class="flex items-center gap-1.5 self-end sm:self-auto">
                @if($students->onFirstPage())
                    <span class="px-3 py-1.5 text-xs font-semibold text-slate-400 bg-white border border-slate-200 rounded-lg cursor-not-allowed">← Sebelumnya</span>
                @else
                    <a href="{{ $students->previousPageUrl() }}" class="px-3 py-1.5 text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg transition">← Sebelumnya</a>
                @endif

                @if($current === 1)
                    <span class="w-8 h-8 flex items-center justify-center text-xs font-bold text-white bg-[#0f2942] rounded-lg" aria-current="page">1</span>
                @else
                    <a href="{{ $students->url(1) }}" class="w-8 h-8 flex items-center justify-center text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg transition">1</a>
                @endif

                @if($windowStart > 2)
                    <span class="px-1 text-slate-400">...</span>
                @endif

                @for($page = $windowStart; $page <= $windowEnd; $page++)
                    @if($page === $current)
                        <span class="w-8 h-8 flex items-center justify-center text-xs font-bold text-white bg-[#0f2942] rounded-lg" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $students->url($page) }}" class="w-8 h-8 flex items-center justify-center text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg transition">{{ $page }}</a>
                    @endif
                @endfor

                @if($windowEnd < $last - 1)
                    <span class="px-1 text-slate-400">...</span>
                @endif

                @if($last > 1)
                    @if($current === $last)
                        <span class="w-8 h-8 flex items-center justify-center text-xs font-bold text-white bg-[#0f2942] rounded-lg" aria-current="page">{{ $last }}</span>
                    @else
                        <a href="{{ $students->url($last) }}" class="w-8 h-8 flex items-center justify-center text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg transition">{{ $last }}</a>
                    @endif
                @endif

                @if($students->hasMorePages())
                    <a href="{{ $students->nextPageUrl() }}" class="px-3 py-1.5 text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg transition">Selanjutnya →</a>
                @else
                    <span class="px-3 py-1.5 text-xs font-semibold text-slate-400 bg-white border border-slate-200 rounded-lg cursor-not-allowed">Selanjutnya →</span>
                @endif
            </nav>
        </div>
    </div>

    <div x-show="open" x-cloak class="fixed inset-0 bg-slate-900/50 flex items-center justify-center p-4 z-50">
        <div @click.away="open=false" class="bg-white rounded-3xl w-full max-w-xl p-8 shadow-2xl">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-extrabold text-slate-900">Detail Siswa PKL</h2>
                <button type="button" @click="open=false" aria-label="Tutup detail" class="text-2xl text-slate-400 hover:text-slate-700">×</button>
            </div>
            <div class="flex items-center gap-4 mt-6">
                <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center font-bold text-lg text-slate-700" x-text="student?.nama?.split(' ').map(x=>x[0]).slice(0,2).join('')"></div>
                <div>
                    <h3 class="font-extrabold text-lg text-slate-900" x-text="student?.nama"></h3>
                    <p class="text-sm text-slate-500">NISN: <span x-text="student?.nisn"></span> · NIS: <span x-text="student?.nis"></span> · <span x-text="student?.kelas"></span></p>
                </div>
            </div>
            <div class="mt-6 rounded-2xl bg-slate-50 border border-slate-200 p-5 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><span class="text-slate-500">Mitra Industri:</span><b class="text-right text-slate-900" x-text="student?.industri"></b></div>
                <div class="flex justify-between gap-4"><span class="text-slate-500">Bidang:</span><b class="text-right text-[#1d516b]" x-text="student?.bidang"></b></div>
                <div class="flex justify-between gap-4"><span class="text-slate-500">Guru Pembimbing:</span><b class="text-right text-slate-900" x-text="student?.pembimbing"></b></div>
                <div class="flex justify-between gap-4"><span class="text-slate-500">Kehadiran:</span><b class="text-right text-emerald-600" x-text="student?.hadir"></b></div>
                <div class="flex justify-between gap-4"><span class="text-slate-500">Periode Magang:</span><b class="text-right text-slate-900" x-text="student?.periode"></b></div>
            </div>
            <div class="flex flex-wrap justify-between items-center gap-3 mt-6">
                <div class="flex items-center gap-2">
                    <a :href="'{{ route('pembimbing.jurnal.index') }}?siswa_id=' + (student?.id ?? '')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50">Lihat Jurnal</a>
                    <a :href="'{{ route('pembimbing.absensi.index') }}?siswa_id=' + (student?.id ?? '')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50">Lihat Absensi</a>
                </div>
                <button type="button" @click="open=false" class="px-6 py-2.5 rounded-xl bg-[#0f2942] text-white text-xs font-bold hover:bg-slate-800">Tutup</button>
            </div>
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
@endsection
