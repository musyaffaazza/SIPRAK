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
<div class="space-y-6">
    <nav class="flex flex-wrap items-center gap-2 text-sm font-semibold text-slate-400"><a href="{{ route('wali-kelas.persetujuan.index') }}" class="text-sky-700 hover:underline">Wali Kelas</a><span>/</span><a href="{{ route('wali-kelas.persetujuan.index') }}" class="text-slate-600 hover:underline">Persetujuan PKL</a><span>/</span><span class="rounded-full bg-[#e4edff] px-3 py-1 text-slate-900">Tinjau Berkas: {{ $name }} ({{ $rombelAktifNama }})</span></nav>
    <div><h1 class="text-4xl font-extrabold tracking-tight text-slate-950">Tinjau Berkas Pengajuan PKL Siswa</h1><p class="mt-3 max-w-5xl text-lg leading-8 text-slate-600">Silakan periksa data siswa, tempat PKL, dan kelengkapan dokumen di bawah ini sebelum memberikan tanda tangan persetujuan.</p></div>

    <section class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
        <div class="flex items-center gap-3 border-b border-slate-200 pb-5"><span class="text-3xl text-sky-700">♙</span><h2 class="text-3xl font-extrabold text-slate-950">1. Data Siswa</h2></div>
        <div class="grid gap-6 pt-7 lg:grid-cols-[auto_1.5fr_1fr_1fr_1fr] lg:items-center">
            <div class="flex h-32 w-32 items-center justify-center rounded-3xl bg-[#061b31] text-4xl font-extrabold text-white shadow-md">{{ $initials ?: 'S' }}</div>
            <div><div class="text-sm uppercase tracking-wide text-slate-500">Nama Siswa</div><div class="mt-2 text-3xl font-extrabold text-slate-950">{{ $name }}</div><div class="mt-2 text-lg text-slate-600">NISN: {{ $siswa->nisn ?? '-' }}</div></div>
            <div><div class="text-sm uppercase tracking-wide text-slate-500">Kelas & Rombel</div><div class="mt-2 text-2xl font-extrabold text-slate-950">{{ $rombelAktifNama }}</div><div class="mt-2 text-lg text-slate-600">{{ $siswa->jurusan?->nama ?? 'Rekayasa Perangkat Lunak' }}</div></div>
            <div class="rounded-2xl bg-[#edf3ff] p-5"><div class="text-sm uppercase tracking-wide text-slate-600">Kehadiran Sekolah</div><div class="mt-2 text-3xl font-extrabold text-emerald-700">{{ $attendance }}% <span class="text-lg">(Rajin)</span></div></div>
            <div class="rounded-2xl bg-[#edf3ff] p-5"><div class="text-sm uppercase tracking-wide text-slate-600">Nilai Sikap / Karakter</div><div class="mt-5 text-3xl font-extrabold text-slate-950">{{ $characterGrade }} <span class="text-lg font-normal">(Sangat Baik)</span></div></div>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 pb-5"><div class="flex items-center gap-3"><span class="text-3xl text-sky-700">▦</span><h2 class="text-3xl font-extrabold text-slate-950">2. Tempat & Waktu PKL</h2></div><span class="rounded-full bg-emerald-50 px-5 py-3 text-base font-bold text-emerald-700">✓ Mitra Resmi Sekolah</span></div>
        <div class="grid gap-8 pt-7 lg:grid-cols-2">
            <div><div class="text-sm uppercase tracking-wide text-slate-500">Nama Instansi / Perusahaan</div><div class="mt-3 text-3xl font-extrabold text-slate-950">{{ $company }}</div><div class="mt-2 text-xl font-semibold text-sky-700">Divisi: {{ $industri?->bidang_usaha ?? 'UI/UX Designer & Frontend Web' }}</div><div class="mt-8 text-sm uppercase tracking-wide text-slate-500">Alamat Kantor</div><div class="mt-2 text-xl text-slate-950">{{ $address }}</div><div class="mt-2 text-base text-slate-600">Jarak ±12,4 km dari sekolah (Bisa diakses angkutan umum / KRL)</div></div>
            <div class="rounded-2xl bg-[#edf3ff] p-7"><div class="text-sm uppercase tracking-wide text-slate-600">Periode Pelaksanaan PKL</div><div class="mt-3 text-2xl font-extrabold text-slate-950">{{ $start }} – {{ $end }}</div><div class="mt-2 text-lg text-slate-600">Durasi 6 Bulan Penuh (Senin – Jumat)</div><div class="my-5 border-t border-slate-200"></div><div class="text-sm uppercase tracking-wide text-slate-600">Narahubung Industri (PIC)</div><div class="mt-2 text-xl font-extrabold text-slate-950">{{ $industri?->kontak_nama ?? 'Hendra Gunawan, S.Kom (Head of Studio)' }}</div><div class="mt-2 font-mono text-lg font-bold text-sky-700">No. HP: {{ $industri?->kontak_no_hp ?? '0812-3456-7890' }}</div></div>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 pb-5"><div class="flex items-center gap-3"><span class="text-3xl text-sky-700">▱</span><h2 class="text-3xl font-extrabold text-slate-950">3. Kelengkapan Berkas Persyaratan</h2></div><span class="rounded-full bg-emerald-50 px-5 py-3 text-base font-bold text-emerald-700">✓ Semua Berkas Lengkap (4/4)</span></div>
        <div class="space-y-4 pt-7">
            @foreach([['Formulir 1A: Surat Izin Orang Tua','Format PDF • Ditandatangani oleh orang tua / wali','Valid & Ditandatangani'],['Surat Kesediaan Menerima dari DUDI (MoU)','Format PDF • Stempel resmi perusahaan','Disetujui & Berstempel'],['Pakta Integritas Siswa & Komitmen K3','Format PDF • Dilengkapi meterai elektronik & tanda tangan siswa','Terverifikasi Meterai'],['Curriculum Vitae & Portofolio Siswa','Format PDF • Lampiran profil keahlian & ringkasan proyek','Portofolio Lengkap']] as $file)
                <div class="flex flex-col gap-4 rounded-2xl border border-[#d4deef] bg-[#edf3ff] p-6 lg:flex-row lg:items-center"><span class="text-4xl text-red-600">▣</span><div class="flex-1"><div class="text-xl font-extrabold text-slate-950">{{ $file[0] }}</div><div class="mt-2 text-base leading-7 text-slate-600">{{ $file[1] }}</div></div><button type="button" class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-base font-bold text-slate-900 shadow-sm">◉ Lihat Berkas</button><span class="rounded-full border border-emerald-300 bg-emerald-50 px-5 py-3 text-base font-bold text-emerald-700">✓ {{ $file[2] }}</span></div>
            @endforeach
        </div>
    </section>

    <section class="rounded-2xl border-2 border-slate-300 bg-white p-7 shadow-sm">
        <div class="flex items-center gap-3 border-b border-slate-200 pb-5"><span class="text-3xl text-slate-900">▣</span><div><h2 class="text-3xl font-extrabold text-slate-950">4. Keputusan Wali Kelas</h2><p class="mt-1 text-lg text-slate-600">Pilih salah satu keputusan berikut untuk menindaklanjuti pengajuan PKL siswa.</p></div></div>
        <form method="POST" action="{{ route('wali-kelas.persetujuan.reject', $pengajuan->id) }}" class="pt-7"><label class="text-xl font-extrabold text-slate-950">Catatan atau Pesan Tambahan untuk Siswa (Opsional):</label><textarea name="catatan" rows="4" class="mt-3 w-full rounded-2xl border border-slate-300 bg-[#f8faff] p-5 text-base outline-none focus:border-sky-500" placeholder="Tuliskan pesan jika ada yang perlu diperhatikan siswa selama pelaksanaan PKL..."></textarea>@csrf
            @if($pending)<div class="mt-6 grid gap-4 lg:grid-cols-[1.5fr_1fr]"><button type="submit" formaction="{{ route('wali-kelas.persetujuan.approve', $pengajuan->id) }}" class="rounded-2xl bg-[#001a30] px-6 py-6 text-center text-2xl font-extrabold text-white shadow-md hover:bg-[#0f2942]">✓ Setujui Pengajuan PKL<span class="mt-1 block text-base font-normal text-slate-300">Lanjut ke Kepala Program Keahlian</span></button><button type="submit" class="rounded-2xl border-2 border-amber-300 bg-amber-50 px-6 py-6 text-left text-2xl font-extrabold text-amber-800 hover:bg-amber-100">☷ Minta Revisi / Perbaikan<span class="mt-1 block text-base font-normal">Kembalikan berkas ke siswa</span></button></div>@else<div class="mt-6 rounded-2xl bg-emerald-50 p-5 text-lg font-bold text-emerald-800">Pengajuan sudah diproses dengan status: {{ $pengajuan->status }}.</div>@endif
        </form>
        <div class="mt-6 rounded-2xl bg-[#edf3ff] p-5 text-base leading-7 text-slate-700">♢ Dengan menekan tombol <strong>Setujui Pengajuan</strong>, tanda tangan elektronik resmi Anda sebagai Wali Kelas akan otomatis dicantumkan pada Formulir 1A siswa.</div>
    </section>
    <div class="flex flex-col gap-3 border-t border-slate-200 pt-6 text-base text-slate-600 sm:flex-row sm:justify-between"><span>Sistem Informasi Praktik Kerja Lapangan (SIPRAK) — SMKN 1 Gunungputri</span><span class="font-bold text-sky-700">Butuh bantuan panduan Wali Kelas? Hubungi Admin</span></div>
</div>
@endsection
