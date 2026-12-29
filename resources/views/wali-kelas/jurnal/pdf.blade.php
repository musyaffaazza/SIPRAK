<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Jurnal PKL - {{ $siswa->nama ?? 'Siswa' }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            background: #f1f5f9;
            margin: 0;
            padding: 20px;
        }
        .sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 15mm;
            box-sizing: border-box;
            box-shadow: 0 4px 18px rgba(15, 41, 66, 0.08);
            display: flex;
            flex-direction: column;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0f2942;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .header h1 {
            font-size: 16px;
            margin: 0;
            color: #0f2942;
            text-transform: uppercase;
        }
        .header p {
            margin: 2px 0 0 0;
            color: #64748b;
            font-size: 10px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 16px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 4px 6px;
            font-size: 10px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .data-table th, .data-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        .data-table th {
            background-color: #f1f5f9;
            color: #334155;
            font-size: 9px;
            text-transform: uppercase;
            font-weight: bold;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 9px;
        }
        .badge-ok { background-color: #ecfdf5; color: #047857; }
        .badge-wait { background-color: #fef3c7; color: #92400e; }
        .badge-rev { background-color: #ffe4e6; color: #be123c; }
        .badge-draft { background-color: #f1f5f9; color: #475569; }
        .signature-section {
            margin-top: auto;
            padding-top: 28px;
            width: 100%;
            display: flex;
            justify-content: space-between;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .sig-box {
            display: inline-block;
            width: 45%;
            text-align: center;
        }
        .toolbar {
            margin-bottom: 16px;
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }
        .btn-print {
            background: #0f2942;
            color: #fff;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-close {
            background: #fff;
            color: #334155;
            border: 1px solid #cbd5e1;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
        }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .sheet {
                width: auto;
                min-height: 267mm;
                margin: 0;
                padding: 0;
                box-shadow: none;
                display: flex;
                flex-direction: column;
            }
            .no-print { display: none; }
        }
        @if(request()->boolean('embed'))
        body {
            background: #ffffff;
            padding: 0;
        }
        .sheet {
            width: 100%;
            min-height: 100vh;
            margin: 0;
            padding: 28px 32px;
            box-shadow: none;
        }
        @endif
    </style>
</head>
<body>
    <div class="sheet">
    @if(!request()->boolean('embed'))
    <div class="toolbar no-print">
        <button type="button" class="btn-close" onclick="window.close()">Tutup</button>
        <button type="button" class="btn-print" onclick="window.print()">Print / Simpan PDF</button>
    </div>
    @endif

    <div class="header">
        <h1>Rekap Jurnal Kegiatan Praktik Kerja Lapangan (PKL)</h1>
        <p>SMK Negeri 1 Gunungputri - Sistem Informasi Praktik Kerja Lapangan (SIPRAK)</p>
    </div>

    <table class="info-table">
        <tr>
            <td width="18%"><strong>Nama Siswa</strong></td>
            <td width="32%">: {{ $siswa->nama }}</td>
            <td width="20%"><strong>Mitra Industri</strong></td>
            <td width="30%">: {{ $siswa->pengajuanPkl?->industri?->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>NISN / NIS</strong></td>
            <td>: {{ $siswa->nisn ?? '-' }} / {{ $siswa->nis ?? '-' }}</td>
            <td><strong>Bidang Usaha</strong></td>
            <td>: {{ $siswa->pengajuanPkl?->industri?->bidang_usaha ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Kelas / Rombel</strong></td>
            <td>: {{ $siswa->rombel?->nama_rombel ?? ($rombel->nama_rombel ?? '-') }}</td>
            <td><strong>Guru Pembimbing</strong></td>
            <td>: {{ $siswa->penugasanPembimbing?->pembimbing?->nama ?? 'Belum Ditugaskan' }}</td>
        </tr>
        <tr>
            <td><strong>Total Jurnal</strong></td>
            <td>: {{ $jurnals->count() }} Entri</td>
            <td><strong>Tanggal Cetak</strong></td>
            <td>: {{ now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y') }}</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="16%">Tanggal</th>
                <th width="22%">Judul Kegiatan</th>
                <th width="28%">Deskripsi Aktivitas</th>
                <th width="12%">Status</th>
                <th width="18%">Catatan Pembimbing</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jurnals as $i => $j)
                @php
                    $statusLabel = match ($j->status) {
                        'disetujui' => ['Disetujui', 'badge-ok'],
                        'ditolak' => ['Perlu Revisi', 'badge-rev'],
                        'draft' => ['Draft', 'badge-draft'],
                        default => ['Menunggu', 'badge-wait'],
                    };
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($j->tanggal)->locale('id')->translatedFormat('d M Y') }}</td>
                    <td><strong>{{ $j->kegiatan }}</strong></td>
                    <td>{{ $j->deskripsi ?: '-' }}</td>
                    <td><span class="badge {{ $statusLabel[1] }}">{{ $statusLabel[0] }}</span></td>
                    <td>{{ $j->catatan_pembimbing ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px; color: #64748b;">
                        Belum ada jurnal kegiatan yang tercatat untuk siswa ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature-section">
        <div class="sig-box">
            <p>Mengetahui,<br>Guru Pembimbing</p>
            <br><br><br>
            <p><strong>{{ $siswa->penugasanPembimbing?->pembimbing?->nama ?? '( ................................. )' }}</strong></p>
        </div>
        <div class="sig-box">
            <p>Gunungputri, {{ now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y') }}<br>Wali Kelas {{ $siswa->rombel?->nama_rombel ?? ($rombel->nama_rombel ?? '') }}</p>
            <br><br><br>
            <p><strong>{{ $rombel->waliKelas?->nama ?? '( ................................. )' }}</strong></p>
        </div>
    </div>
    </div>
    @if(!request()->boolean('embed'))
    <script>
        window.addEventListener('load', function () {
            setTimeout(function () {
                window.print();
            }, 250);
        });
    </script>
    @endif
</body>
</html>
