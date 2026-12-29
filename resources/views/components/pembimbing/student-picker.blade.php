@props(['students', 'student'])

@php
    $studentOptions = $students->map(fn ($item) => [
        'id' => $item->id,
        'nama' => $item->nama,
        'nisn' => $item->nisn,
        'nis' => $item->nis,
        'kelas' => $item->rombel?->nama_rombel ?? $item->rombel?->nama_kode ?? '-',
    ])->values();
@endphp

<style>[x-cloak]{display:none!important}</style>
<div
    x-data="{
        open: false,
        query: '',
        selected: @js($student?->id),
        selectedName: @js($student?->nama),
        students: @js($studentOptions),
        get filtered() {
            const query = this.query.trim().toLocaleLowerCase();
            return this.students.filter(item => !query || [item.nama, item.nisn, item.nis, item.kelas]
                .join(' ').toLocaleLowerCase().includes(query));
        },
        choose(item) {
            this.selected = item.id;
            this.selectedName = item.nama;
            this.open = false;
            this.$nextTick(() => this.$refs.form.submit());
        }
    }"
    @click.outside="open = false"
    class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-2xs"
>
    <form x-ref="form" class="relative">
        <label for="student-search" class="block text-sm font-bold text-slate-700 mb-2">Pilih siswa bimbingan</label>
        <input type="hidden" name="siswa_id" :value="selected">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <input
                id="student-search"
                type="search"
                x-model="query"
                @focus="open = true"
                @keydown.escape="open = false"
                @keydown.enter.prevent="filtered[0] && choose(filtered[0])"
                :placeholder="selectedName || 'Ketik nama, NIS, atau NISN...'"
                autocomplete="off"
                class="w-full h-12 pl-10 pr-11 bg-slate-50/80 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition"
                aria-describedby="student-search-help"
            >
            <button type="button" @click="open = !open" class="absolute inset-y-0 right-0 px-4 text-slate-400 hover:text-slate-600 transition" aria-label="Tampilkan daftar siswa">⌄</button>
        </div>
        <p id="student-search-help" class="mt-2 text-xs text-slate-500">Cari berdasarkan nama, NIS, NISN, atau kelas.</p>
        <div x-show="open" x-cloak x-transition class="absolute z-20 mt-2 w-full overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">
            <div x-show="filtered.length === 0" class="px-4 py-4 text-sm text-slate-500">Siswa tidak ditemukan.</div>
            <div x-show="filtered.length > 0" class="max-h-72 overflow-y-auto p-1">
                <template x-for="item in filtered" :key="item.id">
                    <button type="button" @click="choose(item)" class="flex w-full items-center justify-between gap-4 rounded-lg px-3 py-3 text-left hover:bg-sky-50">
                        <span class="min-w-0"><b class="block truncate text-slate-800" x-text="item.nama"></b><small class="block text-slate-500" x-text="item.kelas"></small></span>
                        <span class="shrink-0 text-xs text-slate-400" x-text="item.nisn"></span>
                    </button>
                </template>
            </div>
        </div>
    </form>
</div>
