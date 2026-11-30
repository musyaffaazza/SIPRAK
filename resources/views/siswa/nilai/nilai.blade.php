
@extends('layouts.siswa')

@section('content')<h1 class="text-4xl font-extrabold">Nilai PKL</h1>
<div class="bg-white border rounded-2xl overflow-hidden mt-8">
<table class="w-full text-left">
<thead class="bg-slate-50">
<tr>
<th class="p-4">Nilai pembimbing</th>
<th class="p-4">Nilai industri</th>
<th class="p-4">Nilai akhir</th>
<th class="p-4">Catatan</th>
</tr>
</thead>
<tbody>@forelse($items as $item)<tr class="border-t">
<td class="p-4">{{ $item->nilai_pembimbing ?? '-' }}</td>
<td class="p-4">{{ $item->nilai_industri ?? '-' }}</td>
<td class="p-4 font-bold">{{ $item->nilai_akhir ?? '-' }}</td>
<td class="p-4">{{ $item->catatan ?? '-' }}</td>
</tr>@empty<tr>
<td colspan="4" class="p-6 text-center text-slate-500">Nilai belum tersedia.</td>
</tr>@endforelse</tbody>
</table>
</div>
@endsection

