<?php

namespace App\Http\Controllers\WaliKelas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Rombel;
use App\Models\Guru;
use App\Models\PengajuanPkl;
use App\Models\Industri;
use App\Support\PublicIdentifier;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class MuridController extends WaliKelasBaseController
{
    public function index(Request $request)
    {
        $rombel = $this->resolveRombel($request);

        if (!$rombel) {
            return redirect()->route('admin.rombel.index')->with('error', 'Data Rombel tidak ditemukan.');
        }

        $rombelId = $rombel->id;
        $jurusanSingkatan = $rombel->jurusan?->singkatan ?: 'RPL';
        $rombelAktifNama = $rombel->nama_rombel ?: ($rombel->nama_kode ?: 'Rombel Aktif');

        // All students in this rombel for stats
        $allRombelSiswas = Siswa::with(['pengajuanPkl.industri', 'penugasanPembimbing.pembimbing'])
            ->where('rombel_id', $rombelId)
            ->get()
            ->sortByDesc(fn ($s) => $s->pengajuanPkl?->updated_at?->getTimestamp() ?? 0)
            ->values();

        $siswaIds = $allRombelSiswas->pluck('id')->all();

        $absensiSummary = empty($siswaIds) ? collect() : DB::table('absensi')
            ->select(
                'siswa_id',
                DB::raw("COUNT(*) as total"),
                DB::raw("SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir")
            )
            ->whereIn('siswa_id', $siswaIds)
            ->groupBy('siswa_id')
            ->get()
            ->keyBy('siswa_id');

        $penilaianBySiswa = empty($siswaIds) ? collect() : DB::table('penilaian')
            ->whereIn('siswa_id', $siswaIds)
            ->get()
            ->keyBy('siswa_id');

        $totalSiswa = $allRombelSiswas->count();

        // Calculate stats consistent with reference
        $sedangBerjalan = 0;
        $menungguPersetujuan = 0;
        $selesaiPkl = 0;

        foreach ($allRombelSiswas as $s) {
            $status = $s->status_pkl === 'Menunggu Konfirmasi'
                ? 'Menunggu Persetujuan'
                : ($s->status_pkl === 'Selesai' ? 'Selesai' : 'Berjalan');

            if ($status === 'Berjalan') {
                $sedangBerjalan++;
            } elseif ($status === 'Menunggu Persetujuan') {
                $menungguPersetujuan++;
            } elseif ($status === 'Selesai') {
                $selesaiPkl++;
            }
        }

        $persenBerjalan = $totalSiswa > 0 ? round(($sedangBerjalan / $totalSiswa) * 100, 1) : 0;

        // List of all teachers serving as pembimbing for the filter dropdown
        $pembimbingList = Guru::where(function($q) {
            $q->where('roles_list', 'LIKE', '%Pembimbing%')
              ->orWhereNotNull('nip');
        })->orderBy('nama')->get();

        // Query with filters
        $filtered = $allRombelSiswas->filter(function ($s) use ($request) {
            $status = $s->status_pkl === 'Menunggu Konfirmasi'
                ? 'Menunggu Persetujuan'
                : ($s->status_pkl === 'Selesai' ? 'Selesai' : 'Berjalan');
            $pembimbingName = $s->penugasanPembimbing?->pembimbing?->nama ?? null;
            $industriName = $s->pengajuanPkl?->industri?->nama ?? '';
            $bidangName = $s->pengajuanPkl?->industri?->bidang_usaha ?? '';

            // Status filter
            if ($request->filled('status') && $request->status !== 'Semua Status' && $request->status !== '') {
                if ($request->status === 'Berjalan' && $status !== 'Berjalan') return false;
                if ($request->status === 'Menunggu Persetujuan' && $status !== 'Menunggu Persetujuan') return false;
                if ($request->status === 'Selesai' && $status !== 'Selesai') return false;
            }

            // Pembimbing filter
            if ($request->filled('pembimbing') && $request->pembimbing !== 'Semua Pembimbing' && $request->pembimbing !== '') {
                if (!$pembimbingName || !str_contains(strtolower($pembimbingName), strtolower($request->pembimbing))) {
                    return false;
                }
            }

            // Search filter (Nama, NISN, Industri, Posisi)
            if ($request->filled('search')) {
                $q = strtolower($request->search);
                $matchNama = str_contains(strtolower($s->nama), $q);
                $matchNisn = str_contains(strtolower($s->nisn), $q);
                $matchInd = str_contains(strtolower($industriName), $q);
                $matchPos = str_contains(strtolower($bidangName), $q);
                if (!$matchNama && !$matchNisn && !$matchInd && !$matchPos) {
                    return false;
                }
            }

            return true;
        })->values();

        $sort = $request->get('sort');
        if ($sort === 'nama_asc') {
            $filtered = $filtered->sortBy(fn ($s) => mb_strtolower($s->nama))->values();
        } elseif ($sort === 'nama_desc') {
            $filtered = $filtered->sortByDesc(fn ($s) => mb_strtolower($s->nama))->values();
        }

        // Format items for presentation
        $formattedItems = $filtered->map(function ($s) use ($absensiSummary, $penilaianBySiswa) {
            $abs = $absensiSummary->get($s->id);
            $absTotal = (int) ($abs->total ?? 0);
            $absHadir = (int) ($abs->hadir ?? 0);

            $status = ($s->status_pkl === 'Menunggu Konfirmasi')
                ? 'Menunggu Persetujuan'
                : (($s->status_pkl === 'Selesai') ? 'Selesai' : 'Berjalan');
            $avatarBg = match ($status) {
                'Menunggu Persetujuan' => 'bg-amber-100 text-amber-700',
                'Selesai' => 'bg-sky-100 text-sky-800',
                default => 'bg-slate-100 text-slate-700',
            };
            $posisi = $s->pengajuanPkl?->industri?->bidang_usaha ?: '-';
            $pembimbingNama = $s->penugasanPembimbing?->pembimbing?->nama;
            $catatan = null;

            if ($status === 'Menunggu Persetujuan') {
                $kehadiranPersen = 0;
                $kehadiranHari = 'Belum Mulai';
            } elseif ($absTotal > 0) {
                $kehadiranPersen = (int) round(($absHadir / $absTotal) * 100);
                $kehadiranHari = "{$absHadir} / {$absTotal} hari";
            } else {
                $kehadiranPersen = 0;
                $kehadiranHari = '0 / 0 hari';
            }

            $nilai = $penilaianBySiswa->get($s->id);
            $nilaiAkhir = $nilai && $nilai->nilai_akhir !== null ? (float) $nilai->nilai_akhir : null;
            $nilaiPredikat = $nilaiAkhir === null ? null : match (true) {
                $nilaiAkhir >= 90 => 'A',
                $nilaiAkhir >= 80 => 'B',
                $nilaiAkhir >= 70 => 'C',
                default => 'D',
            };

            // Initials
            $words = explode(' ', preg_replace('/[^a-zA-Z\s]/', '', $s->nama));
            $initials = '';
            foreach ($words as $w) {
                $w = trim($w);
                if (!empty($w)) {
                    $initials .= strtoupper($w[0]);
                    if (strlen($initials) >= 2) break;
                }
            }
            if (empty($initials)) $initials = strtoupper(substr($s->nama, 0, 2));

            return (object) [
                'id' => $s->id,
                'nama' => $s->nama,
                'nisn' => $s->nisn,
                'nis' => $s->nis,
                'initials' => $initials,
                'avatar_bg' => $avatarBg,
                'industri_nama' => $s->pengajuanPkl?->industri?->nama ?? 'Mitra DU/DI',
                'posisi' => $posisi,
                'pembimbing_nama' => $pembimbingNama,
                'kehadiran_persen' => $kehadiranPersen,
                'kehadiran_hari' => $kehadiranHari,
                'status' => $status,
                'catatan' => $catatan,
                'pengajuan_id' => $s->pengajuanPkl?->id,
                'tanggal_mulai' => $s->pengajuanPkl?->tanggal_mulai?->format('d M Y') ?? '-',
                'tanggal_selesai' => $s->pengajuanPkl?->tanggal_selesai?->format('d M Y') ?? '-',
                'nilai_pembimbing' => $nilai && $nilai->nilai_pembimbing !== null ? number_format((float) $nilai->nilai_pembimbing, 2) : null,
                'nilai_industri' => $nilai && $nilai->nilai_industri !== null ? number_format((float) $nilai->nilai_industri, 2) : null,
                'nilai_akhir' => $nilaiAkhir !== null ? number_format($nilaiAkhir, 2) : null,
                'nilai_predikat' => $nilaiPredikat,
                'nilai_catatan' => $nilai->catatan ?? null,
            ];
        });

        $paginatedStudents = $this->paginateCollection($formattedItems, $this->resolvePerPage($request), $request);

        $menungguNav = $this->pendingApprovalCount($rombelId);

        return view('wali-kelas.murid.index', compact(
            'rombel',
            'jurusanSingkatan',
            'rombelAktifNama',
            'totalSiswa',
            'sedangBerjalan',
            'persenBerjalan',
            'menungguPersetujuan',
            'menungguNav',
            'selesaiPkl',
            'pembimbingList',
            'paginatedStudents'
        ));
    }


    /**
     * Export recap to CSV.
     */
    public function export(Request $request)
    {
        $rombel = $this->resolveRombel($request);
        $siswas = Siswa::with(['pengajuanPkl.industri', 'penugasanPembimbing.pembimbing'])
            ->where('rombel_id', $rombel->id)
            ->get();

        $filename = 'Rekap_Murid_PKL_' . str_replace(' ', '_', $rombel->nama_rombel ?: 'Rombel_Aktif') . '_' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($siswas) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['No', 'Nama Siswa', 'NISN', 'NIS', 'Mitra Industri', 'Posisi / Bidang', 'Pembimbing', 'Status PKL']);

            foreach ($siswas as $idx => $s) {
                $status = $s->status_pkl === 'Menunggu Konfirmasi'
                    ? 'Menunggu Persetujuan'
                    : ($s->status_pkl === 'Selesai' ? 'Selesai' : 'Berjalan');
                $posisi = $s->pengajuanPkl?->industri?->bidang_usaha ?? '-';
                $pembimbing = $s->penugasanPembimbing?->pembimbing?->nama ?? 'Belum Ditugaskan';

                fputcsv($handle, [
                    $idx + 1,
                    $this->safeCsvCell($s->nama),
                    $this->safeCsvCell($s->nisn),
                    $this->safeCsvCell($s->nis),
                    $this->safeCsvCell($s->pengajuanPkl?->industri?->nama ?? '-'),
                    $this->safeCsvCell($posisi),
                    $this->safeCsvCell($pembimbing),
                    $this->safeCsvCell($status),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Printable view of class recap.
     */
    public function cetak(Request $request)
    {
        $rombel = $this->resolveRombel($request);
        $siswas = Siswa::with(['pengajuanPkl.industri', 'penugasanPembimbing.pembimbing'])
            ->where('rombel_id', $rombel->id)
            ->orderBy('nama')
            ->get();

        $absensiSummary = DB::table('absensi')
            ->select(
                'siswa_id',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir")
            )
            ->whereIn('siswa_id', $siswas->pluck('id'))
            ->groupBy('siswa_id')
            ->get()
            ->keyBy('siswa_id');

        return view('wali-kelas.murid.cetak', [
            'rombel' => $rombel,
            'siswas' => $siswas,
            'absensiSummary' => $absensiSummary,
        ]);
    }

}
