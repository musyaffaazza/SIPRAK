@extends('layouts.wali-kelas')

@section('title', 'Tinjau Berkas Pengajuan PKL — SIPRAK')

@section('content')
@php
    $pending = in_array($pengajuan->status, ['menunggu_walikelas', 'menunggu'], true);
    $name = $siswa->nama ?? 'Siswa PKL';
    $initials = collect(explode(' ', $name))->filter()->map(fn($word) => strtoupper(substr($word, 0, 1)))->take(2)->join('');
    $company = $industri?->nama ?? 'Mitra Industri';
    $address = $industri?->alamat ?? 'Bogor';
    $start = $pengajuan->tanggal_mulai?->translatedFormat('j F Y') ?? '1 Juli 2026';
    $end = $pengajuan->tanggal_selesai?->translatedFormat('j F Y') ?? '31 Desember 2026';
@endphp
<div class="space-y-5">
    <nav class="flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-400"><a href="{{ route('wali-kelas.persetujuan.index') }}" class="text-sky-700 hover:underline">Wali Kelas</a><span>/</span><a href="{{ route('wali-kelas.persetujuan.index') }}" class="text-slate-600 hover:underline">Persetujuan PKL</a><span>/</span><span class="rounded-full bg-[#e4edff] px-3 py-0.5 text-slate-900">Tinjau Berkas: {{ $name }} ({{ $rombelAktifNama }})</span></nav>
    <div><h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900">Tinjau Berkas Pengajuan PKL Siswa</h1><p class="mt-1 max-w-3xl text-xs leading-relaxed text-slate-500">Silakan periksa data siswa, tempat PKL, dan kelengkapan dokumen di bawah ini sebelum memberikan tanda tangan persetujuan.</p></div>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
        <div class="flex items-center gap-2.5 border-b border-slate-200 pb-3.5"><span class="text-lg text-sky-700">♙</span><h2 class="text-base font-extrabold text-slate-900">1. Data Siswa</h2></div>
        <div class="grid gap-4 pt-4 lg:grid-cols-[auto_1.5fr_1fr_1fr_1fr] lg:items-center">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#061b31] text-lg font-extrabold text-white shadow-sm">{{ $initials ?: 'S' }}</div>
            <div><div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Nama Siswa</div><div class="mt-1 text-base font-extrabold text-slate-900">{{ $name }}</div><div class="mt-0.5 font-mono text-xs text-slate-500">NISN: {{ $siswa->nisn ?? '-' }}</div></div>
            <div><div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kelas & Rombel</div><div class="mt-1 text-sm font-extrabold text-slate-900">{{ $rombelAktifNama }}</div><div class="mt-0.5 text-xs text-slate-500">{{ $siswa->jurusan?->nama ?? 'Rekayasa Perangkat Lunak' }}</div></div>
            <div class="rounded-xl bg-[#edf3ff] p-3.5"><div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Kehadiran Sekolah</div><div class="mt-1.5 text-xl font-extrabold text-emerald-700">{{ $attendance }}% <span class="text-xs font-semibold">(Rajin)</span></div></div>
            <div class="rounded-xl bg-[#edf3ff] p-3.5"><div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Nilai Sikap / Karakter</div><div class="mt-1.5 text-xl font-extrabold text-slate-900">{{ $characterGrade }} <span class="text-xs font-normal text-slate-600">(Sangat Baik)</span></div></div>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-3.5"><div class="flex items-center gap-2.5"><span class="text-lg text-sky-700">▦</span><h2 class="text-base font-extrabold text-slate-900">2. Tempat & Waktu PKL</h2></div><span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">✓ Mitra Resmi Sekolah</span></div>
        <div class="grid gap-5 pt-4 lg:grid-cols-2">
            <div><div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Nama Instansi / Perusahaan</div><div class="mt-1 text-base font-extrabold text-slate-900">{{ $company }}</div><div class="mt-0.5 text-xs font-semibold text-sky-700">Divisi: {{ $industri?->bidang_usaha ?? 'UI/UX Designer & Frontend Web' }}</div><div class="mt-4 text-[11px] font-bold uppercase tracking-wider text-slate-400">Alamat Kantor</div><div class="mt-1 text-sm text-slate-800">{{ $address }}</div><div class="mt-1 text-xs text-slate-500">Jarak ±12,4 km dari sekolah (Bisa diakses angkutan umum / KRL)</div></div>
            <div class="rounded-xl bg-[#edf3ff] p-4"><div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Periode Pelaksanaan PKL</div><div class="mt-1 text-sm font-extrabold text-slate-900">{{ $start }} – {{ $end }}</div><div class="mt-0.5 text-xs text-slate-500">Durasi 6 Bulan Penuh (Senin – Jumat)</div><div class="my-3 border-t border-slate-200"></div><div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Narahubung Industri (PIC)</div><div class="mt-1 text-sm font-extrabold text-slate-900">{{ $industri?->kontak_nama ?? 'Hendra Gunawan, S.Kom (Head of Studio)' }}</div><div class="mt-0.5 font-mono text-xs font-bold text-sky-700">No. HP: {{ $industri?->kontak_no_hp ?? '0812-3456-7890' }}</div></div>
        </div>
    </section>

    @php
        $berkasList = \App\Models\PengajuanPkl::BERKAS_PERSYARATAN;
        $totalBerkas = count($berkasList);
        $uploadedTotal = collect($berkasList)->filter(fn ($b) => !empty($pengajuan->{$b['column']}))->count();
        $requiredTotal = collect($berkasList)->where('required', true)->count();
        $uploadedRequired = collect($berkasList)->where('required', true)->filter(fn ($b) => !empty($pengajuan->{$b['column']}))->count();
        $semuaWajibLengkap = $uploadedRequired === $requiredTotal;
    @endphp
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-3.5">
            <div class="flex items-center gap-2.5"><span class="text-lg text-sky-700">▱</span><h2 class="text-base font-extrabold text-slate-900">3. Kelengkapan Berkas Persyaratan</h2></div>
            @if($semuaWajibLengkap)
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">✓ {{ $uploadedTotal === $totalBerkas ? "Semua Berkas Lengkap ({$uploadedTotal}/{$totalBerkas})" : "Berkas Wajib Lengkap ({$uploadedRequired}/{$requiredTotal})" }}</span>
            @else
                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">! Berkas Wajib Belum Lengkap ({{ $uploadedRequired }}/{{ $requiredTotal }})</span>
            @endif
        </div>
        <div class="space-y-3 pt-4">
            @foreach($berkasList as $file)
                @php $path = $pengajuan->{$file['column']}; @endphp
                <div class="flex flex-col gap-3 rounded-xl border {{ $path ? 'border-[#d4deef] bg-[#edf3ff]' : 'border-slate-200 bg-slate-50' }} p-4 lg:flex-row lg:items-center">
                    <span class="text-xl {{ $path ? 'text-red-600' : 'text-slate-400' }}">▣</span>
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-bold text-slate-900">{{ $file['label'] }}</span>
                            @if($file['required'])
                                <span class="rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-bold text-rose-700">Wajib</span>
                            @else
                                <span class="rounded-full bg-slate-200 px-2 py-0.5 text-[10px] font-bold text-slate-600">Opsional</span>
                            @endif
                        </div>
                        <div class="mt-0.5 text-xs text-slate-600">{{ $file['deskripsi'] }}@if($path) • <span class="font-medium text-slate-800">{{ basename($path) }}</span>@endif</div>
                    </div>
                    @if($path)
                        <a href="{{ route('files.pengajuan', [$pengajuan->uuid ?? $pengajuan->id, $file['key']]) }}" target="_blank" rel="noopener noreferrer" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-center text-xs font-bold text-slate-800 shadow-2xs hover:bg-slate-50">◉ Lihat Berkas</a>
                        <span class="rounded-full border border-emerald-300 bg-emerald-50 px-3 py-1 text-center text-xs font-bold text-emerald-700">✓ {{ $file['ok_label'] }}</span>
                    @else
                        <span class="rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2 text-center text-xs font-semibold text-slate-400">Belum Diunggah</span>
                        <span class="rounded-full border {{ $file['required'] ? 'border-amber-300 bg-amber-50 text-amber-700' : 'border-slate-200 bg-white text-slate-500' }} px-3 py-1 text-center text-xs font-bold">{{ $file['required'] ? 'Belum Ada' : 'Tidak Dilampirkan' }}</span>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <section class="rounded-2xl border border-slate-300 bg-white p-5 shadow-2xs">
        <div class="flex items-center gap-2.5 border-b border-slate-200 pb-3.5"><span class="text-lg text-slate-900">▣</span><div><h2 class="text-base font-extrabold text-slate-900">4. Keputusan Wali Kelas</h2><p class="mt-0.5 text-xs text-slate-500">Pilih salah satu keputusan berikut untuk menindaklanjuti pengajuan PKL siswa.</p></div></div>
        <form method="POST" action="{{ route('wali-kelas.persetujuan.reject', $pengajuan->uuid ?? $pengajuan->id) }}" class="pt-4"><label class="text-xs font-bold text-slate-800">Catatan atau Pesan Tambahan untuk Siswa (Opsional):</label><textarea name="catatan" rows="3" class="mt-2 w-full rounded-xl border border-slate-300 bg-[#f8faff] p-3 text-sm outline-none focus:border-sky-500" placeholder="Tuliskan pesan jika ada yang perlu diperhatikan siswa selama pelaksanaan PKL..."></textarea>@csrf
            @if($pending)<div class="mt-4 grid gap-3 lg:grid-cols-[1.5fr_1fr]"><button type="submit" formaction="{{ route('wali-kelas.persetujuan.approve', $pengajuan->uuid ?? $pengajuan->id) }}" class="rounded-xl bg-[#001a30] px-5 py-3.5 text-center text-sm font-extrabold text-white shadow-sm hover:bg-[#0f2942]">✓ Setujui Pengajuan PKL<span class="mt-0.5 block text-xs font-normal text-slate-300">Lanjut ke Kepala Program Keahlian</span></button><button type="submit" class="rounded-xl border border-amber-300 bg-amber-50 px-5 py-3.5 text-left text-sm font-extrabold text-amber-800 hover:bg-amber-100">☷ Minta Revisi / Perbaikan<span class="mt-0.5 block text-xs font-normal">Kembalikan berkas ke siswa</span></button></div>@else<div class="mt-4 rounded-xl bg-emerald-50 p-3.5 text-sm font-bold text-emerald-800">Pengajuan sudah diproses dengan status: {{ $pengajuan->status }}.</div>@endif
        </form>
        <div class="mt-4 rounded-xl bg-[#edf3ff] p-3.5 text-xs leading-relaxed text-slate-700">♢ Dengan menekan tombol <strong>Setujui Pengajuan</strong>, tanda tangan elektronik resmi Anda sebagai Wali Kelas akan otomatis dicantumkan pada Formulir 1A siswa.</div>
    </section>
    <div class="flex flex-col gap-2 border-t border-slate-200 pt-4 text-xs text-slate-500 sm:flex-row sm:justify-between"><span>Sistem Informasi Praktik Kerja Lapangan (SIPRAK) — SMKN 1 Gunungputri</span><span class="font-bold text-sky-700">Butuh bantuan panduan Wali Kelas? Hubungi Admin</span></div>
</div>
@endsection
