
@extends('layouts.siswa')

@section('content')
<div class="border-b pb-6">
<p class="text-slate-500">Beranda <span class="mx-2">›</span> Jurnal Siswa <span class="mx-2">›</span> <b>Tulis Jurnal</b>
</p>
<h1 class="mt-4 text-4xl font-extrabold">Tulis Jurnal — {{ now()->translatedFormat('d M Y') }}</h1>
<p class="mt-2 text-lg text-slate-500">Catat rincian kegiatan, tugas teknis, dan kompetensi yang dipelajari selama pelaksanaan PKL.</p>
</div>
<form method="POST" action="{{ route('siswa.jurnal.store') }}" enctype="multipart/form-data" class="mt-8 rounded-2xl border bg-white p-8">
@csrf
<div class="grid gap-4 rounded-xl bg-slate-50 p-5 md:grid-cols-3">
<div>
<p class="text-xs font-bold uppercase text-slate-500">Tanggal Pelaksanaan</p>
<b>{{ now()->translatedFormat('l, d M Y') }}</b>
<input type="hidden" name="tanggal" value="{{ request('tanggal', now()->toDateString()) }}">
</div>
<div>
<p class="text-xs font-bold uppercase text-slate-500">Tempat Magang / DUDI</p>
<b>{{ $siswa->pengajuanPkl?->industri?->nama ?? 'Belum ada penempatan' }}</b>
</div>
<div>
<p class="text-xs font-bold uppercase text-slate-500">Jam Operasional</p>
<b>08:00 – 17:00 WIB</b>
</div>
</div>
<div class="mt-8">
<div class="flex justify-between">
<label class="text-xl font-bold">Apa yang kamu lakukan hari ini? <span class="text-rose-500">*</span>
</label>
<span class="rounded-lg bg-blue-50 px-3 py-2 text-sm text-blue-700">Kompetensi: {{ $siswa->jurusan?->kode ?? 'RPL' }}</span>
</div>
<p class="mt-2 text-slate-500">Jelaskan tugas, kendala, solusi, dan materi baru yang dipelajari.</p>
<textarea name="kegiatan" required minlength="50" maxlength="1000" rows="9" class="mt-4 w-full rounded-xl border-slate-300 p-5" placeholder="Contoh: Melakukan pengecekan konfigurasi switch core dan pembagian VLAN untuk ruang server NOC.">
</textarea>
<p class="mt-2 text-sm text-slate-500">Minimal 50 karakter agar deskripsi memenuhi standar penilaian.</p>
</div>
<div class="mt-8">
<div class="flex justify-between">
<label class="text-xl font-bold">Dokumentasi <span class="font-normal text-slate-500">(opsional)</span>
</label>
<span class="text-slate-500">Maksimal 5 MB</span>
</div>
<label class="mt-3 flex min-h-40 cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 text-center">
<span class="text-4xl text-[#285d76]">▧</span>
<b class="mt-3 text-[#285d76]">Klik untuk memilih foto kegiatan</b>
<span class="text-slate-500">Format JPG atau PNG</span>
<input type="file" name="bukti" accept=".jpg,.jpeg,.png" class="hidden">
</label>
</div>
<div class="mt-8 flex gap-3">
<button name="mode" value="submitted" class="rounded-xl bg-[#285d76] px-6 py-4 font-bold text-white">▣ Simpan Jurnal</button>
<button name="mode" value="draft" class="rounded-xl border px-6 py-4 font-semibold">Simpan sebagai Draf</button>
<a href="{{ route('siswa.jurnal') }}" class="px-5 py-4">Batal</a>
</div>
</form>

@endsection

