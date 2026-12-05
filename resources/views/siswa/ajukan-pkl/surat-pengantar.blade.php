<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Pengantar PKL - {{ $siswa->nama }}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; color: #0f172a; margin: 0; padding: 32px; background: #f8fafc; }
        .sheet { max-width: 760px; margin: 0 auto; background: #fff; border: 1px solid #cbd5e1; padding: 40px 48px; }
        .header { text-align: center; border-bottom: 3px double #0f172a; padding-bottom: 14px; margin-bottom: 24px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; letter-spacing: 0.5px; }
        .header p { margin: 4px 0 0; font-size: 13px; color: #334155; }
        .meta { width: 100%; border-collapse: collapse; margin: 18px 0; font-size: 14px; }
        .meta td { padding: 4px 6px; vertical-align: top; }
        .meta td:first-child { width: 170px; }
        .actions { max-width: 760px; margin: 0 auto 16px; display: flex; justify-content: space-between; font-family: system-ui, sans-serif; }
        .btn { padding: 8px 16px; border-radius: 8px; border: 1px solid #cbd5e1; background: #fff; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; color: #0f172a; }
        .btn-primary { background: #1d516b; color: #fff; border-color: #1d516b; }
        @media print {
            body { background: #fff; padding: 0; }
            .sheet { border: none; padding: 0; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
@php
    $pengajuan = $siswa->pengajuanPkl;
    $industri = $pengajuan?->industri;
    $jenis = $jenis ?? 'pengantar';
    $docTitle = match ($jenis) {
        'sk' => 'Surat Keputusan Penempatan PKL',
        'pedoman' => 'Buku Pedoman & Ringkasan Logbook PKL',
        'semua' => 'Paket Berkas Resmi PKL',
        default => 'Permohonan Penempatan Praktik Kerja Lapangan (PKL)',
    };
@endphp
<div class="actions">
    <a href="{{ route('siswa.ajukan-pkl', ['status' => 1]) }}" class="btn">← Kembali ke Status Pengajuan</a>
    <button type="button" onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
</div>
<div class="sheet">
    <div class="header">
        <h1>Pemerintah Provinsi Jawa Barat · Dinas Pendidikan</h1>
        <h1>SMK Negeri 1 Gunungputri</h1>
        <p>Jl. Barokah No. 06 Wanaherang, Kec. Gunungputri, Kab. Bogor · Pokja Hubungan Industri (Hubin)</p>
    </div>

    <p style="font-size: 14px; margin-bottom: 16px;">
        Nomor: {{ $pengajuan?->kode_pengajuan ?? '#PKL-2025-0001' }}/SMKN1-GP/{{ date('Y') }}<br>
        Hal: <strong>{{ $docTitle }}</strong>
    </p>

    <p style="font-size: 14px; line-height: 1.6;">
        Kepada Yth.<br>
        Pimpinan / HRD <strong>{{ $industri?->nama ?? '-' }}</strong><br>
        {{ $industri?->alamat ?? 'Di Tempat' }}
    </p>

    <p style="font-size: 14px; line-height: 1.65; margin-top: 16px;">
        Dengan hormat, dalam rangka memenuhi program kurikulum SMK Pusat Keunggulan dan peningkatan kompetensi keahlian peserta didik, kami mengajukan permohonan penempatan Praktik Kerja Lapangan (PKL) bagi siswa kami:
    </p>

    <table class="meta">
        <tr><td>Nama Siswa</td><td>: <strong>{{ $siswa->nama }}</strong></td></tr>
        <tr><td>NIS / NISN</td><td>: {{ $siswa->nis ?? '-' }} / {{ $siswa->nisn ?? '-' }}</td></tr>
        <tr><td>Kelas / Rombel</td><td>: {{ $siswa->rombel?->nama_kode ?? $siswa->rombel?->nama_rombel ?? '-' }}</td></tr>
        <tr><td>Kompetensi Keahlian</td><td>: {{ $siswa->jurusan?->nama ?? 'Rekayasa Perangkat Lunak' }}</td></tr>
        <tr><td>Periode Pelaksanaan</td><td>: {{ $pengajuan?->tanggal_mulai?->locale('id')->translatedFormat('d F Y') ?? '-' }} s.d. {{ $pengajuan?->tanggal_selesai?->locale('id')->translatedFormat('d F Y') ?? '-' }}</td></tr>
    </table>

    <p style="font-size: 14px; line-height: 1.65;">
        Demikian surat pengantar ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.
    </p>

    <div style="margin-top: 40px; display: flex; justify-content: flex-end; font-size: 14px;">
        <div style="text-align: left; width: 240px;">
            Gunungputri, {{ now()->locale('id')->translatedFormat('d F Y') }}<br>
            Koordinator Pokja PKL / Hubin<br><br><br><br>
            <strong>SMK Negeri 1 Gunungputri</strong>
        </div>
    </div>
</div>
</body>
</html>
