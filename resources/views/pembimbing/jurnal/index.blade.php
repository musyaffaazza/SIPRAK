@extends('layouts.pembimbing')
@section('title', 'Jurnal Murid')
@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-start gap-4"><div><p class="text-sm text-slate-400">Guru Pembimbing › Jurnal Murid</p><h1 class="text-3xl font-extrabold mt-2">Jurnal — {{ $student?->nama ?? 'Belum ada siswa' }}</h1></div><a href="{{ route('pembimbing.murid.index') }}" class="px-4 py-2 bg-white border rounded-xl font-bold">Kembali</a></div>
    <x-pembimbing.student-picker :students="$students" :student="$student" />
    @if($active)
    @php
        $isReviewed = in_array($active->status, ['disetujui', 'ditolak'], true);
        $isEditing = request()->boolean('edit');
    @endphp
    <article class="bg-white border rounded-3xl {{ $isReviewed && ! $isEditing ? 'p-4 space-y-3' : 'p-7 space-y-5' }}">
        <div>
            <span class="px-3 py-1 rounded-lg bg-sky-50 text-sky-800 font-bold">{{ strtoupper($active->status) }}</span>
            <h2 class="{{ $isReviewed && ! $isEditing ? 'text-lg' : 'text-2xl' }} font-extrabold mt-3">{{ $active->kegiatan }}</h2>
            <p class="text-slate-500">{{ $active->tanggal }}</p>
        </div>
        <p class="text-slate-700 whitespace-pre-line">{{ $active->deskripsi }}</p>
        <div class="border-t pt-4">
            <p class="font-bold mb-2">Catatan pembimbing</p>
            @if($isReviewed && ! $isEditing)
                @if($active->catatan_pembimbing)
                    <p class="text-slate-700 whitespace-pre-line">{{ $active->catatan_pembimbing }}</p>
                @endif
                <a href="{{ request()->fullUrlWithQuery(['edit' => 1]) }}" class="inline-block mt-3 px-4 py-2 rounded-xl bg-slate-900 text-white font-bold">Edit Jurnal</a>
            @else
                <form method="POST" action="{{ route('pembimbing.jurnal.review', $active->id) }}" class="space-y-3">
                    @csrf
                    <textarea name="catatan" rows="3" class="w-full border rounded-xl p-3" placeholder="Catatan atau feedback">{{ $active->catatan_pembimbing }}</textarea>
                    <div class="flex gap-3">
                        <button name="status" value="disetujui" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-white font-bold shadow-lg shadow-emerald-600/20 transition hover:-translate-y-0.5 hover:bg-emerald-700">✓ <span>Setujui Jurnal</span></button>
                        <button name="status" value="ditolak" class="inline-flex items-center gap-2 rounded-xl bg-rose-600 px-5 py-3 text-white font-bold shadow-lg shadow-rose-600/20 transition hover:-translate-y-0.5 hover:bg-rose-700">× <span>Tolak Jurnal</span></button>
                        @if($isEditing)
                            <a href="{{ request()->fullUrlWithQuery(['edit' => null]) }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 font-bold text-slate-600 transition hover:-translate-y-0.5 hover:border-slate-300 hover:bg-slate-50">↶ <span>Batal</span></a>
                        @endif
                    </div>
                </form>
            @endif
        </div>
    </article>
    @else
    <div class="bg-white border rounded-3xl p-8 text-slate-500">Belum ada jurnal siswa.</div>
    @endif
</div>
@endsection
