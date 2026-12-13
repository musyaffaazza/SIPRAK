@extends('layouts.pembimbing')
@section('title', 'Absensi Murid')
@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-start gap-4"><div><p class="text-sm text-slate-400">Guru Pembimbing › Absensi Murid</p><h1 class="text-3xl font-extrabold mt-2">Absensi — {{ $student?->nama ?? 'Belum ada siswa' }}</h1></div><a href="{{ route('pembimbing.murid.index') }}" class="px-4 py-2 bg-white border rounded-xl font-bold">Kembali</a></div>
    <x-pembimbing.student-picker :students="$students" :student="$student" />
    <div class="bg-white border rounded-3xl overflow-hidden"><div class="p-6 overflow-x-auto"><table class="w-full text-left"><thead><tr class="border-b text-sm text-slate-500"><th class="p-3">Tanggal</th><th class="p-3">Waktu Absen</th><th class="p-3">Status</th><th class="p-3">Verifikasi</th><th class="p-3">Aksi</th></tr></thead><tbody>
    @forelse($items as $item)
        @php($isVerified = in_array($item->status_verifikasi, ['disetujui', 'ditolak'], true))
        <tr class="border-b"><td class="p-3">{{ $item->tanggal }}</td><td class="p-3"><div class="text-sm font-semibold text-slate-700">{{ $item->jam_masuk ? substr($item->jam_masuk, 0, 5) . ' WIB' : '-' }}</div>@if($item->jam_keluar)<div class="mt-1 text-xs text-slate-400">Keluar: {{ substr($item->jam_keluar, 0, 5) }} WIB</div>@endif</td><td class="p-3">{{ ucfirst($item->status) }}</td><td class="p-3"><span class="px-3 py-1 rounded-full text-xs font-bold {{ $item->status_verifikasi === 'disetujui' ? 'bg-emerald-50 text-emerald-700' : ($item->status_verifikasi === 'ditolak' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">{{ ucfirst($item->status_verifikasi ?? 'menunggu') }}</span></td><td class="p-3">
            @if($isVerified)
                <div class="text-sm text-slate-500">{{ $item->verifikasi_catatan ?: 'Sudah diverifikasi.' }}</div>
            @else
                <form method="POST" action="{{ route('pembimbing.absensi.verifikasi', $item->id) }}" class="flex gap-2 items-center">@csrf<input name="catatan" placeholder="Catatan" class="border rounded-lg px-2 py-1"><button name="status_verifikasi" value="disetujui" class="px-3 py-2 rounded-lg bg-emerald-600 text-white text-sm">Setujui</button><button name="status_verifikasi" value="ditolak" class="px-3 py-2 rounded-lg bg-rose-600 text-white text-sm">Tolak</button></form>
            @endif
        </td></tr>
    @empty
        <tr><td colspan="5" class="p-8 text-center text-slate-500">Belum ada data absensi siswa.</td></tr>
    @endforelse
    </tbody></table></div><x-slide-pagination :paginator="$items" label="absensi" /></div>
</div>
@endsection
