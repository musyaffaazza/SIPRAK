<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Jurnal Harian - {{ $siswa->nama }}</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; color: #0f172a; margin: 0; padding: 32px; background: #f8fafc; }
        .actions { max-width: 760px; margin: 0 auto 16px; display: flex; justify-content: space-between; }
        .btn { padding: 8px 16px; border-radius: 8px; border: 1px solid #cbd5e1; background: #fff; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; color: #0f172a; }
        .btn-primary { background: #1d516b; color: #fff; border-color: #1d516b; }
        .sheet { max-width: 760px; margin: 0 auto; background: #fff; border: 1px solid #cbd5e1; border-radius: 12px; padding: 32px 36px; }
        h1 { margin: 0 0 4px; font-size: 20px; }
        .muted { color: #64748b; font-size: 13px; margin: 0; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin: 20px 0; padding: 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 13px; }
        .box { border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; margin-top: 16px; font-size: 13px; line-height: 1.6; }
        @media print {
            body { background: #fff; padding: 0; }
            .actions { display: none; }
            .sheet { border: none; padding: 0; }
        }
    </style>
</head>
<body>
@php
    $industri = $siswa->pengajuanPkl?->industri;
    $pembimbing = $entry->reviewer_nama ?? $siswa->penugasanPembimbing?->pembimbing?->nama ?? $industri?->pembimbing_nama ?? 'Pembimbing PKL';
@endphp
<div class="actions">
    <a href="{{ route('siswa.jurnal') }}" class="btn">← Kembali ke Jurnal</a>
    <button type="button" onclick="window.print()" class="btn btn-primary">Cetak Entri Jurnal (PDF)</button>
</div>
<div class="sheet">
    <h1>Detail Jurnal Harian Siswa</h1>
    <p class="muted">{{ \Carbon\Carbon::parse($entry->tanggal)->locale('id')->translatedFormat('l, d F Y') }} · Entri #{{ $entry->id }}</p>

    <div class="grid">
        <div>
            <div class="muted">Nama Siswa</div>
            <strong>{{ $siswa->nama }}</strong><br>
            <span class="muted">NIS: {{ $siswa->nis ?? '-' }} · {{ $siswa->rombel?->nama_kode ?? '-' }}</span>
        </div>
        <div>
            <div class="muted">Tempat Praktik (DUDI)</div>
            <strong>{{ $industri?->nama ?? '-' }}</strong>
        </div>
        <div>
            <div class="muted">Status Verifikasi</div>
            <strong>{{ ucfirst($entry->status) }}</strong>
        </div>
    </div>

    <div class="box">
        <div class="muted">Kegiatan / Ringkasan Pekerjaan</div>
        <strong style="display:block; margin-top:4px; font-size:15px;">{{ $entry->kegiatan }}</strong>
        @if(!empty($entry->deskripsi) && $entry->deskripsi !== $entry->kegiatan)
            <p style="margin-top:10px;">{{ $entry->deskripsi }}</p>
        @endif
        @if(!empty($entry->hasil))
            <p style="margin-top:8px;"><strong>Hasil:</strong> {{ $entry->hasil }}</p>
        @endif
        @if(!empty($entry->kendala))
            <p style="margin-top:8px;"><strong>Kendala:</strong> {{ $entry->kendala }}</p>
        @endif
    </div>

    <div class="box">
        <div class="muted">Review &amp; Catatan Pembimbing ({{ $pembimbing }})</div>
        <p style="margin-top:8px; font-style:italic;">
            “{{ ($entry->catatan_pembimbing ?? $entry->solusi ?? null) ?: ($entry->status === 'disetujui' ? 'Jurnal harian telah diperiksa dan disetujui oleh pembimbing.' : 'Menunggu peninjauan pembimbing.') }}”
        </p>
    </div>
</div>
</body>
</html>
