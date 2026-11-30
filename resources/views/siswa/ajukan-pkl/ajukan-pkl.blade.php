
@extends('layouts.siswa')

@section('content')

@php($pengajuan = $siswa->pengajuanPkl)

<div class="border-b pb-6">
<p class="text-slate-500">Beranda › Formulir Pengajuan PKL</p>
<h1 class="mt-4 text-4xl font-extrabold">Ajukan PKL</h1>
<p class="mt-2 text-lg text-slate-500">Lengkapi data permohonan tempat Praktik Kerja Lapangan.</p>
</div>
<section class="mt-8 rounded-2xl border bg-white p-8">
<h2 class="text-2xl font-bold">Data Siswa</h2>
<div class="mt-5 grid gap-5 md:grid-cols-4">
<div>
<p class="text-slate-400">Nama</p>
<b>{{ $siswa->nama }}</b>
</div>
<div>
<p class="text-slate-400">NIS</p>
<b>{{ $siswa->nis }}</b>
</div>
<div>
<p class="text-slate-400">NISN</p>
<b>{{ $siswa->nisn }}</b>
</div>
<div>
<p class="text-slate-400">Kelas</p>
<b>{{ $siswa->rombel?->nama_kode ?? '-' }}</b>
</div>
</div>
</section>
<form method="POST" enctype="multipart/form-data" action="{{ route('siswa.ajukan-pkl.store') }}" class="mt-8 rounded-2xl border bg-white p-8 space-y-6">
@csrf

<div>
<label class="text-lg font-bold">Industri Tujuan <span class="text-rose-500">*</span>
</label>
<select id="industri" name="industri_id" required class="mt-3 w-full rounded-xl border-slate-300 p-4 text-lg">@foreach($industri as $item)<option value="{{ $item->id }}" data-alamat="{{ $item->alamat }}" data-lat="{{ $item->latitude }}" data-lng="{{ $item->longitude }}" @selected($pengajuan?->industri_id === $item->id)>{{ $item->nama }}</option>@endforeach</select>
<p id="alamat-industri" class="mt-2 text-sm text-slate-500">
</p>
</div>
<div class="grid gap-5 md:grid-cols-2">
<label class="text-lg font-bold">Tanggal Mulai<input type="date" name="tanggal_mulai" value="{{ $pengajuan?->tanggal_mulai?->format('Y-m-d') }}" required class="mt-3 w-full rounded-xl border-slate-300 p-4">
</label>
<label class="text-lg font-bold">Tanggal Selesai<input type="date" name="tanggal_selesai" value="{{ $pengajuan?->tanggal_selesai?->format('Y-m-d') }}" required class="mt-3 w-full rounded-xl border-slate-300 p-4">
</label>
</div>
<div>
<label class="text-lg font-bold">Dokumen Pendukung</label>
<input type="file" name="dokumen" accept=".pdf,.doc,.docx,.zip" class="mt-3 w-full rounded-xl border p-4">
</div>
<section class="rounded-2xl border p-5">
<div class="flex justify-between">
<h2 class="text-2xl font-bold">Lokasi Penempatan Industri</h2>
<span id="koordinat" class="font-mono text-sm text-slate-500">
</span>
</div>
<div class="mt-4 flex h-64 items-end rounded-xl bg-gradient-to-br from-sky-100 via-slate-100 to-emerald-100 p-5">
<a id="peta" target="_blank" rel="noreferrer" class="rounded-xl bg-white/90 px-4 py-3 font-semibold text-[#285d76] shadow">Buka lokasi di Google Maps ↗</a>
</div>
<p id="alamat-peta" class="mt-3 text-lg text-slate-600">
</p>
</section>
<label class="flex gap-3 text-slate-600">
<input type="checkbox" required> Saya menyatakan data pengajuan sudah benar.</label>
<button class="rounded-xl bg-[#285d76] px-8 py-4 text-lg font-bold text-white">Ajukan PKL →</button>
</form>
<script>const select=document.getElementById('industri'),alamat=document.getElementById('alamat-industri'),alamatPeta=document.getElementById('alamat-peta'),koordinat=document.getElementById('koordinat'),peta=document.getElementById('peta');function syncIndustry(){const o=select.options[select.selectedIndex],a=o.dataset.alamat||'Alamat belum tersedia',lat=o.dataset.lat,lng=o.dataset.lng;alamat.textContent='Lokasi: '+a;alamatPeta.textContent=a;koordinat.textContent=lat&&lng?'Koordinat: '+lat+', '+lng:'';peta.href=lat&&lng?`https://www.google.com/maps?q=${lat},${lng}`:'#'}syncIndustry();select.addEventListener('change',syncIndustry);</script>

@endsection

