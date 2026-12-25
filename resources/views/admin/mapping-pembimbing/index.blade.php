@extends('layouts.admin')

@section('title', 'SIPRAK SMKN 1 GUNUNGPUTRI - Mapping Pembimbing')

@section('content')
<div x-data="mappingApp()" class="space-y-6">

    <!-- Page Header -->
    <div>
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-[#0f2942] tracking-tight">
                    Mapping Pembimbing
                </h1>
                <p class="text-xs text-slate-500 mt-1 max-w-3xl leading-relaxed">
                    Kelola penugasan guru pembimbing untuk siswa yang melaksanakan PKL.
                </p>
            </div>


        </div>
    </div>

    <!-- 3 Summary Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Card 1: TOTAL SISWA PKL -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex items-center justify-between">
            <div>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">TOTAL SISWA PKL</div>
                <div class="text-2xl font-black text-slate-900 mt-1 leading-tight">{{ $totalSiswaPkl }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-100/80">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
        </div>

        <!-- Card 2: SUDAH MEMILIKI PEMBIMBING -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex items-center justify-between">
            <div>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">SUDAH MEMILIKI PEMBIMBING</div>
                <div class="text-2xl font-black text-emerald-600 mt-1 leading-tight">{{ $sudahMemilikiPembimbing }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100/80">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
            </div>
        </div>

        <!-- Card 3: BELUM MEMILIKI PEMBIMBING -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex items-center justify-between">
            <div>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">BELUM MEMILIKI PEMBIMBING</div>
                <div class="text-2xl font-black text-[#d97706] mt-1 leading-tight">{{ $belumMemilikiPembimbing }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 border border-amber-100/80">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
        </div>
    </div>

    @php
        $activeFilterCount = (request('jurusan_id') && request('jurusan_id') !== 'all' ? 1 : 0)
            + (request('rombel_id') && request('rombel_id') !== 'all' ? 1 : 0)
            + (request('guru_id') && request('guru_id') !== 'all' ? 1 : 0)
            + (request('status_mapping') && request('status_mapping') !== 'all' ? 1 : 0);
    @endphp

    <!-- Filters Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-2xs">
        <form action="{{ route('admin.mapping-pembimbing.index') }}" method="GET" id="filterForm"
              class="admin-filter-form admin-toolbar-form"
              x-data="{ filterPanelOpen: false, actionsOpen: false }"
              @keydown.escape.window="filterPanelOpen = false; actionsOpen = false">
            <div class="app-toolbar-row">
                <div class="relative min-w-0 flex-1">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Search"
                           aria-label="Cari mapping pembimbing"
                           class="h-12 w-full rounded-xl border border-slate-200 bg-slate-50/80 pl-10 pr-12 text-xs text-slate-800 placeholder-slate-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 sm:text-sm">
                    <button type="submit"
                            aria-label="Jalankan pencarian"
                            title="Cari"
                            class="absolute right-1.5 top-1/2 inline-flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-lg bg-slate-100 text-slate-500 transition hover:bg-slate-200 hover:text-[#0f2942]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>
                    </button>
                </div>

                <div class="app-toolbar-filter-wrap" @click.outside="filterPanelOpen = false">
                    <button type="button"
                            @click="filterPanelOpen = !filterPanelOpen; actionsOpen = false"
                            aria-controls="mappingFilterPanel"
                            :aria-expanded="filterPanelOpen ? 'true' : 'false'"
                            :aria-label="filterPanelOpen ? 'Tutup filter data' : 'Buka filter data'"
                            :class="filterPanelOpen ? 'border-sky-300 bg-sky-50 text-sky-900 ring-1 ring-sky-300/50' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50'"
                            class="app-toolbar-filter-toggle inline-flex h-12 min-w-12 shrink-0 items-center justify-center gap-2 rounded-xl border px-3 text-xs font-bold transition sm:px-4">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M7 12h10M10 18h4"/>
                        </svg>
                        <span class="hidden sm:inline">Filter</span>
                        @if($activeFilterCount > 0)
                            <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-[#0f2942] px-1.5 text-[10px] font-extrabold text-white">{{ $activeFilterCount }}</span>
                        @endif
                    </button>

                    <div id="mappingFilterPanel"
                         x-cloak
                         :class="{ 'is-open': filterPanelOpen }"
                         class="app-toolbar-panel">
                        <div class="app-toolbar-panel-body">
                            <div class="app-toolbar-filter-grid app-toolbar-filter-grid--four">
                                <div class="app-toolbar-filter-field">
                                    <div class="mb-1.5 text-[11px] font-bold text-slate-500">Konsentrasi Keahlian</div>
                                    @php
                                        $selectedJurusan = $jurusans->firstWhere('id', request('jurusan_id'));
                                        $jurusanLabel = $selectedJurusan ? ($selectedJurusan->kode . ' (' . Str::limit($selectedJurusan->nama, 16) . ')') : 'Semua Jurusan';
                                    @endphp
                                    <div class="relative w-full" x-data="{ open: false }">
                                        <input type="hidden" name="jurusan_id" id="input_jurusan_id" value="{{ request('jurusan_id', 'all') }}">
                                        <button type="button"
                                                @click="open = !open"
                                                aria-haspopup="listbox"
                                                :aria-expanded="open ? 'true' : 'false'"
                                                class="flex h-12 w-full items-center justify-between gap-3 rounded-xl border {{ request('jurusan_id') && request('jurusan_id') != 'all' ? 'border-sky-300 bg-sky-50/90 font-bold text-sky-900 ring-1 ring-sky-300/50' : 'border-slate-200 bg-slate-50/80 font-semibold text-slate-700' }} px-4 text-xs shadow-2xs transition hover:bg-slate-100/70 focus:outline-none">
                                            <span class="truncate text-left">{{ $jurusanLabel }}</span>
                                            <svg class="h-4 w-4 shrink-0 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180 text-sky-600' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>
                                        <div x-show="open"
                                             @click.outside="open = false"
                                             x-cloak
                                             class="absolute left-0 z-50 mt-2 w-full min-w-[220px] max-h-72 overflow-y-auto space-y-1 rounded-2xl border border-slate-200/90 bg-white p-2 shadow-2xl">
                                            <div class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Konsentrasi Keahlian</div>
                                            <button type="button"
                                                    @click="document.getElementById('input_jurusan_id').value = 'all'; document.getElementById('filterForm').submit();"
                                                    class="flex w-full items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-xs font-semibold transition {{ request('jurusan_id', 'all') == 'all' ? 'bg-blue-50 font-bold text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                                                <span>Semua Jurusan</span>
                                                @if(request('jurusan_id', 'all') == 'all')
                                                    <svg class="h-4 w-4 shrink-0 text-blue-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                                @endif
                                            </button>
                                            @foreach($jurusans as $j)
                                                <button type="button"
                                                        @click="document.getElementById('input_jurusan_id').value = '{{ $j->id }}'; document.getElementById('filterForm').submit();"
                                                        class="flex w-full items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-xs transition {{ request('jurusan_id') == $j->id ? 'bg-blue-50 font-bold text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                                                    <span class="truncate">{{ $j->kode }} - {{ $j->nama }}</span>
                                                    @if(request('jurusan_id') == $j->id)
                                                        <svg class="ml-1.5 h-4 w-4 shrink-0 text-blue-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                                    @endif
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="app-toolbar-filter-field">
                                    <div class="mb-1.5 text-[11px] font-bold text-slate-500">Rombongan Belajar</div>
                                    @php
                                        $selectedRombel = $rombels->firstWhere('id', request('rombel_id'));
                                        $rombelLabel = $selectedRombel ? ($selectedRombel->nama_rombel ?: $selectedRombel->nama_kode) : 'Semua Rombel';
                                    @endphp
                                    <div class="relative w-full" x-data="{ open: false }">
                                        <input type="hidden" name="rombel_id" id="input_rombel_id" value="{{ request('rombel_id', 'all') }}">
                                        <button type="button"
                                                @click="open = !open"
                                                aria-haspopup="listbox"
                                                :aria-expanded="open ? 'true' : 'false'"
                                                class="flex h-12 w-full items-center justify-between gap-3 rounded-xl border {{ request('rombel_id') && request('rombel_id') != 'all' ? 'border-sky-300 bg-sky-50/90 font-bold text-sky-900 ring-1 ring-sky-300/50' : 'border-slate-200 bg-slate-50/80 font-semibold text-slate-700' }} px-4 text-xs shadow-2xs transition hover:bg-slate-100/70 focus:outline-none">
                                            <span class="truncate text-left">{{ $rombelLabel }}</span>
                                            <svg class="h-4 w-4 shrink-0 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180 text-sky-600' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>
                                        <div x-show="open"
                                             @click.outside="open = false"
                                             x-cloak
                                             class="absolute left-0 z-50 mt-2 w-full min-w-[220px] max-h-72 overflow-y-auto space-y-1 rounded-2xl border border-slate-200/90 bg-white p-2 shadow-2xl">
                                            <div class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Rombongan Belajar</div>
                                            <button type="button"
                                                    @click="document.getElementById('input_rombel_id').value = 'all'; document.getElementById('filterForm').submit();"
                                                    class="flex w-full items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-xs font-semibold transition {{ request('rombel_id', 'all') == 'all' ? 'bg-blue-50 font-bold text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                                                <span>Semua Rombel</span>
                                                @if(request('rombel_id', 'all') == 'all')
                                                    <svg class="h-4 w-4 shrink-0 text-blue-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                                @endif
                                            </button>
                                            @foreach($rombels as $r)
                                                <button type="button"
                                                        @click="document.getElementById('input_rombel_id').value = '{{ $r->id }}'; document.getElementById('filterForm').submit();"
                                                        class="flex w-full items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-xs transition {{ request('rombel_id') == $r->id ? 'bg-blue-50 font-bold text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                                                    <span class="truncate">{{ $r->nama_rombel ?: $r->nama_kode }}</span>
                                                    @if(request('rombel_id') == $r->id)
                                                        <svg class="ml-1.5 h-4 w-4 shrink-0 text-blue-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                                    @endif
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="app-toolbar-filter-field">
                                    <div class="mb-1.5 text-[11px] font-bold text-slate-500">Guru Pembimbing</div>
                                    @php
                                        $selectedGuru = $gurus->firstWhere('id', request('guru_id'));
                                        $guruLabel = $selectedGuru ? Str::limit($selectedGuru->nama, 18) : 'Semua Pembimbing';
                                    @endphp
                                    <div class="relative w-full" x-data="{ open: false }">
                                        <input type="hidden" name="guru_id" id="input_guru_id" value="{{ request('guru_id', 'all') }}">
                                        <button type="button"
                                                @click="open = !open"
                                                aria-haspopup="listbox"
                                                :aria-expanded="open ? 'true' : 'false'"
                                                class="flex h-12 w-full items-center justify-between gap-3 rounded-xl border {{ request('guru_id') && request('guru_id') != 'all' ? 'border-sky-300 bg-sky-50/90 font-bold text-sky-900 ring-1 ring-sky-300/50' : 'border-slate-200 bg-slate-50/80 font-semibold text-slate-700' }} px-4 text-xs shadow-2xs transition hover:bg-slate-100/70 focus:outline-none">
                                            <span class="truncate text-left">{{ $guruLabel }}</span>
                                            <svg class="h-4 w-4 shrink-0 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180 text-sky-600' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>
                                        <div x-show="open"
                                             @click.outside="open = false"
                                             x-cloak
                                             class="absolute left-0 z-50 mt-2 w-full min-w-[220px] max-h-72 overflow-y-auto space-y-1 rounded-2xl border border-slate-200/90 bg-white p-2 shadow-2xl">
                                            <div class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Guru Pembimbing</div>
                                            <button type="button"
                                                    @click="document.getElementById('input_guru_id').value = 'all'; document.getElementById('filterForm').submit();"
                                                    class="flex w-full items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-xs font-semibold transition {{ request('guru_id', 'all') == 'all' ? 'bg-blue-50 font-bold text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                                                <span>Semua Pembimbing</span>
                                                @if(request('guru_id', 'all') == 'all')
                                                    <svg class="h-4 w-4 shrink-0 text-blue-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                                @endif
                                            </button>
                                            @foreach($gurus as $g)
                                                <button type="button"
                                                        @click="document.getElementById('input_guru_id').value = '{{ $g->id }}'; document.getElementById('filterForm').submit();"
                                                        class="flex w-full items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-xs transition {{ request('guru_id') == $g->id ? 'bg-blue-50 font-bold text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                                                    <span class="truncate">{{ $g->nama }}</span>
                                                    @if(request('guru_id') == $g->id)
                                                        <svg class="ml-1.5 h-4 w-4 shrink-0 text-blue-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                                    @endif
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="app-toolbar-filter-field">
                                    <div class="mb-1.5 text-[11px] font-bold text-slate-500">Status Pemetaan</div>
                                    @php
                                        $mappingStatuses = [
                                            'sudah' => 'Sudah Dipetakan',
                                            'belum' => 'Belum Dipetakan'
                                        ];
                                        $statusLabel = request('status_mapping') && isset($mappingStatuses[request('status_mapping')]) ? $mappingStatuses[request('status_mapping')] : 'Semua Status';
                                    @endphp
                                    <div class="relative w-full" x-data="{ open: false }">
                                        <input type="hidden" name="status_mapping" id="input_status_mapping" value="{{ request('status_mapping', 'all') }}">
                                        <button type="button"
                                                @click="open = !open"
                                                aria-haspopup="listbox"
                                                :aria-expanded="open ? 'true' : 'false'"
                                                class="flex h-12 w-full items-center justify-between gap-3 rounded-xl border {{ request('status_mapping') && request('status_mapping') != 'all' ? 'border-sky-300 bg-sky-50/90 font-bold text-sky-900 ring-1 ring-sky-300/50' : 'border-slate-200 bg-slate-50/80 font-semibold text-slate-700' }} px-4 text-xs shadow-2xs transition hover:bg-slate-100/70 focus:outline-none">
                                            <span class="truncate text-left">{{ $statusLabel }}</span>
                                            <svg class="h-4 w-4 shrink-0 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180 text-sky-600' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>
                                        <div x-show="open"
                                             @click.outside="open = false"
                                             x-cloak
                                             class="absolute left-0 z-50 mt-2 w-full min-w-[220px] max-h-72 overflow-y-auto space-y-1 rounded-2xl border border-slate-200/90 bg-white p-2 shadow-2xl">
                                            <div class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Status Pemetaan</div>
                                            <button type="button"
                                                    @click="document.getElementById('input_status_mapping').value = 'all'; document.getElementById('filterForm').submit();"
                                                    class="flex w-full items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-xs font-semibold transition {{ request('status_mapping', 'all') == 'all' ? 'bg-blue-50 font-bold text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                                                <span>Semua Status</span>
                                                @if(request('status_mapping', 'all') == 'all')
                                                    <svg class="h-4 w-4 shrink-0 text-blue-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                                @endif
                                            </button>
                                            @foreach($mappingStatuses as $val => $txt)
                                                <button type="button"
                                                        @click="document.getElementById('input_status_mapping').value = '{{ $val }}'; document.getElementById('filterForm').submit();"
                                                        class="flex w-full items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-xs transition {{ request('status_mapping') == $val ? 'bg-blue-50 font-bold text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                                                    <span class="inline-flex items-center gap-2 truncate">
                                                        <span class="h-2 w-2 shrink-0 rounded-full {{ $val === 'sudah' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                                        <span class="truncate">{{ $txt }}</span>
                                                    </span>
                                                    @if(request('status_mapping') == $val)
                                                        <svg class="ml-1.5 h-4 w-4 shrink-0 text-blue-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                                    @endif
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <a href="{{ route('admin.mapping-pembimbing.index') }}"
                               class="app-toolbar-reset"
                               aria-label="Reset filter"
                               title="Reset filter">
                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011 1h16a1 1 0 011 1v2.586a1 1 0 00-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                                </svg>
                                <span>Reset Filter</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="hidden shrink-0 items-center gap-2.5 xl:flex">
                    <x-ui.export-button :href="route('admin.mapping-pembimbing.export', request()->query())" />
                    <button type="button"
                            @click="openCreateModal()"
                            class="h-12 min-w-[160px] shrink-0 inline-flex items-center justify-center gap-2 px-5 whitespace-nowrap bg-[#0f2942] hover:bg-[#1a385c] text-white rounded-xl text-xs font-bold shadow-xs transition active:scale-98">
                        <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah Mapping</span>
                    </button>
                </div>

                <div class="relative shrink-0 xl:hidden" @click.outside="actionsOpen = false">
                    <button type="button"
                            @click="actionsOpen = !actionsOpen; filterPanelOpen = false"
                            aria-controls="mappingActionsMenu"
                            :aria-expanded="actionsOpen ? 'true' : 'false'"
                            aria-label="Menu aksi"
                            :class="actionsOpen ? 'border-sky-300 bg-sky-50 text-sky-900' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50'"
                            class="inline-flex h-12 min-w-12 shrink-0 items-center justify-center gap-2 rounded-xl border px-3 text-xs font-bold transition sm:px-4">
                        <svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 6a2 2 0 110-4 2 2 0 010 4zm0 8a2 2 0 110-4 2 2 0 010 4zm0 8a2 2 0 110-4 2 2 0 010 4z"/>
                        </svg>
                        <span class="hidden sm:inline">Aksi</span>
                    </button>
                    <div id="mappingActionsMenu"
                         x-show="actionsOpen"
                         x-cloak
                         class="absolute right-0 z-50 mt-2 w-60 space-y-1 rounded-2xl border border-slate-200 bg-white p-1.5 shadow-xl">
                        <x-ui.export-button :href="route('admin.mapping-pembimbing.export', request()->query())" size="sm" align="start" class="w-full" />
                        <button type="button" @click="actionsOpen = false; openCreateModal()" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-left text-xs font-bold text-[#0f2942] transition hover:bg-slate-50">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Tambah Mapping</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!-- Table Section -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <!-- Table Header Bar -->
        <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div class="flex items-center gap-2.5">
                <h3 class="font-extrabold text-slate-900 text-sm">Daftar Penugasan Siswa PKL</h3>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-slate-100 text-slate-600 border border-slate-200">
                    {{ $pengajuans->total() }} Siswa Tampil
                </span>
            </div>
        </div>

        <!-- Responsive Table -->
        <div class="overflow-x-auto">
            <table class="min-w-[1050px] w-full text-left text-xs">
                <thead class="bg-slate-50/70 border-b border-slate-200 text-slate-400 font-bold uppercase text-[10px] tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4 text-slate-400 w-12">NO</th>
                        <th class="py-3.5 px-4">SISWA</th>
                        <th class="py-3.5 px-4">NIS</th>
                        <th class="py-3.5 px-4">ROMBEL</th>
                        <th class="py-3.5 px-4">JURUSAN</th>
                        <th class="py-3.5 px-4">INDUSTRI</th>
                        <th class="py-3.5 px-4">PEMBIMBING</th>
                        <th class="py-3.5 px-4">TANGGAL MULAI</th>
                        <th class="py-3.5 px-4 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pengajuans as $index => $p)
                    @php
                        $siswa = $p->siswa;
                        $penugasan = $p->penugasan;
                        $guru = $penugasan ? $penugasan->pembimbing : null;
                        $isMapped = $guru !== null;

                        // Avatar bg colors for initials
                        $avatarBgs = [
                            'bg-sky-100 text-sky-700',
                            'bg-emerald-100 text-emerald-700',
                            'bg-amber-100 text-amber-700',
                            'bg-purple-100 text-purple-700',
                            'bg-rose-100 text-rose-700',
                            'bg-indigo-100 text-indigo-700'
                        ];
                        $avatarClass = $avatarBgs[$index % count($avatarBgs)];

                        $kodePengajuan = $p->kode_pengajuan;
                    @endphp
                    <tr class="hover:bg-slate-50/60 transition">
                        <!-- NO -->
                        <td class="py-3.5 px-4 font-semibold text-slate-400">
                            {{ ($pengajuans->currentPage() - 1) * $pengajuans->perPage() + $index + 1 }}
                        </td>

                        <!-- SISWA -->
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full {{ $avatarClass }} font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ $siswa?->initials ?? '-' }}
                                </div>
                                <div>
                                    <div class="font-bold text-slate-900 leading-tight">
                                        {{ $siswa?->nama ?? '-' }}
                                    </div>
                                    @if($isMapped)
                                    <div class="text-[10px] text-slate-400 mt-0.5 font-mono">
                                        Pengajuan: {{ $kodePengajuan ?: '-' }}
                                    </div>
                                    @else
                                    <div class="text-[10px] text-amber-600 font-semibold mt-0.5">
                                        Menunggu Penetapan Guru
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <!-- NIS -->
                        <td class="py-3.5 px-4 font-semibold text-slate-700">
                            {{ $siswa ? $siswa->nis : '-' }}
                        </td>

                        <!-- ROMBEL -->
                        <td class="py-3.5 px-4">
                            @if($siswa && $siswa->rombel)
                            <span class="inline-block px-2.5 py-1 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                {{ $siswa->rombel->nama_rombel ?: $siswa->rombel->nama_kode }}
                            </span>
                            @else
                            <span class="text-slate-400">-</span>
                            @endif
                        </td>

                        <!-- JURUSAN -->
                        <td class="py-3.5 px-4 font-semibold text-slate-700">
                            {{ $siswa?->jurusan?->kode ?? '-' }}
                        </td>

                        <!-- INDUSTRI -->
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                <span class="font-semibold text-slate-800">{{ $p->industri ? $p->industri->nama : '-' }}</span>
                            </div>
                        </td>

                        <!-- PEMBIMBING -->
                        <td class="py-3.5 px-4">
                            @if($isMapped)
                            <div>
                                <div class="flex items-center gap-1.5 font-bold text-slate-900 leading-tight">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                                    <span>{{ $guru->nama }}</span>
                                </div>
                                <div class="text-[10px] text-slate-400 mt-0.5">
                                    NIP. {{ $guru->nip ?: '-' }}
                                </div>
                            </div>
                            @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                <svg class="w-3 h-3 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                </svg>
                                <span>Belum Dipetakan</span>
                            </span>
                            @endif
                        </td>

                        <!-- TANGGAL MULAI -->
                        <td class="py-3.5 px-4 {{ !$isMapped ? 'text-slate-400 italic' : 'text-slate-700 font-medium' }}">
                            @if($penugasan && $penugasan->tanggal_mulai)
                                {{ $penugasan->tanggal_mulai->format('d F Y') }}
                            @elseif($p->tanggal_mulai)
                                {{ $p->tanggal_mulai->format('d F Y') }}
                            @else
                                -
                            @endif
                        </td>

                        <!-- AKSI -->
                        <td class="py-3.5 px-4 text-center">
                            @if($isMapped)
                            <div class="flex items-center justify-center gap-1.5">
                                <!-- View Detail -->
                                <button type="button"
                                        @click="openDetailModal({{ json_encode($p->load(['siswa.rombel', 'siswa.jurusan', 'industri', 'penugasan.pembimbing'])) }})"
                                        aria-label="Lihat detail penugasan {{ $siswa?->nama }}"
                                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition"
                                        title="Detail Penugasan">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>

                                <!-- Edit -->
                                <button type="button"
                                        @click="openEditModal({{ json_encode($p->load(['siswa.rombel', 'siswa.jurusan', 'industri', 'penugasan.pembimbing'])) }})"
                                        aria-label="Edit pembimbing {{ $siswa?->nama }}"
                                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition"
                                        title="Edit Pembimbing">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>

                                <!-- Delete / Unassign -->
                                <form action="{{ route('admin.mapping-pembimbing.destroy', $penugasan->id) }}" method="POST" onsubmit="return window.confirmDeleteAction(this, 'Hapus penugasan pembimbing ini? Data yang dihapus tidak dapat dipulihkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            aria-label="Hapus penugasan {{ $siswa?->nama }}"
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition"
                                            title="Hapus Penugasan">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                            @else
                            <!-- Tugaskan Button -->
                            <button type="button"
                                    @click="openQuickAssignModal({{ json_encode($p->load(['siswa.rombel', 'siswa.jurusan', 'industri'])) }})"
                                        class="px-3 py-2 bg-[#0f2942] hover:bg-[#1a385c] text-white rounded-lg text-xs font-bold shadow-2xs transition active:scale-98">
                                    Tugaskan
                                </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="py-8 text-center text-slate-400 text-xs">
                            Tidak ada data penugasan siswa PKL yang sesuai dengan filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pengajuans->hasPages())
            <x-slide-pagination :paginator="$pengajuans" label="pembimbing" />
        @endif
    </div>

    <!-- ==================== MODALS ==================== -->

    <!-- Modal 1: Tambah Mapping Pembimbing -->
    <div x-show="createModalOpen"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         role="dialog" aria-modal="true" aria-labelledby="mapping-create-title">
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" @click="createModalOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-6">
            <div class="relative z-10 w-full max-w-lg transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all">
                <form action="{{ route('admin.mapping-pembimbing.store') }}" method="POST">
                    @csrf
                    <div class="p-6">
                        <!-- Header -->
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 id="mapping-create-title" class="font-extrabold text-slate-900 text-base">Tambah Mapping Pembimbing</h3>
                                    <p class="text-xs text-slate-400">Petakan siswa PKL dengan guru pembimbing sekolah</p>
                                </div>
                            </div>
                            <button type="button" @click="createModalOpen = false" aria-label="Tutup modal tambah mapping" class="text-slate-400 hover:text-slate-600 text-xl font-bold p-2 rounded-xl hover:bg-slate-100 transition">&times;</button>
                        </div>

                        <!-- Fields -->
                        <div class="space-y-4 mt-4">
                            <!-- Search Siswa (Searchable) -->
                            <div x-data="{
                                searchSiswa: '',
                                selectedSiswaId: '',
                                selectedSiswaLabel: '',
                                openDropdown: false,
                                siswas: {{ Js::from($semuaSiswaPkl->map(function($sw) { return ['id' => $sw->id, 'nama' => $sw->nama, 'nis' => $sw->nis, 'rombel' => $sw->rombel ? $sw->rombel->nama_kode : '', 'industri' => ($sw->pengajuanPkl && $sw->pengajuanPkl->industri) ? $sw->pengajuanPkl->industri->nama : '']; })->values()) }},
                                get filtered() {
                                    if (!this.searchSiswa.trim()) return [];
                                    const q = this.searchSiswa.toLowerCase();
                                    return this.siswas.filter(s =>
                                        s.nama.toLowerCase().includes(q) ||
                                        s.nis.toLowerCase().includes(q) ||
                                        s.rombel.toLowerCase().includes(q)
                                    ).slice(0, 10);
                                },
                                selectSiswa(s) {
                                    this.selectedSiswaId = s.id;
                                    this.selectedSiswaLabel = s.nama + ' (NIS: ' + s.nis + ') - ' + s.rombel + ' [' + s.industri + ']';
                                    this.searchSiswa = this.selectedSiswaLabel;
                                    this.openDropdown = false;
                                },
                                clearSelection() {
                                    this.selectedSiswaId = '';
                                    this.selectedSiswaLabel = '';
                                    this.searchSiswa = '';
                                    this.openDropdown = false;
                                }
                            }" class="relative">
                                <label for="mapping-create-siswa" class="block text-sm font-bold text-slate-700 mb-2">Pilih Siswa PKL *</label>
                                <input type="hidden" name="siswa_id" :value="selectedSiswaId" required>
                                <div class="relative">
                                    <input
                                        id="mapping-create-siswa"
                                        type="text"
                                        x-model="searchSiswa"
                                        @input="openDropdown = true; if(!searchSiswa) clearSelection();"
                                        @focus="openDropdown = true"
                                        @click.outside="openDropdown = false"
                                        @keydown.escape="openDropdown = false"
                                        placeholder="Ketik nama / NIS siswa..."
                                        autocomplete="off"
                                        class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 bg-white pr-8"
                                        :class="selectedSiswaId ? 'text-slate-800 font-semibold' : 'text-slate-400'"
                                    >
                                    <button type="button" x-show="selectedSiswaId" @click="clearSelection()" aria-label="Hapus pilihan siswa" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-red-500 text-base leading-none p-2">&times;</button>
                                </div>
                                <!-- Dropdown Results -->
                                <div
                                    x-show="openDropdown && filtered.length > 0"
                                    x-cloak
                                    class="absolute z-50 mt-1 w-full bg-white border border-slate-200 rounded-xl shadow-lg max-h-52 overflow-y-auto"
                                >
                                    <template x-for="s in filtered" :key="s.id">
                                        <button
                                            type="button"
                                            @click="selectSiswa(s)"
                                            class="w-full px-3 py-2 text-left cursor-pointer hover:bg-blue-50 border-b border-slate-50 last:border-0"
                                        >
                                            <div class="text-xs font-bold text-slate-800" x-text="s.nama"></div>
                                            <div class="text-[10px] text-slate-500 mt-0.5" x-text="'NIS: ' + s.nis + (s.rombel ? ' • ' + s.rombel : '') + (s.industri ? ' • ' + s.industri : '')"></div>
                                        </button>
                                    </template>
                                </div>
                                <!-- No result hint -->
                                <div
                                    x-show="openDropdown && searchSiswa.trim().length > 0 && filtered.length === 0"
                                    x-cloak
                                    class="absolute z-50 mt-1 w-full bg-white border border-slate-100 rounded-xl shadow-lg px-3 py-2 text-xs text-slate-400"
                                >
                                    Siswa tidak ditemukan. Coba kata kunci lain.
                                </div>
                            </div>

                            <!-- Search Guru Pembimbing (Searchable) -->
                            <div x-data="{
                                searchGuru: '',
                                selectedGuruId: '',
                                openGuruDropdown: false,
                                gurus: {{ Js::from($gurus->map(function($g) { return ['id' => $g->id, 'nama' => $g->nama, 'nip' => $g->nip ?: '-']; })->values()) }},
                                get filteredGuru() {
                                    if (!this.searchGuru.trim()) return [];
                                    const q = this.searchGuru.toLowerCase();
                                    return this.gurus.filter(g =>
                                        g.nama.toLowerCase().includes(q) ||
                                        g.nip.toLowerCase().includes(q)
                                    ).slice(0, 10);
                                },
                                selectGuru(g) {
                                    this.selectedGuruId = g.id;
                                    this.searchGuru = g.nama + ' (NIP: ' + g.nip + ')';
                                    this.openGuruDropdown = false;
                                },
                                clearGuru() {
                                    this.selectedGuruId = '';
                                    this.searchGuru = '';
                                    this.openGuruDropdown = false;
                                }
                            }" class="relative">
                                <label for="mapping-create-guru" class="block text-sm font-bold text-slate-700 mb-2">Guru Pembimbing Sekolah *</label>
                                <input type="hidden" name="pembimbing_guru_id" :value="selectedGuruId" required>
                                <div class="relative">
                                    <input
                                        id="mapping-create-guru"
                                        type="text"
                                        x-model="searchGuru"
                                        @input="openGuruDropdown = true; if(!searchGuru) clearGuru();"
                                        @focus="openGuruDropdown = true"
                                        @click.outside="openGuruDropdown = false"
                                        @keydown.escape="openGuruDropdown = false"
                                        placeholder="Ketik nama / NIP guru..."
                                        autocomplete="off"
                                        class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 bg-white pr-8"
                                        :class="selectedGuruId ? 'text-slate-800 font-semibold' : 'text-slate-400'"
                                    >
                                    <button type="button" x-show="selectedGuruId" @click="clearGuru()" aria-label="Hapus pilihan guru" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-red-500 text-base leading-none p-2">&times;</button>
                                </div>
                                <!-- Dropdown Results -->
                                <div
                                    x-show="openGuruDropdown && filteredGuru.length > 0"
                                    x-cloak
                                    class="absolute z-50 mt-1 w-full bg-white border border-slate-200 rounded-xl shadow-lg max-h-52 overflow-y-auto"
                                >
                                    <template x-for="g in filteredGuru" :key="g.id">
                                        <button
                                            type="button"
                                            @click="selectGuru(g)"
                                            class="w-full px-3 py-2 text-left cursor-pointer hover:bg-blue-50 border-b border-slate-50 last:border-0"
                                        >
                                            <div class="text-xs font-bold text-slate-800" x-text="g.nama"></div>
                                            <div class="text-[10px] text-slate-500 mt-0.5" x-text="'NIP: ' + g.nip"></div>
                                        </button>
                                    </template>
                                </div>
                                <!-- No result hint -->
                                <div
                                    x-show="openGuruDropdown && searchGuru.trim().length > 0 && filteredGuru.length === 0"
                                    x-cloak
                                    class="absolute z-50 mt-1 w-full bg-white border border-slate-100 rounded-xl shadow-lg px-3 py-2 text-xs text-slate-400"
                                >
                                    Guru tidak ditemukan. Coba kata kunci lain.
                                </div>
                            </div>

                            <!-- Tanggal Mulai -->
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Tanggal Mulai Penugasan *</label>
                                <input type="date" name="tanggal_mulai" required value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="bg-slate-50 px-6 py-4 flex items-center justify-end gap-2 border-t border-slate-100">
                        <button type="button" @click="createModalOpen = false" class="px-4 py-2 bg-white border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl hover:bg-slate-100">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-[#0f2942] hover:bg-[#1a385c] text-white text-xs font-bold rounded-xl shadow-xs">
                            Simpan Penugasan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal 2: Quick Tugaskan Pembimbing (For unmapped rows) -->
    <div x-show="quickAssignModalOpen"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         role="dialog" aria-modal="true" aria-labelledby="mapping-quick-title">
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" @click="quickAssignModalOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-6">
            <div class="relative z-10 w-full max-w-md transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all">
                <form action="{{ route('admin.mapping-pembimbing.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="siswa_id" :value="activePengajuan?.siswa_id">
                    <div class="p-6">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 id="mapping-quick-title" class="font-extrabold text-slate-900 text-base">Tugaskan Pembimbing PKL</h3>
                                    <p class="text-xs text-slate-400" x-text="activePengajuan?.siswa?.nama || '-'"></p>
                                </div>
                            </div>
                            <button type="button" @click="quickAssignModalOpen = false" aria-label="Tutup modal tugaskan pembimbing" class="text-slate-400 hover:text-slate-600 text-xl font-bold p-2 rounded-xl hover:bg-slate-100 transition">&times;</button>
                        </div>

                        <div class="space-y-4 mt-4">
                            <!-- Info Box -->
                            <div class="p-3 bg-slate-50 border border-slate-100 rounded-xl text-xs space-y-1">
                                <div class="flex justify-between">
                                    <span class="text-slate-400">NIS / Rombel:</span>
                                    <span class="font-bold text-slate-800" x-text="(activePengajuan?.siswa?.nis || '-') + ' • ' + (activePengajuan?.siswa?.rombel?.nama_rombel || activePengajuan?.siswa?.rombel?.nama_kode || '-')"></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Industri Penempatan:</span>
                                    <span class="font-bold text-slate-800" x-text="activePengajuan?.industri?.nama || '-'"></span>
                                </div>
                            </div>

                            <!-- Guru Pembimbing -->
                            <div>
                                <label for="mapping-quick-guru" class="block text-sm font-bold text-slate-700 mb-2">Pilih Guru Pembimbing *</label>
                                <select id="mapping-quick-guru" name="pembimbing_guru_id" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 bg-white">
                                    <option value="">-- Pilih Guru Pembimbing --</option>
                                    @foreach($gurus as $g)
                                    <option value="{{ $g->id }}">{{ $g->nama }} (NIP: {{ $g->nip ?: '-' }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Tanggal Mulai -->
                            <div>
                                <label for="mapping-quick-tanggal" class="block text-sm font-bold text-slate-700 mb-2">Tanggal Mulai Penugasan *</label>
                                <input id="mapping-quick-tanggal" type="date" name="tanggal_mulai" required value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 px-6 py-4 flex items-center justify-end gap-2 border-t border-slate-100">
                        <button type="button" @click="quickAssignModalOpen = false" class="px-4 py-2 bg-white border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl hover:bg-slate-100">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-[#0f2942] hover:bg-[#1a385c] text-white text-xs font-bold rounded-xl shadow-xs">
                            Tetapkan Pembimbing
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal 3: Edit Mapping Pembimbing -->
    <div x-show="editModalOpen"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         role="dialog" aria-modal="true" aria-labelledby="mapping-edit-title">
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" @click="editModalOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-6">
            <div class="relative z-10 w-full max-w-md transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all">
                <form :action="'/admin/mapping-pembimbing/' + editForm.penugasan_id" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="p-6">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 id="mapping-edit-title" class="font-extrabold text-slate-900 text-base">Edit Penugasan Pembimbing</h3>
                                    <p class="text-xs text-slate-400" x-text="editForm.siswa_nama || '-'"></p>
                                </div>
                            </div>
                            <button type="button" @click="editModalOpen = false" aria-label="Tutup modal edit penugasan" class="text-slate-400 hover:text-slate-600 text-xl font-bold p-2 rounded-xl hover:bg-slate-100 transition">&times;</button>
                        </div>

                        <div class="space-y-4 mt-4">
                            <!-- Info Box -->
                            <div class="p-3 bg-slate-50 border border-slate-100 rounded-xl text-xs space-y-1">
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Industri:</span>
                                    <span class="font-bold text-slate-800" x-text="editForm.industri_nama"></span>
                                </div>
                            </div>

                            <!-- Guru Pembimbing -->
                            <div>
                                <label for="mapping-edit-guru" class="block text-sm font-bold text-slate-700 mb-2">Guru Pembimbing Baru *</label>
                                <select id="mapping-edit-guru" name="pembimbing_guru_id" x-model="editForm.pembimbing_guru_id" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 bg-white">
                                    @foreach($gurus as $g)
                                    <option value="{{ $g->id }}">{{ $g->nama }} (NIP: {{ $g->nip ?: '-' }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Tanggal Mulai -->
                            <div>
                                <label for="mapping-edit-tanggal" class="block text-sm font-bold text-slate-700 mb-2">Tanggal Mulai Penugasan *</label>
                                <input id="mapping-edit-tanggal" type="date" name="tanggal_mulai" x-model="editForm.tanggal_mulai" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 px-6 py-4 flex items-center justify-end gap-2 border-t border-slate-100">
                        <button type="button" @click="editModalOpen = false" class="px-4 py-2 bg-white border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl hover:bg-slate-100">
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

    <!-- Modal 4: Detail Mapping -->
    <div x-show="detailModalOpen"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         role="dialog" aria-modal="true" aria-labelledby="mapping-detail-title">
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" @click="detailModalOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-6">
            <div class="relative z-10 w-full max-w-xl transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all">
                <div class="p-6">
                    <div class="flex items-start justify-between border-b border-slate-100 pb-4">
                        <div class="flex items-start gap-3">
                            <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 font-extrabold text-sm flex items-center justify-center shrink-0"
                                 x-text="activePengajuan?.siswa?.nama ? activePengajuan.siswa.nama.substring(0, 2).toUpperCase() : '-'">
                            </div>
                            <div>
                                <h3 id="mapping-detail-title" class="font-extrabold text-slate-900 text-lg" x-text="activePengajuan?.siswa?.nama"></h3>
                                <div class="text-xs text-slate-500 mt-0.5" x-text="'NIS: ' + (activePengajuan?.siswa?.nis || '-') + ' • NISN: ' + (activePengajuan?.siswa?.nisn || '-')"></div>
                            </div>
                        </div>
                        <button type="button" @click="detailModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">
                            <!-- Box 1: Akademik Siswa -->
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">
                                KELAS &amp; PROGRAM KEAHLIAN
                            </div>
                            <div class="text-xs font-bold text-slate-900" x-text="activePengajuan?.siswa?.rombel?.nama_rombel || activePengajuan?.siswa?.rombel?.nama_kode || '-'"></div>
                            <div class="text-[11px] text-slate-500 mt-1" x-text="activePengajuan?.siswa?.jurusan?.nama || '-'"></div>
                        </div>

                        <!-- Box 2: Industri Penempatan -->
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">
                                INDUSTRI MITRA DU/DI
                            </div>
                            <div class="text-xs font-bold text-slate-900" x-text="activePengajuan?.industri?.nama || '-'"></div>
                            <div class="text-[11px] text-slate-500 mt-1" x-text="activePengajuan?.industri?.alamat || '-'"></div>
                        </div>

                        <!-- Box 3: Guru Pembimbing -->
                        <div class="sm:col-span-2 bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">
                                GURU PEMBIMBING SEKOLAH
                            </div>
                            <div class="text-xs font-bold text-slate-900" x-text="activePengajuan?.penugasan?.pembimbing?.nama || 'Belum Dipetakan'"></div>
                            <div class="text-[11px] text-slate-500 mt-0.5" x-text="activePengajuan?.penugasan?.pembimbing?.nip ? 'NIP. ' + activePengajuan.penugasan.pembimbing.nip : '-'"></div>
                            <div class="text-[11px] text-emerald-600 font-semibold mt-1" x-show="activePengajuan?.penugasan?.tanggal_mulai" x-text="'Mulai Penugasan: ' + new Date(activePengajuan.penugasan.tanggal_mulai).toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'})"></div>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-50 px-6 py-4 flex items-center justify-end border-t border-slate-100">
                    <button type="button" @click="detailModalOpen = false" class="px-4 py-2 bg-[#0f2942] hover:bg-[#1a385c] text-white text-xs font-bold rounded-xl shadow-xs">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function mappingApp() {
    return {
        createModalOpen: false,
        quickAssignModalOpen: false,
        editModalOpen: false,
        detailModalOpen: false,

        activePengajuan: null,

        editForm: {
            penugasan_id: null,
            siswa_nama: '',
            industri_nama: '',
            pembimbing_guru_id: '',
            tanggal_mulai: '',
        },

        openCreateModal() {
            this.createModalOpen = true;
        },

        openQuickAssignModal(pengajuan) {
            this.activePengajuan = pengajuan;
            this.quickAssignModalOpen = true;
        },

        openEditModal(pengajuan) {
            this.activePengajuan = pengajuan;
            let dateFormatted = new Date().toISOString().slice(0, 10);
            if (pengajuan.penugasan && pengajuan.penugasan.tanggal_mulai) {
                dateFormatted = pengajuan.penugasan.tanggal_mulai.substring(0, 10);
            }

            this.editForm = {
                penugasan_id: pengajuan.penugasan?.id || null,
                siswa_nama: pengajuan.siswa?.nama || '',
                industri_nama: pengajuan.industri?.nama || '',
                pembimbing_guru_id: pengajuan.penugasan?.pembimbing_guru_id || '',
                tanggal_mulai: dateFormatted,
            };
            this.editModalOpen = true;
        },

        openDetailModal(pengajuan) {
            this.activePengajuan = pengajuan;
            this.detailModalOpen = true;
        }
    };
}
</script>
@endpush
