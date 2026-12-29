@extends('layouts.hubin')

@section('title', 'Mitra Industri & MoU - SIPRAK')

@section('content')
<div class="space-y-6" x-data="{ createOpen: false, editOpen: false, formData: {} }" @keydown.escape.window="createOpen = false; editOpen = false">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#0f2942]">Mitra Industri &amp; MoU</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Kelola direktori mitra DU/DI, kuota penempatan, kontak perusahaan, dan masa berlaku MoU.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <button type="button"
                    @click="createOpen = true"
                    class="h-12 min-w-[160px] shrink-0 inline-flex items-center justify-center gap-2 px-5 whitespace-nowrap bg-[#0f2942] hover:bg-[#1a385c] text-white rounded-xl text-xs font-bold shadow-xs transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Mitra</span>
            </button>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Mitra</div>
            <div class="mt-2 text-2xl font-black text-slate-900 tabular-nums">{{ $totalMitra }}</div>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Kuota</div>
            <div class="mt-2 text-2xl font-black text-[#0f2942] tabular-nums">{{ $totalKuota }}</div>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">MoU Aktif</div>
            <div class="mt-2 text-2xl font-black text-emerald-700 tabular-nums">{{ $mouAktif }}</div>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">MoU Segera Habis</div>
            <div class="mt-2 text-2xl font-black text-amber-700 tabular-nums">{{ $mouSegera }}</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-2xs">
        <form method="GET" action="{{ route('hubin.industri.index') }}" class="admin-filter-form space-y-3">
            <div class="relative w-full">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama perusahaan, bidang usaha, wilayah, atau nomor MoU..."
                       aria-label="Cari mitra industri"
                       class="w-full h-12 pl-10 pr-4 bg-slate-50/80 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
            </div>

            <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <select name="status_mou" onchange="this.form.submit()" aria-label="Filter status MoU"
                            class="h-12 px-4 rounded-xl border text-xs transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs {{ request()->filled('status_mou') ? 'border-sky-300 bg-sky-50/90 text-sky-900 font-bold' : 'border-slate-200 bg-slate-50/80 text-slate-700 font-semibold' }}">
                        <option value="">Semua Status MoU</option>
                        <option value="aktif" @selected(request('status_mou') === 'aktif')>MoU Aktif</option>
                        <option value="segera_habis" @selected(request('status_mou') === 'segera_habis')>Segera Habis (60 Hari)</option>
                        <option value="kedaluwarsa" @selected(request('status_mou') === 'kedaluwarsa')>Kedaluwarsa</option>
                        <option value="belum_mou" @selected(request('status_mou') === 'belum_mou')>Belum Ada MoU</option>
                    </select>

                    <select name="sort" onchange="this.form.submit()" aria-label="Urutkan mitra industri"
                            class="h-12 px-4 rounded-xl border text-xs transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs {{ request()->filled('sort') ? 'border-sky-300 bg-sky-50/90 text-sky-900 font-bold' : 'border-slate-200 bg-slate-50/80 text-slate-700 font-semibold' }}">
                        <option value="nama_asc" @selected(request('sort', 'nama_asc') === 'nama_asc')>Urutkan: A-Z</option>
                        <option value="nama_desc" @selected(request('sort') === 'nama_desc')>Urutkan: Z-A</option>
                    </select>

                    @if(request()->filled('search') || request()->filled('status_mou') || request()->filled('sort'))
                        <a href="{{ route('hubin.industri.index') }}"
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
            <table class="w-full min-w-[920px] text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-5">Perusahaan</th>
                        <th class="py-3.5 px-4">Wilayah</th>
                        <th class="py-3.5 px-4 text-center">Kuota</th>
                        <th class="py-3.5 px-4">Nomor &amp; Berlaku MoU</th>
                        <th class="py-3.5 px-4">Status MoU</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($industris as $mitra)
                        @php
                            $exp = $mitra->mou_berlaku_sampai;
                            if (!$exp) {
                                $mouBadge = ['Belum Ada MoU', 'border-slate-200 bg-slate-100 text-slate-600'];
                            } elseif ($exp->isPast()) {
                                $mouBadge = ['Kedaluwarsa', 'border-rose-200 bg-rose-50 text-rose-700'];
                            } elseif ($exp->lte(today()->addDays(60))) {
                                $mouBadge = ['Segera Habis', 'border-amber-200 bg-amber-50 text-amber-800'];
                            } else {
                                $mouBadge = ['Aktif', 'border-emerald-200 bg-emerald-50 text-emerald-700'];
                            }
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-5">
                                <p class="font-bold text-slate-900 text-[13px]">{{ $mitra->nama }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $mitra->bidang_usaha ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-4 text-slate-700">{{ $mitra->wilayah ?? '-' }}</td>
                            <td class="py-4 px-4 text-center tabular-nums font-bold text-slate-900">
                                {{ $mitra->kuota_terisi ?? 0 }} / {{ $mitra->kuota ?? 0 }}
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-semibold text-slate-800">{{ $mitra->no_mou ?? '-' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $exp ? 's.d. ' . $exp->format('d M Y') : 'Belum diatur' }}</p>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full border px-3 py-1 text-[11px] font-bold {{ $mouBadge[1] }}">
                                    {{ $mouBadge[0] }}
                                </span>
                            </td>
                            <td class="py-4 px-5 text-right">
                                <button type="button"
                                        @click="formData={{ Js::from([
                                            'id' => $mitra->id,
                                            'nama' => $mitra->nama,
                                            'bidang_usaha' => $mitra->bidang_usaha ?? '',
                                            'wilayah' => $mitra->wilayah ?? '',
                                            'kuota' => $mitra->kuota ?? 0,
                                            'no_mou' => $mitra->no_mou ?? '',
                                            'mou_berlaku_sampai' => $exp?->format('Y-m-d') ?? '',
                                            'kontak_nama' => $mitra->kontak_nama ?? '',
                                            'kontak_no_hp' => $mitra->kontak_no_hp ?? '',
                                            'status' => $mitra->status ?? 'aktif',
                                        ]) }}; editOpen=true"
                                        class="rounded-xl border border-slate-200 bg-white hover:bg-[#0f2942] hover:text-white hover:border-[#0f2942] px-3.5 py-2 text-xs font-bold text-slate-700 transition">
                                    Kelola
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-6 text-center text-slate-500">
                                Belum ada mitra industri yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-slide-pagination
            :paginator="$industris"
            label="mitra industri"
            wrapper-class="px-5 py-3.5 bg-white border-t border-slate-100"
        />
    </div>

    {{-- Modal Tambah Mitra --}}
    <div x-show="createOpen" x-cloak class="fixed inset-0 bg-slate-900/50 flex items-center justify-center p-4 z-50">
        <div @click.away="createOpen = false" class="bg-white rounded-2xl border border-slate-200 w-full max-w-lg p-6 shadow-2xl">
            <h2 class="text-lg font-extrabold text-slate-900">Tambah Mitra Industri</h2>
            <form method="POST" action="{{ route('hubin.industri.store') }}" class="mt-4 grid gap-3 sm:grid-cols-2 text-xs">
                @csrf
                <div class="sm:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1">Nama Perusahaan</label>
                    <input type="text" name="nama" required class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 outline-none focus:bg-white focus:border-[#0f2942]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Bidang Usaha</label>
                    <input type="text" name="bidang_usaha" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 outline-none focus:bg-white focus:border-[#0f2942]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Wilayah</label>
                    <input type="text" name="wilayah" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 outline-none focus:bg-white focus:border-[#0f2942]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Kuota Siswa</label>
                    <input type="number" name="kuota" min="0" value="5" required class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 outline-none focus:bg-white focus:border-[#0f2942]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Status</label>
                    <select name="status" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 outline-none focus:bg-white focus:border-[#0f2942]">
                        <option value="aktif">Aktif</option>
                        <option value="dalam_proses">Dalam Proses</option>
                        <option value="tidak_aktif">Tidak Aktif</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nomor MoU</label>
                    <input type="text" name="no_mou" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 outline-none focus:bg-white focus:border-[#0f2942]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Berlaku Sampai</label>
                    <input type="date" name="mou_berlaku_sampai" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 outline-none focus:bg-white focus:border-[#0f2942]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nama Kontak HRD</label>
                    <input type="text" name="kontak_nama" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 outline-none focus:bg-white focus:border-[#0f2942]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">No. HP Kontak</label>
                    <input type="text" name="kontak_no_hp" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 outline-none focus:bg-white focus:border-[#0f2942]">
                </div>
                <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                    <button type="button" @click="createOpen = false" class="px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-600 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#0f2942] hover:bg-[#1a385c] font-bold text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Mitra --}}
    <div x-show="editOpen" x-cloak class="fixed inset-0 bg-slate-900/50 flex items-center justify-center p-4 z-50">
        <div @click.away="editOpen = false" class="bg-white rounded-2xl border border-slate-200 w-full max-w-lg p-6 shadow-2xl">
            <h2 class="text-lg font-extrabold text-slate-900">Kelola Mitra &amp; MoU</h2>
            <form method="POST" :action="'{{ url('/hubin/industri') }}/' + (formData.id ?? '')" class="mt-4 grid gap-3 sm:grid-cols-2 text-xs">
                @csrf
                @method('PUT')
                <div class="sm:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1">Nama Perusahaan</label>
                    <input type="text" name="nama" x-model="formData.nama" required class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 outline-none focus:bg-white focus:border-[#0f2942]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Bidang Usaha</label>
                    <input type="text" name="bidang_usaha" x-model="formData.bidang_usaha" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 outline-none focus:bg-white focus:border-[#0f2942]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Wilayah</label>
                    <input type="text" name="wilayah" x-model="formData.wilayah" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 outline-none focus:bg-white focus:border-[#0f2942]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Kuota Siswa</label>
                    <input type="number" name="kuota" min="0" x-model="formData.kuota" required class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 outline-none focus:bg-white focus:border-[#0f2942]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Status</label>
                    <select name="status" x-model="formData.status" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 outline-none focus:bg-white focus:border-[#0f2942]">
                        <option value="aktif">Aktif</option>
                        <option value="dalam_proses">Dalam Proses</option>
                        <option value="tidak_aktif">Tidak Aktif</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nomor MoU</label>
                    <input type="text" name="no_mou" x-model="formData.no_mou" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 outline-none focus:bg-white focus:border-[#0f2942]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Berlaku Sampai</label>
                    <input type="date" name="mou_berlaku_sampai" x-model="formData.mou_berlaku_sampai" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 outline-none focus:bg-white focus:border-[#0f2942]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nama Kontak HRD</label>
                    <input type="text" name="kontak_nama" x-model="formData.kontak_nama" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 outline-none focus:bg-white focus:border-[#0f2942]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">No. HP Kontak</label>
                    <input type="text" name="kontak_no_hp" x-model="formData.kontak_no_hp" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 outline-none focus:bg-white focus:border-[#0f2942]">
                </div>
                <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                    <button type="button" @click="editOpen = false" class="px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-600 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#0f2942] hover:bg-[#1a385c] font-bold text-white">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
