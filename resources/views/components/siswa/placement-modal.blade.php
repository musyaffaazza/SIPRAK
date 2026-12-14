@props([
    'id',
    'badge',
    'title',
    'description',
    'step2',
    'icon' => 'lock',
])

<div id="{{ $id }}" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs">
    <div class="w-full max-w-[440px] rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl">
        <div class="flex items-start justify-between gap-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-sky-100 bg-[#eef5f8] text-[#0f2942]" aria-hidden="true">
                @if($icon === 'calendar-x')
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 14l4 4m0-4l-4 4"/>
                    </svg>
                @else
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                @endif
            </span>

            <button type="button"
                    data-close-placement-alert
                    aria-label="Tutup popup"
                    class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="mt-4">
            <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/80 bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-[#0f2942]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#0f2942]" aria-hidden="true"></span>
                <span>{{ $badge }}</span>
            </span>

            <h2 id="{{ $id }}-title" class="mt-3 text-lg font-extrabold tracking-tight text-slate-900">{{ $title }}</h2>
            <p class="mt-1.5 text-xs sm:text-[13px] leading-relaxed text-slate-600">{{ $description }}</p>
        </div>

        <ol class="mt-4 space-y-2.5 rounded-xl border border-slate-100 bg-slate-50/80 p-3.5">
            <li class="flex items-center gap-2.5 text-xs font-medium text-slate-700">
                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0f2942] text-[11px] font-bold text-white">1</span>
                <span>Ajukan lokasi industri dan unggah berkas persyaratan</span>
            </li>
            <li class="flex items-center gap-2.5 text-xs font-medium text-slate-500">
                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-slate-200/80 text-[11px] font-bold text-slate-600">2</span>
                <span>{{ $step2 }}</span>
            </li>
        </ol>

        <div class="mt-6 flex items-center justify-end gap-2.5">
            <button type="button"
                    data-close-placement-alert
                    class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                Nanti
            </button>
            <a href="{{ route('siswa.ajukan-pkl') }}"
               class="inline-flex items-center gap-1.5 rounded-xl bg-[#0f2942] px-4 py-2 text-xs font-bold text-white shadow-2xs hover:bg-[#112f4c] transition">
                <span>Ajukan PKL</span>
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6l6 6-6 6"/>
                </svg>
            </a>
        </div>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById(@json($id));
        if (!modal) return;
        let lastTrigger = null;

        function close() {
            modal.classList.add('hidden');
            lastTrigger?.focus();
        }

        document.querySelectorAll('[data-placement-alert]').forEach((trigger) => {
            trigger.addEventListener('click', (event) => {
                event.preventDefault();
                lastTrigger = trigger;
                modal.classList.remove('hidden');
                modal.querySelector('[data-close-placement-alert]')?.focus();
            });
        });
        modal.querySelectorAll('[data-close-placement-alert]').forEach((btn) => btn.addEventListener('click', close));
        modal.addEventListener('click', (event) => {
            if (event.target === modal) close();
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) close();
        });
    })();
</script>
