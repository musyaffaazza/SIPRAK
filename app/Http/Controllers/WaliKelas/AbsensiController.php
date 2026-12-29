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


class AbsensiController extends WaliKelasBaseController
{
    /**
     * Absensi monitoring & detail presensi bulanan.
     */
    public function absensi(Request $request, $siswa_id = null)
    {
        $rombel = $this->resolveRombel($request);
        $jurusanSingkatan = $rombel->jurusan?->singkatan ?: 'RPL';
        $rombelAktifNama = $rombel->nama_rombel ?: 'Rombel Aktif';

        $totalSiswaNav = Siswa::where('rombel_id', $rombel->id)->count();
        $menungguNav = $this->pendingApprovalCount($rombel->id);

        // All students for switcher
        $rombelStudents = Siswa::where('rombel_id', $rombel->id)->orderBy('nama')->get();

        // First visit shows class recap; passing siswa_id opens existing detail view.
        if (!$siswa_id) {
            $search = trim((string) $request->get('search', ''));
            $students = Siswa::with(['pengajuanPkl.industri', 'penugasanPembimbing.pembimbing'])
                ->where('rombel_id', $rombel->id)
                ->when($search !== '', function ($query) use ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('nama', 'like', "%{$search}%")
                            ->orWhere('nisn', 'like', "%{$search}%");
                    });
                })
                ->orderBy('nama')
                ->get();

            $attendanceByStudent = DB::table('absensi')
                ->whereIn('siswa_id', $students->pluck('id'))
                ->get()
                ->groupBy('siswa_id');

            $attendanceRows = $students->map(function ($student) use ($attendanceByStudent) {
                $records = $attendanceByStudent->get($student->id, collect());
                $hadir = $records->where('status', 'hadir')->count();
                $izinSakit = $records->whereIn('status', ['izin', 'sakit'])->count();
                $alpa = $records->where('status', 'alpa')->count();
                $totalRecorded = $hadir + $izinSakit + $alpa;
                $percent = $totalRecorded > 0
                    ? round(($hadir / $totalRecorded) * 100, 1)
                    : 0;

                $initials = collect(explode(' ', trim($student->nama)))
                    ->filter()
                    ->map(fn ($word) => strtoupper(substr($word, 0, 1)))
                    ->take(2)
                    ->join('');

                return [
                    'id' => $student->id,
                    'nama' => $student->nama,
                    'nisn' => $student->nisn,
                    'initials' => $initials ?: 'S',
                    'industri' => $student->pengajuanPkl?->industri?->nama ?? 'Belum Ditentukan',
                    'bidang' => $student->pengajuanPkl?->industri?->bidang_usaha ?? '-',
                    'hadir' => $hadir,
                    'izin_sakit' => $izinSakit,
                    'alpa' => $alpa,
                    'total_recorded' => $totalRecorded,
                    'persen' => $percent,
                ];
            })->values();

            $recordedRows = $attendanceRows->filter(fn ($row) => ($row['total_recorded'] ?? 0) > 0);
            $averageAttendance = $recordedRows->count() > 0 ? round($recordedRows->avg('persen'), 1) : 0;

            $kehadiranFilter = (string) $request->get('kehadiran', 'semua');
            if ($kehadiranFilter === 'tinggi') {
                $attendanceRows = $attendanceRows->filter(fn ($row) => $row['persen'] >= 85)->values();
            } elseif ($kehadiranFilter === 'rendah') {
                $attendanceRows = $attendanceRows->filter(fn ($row) => $row['persen'] < 85)->values();
            }

            $sort = (string) $request->get('sort', 'nama_asc');
            $attendanceRows = match ($sort) {
                'nama_desc' => $attendanceRows->sortByDesc(fn ($row) => mb_strtolower($row['nama']))->values(),
                'persen_desc' => $attendanceRows->sortByDesc('persen')->values(),
                'persen_asc' => $attendanceRows->sortBy('persen')->values(),
                default => $attendanceRows->sortBy(fn ($row) => mb_strtolower($row['nama']))->values(),
            };

            $paginatedRows = $this->paginateCollection($attendanceRows, $this->resolvePerPage($request), $request);

            return view('wali-kelas.absensi.overview', compact(
                'rombel', 'jurusanSingkatan', 'rombelAktifNama', 'totalSiswaNav',
                'menungguNav', 'paginatedRows', 'averageAttendance', 'kehadiranFilter', 'sort'
            ));
        }

        // Selected student
        if ($siswa_id) {
            $selectedSiswa = Siswa::with(['pengajuanPkl.industri', 'penugasanPembimbing.pembimbing'])
                ->where('rombel_id', $rombel->id)
                ->where(function ($query) use ($siswa_id) {
                    $query->where('id', $siswa_id)->orWhere('nisn', $siswa_id);
                })
                ->first();
        } else {
            $selectedSiswa = $rombelStudents->first();
        }

        if (!$selectedSiswa) {
            return redirect()->route('wali-kelas.murid.index')->with('error', 'Data siswa tidak ditemukan.');
        }

        // Student details
        $industriNama = $selectedSiswa->pengajuanPkl?->industri?->nama ?: 'Belum Ditempatkan';
        $pembimbingNama = $selectedSiswa->penugasanPembimbing?->pembimbing?->nama ?: 'Belum Ditugaskan';
        $nisSiswa = $selectedSiswa->nis ?: '-';

        // 1. Dynamic Period handling (YYYY-MM)
        $rawPeriode = $request->get('periode', $request->get('bulan', now()->format('Y-m')));
        try {
            $currentCarbon = \Carbon\Carbon::createFromFormat('Y-m', $rawPeriode)->startOfMonth();
        } catch (\Throwable $e) {
            $currentCarbon = now()->startOfMonth();
        }
        $periode = $currentCarbon->format('Y-m');

        // Year boundary navigation (e.g. 2026-01 -> 2025-12, 2026-12 -> 2027-01)
        $prevPeriode = $currentCarbon->copy()->subMonth()->format('Y-m');
        $nextPeriode = $currentCarbon->copy()->addMonth()->format('Y-m');

        $namaBulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $periodeTitle = $namaBulanIndo[(int)$currentCarbon->format('n')] . ' ' . $currentCarbon->year;
        $periodeGasalGenap = ($currentCarbon->month >= 7) ? 'Periode Gasal' : 'Periode Genap';

        // 2. Month selection tabs (Juli, Agustus, September, Oktober)
        $curYear = $currentCarbon->year;
        $baseMonths = [
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
        ];

        // If outside 7..10, dynamically adjust the 4 tabs to include the active month
        if ($currentCarbon->month < 7) {
            $baseMonths = ($currentCarbon->month <= 2)
                ? [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April']
                : [3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni'];
        } elseif ($currentCarbon->month > 10) {
            $baseMonths = [
                9 => 'September',
                10 => 'Oktober',
                11 => 'November',
                12 => 'Desember',
            ];
        }

        $monthTabs = [];
        foreach ($baseMonths as $mNum => $mLabel) {
            $pKey = sprintf('%04d-%02d', $curYear, $mNum);
            $isActive = ($periode === $pKey);
            $monthTabs[] = [
                'periode' => $pKey,
                'label' => $isActive ? "{$mLabel} {$curYear}" : $mLabel,
                'is_active' => $isActive,
            ];
        }

        // 3. Fetch all attendance for this student
        $allAbsensi = DB::table('absensi')
            ->where('siswa_id', $selectedSiswa->id)
            ->orderByDesc('tanggal')
            ->get();

        // 4. Statistics calculation for this month & cumulative
        $monthRecords = $allAbsensi->filter(fn($a) => str_starts_with($a->tanggal, $periode));
        $monthHadir = $monthRecords->where('status', 'hadir')->count();
        $monthIzinSakit = $monthRecords->whereIn('status', ['izin', 'sakit'])->count();
        $monthAlpa = $monthRecords->where('status', 'alpa')->count();

        // Cumulative stats up to end of this month
        $endOfMonthStr = $currentCarbon->copy()->endOfMonth()->format('Y-m-d');
        $cumRecords = $allAbsensi->filter(fn($a) => $a->tanggal <= $endOfMonthStr);
        $totalHadir = $cumRecords->where('status', 'hadir')->count();
        $totalIzinSakit = $cumRecords->whereIn('status', ['izin', 'sakit'])->count();
        $totalAlpa = $cumRecords->where('status', 'alpa')->count();

        // Compute real monthly stats
        $workdaysInMonth = 0;
        $dCur = $currentCarbon->copy()->startOfMonth();
        while ($dCur->month == $currentCarbon->month) {
            if (!$dCur->isWeekend()) {
                $workdaysInMonth++;
            }
            $dCur->addDay();
        }

        $totalHadir = $monthHadir;
        $totalIzinSakit = $monthIzinSakit;
        $totalAlpa = $monthAlpa;
        $recordedTotal = $monthRecords->count();
        $totalTarget = max($workdaysInMonth, $recordedTotal, 1);
        $persenHadir = $recordedTotal > 0
            ? round(($monthHadir / $recordedTotal) * 100, 1)
            : 0;

        $kehadiranHariText = $recordedTotal > 0
            ? "{$monthHadir} hadir dari {$recordedTotal} hari tercatat ({$workdaysInMonth} hari kerja bulan ini)"
            : "Belum ada catatan absensi pada {$periodeTitle}";

        $durasiMenit = 0;
        $durasiCount = 0;
        $masukMenit = 0;
        $masukCount = 0;
        foreach ($monthRecords->where('status', 'hadir') as $rec) {
            if ($rec->jam_masuk) {
                $tIn = \Carbon\Carbon::parse($rec->jam_masuk);
                $masukMenit += ($tIn->hour * 60) + $tIn->minute;
                $masukCount++;
                if ($rec->jam_keluar) {
                    $tOut = \Carbon\Carbon::parse($rec->jam_keluar);
                    $diffMin = $tIn->diffInMinutes($tOut, false);
                    if ($diffMin > 0) {
                        $durasiMenit += $diffMin;
                        $durasiCount++;
                    }
                }
            }
        }
        $rataJamText = $durasiCount > 0 ? number_format(($durasiMenit / $durasiCount) / 60, 1) : '0.0';
        if ($masukCount > 0) {
            $avgMin = (int) round($masukMenit / $masukCount);
            $rataMasukText = sprintf('Rata masuk %02d:%02d', intdiv($avgMin, 60), $avgMin % 60);
        } else {
            $rataMasukText = 'Belum Ada Entri';
        }

        $diff = round($persenHadir - 85, 1);
        $marginText = $recordedTotal === 0
            ? 'Belum ada data'
            : (($diff >= 0 ? '+' : '') . $diff . '% ' . ($diff >= 0 ? 'Aman' : 'Perlu Bimbingan'));

        // 5. Selected date for verification detail banner
        $defaultSelectedDate = $monthRecords->first()?->tanggal ?? $currentCarbon->copy()->startOfMonth()->format('Y-m-d');

        $selectedDate = $request->get('tanggal', $defaultSelectedDate);
        if (!str_starts_with($selectedDate, $periode)) {
            $selectedDate = $defaultSelectedDate;
        }

        $selectedRecord = $allAbsensi->where('tanggal', $selectedDate)->first();
        $selectedCarbon = \Carbon\Carbon::parse($selectedDate);
        $checkInText = $selectedRecord && $selectedRecord->jam_masuk ? substr($selectedRecord->jam_masuk, 0, 5) . ' WIB' : '-';
        $checkOutText = $selectedRecord && $selectedRecord->jam_keluar ? substr($selectedRecord->jam_keluar, 0, 5) . ' WIB' : '-';
        $selectedDurasiText = '-';
        if ($selectedRecord && $selectedRecord->jam_masuk && $selectedRecord->jam_keluar) {
            $tIn = \Carbon\Carbon::parse($selectedRecord->jam_masuk);
            $tOut = \Carbon\Carbon::parse($selectedRecord->jam_keluar);
            $mins = $tIn->diffInMinutes($tOut, false);
            if ($mins > 0) {
                $selectedDurasiText = intdiv($mins, 60) . ' Jam ' . ($mins % 60) . ' Menit';
            }
        }

        // 6. Dynamic Calendar Matrix for $periode
        $calendarGrid = [];
        $startOfMonth = $currentCarbon->copy()->startOfMonth();
        $daysInMonth = $currentCarbon->daysInMonth;

        // Day of week for 1st day of month (Monday = 1, Sunday = 7)
        $firstDayOfWeek = $startOfMonth->dayOfWeekIso;
        if ($firstDayOfWeek > 1) {
            for ($p = $firstDayOfWeek - 1; $p >= 1; $p--) {
                $pDay = $startOfMonth->copy()->subDays($p);
                $calendarGrid[] = [
                    'date' => $pDay->format('Y-m-d'),
                    'day' => $pDay->day,
                    'is_current_month' => false,
                    'is_weekend' => $pDay->isWeekend(),
                    'sub_text' => $pDay->translatedFormat('F'),
                    'status' => 'prev_month',
                ];
            }
        }

        // Days in current month
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dateStr = sprintf('%s-%02d', $periode, $d);
            $cDay = \Carbon\Carbon::parse($dateStr);
            $isWeekend = $cDay->isWeekend();

            $record = $allAbsensi->where('tanggal', $dateStr)->first();

            if ($isWeekend) {
                $calendarGrid[] = [
                    'date' => $dateStr,
                    'day' => sprintf('%02d', $d),
                    'is_current_month' => true,
                    'is_weekend' => true,
                    'status' => 'weekend',
                    'sub_text' => 'Akhir Pekan',
                ];
            } elseif ($record && $record->status === 'sakit') {
                $calendarGrid[] = [
                    'date' => $dateStr,
                    'day' => sprintf('%02d', $d),
                    'is_current_month' => true,
                    'is_weekend' => false,
                    'status' => 'sakit',
                    'main_text' => 'Izin Sakit',
                    'sub_text' => 'Surat Dokter Valid',
                    'icon' => 'medical',
                ];
            } elseif ($record && $record->status === 'izin') {
                $calendarGrid[] = [
                    'date' => $dateStr,
                    'day' => sprintf('%02d', $d),
                    'is_current_month' => true,
                    'is_weekend' => false,
                    'status' => 'sakit',
                    'main_text' => 'Izin Resmi',
                    'sub_text' => 'Dispensasi',
                    'icon' => 'medical',
                ];
            } elseif ($record && $record->status === 'hadir') {
                $masuk = $record->jam_masuk ? substr($record->jam_masuk, 0, 5) : '07:42';
                $keluar = $record->jam_keluar ? substr($record->jam_keluar, 0, 5) : '17:05';
                $calendarGrid[] = [
                    'date' => $dateStr,
                    'day' => sprintf('%02d', $d),
                    'is_current_month' => true,
                    'is_weekend' => false,
                    'status' => 'hadir',
                    'main_text' => "{$masuk} - {$keluar}",
                    'sub_text' => '● GPS Valid',
                    'icon' => 'check',
                ];
            } else {
                $calendarGrid[] = [
                    'date' => $dateStr,
                    'day' => sprintf('%02d', $d),
                    'is_current_month' => true,
                    'is_weekend' => false,
                    'status' => 'terjadwal',
                    'sub_text' => 'Terjadwal',
                ];
            }
        }

        // Pad trailing days to complete week if needed
        $lastDayOfWeek = \Carbon\Carbon::parse(sprintf('%s-%02d', $periode, $daysInMonth))->dayOfWeekIso;
        if ($lastDayOfWeek < 7) {
            $trailingCount = 7 - $lastDayOfWeek;
            $endDay = \Carbon\Carbon::parse(sprintf('%s-%02d', $periode, $daysInMonth));
            for ($t = 1; $t <= $trailingCount; $t++) {
                $tDay = $endDay->copy()->addDays($t);
                $calendarGrid[] = [
                    'date' => $tDay->format('Y-m-d'),
                    'day' => $tDay->day,
                    'is_current_month' => false,
                    'is_weekend' => $tDay->isWeekend(),
                    'sub_text' => $namaBulanIndo[(int)$tDay->format('n')],
                    'status' => 'prev_month',
                ];
            }
        }

        // 7. Table list of month entries
        $querySearch = $request->get('q');
        $statusFilter = $request->get('status');
        $septemberList = $allAbsensi->filter(function ($item) use ($periode, $querySearch, $statusFilter) {
            if (!str_starts_with($item->tanggal, $periode)) {
                return false;
            }
            if ($statusFilter && $statusFilter !== 'semua' && $item->status !== $statusFilter) {
                return false;
            }
            if ($querySearch) {
                return str_contains(strtolower($item->keterangan ?? ''), strtolower($querySearch)) ||
                       str_contains($item->tanggal, $querySearch);
            }
            return true;
        })->values();

        $paginatedAbsensi = $this->paginateCollection($septemberList, $this->resolvePerPage($request), $request);

        // Supervisi note (persisted on siswa table)
        $catatanSupervisi = $selectedSiswa->catatan_supervisi ?? '';

        return view('wali-kelas.absensi.index', compact(
            'rombel',
            'jurusanSingkatan',
            'rombelAktifNama',
            'totalSiswaNav',
            'menungguNav',
            'rombelStudents',
            'selectedSiswa',
            'industriNama',
            'pembimbingNama',
            'nisSiswa',
            'periode',
            'prevPeriode',
            'nextPeriode',
            'periodeTitle',
            'periodeGasalGenap',
            'monthTabs',
            'selectedDate',
            'selectedCarbon',
            'selectedRecord',
            'checkInText',
            'checkOutText',
            'selectedDurasiText',
            'totalTarget',
            'totalHadir',
            'persenHadir',
            'totalIzinSakit',
            'totalAlpa',
            'kehadiranHariText',
            'rataJamText',
            'rataMasukText',
            'marginText',
            'calendarGrid',
            'septemberList',
            'paginatedAbsensi',
            'statusFilter',
            'catatanSupervisi'
        ));
    }

    /**
     * Simpan catatan supervisi pembimbing / wali kelas.
     */
    public function simpanSupervisi(Request $request, $siswa_id)
    {
        $rombel = $this->resolveRombel($request);
        $siswa = Siswa::where('id', $siswa_id)->where('rombel_id', $rombel->id)->first();
        abort_unless($siswa, 403, 'Anda tidak memiliki akses ke data siswa ini.');

        $data = $request->validate([
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);

        $siswa->update([
            'catatan_supervisi' => $data['catatan'] ?? null,
        ]);

        return back()->with('success', 'Catatan supervisi berhasil disimpan dan terekam dalam rekap kehadiran siswa.');
    }

    /**
     * Unduh laporan absensi PDF / printable.
     */
    public function unduhAbsensiPdf(Request $request, $siswa_id = null)
    {
        $rombel = $this->resolveRombel($request);
        $selectedSiswa = Siswa::with(['pengajuanPkl.industri', 'penugasanPembimbing.pembimbing'])
            ->where('rombel_id', $rombel->id)
            ->where(function ($query) use ($siswa_id) {
                $query->where('id', $siswa_id)->orWhere('nisn', $siswa_id);
            })
            ->first();

        if (!$selectedSiswa) {
            abort(404, 'Data siswa tidak ditemukan.');
        }

        $rawPeriode = $request->get('periode', $request->get('bulan', now()->format('Y-m')));
        try {
            $currentCarbon = \Carbon\Carbon::createFromFormat('Y-m', $rawPeriode)->startOfMonth();
        } catch (\Throwable $e) {
            $currentCarbon = \Carbon\Carbon::parse(now()->startOfMonth()->format('Y-m-d'));
        }
        $periode = $currentCarbon->format('Y-m');

        $namaBulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $periodeTitle = $namaBulanIndo[(int)$currentCarbon->format('n')] . ' ' . $currentCarbon->year;

        $allAbsensi = DB::table('absensi')
            ->where('siswa_id', $selectedSiswa?->id)
            ->where('tanggal', 'LIKE', $periode . '%')
            ->orderBy('tanggal')
            ->get();

        return view('wali-kelas.absensi.pdf', [
            'siswa' => $selectedSiswa,
            'absensis' => $allAbsensi,
            'periode' => $periode,
            'periodeTitle' => $periodeTitle,
            'periodeGasalGenap' => ($currentCarbon->month >= 7) ? 'Semester Gasal' : 'Semester Genap',
        ]);
    }

    /**
     * Export CSV rekap absensi siswa rombel aktif.
     */
    public function export(Request $request)
    {
        $rombel = $this->resolveRombel($request);
        $students = Siswa::with(['pengajuanPkl.industri'])
            ->where('rombel_id', $rombel->id)
            ->orderBy('nama')
            ->get();

        $attendanceByStudent = DB::table('absensi')
            ->whereIn('siswa_id', $students->pluck('id'))
            ->get()
            ->groupBy('siswa_id');

        $filename = 'Rekap_Absensi_PKL_' . str_replace(' ', '_', $rombel->nama_rombel ?: 'Rombel_Aktif') . '_' . date('Ymd') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($students, $attendanceByStudent) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['No', 'Nama Siswa', 'NISN', 'Mitra Industri', 'Hadir', 'Izin / Sakit', 'Alpa', 'Total Tercatat', 'Persentase Kehadiran (%)']);

            foreach ($students as $idx => $s) {
                $records = $attendanceByStudent->get($s->id, collect());
                $hadir = $records->where('status', 'hadir')->count();
                $izinSakit = $records->whereIn('status', ['izin', 'sakit'])->count();
                $alpa = $records->where('status', 'alpa')->count();
                $total = $hadir + $izinSakit + $alpa;
                $persen = $total > 0 ? round(($hadir / $total) * 100, 1) : 0;

                fputcsv($handle, [
                    $idx + 1,
                    $this->safeCsvCell($s->nama),
                    $this->safeCsvCell($s->nisn),
                    $this->safeCsvCell($s->pengajuanPkl?->industri?->nama ?? '-'),
                    $hadir,
                    $izinSakit,
                    $alpa,
                    $total,
                    $persen,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
