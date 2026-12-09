@extends('layouts.pembimbing')
@section('title', 'Jurnal Murid')
@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-start gap-4"><div><p class="text-sm text-slate-400">Guru Pembimbing › Jurnal Murid</p><h1 class="text-3xl font-extrabold mt-2">Jurnal — {{ $student?->nama ?? 'Belum ada siswa' }}</h1></div><a href="{{ route('pembimbing.murid.index') }}" class="px-4 py-2 bg-white border rounded-xl font-bold">Kembali</a></div>
    <form class="bg-white border rounded-2xl p-4"><select name="siswa_id" onchange="this.form.submit()" class="px-4 py-3 bg-slate-50 border rounded-xl font-semibold">@foreach($students as $item)<option value="{{ $item->id }}" @selected($student?->id === $item->id)>{{ $item->nama }}</option>@endforeach</select></form>
    @if($active)
    <article class="bg-white border rounded-3xl p-7 space-y-5"><div><span class="px-3 py-1 rounded-lg bg-sky-50 text-sky-800 font-bold">{{ strtoupper($active->status) }}</span><h2 class="text-2xl font-extrabold mt-4">{{ $active->kegiatan }}</h2><p class="text-slate-500">{{ $active->tanggal }}</p></div><p class="text-slate-700 whitespace-pre-line">{{ $active->deskripsi }}</p><div class="border-t pt-5"><p class="font-bold mb-3">Catatan pembimbing</p><form method="POST" action="{{ route('pembimbing.jurnal.review', $active->id) }}" class="space-y-3">@csrf<textarea name="catatan" rows="3" class="w-full border rounded-xl p-3" placeholder="Catatan atau feedback">{{ $active->catatan_pembimbing }}</textarea><div class="flex gap-3"><button name="status" value="disetujui" class="px-5 py-3 rounded-xl bg-emerald-600 text-white font-bold">Setujui Jurnal</button><button name="status" value="ditolak" class="px-5 py-3 rounded-xl bg-rose-600 text-white font-bold">Tolak Jurnal</button></div></form></div></article>
    @else
    <div class="bg-white border rounded-3xl p-8 text-slate-500">Belum ada jurnal siswa.</div>
    @endif
</div>
@endsection
