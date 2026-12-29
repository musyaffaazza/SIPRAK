@extends('layouts.admin')

@section('title', 'SIPRAK SMKN 1 GUNUNGPUTRI - Master Data Guru & Role')

@section('content')
<div x-data="guruApp()" class="space-y-6">

    <!-- Header Section -->
    <div>
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-[#0f2942] tracking-tight">
                    Master Data Guru &amp; Role
                </h1>
                <p class="text-xs text-slate-500 mt-1 max-w-3xl leading-relaxed">
                    Kelola data tenaga pendidik, wali kelas, guru pembimbing PKL, dan ketua program keahlian.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <x-ui.export-button :href="route('admin.guru.export', request()->query())" />
                <button type="button"
                        @click="openCreateModal()"
                        class="h-12 min-w-[160px] shrink-0 inline-flex items-center justify-center gap-2 px-5 whitespace-nowrap bg-[#0f2942] hover:bg-[#1a385c] text-white rounded-xl text-xs font-bold shadow-xs transition active:scale-98">
                    <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Guru</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 4 KPI Summary Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Total Guru & GTK -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">TOTAL GURU &amp; GTK</div>
                    <div class="text-2xl font-black text-slate-900 mt-1 leading-tight">{{ $totalGuru }} Guru</div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200/80">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Card 2: Guru Pembimbing PKL -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">GURU PEMBIMBING PKL</div>
                    <div class="text-2xl font-black text-slate-900 mt-1 leading-tight">{{ $pembimbingCount }} Guru</div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200/80">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Card 3: Wali Kelas (Tingkat XII) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">WALI KELAS (TINGKAT XII)</div>
                    <div class="text-2xl font-black text-slate-900 mt-1 leading-tight">{{ $waliKelasCount }} Guru</div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200/80">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Card 4: Kepala Program (Kaprog) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">KEPALA PROGRAM (KAPROG)</div>
                    <div class="text-2xl font-black text-slate-900 mt-1 leading-tight">{{ $kaprogCount }} Kaprog</div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200/80">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters & Action Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-2xs">
        <form action="{{ route('admin.guru.index') }}" method="GET" id="filterForm" class="admin-filter-form space-y-3">
            <!-- Row 1: Search Bar -->
            <div class="relative w-full">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search"
                       aria-label="Cari guru"
                       class="w-full h-12 pl-10 pr-4 bg-slate-50/80 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
            </div>

            <!-- Row 2: Filters (Left) & Actions (Right) -->
            <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
                <!-- Filters Group -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <!-- Role Filter Custom Dropdown -->
                    @php
                        $activeRole = request('role', 'all');
                        $roleLabels = [
                            'all' => 'Semua Role',
                            'Kaprog' => 'Kaprog',
                            'Hubin' => 'Hubin',
                            'Pembimbing' => 'Pembimbing PKL',
                            'Wali Kelas' => 'Wali Kelas',
                            'Guru' => 'Guru',
                            'belum_diberi_role' => 'Guru',
                        ];
                        $currentRoleLabel = $roleLabels[$activeRole] ?? 'Semua Role';
                    @endphp
                    <div class="relative min-w-[190px] flex-1 sm:flex-none sm:w-56" x-data="{ open: false }">
                        <input type="hidden" name="role" id="input_role" value="{{ $activeRole }}">
                        <button type="button" 
                                @click="open = !open" 
                                @click.outside="open = false"
                                aria-haspopup="listbox"
                                :aria-expanded="open ? 'true' : 'false'"
                                class="w-full h-12 px-4 {{ $activeRole !== 'all' ? 'bg-sky-50/90 border-sky-300 text-sky-900 font-bold ring-1 ring-sky-300/50' : 'bg-slate-50/80 hover:bg-slate-100/70 border-slate-200 text-slate-700 font-semibold' }} border rounded-xl text-xs flex items-center justify-between gap-3 transition cursor-pointer text-left focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs">
                            <span class="truncate text-left">{{ $currentRoleLabel }}</span>
                            <svg class="w-4 h-4 transition-transform duration-200 shrink-0 {{ $activeRole !== 'all' ? 'text-sky-600' : 'text-slate-400' }}" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="open" 
                             x-cloak 
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-1 scale-98"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-y-1 scale-98"
                             class="absolute left-0 mt-2 w-full min-w-[260px] max-h-72 overflow-y-auto bg-white rounded-2xl border border-slate-200/90 shadow-2xl z-50 p-2 space-y-1">
                            <div class="px-3 py-1.5 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Role Guru &amp; GTK</div>
                            
                            <!-- Semua Role -->
                            <button type="button"
                                    @click="document.getElementById('input_role').value = 'all'; document.getElementById('filterForm').submit();"
                                    class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition text-left {{ $activeRole === 'all' ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-slate-300"></span>
                                    <span>Semua Role</span>
                                </div>
                                @if($activeRole === 'all')
                                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                @endif
                            </button>

                            <!-- Kaprog -->
                            <button type="button"
                                    @click="document.getElementById('input_role').value = 'Kaprog'; document.getElementById('filterForm').submit();"
                                    class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition text-left {{ $activeRole === 'Kaprog' ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-[#0f2942]"></span>
                                    <span>Kepala Program (Kaprog)</span>
                                </div>
                                @if($activeRole === 'Kaprog')
                                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                @endif
                            </button>

                            <!-- Hubin -->
                            <button type="button"
                                    @click="document.getElementById('input_role').value = 'Hubin'; document.getElementById('filterForm').submit();"
                                    class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition text-left {{ $activeRole === 'Hubin' ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                                    <span>Pokja Hubin</span>
                                </div>
                                @if($activeRole === 'Hubin')
                                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                @endif
                            </button>

                            <!-- Pembimbing PKL -->
                            <button type="button"
                                    @click="document.getElementById('input_role').value = 'Pembimbing'; document.getElementById('filterForm').submit();"
                                    class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition text-left {{ $activeRole === 'Pembimbing' ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <span>Pembimbing PKL</span>
                                </div>
                                @if($activeRole === 'Pembimbing')
                                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                @endif
                            </button>

                            <!-- Wali Kelas -->
                            <button type="button"
                                    @click="document.getElementById('input_role').value = 'Wali Kelas'; document.getElementById('filterForm').submit();"
                                    class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition text-left {{ $activeRole === 'Wali Kelas' ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                                    <span>Wali Kelas</span>
                                </div>
                                @if($activeRole === 'Wali Kelas')
                                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                @endif
                            </button>

                            <!-- Guru -->
                            <button type="button"
                                    @click="document.getElementById('input_role').value = 'Guru'; document.getElementById('filterForm').submit();"
                                    class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition text-left {{ $activeRole === 'Guru' || $activeRole === 'belum_diberi_role' ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                                    <span>Guru</span>
                                </div>
                                @if($activeRole === 'Guru' || $activeRole === 'belum_diberi_role')
                                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                @endif
                            </button>
                        </div>
                    </div>

                    <!-- Jurusan Filter Custom Dropdown -->
                    @php
                        $activeJurusanId = request('jurusan_id', 'all');
                        $activeJurusanObj = $jurusans->firstWhere('id', $activeJurusanId);
                        $currentJurusanLabel = $activeJurusanObj ? ($activeJurusanObj->singkatan ?: $activeJurusanObj->kode) : 'Semua Jurusan';
                    @endphp
                    <div class="relative min-w-[200px] flex-1 sm:flex-none sm:w-56" x-data="{ open: false }">
                        <input type="hidden" name="jurusan_id" id="input_jurusan_id" value="{{ $activeJurusanId }}">
                        <button type="button" 
                                @click="open = !open" 
                                @click.outside="open = false"
                                aria-haspopup="listbox"
                                :aria-expanded="open ? 'true' : 'false'"
                                class="w-full h-12 px-4 {{ $activeJurusanId !== 'all' ? 'bg-sky-50/90 border-sky-300 text-sky-900 font-bold ring-1 ring-sky-300/50' : 'bg-slate-50/80 hover:bg-slate-100/70 border-slate-200 text-slate-700 font-semibold' }} border rounded-xl text-xs flex items-center justify-between gap-3 transition cursor-pointer text-left focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-2xs">
                            <span class="truncate text-left">{{ $currentJurusanLabel }}</span>
                            <svg class="w-4 h-4 transition-transform duration-200 shrink-0 {{ $activeJurusanId !== 'all' ? 'text-sky-600' : 'text-slate-400' }}" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="open" 
                             x-cloak 
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-1 scale-98"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-y-1 scale-98"
                             class="absolute left-0 mt-2 w-full min-w-[280px] max-h-72 overflow-y-auto bg-white rounded-2xl border border-slate-200/90 shadow-2xl z-50 p-2 space-y-1">
                            <div class="px-3 py-1.5 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Konsentrasi Keahlian</div>
                            <button type="button"
                                    @click="document.getElementById('input_jurusan_id').value = 'all'; document.getElementById('filterForm').submit();"
                                    class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition text-left {{ $activeJurusanId === 'all' ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}">
                                <span>Semua Jurusan</span>
                                @if($activeJurusanId === 'all')
                                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                @endif
                            </button>

                            @foreach($jurusans as $j)
                                <button type="button"
                                        @click="document.getElementById('input_jurusan_id').value = '{{ $j->id }}'; document.getElementById('filterForm').submit();"
                                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition text-left {{ $activeJurusanId == $j->id ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}">
                                    <span class="truncate">{{ $j->singkatan ?: $j->kode }} - {{ $j->nama }}</span>
                                    @if($activeJurusanId == $j->id)
                                        <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <select name="sort"
                            onchange="this.form.submit()"
                            aria-label="Urutkan daftar guru"
                            class="h-12 px-4 text-xs font-semibold rounded-xl border transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 cursor-pointer shadow-2xs {{ request()->filled('sort') ? 'border-sky-300 bg-sky-50/90 text-sky-900 font-bold ring-1 ring-sky-300/50' : 'border-slate-200 bg-slate-50/80 text-slate-700 hover:bg-slate-100/70' }}">
                        <option value="">Urutkan: Default</option>
                        <option value="nama_asc" @selected(request('sort') === 'nama_asc')>Urutkan: A-Z</option>
                        <option value="nama_desc" @selected(request('sort') === 'nama_desc')>Urutkan: Z-A</option>
                    </select>

                    <!-- Filter Reset Button -->
                    <a href="{{ route('admin.guru.index') }}"
                       title="Reset Filter"
                       class="h-12 w-12 shrink-0 rounded-xl border border-slate-200 text-slate-400 hover:text-slate-600 hover:bg-slate-50 transition flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Floating Batch Action Bar -->
    <div x-show="selectedIds.length > 0"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4"
         class="fixed bottom-4 sm:bottom-8 left-3 right-3 sm:left-1/2 sm:right-auto sm:-translate-x-1/2 bg-[#0f2942] text-white px-4 sm:px-5 py-3 rounded-2xl shadow-xl flex flex-wrap items-center justify-center gap-2 sm:gap-4 z-30 border border-slate-700 max-w-[calc(100vw-1.5rem)]">
        <div class="text-xs font-semibold">
            <span class="text-blue-300 font-bold" x-text="selectedIds.length"></span> guru dipilih
        </div>
        <div class="h-4 w-px bg-slate-600"></div>
        <button type="button"
                @click="openBulkRoleModal()"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white rounded-xl text-xs font-semibold transition whitespace-nowrap">
            <span>Ubah Role</span>
        </button>
        <x-ui.export-button x-on:click="exportSelected()" size="xs" aria-label="Ekspor Excel data guru terpilih" />
        <button type="button" @click="bulkDelete()" class="text-xs font-semibold text-rose-300 hover:text-rose-100 transition whitespace-nowrap">Hapus Terpilih</button>
        <button type="button" @click="clearSelection()" class="text-xs text-slate-400 hover:text-white transition">Batal</button>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-[900px] w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/50 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 pl-5 pr-3 w-10">
                            <input type="checkbox"
                                   @change="toggleSelectAll($event)"
                                   :checked="allSelected"
                                   class="w-4 h-4 rounded text-blue-600 border-slate-300 focus:ring-blue-500 cursor-pointer">
                        </th>
                        <th class="py-3.5 px-4">NIP / NUPTK</th>
                        <th class="py-3.5 px-4">NAMA GURU</th>
                        <th class="py-3.5 px-4">ROLE</th>
                        <th class="py-3.5 px-4">KELAS / JURUSAN DIAMPU</th>
                        <th class="py-3.5 pr-6 pl-4 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($gurus as $g)
                        <tr class="hover:bg-slate-50/80 transition group {{ in_array($g->id, [1, 2, 3]) ? 'bg-blue-50/20' : '' }}">
                            <!-- Checkbox -->
                            <td class="py-4 pl-5 pr-3">
                                <input type="checkbox"
                                       value="{{ $g->id }}"
                                       data-nip="{{ $g->nip }}"
                                       @change="toggleSelect('{{ $g->id }}', '{{ $g->nip }}')"
                                       :checked="selectedIds.includes('{{ $g->id }}')"
                                       class="w-4 h-4 rounded text-blue-600 border-slate-300 focus:ring-blue-500 cursor-pointer">
                            </td>

                            <!-- NIP / NUPTK -->
                            <td class="py-4 px-4 font-mono">
                                <div class="font-bold text-slate-900 text-xs tracking-tight">
                                    {{ $g->nip }}
                                </div>
                                <div class="text-[11px] text-slate-400 mt-0.5">
                                    {{ $g->nuptk ? 'NUPTK: ' . $g->nuptk : 'NUPTK: -' }}
                                </div>
                            </td>

                            <!-- Nama Guru with Avatar -->
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    @if($g->avatar_url)
                                        <img src="{{ $g->avatar_url }}" alt="{{ $g->nama }}" class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-xs shrink-0
                                            {{ in_array($g->initials, ['BW', 'HS', 'BS']) ? 'bg-[#0f2942] text-white' : '' }}
                                            {{ in_array($g->initials, ['AF', 'RM']) ? 'bg-sky-100 text-sky-700' : '' }}
                                            {{ in_array($g->initials, ['NH', 'MY']) ? 'bg-indigo-100 text-indigo-700' : '' }}
                                            {{ !in_array($g->initials, ['BW', 'HS', 'BS', 'AF', 'RM', 'NH', 'MY']) ? 'bg-slate-100 text-slate-700 border border-slate-200' : '' }}">
                                            {{ $g->initials }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-bold text-slate-900 text-[13px] leading-snug">
                                            {{ $g->nama }}
                                        </div>
                                        <div class="text-[11px] text-slate-400 mt-0.5">
                                            <span>{{ $g->jenis_kelamin }}</span>
                                            @if($g->pendidikan)
                                                <span class="mx-1">•</span>
                                                <span>{{ $g->pendidikan }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Role Badges -->
                            <td class="py-4 px-4">
                                <div class="flex flex-wrap items-center gap-1.5 max-w-sm">
                                    @php
                                        $roles = $g->roles_list ?: [];
                                    @endphp

                                    @if(empty($roles))
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-50 text-slate-600 border border-slate-200">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            <span>Guru</span>
                                        </span>
                                    @else
                                        @foreach($roles as $r)
                                            @if($r === 'Kaprog' || str_contains($r, 'Kaprog'))
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-[#0f2942] text-white shadow-2xs">
                                                    <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                                    </svg>
                                                    <span>Kaprog</span>
                                                </span>
                                            @elseif($r === 'Wali Kelas' || str_contains($r, 'Wali Kelas'))
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                                    </svg>
                                                    <span>Wali Kelas</span>
                                                </span>
                                            @elseif($r === 'Hubin' || str_contains($r, 'Hubin'))
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                    </svg>
                                                    <span>Hubin</span>
                                                </span>
                                            @elseif($r === 'Pembimbing PKL' || str_contains($r, 'Pembimbing'))
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                                    </svg>
                                                    <span>Pembimbing PKL</span>
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-50 text-slate-600 border border-slate-200">
                                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                    </svg>
                                                    <span>Guru</span>
                                                </span>
                                            @endif
                                        @endforeach
                                    @endif
                                </div>
                            </td>

                            <!-- Kelas / Jurusan Diampu -->
                            <td class="py-4 px-4">
                                @if($g->kelas_diampu && $g->kelas_diampu !== 'Belum teralokasi di Rombel/PKL')
                                    <div class="font-bold text-slate-900 text-xs">
                                        {{ $g->kelas_diampu }}
                                    </div>
                                    @if($g->keterangan_diampu)
                                        <div class="text-[11px] text-slate-500 mt-0.5">
                                            {{ $g->keterangan_diampu }}
                                        </div>
                                    @endif
                                @else
                                    <span class="text-slate-400 font-medium text-xs">-</span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="py-4 pr-6 pl-4 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <!-- Role Penugasan Button -->
                                    <button type="button"
                                            @click="openManageRoleModal({{ $g->toJson() }})"
                                            title="Kelola Role &amp; Penugasan"
                                            aria-label="Kelola role dan penugasan {{ $g->nama }}"
                                            class="inline-flex h-10 w-10 items-center justify-center text-slate-400 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </button>

                                    <!-- Edit Button -->
                                    <button type="button"
                                            @click="openEditModal({{ $g->toJson() }})"
                                            title="Edit Data Guru"
                                            aria-label="Edit data guru {{ $g->nama }}"
                                            class="inline-flex h-10 w-10 items-center justify-center text-slate-400 hover:text-amber-600 rounded-lg hover:bg-amber-50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>

                                    <!-- Delete Button -->
                                    <button type="button"
                                            @click="confirmDelete('{{ $g->id }}', '{{ $g->nama }}')"
                                            title="Hapus Guru"
                                            aria-label="Hapus guru {{ $g->nama }}"
                                            class="inline-flex h-10 w-10 items-center justify-center text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-3 text-slate-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                                <div class="font-bold text-slate-700 text-sm">Tidak ada data guru &amp; GTK ditemukan</div>
                                <div class="text-xs text-slate-400 mt-1">Silakan sesuaikan kata kunci pencarian atau filter role.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($gurus->hasPages())
            <x-slide-pagination :paginator="$gurus" label="guru" />
        @endif
    </div>

    <!-- ==================== MODAL TAMBAH GURU ==================== -->
    <div x-show="isCreateModalOpen"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-labelledby="guru-create-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" @click="isCreateModalOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-6">
            <div class="relative z-10 w-full max-w-3xl transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all border border-slate-100">
                <form action="{{ route('admin.guru.store') }}" method="POST">
                    @csrf
                    <div class="p-7 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                            <div>
                                <h3 id="guru-create-title" class="text-lg font-extrabold text-slate-900">Tambah Data Guru &amp; GTK</h3>
                                <p class="text-sm text-slate-500">Daftarkan tenaga pendidik baru ke dalam sistem SIPRAK</p>
                            </div>
                        </div>
                        <button type="button" @click="isCreateModalOpen = false" aria-label="Tutup modal tambah guru" class="text-slate-400 hover:text-slate-600 p-2 rounded-xl hover:bg-slate-100 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="p-7 space-y-5 max-h-[72vh] overflow-y-auto">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="guru-create-nip" class="block text-sm font-bold text-slate-700 mb-2">NIP <span class="text-rose-500">*</span></label>
                                <input id="guru-create-nip" type="text" name="nip" required placeholder="Contoh: 198503142009022004" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>

                            <div>
                                <label for="guru-create-nuptk" class="block text-sm font-bold text-slate-700 mb-2">NUPTK</label>
                                <input id="guru-create-nuptk" type="text" name="nuptk" placeholder="Contoh: 1042 7636 6430 0081" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>

                            <div class="sm:col-span-2">
                                <label for="guru-create-nama" class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap &amp; Gelar <span class="text-rose-500">*</span></label>
                                <input id="guru-create-nama" type="text" name="nama" required placeholder="Contoh: Siti Rahmawati, S.Kom." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>

                            <div>
                                <label for="guru-create-jk" class="block text-sm font-bold text-slate-700 mb-2">Jenis Kelamin <span class="text-rose-500">*</span></label>
                                <select id="guru-create-jk" name="jenis_kelamin" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>

                            <div>
                                <label for="guru-create-pendidikan" class="block text-sm font-bold text-slate-700 mb-2">Pendidikan Terakhir</label>
                                <input id="guru-create-pendidikan" type="text" name="pendidikan" placeholder="Contoh: S1 Sistem Informasi" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>

                            <div>
                                <label for="guru-create-email" class="block text-sm font-bold text-slate-700 mb-2">Email Akun Login <span class="text-rose-500">*</span></label>
                                <input id="guru-create-email" type="email" name="email" required placeholder="guru@smkn1gunungputri.sch.id" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                                <p class="text-[11px] text-slate-400 mt-1">Digunakan untuk login dan akun resmi guru.</p>
                            </div>

                            <div>
                                <label for="guru-create-password" class="block text-sm font-bold text-slate-700 mb-2">Kata Sandi / Password</label>
                                <input id="guru-create-password" type="text" name="password" placeholder="Default: password123 (opsional)" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-mono text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                                <p class="text-[11px] text-slate-400 mt-1">Minimal 6 karakter. Default: <span class="font-semibold text-slate-600">password123</span>.</p>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="guru-create-hp" class="block text-sm font-bold text-slate-700 mb-2">Nomor Handphone / WhatsApp</label>
                                <input id="guru-create-hp" type="text" name="no_hp" placeholder="081234567890" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>

                            <div class="sm:col-span-2">
                                <label for="guru-create-role" class="block text-sm font-bold text-slate-700 mb-2">Role Penugasan</label>
                                <select id="guru-create-role" name="roles_input" x-model="createRoleSelected" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 cursor-pointer">
                                    <option value="">-- Pilih Role Penugasan --</option>
                                    <option value="Pembimbing PKL">Pembimbing PKL</option>
                                    <option value="Hubin">Pokja Hubin (Hubungan Industri)</option>
                                    <option value="Kaprog">Kepala Program Keahlian (Kaprog)</option>
                                    <option value="Wali Kelas">Wali Kelas</option>
                                    <option value="Guru">Guru (Tanpa Role Tambahan)</option>
                                </select>
                                <p class="text-[11px] text-slate-400 mt-1">Pilih peran penugasan utama (Pembimbing PKL, Kaprog, Wali Kelas, dll). Penugasan spesifik kelas/jurusan disinkronkan otomatis.</p>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="guru-create-jurusan" class="block text-sm font-bold text-slate-700 mb-2">Jurusan / Program Keahlian</label>
                                <select id="guru-create-jurusan" name="jurusan_id" x-model="createJurusanId" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                                    <option value="">-- Tanpa Jurusan Tertentu --</option>
                                    @foreach($jurusans as $j)
                                        <option value="{{ $j->id }}">{{ $j->singkatan ?: $j->kode }} - {{ $j->nama }} {{ $j->kaprog ? '(Kaprog: ' . $j->kaprog->nama . ')' : '' }}</option>
                                    @endforeach
                                </select>
                                <div x-show="isCreateJurusanKaprogOccupied()" class="p-3.5 bg-amber-50 border border-amber-200 rounded-xl text-amber-900 text-sm flex items-start gap-2.5 mt-2 shadow-2xs">
                                    <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                    <div>
                                        <span class="font-extrabold text-amber-950">Peringatan:</span> Jurusan ini sudah memiliki Kepala Program Keahlian (<strong x-text="getCreateOccupiedKaprogName()"></strong>). Dalam 1 jurusan hanya boleh ada 1 Kaprog.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-7 bg-slate-50/70 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" @click="isCreateModalOpen = false" class="px-5 py-3 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 rounded-xl text-sm font-semibold transition">
                            Batal
                        </button>
                        <button type="submit" class="px-6 py-3 bg-[#0f2942] hover:bg-[#1a385c] text-white rounded-xl text-sm font-bold shadow-xs transition">
                            Simpan Data Guru
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL EDIT GURU ==================== -->
    <div x-show="isEditModalOpen"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-labelledby="guru-edit-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" @click="isEditModalOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-6">
            <div class="relative z-10 w-full max-w-2xl transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all border border-slate-100">
                <form :action="'{{ url('admin/guru') }}/' + editData.id" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="p-6 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </div>
                            <div>
                                <h3 id="guru-edit-title" class="text-base font-extrabold text-slate-900">Edit Data Guru</h3>
                                <p class="text-xs text-slate-400">Perbarui data tenaga pendidik <span class="font-bold text-slate-700" x-text="editData.nama"></span></p>
                            </div>
                        </div>
                        <button type="button" @click="isEditModalOpen = false" aria-label="Tutup modal edit guru" class="text-slate-400 hover:text-slate-600 p-2 rounded-xl hover:bg-slate-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto">
                        <!-- Alert Locked Sync from Rombel -->
                        <div x-show="editData.rombel_wali" class="p-3.5 bg-sky-50 border border-sky-200 rounded-2xl flex items-start gap-3 text-xs text-sky-900 shadow-2xs">
                            <div class="w-8 h-8 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center shrink-0 mt-0.5 border border-sky-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <div>
                                <div class="font-extrabold text-sky-950 flex flex-wrap items-center gap-1.5">
                                    <span>Penugasan Wali Kelas Resmi:</span>
                                    <span class="px-2 py-0.5 rounded-md bg-sky-200/80 text-sky-800 text-[11px] font-bold" x-text="editData.rombel_wali?.nama_rombel || editData.rombel_wali?.kode_rombel"></span>
                                </div>
                                <p class="text-[11px] text-sky-700 mt-1 leading-relaxed">
                                    Status wali kelas dan kelas diampu disinkronkan secara otomatis dari Data Rombel. Untuk memindahkan atau mengubah kelas wali, silakan kelola di menu <a href="{{ route('admin.rombel.index') }}" class="underline font-bold hover:text-sky-950">Master Data Rombel</a>.
                                </p>
                            </div>
                        </div>

                        <!-- Alert Locked Sync from Jurusan Kaprog -->
                        <div x-show="editData.jurusan_kaprog && !editData.rombel_wali" class="p-3.5 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-start gap-3 text-xs text-emerald-900 shadow-2xs">
                            <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5 border border-emerald-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <div>
                                <div class="font-extrabold text-emerald-950 flex flex-wrap items-center gap-1.5">
                                    <span>Penugasan Kepala Program Keahlian:</span>
                                    <span class="px-2 py-0.5 rounded-md bg-emerald-200/80 text-emerald-800 text-[11px] font-bold" x-text="editData.jurusan_kaprog?.nama"></span>
                                </div>
                                <p class="text-[11px] text-emerald-700 mt-1 leading-relaxed">
                                    Penugasan Kaprog disinkronkan secara otomatis. Untuk mengubah kaprog, silakan kelola di menu <a href="{{ route('admin.jurusan.index') }}" class="underline font-bold hover:text-emerald-950">Master Data Jurusan</a>.
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="guru-edit-nip" class="block text-sm font-bold text-slate-700 mb-2">NIP <span class="text-rose-500">*</span></label>
                                <input id="guru-edit-nip" type="text" name="nip" x-model="editData.nip" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>

                            <div>
                                <label for="guru-edit-nuptk" class="block text-sm font-bold text-slate-700 mb-2">NUPTK</label>
                                <input id="guru-edit-nuptk" type="text" name="nuptk" x-model="editData.nuptk" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>

                            <div class="sm:col-span-2">
                                <label for="guru-edit-nama" class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap &amp; Gelar <span class="text-rose-500">*</span></label>
                                <input id="guru-edit-nama" type="text" name="nama" x-model="editData.nama" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>

                            <div>
                                <label for="guru-edit-jk" class="block text-sm font-bold text-slate-700 mb-2">Jenis Kelamin <span class="text-rose-500">*</span></label>
                                <select id="guru-edit-jk" name="jenis_kelamin" x-model="editData.jenis_kelamin" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>

                            <div>
                                <label for="guru-edit-pendidikan" class="block text-sm font-bold text-slate-700 mb-2">Pendidikan Terakhir</label>
                                <input id="guru-edit-pendidikan" type="text" name="pendidikan" x-model="editData.pendidikan" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>

                            <div>
                                 <label for="guru-edit-email" class="block text-sm font-bold text-slate-700 mb-2">Email Akun Login <span class="text-rose-500">*</span></label>
                                 <input id="guru-edit-email" type="email" name="email" x-model="editData.email" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                                 <p class="text-[10px] text-slate-400 mt-1">Email resmi login tenaga pendidik.</p>
                             </div>

                             <div>
                                <label for="guru-edit-password" class="block text-sm font-bold text-slate-700 mb-2">Ganti Kata Sandi (Opsional)</label>
                                <div class="relative">
                                    <input id="guru-edit-password" :type="showEditPassword ? 'text' : 'password'" name="password" x-model="editPassword" placeholder="Kosongkan jika tidak diubah" class="w-full px-3.5 py-2.5 pr-10 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                                    <button type="button" @click="showEditPassword = !showEditPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 transition" :aria-label="showEditPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'">
                                        <svg x-show="!showEditPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg x-show="showEditPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    </button>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1">Minimal 6 karakter jika ingin mengganti. Kata sandi ini juga berlaku untuk login Wali Kelas.</p>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="guru-edit-hp" class="block text-sm font-bold text-slate-700 mb-2">Nomor Handphone / WhatsApp</label>
                                <input id="guru-edit-hp" type="text" name="no_hp" x-model="editData.no_hp" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            </div>

                            <div class="sm:col-span-2">
                                <label for="guru-edit-role" class="block text-sm font-bold text-slate-700 mb-2">Role Penugasan</label>
                                <select id="guru-edit-role" name="roles_input" x-model="editData.role_selected" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 cursor-pointer">
                                    <option value="">-- Pilih Role Penugasan --</option>
                                    <option value="Pembimbing PKL">Pembimbing PKL</option>
                                    <option value="Hubin">Pokja Hubin (Hubungan Industri)</option>
                                    <option value="Kaprog">Kepala Program Keahlian (Kaprog)</option>
                                    <option value="Wali Kelas">Wali Kelas</option>
                                    <option value="Guru">Guru (Tanpa Role Tambahan)</option>
                                </select>
                                <p class="text-[10px] text-slate-400 mt-1">Pilih peran penugasan utama (Pembimbing PKL, Kaprog, Wali Kelas, dll). Penugasan spesifik rombel/jurusan disinkronkan otomatis.</p>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="guru-edit-jurusan" class="block text-sm font-bold text-slate-700 mb-2">Jurusan / Program Keahlian</label>
                                <select id="guru-edit-jurusan" name="jurusan_id" x-model="editData.jurusan_id" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                                    <option value="">-- Tanpa Jurusan Tertentu --</option>
                                    @foreach($jurusans as $j)
                                        <option value="{{ $j->id }}">{{ $j->singkatan ?: $j->kode }} - {{ $j->nama }} {{ $j->kaprog ? '(Kaprog: ' . $j->kaprog->nama . ')' : '' }}</option>
                                    @endforeach
                                </select>
                                <div x-show="isEditJurusanKaprogOccupied()" class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-amber-900 text-xs flex items-start gap-2.5 mt-2 shadow-2xs">
                                    <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                    <div>
                                        <span class="font-extrabold text-amber-950">Peringatan:</span> Jurusan ini sudah memiliki Kepala Program Keahlian (<strong x-text="getOccupiedKaprogName()"></strong>). Dalam 1 jurusan hanya boleh ada 1 Kaprog.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 bg-slate-50/70 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" @click="isEditModalOpen = false" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 rounded-xl text-xs font-semibold transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold shadow-xs transition">
                            Perbarui Data Guru
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL KELOLA ROLE & PENUGASAN ==================== -->
    <div x-show="isManageRoleModalOpen"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-labelledby="guru-manage-role-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" @click="isManageRoleModalOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-6">
            <div class="relative z-10 w-full max-w-lg transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all border border-slate-100">
                <form :action="'{{ url('admin/guru') }}/' + manageData.id" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="nip" :value="manageData.nip">
                    <input type="hidden" name="nama" :value="manageData.nama">
                    <input type="hidden" name="jenis_kelamin" :value="manageData.jenis_kelamin || 'Laki-laki'">

                    <div class="p-6 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                </svg>
                            </div>
                            <div>
                                <h3 id="guru-manage-role-title" class="text-base font-extrabold text-slate-900">Kelola Role &amp; Penugasan</h3>
                                <p class="text-xs text-slate-400 font-bold" x-text="manageData.nama"></p>
                            </div>
                        </div>
                        <button type="button" @click="isManageRoleModalOpen = false" aria-label="Tutup modal kelola role" class="text-slate-400 hover:text-slate-600 p-2 rounded-xl hover:bg-slate-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="p-6 space-y-4">
                        <!-- Alert Locked Sync from Rombel -->
                        <div x-show="manageData.rombel_wali" class="p-3 bg-sky-50 border border-sky-200 rounded-2xl flex items-start gap-2.5 text-xs text-sky-900">
                            <svg class="w-4 h-4 text-sky-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <div>
                                <span class="font-extrabold">Wali Kelas Aktif:</span> Terdaftar di <strong x-text="manageData.rombel_wali?.nama_rombel || manageData.rombel_wali?.kode_rombel"></strong>. Penugasan wali kelas terkunci otomatis dari data rombel.
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">Role Penugasan Aktif</label>
                            <div class="space-y-2">
                                <!-- Locked Wali Kelas Role Item -->
                                <div x-show="manageData.rombel_wali" class="p-2.5 rounded-xl border border-sky-200 bg-sky-50/80 flex items-center justify-between text-xs font-bold text-sky-800">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                        <span>Wali Kelas (<span x-text="manageData.rombel_wali?.nama_rombel || manageData.rombel_wali?.kode_rombel"></span>)</span>
                                    </div>
                                    <span class="text-[10px] font-bold uppercase bg-sky-200/80 px-2 py-0.5 rounded text-sky-800">Terkunci (Rombel)</span>
                                </div>

                                <!-- Locked Kaprog Role Item -->
                                <div x-show="manageData.jurusan_kaprog" class="p-2.5 rounded-xl border border-emerald-200 bg-emerald-50/80 flex items-center justify-between text-xs font-bold text-emerald-800">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                        <span>Kepala Program Keahlian (<span x-text="manageData.jurusan_kaprog?.singkatan || manageData.jurusan_kaprog?.kode"></span>)</span>
                                    </div>
                                    <span class="text-[10px] font-bold uppercase bg-emerald-200/80 px-2 py-0.5 rounded text-emerald-800">Terkunci (Jurusan)</span>
                                </div>

                                <template x-for="r in ['Pembimbing PKL', 'Hubin']" :key="r">
                                    <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer text-xs font-semibold text-slate-700">
                                        <input type="checkbox" :value="r" x-model="selectedManageRoles" class="w-4 h-4 rounded text-blue-600 border-slate-300">
                                        <span x-text="r"></span>
                                    </label>
                                </template>
                            </div>
                        </div>

                        <input type="hidden" name="roles_input" :value="getCombinedRolesString()">
                    </div>

                    <div class="p-6 bg-slate-50/70 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" @click="isManageRoleModalOpen = false" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 rounded-xl text-xs font-semibold transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 bg-[#0f2942] hover:bg-[#1a385c] text-white rounded-xl text-xs font-bold shadow-xs transition">
                            Simpan Penugasan Role
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL UBAH ROLE MASAL ==================== -->
    <div x-show="isBulkRoleModalOpen"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-labelledby="guru-bulk-role-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" @click="isBulkRoleModalOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-6">
            <div class="relative z-10 w-full max-w-md transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all border border-slate-100">
                <form action="{{ route('admin.guru.bulkRole') }}" method="POST">
                    @csrf
                    <template x-for="id in selectedIds" :key="id">
                        <input type="hidden" name="guru_ids[]" :value="id">
                    </template>

                    <div class="p-6 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
                        <h3 id="guru-bulk-role-title" class="text-base font-extrabold text-slate-900">Ubah Penugasan Role Massal</h3>
                        <button type="button" @click="isBulkRoleModalOpen = false" aria-label="Tutup modal ubah role massal" class="text-slate-400 hover:text-slate-600 p-2 rounded-xl hover:bg-slate-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="p-6 space-y-4">
                        <p class="text-xs text-slate-500">
                            Pilih role penugasan yang akan ditambahkan ke <strong class="text-slate-800" x-text="selectedIds.length"></strong> guru yang dipilih:
                        </p>

                        <div>
                            <label for="guru-bulk-role-select" class="block text-sm font-bold text-slate-700 mb-2">Pilih Role</label>
                            <select id="guru-bulk-role-select" name="bulk_role" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="Pembimbing PKL">Pembimbing PKL</option>
                                <option value="Hubin">Pokja Hubin</option>
                                <option value="Kaprog">Kepala Program (Kaprog)</option>
                                <option value="Wali Kelas">Wali Kelas</option>
                                <option value="Guru">Guru (Pengajar)</option>
                            </select>
                        </div>
                    </div>

                    <div class="p-6 bg-slate-50/70 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" @click="isBulkRoleModalOpen = false" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-700">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-[#0f2942] hover:bg-[#1a385c] text-white rounded-xl text-xs font-bold">
                            Terapkan Penugasan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL KONFIRMASI HAPUS ==================== -->
    <div x-show="isDeleteModalOpen"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-labelledby="guru-delete-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" @click="isDeleteModalOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-6">
            <div class="relative z-10 w-full max-w-md transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all border border-slate-100">
                <form :action="'{{ url('admin/guru') }}/' + deleteId" method="POST">
                    @csrf
                    @method('DELETE')

                    <div class="p-6 text-center">
                        <div class="w-14 h-14 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-4 border border-rose-100">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <h3 id="guru-delete-title" class="text-base font-extrabold text-slate-900">Hapus Data Guru?</h3>
                        <p class="text-xs text-slate-500 mt-2">
                            Apakah Anda yakin ingin menghapus <strong class="text-slate-800" x-text="deleteName"></strong> dari sistem? Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>

                    <div class="p-6 bg-slate-50/70 border-t border-slate-100 flex items-center justify-center gap-3">
                        <button type="button" @click="isDeleteModalOpen = false" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 rounded-xl text-xs font-semibold transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold shadow-xs transition">
                            Ya, Hapus Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    function guruApp() {
        return {
            selectedIds: [],
            selectedNips: [],
            allSelected: false,

            isCreateModalOpen: false,
            isEditModalOpen: false,
            isManageRoleModalOpen: false,
            isBulkRoleModalOpen: false,
            isDeleteModalOpen: false,

            editData: {},
            manageData: {},
            selectedManageRoles: [],

            editPassword: '',
            showEditPassword: false,

            jurusansData: @json($jurusans),
            createRoleSelected: '',
            createJurusanId: '',

            isEditJurusanKaprogOccupied() {
                if (this.editData.role_selected !== 'Kaprog' || !this.editData.jurusan_id) return false;
                const jur = this.jurusansData.find(j => j.id == this.editData.jurusan_id);
                return jur && jur.kaprog_guru_id && jur.kaprog_guru_id != this.editData.id;
            },

            getOccupiedKaprogName() {
                if (!this.editData.jurusan_id) return '';
                const jur = this.jurusansData.find(j => j.id == this.editData.jurusan_id);
                return jur?.kaprog?.nama || 'Guru lain';
            },

            isCreateJurusanKaprogOccupied() {
                if (this.createRoleSelected !== 'Kaprog' || !this.createJurusanId) return false;
                const jur = this.jurusansData.find(j => j.id == this.createJurusanId);
                return jur && jur.kaprog_guru_id;
            },

            getCreateOccupiedKaprogName() {
                if (!this.createJurusanId) return '';
                const jur = this.jurusansData.find(j => j.id == this.createJurusanId);
                return jur?.kaprog?.nama || 'Guru lain';
            },

            deleteId: '',
            deleteName: '',

            get selectedNipsText() {
                if (this.selectedNips.length === 0) return '';
                const sample = this.selectedNips.slice(0, 3).map(n => 'NIP: ' + n.substring(0, 8) + '...').join(', ');
                return '• ' + sample;
            },

            toggleSelectAll(e) {
                const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
                this.selectedIds = [];
                this.selectedNips = [];
                if (e.target.checked) {
                    checkboxes.forEach(cb => {
                        this.selectedIds.push(cb.value);
                        this.selectedNips.push(cb.dataset.nip);
                    });
                    this.allSelected = true;
                } else {
                    this.allSelected = false;
                }
            },

            toggleSelect(id, nip) {
                const index = this.selectedIds.indexOf(id);
                if (index > -1) {
                    this.selectedIds.splice(index, 1);
                    this.selectedNips.splice(index, 1);
                } else {
                    this.selectedIds.push(id);
                    this.selectedNips.push(nip);
                }
                const totalVisible = document.querySelectorAll('tbody input[type="checkbox"]').length;
                this.allSelected = this.selectedIds.length === totalVisible && totalVisible > 0;
            },

            clearSelection() {
                this.selectedIds = [];
                this.selectedNips = [];
                this.allSelected = false;
            },

            openCreateModal() {
                this.isCreateModalOpen = true;
            },

            openEditModal(data) {
                this.editData = Object.assign({}, data);
                this.editPassword = '';
                this.showEditPassword = false;
                let selectedRole = 'Guru';
                if (Array.isArray(data.roles_list)) {
                    if (data.roles_list.some(r => r.includes('Pembimbing PKL') || r === 'Pembimbing PKL')) {
                        selectedRole = 'Pembimbing PKL';
                    } else if (data.roles_list.some(r => r.includes('Hubin'))) {
                        selectedRole = 'Hubin';
                    } else if (data.roles_list.some(r => r.includes('Kaprog') || r.includes('Kepala Program'))) {
                        selectedRole = 'Kaprog';
                    } else if (data.roles_list.some(r => r.includes('Wali Kelas'))) {
                        selectedRole = 'Wali Kelas';
                    } else if (data.roles_list.length > 0 && data.roles_list[0] === 'Guru') {
                        selectedRole = 'Guru';
                    }
                }
                this.editData.role_selected = selectedRole;
                this.isEditModalOpen = true;
            },

            openManageRoleModal(data) {
                this.manageData = Object.assign({}, data);
                const baseRoles = ['Pembimbing PKL', 'Hubin'];
                this.selectedManageRoles = Array.isArray(data.roles_list)
                    ? data.roles_list.filter(r => baseRoles.includes(r))
                    : [];
                this.isManageRoleModalOpen = true;
            },

            getCombinedRolesString() {
                const roles = [...this.selectedManageRoles];
                if (this.manageData.rombel_wali) {
                    const rName = this.manageData.rombel_wali.nama_rombel || this.manageData.rombel_wali.kode_rombel;
                    if (!roles.includes('Wali Kelas')) roles.unshift('Wali Kelas');
                    if (rName && !roles.includes('Wali Kelas ' + rName)) roles.push('Wali Kelas ' + rName);
                }
                if (this.manageData.jurusan_kaprog) {
                    const jName = this.manageData.jurusan_kaprog.singkatan || this.manageData.jurusan_kaprog.kode;
                    if (!roles.includes('Kaprog')) roles.unshift('Kaprog');
                    if (jName && !roles.includes('Kepala Program Keahlian ' + jName)) roles.push('Kepala Program Keahlian ' + jName);
                }
                return roles.join(', ');
            },

            openBulkRoleModal() {
                this.isBulkRoleModalOpen = true;
            },


            confirmDelete(id, name) {
                this.deleteId = id;
                this.deleteName = name;
                this.isDeleteModalOpen = true;
            },

            toggleStatus(id, newStatus) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ url("admin/guru") }}/' + id + '/toggle-status';
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = document.querySelector('meta[name="csrf-token"]').content;
                const statusInput = document.createElement('input');
                statusInput.type = 'hidden';
                statusInput.name = 'status';
                statusInput.value = newStatus;
                form.appendChild(csrf);
                form.appendChild(statusInput);
                document.body.appendChild(form);
                form.submit();
            },

            bulkInvite() {
                if (this.selectedIds.length === 0) return;
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("admin.guru.bulkInvite") }}';
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = document.querySelector('meta[name="csrf-token"]').content;
                form.appendChild(csrf);
                this.selectedIds.forEach(id => {
                    const inp = document.createElement('input');
                    inp.type = 'hidden';
                    inp.name = 'guru_ids[]';
                    inp.value = id;
                    form.appendChild(inp);
                });
                document.body.appendChild(form);
                form.submit();
            },

            exportSelected() {
                window.location.href = '{{ route("admin.guru.export") }}?selected=' + this.selectedIds.join(',');
            },

            bulkDelete() {
                if (!this.selectedIds.length) return;
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('admin.guru.bulkDelete') }}';
                form.dataset.deleteTemporary = 'true';
                form.innerHTML = '<input type="hidden" name="_token" value="{{ csrf_token() }}">' + this.selectedIds.map(id => `<input type="hidden" name="ids[]" value="${id}">`).join('');
                document.body.appendChild(form);
                window.confirmDeleteAction(form, `Hapus ${this.selectedIds.length} data guru terpilih secara permanen?`);
            }
        }
    }

    function updatePerPage(val) {
        const url = new URL(window.location.href);
        url.searchParams.set('per_page', val);
        url.searchParams.set('page', 1);
        window.location.href = url.toString();
    }
</script>
@endpush
@endsection
