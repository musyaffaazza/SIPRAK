@extends('layouts.pembimbing')
@section('title', 'Beri Nilai')
@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-start gap-4">
        <div><p class="text-sm text-slate-400">Guru Pembimbing › Beri Nilai</p><h1 class="text-3xl font-extrabold mt-2">Beri Nilai — {{ $student?->nama ?? 'Belum ada siswa' }}</h1></div>
        <a href="{{ route('pembimbing.murid.index') }}" class="px-4 py-2 bg-white border rounded-xl font-bold">Kembali</a>
    </div>
    <form class="bg-white border rounded-2xl p-4">
        <select name="siswa_id" onchange="this.form.submit()" class="px-4 py-3 bg-slate-50 border rounded-xl font-semibold">
            @foreach($students as $item)<option value="{{ $item->id }}" @selected($student?->id === $item->id)>{{ $item->nama }} — {{ $item->nisn }}</option>@endforeach
        </select>
    </form>
    @if($student)
    @php($teknis = $nilai?->nilai_teknis ?? 0)
    @php($sikap = $nilai?->nilai_sikap ?? 0)
    @php($kedisiplinan = $nilai?->nilai_kedisiplinan ?? $kedisiplinan)
    <form method="POST" action="{{ route('pembimbing.nilai.store') }}" class="bg-white border rounded-3xl p-7 space-y-6" x-data="{ teknis: {{ $teknis }}, sikap: {{ $sikap }}, kedisiplinan: {{ $kedisiplinan }} }">
        @csrf
        <input type="hidden" name="siswa_id" value="{{ $student->id }}">
        <div class="grid md:grid-cols-3 gap-5">
            @foreach([['teknis','Kompetensi Teknis','40%'],['sikap','Sikap & Etos Kerja','30%']] as [$field,$label,$weight])
            <label class="p-5 border rounded-2xl block"><span class="font-extrabold">{{ strtoupper($label) }} <em class="float-right text-sky-600 not-italic">{{ $weight }}</em></span><input type="number" name="{{ $field }}" min="0" max="100" step="0.01" required x-model.number="{{ $field }}" class="w-full mt-5 text-3xl font-bold border rounded-xl p-4"></label>
            @endforeach
            <div class="p-5 border rounded-2xl bg-slate-50"><span class="font-extrabold">KEDISIPLINAN <em class="float-right text-slate-500 not-italic">30%</em></span><div class="w-full mt-5 text-3xl font-bold border rounded-xl p-4 text-slate-500">{{ number_format($kedisiplinan, 2) }}</div></div>
        </div>
        <div class="p-6 rounded-2xl bg-sky-50 border border-sky-100"><p class="uppercase text-sm font-bold text-sky-700">Nilai Akhir</p><b class="text-5xl" x-text="((teknis*.4)+(sikap*.3)+(kedisiplinan*.3)).toFixed(2)"></b> / 100</div>
        <textarea name="catatan" rows="4" class="w-full border rounded-2xl p-4" placeholder="Catatan untuk siswa">{{ $nilai?->catatan }}</textarea>
        <button class="px-6 py-3 rounded-xl bg-[#0f2942] text-white font-bold">Simpan Nilai Final</button>
    </form>
    @endif
</div>
@endsection
