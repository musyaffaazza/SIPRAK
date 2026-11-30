
@extends('layouts.siswa')

@section('content')
<div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 pb-6">
<div>
<h1 class="text-4xl font-extrabold tracking-tight">Dashboard</h1>
<p class="mt-2 text-xl text-slate-600">{{ $siswa->nama }} — Kelas {{ $siswa->rombel?->nama_kode ?? '-' }}</p>
</div>
<span class="rounded-full border border-emerald-200 bg-emerald-50 px-5 py-3 font-bold text-emerald-700">● Berjalan</span>
</div>
<div class="mt-8 grid gap-6 xl:grid-cols-2">
<section class="rounded-2xl border bg-white p-8">
<h2 class="text-lg font-bold uppercase tracking-wide text-slate-500">Persentase Kehadiran</h2>
<div class="mt-8 flex items-center gap-4">
<strong class="text-6xl font-extrabold">{{ $absensi->count() ? round($absensi->where('status', 'hadir')->count() / $absensi->count() * 100, 1) : 0 }}%</strong>
<span class="rounded-lg border border-emerald-300 px-3 py-2 font-bold text-emerald-600">Sangat Baik</span>
</div>
<div class="mt-8 h-3 rounded-full bg-slate-100">
<div class="h-3 rounded-full bg-[#285d76]" style="width: {{ $absensi->count() ? round($absensi->where('status', 'hadir')->count() / $absensi->count() * 100, 1) : 0 }}%">
</div>
</div>
<div class="mt-6 flex justify-between border-t pt-5 text-slate-500">
<span>Hadir: <b>{{ $absensi->where('status', 'hadir')->count() }}</b> hari</span>
<span>Izin/Sakit: <b>{{ $absensi->whereIn('status', ['izin', 'sakit'])->count() }}</b> hari</span>
</div>
</section>
<section class="rounded-2xl border bg-white p-8">
<h2 class="text-lg font-bold uppercase tracking-wide text-slate-500">Status Jurnal Harian</h2>
<div class="mt-8">
<strong class="text-6xl font-extrabold text-rose-600">{{ $jurnalBelum }}</strong>
<span class="ml-3 text-3xl font-bold">Hari</span>
<p class="mt-4 text-lg text-slate-500">Jurnal yang masih perlu dilengkapi atau diperbaiki.</p>
</div>
<div class="mt-8 flex justify-between border-t pt-5">
<span class="font-semibold text-rose-600">● Perlu dilengkapi</span>
<a href="{{ route('siswa.jurnal') }}" class="font-bold text-[#285d76]">Isi Jurnal Sekarang →</a>
</div>
</section>
</div>
<section class="mt-8 rounded-2xl border bg-white p-8">
<h2 class="text-3xl font-extrabold">Informasi Penempatan & Pembimbing PKL</h2>
<p class="mt-2 text-slate-500">Detail tempat pelaksanaan PKL serta pembimbing sekolah.</p>
<div class="mt-6 grid gap-5 md:grid-cols-3">
<div class="rounded-xl border bg-slate-50 p-5">
<p class="text-xs font-bold uppercase text-slate-400">Mitra Industri DU/DI</p>
<p class="mt-3 text-xl font-bold">{{ $siswa->pengajuanPkl?->industri?->nama ?? 'Belum ada penempatan' }}</p>
<p class="mt-3 text-slate-500">{{ $siswa->pengajuanPkl?->industri?->alamat ?? 'Ajukan PKL untuk melihat data penempatan.' }}</p>
</div>
<div class="rounded-xl border bg-slate-50 p-5">
<p class="text-xs font-bold uppercase text-slate-400">Pembimbing Sekolah</p>
<p class="mt-3 text-xl font-bold">{{ $siswa->penugasanPembimbing?->pembimbing?->nama ?? 'Belum ditugaskan' }}</p>
</div>
<div class="rounded-xl border bg-slate-50 p-5">
<p class="text-xs font-bold uppercase text-slate-400">Periode PKL</p>
<p class="mt-3 text-xl font-bold">{{ $siswa->pengajuanPkl?->tanggal_mulai?->format('d M Y') ?? '-' }} — {{ $siswa->pengajuanPkl?->tanggal_selesai?->format('d M Y') ?? '-' }}</p>
</div>
</div>
</section>

@endsection

