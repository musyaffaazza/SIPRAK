
@extends('layouts.siswa')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 border-b pb-6">
<div>
<p class="text-slate-500">Beranda <span class="mx-2">›</span> Jurnal Siswa</p>
<h1 class="mt-3 text-4xl font-extrabold">Jurnal</h1>
<p class="mt-2 text-lg text-slate-500">Catat dan pantau riwayat kegiatan harian selama pelaksanaan PKL.</p>
</div>
<a href="{{ route('siswa.jurnal.tulis') }}" class="rounded-xl bg-[#285d76] px-6 py-4 font-bold text-white">＋ Tulis Jurnal</a>
</div>
<div class="mt-7 grid gap-5 md:grid-cols-3">
<div class="rounded-2xl border bg-white p-6">
<p class="text-sm font-bold uppercase text-slate-500">Total Entri Jurnal</p>
<b class="mt-3 block text-4xl">{{ $items->count() }} Hari</b>
</div>
<div class="rounded-2xl border bg-white p-6">
<p class="text-sm font-bold uppercase text-slate-500">Ditinjau Pembimbing</p>
<b class="mt-3 block text-4xl text-emerald-600">{{ $items->where('status', 'disetujui')->count() }} Entri</b>
</div>
<div class="rounded-2xl border border-amber-200 bg-white p-6">
<p class="text-sm font-bold uppercase text-amber-700">Perlu Diisi (Tertunda)</p>
<b class="mt-3 block text-4xl text-amber-700">{{ $items->whereIn('status', ['draft', 'ditolak'])->count() }} Hari</b>
</div>
</div>
<section class="mt-6 overflow-hidden rounded-2xl border bg-white">
<div class="border-b p-5">
<h2 class="text-xl font-bold">Riwayat Entri Jurnal Harian</h2>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead class="bg-slate-50 text-sm uppercase text-slate-500">
<tr>
<th class="p-5">Tanggal</th>
<th class="p-5">Ringkasan Kegiatan</th>
<th class="p-5">Status</th>
<th class="p-5">Aksi</th>
</tr>
</thead>
<tbody>@forelse($items as $item)<tr class="border-t">
<td class="p-5 font-semibold">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('l, d M Y') }}</td>
<td class="max-w-xl p-5">{{ $item->kegiatan }}</td>
<td class="p-5">
<span class="rounded-full bg-slate-100 px-3 py-2">{{ ucfirst($item->status) }}</span>
</td>
<td class="p-5">
<a href="{{ route('siswa.jurnal.tulis', ['tanggal' => $item->tanggal]) }}" class="font-semibold text-[#285d76]">Buka ›</a>
</td>
</tr>@empty<tr>
<td colspan="4" class="p-10 text-center text-slate-500">Belum ada jurnal. Klik “Tulis Jurnal” untuk membuat entri pertama.</td>
</tr>@endforelse</tbody>
</table>
</div>
</section>

@endsection

