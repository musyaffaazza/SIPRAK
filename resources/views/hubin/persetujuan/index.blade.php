@extends('layouts.hubin')

@section('title', 'Persetujuan Akhir PKL - SIPRAK')

@section('content')
<div class="space-y-6" x-data="{ rejectModal: false, rejectUrl: '', rejectNama: '' }" @keydown.escape.window="rejectModal = false">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#0f2942]">Persetujuan Akhir PKL</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Verifikasi akhir pengajuan siswa lintas jurusan yang telah disetujui Wali Kelas dan Kaprog.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            @if(($counts['menunggu'] ?? 0) > 0)
                <form method="POST" action="{{ route('hubin.persetujuan.batch-approve') }}">
                    @csrf
                    <button type="submit"
                            class="h-12 inline-flex items-center justify-center gap-2 px-5 whitespace-nowrap bg-[#0f2942] hover:bg-[#1a385c] text-white rounded-xl text-xs font-bold shadow-xs transition">
                        <span>Sahkan Semua ({{ $counts['menunggu'] }})</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-2xs">
        <form method="GET" action="{{ route('hubin.persetujuan.index') }}" class="admin-filter-form space-y-3">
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
                       aria-label="Cari pengajuan PKL"
                       class="w-full h-12 pl-10 pr-4 bg-slate-50/80 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
            </div>

            <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <select name="tab" onchange="this.form.submit()" aria-label="Filter status pengajuan"
                            class="h-12 px-4 rounded-xl border border-slate-200 bg-slate-50/80 text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs">
                        <option value="menunggu" @selected($activeTab === 'menunggu')>Menunggu Hubin ({{ $counts['menunggu'] }})</option>
                        <option value="disetujui" @selected($activeTab === 'disetujui')>Disahkan ({{ $counts['disetujui'] }})</option>
                        <option value="ditolak" @selected($activeTab === 'ditolak')>Ditolak ({{ $counts['ditolak'] }})</option>
                        <option value="semua" @selected($activeTab === 'semua')>Semua ({{ $counts['semua'] }})</option>
                    </select>

                    <select name="jurusan_id" onchange="this.form.submit()" aria-label="Filter jurusan"
                            class="h-12 px-4 rounded-xl border text-xs transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs {{ request()->filled('jurusan_id') ? 'border-sky-300 bg-sky-50/90 text-sky-900 font-bold' : 'border-slate-200 bg-slate-50/80 text-slate-700 font-semibold' }}">
                        <option value="">Semua Jurusan</option>
                        @foreach($jurusans as $jurusan)
                            <option value="{{ $jurusan->id }}" @selected((int) request('jurusan_id') === (int) $jurusan->id)>
                                {{ $jurusan->singkatan ?: $jurusan->kode }} - {{ $jurusan->nama }}
                            </option>
                        @endforeach
                    </select>

                    <select name="sort" onchange="this.form.submit()" aria-label="Urutkan pengajuan"
                            class="h-12 px-4 rounded-xl border text-xs transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs {{ request()->filled('sort') ? 'border-sky-300 bg-sky-50/90 text-sky-900 font-bold' : 'border-slate-200 bg-slate-50/80 text-slate-700 font-semibold' }}">
                        <option value="">Urutkan: Default</option>
                        <option value="nama_asc" @selected(request('sort') === 'nama_asc')>Urutkan: A-Z</option>
                        <option value="nama_desc" @selected(request('sort') === 'nama_desc')>Urutkan: Z-A</option>
                    </select>

                    @if(request()->filled('search') || request()->filled('jurusan_id') || request()->filled('sort'))
                        <a href="{{ route('hubin.persetujuan.index', ['tab' => $activeTab]) }}"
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
                        <th class="py-3.5 px-5">Nama Siswa</th>
                        <th class="py-3.5 px-4">Kelas</th>
                        <th class="py-3.5 px-4">Mitra Industri</th>
                        <th class="py-3.5 px-4">Periode</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($pengajuans as $item)
                        @php
                            $statusLabel = match ($item->status) {
                                'disetujui' => ['Disahkan', 'border-emerald-200 bg-emerald-50 text-emerald-700', 'bg-emerald-500'],
                                'ditolak' => ['Ditolak', 'border-rose-200 bg-rose-50 text-rose-700', 'bg-rose-500'],
                                'menunggu_hubinmas' => ['Menunggu Hubin', 'border-amber-200 bg-amber-50 text-amber-800', 'bg-amber-500'],
                                default => [ucwords(str_replace('_', ' ', (string) $item->status)), 'border-slate-200 bg-slate-100 text-slate-600', 'bg-slate-400'],
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-5">
                                <p class="font-bold text-slate-900 text-[13px]">{{ $item->siswa?->nama ?? '-' }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">NISN: {{ $item->siswa?->nisn ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-4 font-semibold text-slate-700">
                                {{ $item->siswa?->rombel?->nama_kode ?? $item->siswa?->rombel?->nama_rombel ?? '-' }}
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-slate-900 text-[13px]">{{ $item->industri?->nama ?? '-' }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $item->industri?->wilayah ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                                {{ $item->tanggal_mulai?->format('d M Y') ?? '-' }} s.d. {{ $item->tanggal_selesai?->format('d M Y') ?? '-' }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-[11px] font-bold {{ $statusLabel[1] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $statusLabel[2] }}" aria-hidden="true"></span>
                                    <span>{{ $statusLabel[0] }}</span>
                                </span>
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    @if($item->status === 'menunggu_hubinmas')
                                        <form method="POST" action="{{ route('hubin.persetujuan.approve', $item->uuid ?: $item->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded-xl bg-[#0f2942] hover:bg-[#1a385c] px-3.5 py-2 text-xs font-bold text-white transition">
                                                Sahkan
                                            </button>
                                        </form>
                                        <button type="button"
                                                @click="rejectUrl='{{ route('hubin.persetujuan.reject', $item->uuid ?: $item->id) }}'; rejectNama=@js($item->siswa?->nama ?? 'Siswa'); rejectModal=true"
                                                class="rounded-xl border border-rose-200 bg-white hover:bg-rose-50 px-3.5 py-2 text-xs font-bold text-rose-700 transition">
                                            Tolak
                                        </button>
                                    @elseif($item->status === 'disetujui')
                                        <a href="{{ route('hubin.surat.cetak', $item->uuid ?: $item->id) }}"
                                           target="_blank"
                                           class="rounded-xl border border-slate-200 bg-white hover:bg-[#0f2942] hover:text-white hover:border-[#0f2942] px-3.5 py-2 text-xs font-bold text-slate-700 transition">
                                            Surat Pengantar
                                        </a>
                                    @else
                                        <span class="text-slate-400 text-[11px]">-</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-6 text-center text-slate-500">
                                Tidak ada pengajuan pada kategori ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-slide-pagination
            :paginator="$pengajuans"
            label="pengajuan PKL"
            wrapper-class="px-5 py-3.5 bg-white border-t border-slate-100"
        />
    </div>

    <div x-show="rejectModal" x-cloak class="fixed inset-0 bg-slate-900/50 flex items-center justify-center p-4 z-50">
        <div @click.away="rejectModal = false" class="bg-white rounded-2xl border border-slate-200 w-full max-w-md p-6 shadow-2xl">
            <h2 class="text-lg font-extrabold text-slate-900">Tolak Pengajuan PKL</h2>
            <p class="text-xs text-slate-500 mt-1">Berikan catatan alasan penolakan untuk <strong x-text="rejectNama"></strong>.</p>
            <form method="POST" :action="rejectUrl" class="mt-4 space-y-4">
                @csrf
                <textarea name="catatan" rows="3" required placeholder="Contoh: Kuota industri sudah penuh atau MoU sedang diperpanjang."
                          class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-800 outline-none focus:bg-white focus:border-[#0f2942] focus:ring-2 focus:ring-blue-500/20"></textarea>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="rejectModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-xs font-bold text-white">Kirim Penolakan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
