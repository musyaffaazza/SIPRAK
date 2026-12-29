@extends('layouts.admin')

@section('title', 'SIPRAK SMKN 1 GUNUNGPUTRI - Master Data Jurusan')

@section('content')
<div x-data="jurusanApp()" class="space-y-6">
    <!-- Page Header & Action Buttons -->
    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-extrabold text-[#0f2942] tracking-tight">
                    Master Data Jurusan / Program Keahlian
                </h1>
            </div>
            <p class="text-xs text-slate-500 mt-2 max-w-4xl leading-relaxed">
                Direktori konsentrasi keahlian vokasi, kepala program keahlian (Kaprog), kuota mitra DU/DI, dan capaian pembelajaran PKL di lingkungan SMKN 1 Gunungputri Bogor.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <x-ui.export-button :href="route('admin.jurusan.export', request()->query())" />
            <button type="button"
                    @click="openCreateModal()"
                    class="h-12 min-w-[160px] shrink-0 inline-flex items-center justify-center gap-2 px-5 whitespace-nowrap bg-[#0f2942] hover:bg-[#1a385c] text-white rounded-xl text-xs font-bold shadow-xs transition active:scale-98">
                <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Jurusan</span>
            </button>
        </div>
    </div>
    <!-- 4 KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Total Program Keahlian -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-[11px] font-bold text-slate-500 tracking-wider uppercase">
                        TOTAL PROGRAM KEAHLIAN
                    </div>
                    <div class="text-2xl font-black text-slate-900 mt-1 leading-tight">
                        {{ $totalPrograms }} Konsentrasi Keahlian
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200/80">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>

        </div>

        <!-- Card 2: Siswa Magang Aktif -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-[11px] font-bold text-slate-500 tracking-wider uppercase">
                        SISWA MAGANG AKTIF
                    </div>
                    <div class="text-2xl font-black text-slate-900 mt-1 leading-tight">
                        {{ $totalSiswaMagang }} Siswa
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200/80">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>

        </div>

        <!-- Card 3: Total Kemitraan DU/DI -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-[11px] font-bold text-slate-500 tracking-wider uppercase">
                        TOTAL KEMITRAAN DU/DI
                    </div>
                    <div class="text-2xl font-black text-slate-900 mt-1 leading-tight">
                        {{ $totalKemitraan }} Perusahaan
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200/80">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>

        </div>

        <!-- Card 4: Keterserapan Industri -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-[11px] font-bold text-slate-500 tracking-wider uppercase">
                        KETERSERAPAN INDUSTRI
                    </div>
                    <div class="text-2xl font-black text-slate-900 mt-1 leading-tight">
                        {{ $persentaseKeterserapan }}%
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200/80">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>
            </div>

        </div>
    </div>

    <!-- Search & Filter Bar -->
    <form action="{{ route('admin.jurusan.index') }}" method="GET" id="jurusanFilterForm" class="admin-filter-form bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-2xs space-y-3">
        <div class="relative w-full">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   x-model="searchQuery"
                   placeholder="Search"
                   aria-label="Cari jurusan"
                   class="w-full h-12 pl-10 pr-4 bg-slate-50/80 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
        </div>

        <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5">
                <div class="relative min-w-[240px] flex-1 sm:flex-none sm:w-72" x-data="{ openDropdown: false }">
                    <input type="hidden" name="bidang" id="input_bidang" value="{{ request('bidang', 'all') }}">
                    <button type="button" 
                            @click="openDropdown = !openDropdown" 
                            aria-haspopup="listbox"
                            :aria-expanded="openDropdown ? 'true' : 'false'"
                            class="w-full h-12 px-4 bg-slate-50/80 border {{ request('bidang') && request('bidang') != 'all' ? 'border-sky-300 bg-sky-50/90 text-sky-900 font-bold ring-1 ring-sky-300/50' : 'border-slate-200 text-slate-700 font-semibold' }} rounded-xl text-xs flex items-center justify-between gap-3 transition focus:outline-none shadow-2xs hover:bg-slate-100/70 cursor-pointer">
                        <span class="truncate text-left">{{ request('bidang') && request('bidang') != 'all' ? request('bidang') : 'Semua Bidang Keahlian' }}</span>
                        <svg class="w-4 h-4 text-slate-500 shrink-0 transition-transform duration-200" :class="openDropdown ? 'rotate-180 text-sky-600' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="openDropdown" 
                         @click.outside="openDropdown = false" 
                         x-cloak
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute left-0 mt-2 w-full min-w-[280px] max-h-72 overflow-y-auto bg-white rounded-2xl border border-slate-200/90 shadow-2xl z-50 p-2 space-y-1">
                        <div class="px-3 py-1.5 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Bidang Keahlian</div>
                        <button type="button" 
                                @click="document.getElementById('input_bidang').value = 'all'; document.getElementById('jurusanFilterForm').submit();"
                                class="w-full text-left px-3.5 py-2.5 rounded-xl text-xs font-semibold flex items-center justify-between gap-2 transition {{ request('bidang', 'all') == 'all' ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                            <span>Semua Bidang Keahlian</span>
                            @if(request('bidang', 'all') == 'all')
                                <svg class="w-4 h-4 text-blue-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            @endif
                        </button>
                        @foreach($bidangList as $b)
                            <button type="button" 
                                    @click="document.getElementById('input_bidang').value = '{{ $b }}'; document.getElementById('jurusanFilterForm').submit();"
                                    class="w-full text-left px-3.5 py-2.5 rounded-xl text-xs flex items-center justify-between gap-2 transition {{ request('bidang') == $b ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                                <span class="truncate">{{ $b }}</span>
                                @if(request('bidang') == $b)
                                    <svg class="w-4 h-4 text-blue-600 shrink-0 ml-1.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>
                <select name="sort"
                        onchange="this.form.submit()"
                        aria-label="Urutkan daftar jurusan"
                        class="h-12 px-4 text-xs font-semibold rounded-xl border transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 cursor-pointer shadow-2xs {{ request()->filled('sort') ? 'border-sky-300 bg-sky-50/90 text-sky-900 font-bold ring-1 ring-sky-300/50' : 'border-slate-200 bg-slate-50/80 text-slate-700 hover:bg-slate-100/70' }}">
                    <option value="">Urutkan: Default</option>
                    <option value="nama_asc" @selected(request('sort') === 'nama_asc')>Urutkan: A-Z</option>
                    <option value="nama_desc" @selected(request('sort') === 'nama_desc')>Urutkan: Z-A</option>
                </select>

                <a href="{{ route('admin.jurusan.index') }}" title="Reset Filter" class="h-12 w-12 shrink-0 rounded-xl border border-slate-200 text-slate-500 hover:text-slate-600 hover:bg-slate-50 transition flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011 1h16a1 1 0 011 1v2.586a1 1 0 00-.293.707l-6.414 6.414a2 2 0 00-.293.707V17l-4 4v-6.586a2 2 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                </a>
            </div>
        </div>
    </form>
    <!-- Jurusan Cards Grid (3 Columns) -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse($jurusans as $jurusan)
        @php
            $kode = strtoupper($jurusan->kode);
            $badgeStyles = match($jurusan->badge_color) {
                'emerald', 'green' => [
                    'bg' => 'bg-emerald-500',
                    'bar' => 'bg-emerald-500',
                    'soft' => 'bg-emerald-50',
                    'text' => 'text-emerald-700',
                    'border' => 'border-emerald-200',
                    'foreground' => 'text-white',
                ],
                'purple' => [
                    'bg' => 'bg-purple-500',
                    'bar' => 'bg-purple-500',
                    'soft' => 'bg-purple-50',
                    'text' => 'text-purple-700',
                    'border' => 'border-purple-200',
                    'foreground' => 'text-white',
                ],
                'orange' => [
                    'bg' => 'bg-orange-500',
                    'bar' => 'bg-orange-500',
                    'soft' => 'bg-orange-50',
                    'text' => 'text-orange-700',
                    'border' => 'border-orange-200',
                    'foreground' => 'text-white',
                ],
                'amber' => [
                    'bg' => 'bg-amber-500',
                    'bar' => 'bg-amber-500',
                    'soft' => 'bg-amber-50',
                    'text' => 'text-amber-700',
                    'border' => 'border-amber-200',
                    'foreground' => 'text-slate-900',
                ],
                'red' => [
                    'bg' => 'bg-red-500',
                    'bar' => 'bg-red-500',
                    'soft' => 'bg-red-50',
                    'text' => 'text-red-700',
                    'border' => 'border-red-200',
                    'foreground' => 'text-white',
                ],
                'gray' => [
                    'bg' => 'bg-slate-500',
                    'bar' => 'bg-slate-500',
                    'soft' => 'bg-slate-100',
                    'text' => 'text-slate-700',
                    'border' => 'border-slate-200',
                    'foreground' => 'text-white',
                ],
                'white' => [
                    'bg' => 'bg-white border border-slate-300',
                    'bar' => 'bg-slate-300',
                    'soft' => 'bg-slate-50',
                    'text' => 'text-slate-700',
                    'border' => 'border-slate-200',
                    'foreground' => 'text-slate-900',
                ],
                default => [
                    'bg' => 'bg-blue-500',
                    'bar' => 'bg-blue-500',
                    'soft' => 'bg-blue-50',
                    'text' => 'text-blue-700',
                    'border' => 'border-blue-200',
                    'foreground' => 'text-white',
                ],
            };

            $legacyBadgeColors = [
                'blue'    => '#3b82f6',
                'emerald' => '#10b981',
                'green'   => '#10b981',
                'purple'  => '#a855f7',
                'orange'  => '#f97316',
                'amber'   => '#f59e0b',
                'red'     => '#ef4444',
                'gray'    => '#64748b',
                'white'   => '#f1f5f9',
            ];
            $rawBadgeColor = $jurusan->badge_color ?? 'blue';
            $badgeHex = preg_match('/^#[0-9a-fA-F]{6}$/', $rawBadgeColor)
                ? $rawBadgeColor
                : ($legacyBadgeColors[$rawBadgeColor] ?? '#3b82f6');
            $isWhiteBadge = in_array(strtolower($rawBadgeColor), ['white', '#ffffff', '#f8fafc', '#f1f5f9'], true);
            $badgeAccentHex = $isWhiteBadge ? '#94a3b8' : $badgeHex;
            $badgeTextColor = $isWhiteBadge ? '#334155' : '#ffffff';
            $badgeBorderColor = $isWhiteBadge ? '#cbd5e1' : 'transparent';

            $totalRombel = (int) ($jurusan->rombels_xii_aktual ?? $jurusan->rombels->where('tingkat', 'XII')->count());
            $kapasitasSiswa = (int) ($jurusan->siswa_xii_aktual ?? $jurusan->rombels->where('tingkat', 'XII')->sum(fn($r) => $r->siswas->count()));

            $kuotaTotal = $jurusan->kuota_industri_aktual ?? 0;
            $kuotaTerisi = $jurusan->kuota_terisi_aktual ?? 0;
            $sisaKuota = max(0, $kuotaTotal - $kuotaTerisi);
            $persen = $kuotaTotal > 0 ? min(100, round(($kuotaTerisi / $kuotaTotal) * 100)) : 0;

            $statusSerap = match(true) {
                $persen >= 95 => 'Terserap Optimal',
                $persen >= 90 => 'Terserap Baik',
                default => 'Terserap Terpenuhi'
            };

            $mitraList = $jurusan->industris->take(3)->pluck('nama')->toArray();
        @endphp

        <!-- Single Card -->
        <div class="group overflow-hidden bg-white rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition duration-200 flex flex-col">
            <div class="h-1.5" :style="`background-color: ${cardBadgeAccentColor({{ $jurusan->id }}, '{{ $badgeAccentHex }}')};`"></div>

            <div class="p-5 flex-1">
                <!-- Card Header -->
                <div class="flex items-start justify-between gap-3 mb-4">
                    <div class="flex items-start gap-3">
                        <div class="w-12 h-12 rounded-2xl font-black text-sm tracking-wider flex items-center justify-center shrink-0 shadow-sm text-white" :style="`background-color: ${cardBadgeColor({{ $jurusan->id }}, '{{ $badgeHex }}')}; border: 1px solid ${cardBadgeBorderColor({{ $jurusan->id }}, '{{ $badgeBorderColor }}')}; color: ${cardBadgeTextColor({{ $jurusan->id }}, '{{ $badgeTextColor }}')};`">
                            {{ $jurusan->kode }}
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-900 text-sm leading-snug">
                                {{ $jurusan->nama }}
                            </h3>
                            <div class="text-[11px] font-medium text-slate-500 mt-0.5">
                                {{ $jurusan->bidang ?? 'Bidang Kejuruan' }}
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Info Stack with Icons -->
                <div class="space-y-3.5 pt-1">
                    <!-- Item 1: Kaprog -->
                    <div class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-slate-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                        </svg>
                        <div>
                            <div class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">
                                KEPALA PROGRAM (KAPROG)
                            </div>
                            <div class="text-xs font-bold text-slate-900 mt-0.5 truncate max-w-[28rem]">
                                {{ $jurusan->kaprog ? $jurusan->kaprog->nama : 'Belum Ditugaskan' }}
                            </div>
                        </div>
                    </div>

                    <!-- Item 2: Rombel & Kapasitas -->
                    <div class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-slate-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <div>
                            <div class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">
                                ROMBEL &amp; KAPASITAS
                            </div>
                            <div class="text-xs font-bold text-slate-900 mt-0.5">
                                @if($totalRombel > 0)
                                    {{ $totalRombel }} Rombel ({{ $kapasitasSiswa }} Siswa Tingkat XII)
                                @else
                                    <span class="text-slate-500 font-semibold italic">Belum Ada Rombel (0 Siswa)</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Item 3: Mitra Utama DU/DI -->
                    <div class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-slate-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <div class="flex-1">
                            <div class="text-[9px] font-bold text-slate-500 uppercase tracking-wider mb-1">
                                MITRA UTAMA DU/DI
                            </div>
                            <div class="flex flex-wrap gap-1.5">
                                @forelse($mitraList as $mitra)
                                <span class="inline-block px-2.5 py-1 bg-slate-100/90 text-slate-700 text-[11px] font-medium rounded-lg">
                                    {{ $mitra }}
                                </span>
                                @empty
                                <span class="text-[11px] text-slate-500 italic">Belum ada mitra utama</span>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Item 4: Quota & Progress Bar -->
                    <div class="pt-1">
                        <div class="flex items-center justify-between text-xs mb-1.5">
                        <span class="text-slate-500 font-medium">Penempatan DU/DI:</span>
                            <span class="font-extrabold text-slate-900">{{ $kuotaTerisi }} / {{ $kuotaTotal }} siswa</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                            <div class="h-2 rounded-full transition-all duration-500" :style="`width: {{ $persen }}%; background-color: ${cardBadgeColor({{ $jurusan->id }}, '{{ $badgeHex }}')};`"></div>
                        </div>
                        <div class="flex items-center justify-between text-[11px] mt-1.5">
                            <span class="font-semibold text-emerald-600">{{ $kuotaTotal > 0 ? $statusSerap : 'Belum Ada Mitra' }}</span>
                            <span class="text-slate-500">Sisa: {{ $sisaKuota }} slot</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Actions -->
            <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/70 flex flex-wrap items-center gap-2">
                <button type="button" 
                        @click="openKurikulumModal({{ json_encode($jurusan) }})"
                        class="flex-1 min-w-[10rem] py-2 px-2 bg-white hover:bg-slate-100 text-slate-700 text-center text-xs font-semibold border border-slate-200 rounded-xl shadow-2xs transition active:scale-98">
                    Kelola Kurikulum PKL
                </button>

                <button type="button" 
                        @click="openDudiModal({{ json_encode($jurusan) }}, {{ json_encode($jurusan->industris->pluck('id')) }})"
                        class="py-2 px-3 bg-white hover:bg-blue-50 text-blue-600 text-center text-xs font-semibold border border-slate-200 rounded-xl shadow-2xs transition active:scale-98">
                    Daftar DU/DI
                </button>

                <button type="button" 
                        @click="openDetailModal({{ json_encode($jurusan->load(['kaprog', 'rombels', 'industris'])) }})"
                        class="py-2 px-4 bg-[#0f2942] hover:bg-[#1a385c] text-white text-center text-xs font-bold rounded-xl shadow-2xs transition active:scale-98">
                    Detail
                </button>
            </div>
        </div>
        @empty
            <div class="xl:col-span-3 md:col-span-2 bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center text-slate-500">
                <div class="font-bold text-slate-700 text-sm">Tidak ada jurusan yang sesuai</div>
                <div class="text-xs mt-1">Ubah kata kunci atau filter untuk melihat data lainnya.</div>
            </div>
        @endforelse
    </div>

    @if($jurusans->hasPages())
        <x-slide-pagination :paginator="$jurusans" label="jurusan" wrapper-class="px-5 py-4 bg-white border border-slate-200/80 rounded-2xl shadow-2xs" />
    @endif
    <!-- ==================== MODALS ==================== -->

    <!-- Modal 1: Tambah Jurusan -->
    <div x-show="createModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         role="dialog" aria-modal="true" aria-labelledby="jurusan-create-title">
        <!-- Backdrop: Dark overlay without blur to avoid any browser blur leakage -->
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" @click="createModalOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-6">
            <div class="relative z-10 w-full max-w-3xl transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all border border-slate-100">
                <form action="{{ route('admin.jurusan.store') }}" method="POST" x-data="colorPicker('blue')" @submit="saveLastUsed()">
                    @csrf
                    <div class="p-7 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                            <div>
                                <h3 id="jurusan-create-title" class="text-lg font-extrabold text-slate-900">Tambah Program Keahlian Baru</h3>
                                <p class="text-sm text-slate-500">Masukkan identitas konsentrasi keahlian dan Kaprog</p>
                            </div>
                        </div>
                        <button type="button" @click="createModalOpen = false" aria-label="Tutup modal tambah jurusan" class="text-slate-500 hover:text-slate-600 p-2 rounded-xl hover:bg-slate-100 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="p-7 space-y-5 max-h-[72vh] overflow-y-auto">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="jurusan-create-kode" class="block text-sm font-bold text-slate-700 mb-2">Kode Jurusan <span class="text-rose-500">*</span></label>
                                <input id="jurusan-create-kode" type="text" name="kode" required placeholder="Contoh: SIJA" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>

                            <div>
                                <label for="jurusan-create-singkatan" class="block text-sm font-bold text-slate-700 mb-2">Singkatan</label>
                                <input id="jurusan-create-singkatan" type="text" name="singkatan" placeholder="Contoh: SIJA" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>

                            <div class="sm:col-span-2">
                                <label for="jurusan-create-nama" class="block text-sm font-bold text-slate-700 mb-2">Nama Konsentrasi Keahlian <span class="text-rose-500">*</span></label>
                                <input id="jurusan-create-nama" type="text" name="nama" required placeholder="Contoh: Sistem Informatika Jaringan dan Aplikasi" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>

                            <div>
                                <label for="jurusan-create-bidang" class="block text-sm font-bold text-slate-700 mb-2">Bidang Keahlian <span class="text-rose-500">*</span></label>
                                <input id="jurusan-create-bidang" type="text" name="bidang" required placeholder="Contoh: Teknologi Informasi & Komunikasi" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>

                            <div x-data="kaprogPicker(false)" @click.outside="open = false" class="relative">
                                <label for="kaprog-search-create" class="block text-sm font-bold text-slate-700 mb-2">Kepala Program Keahlian (Kaprog)</label>
                                <input type="hidden" name="kaprog_guru_id" :value="selected">
                                <input id="kaprog-search-create" type="search" x-model="query" @focus="open = true" @keydown.escape="open = false" autocomplete="off" placeholder="Cari nama atau NIP guru..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                                <div x-show="open" x-cloak class="absolute z-30 mt-1 w-full overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">
                                    <button type="button" @click="choose('', '')" class="w-full px-4 py-3 text-left text-sm text-slate-500 hover:bg-slate-50">Tidak ada Kaprog</button>
                                    <div class="max-h-56 overflow-y-auto p-1">
                                        <template x-for="guru in filtered" :key="guru.id">
                                            <button type="button" @click="choose(guru.id, guru.nama)" class="flex w-full items-center justify-between gap-3 rounded-lg px-3 py-3 text-left text-sm hover:bg-sky-50">
                                                <span class="font-semibold text-slate-800" x-text="guru.nama"></span>
                                                <span class="shrink-0 text-xs text-slate-500" x-text="guru.nip || 'NIP tidak tersedia'"></span>
                                            </button>
                                        </template>
                                        <div x-show="filtered.length === 0" class="px-3 py-3 text-sm text-slate-500">Guru tidak ditemukan.</div>
                                    </div>
                                </div>
                            </div>


                            <div class="sm:col-span-2">
                                <label for="badge-color-hex" class="block text-sm font-bold text-slate-700 mb-2">Warna Badge</label>
                                <input type="hidden" name="badge_color" :value="hex">
                                <div class="w-full rounded-xl border border-slate-200 bg-white p-3 shadow-sm">
                                    <div class="block">
                                        <div class="min-w-0">
                                            <div class="relative block h-36 cursor-crosshair overflow-hidden rounded-md" :style="`background-color: hsl(${hue}, 100%, 50%); background-image: linear-gradient(to top, #000, transparent), linear-gradient(to right, #fff, transparent)`" @click="pick($event)" role="slider" aria-label="Pilih saturasi dan kecerahan warna" :aria-valuetext="Math.round(sat) + '% saturasi, ' + Math.round(value) + '% kecerahan'" tabindex="0" @keydown.enter.prevent="pickKeyboard()" @keydown.space.prevent="pickKeyboard()" @keydown.arrow-left.prevent="sat = Math.max(0, sat - 5); syncFromHsv()" @keydown.arrow-right.prevent="sat = Math.min(100, sat + 5); syncFromHsv()" @keydown.arrow-up.prevent="value = Math.min(100, value + 5); syncFromHsv()" @keydown.arrow-down.prevent="value = Math.max(0, value - 5); syncFromHsv()">
                                                <span class="absolute h-3 w-3 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white shadow ring-1 ring-slate-900/40" :style="`left: ${sat}%; top: ${100 - value}%;`"></span>
                                            </div>
<input type="range" min="0" max="360" x-model.number="hue" @input="syncFromHsv()" class="mt-2 h-3 w-full cursor-pointer appearance-none rounded-full" :style="`background: linear-gradient(to right, hsl(0 100% 50%), hsl(60 100% 50%), hsl(120 100% 50%), hsl(180 100% 50%), hsl(240 100% 50%), hsl(300 100% 50%), hsl(360 100% 50%));`" aria-label="Pilih rona warna">
                                        </div>
                                    </div>
                                    <div class="mt-3 flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">
                                        <span class="font-mono text-[11px] font-bold uppercase text-slate-500">HEX</span>
                                        <input id="badge-color-hex" type="text" x-model="hex" @input="normalizeHex()" maxlength="7" pattern="#[0-9A-Fa-f]{6}" class="min-w-0 flex-1 border-0 bg-transparent p-0 font-mono text-xs font-bold uppercase text-slate-700 outline-none focus:ring-0" aria-label="Kode warna hex">
                                        <button type="button" @click="copyColor()" class="flex h-8 w-8 items-center justify-center rounded-md bg-white text-slate-500 shadow-sm transition hover:text-slate-900" aria-label="Salin kode warna"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 8V6a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2h-2M6 8h8a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2v-8a2 2 0 012-2z"/></svg></button>
                                    </div>
                                    <div class="mt-3 text-[11px] font-semibold text-slate-500">Last Used</div>
                                    <div class="mt-1 flex items-center gap-2" aria-label="Warna terakhir digunakan">
                                        <template x-if="lastUsed.length === 0"><span class="text-[11px] text-slate-500">Belum ada warna tersimpan</span></template>
                                        <template x-for="color in lastUsed" :key="color">
                                            <button type="button" @click="setHex(color)" class="h-7 w-7 rounded-md border border-slate-200 transition hover:scale-110" :style="`background-color: ${color}`" :aria-label="`Gunakan warna ${color}`"></button>
                                        </template>
                                    </div>
                                </div>
                                <p class="mt-2 text-[11px] text-slate-500">Klik pratinjau untuk memilih warna, atau masukkan kode HEX.</p>
                            </div>


                        </div>
                    </div>

                    <div class="p-7 bg-slate-50/70 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" @click="createModalOpen = false" class="px-5 py-3 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 rounded-xl text-sm font-semibold transition">
                            Batal
                        </button>
                        <button type="submit" class="px-6 py-3 bg-[#0f2942] hover:bg-[#1a385c] text-white rounded-xl text-sm font-bold shadow-xs transition">
                            Simpan Jurusan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal 2: Detail Jurusan -->
    <div x-show="detailModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         role="dialog" aria-modal="true" aria-labelledby="jurusan-detail-title">
        <!-- Backdrop: Dark overlay without blur to guarantee crystal clear modal rendering -->
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" @click="detailModalOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-6">
            <div class="relative z-10 w-full max-w-2xl transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all">
                <div class="p-6">
                    <div class="flex items-start justify-between border-b border-slate-100 pb-4">
                        <div class="flex items-start gap-3">
                            <div class="w-12 h-12 rounded-xl bg-[#0f2942] text-white font-black text-base flex items-center justify-center shrink-0 shadow-xs"
                                 x-text="activeJurusan?.kode">
                            </div>
                            <div>
                                <h3 id="jurusan-detail-title" class="font-extrabold text-slate-900 text-lg" x-text="activeJurusan?.nama"></h3>
                                <div class="text-xs text-slate-500 mt-0.5" x-text="activeJurusan?.bidang"></div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200"
                                  x-text="activeJurusan?.kode"></span>
                            <button type="button" @click="detailModalOpen = false" aria-label="Tutup detail jurusan" class="text-slate-500 hover:text-slate-600 text-xl font-bold ml-2 p-2 rounded-xl hover:bg-slate-100 transition">&times;</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">
                                KEPALA PROGRAM KEAHLIAN
                            </div>
                            <div class="text-xs font-bold text-slate-900" x-text="activeJurusan?.kaprog ? activeJurusan.kaprog.nama : 'Belum Ditentukan'"></div>
                            <div class="text-[11px] text-slate-500 mt-1" x-text="activeJurusan?.kaprog ? 'NIP: ' + activeJurusan.kaprog.nip : ''"></div>
                            <div class="text-[11px] text-slate-500" x-text="activeJurusan?.kaprog?.email ? 'Email: ' + activeJurusan.kaprog.email : ''"></div>
                        </div>

                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">
                                KUOTA &amp; KETERSEDIAAN
                            </div>
                            <div class="text-xs font-bold text-slate-900">
                                <span x-text="activeJurusan?.kuota_terisi_aktual || 0"></span> / <span x-text="activeJurusan?.kuota_industri_aktual || 0"></span> Siswa Terplotting
                            </div>
                            <div class="text-[11px] text-emerald-600 font-semibold mt-1">
                                Sisa Slot Tersedia: <span x-text="Math.max(0, (activeJurusan?.kuota_industri_aktual || 0) - (activeJurusan?.kuota_terisi_aktual || 0))"></span>
                            </div>
                        </div>

                        <div class="sm:col-span-2 bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">
                                DAFTAR ROMBONGAN BELAJAR (ROMBEL) TINGKAT XII
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="rombel in (activeJurusan?.rombels || []).filter(rombel => rombel.tingkat === 'XII' && (rombel.status || 'aktif') === 'aktif')" :key="rombel.id">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-200 text-slate-800 text-xs font-medium rounded-lg shadow-2xs">
                                        <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                        <span x-text="rombel.nama_kode"></span>
                                        <span class="text-[11px] text-slate-500" x-text="'(' + rombel.tahun_ajaran + ')'"></span>
                                    </span>
                                </template>
                                <span x-show="!(activeJurusan?.rombels || []).some(rombel => rombel.tingkat === 'XII' && (rombel.status || 'aktif') === 'aktif')" class="text-xs text-slate-500 italic">Belum ada rombel terdaftar.</span>
                            </div>
                        </div>

                        <div class="sm:col-span-2 bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">
                                CAPAIAN PEMBELAJARAN KURIKULUM MERDEKA (PKL)
                            </div>
                            <p class="text-xs text-slate-700 leading-relaxed" x-text="activeJurusan?.capaian_kurikulum || 'Belum diisi capaian kurikulum PKL.'"></p>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-50 px-6 py-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100">
                    <!-- Hapus Jurusan -->
                    <form :action="'/admin/jurusan/' + activeJurusan?.id" method="POST" onsubmit="return window.confirmDeleteAction(this, 'Hapus jurusan ini secara permanen? Semua rombel, siswa, akun siswa, pengajuan PKL, jurnal, absensi, dan penilaian yang terkait juga akan dihapus. Tindakan ini tidak dapat dibatalkan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="flex items-center gap-1.5 px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-bold rounded-xl transition shadow-2xs">
                            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span>Hapus Jurusan</span>
                        </button>
                    </form>

                    <div class="flex items-center gap-2">
                        <button type="button" @click="openEditModal(activeJurusan)" class="px-4 py-2 bg-white border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl hover:bg-slate-100">
                            Edit Jurusan
                        </button>
                        <button type="button" @click="detailModalOpen = false" class="px-4 py-2 bg-[#0f2942] hover:bg-[#1a385c] text-white text-xs font-bold rounded-xl shadow-xs">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal 3: Edit Jurusan -->
    <div x-show="editModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         role="dialog" aria-modal="true" aria-labelledby="jurusan-edit-title">
         <div class="fixed inset-0 bg-slate-900/60 transition-opacity" @click="closeEditModal()"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-6">
            <div class="relative z-10 w-full max-w-xl transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all">
                <form :action="'/admin/jurusan/' + editForm.id" method="POST" x-data="editColorPicker()" @submit="saveLastUsed()">
                    @csrf
                    @method('PUT')
                    <div class="p-6">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 id="jurusan-edit-title" class="font-extrabold text-slate-900 text-base">Edit Program Keahlian</h3>
                                    <p class="text-xs text-slate-500">Perbarui informasi jurusan dan kaprog</p>
                                </div>
                            </div>
                             <button type="button" @click="closeEditModal()" aria-label="Tutup modal edit jurusan" class="text-slate-500 hover:text-slate-600 text-xl font-bold p-2 rounded-xl hover:bg-slate-100 transition">&times;</button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label for="jurusan-edit-kode" class="block text-sm font-bold text-slate-700 mb-2">Kode Jurusan *</label>
                                <input id="jurusan-edit-kode" type="text" name="kode" x-model="editForm.kode" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>

                            <div>
                                <label for="jurusan-edit-singkatan" class="block text-sm font-bold text-slate-700 mb-2">Singkatan</label>
                                <input id="jurusan-edit-singkatan" type="text" name="singkatan" x-model="editForm.singkatan" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>

                            <div class="md:col-span-2">
                                <label for="jurusan-edit-nama" class="block text-sm font-bold text-slate-700 mb-2">Nama Konsentrasi Keahlian *</label>
                                <input id="jurusan-edit-nama" type="text" name="nama" x-model="editForm.nama" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>

                            <div>
                                <label for="jurusan-edit-bidang" class="block text-sm font-bold text-slate-700 mb-2">Bidang Keahlian *</label>
                                <input id="jurusan-edit-bidang" type="text" name="bidang" x-model="editForm.bidang" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>

                            <div x-data="kaprogPicker(true)" @click.outside="open = false" class="relative">
                                <label for="kaprog-search-edit" class="block text-sm font-bold text-slate-700 mb-2">Kepala Program (Kaprog)</label>
                                <input type="hidden" name="kaprog_guru_id" :value="selected">
                                <input id="kaprog-search-edit" type="search" x-model="query" @focus="open = true" @keydown.escape="open = false" autocomplete="off" placeholder="Cari nama atau NIP guru..." class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                                <div x-show="open" x-cloak class="absolute z-30 mt-1 w-full overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">
                                    <button type="button" @click="choose('', '')" class="w-full px-3 py-2.5 text-left text-xs text-slate-500 hover:bg-slate-50">Tidak ada Kaprog</button>
                                    <div class="max-h-52 overflow-y-auto p-1">
                                        <template x-for="guru in filtered" :key="guru.id">
                                            <button type="button" @click="choose(guru.id, guru.nama)" class="flex w-full items-center justify-between gap-3 rounded-lg px-3 py-2.5 text-left text-xs hover:bg-sky-50">
                                                <span class="font-semibold text-slate-800" x-text="guru.nama"></span>
                                                <span class="shrink-0 text-[11px] text-slate-500" x-text="guru.nip || 'NIP tidak tersedia'"></span>
                                            </button>
                                        </template>
                                        <div x-show="filtered.length === 0" class="px-3 py-3 text-xs text-slate-500">Guru tidak ditemukan.</div>
                                    </div>
                                </div>
                            </div>


                            <div class="md:col-span-2">
                                <label for="edit-badge-color-hex" class="block text-xs font-bold text-slate-700 mb-2">Warna Badge</label>
                                <input type="hidden" name="badge_color" :value="hex">
                                <div class="w-full rounded-xl border border-slate-200 bg-white p-2.5 shadow-sm">
                                    <div class="flex gap-3">
                                        <div class="min-w-0 flex-1"><div class="relative block h-36 cursor-crosshair overflow-hidden rounded-md" :style="`background-color: hsl(${hue}, 100%, 50%); background-image: linear-gradient(to top, #000, transparent), linear-gradient(to right, #fff, transparent)`" @click="pick($event)" role="slider" aria-label="Pilih saturasi dan kecerahan warna edit" :aria-valuetext="Math.round(sat) + '% saturasi, ' + Math.round(value) + '% kecerahan'" tabindex="0" @keydown.enter.prevent="pickKeyboard()" @keydown.space.prevent="pickKeyboard()" @keydown.arrow-left.prevent="sat = Math.max(0, sat - 5); syncFromHsv()" @keydown.arrow-right.prevent="sat = Math.min(100, sat + 5); syncFromHsv()" @keydown.arrow-up.prevent="value = Math.min(100, value + 5); syncFromHsv()" @keydown.arrow-down.prevent="value = Math.max(0, value - 5); syncFromHsv()"><span class="absolute h-3 w-3 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white shadow ring-1 ring-slate-900/40" :style="`left: ${sat}%; top: ${100 - value}%;`"></span></div><input type="range" min="0" max="360" x-model.number="hue" @input="syncFromHsv()" class="mt-2 h-3 w-full cursor-pointer appearance-none rounded-full" :style="`background: linear-gradient(to right, hsl(0 100% 50%), hsl(60 100% 50%), hsl(120 100% 50%), hsl(180 100% 50%), hsl(240 100% 50%), hsl(300 100% 50%), hsl(360 100% 50%));`" aria-label="Pilih rona warna"></div>
                                    </div>
                                    <div class="mt-3 flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2"><span class="font-mono text-[11px] font-bold text-slate-500">HEX</span><input id="edit-badge-color-hex" type="text" x-model="hex" @input="syncColor()" maxlength="7" pattern="#[0-9A-Fa-f]{6}" class="min-w-0 flex-1 border-0 bg-transparent p-0 font-mono text-xs font-bold uppercase text-slate-700 outline-none focus:ring-0"><button type="button" @click="copyColor()" class="flex h-8 w-8 items-center justify-center rounded-md bg-white text-slate-500 shadow-sm" aria-label="Salin kode warna edit"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 8V6a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2h-2M6 8h8a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2v-8a2 2 0 012-2z"/></svg></button></div>
                                    <div class="mt-3 text-[11px] font-semibold text-slate-500">Last Used</div><div class="mt-1 flex items-center gap-2" aria-label="Warna terakhir digunakan"><template x-if="lastUsed.length === 0"><span class="text-[11px] text-slate-500">Belum ada warna tersimpan</span></template><template x-for="color in lastUsed" :key="color"><button type="button" @click="setHex(color)" class="h-7 w-7 rounded-md border border-slate-200 transition hover:scale-110" :style="`background-color: ${color}`" :aria-label="`Gunakan warna ${color}`"></button></template></div>
                                </div>
                            </div>


                        </div>
                    </div>

                    <div class="bg-slate-50 px-6 py-4 flex items-center justify-end gap-2 border-t border-slate-100">
                         <button type="button" @click="closeEditModal()" class="px-4 py-2 bg-white border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl hover:bg-slate-100">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-[#0f2942] hover:bg-[#1a385c] text-white text-xs font-bold rounded-xl shadow-xs">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal 4: Kelola Kurikulum PKL -->
    <div x-show="kurikulumModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         role="dialog" aria-modal="true" aria-labelledby="jurusan-kurikulum-title">
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" @click="kurikulumModalOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-6">
            <div class="relative z-10 w-full max-w-lg transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all">
                <form :action="'/admin/jurusan/' + activeKurikulumJurusan?.id + '/kurikulum'" method="POST">
                    @csrf
                    <div class="p-6">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 id="jurusan-kurikulum-title" class="font-extrabold text-slate-900 text-base">Kelola Kurikulum PKL</h3>
                                    <p class="text-xs text-slate-500" x-text="activeKurikulumJurusan?.nama"></p>
                                </div>
                            </div>
                            <button type="button" @click="kurikulumModalOpen = false" aria-label="Tutup modal kurikulum" class="text-slate-500 hover:text-slate-600 text-xl font-bold p-2 rounded-xl hover:bg-slate-100 transition">&times;</button>
                        </div>

                        <div class="mt-4 space-y-4">
                            <div class="p-3 bg-blue-50/70 border border-blue-100 rounded-xl text-xs text-blue-700 leading-relaxed">
                                Standar capaian pembelajaran Praktik Kerja Lapangan (PKL) mengacu pada Kepmendikbudristek Spektrum Kurikulum Merdeka SMK/MAK.
                            </div>

                            <div>
                                <label for="jurusan-kurikulum-text" class="block text-sm font-bold text-slate-700 mb-2.5">
                                    Capaian Pembelajaran (CP) &amp; Kompetensi Wajib PKL
                                </label>
                                <textarea id="jurusan-kurikulum-text" name="capaian_kurikulum" 
                                          rows="5" 
                                          x-model="kurikulumText"
                                          required
                                          class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 leading-relaxed"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 px-6 py-4 flex items-center justify-end gap-2 border-t border-slate-100">
                        <button type="button" @click="kurikulumModalOpen = false" class="px-4 py-2 bg-white border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl hover:bg-slate-100">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-[#0f2942] hover:bg-[#1a385c] text-white text-xs font-bold rounded-xl shadow-xs">
                            Simpan Kurikulum
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal 5: Daftar DU/DI -->
    <div x-show="dudiModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         role="dialog" aria-modal="true" aria-labelledby="jurusan-dudi-title">
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" @click="dudiModalOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-6">
            <div class="relative z-10 w-full max-w-xl transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all">
                <form :action="'/admin/jurusan/' + activeDudiJurusan?.id + '/industri'" method="POST">
                    @csrf
                    <div class="p-6">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 id="jurusan-dudi-title" class="font-extrabold text-slate-900 text-base">Daftar Kemitraan DU/DI</h3>
                                    <p class="text-xs text-slate-500" x-text="activeDudiJurusan?.nama"></p>
                                </div>
                            </div>
                            <button type="button" @click="dudiModalOpen = false" aria-label="Tutup modal daftar DU/DI" class="text-slate-500 hover:text-slate-600 text-xl font-bold p-2 rounded-xl hover:bg-slate-100 transition">&times;</button>
                        </div>

                        <div class="mt-4">
                            <p class="text-xs text-slate-500 mb-3">
                                Pilih perusahaan dan institusi industri yang menerima siswa konsentrasi keahlian ini untuk program PKL:
                            </p>

                            <div class="max-h-64 overflow-y-auto space-y-2 pr-2 border border-slate-100 rounded-xl p-3 bg-slate-50/50">
                                @foreach($allIndustris as $ind)
                                <label class="flex items-center justify-between p-2.5 rounded-lg bg-white border border-slate-200 hover:border-blue-300 transition cursor-pointer">
                                    <div class="flex items-center gap-3">
                                        <input type="checkbox" 
                                               name="industri_ids[]" 
                                               value="{{ $ind->id }}"
                                               :checked="selectedIndustriIds.includes({{ $ind->id }})"
                                               class="rounded text-blue-600 focus:ring-blue-500 h-4 w-4">
                                        <div>
                                            <div class="text-xs font-bold text-slate-800">{{ $ind->nama }}</div>
                                            <div class="text-[11px] text-slate-500">{{ Str::limit($ind->alamat, 45) }}</div>
                                        </div>
                                    </div>
                                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">
                                        Kuota: {{ $ind->kuota }} Siswa
                                    </span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 px-6 py-4 flex items-center justify-end gap-2 border-t border-slate-100">
                        <button type="button" @click="dudiModalOpen = false" class="px-4 py-2 bg-white border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl hover:bg-slate-100">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-[#0f2942] hover:bg-[#1a385c] text-white text-xs font-bold rounded-xl shadow-xs">
                            Simpan Mitra DU/DI
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal 6: Matriks Kemitraan DU/DI -->
    <div x-show="matrixModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         role="dialog" aria-modal="true" aria-labelledby="jurusan-matrix-title">
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" @click="matrixModalOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-6">
            <div class="relative z-10 w-full max-w-4xl transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all">
                <div class="p-6">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h3 id="jurusan-matrix-title" class="font-extrabold text-slate-900 text-base">Matriks Afiliasi Kemitraan DU/DI</h3>
                                <p class="text-xs text-slate-500">Pemetaan konsentrasi keahlian dengan perusahaan mitra industri resmi</p>
                            </div>
                        </div>
                        <button type="button" @click="matrixModalOpen = false" aria-label="Tutup matriks kemitraan" class="text-slate-500 hover:text-slate-600 text-xl font-bold p-2 rounded-xl hover:bg-slate-100 transition">&times;</button>
                    </div>

                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full text-left text-xs border border-slate-200 rounded-xl overflow-hidden">
                            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase text-[11px]">
                                <tr>
                                    <th class="p-3 border-r border-slate-200">Perusahaan Mitra DU/DI</th>
                                    @foreach($jurusans as $j)
                                    <th class="p-3 text-center border-r border-slate-200">{{ $j->kode }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($allIndustris as $ind)
                                <tr class="hover:bg-slate-50/80">
                                    <td class="p-3 font-semibold text-slate-800 border-r border-slate-200">
                                        {{ $ind->nama }}
                                    </td>
                                    @foreach($jurusans as $j)
                                    @php
                                        $isLinked = $ind->jurusans->contains('id', $j->id) || (is_array($j->mitra_utama) && in_array($ind->nama, $j->mitra_utama));
                                    @endphp
                                    <td class="p-3 text-center border-r border-slate-200">
                                        @if($isLinked)
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 font-bold text-xs">
                                            ✓
                                        </span>
                                        @else
                                        <span class="text-slate-300">-</span>
                                        @endif
                                    </td>
                                    @endforeach
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-slate-50 px-6 py-4 flex items-center justify-end border-t border-slate-100">
                    <button type="button" @click="matrixModalOpen = false" class="px-4 py-2 bg-[#0f2942] hover:bg-[#1a385c] text-white text-xs font-bold rounded-xl shadow-xs">
                        Tutup Matriks
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
const BADGE_LEGACY_COLORS = {
    blue: '#3B82F6',
    emerald: '#10B981',
    green: '#10B981',
    red: '#EF4444',
    gray: '#64748B',
    white: '#F8FAFC',
};

function normalizeBadgeHex(value) {
    const raw = String(value || '').trim();
    if (/^#[0-9A-Fa-f]{6}$/.test(raw)) return raw.toUpperCase();
    return BADGE_LEGACY_COLORS[raw.toLowerCase()] || '#3B82F6';
}

function isLightBadgeHex(hex) {
    const value = String(hex || '').replace('#', '');
    if (!/^[0-9a-f]{6}$/i.test(value)) return false;
    const r = parseInt(value.slice(0, 2), 16);
    const g = parseInt(value.slice(2, 4), 16);
    const b = parseInt(value.slice(4, 6), 16);
    return (0.299 * r + 0.587 * g + 0.114 * b) / 255 > 0.85;
}

function badgeHsvToHex(h, s, v) {
    s /= 100;
    v /= 100;
    const c = v * s;
    const x = c * (1 - Math.abs(((h / 60) % 2) - 1));
    const m = v - c;
    let r = 0, g = 0, b = 0;
    if (h < 60) { r = c; g = x; }
    else if (h < 120) { r = x; g = c; }
    else if (h < 180) { g = c; b = x; }
    else if (h < 240) { g = x; b = c; }
    else if (h < 300) { r = x; b = c; }
    else { r = c; b = x; }
    return '#' + [r + m, g + m, b + m].map((n) => Math.round(n * 255).toString(16).padStart(2, '0')).join('').toUpperCase();
}

function badgeHexToRgb(hex) {
    const value = String(hex || '').replace('#', '');
    if (!/^[0-9a-f]{6}$/i.test(value)) return null;
    return { r: parseInt(value.slice(0, 2), 16), g: parseInt(value.slice(2, 4), 16), b: parseInt(value.slice(4, 6), 16) };
}

function badgeRgbToHsv(r, g, b) {
    r /= 255;
    g /= 255;
    b /= 255;
    const max = Math.max(r, g, b), min = Math.min(r, g, b), d = max - min;
    let h = 0;
    if (d) {
        if (max === r) h = 60 * (((g - b) / d) % 6);
        else if (max === g) h = 60 * ((b - r) / d + 2);
        else h = 60 * ((r - g) / d + 4);
        if (h < 0) h += 360;
    }
    return { h, s: max ? (d / max) * 100 : 0, v: max * 100 };
}

function colorPicker(initial = 'blue') {
    const presets = [
        { value: 'blue', label: 'Biru', hex: '#3B82F6' },
        { value: 'emerald', label: 'Hijau', hex: '#10B981' },
        { value: 'red', label: 'Merah', hex: '#EF4444' },
        { value: 'gray', label: 'Abu', hex: '#64748B' },
        { value: 'white', label: 'Putih', hex: '#F8FAFC' },
    ];

    return {
        presets,
        selected: initial,
        lastUsed: JSON.parse(localStorage.getItem('siprak-last-badge-colors') || '[]'),
        hex: normalizeBadgeHex(initial),
        hue: 217,
        sat: 76,
        value: 96,
        init() { this.applyHex(this.hex); },
        pick(event) {
            const rect = event.currentTarget.getBoundingClientRect();
            this.sat = Math.max(0, Math.min(100, ((event.clientX - rect.left) / rect.width) * 100));
            this.value = Math.max(0, Math.min(100, 100 - ((event.clientY - rect.top) / rect.height) * 100));
            this.syncFromHsv();
        },
        pickKeyboard() { this.syncFromHsv(); },
        syncFromHsv() {
            this.hex = badgeHsvToHex(this.hue, this.sat, this.value);
            this.selected = this.presets.find((color) => color.hex === this.hex)?.value || 'custom';
        },
        applyHex(value) {
            const rgb = badgeHexToRgb(value);
            if (!rgb) return;
            const hsv = badgeRgbToHsv(rgb.r, rgb.g, rgb.b);
            this.hue = Math.round(hsv.h);
            this.sat = Math.round(hsv.s);
            this.value = Math.round(hsv.v);
        },
        setHex(value) {
            this.hex = normalizeBadgeHex(value);
            this.selected = this.presets.find((color) => color.hex === this.hex)?.value || 'custom';
            this.applyHex(this.hex);
        },
        setColor(value) { this.setHex(normalizeBadgeHex(value)); },
        saveLastUsed() {
            this.normalizeHex();
            this.lastUsed = [this.hex, ...this.lastUsed.filter((color) => color !== this.hex)].slice(0, 6);
            localStorage.setItem('siprak-last-badge-colors', JSON.stringify(this.lastUsed));
        },
        normalizeHex() {
            let value = String(this.hex || '').trim().toUpperCase();
            if (!value.startsWith('#')) value = '#' + value;
            if (/^#[0-9A-F]{6}$/.test(value)) {
                this.hex = value;
                this.selected = this.presets.find((color) => color.hex === value)?.value || 'custom';
                this.applyHex(value);
            }
        },
        async copyColor() {
            await navigator.clipboard?.writeText(this.hex);
        },
    };
}

function editColorPicker() {
    return {
        presets: [
            { value: 'blue', label: 'Biru', hex: '#3B82F6' },
            { value: 'emerald', label: 'Hijau', hex: '#10B981' },
            { value: 'red', label: 'Merah', hex: '#EF4444' },
            { value: 'gray', label: 'Abu', hex: '#64748B' },
            { value: 'white', label: 'Putih', hex: '#F8FAFC' },
        ],
        lastUsed: JSON.parse(localStorage.getItem('siprak-last-badge-colors') || '[]'),
        hex: '#3B82F6',
        hue: 217,
        sat: 76,
        value: 96,
        pick(event) {
            const rect = event.currentTarget.getBoundingClientRect();
            this.sat = Math.max(0, Math.min(100, ((event.clientX - rect.left) / rect.width) * 100));
            this.value = Math.max(0, Math.min(100, 100 - ((event.clientY - rect.top) / rect.height) * 100));
            this.syncFromHsv();
        },
        pickKeyboard() { this.syncFromHsv(); },
        syncFromHsv() {
            this.hex = badgeHsvToHex(this.hue, this.sat, this.value);
            this.editForm.badge_color = this.hex;
        },
        applyHex(value) {
            const rgb = badgeHexToRgb(value);
            if (!rgb) return;
            const hsv = badgeRgbToHsv(rgb.r, rgb.g, rgb.b);
            this.hue = Math.round(hsv.h);
            this.sat = Math.round(hsv.s);
            this.value = Math.round(hsv.v);
        },
        init() {
            this.applyColor(this.editForm?.badge_color);
            this.$watch('editForm.badge_color', (value) => {
                const normalized = normalizeBadgeHex(value);
                if (normalized !== this.hex) this.applyColor(normalized);
            });
        },
        applyColor(value) {
            this.hex = normalizeBadgeHex(value);
            this.applyHex(this.hex);
        },
        setColor(value) {
            this.applyColor(value);
            this.editForm.badge_color = this.hex;
        },
        setHex(value) {
            this.hex = normalizeBadgeHex(value);
            this.syncColor();
        },
        saveLastUsed() {
            if (!/^#[0-9A-F]{6}$/.test(String(this.hex || ''))) {
                this.hex = normalizeBadgeHex(this.editForm?.badge_color);
            }
            this.editForm.badge_color = this.hex;
            this.lastUsed = [this.hex, ...this.lastUsed.filter((color) => color !== this.hex)].slice(0, 6);
            localStorage.setItem('siprak-last-badge-colors', JSON.stringify(this.lastUsed));
        },
        syncColor() {
            let value = String(this.hex || '').trim().toUpperCase();
            if (!value.startsWith('#')) value = '#' + value;
            if (/^#[0-9A-F]{6}$/.test(value)) {
                this.hex = value;
                this.editForm.badge_color = value;
                this.applyHex(value);
            }
        },
        async copyColor() {
            await navigator.clipboard?.writeText(this.hex);
        },
    };
}

function kaprogPicker(isEdit) {
    const gurus = @js($gurus->map(fn ($guru) => ['id' => $guru->id, 'nama' => $guru->nama, 'nip' => $guru->nip])->values());
    return {
        open: false,
        query: '',
        selected: '',
        gurus,
        get filtered() {
            const query = this.query.trim().toLocaleLowerCase();
            return this.gurus.filter((guru) => [guru.nama, guru.nip].join(' ').toLocaleLowerCase().includes(query));
        },
        init() {
            if (isEdit) {
                this.$watch('$root.editForm.kaprog_guru_id', (value) => {
                    this.selected = value || '';
                    this.query = this.gurus.find((guru) => String(guru.id) === String(value))?.nama || '';
                });
            }
        },
        choose(id, nama) {
            this.selected = id;
            this.query = nama;
            if (isEdit) this.$root.editForm.kaprog_guru_id = id;
            this.open = false;
        },
    };
}

function jurusanApp() {
    return {
        searchQuery: @js(request('search', '')),
        selectedBidang: '{{ request("bidang", "all") }}',
        

        createModalOpen: false,
        detailModalOpen: false,
        editModalOpen: false,
        kurikulumModalOpen: false,
        dudiModalOpen: false,


        activeJurusan: null,
        activeKurikulumJurusan: null,
        kurikulumText: '',
        activeDudiJurusan: null,
        selectedIndustriIds: [],
        editForm: {
            id: null,
            kode: '',
            nama: '',
            singkatan: '',
            bidang: '',
            kaprog_guru_id: '',
            kuota_industri: 100,
            kuota_terisi: 0,
            badge_color: '#3B82F6',
            mitra_utama: '',
            capaian_kurikulum: '',
        },

        cardBadgeColor(jurusanId, fallback) {
            if (this.activeJurusan?.id !== jurusanId) return fallback;
            const value = String(this.editForm.badge_color || '').trim();
            if (!/^#[0-9A-Fa-f]{6}$/.test(value)) return fallback;
            return value;
        },
        cardBadgeAccentColor(jurusanId, fallback) {
            const value = this.cardBadgeColor(jurusanId, fallback);
            return ['#FFFFFF', '#F8FAFC', '#F1F5F9'].includes(value.toUpperCase()) ? '#94A3B8' : value;
        },
        cardBadgeTextColor(jurusanId, fallback) {
            if (this.activeJurusan?.id !== jurusanId) return fallback;
            return isLightBadgeHex(this.cardBadgeColor(jurusanId, '#3B82F6')) ? '#334155' : '#FFFFFF';
        },
        cardBadgeBorderColor(jurusanId, fallback) {
            if (this.activeJurusan?.id !== jurusanId) return fallback;
            return isLightBadgeHex(this.cardBadgeColor(jurusanId, '#3B82F6')) ? '#CBD5E1' : 'transparent';
        },


        openCreateModal() {
            this.createModalOpen = true;
        },

        openDetailModal(jurusan) {
            this.activeJurusan = jurusan;
            this.detailModalOpen = true;
        },

         closeEditModal() {
             this.editModalOpen = false;
             this.activeJurusan = null;
             this.editForm = {
                 id: null,
                 kode: '',
                 nama: '',
                 singkatan: '',
                 bidang: '',
                 kaprog_guru_id: '',
                 kuota_industri: 100,
                 kuota_terisi: 0,
                 badge_color: '#3B82F6',
                 mitra_utama: '',
                 capaian_kurikulum: '',
             };
         },

         openEditModal(jurusan) {
             this.activeJurusan = jurusan;
             this.detailModalOpen = false;
            this.editForm = {
                id: jurusan.id,
                kode: jurusan.kode,
                nama: jurusan.nama,
                singkatan: jurusan.singkatan || jurusan.kode,
                bidang: jurusan.bidang || '',
                kaprog_guru_id: jurusan.kaprog_guru_id || '',
                kuota_industri: jurusan.kuota_industri || 0,
                kuota_terisi: jurusan.kuota_terisi || 0,
                badge_color: normalizeBadgeHex(jurusan.badge_color),
                mitra_utama: Array.isArray(jurusan.mitra_utama) ? jurusan.mitra_utama.join(', ') : (jurusan.mitra_utama || ''),
                capaian_kurikulum: jurusan.capaian_kurikulum || '',
            };
            this.editModalOpen = true;
        },

        openKurikulumModal(jurusan) {
            this.activeKurikulumJurusan = jurusan;
            this.kurikulumText = jurusan.capaian_kurikulum || '';
            this.kurikulumModalOpen = true;
        },

        openDudiModal(jurusan, linkedIds) {
            this.activeDudiJurusan = jurusan;
            this.selectedIndustriIds = linkedIds || [];
            this.dudiModalOpen = true;
        },

    };
}
</script>
@endpush
