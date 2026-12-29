@extends('layouts.hubin')

@section('title', 'Surat & Dokumen PKL - SIPRAK')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#0f2942]">Surat &amp; Dokumen</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Arsip dan pencetakan Surat Pengantar PKL bagi siswa yang penempatannya telah disahkan.
            </p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-2xs">
        <form method="GET" action="{{ route('hubin.surat.index') }}" class="admin-filter-form space-y-3">
            <div class="relative w-full">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama siswa, NISN, atau mitra industri..."
                       aria-label="Cari surat pengantar"
                       class="w-full h-12 pl-10 pr-4 bg-slate-50/80 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
            </div>

            <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <select name="jurusan_id" onchange="this.form.submit()" aria-label="Filter jurusan"
                            class="h-12 px-4 rounded-xl border text-xs transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs {{ request()->filled('jurusan_id') ? 'border-sky-300 bg-sky-50/90 text-sky-900 font-bold' : 'border-slate-200 bg-slate-50/80 text-slate-700 font-semibold' }}">
                        <option value="">Semua Jurusan</option>
                        @foreach($jurusans as $jurusan)
                            <option value="{{ $jurusan->id }}" @selected((int) request('jurusan_id') === (int) $jurusan->id)>
                                {{ $jurusan->singkatan ?: $jurusan->kode }}
                            </option>
                        @endforeach
                    </select>

                    <select name="sort" onchange="this.form.submit()" aria-label="Urutkan surat"
                            class="h-12 px-4 rounded-xl border text-xs transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs {{ request()->filled('sort') ? 'border-sky-300 bg-sky-50/90 text-sky-900 font-bold' : 'border-slate-200 bg-slate-50/80 text-slate-700 font-semibold' }}">
                        <option value="">Urutkan: Default</option>
                        <option value="nama_asc" @selected(request('sort') === 'nama_asc')>Urutkan: A-Z</option>
                        <option value="nama_desc" @selected(request('sort') === 'nama_desc')>Urutkan: Z-A</option>
                    </select>

                    @if(request()->filled('search') || request()->filled('jurusan_id') || request()->filled('sort'))
                        <a href="{{ route('hubin.surat.index') }}"
                           class="inline-flex h-12 items-center justify-center px-4 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-600 hover:bg-slate-50 transition shadow-2xs">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-5">Nama Siswa</th>
                        <th class="py-3.5 px-4">Kelas</th>
                        <th class="py-3.5 px-4">Mitra Industri</th>
                        <th class="py-3.5 px-4">Periode PKL</th>
                        <th class="py-3.5 px-5 text-right">Dokumen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($surats as $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-5">
                                <p class="font-bold text-slate-900 text-[13px]">{{ $item->siswa?->nama ?? '-' }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">NISN: {{ $item->siswa?->nisn ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-4 font-semibold text-slate-700">
                                {{ $item->siswa?->rombel?->nama_kode ?? $item->siswa?->rombel?->nama_rombel ?? '-' }}
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-slate-900">{{ $item->industri?->nama ?? '-' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $item->industri?->wilayah ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                                {{ $item->tanggal_mulai?->format('d M Y') ?? '-' }} s.d. {{ $item->tanggal_selesai?->format('d M Y') ?? '-' }}
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <a href="{{ route('hubin.surat.cetak', $item->uuid ?: $item->id) }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-[#0f2942] hover:text-white hover:border-[#0f2942] px-3.5 py-2 text-xs font-bold text-slate-700 transition">
                                    <span>Cetak Surat Pengantar</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 px-6 text-center text-slate-500">
                                Belum ada surat pengantar yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-slide-pagination
            :paginator="$surats"
            label="surat pengantar"
            wrapper-class="px-5 py-3.5 bg-white border-t border-slate-100"
        />
    </div>
</div>
@endsection
