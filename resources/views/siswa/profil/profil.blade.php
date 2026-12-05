@extends('layouts.siswa')

@section('title', 'Profil Siswa & Biodata PKL - SIPRAK')

@section('content')
@php
    $pengajuan = $siswa->pengajuanPkl;
    $industri = $pengajuan?->industri;
    $pembimbing = $siswa->penugasanPembimbing?->pembimbing;
    $avatarUrl = $user?->avatar_url ? asset('storage/' . $user->avatar_url) : null;
@endphp

<div class="space-y-5">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-xs text-slate-500" aria-label="Breadcrumb">
                <a href="{{ route('siswa.dashboard') }}" class="hover:text-slate-800">Beranda</a><span>›</span><span>Portal Siswa</span><span>›</span><strong class="text-slate-800">Profil Siswa</strong>
            </nav>
            <h1 class="mt-2 text-2xl sm:text-[26px] font-extrabold tracking-tight text-slate-900">Profil Siswa &amp; Biodata PKL</h1>
            <p class="mt-0.5 text-xs text-slate-500">Informasi identitas siswa terintegrasi Dapodik, penempatan magang DU/DI, dan pengaturan akun resmi.</p>
        </div>

    </div>

    <section class="rounded-2xl border border-slate-200 bg-gradient-to-r from-white to-[#eef5f8] p-5 sm:p-6 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                @if($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="Foto {{ $siswa->nama }}" width="64" height="64" class="h-16 w-16 rounded-xl object-cover border border-slate-200">
                @else
                    <div class="h-16 w-16 rounded-xl bg-[#0f2942] text-white flex items-center justify-center text-xl font-extrabold">{{ $siswa->initials }}</div>
                @endif
                <div>
                    <div class="flex flex-wrap items-center gap-2"><h2 class="text-lg font-extrabold text-slate-900">{{ $siswa->nama }}</h2></div>
                    <p class="mt-1 text-xs text-slate-500">NIS: {{ $siswa->nis ?? '-' }} · NISN: {{ $siswa->nisn ?? '-' }}</p>
                    <p class="text-xs text-slate-500">{{ $siswa->rombel?->nama_kode ?? $siswa->rombel?->nama_rombel ?? '-' }} · {{ $siswa->jurusan?->nama ?? 'Kompetensi Keahlian' }}</p>
                </div>
            </div>

        </div>
        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="rounded-xl border border-slate-200 bg-white/80 p-4"><p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Tempat PKL</p><p class="mt-1 font-extrabold text-slate-900">{{ $industri?->nama ?? 'Belum ada penempatan' }}</p><p class="text-[11px] text-slate-500">{{ $industri?->wilayah ?? $industri?->alamat ?? '-' }}</p></div>
            <div class="rounded-xl border border-slate-200 bg-white/80 p-4"><p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Periode PKL</p><p class="mt-1 font-extrabold text-slate-900">{{ $pengajuan?->tanggal_mulai?->format('d M Y') ?? '-' }} – {{ $pengajuan?->tanggal_selesai?->format('d M Y') ?? '-' }}</p></div>
        </div>
    </section>

    <form id="profil-form" method="POST" action="{{ route('siswa.profil.update') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf @method('PUT')
        <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs">
            <div class="flex items-start justify-between gap-3"><h2 class="text-lg font-extrabold text-slate-900">▣ &nbsp;Penempatan &amp; Pembimbing</h2></div>
            <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="rounded-xl bg-[#eef3ff] p-4"><p class="text-xs font-bold uppercase tracking-wider text-slate-600">Mitra Industri (DU/DI)</p><p class="mt-2 text-lg font-extrabold text-slate-900">▦ &nbsp;{{ $industri?->nama ?? 'Belum ada penempatan' }}</p><p class="mt-1 text-sm text-slate-600">{{ $industri?->alamat ?? $industri?->wilayah ?? '-' }}</p></div>
                <div class="rounded-xl bg-[#eef3ff] p-4"><p class="text-xs font-bold uppercase tracking-wider text-slate-600">Guru Pembimbing Sekolah</p><div class="mt-3 flex items-center gap-3"><span class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 font-extrabold text-[#1d516b]">{{ $pembimbing?->initials ?? 'GP' }}</span><div><p class="font-extrabold text-slate-900">{{ $pembimbing?->nama ?? 'Belum ditugaskan' }}</p><p class="text-sm text-slate-600">NIP. {{ $pembimbing?->nip ?? '-' }}</p></div></div><div class="mt-3 grid grid-cols-2 gap-2"><a href="#" class="rounded-xl bg-white px-2 py-2 text-center text-[11px] font-bold">▤ WhatsApp</a><a href="#" class="rounded-xl bg-white px-2 py-2 text-center text-[11px] font-bold">✉ Email Guru</a></div></div>
                <div class="rounded-xl bg-[#eef3ff] p-4"><p class="text-xs font-bold uppercase tracking-wider text-slate-600">Pembimbing Industri</p><div class="mt-3 flex items-center gap-3"><span class="flex h-12 w-12 items-center justify-center rounded-full bg-[#0f2942] font-extrabold text-white">{{ $industri?->pembimbingGuru?->initials ?? 'HK' }}</span><div><p class="font-extrabold text-slate-900">{{ $industri?->pembimbing_nama ?? $industri?->kontak_nama ?? 'Belum ditentukan' }}</p><p class="text-sm text-slate-600">{{ $industri?->kontak_jabatan ?? 'Mentor Lapangan' }}</p></div></div><a href="#" class="mt-3 block rounded-xl bg-white px-3 py-2 text-center text-[11px] font-bold">▣ Hubungi Mentor</a></div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2 border-b border-slate-100 pb-3">
                <div>
                    <h2 class="flex items-center gap-2 text-base font-extrabold text-slate-900"><span class="text-[#1d516b]">▣</span> Data Pokok Siswa</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Sinkronisasi data master Dapodik Kementerian</p>
                </div>
                
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-4">
                @php
                    $readonlyFields = [
                        ['label' => 'Nama Lengkap Siswa', 'value' => $siswa->nama, 'valid' => true],
                        ['label' => 'NISN (Nomor Induk Siswa Nasional)', 'value' => $siswa->nisn, 'valid' => true],
                        ['label' => 'NIK (Nomor Induk Kependudukan)', 'value' => $siswa->nis ?: '-', 'valid' => false],
                        ['label' => 'Tempat & Tanggal Lahir', 'value' => ($siswa->kota ?: 'Bogor') . ', ' . ($siswa->tanggal_lahir?->locale('id')->translatedFormat('d F Y') ?: '-'), 'valid' => false],
                        ['label' => 'Jenis Kelamin', 'value' => $siswa->jenis_kelamin === 'P' ? 'Perempuan' : 'Laki-laki', 'valid' => false],
                        ['label' => 'Agama', 'value' => 'Islam', 'valid' => false],
                    ];
                @endphp

                @foreach($readonlyFields as $field)
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="text-xs font-bold text-slate-800">{{ $field['label'] }}</label>
                            @if($field['valid'])
                                <span class="text-[11px] font-bold text-emerald-600">✓ Valid</span>
                            @endif
                        </div>
                        <div class="min-h-11 rounded-xl bg-[#eef3ff] px-3.5 py-3 text-sm text-slate-700 flex items-center justify-between gap-2">
                            <span class="truncate">{{ $field['value'] }}</span>
                            @if($field['label'] === 'NIS')<span class="text-slate-400">▣</span>@endif
                        </div>
                    </div>
                @endforeach

                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-xs font-bold text-slate-800">Program Keahlian / Konsentrasi</label>
                    <div class="min-h-11 rounded-xl bg-[#eef3ff] px-3.5 py-3 text-sm text-slate-700">{{ $siswa->jurusan?->nama ?? 'Pengembangan Perangkat Lunak dan Gim (PPLG / Rekayasa Perangkat Lunak)' }}</div>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-800">Rombel (Rombongan Belajar)</label>
                    <div class="min-h-11 rounded-xl bg-[#eef3ff] px-3.5 py-3 text-sm text-slate-700">{{ $siswa->rombel?->nama_kode ?? $siswa->rombel?->nama_rombel ?? '-' }}</div>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-800">Tahun Pelajaran</label>
                    <div class="min-h-11 rounded-xl bg-[#eef3ff] px-3.5 py-3 text-sm text-slate-700">{{ date('Y') }}/{{ date('Y') + 1 }} (Semester Ganjil)</div>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-5">
                <div class="flex items-start gap-2">
                    <span class="text-lg text-[#1d516b]" aria-hidden="true">▧</span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Kontak &amp; Tempat Tinggal</h3>
                        <p class="text-xs text-slate-500">Digunakan untuk notifikasi pembimbing dan koordinasi darurat</p>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label for="email" class="text-xs font-bold text-slate-800">Email Siswa (Belajar.id / Resmi)</label>
                            <span class="text-[10px] font-bold text-[#1d516b]">Akun Institusi</span>
                        </div>
                        <div class="relative"><input id="email" type="email" name="email" value="{{ old('email', $siswa->email ?? $user->email) }}" class="w-full rounded-xl border-0 bg-[#f3f6ff] px-3.5 py-3 pr-10 text-xs text-slate-700 focus:ring-2 focus:ring-[#1d516b]/20"><span class="absolute right-3 top-1/2 -translate-y-1/2 text-[#1d516b]">✉</span></div>
                    </div>
                    <div>
                        <label for="email-pribadi" class="mb-1.5 block text-xs font-bold text-slate-800">Email Pribadi (Aktif)</label>
                        <div class="relative"><input id="email-pribadi" type="email" value="{{ $user->email ?? '-' }}" readonly class="w-full rounded-xl border-0 bg-[#f3f6ff] px-3.5 py-3 pr-10 text-xs text-slate-700"><span class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500">✉</span></div>
                    </div>
                    <div>
                        <x-ui.input name="no_hp" label="Nomor WhatsApp / Seluler" value="{{ $siswa->no_hp }}" />
                    </div>
                    <div>
                        <label for="status-rumah" class="mb-1.5 block text-xs font-bold text-slate-800">Status Kepemilikan Rumah</label>
                        <input id="status-rumah" type="text" value="Tinggal Bersama Orang Tua" readonly class="w-full rounded-xl border-0 bg-[#f3f6ff] px-3.5 py-3 text-xs text-slate-700">
                    </div>
                    <div class="sm:col-span-2">
                        <x-ui.textarea name="alamat" label="Alamat Domisili Lengkap" rows="2" placeholder="Masukkan alamat domisili siswa...">{{ old('alamat') }}</x-ui.textarea>
                    </div>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 border-b border-slate-100 pb-4">
                <div class="flex items-start gap-3">
                    <span class="w-9 h-9 rounded-xl bg-[#eef5f8] text-[#1d516b] flex items-center justify-center shrink-0" aria-hidden="true">▣</span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Keamanan Akun</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Perbarui password secara berkala untuk menjaga keamanan akun SIPRAK.</p>
                    </div>
                </div>
                
            </div>
            <div class="mt-4 rounded-xl border border-sky-100 bg-[#f4f8fb] px-4 py-3 text-xs text-slate-600">Kosongkan kedua field password jika tidak ingin mengubah password saat menyimpan profil.</div>
            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-ui.input name="password" type="password" label="Password Baru (opsional)" autocomplete="new-password" />
                <x-ui.input name="password_confirmation" type="password" label="Konfirmasi Password" autocomplete="new-password" />
            </div>
            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                <p class="text-[11px] text-slate-500">Gunakan minimal 8 karakter dengan kombinasi huruf dan angka.</p>
                <button type="submit" class="rounded-xl bg-[#0f2942] px-4 py-2.5 text-xs font-bold text-white hover:bg-[#1a3a58] transition">Perbarui Password</button>
            </div>
        </section>

    </form>
</div>
@endsection
