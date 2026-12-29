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


class JurnalController extends WaliKelasBaseController
{
    /**
     * Jurnal monitoring & detail.
     */
    public function jurnal(Request $request, $siswa_id = null)
    {
        $rombel = $this->resolveRombel($request);
        $jurusanSingkatan = $rombel->jurusan?->singkatan ?: 'RPL';
        $rombelAktifNama = $rombel->nama_rombel ?: 'Rombel Aktif';

        $totalSiswaNav = Siswa::where('rombel_id', $rombel->id)->count();
        $menungguNav = $this->pendingApprovalCount($rombel->id);

        // All students in this rombel for switcher
        $rombelStudents = Siswa::where('rombel_id', $rombel->id)->orderBy('nama')->get();

        // First visit shows student journal directory; passing siswa_id opens detail view.
        if (!$siswa_id) {
            $search = trim((string) $request->get('search', ''));
            $statusFilter = (string) $request->get('status', 'semua');
            $targetDays = 50;

            $allStudents = Siswa::with(['pengajuanPkl.industri', 'penugasanPembimbing.pembimbing'])
                ->where('rombel_id', $rombel->id)
                ->orderBy('nama')
                ->get();

            $journalStats = DB::table('jurnal')
                ->whereIn('siswa_id', $allStudents->pluck('id'))
                ->selectRaw("
                    siswa_id,
                    COUNT(*) as total,
                    SUM(CASE WHEN status IN ('diajukan', 'menunggu') THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'disetujui' THEN 1 ELSE 0 END) as disetujui,
                    MAX(tanggal) as last_date
                ")
                ->groupBy('siswa_id')
                ->get()
                ->keyBy('siswa_id');

            $allRows = $allStudents->map(function ($student) use ($journalStats, $targetDays) {
                $stat = $journalStats->get($student->id);
                $total = (int) ($stat->total ?? 0);
                $pending = (int) ($stat->pending ?? 0);
                $lastDate = $stat->last_date ?? null;
                $progressPct = min(100, (int) round(($total / $targetDays) * 100));

                $initials = collect(explode(' ', preg_replace('/[^a-zA-Z\s]/', '', $student->nama)))
                    ->filter()
                    ->map(fn ($word) => strtoupper($word[0]))
                    ->take(2)
                    ->join('');

                return [
                    'id' => $student->id,
                    'nama' => $student->nama,
                    'nisn' => $student->nisn,
                    'initials' => $initials ?: 'S',
                    'industri' => $student->pengajuanPkl?->industri?->nama ?? 'Belum Ditentukan',
                    'bidang' => $student->pengajuanPkl?->industri?->bidang_usaha ?? '-',
                    'total' => $total,
                    'target' => $targetDays,
                    'progress_pct' => $progressPct,
                    'pending' => $pending,
                    'last_date' => $lastDate ? \Carbon\Carbon::parse($lastDate)->translatedFormat('d M Y') : '-',
                    'review_state' => $total === 0 ? 'kosong' : ($pending > 0 ? 'menunggu' : 'terverifikasi'),
                ];
            })->values();

            $totalSiswa = $allRows->count();
            $totalMenungguTinjauan = $allRows->sum('pending');
            $rataRataPengisian = $totalSiswa > 0 ? (int) round($allRows->avg('progress_pct')) : 0;
            $countSemua = $totalSiswa;
            $countMenunggu = $allRows->where('review_state', 'menunggu')->count();
            $countTerverifikasi = $allRows->where('review_state', 'terverifikasi')->count();

            $filteredRows = $allRows->filter(function ($row) use ($search, $statusFilter) {
                if ($search !== '') {
                    $q = strtolower($search);
                    if (!str_contains(strtolower($row['nama']), $q) && !str_contains(strtolower((string) $row['nisn']), $q)) {
                        return false;
                    }
                }

                if ($statusFilter === 'menunggu' && $row['review_state'] !== 'menunggu') {
                    return false;
                }
                if ($statusFilter === 'terverifikasi' && $row['review_state'] !== 'terverifikasi') {
                    return false;
                }

                return true;
            })->values();

            $sort = $request->get('sort');
            if ($sort === 'nama_asc') {
                $filteredRows = $filteredRows->sortBy(fn ($row) => mb_strtolower($row['nama']))->values();
            } elseif ($sort === 'nama_desc') {
                $filteredRows = $filteredRows->sortByDesc(fn ($row) => mb_strtolower($row['nama']))->values();
            }

            $paginatedRows = $this->paginateCollection($filteredRows, $this->resolvePerPage($request), $request);

            return view('wali-kelas.jurnal.overview', compact(
                'rombel',
                'jurusanSingkatan',
                'rombelAktifNama',
                'totalSiswaNav',
                'menungguNav',
                'totalSiswa',
                'totalMenungguTinjauan',
                'rataRataPengisian',
                'countSemua',
                'countMenunggu',
                'countTerverifikasi',
                'statusFilter',
                'paginatedRows'
            ));
        }

        // Selected student
        $selectedSiswa = Siswa::with(['pengajuanPkl.industri', 'penugasanPembimbing.pembimbing'])
            ->where('rombel_id', $rombel->id)
            ->where(function ($query) use ($siswa_id) {
                $query->where('id', $siswa_id)->orWhere('nisn', $siswa_id);
            })
            ->first();

        if (!$selectedSiswa) {
            return redirect()->route('wali-kelas.murid.index')->with('error', 'Data siswa tidak ditemukan.');
        }

        // Student details
        $industriNama = $selectedSiswa->pengajuanPkl?->industri?->nama ?: 'Belum Ditentukan';
        $pembimbingNama = $selectedSiswa->penugasanPembimbing?->pembimbing?->nama ?: 'Belum Ditugaskan';

        // Load all journal entries for this student (real DB records only)
        $jurnalRecords = DB::table('jurnal')
            ->where('siswa_id', $selectedSiswa->id)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $totalLogbook = $jurnalRecords->count();
        $targetLogbook = 50;

        // Real attendance percentage
        $attendanceTotal = DB::table('absensi')->where('siswa_id', $selectedSiswa->id)->count();
        $attendanceHadir = DB::table('absensi')->where('siswa_id', $selectedSiswa->id)->where('status', 'hadir')->count();
        $presensiPersen = $attendanceTotal > 0 ? (int) round(($attendanceHadir / $attendanceTotal) * 100) : 0;

        // Selected Date & active journal from real records only
        $requestedDate = $request->get('tanggal');
        $activeJurnal = $requestedDate
            ? $jurnalRecords->where('tanggal', $requestedDate)->first()
            : $jurnalRecords->first();
        if (!$activeJurnal && $jurnalRecords->isNotEmpty()) {
            $activeJurnal = $jurnalRecords->first();
        }
        $selectedDate = $activeJurnal?->tanggal;

        // Build real date selector list (empty when student has no journals yet)
        $datesList = [];
        $uniqueDates = $jurnalRecords->pluck('tanggal')->filter()->unique()->values();
        $uniqueCount = $uniqueDates->count();
        foreach ($uniqueDates as $index => $tgl) {
            $dayNumber = $uniqueCount - $index;
            $carbon = \Carbon\Carbon::parse($tgl);
            $datesList[] = [
                'tanggal' => $tgl,
                'label' => $carbon->translatedFormat('d M Y'),
                'sub' => 'Hari ke-' . $dayNumber,
                'is_today' => $carbon->isToday() || $index === 0,
            ];
        }

        return view('wali-kelas.jurnal.index', compact(
            'rombel',
            'jurusanSingkatan',
            'rombelAktifNama',
            'totalSiswaNav',
            'menungguNav',
            'rombelStudents',
            'selectedSiswa',
            'industriNama',
            'pembimbingNama',
            'jurnalRecords',
            'selectedDate',
            'activeJurnal',
            'datesList',
            'totalLogbook',
            'targetLogbook',
            'presensiPersen'
        ));
    }

    /**
     * Simpan catatan / feedback wali kelas untuk jurnal siswa.
     */
    public function simpanCatatanJurnal(Request $request, $id)
    {
        $rombel = $this->resolveRombel($request);
        $jurnalQuery = DB::table('jurnal');
        if (\Illuminate\Support\Str::isUuid((string) $id)) {
            $jurnalQuery->where('uuid', (string) $id);
        } elseif (ctype_digit((string) $id)) {
            $jurnalQuery->where('id', (int) $id);
        } else {
            abort(404, 'Data jurnal tidak ditemukan.');
        }

        $jurnal = $jurnalQuery->first();
        if (!$jurnal) {
            abort(404, 'Data jurnal tidak ditemukan.');
        }

        $isOwned = Siswa::where('id', $jurnal->siswa_id)
            ->where('rombel_id', $rombel->id)
            ->exists();
        abort_unless($isOwned, 403, 'Anda tidak memiliki akses ke jurnal siswa ini.');

        $data = $request->validate([
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);

        $catatan = trim((string) ($data['catatan'] ?? ''));
        $updatePayload = [
            'status' => 'disetujui',
            'ditinjau_pada' => now('UTC'),
        ];
        if ($catatan !== '') {
            $updatePayload['catatan_pembimbing'] = $catatan;
        }

        DB::table('jurnal')->where('id', $jurnal->id)->update($updatePayload);

        return back()->with('success', 'Catatan pembinaan berhasil disimpan dan dikirimkan ke aplikasi siswa.');
    }

    /**
     * Cetak / unduh PDF rekap jurnal kegiatan siswa.
     */
    public function unduhJurnalPdf(Request $request, $siswa_id)
    {
        $rombel = $this->resolveRombel($request);
        $selectedSiswa = Siswa::with(['rombel', 'pengajuanPkl.industri', 'penugasanPembimbing.pembimbing'])
            ->where('rombel_id', $rombel->id)
            ->where(function ($query) use ($siswa_id) {
                $query->where('id', $siswa_id)->orWhere('nisn', $siswa_id);
            })
            ->first();

        if (!$selectedSiswa) {
            abort(404, 'Data siswa tidak ditemukan.');
        }

        $jurnals = DB::table('jurnal')
            ->where('siswa_id', $selectedSiswa->id)
            ->orderBy('tanggal')
            ->get();

        return view('wali-kelas.jurnal.pdf', [
            'siswa' => $selectedSiswa,
            'jurnals' => $jurnals,
            'rombel' => $rombel,
        ]);
    }

    /**
     * Export CSV rekap jurnal kegiatan siswa rombel aktif.
     */
    public function export(Request $request)
    {
        $rombel = $this->resolveRombel($request);
        $students = Siswa::with(['pengajuanPkl.industri'])
            ->where('rombel_id', $rombel->id)
            ->orderBy('nama')
            ->get();

        $journalStats = DB::table('jurnal')
            ->whereIn('siswa_id', $students->pluck('id'))
            ->selectRaw("
                siswa_id,
                COUNT(*) as total,
                SUM(CASE WHEN status IN ('diajukan', 'menunggu') THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'disetujui' THEN 1 ELSE 0 END) as disetujui,
                MAX(tanggal) as last_date
            ")
            ->groupBy('siswa_id')
            ->get()
            ->keyBy('siswa_id');

        $filename = 'Rekap_Jurnal_PKL_' . str_replace(' ', '_', $rombel->nama_rombel ?: 'Rombel_Aktif') . '_' . date('Ymd') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($students, $journalStats) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['No', 'Nama Siswa', 'NISN', 'Mitra Industri', 'Total Jurnal', 'Menunggu Tinjauan', 'Disetujui', 'Jurnal Terakhir']);

            foreach ($students as $idx => $s) {
                $stat = $journalStats->get($s->id);
                fputcsv($handle, [
                    $idx + 1,
                    $this->safeCsvCell($s->nama),
                    $this->safeCsvCell($s->nisn),
                    $this->safeCsvCell($s->pengajuanPkl?->industri?->nama ?? '-'),
                    (int) ($stat->total ?? 0),
                    (int) ($stat->pending ?? 0),
                    (int) ($stat->disetujui ?? 0),
                    $this->safeCsvCell($stat?->last_date ?? '-'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

}
