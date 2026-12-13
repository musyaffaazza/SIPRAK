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
    class="bg-white border rounded-2xl p-4"
>
    <form x-ref="form" class="relative">
        <label for="student-search" class="block text-sm font-bold text-slate-700 mb-2">Pilih siswa bimbingan</label>
        <input type="hidden" name="siswa_id" :value="selected">
        <div class="relative">
            <input
                id="student-search"
                type="search"
                x-model="query"
                @focus="open = true"
                @keydown.escape="open = false"
                @keydown.enter.prevent="filtered[0] && choose(filtered[0])"
                :placeholder="selectedName || 'Ketik nama, NIS, atau NISN...'"
                autocomplete="off"
                class="w-full px-4 py-3 pr-11 bg-slate-50 border rounded-xl outline-none focus:ring-2 focus:ring-sky-500"
                aria-describedby="student-search-help"
            >
            <button type="button" @click="open = !open" class="absolute inset-y-0 right-0 px-4 text-slate-400" aria-label="Tampilkan daftar siswa">⌄</button>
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
