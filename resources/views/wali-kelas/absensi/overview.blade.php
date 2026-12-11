@extends('layouts.wali-kelas')

@section('title', 'Rekap Absensi Siswa PKL | SIPRAK')

@section('content')
<div class="space-y-7">
    <div class="flex flex-col gap-5 xl:flex-row xl:items-end xl:justify-between">
        <div><h1 class="text-4xl font-extrabold tracking-tight text-slate-950">Rekap Absensi Siswa PKL</h1><p class="mt-2 text-lg text-slate-600">Daftar rekapitulasi kehadiran seluruh siswa binaan dan perwalian kelas {{ $rombelAktifNama }} semester berjalan.</p></div>
        <a href="{{ route('wali-kelas.murid.export') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0f2942] px-6 py-4 text-base font-bold text-white shadow-sm hover:bg-slate-800">↓ Unduh Rekap Seluruh Siswa</a>
    </div>

    <div class="grid gap-5 lg:grid-cols-2">
        <div class="rounded-2xl border border-sky-100 bg-white p-7 shadow-sm"><div class="text-base font-bold uppercase tracking-wide text-slate-600">Rata-rata Kehadiran</div><div class="mt-6 text-5xl font-extrabold text-slate-950">{{ $averageAttendance }}%</div></div>
        <div class="rounded-2xl border border-sky-100 bg-white p-7 shadow-sm"><div class="text-base font-bold uppercase tracking-wide text-slate-600">Total Siswa Binaan</div><div class="mt-6 text-5xl font-extrabold text-slate-950">{{ $paginatedRows->total() }} <span class="text-xl font-bold">Siswa</span></div></div>
    </div>

    <form method="GET" action="{{ route('wali-kelas.absensi.index') }}" class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
        <div class="relative max-w-xl"><svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m2.1-5.4a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z"/></svg><input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa atau NISN..." class="w-full rounded-xl border-0 bg-[#edf3ff] py-4 pl-12 pr-4 text-lg text-slate-800 outline-none focus:ring-2 focus:ring-sky-500/20"></div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
        <div class="overflow-x-auto"><table class="w-full min-w-[1180px] text-left">
            <thead class="bg-[#edf3ff] text-sm font-extrabold uppercase tracking-wide text-slate-600"><tr><th class="px-7 py-6">No.</th><th class="px-5 py-6">Data Siswa Binaan</th><th class="px-5 py-6">Tempat PKL & Divisi</th><th class="px-5 py-6 text-center">Hadir</th><th class="px-5 py-6 text-center">Izin / Sakit</th><th class="px-5 py-6 text-center">Alpa</th><th class="px-5 py-6">Persentase Kehadiran</th><th class="px-7 py-6 text-right">Aksi Guru</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($paginatedRows as $index => $row)
                @php $isLow = $row['persen'] < 85; $number = $paginatedRows->firstItem() + $index; @endphp
                <tr class="{{ $isLow ? 'bg-rose-50/30' : '' }} hover:bg-slate-50/70">
                    <td class="px-7 py-7 text-lg font-bold {{ $isLow ? 'text-rose-700' : 'text-slate-600' }}">{{ $number }}</td>
                    <td class="px-5 py-7"><div class="flex items-center gap-4"><div class="flex h-12 w-12 items-center justify-center rounded-full {{ $isLow ? 'bg-rose-100 text-rose-700' : 'bg-sky-100 text-sky-800' }} text-lg font-extrabold">{{ $row['initials'] }}</div><div><div class="text-lg font-extrabold {{ $isLow ? 'text-rose-700' : 'text-slate-950' }}">{{ $row['nama'] }}</div><div class="mt-1 font-mono text-sm text-slate-600">NISN: {{ $row['nisn'] }}</div></div></div></td>
                    <td class="px-5 py-7"><div class="text-lg font-extrabold text-slate-950">{{ $row['industri'] }}</div><div class="mt-1 text-base text-slate-600">{{ $row['bidang'] }}</div></td>
                    <td class="px-5 py-7 text-center"><strong class="text-2xl text-slate-950">{{ $row['hadir'] }}</strong><div class="text-sm text-slate-600">Hari</div></td>
                    <td class="px-5 py-7 text-center"><strong class="text-2xl text-sky-700">{{ $row['izin_sakit'] }}</strong><div class="text-sm text-slate-600">Hari</div></td>
                    <td class="px-5 py-7 text-center"><strong class="text-2xl {{ $row['alpa'] > 0 ? 'text-rose-700' : 'text-slate-700' }}">{{ $row['alpa'] }}</strong><div class="text-sm text-slate-600">Hari</div></td>
                    <td class="px-5 py-7"><div class="flex items-center gap-2 text-lg font-extrabold {{ $isLow ? 'text-rose-700' : 'text-slate-950' }}">{{ $row['persen'] }}% <span class="text-sm font-semibold {{ $isLow ? 'text-rose-700' : 'text-emerald-600' }}">{{ $isLow ? '< Batas 85%' : 'Disiplin Tinggi' }}</span></div><div class="mt-2 h-2.5 w-56 overflow-hidden rounded-full bg-sky-100"><div class="h-full rounded-full {{ $isLow ? 'bg-rose-600' : 'bg-emerald-500' }}" style="width: {{ min($row['persen'], 100) }}%"></div></div></td>
                    <td class="px-7 py-7 text-right"><a href="{{ route('wali-kelas.absensi.index', ['siswa_id' => $row['id']]) }}" class="inline-flex items-center gap-2 rounded-xl bg-[#e5edff] px-5 py-4 text-base font-bold text-slate-900 hover:bg-[#d9e6ff]">▣ Lihat Rekap<br>Absensi</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="px-7 py-16 text-center text-slate-500">Siswa tidak ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <div class="flex flex-col gap-4 bg-[#f3f6fc] px-7 py-5 text-base text-slate-600 sm:flex-row sm:items-center sm:justify-between"><span>Menampilkan <strong class="text-slate-950">{{ $paginatedRows->firstItem() ?? 0 }}–{{ $paginatedRows->lastItem() ?? 0 }}</strong> dari {{ $paginatedRows->total() }} siswa binaan PKL</span><div class="flex items-center gap-2">@if($paginatedRows->onFirstPage())<span class="px-3 py-2 text-slate-400">Sebelumnya</span>@else<a href="{{ $paginatedRows->previousPageUrl() }}" class="px-3 py-2 font-bold text-slate-800">Sebelumnya</a>@endif<span class="rounded-lg bg-[#0f2942] px-4 py-2 font-bold text-white">{{ $paginatedRows->currentPage() }}</span>@if($paginatedRows->hasMorePages())<a href="{{ $paginatedRows->nextPageUrl() }}" class="px-3 py-2 font-bold text-slate-800">Selanjutnya</a>@else<span class="px-3 py-2 text-slate-400">Selanjutnya</span>@endif</div></div>
    </div>
</div>
@endsection
