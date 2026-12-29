<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Siswa;
use App\Support\ExcelExporter;
use App\Support\PublicIdentifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    private function guru(Request $request)
    {
        return $request->user()?->guru ?? abort(403, 'Akun pembimbing belum terhubung ke data guru.');
    }

    private function assignedStudent(int $studentId, int $guruId): Siswa
    {
        return Siswa::whereKey($studentId)
            ->whereHas('penugasanPembimbing', fn ($query) => $query->where('pembimbing_guru_id', $guruId))
            ->firstOrFail();
    }

    private function studentsFor(int $guruId)
    {
        return Siswa::with(['rombel', 'jurusan', 'pengajuanPkl.industri', 'penugasanPembimbing.pembimbing'])
            ->whereHas('penugasanPembimbing', fn ($query) => $query->where('pembimbing_guru_id', $guruId))
            ->withMax('pengajuanPkl', 'updated_at')
            ->orderByDesc('pengajuan_pkl_max_updated_at')
            ->orderByDesc('id');
    }

    private function applyStudentFilters($query, Request $request): void
    {
        if ($search = trim((string) $request->get('search'))) {
            $query->where(fn ($q) => $q->where('nama', 'like', "%{$search}%")
                ->orWhere('nisn', 'like', "%{$search}%")
                ->orWhere('nis', 'like', "%{$search}%")
                ->orWhereHas('rombel', fn ($r) => $r->where('nama_kode', 'like', "%{$search}%")
                    ->orWhere('nama_rombel', 'like', "%{$search}%"))
                ->orWhereHas('pengajuanPkl.industri', fn ($i) => $i->where('nama', 'like', "%{$search}%")
                    ->orWhere('bidang_usaha', 'like', "%{$search}%")));
        }

        if ($rombelId = $request->integer('rombel_id')) {
            $query->where('rombel_id', $rombelId);
        }

        $statusFilter = $request->get('status');
        if ($statusFilter === 'selesai') {
            $today = now()->toDateString();
            $query->where(fn ($q) => $q->where('status_pkl', 'Selesai')
                ->orWhereHas('pengajuanPkl', fn ($p) => $p->whereNotNull('tanggal_selesai')->where('tanggal_selesai', '<', $today)));
        } elseif ($statusFilter === 'aktif') {
            $today = now()->toDateString();
            $query->where(function ($q) use ($today) {
                $q->whereNull('status_pkl')->orWhere('status_pkl', '!=', 'Selesai');
            })->whereDoesntHave('pengajuanPkl', fn ($p) => $p->whereNotNull('tanggal_selesai')->where('tanggal_selesai', '<', $today));
        }

        $sort = $request->get('sort');
        if ($sort === 'nama_asc') {
            $query->reorder()->orderBy('nama');
        } elseif ($sort === 'nama_desc') {
            $query->reorder()->orderByDesc('nama');
        }
    }

    private function attendanceSummaryFor(array $studentIds): array
    {
        if (empty($studentIds)) {
            return [];
        }

        return DB::table('absensi')
            ->whereIn('siswa_id', $studentIds)
            ->selectRaw("siswa_id, COUNT(*) as total, SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir")
            ->groupBy('siswa_id')
            ->get()
            ->mapWithKeys(function ($row) {
                $total = (int) $row->total;
                $hadir = (int) $row->hadir;
                $pct = $total > 0 ? (int) round(($hadir / $total) * 100) : 0;

                return [(int) $row->siswa_id => ['total' => $total, 'hadir' => $hadir, 'pct' => $pct]];
            })
            ->all();
    }

    public function index(Request $request)
    {
        $guru = $this->guru($request);
        $baseQuery = $this->studentsFor($guru->id);
        $totalStudents = (clone $baseQuery)->count();
        $rombels = (clone $baseQuery)
            ->get()
            ->pluck('rombel')
            ->filter()
            ->unique('id')
            ->sortBy(fn ($rombel) => $rombel->nama_kode ?? $rombel->nama_rombel ?? '')
            ->values();

        $query = clone $baseQuery;
        $this->applyStudentFilters($query, $request);

        $perPage = $this->resolvePerPage($request);

        $students = $query->paginate($perPage)->withQueryString();
        $attendanceStats = $this->attendanceSummaryFor($students->pluck('id')->all());
        $selected = $students->firstWhere('nisn', '0068192341') ?? $students->first();

        return view('pembimbing.daftar-murid.index', compact('students', 'selected', 'totalStudents', 'perPage', 'rombels', 'attendanceStats'));
    }

    public function exportRekap(Request $request)
    {
        $guru = $this->guru($request);
        $query = $this->studentsFor($guru->id);
        $this->applyStudentFilters($query, $request);

        $students = $query->get();
        $attendanceStats = $this->attendanceSummaryFor($students->pluck('id')->all());

        $columns = [
            ['label' => 'Nama Siswa', 'width' => 28],
            ['label' => 'NISN', 'width' => 16],
            ['label' => 'Kelas', 'width' => 16],
            ['label' => 'Industri', 'width' => 30],
            ['label' => 'Bidang', 'width' => 24],
            ['label' => 'Kehadiran (%)', 'width' => 16, 'align' => 'Center'],
            ['label' => 'Status', 'width' => 16, 'align' => 'Center'],
        ];

        $rows = $students->map(function ($student) use ($attendanceStats) {
            $stat = $attendanceStats[$student->id] ?? ['total' => 0, 'hadir' => 0, 'pct' => 0];
            $isFinished = ($student->status_pkl === 'Selesai')
                || ($student->pengajuanPkl?->tanggal_selesai && $student->pengajuanPkl->tanggal_selesai->isPast());

            return [
                $student->nama,
                $student->nisn ?? '-',
                $student->rombel?->nama_kode ?? $student->rombel?->nama_rombel ?? '-',
                $student->pengajuanPkl?->industri?->nama ?? '-',
                $student->pengajuanPkl?->industri?->bidang_usaha ?? '-',
                $stat['total'] > 0 ? "{$stat['pct']}% ({$stat['hadir']}/{$stat['total']} hari)" : '-',
                $isFinished ? 'Selesai PKL' : 'Aktif Magang',
            ];
        });

        return ExcelExporter::download(
            'rekap-murid-pembimbing.xls',
            'Daftar Murid Bimbingan',
            $columns,
            $rows,
            ['title' => 'Rekap Daftar Murid Bimbingan PKL', 'subtitle' => 'Pembimbing: ' . ($guru->nama ?? '-')]
        );
    }

    private function journalSummaryFor(array $studentIds): array
    {
        if (empty($studentIds)) {
            return [];
        }

        return DB::table('jurnal')
            ->whereIn('siswa_id', $studentIds)
            ->selectRaw("siswa_id, COUNT(*) as total, SUM(CASE WHEN status = 'diajukan' THEN 1 ELSE 0 END) as pending, SUM(CASE WHEN status = 'disetujui' THEN 1 ELSE 0 END) as disetujui, SUM(CASE WHEN status = 'ditolak' THEN 1 ELSE 0 END) as ditolak")
            ->groupBy('siswa_id')
            ->get()
            ->mapWithKeys(fn ($row) => [
                (int) $row->siswa_id => [
                    'total' => (int) $row->total,
                    'pending' => (int) $row->pending,
                    'disetujui' => (int) $row->disetujui,
                    'ditolak' => (int) $row->ditolak,
                ],
            ])
            ->all();
    }

    public function jurnal(Request $request)
    {
        $guru = $this->guru($request);
        $students = $this->studentsFor($guru->id)->get();

        if (!$request->filled('siswa_id')) {
            $baseQuery = $this->studentsFor($guru->id);
            $totalStudents = (clone $baseQuery)->count();
            $allIds = $students->pluck('id')->all();
            $totalPendingJournals = empty($allIds)
                ? 0
                : DB::table('jurnal')->whereIn('siswa_id', $allIds)->where('status', 'diajukan')->count();
            $rombels = $students->pluck('rombel')->filter()->unique('id')
                ->sortBy(fn ($rombel) => $rombel->nama_kode ?? $rombel->nama_rombel ?? '')
                ->values();

            $query = clone $baseQuery;
            $this->applyStudentFilters($query, $request);

            $statusJurnal = $request->get('status_jurnal');
            if ($statusJurnal === 'perlu_tinjau') {
                $query->whereIn('id', DB::table('jurnal')->where('status', 'diajukan')->select('siswa_id'));
            } elseif ($statusJurnal === 'sudah_ditinjau') {
                $query->whereIn('id', DB::table('jurnal')->select('siswa_id'))
                    ->whereNotIn('id', DB::table('jurnal')->where('status', 'diajukan')->select('siswa_id'));
            }

            $studentDirectory = $query->paginate($this->resolvePerPage($request))->withQueryString();
            $journalStats = $this->journalSummaryFor($studentDirectory->pluck('id')->all());
            $attendanceStats = $this->attendanceSummaryFor($studentDirectory->pluck('id')->all());
            $student = null;
            $items = collect();
            $active = null;
            $activeAbsensi = null;

            return view('pembimbing.jurnal.index', compact(
                'students',
                'student',
                'studentDirectory',
                'rombels',
                'journalStats',
                'attendanceStats',
                'totalStudents',
                'totalPendingJournals',
                'items',
                'active',
                'guru',
                'activeAbsensi'
            ));
        }

        $student = $students->firstWhere('id', $request->integer('siswa_id'));
        abort_unless($student, 404);

        $items = DB::table('jurnal')
            ->leftJoin('guru', 'guru.id', '=', 'jurnal.guru_id')
            ->where('jurnal.siswa_id', $student->id)
            ->select('jurnal.*', 'guru.nama as reviewer_nama')
            ->orderByDesc('jurnal.tanggal')
            ->orderByDesc('jurnal.id')
            ->get()
            ->map(function ($item) {
                $item->catatan_pembimbing = $item->catatan_pembimbing ?? $item->solusi ?? null;
                $item->ditinjau_pada = $item->ditinjau_pada ?? null;

                return $item;
            });
        $active = $items->firstWhere('id', (int) $request->get('jurnal_id'))
            ?? $items->firstWhere('tanggal', $request->get('tanggal'))
            ?? $items->first();
        $attendanceStats = $this->attendanceSummaryFor([$student->id])[$student->id] ?? ['total' => 0, 'hadir' => 0, 'pct' => 0];
        $activeAbsensi = $active
            ? DB::table('absensi')->where('siswa_id', $student->id)->where('tanggal', $active->tanggal)->first()
            : null;

        return view('pembimbing.jurnal.index', compact('students', 'student', 'items', 'active', 'guru', 'attendanceStats', 'activeAbsensi'));
    }

    public function absensi(Request $request)
    {
        $guru = $this->guru($request);
        $students = $this->studentsFor($guru->id)->get();

        if (!$request->filled('siswa_id')) {
            $search = trim((string) $request->get('search'));
            $filteredStudents = $students->filter(function ($student) use ($search) {
                if ($search === '') {
                    return true;
                }
                $needle = mb_strtolower($search);
                $kelas = mb_strtolower($student->rombel?->nama_kode ?? $student->rombel?->nama_rombel ?? '');
                $industri = mb_strtolower($student->pengajuanPkl?->industri?->nama ?? '');

                return str_contains(mb_strtolower($student->nama), $needle)
                    || str_contains(mb_strtolower((string) $student->nisn), $needle)
                    || str_contains(mb_strtolower((string) $student->nis), $needle)
                    || str_contains($kelas, $needle)
                    || str_contains($industri, $needle);
            })->values();

            $attendanceByStudent = $filteredStudents->isEmpty()
                ? collect()
                : DB::table('absensi')
                    ->whereIn('siswa_id', $filteredStudents->pluck('id'))
                    ->get()
                    ->groupBy('siswa_id');

            $attendanceRows = $filteredStudents->map(function ($student) use ($attendanceByStudent) {
                $records = $attendanceByStudent->get($student->id, collect());
                $hadir = $records->where('status', 'hadir')->count();
                $izinSakit = $records->whereIn('status', ['izin', 'sakit'])->count();
                $alpa = $records->where('status', 'alpa')->count();
                $total = $records->count();
                $percent = $total > 0 ? round(($hadir / $total) * 100, 1) : 0;

                return [
                    'id' => $student->id,
                    'nama' => $student->nama,
                    'nisn' => $student->nisn ?? '-',
                    'initials' => $student->initials,
                    'kelas' => $student->rombel?->nama_kode ?? $student->rombel?->nama_rombel ?? '-',
                    'industri' => $student->pengajuanPkl?->industri?->nama ?? 'Belum ada penempatan',
                    'bidang' => $student->pengajuanPkl?->industri?->bidang_usaha ?? 'Praktik Kerja Lapangan',
                    'hadir' => $hadir,
                    'izin_sakit' => $izinSakit,
                    'alpa' => $alpa,
                    'total' => $total,
                    'persen' => $percent,
                ];
            })->values();

            $sort = $request->get('sort');
            if ($sort === 'nama_asc') {
                $attendanceRows = $attendanceRows->sortBy(fn ($row) => mb_strtolower($row['nama']))->values();
            } elseif ($sort === 'nama_desc') {
                $attendanceRows = $attendanceRows->sortByDesc(fn ($row) => mb_strtolower($row['nama']))->values();
            }

            $paginatedRows = $this->paginateCollection($attendanceRows, $this->resolvePerPage($request), $request);
            $averageAttendance = $attendanceRows->where('total', '>', 0)->count() > 0
                ? round($attendanceRows->where('total', '>', 0)->avg('persen'), 1)
                : 0;

            return view('pembimbing.absensi-murid.overview', compact('paginatedRows', 'averageAttendance'));
        }

        $student = $students->firstWhere('id', $request->integer('siswa_id'));
        abort_unless($student, 404);

        $allAbsensi = DB::table('absensi')
            ->where('siswa_id', $student->id)
            ->orderByDesc('tanggal')
            ->get()
            ->map(function ($item) {
                $item->status_verifikasi = $item->status_verifikasi ?? 'menunggu';
                $item->verifikasi_catatan = $item->verifikasi_catatan ?? null;

                return $item;
            });

        $defaultPeriode = $allAbsensi->first()?->tanggal
            ? substr($allAbsensi->first()->tanggal, 0, 7)
            : now()->format('Y-m');
        $rawPeriode = $request->get('periode', $defaultPeriode);
        try {
            $currentCarbon = \Carbon\Carbon::createFromFormat('Y-m', $rawPeriode)->startOfMonth();
        } catch (\Throwable $e) {
            $currentCarbon = now()->startOfMonth();
        }
        $periode = $currentCarbon->format('Y-m');
        $prevPeriode = $currentCarbon->copy()->subMonth()->format('Y-m');
        $nextPeriode = $currentCarbon->copy()->addMonth()->format('Y-m');

        $namaBulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $periodeTitle = $namaBulanIndo[(int) $currentCarbon->format('n')] . ' ' . $currentCarbon->year;
        $periodeGasalGenap = ($currentCarbon->month >= 7) ? 'Periode Gasal' : 'Periode Genap';

        $curYear = $currentCarbon->year;
        $baseMonths = match (true) {
            $currentCarbon->month <= 4 => [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April'],
            $currentCarbon->month <= 8 => [5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus'],
            default => [9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'],
        };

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

        $monthRecords = $allAbsensi->filter(fn ($a) => str_starts_with($a->tanggal, $periode))->values();
        $totalHadir = $monthRecords->where('status', 'hadir')->count();
        $totalIzinSakit = $monthRecords->whereIn('status', ['izin', 'sakit'])->count();
        $totalAlpa = $monthRecords->where('status', 'alpa')->count();
        $totalRecorded = $monthRecords->count();

        $workdaysInMonth = 0;
        $dCur = $currentCarbon->copy()->startOfMonth();
        while ($dCur->month === $currentCarbon->month) {
            if (!$dCur->isWeekend()) {
                $workdaysInMonth++;
            }
            $dCur->addDay();
        }
        $totalTarget = $totalRecorded > 0 ? $totalRecorded : max($workdaysInMonth, 20);
        $persenHadir = $totalRecorded > 0 ? round(($totalHadir / $totalRecorded) * 100, 1) : 0;
        $kehadiranHariText = $totalRecorded > 0
            ? "{$totalHadir} dari {$totalRecorded} Hari Tercatat"
            : 'Belum ada entri absensi bulan ini';
        $diff = round($persenHadir - 85, 1);
        $marginText = $totalRecorded > 0
            ? (($diff >= 0 ? '+' : '') . $diff . '% ' . ($diff >= 0 ? 'Aman' : 'Perlu Bimbingan'))
            : 'Belum Ada Data';

        $durations = $monthRecords->filter(fn ($r) => $r->jam_masuk && $r->jam_keluar)->map(function ($r) {
            return \Carbon\Carbon::parse($r->jam_masuk)->diffInMinutes(\Carbon\Carbon::parse($r->jam_keluar));
        });
        $rataJamText = $durations->isNotEmpty() ? number_format($durations->avg() / 60, 1) : '0.0';
        $checkInMinutes = $monthRecords->filter(fn ($r) => $r->jam_masuk)->map(function ($r) {
            [$h, $m] = array_pad(explode(':', $r->jam_masuk), 2, 0);

            return ((int) $h * 60) + (int) $m;
        });
        if ($checkInMinutes->isNotEmpty()) {
            $avgMin = (int) round($checkInMinutes->avg());
            $rataMasukText = sprintf('Rata masuk %02d:%02d', intdiv($avgMin, 60), $avgMin % 60);
        } else {
            $rataMasukText = 'Belum Ada Entri';
        }

        $defaultSelectedDate = $monthRecords->first()?->tanggal ?? $currentCarbon->copy()->startOfMonth()->format('Y-m-d');
        $selectedDate = $request->get('tanggal', $defaultSelectedDate);
        if (!str_starts_with($selectedDate, $periode)) {
            $selectedDate = $defaultSelectedDate;
        }
        $selectedRecord = $allAbsensi->firstWhere('tanggal', $selectedDate);
        $selectedCarbon = \Carbon\Carbon::parse($selectedDate)->locale('id');
        $checkInText = $selectedRecord && $selectedRecord->jam_masuk ? substr($selectedRecord->jam_masuk, 0, 5) . ' WIB' : '-';
        $checkOutText = $selectedRecord && $selectedRecord->jam_keluar ? substr($selectedRecord->jam_keluar, 0, 5) . ' WIB' : '-';

        $calendarGrid = [];
        $startOfMonth = $currentCarbon->copy()->startOfMonth();
        $daysInMonth = $currentCarbon->daysInMonth;
        $firstDayOfWeek = $startOfMonth->dayOfWeekIso;
        if ($firstDayOfWeek > 1) {
            for ($p = $firstDayOfWeek - 1; $p >= 1; $p--) {
                $pDay = $startOfMonth->copy()->subDays($p);
                $calendarGrid[] = [
                    'date' => $pDay->format('Y-m-d'),
                    'day' => $pDay->day,
                    'sub_text' => $namaBulanIndo[(int) $pDay->format('n')],
                    'status' => 'prev_month',
                ];
            }
        }

        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dateStr = sprintf('%s-%02d', $periode, $d);
            $cDay = \Carbon\Carbon::parse($dateStr);
            $record = $allAbsensi->firstWhere('tanggal', $dateStr);

            if ($cDay->isWeekend() && !$record) {
                $calendarGrid[] = [
                    'date' => $dateStr,
                    'day' => sprintf('%02d', $d),
                    'status' => 'weekend',
                    'sub_text' => 'Akhir Pekan',
                ];
            } elseif ($record && $record->status === 'sakit') {
                $calendarGrid[] = [
                    'date' => $dateStr,
                    'day' => sprintf('%02d', $d),
                    'status' => 'sakit',
                    'main_text' => 'Izin Sakit',
                    'sub_text' => ucfirst($record->status_verifikasi),
                ];
            } elseif ($record && $record->status === 'izin') {
                $calendarGrid[] = [
                    'date' => $dateStr,
                    'day' => sprintf('%02d', $d),
                    'status' => 'sakit',
                    'main_text' => 'Izin Resmi',
                    'sub_text' => ucfirst($record->status_verifikasi),
                ];
            } elseif ($record && $record->status === 'alpa') {
                $calendarGrid[] = [
                    'date' => $dateStr,
                    'day' => sprintf('%02d', $d),
                    'status' => 'alpa',
                    'main_text' => 'Alpa',
                    'sub_text' => 'Tanpa Keterangan',
                ];
            } elseif ($record && $record->status === 'hadir') {
                $masuk = $record->jam_masuk ? substr($record->jam_masuk, 0, 5) : '-';
                $keluar = $record->jam_keluar ? substr($record->jam_keluar, 0, 5) : '-';
                $calendarGrid[] = [
                    'date' => $dateStr,
                    'day' => sprintf('%02d', $d),
                    'status' => 'hadir',
                    'main_text' => $keluar !== '-' ? "{$masuk} - {$keluar}" : "{$masuk} WIB",
                    'sub_text' => ucfirst($record->status_verifikasi),
                ];
            } else {
                $calendarGrid[] = [
                    'date' => $dateStr,
                    'day' => sprintf('%02d', $d),
                    'status' => 'terjadwal',
                    'sub_text' => 'Terjadwal',
                ];
            }
        }

        $lastDayOfWeek = \Carbon\Carbon::parse(sprintf('%s-%02d', $periode, $daysInMonth))->dayOfWeekIso;
        if ($lastDayOfWeek < 7) {
            $endDay = \Carbon\Carbon::parse(sprintf('%s-%02d', $periode, $daysInMonth));
            for ($t = 1; $t <= (7 - $lastDayOfWeek); $t++) {
                $tDay = $endDay->copy()->addDays($t);
                $calendarGrid[] = [
                    'date' => $tDay->format('Y-m-d'),
                    'day' => $tDay->day,
                    'sub_text' => $namaBulanIndo[(int) $tDay->format('n')],
                    'status' => 'prev_month',
                ];
            }
        }

        $querySearch = trim((string) $request->get('q'));
        $statusFilter = $request->get('status');
        $filteredRecords = $monthRecords->filter(function ($item) use ($querySearch, $statusFilter) {
            if ($statusFilter && $item->status !== $statusFilter) {
                return false;
            }
            if ($querySearch !== '') {
                return str_contains(mb_strtolower($item->keterangan ?? ''), mb_strtolower($querySearch))
                    || str_contains($item->tanggal, $querySearch);
            }

            return true;
        })->values();

        $perPage = $this->resolvePerPage($request);
        $items = $this->paginateCollection($filteredRecords, $perPage, $request);

        return view('pembimbing.absensi-murid.index', compact(
            'students',
            'student',
            'items',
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
            'totalTarget',
            'totalHadir',
            'persenHadir',
            'totalIzinSakit',
            'totalAlpa',
            'kehadiranHariText',
            'rataJamText',
            'rataMasukText',
            'marginText',
            'calendarGrid'
        ));
    }

    public function nilai(Request $request)
    {
        $guru = $this->guru($request);
        $students = $this->studentsFor($guru->id)->get();

        if (!$request->filled('siswa_id')) {
            $baseQuery = $this->studentsFor($guru->id);
            $allIds = $students->pluck('id')->all();
            $penilaianAll = empty($allIds)
                ? collect()
                : DB::table('penilaian')->whereIn('siswa_id', $allIds)->get()->keyBy('siswa_id');

            $totalStudents = $students->count();
            $gradedRows = $penilaianAll->filter(fn ($row) => $row->nilai_akhir !== null);
            $totalGraded = $gradedRows->count();
            $totalUngraded = max(0, $totalStudents - $totalGraded);
            $averageScore = $gradedRows->isNotEmpty() ? round((float) $gradedRows->avg('nilai_akhir'), 1) : null;

            $rombels = $students->pluck('rombel')->filter()->unique('id')
                ->sortBy(fn ($rombel) => $rombel->nama_kode ?? $rombel->nama_rombel ?? '')
                ->values();

            $query = clone $baseQuery;
            $this->applyStudentFilters($query, $request);

            $statusNilai = $request->get('status_nilai');
            $gradedIds = $gradedRows->keys()->map(fn ($id) => (int) $id)->all();
            if ($statusNilai === 'sudah') {
                $query->whereIn('id', empty($gradedIds) ? [0] : $gradedIds);
            } elseif ($statusNilai === 'belum') {
                if (!empty($gradedIds)) {
                    $query->whereNotIn('id', $gradedIds);
                }
            }

            $perPage = $this->resolvePerPage($request);
            $studentDirectory = $query->paginate($perPage)->withQueryString();
            $dirIds = $studentDirectory->pluck('id')->all();
            $attendanceStats = $this->attendanceSummaryFor($dirIds);
            $penilaianMap = $penilaianAll->all();

            return view('pembimbing.beri-nilai.overview', compact(
                'studentDirectory',
                'totalStudents',
                'totalGraded',
                'totalUngraded',
                'averageScore',
                'rombels',
                'attendanceStats',
                'penilaianMap',
                'perPage'
            ));
        }

        $student = $students->firstWhere('id', (int) $request->get('siswa_id')) ?? $students->first();
        $nilai = $student ? DB::table('penilaian')->where('siswa_id', $student->id)->first() : null;
        if ($nilai) {
            $nilai->nilai_teknis = $nilai->nilai_teknis ?? $nilai->nilai_pembimbing ?? 0;
            $nilai->nilai_sikap = $nilai->nilai_sikap ?? $nilai->nilai_pembimbing ?? 0;
            $nilai->nilai_kedisiplinan = $nilai->nilai_kedisiplinan ?? null;
        }
        $attendance = $student ? DB::table('absensi')->where('siswa_id', $student->id)->get() : collect();
        $attendanceTotal = $attendance->count();
        $hadirCount = $attendance->where('status', 'hadir')->count();
        $kedisiplinan = $attendanceTotal ? round($hadirCount / $attendanceTotal * 100, 2) : 0;
        $jurnalTotalCount = $student ? DB::table('jurnal')->where('siswa_id', $student->id)->count() : 0;
        $jurnalApprovedCount = $student ? DB::table('jurnal')->where('siswa_id', $student->id)->where('status', 'disetujui')->count() : 0;

        return view('pembimbing.beri-nilai.index', compact(
            'students',
            'student',
            'nilai',
            'kedisiplinan',
            'attendanceTotal',
            'hadirCount',
            'jurnalTotalCount',
            'jurnalApprovedCount'
        ));
    }

    public function reviewJurnal(Request $request, string $id)
    {
        $data = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);
        $guru = $this->guru($request);
        $jurnal = PublicIdentifier::resolve((string) $id, fn ($column, $value) => DB::table('jurnal')->where($column, $value));
        $this->assignedStudent((int) $jurnal->siswa_id, $guru->id);

        $update = [
            'guru_id' => $guru->id,
            'status' => $data['status'],
        ];
        if (Schema::hasColumn('jurnal', 'catatan_pembimbing')) {
            $update['catatan_pembimbing'] = $data['catatan'] ?? null;
        } else {
            $update['solusi'] = $data['catatan'] ?? null;
        }
        if (Schema::hasColumn('jurnal', 'ditinjau_pada')) {
            $update['ditinjau_pada'] = now('UTC');
        }

        DB::table('jurnal')->where('id', $jurnal->id)->update($update);
        LogAktivitas::catat('Review Jurnal', 'Jurnal PKL', "Guru {$guru->nama} meninjau jurnal {$jurnal->uuid}", $request->user()?->id);

        return redirect()->route('pembimbing.jurnal.index', [
            'siswa_id' => $jurnal->siswa_id,
            'tanggal' => $jurnal->tanggal,
            'jurnal_id' => $jurnal->id,
        ])->with('success', 'Jurnal berhasil ditinjau.');
    }

    public function verifyAbsensi(Request $request, string $id)
    {
        $data = $request->validate([
            'status_verifikasi' => ['required', 'in:disetujui,ditolak'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);
        $guru = $this->guru($request);
        $absensi = PublicIdentifier::resolve((string) $id, fn ($column, $value) => DB::table('absensi')->where($column, $value));
        $this->assignedStudent((int) $absensi->siswa_id, $guru->id);

        if (!Schema::hasColumn('absensi', 'status_verifikasi')) {
            return back()->withErrors(['verifikasi' => 'Kolom verifikasi absensi belum dimigrasi pada database.']);
        }

        if (in_array($absensi->status_verifikasi ?? null, ['disetujui', 'ditolak'], true)) {
            return back()->with('success', 'Absensi sudah diverifikasi.');
        }

        DB::table('absensi')->where('id', $absensi->id)->update([
            'status_verifikasi' => $data['status_verifikasi'],
            'verifikasi_catatan' => $data['catatan'] ?? null,
            'diverifikasi_guru_id' => $guru->id,
            'diverifikasi_pada' => now(),
        ]);
        LogAktivitas::catat('Verifikasi Absensi', 'Absensi PKL', "Guru {$guru->nama} {$data['status_verifikasi']} absensi {$absensi->uuid}", $request->user()?->id);

        return back()->with('success', 'Absensi berhasil diverifikasi.');
    }

    public function simpanNilai(Request $request)
    {
        $data = $request->validate([
            'siswa_id' => ['required', 'integer', 'exists:siswa,id'],
            'teknis' => ['required', 'numeric', 'between:0,100'],
            'sikap' => ['required', 'numeric', 'between:0,100'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);
        $guru = $this->guru($request);
        $student = $this->assignedStudent((int) $data['siswa_id'], $guru->id);
        $pengajuan = $student->pengajuanPkl;
        abort_unless($pengajuan, 422, 'Siswa belum memiliki pengajuan PKL.');

        $attendance = DB::table('absensi')->where('siswa_id', $student->id)->get();
        $kedisiplinan = $attendance->count() ? round($attendance->where('status', 'hadir')->count() / $attendance->count() * 100, 2) : 0;
        $nilaiAkhir = round(($data['teknis'] * .4) + ($data['sikap'] * .3) + ($kedisiplinan * .3), 2);

        $values = [
            'guru_id' => $guru->id,
            'nilai_pembimbing' => $nilaiAkhir,
            'nilai_akhir' => $nilaiAkhir,
            'catatan' => $data['catatan'] ?? null,
            'dinilai_pada' => now(),
        ];
        if (Schema::hasColumn('penilaian', 'nilai_teknis')) {
            $values['nilai_teknis'] = $data['teknis'];
            $values['nilai_sikap'] = $data['sikap'];
            $values['nilai_kedisiplinan'] = $kedisiplinan;
        }

        DB::table('penilaian')->updateOrInsert(
            ['siswa_id' => $student->id, 'pengajuan_id' => $pengajuan->id],
            $values
        );

        return redirect()->route('pembimbing.nilai.index', ['siswa_id' => $student->id])
            ->with('success', 'Nilai berhasil disimpan.');
    }
}
