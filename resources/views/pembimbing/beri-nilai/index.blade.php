@extends('layouts.pembimbing')
@section('title', 'Beri Nilai - SIPRAK')
@section('content')
@php
    $industri = $student?->pengajuanPkl?->industri;
    $kelasNama = $student?->rombel?->nama_kode ?? $student?->rombel?->nama_rombel ?? '-';
    $isFinished = $student && (($student->status_pkl === 'Selesai')
        || ($student->pengajuanPkl?->tanggal_selesai && $student->pengajuanPkl->tanggal_selesai->isPast()));
    $mulaiStr = $student?->pengajuanPkl?->tanggal_mulai?->locale('id')->translatedFormat('d M Y') ?? '-';
    $selesaiStr = $student?->pengajuanPkl?->tanggal_selesai?->locale('id')->translatedFormat('d M Y') ?? '-';
    $pembimbingLapangan = $industri?->pembimbing_nama ?? $industri?->kontak_nama ?? 'Belum ditentukan';
    $attendanceTotal = $attendanceTotal ?? 0;
    $hadirCount = $hadirCount ?? 0;
    $jurnalTotalCount = $jurnalTotalCount ?? 0;
    $jurnalApprovedCount = $jurnalApprovedCount ?? 0;
@endphp

<div class="space-y-5" x-data="{ showPicker: false }">
    {{-- Top Breadcrumb & Actions --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-400" aria-label="Breadcrumb">
            <span>Guru Pembimbing</span>
            <span aria-hidden="true">›</span>
            <span class="text-slate-500">Beri Nilai</span>
            @if($student)
                <span aria-hidden="true">›</span>
                <span class="font-bold text-slate-800">{{ $student->nama }}</span>
            @endif
        </nav>

        <div class="flex items-center gap-2">
            @if($students->count() > 1)
                <button type="button"
                        @click="showPicker = !showPicker"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-700 shadow-xs transition">
                    <span>Ganti Siswa</span>
                </button>
            @endif
            <a href="{{ route('pembimbing.murid.index') }}"
               class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-700 shadow-xs transition">
                <span aria-hidden="true">←</span>
                <span>Kembali ke Daftar Murid</span>
            </a>
        </div>
    </div>

    <div x-show="showPicker" x-cloak x-transition>
        <x-pembimbing.student-picker :students="$students" :student="$student" />
    </div>

    {{-- Role Authorization Notice --}}
    <div class="rounded-2xl border border-sky-100 bg-sky-50/70 px-5 py-4 flex items-start gap-3.5">
        <span class="w-8 h-8 rounded-lg bg-white border border-sky-200 text-[#1d516b] flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
        </span>
        <div class="text-xs leading-relaxed text-slate-600">
            <p class="font-extrabold text-slate-900">Hak Akses Otorisasi Nilai Akhir (Role Pembimbing PKL)</p>
            <p class="mt-0.5">
                Halaman evaluasi dan menu <strong class="text-slate-800">“Beri Nilai”</strong> ini dikhususkan bagi Guru Pembimbing untuk memberikan penilaian akhir resmi bersama instruktur industri sebelum diteruskan ke kurikulum dan rapor. Akun <em>Wali Kelas</em> tidak memiliki menu ini dan hanya memantau progres kehadiran &amp; jurnal.
            </p>
        </div>
    </div>

    @if($student)
    {{-- Hidden title anchor for clarity & test compatibility --}}
    <h1 class="sr-only">Beri Nilai — {{ $student->nama }}</h1>

    {{-- Student Profile Summary Card --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="flex items-start sm:items-center gap-4">
            <span class="w-12 h-12 rounded-full bg-sky-100 text-[#1d516b] font-extrabold text-sm flex items-center justify-center shrink-0">
                {{ $student->initials }}
            </span>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-xl font-extrabold tracking-tight text-slate-900">{{ $student->nama }}</h2>
                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-bold {{ $isFinished ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-sky-200 bg-sky-50 text-[#1d516b]' }}">
                        {{ $isFinished ? 'Selesai Masa PKL' : 'Aktif Magang' }}
                    </span>
                    <span class="inline-flex items-center rounded-lg border border-indigo-200 bg-indigo-50/70 px-2.5 py-0.5 text-[11px] font-bold text-indigo-700">
                        {{ $kelasNama }}
                    </span>
                </div>
                <p class="mt-1 text-xs text-slate-500">
                    NISN: <strong class="font-semibold text-slate-700">{{ $student->nisn ?? '-' }}</strong>
                    <span class="mx-1.5 text-slate-300">·</span>
                    Industri: <strong class="font-semibold text-slate-700">{{ $industri?->nama ?? 'Belum ada penempatan' }}</strong>@if($industri?->bidang_usaha) (Divisi {{ $industri->bidang_usaha }})@endif
                </p>
                <p class="mt-0.5 text-xs text-slate-500">
                    Periode: <strong class="font-semibold text-slate-700">{{ $mulaiStr }} – {{ $selesaiStr }}</strong>
                    <span class="mx-1.5 text-slate-300">·</span>
                    Pembimbing Lapangan: <strong class="font-semibold text-slate-700">{{ $pembimbingLapangan }}</strong>
                </p>
            </div>
        </div>

        <div class="flex items-center gap-6 lg:border-l lg:border-slate-200 lg:pl-6 shrink-0">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Kehadiran Valid</p>
                <p class="mt-0.5 text-xl font-extrabold tabular-nums {{ $kedisiplinan >= 85 ? 'text-emerald-600' : 'text-amber-600' }}">
                    {{ number_format($kedisiplinan, 0) }}%
                </p>
                <p class="text-[11px] text-slate-400 tabular-nums">{{ $hadirCount }} / {{ $attendanceTotal }} Hari</p>
            </div>
            <div class="border-l border-slate-200 pl-6">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Jurnal Terverifikasi</p>
                <p class="mt-0.5 text-xl font-extrabold text-slate-900 tabular-nums">{{ $jurnalApprovedCount }}</p>
                <p class="text-[11px] text-slate-400 tabular-nums">dari {{ $jurnalTotalCount }} Entri</p>
            </div>
        </div>
    </section>

    @php
        $teknis = (float) ($nilai?->nilai_teknis ?? $nilai?->nilai_pembimbing ?? 0);
        $sikap = (float) ($nilai?->nilai_sikap ?? $nilai?->nilai_pembimbing ?? 0);
        $kedisiplinanVal = (float) ($nilai?->nilai_kedisiplinan ?? $kedisiplinan);
        $catatanVal = $nilai?->catatan ?? '';
    @endphp

    {{-- Main Grading Form Card --}}
    <form method="POST"
          action="{{ route('pembimbing.nilai.store') }}"
          class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-xs space-y-6"
          x-data="{
              teknis: {{ $teknis }},
              sikap: {{ $sikap }},
              kedisiplinan: {{ $kedisiplinanVal }},
              catatan: @js($catatanVal),
              get finalScore() {
                  const t = Number(this.teknis) || 0;
                  const s = Number(this.sikap) || 0;
                  const k = Number(this.kedisiplinan) || 0;
                  return (t * 0.4) + (s * 0.3) + (k * 0.3);
              },
              predikat(val) {
                  const n = Number(val) || 0;
                  if (n >= 90) return 'Sangat Baik (A)';
                  if (n >= 80) return 'Baik (B)';
                  if (n >= 70) return 'Cukup (C)';
                  return 'Perlu Bimbingan (D)';
              },
              appendSaran(text) {
                  this.catatan = this.catatan ? (this.catatan.trim() + ' ' + text) : text;
              }
          }">
        @csrf
        <input type="hidden" name="siswa_id" value="{{ $student->id }}">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
            <div>
                <h3 class="text-base sm:text-lg font-extrabold text-slate-900">
                    Beri Nilai — {{ $student->nama }} · {{ $industri?->nama ?? 'Mitra PKL' }}
                </h3>
                <p class="mt-0.5 text-xs text-slate-500">
                    Formulir penetapan nilai akhir magang bersertifikasi berdasarkan rubrik vokasi Kurikulum Merdeka.
                </p>
            </div>
            <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-[11px] font-semibold text-slate-600 self-start sm:self-auto shrink-0">
                Bobot: Teknis 40% · Sikap 30% · Kedisiplinan 30%
            </span>
        </div>

        {{-- 3 Score Component Cards --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            {{-- Kompetensi Teknis --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <label for="input-teknis" class="text-xs font-extrabold uppercase tracking-wider text-slate-800">
                            Kompetensi Teknis
                        </label>
                        <span class="rounded-md bg-sky-50 border border-sky-100 px-2 py-0.5 text-[10px] font-bold text-[#1d516b]">
                            Bobot 40%
                        </span>
                    </div>
                    <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                        Penguasaan tools, alur kerja, ketepatan solusi kerja &amp; pemecahan masalah teknis di DU/DI.
                    </p>
                </div>

                <div class="space-y-2">
                    <div class="relative">
                        <input id="input-teknis"
                               type="number"
                               name="teknis"
                               min="0"
                               max="100"
                               step="0.01"
                               required
                               x-model.number="teknis"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white px-4 py-3 pr-14 text-2xl font-extrabold text-slate-900 tabular-nums outline-none focus:border-[#0f2942] focus:ring-2 focus:ring-[#0f2942]/15 transition">
                        <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400">/ 100</span>
                    </div>
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="text-slate-400">Skala nilai: 0 - 100</span>
                        <span class="font-bold" :class="teknis >= 80 ? 'text-emerald-600' : 'text-amber-600'" x-text="predikat(teknis)"></span>
                    </div>
                </div>
            </div>

            {{-- Sikap & Etos Kerja --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <label for="input-sikap" class="text-xs font-extrabold uppercase tracking-wider text-slate-800">
                            Sikap &amp; Etos Kerja
                        </label>
                        <span class="rounded-md bg-sky-50 border border-sky-100 px-2 py-0.5 text-[10px] font-bold text-[#1d516b]">
                            Bobot 30%
                        </span>
                    </div>
                    <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                        Inisiatif, komunikasi profesional dengan tim, kepatuhan K3, integritas serta tanggung jawab tugas.
                    </p>
                </div>

                <div class="space-y-2">
                    <div class="relative">
                        <input id="input-sikap"
                               type="number"
                               name="sikap"
                               min="0"
                               max="100"
                               step="0.01"
                               required
                               x-model.number="sikap"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white px-4 py-3 pr-14 text-2xl font-extrabold text-slate-900 tabular-nums outline-none focus:border-[#0f2942] focus:ring-2 focus:ring-[#0f2942]/15 transition">
                        <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400">/ 100</span>
                    </div>
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="text-slate-400">Skala nilai: 0 - 100</span>
                        <span class="font-bold" :class="sikap >= 80 ? 'text-emerald-600' : 'text-amber-600'" x-text="predikat(sikap)"></span>
                    </div>
                </div>
            </div>

            {{-- Kedisiplinan (Otomatis) --}}
            <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5 flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 text-xs font-extrabold uppercase tracking-wider text-slate-800">
                            <span>Kedisiplinan</span>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <span class="rounded-md bg-white border border-slate-200 px-2 py-0.5 text-[10px] font-bold text-slate-600">
                            Bobot 30%
                        </span>
                    </div>
                    <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                        (otomatis dari kehadiran) dikalkulasi realtime dari sistem absensi harian &amp; verifikasi logbook.
                    </p>
                </div>

                <div class="space-y-2">
                    <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white/80 px-4 py-3 text-slate-500">
                        <span class="text-2xl font-extrabold text-slate-600 tabular-nums">{{ number_format($kedisiplinanVal, 1) }}</span>
                        <span class="text-xs font-semibold text-slate-400">/ 100 (Otomatis)</span>
                    </div>
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="text-slate-400">Terkunci otomatis ({{ $hadirCount }}/{{ $attendanceTotal }} hari)</span>
                        <span class="font-bold text-emerald-600">{{ number_format($kedisiplinanVal, 1) }}% Presensi</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Real-time Accumulation Box --}}
        <div class="rounded-2xl border border-sky-100 bg-sky-50/50 p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#1d516b]">
                    Kalkulasi Nilai Otomatis (Real-Time)
                </p>
                <p class="mt-1 text-base font-extrabold text-slate-900">
                    Ringkasan Akumulasi Nilai Akhir Siswa
                </p>
            </div>

            <div class="rounded-2xl border border-sky-100 bg-white px-5 py-3.5 flex items-center justify-between gap-6 shadow-2xs shrink-0">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nilai Akhir</p>
                    <p class="mt-0.5 inline-flex items-center gap-1.5 text-xs font-bold"
                       :class="finalScore >= 78 ? 'text-emerald-600' : 'text-amber-600'">
                        <span class="w-1.5 h-1.5 rounded-full" :class="finalScore >= 78 ? 'bg-emerald-500' : 'bg-amber-500'"></span>
                        <span>Predikat: <span x-text="predikat(finalScore)"></span></span>
                    </p>
                    <p class="text-[11px] text-slate-400 mt-0.5" x-text="finalScore >= 78 ? 'Lulus Kriteria Minimal (KKM: 78)' : 'Di bawah Kriteria Minimal (KKM: 78)'"></p>
                </div>

                <div class="text-right tabular-nums">
                    <span class="text-3xl sm:text-4xl font-extrabold text-slate-900" x-text="finalScore.toFixed(1)"></span>
                    <span class="text-xs font-semibold text-slate-400">/ 100</span>
                </div>
            </div>
        </div>

        {{-- Catatan untuk siswa --}}
        <div class="space-y-2.5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <label for="catatan-nilai" class="text-[11px] font-extrabold uppercase tracking-wider text-slate-700">
                    Catatan untuk siswa
                </label>
                <span class="text-[11px] text-slate-400">Akan tercantum pada lembar rapor PKL dan buku portofolio siswa</span>
            </div>

            <textarea id="catatan-nilai"
                      name="catatan"
                      rows="4"
                      x-model="catatan"
                      class="w-full rounded-2xl border border-slate-200 bg-white p-4 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 outline-none focus:border-[#0f2942] focus:ring-2 focus:ring-[#0f2942]/15 transition"
                      placeholder="Tuliskan ringkasan capaian kompetensi, sikap kerja, dan rekomendasi pembinaan untuk siswa...">{{ $catatanVal }}</textarea>

            <div class="flex flex-wrap items-center gap-2 text-[11px]">
                <span class="text-slate-400 mr-1">Saran cepat:</span>
                @foreach([
                    ['label' => 'Penguasaan adaptif DU/DI', 'text' => 'Mampu beradaptasi dengan alur kerja dan teknologi di lingkungan industri dengan baik.'],
                    ['label' => 'Kedisiplinan memuaskan', 'text' => 'Menunjukkan kedisiplinan waktu dan tanggung jawab kerja yang konsisten selama PKL.'],
                    ['label' => 'Rekomendasi rekrutmen', 'text' => 'Layak direkomendasikan sebagai kandidat kerja profesional di bidang keahliannya.'],
                ] as $saran)
                    <button type="button"
                            @click="appendSaran(@js($saran['text']))"
                            class="rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 px-2.5 py-1 font-medium text-slate-600 transition">
                        + {{ $saran['label'] }}
                    </button>
                @endforeach
            </div>
        </div>

        <div>
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-[#0f2942] hover:bg-slate-800 px-6 py-3 text-xs sm:text-sm font-bold text-white shadow-sm transition">
                <span>Kirim Nilai Final</span>
            </button>
        </div>
    </form>

    {{-- Bottom Card: Konfirmasi Nilai Masukan Mentor Industri --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-xs space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h3 class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-slate-800">
                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
                <span>Konfirmasi Nilai Masukan Mentor Industri ({{ strtoupper($industri?->nama ?? 'DU/DI') }})</span>
            </h3>

            @if($nilai && $nilai->dinilai_pada)
                <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-bold text-emerald-700">
                    Tercatat oleh {{ $pembimbingLapangan }}
                </span>
            @else
                <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 px-3 py-1 text-[11px] font-semibold text-slate-600">
                    Menunggu Penilaian Final
                </span>
            @endif
        </div>

        @if($nilai)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Skor Teknis Lapangan</p>
                    <p class="mt-1.5 text-lg font-extrabold text-slate-900 tabular-nums">{{ number_format((float) ($nilai->nilai_teknis ?? $nilai->nilai_pembimbing ?? 0), 0) }} / 100</p>
                    <p class="mt-1 text-xs text-slate-500">Evaluasi kompetensi teknis dan ketepatan pengerjaan tugas.</p>
                </div>

                <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Skor Softskill &amp; Budaya Industri</p>
                    <p class="mt-1.5 text-lg font-extrabold text-slate-900 tabular-nums">{{ number_format((float) ($nilai->nilai_sikap ?? $nilai->nilai_pembimbing ?? 0), 0) }} / 100</p>
                    <p class="mt-1 text-xs text-slate-500">Komunikasi tim, kepatuhan K3, serta etos kerja di lapangan.</p>
                </div>

                <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Status Kelulusan PKL</p>
                    <p class="mt-1.5 text-lg font-extrabold {{ ($nilai->nilai_akhir ?? 0) >= 78 ? 'text-emerald-700' : 'text-amber-700' }}">
                        {{ ($nilai->nilai_akhir ?? 0) >= 78 ? 'Layak Sertifikasi' : 'Perlu Evaluasi' }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Nilai Akhir: {{ number_format((float) ($nilai->nilai_akhir ?? 0), 2) }} / 100
                    </p>
                </div>
            </div>
        @else
            <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/50 px-4 py-5 text-xs text-slate-500">
                Belum ada nilai akhir atau konfirmasi penilaian yang disimpan untuk siswa ini. Isi formulir di atas lalu klik <strong class="text-slate-700">Kirim Nilai Final</strong>.
            </div>
        @endif
    </section>
    @else
    <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500">
        Belum ada siswa bimbingan yang ditugaskan kepada Anda.
    </div>
    @endif
</div>
@endsection
