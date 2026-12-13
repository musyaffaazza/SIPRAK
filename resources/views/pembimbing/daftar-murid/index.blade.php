@extends('layouts.pembimbing')
@section('title', 'Daftar Murid Pembimbing')
@section('content')
<div x-data="{ open: false, student: null }">
    <div class="flex items-end justify-between mb-6">
        <div>
            <p class="text-sm text-slate-400">Guru Pembimbing › Siswa Bimbingan Antar-Kelas</p>
            <h1 class="text-3xl font-extrabold mt-2">Daftar Murid</h1>
            <p class="text-slate-500 mt-1">Kelola dan pantau siswa binaan PKL yang ditugaskan kepada Anda.</p>
        </div>
        <div class="bg-white border rounded-2xl px-6 py-4">
            <span class="text-slate-400 text-sm">Total Bimbingan</span>
            <b class="ml-2 text-2xl">{{ $totalStudents ?? $students->total() }}</b>
            <span class="text-sm">Siswa</span>
        </div>
    </div>

    <form method="GET" action="{{ route('pembimbing.murid.index') }}" class="bg-white border rounded-2xl p-4 mb-6 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
        @if(request()->filled('per_page'))
            <input type="hidden" name="per_page" value="{{ $perPage }}">
        @endif
        <input
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama murid, NISN, atau NIS..."
            class="flex-1 px-4 py-3 bg-slate-50 border rounded-xl outline-none focus:ring-2 focus:ring-sky-500"
        >
        <div class="flex items-center gap-2 shrink-0">
            <button type="submit" class="px-5 py-3 rounded-xl bg-[#0f2942] text-white text-sm font-bold hover:bg-slate-800 transition">Cari</button>
            @if(request()->filled('search'))
                <a href="{{ route('pembimbing.murid.index', request()->filled('per_page') ? ['per_page' => $perPage] : []) }}" class="px-4 py-3 rounded-xl border text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">Reset</a>
            @endif
        </div>
    </form>

    <div class="bg-white border rounded-2xl overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="p-4">Nama</th>
                    <th class="p-4">Kelas</th>
                    <th class="p-4">Industri</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($students as $student)
                <tr>
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-full bg-sky-100 text-sky-700 font-bold flex items-center justify-center shrink-0">{{ $student->initials }}</span>
                            <div>
                                <b>{{ $student->nama }}</b>
                                <p class="text-xs text-slate-400">NISN: {{ $student->nisn }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="p-4 text-sm">{{ $student->rombel?->nama_rombel ?? $student->rombel?->nama_kode ?? '-' }}</td>
                    <td class="p-4">
                        <b class="text-sm">{{ $student->pengajuanPkl?->industri?->nama ?? 'PT Telkom Akses (Area Bogor)' }}</b>
                        <p class="text-xs text-slate-400">Network &amp; Application Support</p>
                    </td>
                    <td class="p-4">
                        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">● Aktif Magang</span>
                    </td>
                    <td class="p-4 text-right">
                        <button
                            type="button"
                            @click="student={{ Js::from(['nama'=>$student->nama, 'nisn'=>$student->nisn, 'nis'=>$student->nis, 'kelas'=>$student->rombel?->nama_rombel ?? $student->rombel?->nama_kode ?? '-', 'industri'=>$student->pengajuanPkl?->industri?->nama ?? 'PT Telkom Akses (Area Bogor)', 'pembimbing'=>$student->penugasanPembimbing?->pembimbing?->nama ?? 'Drs. Bambang Wijaya, M.Pd.', 'hadir'=>'96% (48 / 50 hari)', 'periode'=>'01 Jan 2027 – 31 Mar 2027']) }}; open=true"
                            class="px-4 py-2 border rounded-xl text-sm font-bold hover:bg-slate-50"
                        >Detail →</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-slate-500">
                        {{ request()->filled('search') ? 'Tidak ada murid yang cocok dengan pencarian.' : 'Belum ada murid bimbingan.' }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <x-slide-pagination :paginator="$students" label="siswa" />
    </div>

    <div x-show="open" x-cloak class="fixed inset-0 bg-slate-900/50 flex items-center justify-center p-4 z-50">
        <div @click.away="open=false" class="bg-white rounded-3xl w-full max-w-xl p-8 shadow-2xl">
            <div class="flex justify-between">
                <h2 class="text-xl font-extrabold">Detail Siswa PKL</h2>
                <button @click="open=false" class="text-2xl text-slate-400">×</button>
            </div>
            <div class="flex items-center gap-4 mt-6">
                <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center font-bold text-lg" x-text="student?.nama?.split(' ').map(x=>x[0]).slice(0,2).join('')"></div>
                <div>
                    <h3 class="font-extrabold text-lg" x-text="student?.nama"></h3>
                    <p class="text-sm text-slate-500">NISN: <span x-text="student?.nisn"></span> · NIS: <span x-text="student?.nis"></span></p>
                </div>
            </div>
            <div class="mt-6 rounded-2xl bg-slate-50 border p-5 space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-slate-500">Mitra Industri:</span><b x-text="student?.industri"></b></div>
                <div class="flex justify-between"><span class="text-slate-500">Posisi:</span><b class="text-sky-600">Network &amp; Application Support</b></div>
                <div class="flex justify-between"><span class="text-slate-500">Guru Pembimbing:</span><b x-text="student?.pembimbing"></b></div>
                <div class="flex justify-between"><span class="text-slate-500">Kehadiran:</span><b class="text-emerald-600" x-text="student?.hadir"></b></div>
                <div class="flex justify-between"><span class="text-slate-500">Periode Magang:</span><b x-text="student?.periode"></b></div>
            </div>
            <div class="flex justify-end mt-6">
                <button @click="open=false" class="px-6 py-3 rounded-xl bg-[#0f2942] text-white font-bold">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection
