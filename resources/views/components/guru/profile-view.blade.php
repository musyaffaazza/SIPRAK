@props([
    'user',
    'action',
    'roleLabel' => 'Guru',
    'title' => 'Profil Guru',
    'signatureEnabled' => true,
])

@php
    $guru = $user?->guru;
    $profileName = $guru?->nama ?: ($user?->username ?: $roleLabel);
    $profileInitials = $guru?->initials ?: strtoupper(substr($profileName, 0, 2));
    $avatarUrl = $user?->avatar_url ? asset('storage/' . $user->avatar_url) : null;
    $signatureUrl = $guru?->ttd_elektronik_url ? asset('storage/' . $guru->ttd_elektronik_url) : null;
    $jenisKelamin = match ($guru?->jenis_kelamin) {
        'P', 'Perempuan' => 'Perempuan',
        'L', 'Laki-laki' => 'Laki-laki',
        default => $guru?->jenis_kelamin ?: '-',
    };

    $readonlyFields = [
        ['label' => 'NIP', 'value' => $guru?->nip ?: '-'],
        ['label' => 'NUPTK', 'value' => $guru?->nuptk ?: '-'],
        ['label' => 'Nama Lengkap', 'value' => $profileName],
        ['label' => 'Jenis Kelamin', 'value' => $jenisKelamin],
        ['label' => 'Pendidikan Terakhir', 'value' => $guru?->pendidikan ?: '-', 'full' => true],
    ];
@endphp

<div class="space-y-5">
    <div>
        <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-tight text-[#0f2942]">{{ $title }}</h1>
        <p class="mt-1 text-xs sm:text-sm text-slate-500">Lihat data pokok kepegawaian serta perbarui foto profil dan kata sandi akun Anda.</p>
    </div>

    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <!-- Foto Profil Header Card (matching siswa profile) -->
        <section class="rounded-2xl border border-slate-200 bg-gradient-to-r from-white to-[#eef5f8] p-5 sm:p-6 shadow-2xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    @if($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="Foto {{ $profileName }}" width="64" height="64" class="h-16 w-16 rounded-xl object-cover border border-slate-200 shrink-0">
                    @else
                        <div class="h-16 w-16 rounded-xl bg-[#0f2942] text-white flex items-center justify-center text-xl font-extrabold shrink-0">
                            {{ $profileInitials }}
                        </div>
                    @endif
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900">{{ $profileName }}</h2>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $roleLabel }} · NIP: {{ $guru?->nip ?: '-' }}</p>
                        <p class="mt-0.5 text-[11px] text-slate-400">Gunakan foto JPG, JPEG, atau PNG maksimal 2 MB.</p>
                    </div>
                </div>

                <label class="inline-flex shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-[#0f2942] shadow-2xs transition hover:bg-slate-50">
                    <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L21 16m-9-9h.01M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 002 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>Pilih Foto</span>
                    <input type="file" name="avatar" accept="image/png,image/jpeg" class="hidden">
                </label>
            </div>
        </section>

        <!-- Data Pokok -->
        <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-extrabold text-slate-900">Data Pokok</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-4">
                @foreach($readonlyFields as $field)
                    <div class="{{ !empty($field['full']) ? 'sm:col-span-2' : '' }}">
                        <label class="mb-1.5 block text-xs font-bold text-slate-800">{{ $field['label'] }}</label>
                        <div class="min-h-11 rounded-xl bg-[#eef3ff] px-3.5 py-3 text-sm text-slate-700 flex items-center">
                            <span class="truncate">{{ $field['value'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Tanda Tangan Elektronik (E-Sign) -->
        @if($guru)
        @if(!$signatureEnabled)
        <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs space-y-4">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                <div class="flex items-start gap-3">
                    <span class="w-9 h-9 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center shrink-0" aria-hidden="true">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                    </span>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-sm font-extrabold text-slate-700">Tanda Tangan Elektronik (E-Sign)</h3>
                            <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 px-2.5 py-0.5 text-[11px] font-bold text-slate-600">Nonaktif</span>
                        </div>
                        <p class="mt-0.5 text-xs text-slate-500">E-Sign tidak digunakan pada role {{ $roleLabel }}. Data tanda tangan Anda tetap tersimpan aman dan tidak dihapus.</p>
                    </div>
                </div>
            </div>

            @if($signatureUrl)
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 flex items-center justify-center opacity-60">
                    <img src="{{ $signatureUrl }}" alt="E-Sign {{ $profileName }} (Nonaktif)" class="max-h-32 w-auto object-contain grayscale">
                </div>
            @else
                <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/60 px-4 py-5 text-center text-xs text-slate-400">
                    Belum ada E-Sign yang tersimpan. Fitur ini dapat diaktifkan dan diubah saat Anda bertugas pada role Wali Kelas, Kaprog, atau Hubin.
                </div>
            @endif
        </section>
        @else
        <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs space-y-4"
                 x-data="{
                     hasSaved: {{ $signatureUrl ? 'true' : 'false' }},
                     editing: {{ $signatureUrl ? 'false' : 'true' }},
                     removeFlag: false,
                     hasDrawn: false,
                     drawing: false,
                     mode: 'canvas',
                     uploadError: '',
                     uploadedImg: null,
                     threshold: 185,
                     previewDataUrl: '',
                     signatureData: '',
                     switchMode(next) {
                         this.mode = next;
                         this.uploadError = '';
                         if (next === 'canvas') {
                             this.initCanvas();
                         }
                     },
                     handleUpload(e) {
                         this.uploadError = '';
                         const file = e.target.files?.[0];
                         if (!file) return;
                         if (!['image/png', 'image/jpeg', 'image/jpg'].includes(file.type)) {
                             this.uploadError = 'Format file harus PNG, JPG, atau JPEG.';
                             return;
                         }
                         if (file.size > 2 * 1024 * 1024) {
                             this.uploadError = 'Ukuran file maksimal 2 MB.';
                             return;
                         }
                         const reader = new FileReader();
                         reader.onload = () => {
                             const img = new Image();
                             img.onload = () => {
                                 this.uploadedImg = img;
                                 this.removeFlag = false;
                                 this.processUpload();
                             };
                             img.src = reader.result;
                         };
                         reader.readAsDataURL(file);
                     },
                     processUpload() {
                         const img = this.uploadedImg;
                         if (!img) return;
                         const maxW = 500;
                         const scale = img.width > maxW ? (maxW / img.width) : 1;
                         const w = Math.max(1, Math.round(img.width * scale));
                         const h = Math.max(1, Math.round(img.height * scale));
                         const tmp = document.createElement('canvas');
                         tmp.width = w;
                         tmp.height = h;
                         const ctx = tmp.getContext('2d');
                         ctx.drawImage(img, 0, 0, w, h);
                         const imgData = ctx.getImageData(0, 0, w, h);
                         const d = imgData.data;
                         const th = Number(this.threshold);
                         let minX = w, minY = h, maxX = 0, maxY = 0, found = false;
                         for (let y = 0; y < h; y++) {
                             for (let x = 0; x < w; x++) {
                                 const i = (y * w + x) * 4;
                                 const r = d[i], g = d[i + 1], b = d[i + 2], a = d[i + 3];
                                 const lum = 0.299 * r + 0.587 * g + 0.114 * b;
                                 if (a < 30 || lum >= th) {
                                     d[i + 3] = 0;
                                 } else {
                                     const darkness = Math.min(255, Math.max(140, Math.round(((th - lum) / Math.max(th, 1)) * 320)));
                                     d[i] = 15;
                                     d[i + 1] = 41;
                                     d[i + 2] = 66;
                                     d[i + 3] = darkness;
                                     if (x < minX) minX = x;
                                     if (y < minY) minY = y;
                                     if (x > maxX) maxX = x;
                                     if (y > maxY) maxY = y;
                                     found = true;
                                 }
                             }
                         }
                         ctx.putImageData(imgData, 0, 0);
                         if (found) {
                             const pad = 12;
                             const sx = Math.max(0, minX - pad);
                             const sy = Math.max(0, minY - pad);
                             const sw = Math.min(w - sx, (maxX - minX) + pad * 2 + 1);
                             const sh = Math.min(h - sy, (maxY - minY) + pad * 2 + 1);
                             const out = document.createElement('canvas');
                             out.width = sw;
                             out.height = sh;
                             out.getContext('2d').drawImage(tmp, sx, sy, sw, sh, 0, 0, sw, sh);
                             const url = out.toDataURL('image/png');
                             this.previewDataUrl = url;
                             this.signatureData = url;
                             this.hasDrawn = true;
                         } else {
                             this.previewDataUrl = '';
                             this.signatureData = '';
                             this.hasDrawn = false;
                             this.uploadError = 'Tinta tanda tangan tidak terdeteksi. Coba geser slider sensitivitas ke kanan.';
                         }
                     },
                     clearAll() {
                         this.clearCanvas();
                         this.uploadedImg = null;
                         this.previewDataUrl = '';
                         this.uploadError = '';
                         if (this.$refs.sigFileInput) this.$refs.sigFileInput.value = '';
                     },
                     initCanvas() {
                         this.$nextTick(() => {
                             const canvas = this.$refs.sigCanvas;
                             if (!canvas) return;
                             const ratio = Math.max(window.devicePixelRatio || 1, 1);
                             const rect = canvas.getBoundingClientRect();
                             if (rect.width === 0 || rect.height === 0) return;
                             canvas.width = rect.width * ratio;
                             canvas.height = rect.height * ratio;
                             const ctx = canvas.getContext('2d');
                             ctx.scale(ratio, ratio);
                             ctx.lineCap = 'round';
                             ctx.lineJoin = 'round';
                             ctx.lineWidth = 2.4;
                             ctx.strokeStyle = '#0f2942';
                         });
                     },
                     getPoint(e) {
                         const rect = this.$refs.sigCanvas.getBoundingClientRect();
                         return { x: e.clientX - rect.left, y: e.clientY - rect.top };
                     },
                     startDraw(e) {
                         const canvas = this.$refs.sigCanvas;
                         if (!canvas) return;
                         if (!canvas.width || !canvas.height) this.initCanvas();
                         const ctx = canvas.getContext('2d');
                         const p = this.getPoint(e);
                         this.drawing = true;
                         this.hasDrawn = true;
                         this.removeFlag = false;
                         ctx.beginPath();
                         ctx.moveTo(p.x, p.y);
                         canvas.setPointerCapture?.(e.pointerId);
                     },
                     moveDraw(e) {
                         if (!this.drawing) return;
                         const ctx = this.$refs.sigCanvas.getContext('2d');
                         const p = this.getPoint(e);
                         ctx.lineTo(p.x, p.y);
                         ctx.stroke();
                     },
                     endDraw() {
                         if (!this.drawing) return;
                         this.drawing = false;
                         this.signatureData = this.$refs.sigCanvas.toDataURL('image/png');
                     },
                     clearCanvas() {
                         const canvas = this.$refs.sigCanvas;
                         if (!canvas) return;
                         const ctx = canvas.getContext('2d');
                         ctx.clearRect(0, 0, canvas.width, canvas.height);
                         this.hasDrawn = false;
                         this.signatureData = '';
                     },
                     startReplace() {
                         this.editing = true;
                         this.clearAll();
                         if (this.mode === 'canvas') this.initCanvas();
                     },
                     markRemove() {
                         this.hasSaved = false;
                         this.removeFlag = true;
                         this.editing = true;
                         this.clearAll();
                         if (this.mode === 'canvas') this.initCanvas();
                     }
                 }"
                 x-init="if (editing && mode === 'canvas') initCanvas()">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                <div class="flex items-start gap-3">
                    <span class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 border border-slate-200/80 flex items-center justify-center shrink-0" aria-hidden="true">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Tanda Tangan Elektronik (E-Sign)</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Gambar langsung di canvas atau unggah foto tanda tangan, lalu klik Simpan Perubahan.</p>
                    </div>
                </div>

                @if($signatureUrl)
                    <div class="flex items-center gap-2" x-show="hasSaved && !editing">
                        <button type="button" @click="startReplace()" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-[#0f2942] hover:bg-slate-50 transition">
                            Ganti E-Sign
                        </button>
                        <button type="button" @click="markRemove()" class="rounded-xl border border-rose-200 bg-white px-3.5 py-2 text-xs font-bold text-rose-700 hover:bg-rose-50 transition">
                            Hapus
                        </button>
                    </div>
                @endif
            </div>

            <input type="hidden" name="signature_data" :value="signatureData">
            <input type="hidden" name="remove_signature" :value="removeFlag ? '1' : '0'">

            @if($signatureUrl)
                <div x-show="hasSaved && !editing" class="rounded-xl border border-slate-200 bg-slate-50/60 p-4 flex items-center justify-center">
                    <img src="{{ $signatureUrl }}" alt="E-Sign {{ $profileName }}" class="max-h-32 w-auto object-contain">
                </div>
            @endif

            <div x-show="editing" x-cloak class="space-y-3">
                <div class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-slate-50 p-1 text-xs font-bold">
                    <button type="button"
                            @click="switchMode('canvas')"
                            :class="mode === 'canvas' ? 'bg-[#0f2942] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                            class="rounded-lg px-3.5 py-1.5 transition">
                        Gambar di Canvas
                    </button>
                    <button type="button"
                            @click="switchMode('upload')"
                            :class="mode === 'upload' ? 'bg-[#0f2942] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                            class="rounded-lg px-3.5 py-1.5 transition">
                        Upload Gambar
                    </button>
                </div>

                <div x-show="mode === 'canvas'" class="relative rounded-xl border-2 border-dashed border-slate-300 bg-slate-50/40 overflow-hidden">
                    <canvas x-ref="sigCanvas"
                            @pointerdown="startDraw($event)"
                            @pointermove="moveDraw($event)"
                            @pointerup="endDraw()"
                            @pointercancel="endDraw()"
                            @pointerleave="endDraw()"
                            class="w-full h-44 block cursor-crosshair touch-none"></canvas>
                    <div x-show="!hasDrawn" class="pointer-events-none absolute inset-0 flex items-center justify-center text-xs font-medium text-slate-400">
                        Tanda tangan di sini menggunakan mouse atau layar sentuh
                    </div>
                </div>

                <div x-show="mode === 'upload'" x-cloak class="space-y-3">
                    <div class="flex flex-wrap items-center gap-3">
                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-[#0f2942] shadow-2xs transition hover:bg-slate-50">
                            <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span>Pilih Foto Tanda Tangan</span>
                            <input type="file" x-ref="sigFileInput" accept="image/png,image/jpeg" @change="handleUpload($event)" class="hidden">
                        </label>
                        <p class="text-[11px] text-slate-500">Foto di atas kertas putih polos dengan pencahayaan terang dan tinta pulpen hitam/biru (maks. 2 MB).</p>
                    </div>

                    <p x-show="uploadError" x-text="uploadError" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-medium text-rose-700"></p>

                    <div x-show="uploadedImg" class="space-y-3">
                        <div class="flex flex-wrap items-center gap-3 text-xs">
                            <label for="sig-threshold" class="font-bold text-slate-700 whitespace-nowrap">Sensitivitas Hapus Latar:</label>
                            <input id="sig-threshold" type="range" min="100" max="245" x-model="threshold" @input="processUpload()" class="flex-1 min-w-[160px] accent-[#0f2942]">
                            <span class="w-10 text-right font-mono font-bold text-slate-600 tabular-nums" x-text="threshold"></span>
                        </div>

                        <div x-show="previewDataUrl"
                             class="rounded-xl border border-slate-200 p-4 flex items-center justify-center"
                             style="background-image: linear-gradient(45deg, #f1f5f9 25%, transparent 25%), linear-gradient(-45deg, #f1f5f9 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #f1f5f9 75%), linear-gradient(-45deg, transparent 75%, #f1f5f9 75%); background-size: 16px 16px; background-position: 0 0, 0 8px, 8px -8px, -8px 0px;">
                            <img :src="previewDataUrl" alt="Pratinjau E-Sign transparan" class="max-h-32 w-auto object-contain">
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                    <span class="text-slate-500" x-show="removeFlag">E-Sign lama akan dihapus saat Anda menekan Simpan Perubahan.</span>
                    <span class="text-slate-400" x-show="!removeFlag && !hasDrawn">Belum ada tanda tangan baru.</span>
                    <span class="text-emerald-700 font-semibold" x-show="hasDrawn">Tanda tangan siap disimpan.</span>

                    <div class="flex items-center gap-2 ml-auto">
                        @if($signatureUrl)
                            <button type="button" x-show="hasSaved" @click="editing = false; clearAll();" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-bold text-slate-600 hover:bg-slate-50 transition">
                                Batal
                            </button>
                        @endif
                        <button type="button" @click="clearAll()" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-bold text-slate-700 hover:bg-slate-50 transition">
                            Bersihkan
                        </button>
                        <button type="submit" class="rounded-xl bg-[#0f2942] px-4 py-2 font-bold text-white hover:bg-[#1a385c] transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </section>
        @endif
        @endif

        <!-- Keamanan Akun -->
        <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs">
            <div class="flex items-start gap-3 border-b border-slate-100 pb-4">
                <span class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 border border-slate-200/80 flex items-center justify-center shrink-0" aria-hidden="true">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 2h12a2 2 0 002-2v-6a2 2 0 00-2-2h-1V7a5 5 0 00-10 0v2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                    </svg>
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Keamanan Akun</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Perbarui password secara berkala untuk menjaga keamanan akun SIPRAK.</p>
                </div>
            </div>

            <div class="mt-4 rounded-xl border border-sky-100 bg-[#f4f8fb] px-4 py-3 text-xs text-slate-600">
                Kosongkan kedua field password jika tidak ingin mengubah password saat menyimpan profil.
            </div>

            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-ui.input name="password" type="password" label="Password Baru (opsional)" autocomplete="new-password" />
                <x-ui.input name="password_confirmation" type="password" label="Konfirmasi Password" autocomplete="new-password" />
            </div>

            <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                <p class="text-[11px] text-slate-500">Gunakan minimal 8 karakter dengan kombinasi huruf dan angka.</p>
                <button type="submit" class="rounded-xl bg-[#0f2942] px-5 py-2.5 text-xs font-bold text-white hover:bg-[#1a385c] transition">
                    Simpan Perubahan
                </button>
            </div>
        </section>
    </form>
</div>
