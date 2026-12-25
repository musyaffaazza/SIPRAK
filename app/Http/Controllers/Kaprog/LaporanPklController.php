<?php

namespace App\Http\Controllers\Kaprog;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jurusan;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\Industri;
use App\Models\PengajuanPkl;
use Illuminate\Support\Facades\DB;

class LaporanPklController extends Controller
{
    protected function jurusanId(Request $request): int
    {
        return $this->resolveKaprogJurusanId($request);
    }

    protected function buildReportData(int $jurusanId): array
    {
        $jurusan = Jurusan::findOrFail($jurusanId);
        $jurusanCode = $jurusan->singkatan ?: $jurusan->kode;

        $siswaIds = Siswa::where('jurusan_id', $jurusanId)->pluck('id');
        $totalSiswa = $siswaIds->count();

        $mitraDudi = Industri::whereHas('jurusans', fn ($q) => $q->where('jurusan.id', $jurusanId))->count();

        $pengajuans = PengajuanPkl::whereIn('siswa_id', $siswaIds)->get();
        $diajukanCount = $pengajuans->count();
        $menungguWaliCount = $pengajuans->where('status', 'menunggu_wali')->count();
        $menungguKaprogCount = $pengajuans->where('status', 'menunggu_kaprog')->count();
        $disetujuiCount = $pengajuans->where('status', 'disetujui')->count();
        $ditolakCount = $pengajuans->where('status', 'ditolak')->count();

        $siswaAktifAtauSelesai = Siswa::where('jurusan_id', $jurusanId)
            ->whereIn('status_pkl', ['Sedang PKL', 'Selesai PKL', 'Selesai', 'Aktif Magang'])
            ->count();
        $siswaLulus = max($siswaAktifAtauSelesai, $disetujuiCount);

        $absensiStats = $siswaIds->isEmpty()
            ? collect()
            : DB::table('absensi')
                ->whereIn('siswa_id', $siswaIds)
                ->selectRaw("siswa_id, COUNT(*) as total, SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir")
                ->groupBy('siswa_id')
                ->get()
                ->keyBy('siswa_id');

        $totalAbsensi = (int) $absensiStats->sum('total');
        $totalHadir = (int) $absensiStats->sum('hadir');
        $rataKehadiran = $totalAbsensi > 0 ? round(($totalHadir / $totalAbsensi) * 100, 1) : 0;

        $penilaianRows = $siswaIds->isEmpty()
            ? collect()
            : DB::table('penilaian')
                ->whereIn('siswa_id', $siswaIds)
                ->get()
                ->keyBy('siswa_id');

        $nilaiScores = $penilaianRows->map(function ($n) {
            return (float) ($n->nilai_akhir ?? $n->nilai_pembimbing ?? $n->nilai_teknis ?? 0);
        })->filter(fn ($v) => $v > 0)->values();

        $rataNilai = $nilaiScores->isNotEmpty() ? round($nilaiScores->avg(), 1) : 0;
        $nilaiTertinggi = $nilaiScores->isNotEmpty() ? round($nilaiScores->max(), 1) : 0;

        $pct = fn (int $count): float => $totalSiswa > 0 ? round(($count / $totalSiswa) * 100, 1) : 0;
        $calcGradePercent = fn (int $count): string => $nilaiScores->isNotEmpty()
            ? round(($count / $nilaiScores->count()) * 100, 1) . '%'
            : '0%';

        $docInfo = [
            'nomor_dokumen' => 'PKL-' . strtoupper($jurusanCode) . '/' . now()->format('Y'),
            'periode' => 'Tahun Ajaran ' . now()->year,
            'tanggal_cetak' => now()->translatedFormat('d F Y'),
            'versi' => 'SIPRAK',
        ];

        $summary = [
            'total_siswa' => $totalSiswa,
            'mitra_dudi' => $mitraDudi,
            'kehadiran' => $rataKehadiran,
            'total_hadir' => $totalHadir,
            'total_absensi' => $totalAbsensi,
            'siswa_lulus' => $siswaLulus,
            'lulus_percent' => $pct($siswaLulus),
        ];

        $lolosWaliCount = $menungguKaprogCount + $disetujuiCount;
        $funnelSteps = [
            [
                'step' => 1,
                'title' => 'Pengajuan PKL Masuk',
                'count_text' => "{$diajukanCount} Siswa (" . $pct($diajukanCount) . "%)",
                'percentage' => $pct($diajukanCount),
                'bar_color' => 'bg-[#0f2942]',
                'subtext' => "Total formulir pengajuan dari siswa {$jurusan->nama}",
                'status_label' => "{$menungguWaliCount} Menunggu Wali Kelas",
                'status_class' => 'text-slate-600',
            ],
            [
                'step' => 2,
                'title' => 'Disetujui Wali Kelas / Menunggu Kaprog',
                'count_text' => "{$lolosWaliCount} Siswa (" . $pct($lolosWaliCount) . "%)",
                'percentage' => $pct($lolosWaliCount),
                'bar_color' => 'bg-[#153f66]',
                'subtext' => 'Pengajuan yang telah lolos pemeriksaan wali kelas',
                'status_label' => "{$menungguKaprogCount} Menunggu Kaprog",
                'status_class' => 'text-sky-700',
            ],
            [
                'step' => 3,
                'title' => 'Perlu Revisi / Ditolak',
                'count_text' => "{$ditolakCount} Siswa (" . $pct($ditolakCount) . "%)",
                'percentage' => $pct($ditolakCount),
                'bar_color' => 'bg-rose-500',
                'subtext' => 'Pengajuan yang dikembalikan untuk perbaikan data atau tempat PKL',
                'status_label' => $ditolakCount > 0 ? "{$ditolakCount} Perlu Tindak Lanjut" : 'Tidak Ada',
                'status_class' => $ditolakCount > 0 ? 'text-rose-600' : 'text-slate-500',
            ],
            [
                'step' => 4,
                'title' => 'Disetujui Penuh / Penempatan Aktif',
                'count_text' => "{$disetujuiCount} Siswa (" . $pct($disetujuiCount) . "%)",
                'percentage' => $pct($disetujuiCount),
                'bar_color' => 'bg-emerald-500',
                'subtext' => 'Siswa dengan penempatan PKL yang telah disetujui',
                'status_label' => "{$pct($disetujuiCount)}% Tercapai",
                'status_class' => 'text-emerald-600',
            ],
        ];

        $nA = $nilaiScores->filter(fn ($v) => $v >= 90)->count();
        $nAB = $nilaiScores->filter(fn ($v) => $v >= 85 && $v < 90)->count();
        $nBPlus = $nilaiScores->filter(fn ($v) => $v >= 80 && $v < 85)->count();
        $nB = $nilaiScores->filter(fn ($v) => $v >= 75 && $v < 80)->count();
        $nRemedial = $nilaiScores->filter(fn ($v) => $v < 75)->count();

        $nilaiDistribusi = [
            'rata_rata' => $nilaiScores->isNotEmpty() ? "{$rataNilai} / 100" : 'Belum ada nilai',
            'tertinggi' => $nilaiScores->isNotEmpty() ? number_format($nilaiTertinggi, 1) : '-',
            'kkm' => '75.00',
            'highlight' => $nilaiScores->isNotEmpty()
                ? "Dihitung dari {$nilaiScores->count()} data penilaian siswa jurusan {$jurusan->nama}."
                : "Belum ada data penilaian siswa yang tercatat untuk jurusan {$jurusan->nama}.",
            'grades' => [
                [
                    'predikat' => 'A (90–100)',
                    'siswa' => $nA,
                    'persen' => $calcGradePercent($nA),
                    'keterangan' => 'Istimewa',
                    'height' => 'h-44',
                    'color' => 'bg-emerald-500',
                    'is_danger' => false,
                ],
                [
                    'predikat' => 'A- (85–89)',
                    'siswa' => $nAB,
                    'persen' => $calcGradePercent($nAB),
                    'keterangan' => 'Sangat Baik',
                    'height' => 'h-36',
                    'color' => 'bg-[#0284c7]',
                    'is_danger' => false,
                ],
                [
                    'predikat' => 'B+ (80–84)',
                    'siswa' => $nBPlus,
                    'persen' => $calcGradePercent($nBPlus),
                    'keterangan' => 'Baik',
                    'height' => 'h-20',
                    'color' => 'bg-slate-600',
                    'is_danger' => false,
                ],
                [
                    'predikat' => 'B (75–79)',
                    'siswa' => $nB,
                    'persen' => $calcGradePercent($nB),
                    'keterangan' => 'Cukup',
                    'height' => 'h-10',
                    'color' => 'bg-slate-400',
                    'is_danger' => false,
                ],
                [
                    'predikat' => '< 75',
                    'siswa' => $nRemedial,
                    'persen' => $calcGradePercent($nRemedial),
                    'keterangan' => 'Remedial',
                    'height' => 'h-3.5',
                    'color' => 'bg-rose-500',
                    'is_danger' => true,
                ],
            ],
        ];

        $dbRombels = Rombel::where('jurusan_id', $jurusanId)
            ->with(['waliKelas'])
            ->withCount('siswas')
            ->orderBy('nama_kode')
            ->get();

        $rekapRombel = $dbRombels->map(function ($r) use ($absensiStats, $penilaianRows) {
            $rombelSiswaIds = Siswa::where('rombel_id', $r->id)->pluck('id');
            $count = $rombelSiswaIds->count();

            $lulusRombel = Siswa::where('rombel_id', $r->id)
                ->where(function ($q) {
                    $q->whereIn('status_pkl', ['Sedang PKL', 'Selesai PKL', 'Selesai', 'Aktif Magang'])
                        ->orWhereHas('pengajuanPkl', fn ($pq) => $pq->where('status', 'disetujui'));
                })
                ->count();

            $rombelAbsensi = $absensiStats->only($rombelSiswaIds->all());
            $rTotal = (int) $rombelAbsensi->sum('total');
            $rHadir = (int) $rombelAbsensi->sum('hadir');
            $kehadiran = $rTotal > 0 ? round(($rHadir / $rTotal) * 100, 1) . '%' : '-';

            $rombelScores = $penilaianRows->only($rombelSiswaIds->all())
                ->map(fn ($n) => (float) ($n->nilai_akhir ?? $n->nilai_pembimbing ?? $n->nilai_teknis ?? 0))
                ->filter(fn ($v) => $v > 0);
            $nilaiRata = $rombelScores->isNotEmpty() ? round($rombelScores->avg(), 1) : '-';

            $sisa = max(0, $count - $lulusRombel);
            $status = $count === 0
                ? '0 Siswa'
                : ($lulusRombel >= $count ? "{$count}/{$count} Aktif/Tuntas" : "{$lulusRombel}/{$count} ({$sisa} Belum Aktif)");
            $dotColor = ($count > 0 && $lulusRombel >= $count) ? 'bg-emerald-500' : 'bg-sky-500';

            return [
                'kelas' => $r->nama_kode ?: $r->nama_rombel,
                'wali_kelas' => $r->waliKelas?->nama ?: 'Belum Ditugaskan',
                'jml_siswa' => $count,
                'kehadiran' => $kehadiran,
                'nilai_rata' => $nilaiRata,
                'status' => $status,
                'dot_color' => $dotColor,
            ];
        });

        return compact(
            'jurusan',
            'docInfo',
            'summary',
            'funnelSteps',
            'nilaiDistribusi',
            'rekapRombel',
            'rataKehadiran',
            'rataNilai'
        );
    }

    public function index(Request $request)
    {
        $data = $this->buildReportData($this->jurusanId($request));

        return view('kaprog.laporan.index', $data);
    }

    public function export(Request $request)
    {
        $data = $this->buildReportData($this->jurusanId($request));
        $jurusan = $data['jurusan'];
        $summary = $data['summary'];
        $rekapRombel = $data['rekapRombel'];
        $jurusanCode = $jurusan->singkatan ?: $jurusan->kode;

        $filename = 'Laporan_PKL_' . $jurusanCode . '_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($jurusan, $summary, $rekapRombel, $data) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, ['REKAPITULASI LAPORAN PKL SMKN 1 GUNUNGPUTRI']);
            fputcsv($file, ['Jurusan', $this->safeCsvCell($jurusan->nama)]);
            fputcsv($file, ['Tanggal Cetak', $data['docInfo']['tanggal_cetak']]);
            fputcsv($file, []);

            fputcsv($file, ['RINGKASAN METRIK']);
            fputcsv($file, ['Total Siswa', $summary['total_siswa']]);
            fputcsv($file, ['Mitra DU/DI', $summary['mitra_dudi']]);
            fputcsv($file, ['Rata-rata Kehadiran', $summary['total_absensi'] > 0 ? $summary['kehadiran'] . '%' : '-']);
            fputcsv($file, ['Siswa Aktif/Disetujui', $summary['siswa_lulus']]);
            fputcsv($file, ['Rata-rata Nilai', $data['nilaiDistribusi']['rata_rata']]);
            fputcsv($file, []);

            fputcsv($file, ['REKAPITULASI PER ROMBONGAN BELAJAR (ROMBEL)']);
            fputcsv($file, ['Kelas / Rombel', 'Wali Kelas', 'Jml Siswa', 'Kehadiran (%)', 'Nilai Rata-rata', 'Status']);
            foreach ($rekapRombel as $row) {
                fputcsv($file, [
                    $this->safeCsvCell($row['kelas']),
                    $this->safeCsvCell($row['wali_kelas']),
                    $row['jml_siswa'],
                    $this->safeCsvCell($row['kehadiran']),
                    $this->safeCsvCell((string) $row['nilai_rata']),
                    $this->safeCsvCell($row['status']),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
