<?php

namespace App\Http\Controllers\Hubin;

use App\Http\Controllers\Controller;
use App\Models\Industri;
use App\Models\Jurusan;
use App\Models\LogAktivitas;
use App\Models\PengajuanPkl;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Support\ExcelExporter;
use App\Support\PublicIdentifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HubinController extends Controller
{
    private function pendingHubinCount(): int
    {
        return PengajuanPkl::where('status', 'menunggu_hubinmas')->count();
    }

    public function persetujuan(Request $request)
    {
        $activeTab = $request->get('tab', 'menunggu');
        $jurusans = Jurusan::where('status', 'aktif')->orderBy('nama')->get();

        $counts = [
            'menunggu' => PengajuanPkl::where('status', 'menunggu_hubinmas')->count(),
            'disetujui' => PengajuanPkl::where('status', 'disetujui')->count(),
            'ditolak' => PengajuanPkl::where('status', 'ditolak')->count(),
            'semua' => PengajuanPkl::count(),
        ];

        $query = PengajuanPkl::with(['siswa.rombel', 'siswa.jurusan', 'industri']);

        if ($activeTab === 'menunggu') {
            $query->where('status', 'menunggu_hubinmas');
        } elseif ($activeTab === 'disetujui') {
            $query->where('status', 'disetujui');
        } elseif ($activeTab === 'ditolak') {
            $query->where('status', 'ditolak');
        }

        if ($jurusanId = $request->integer('jurusan_id')) {
            $query->whereHas('siswa', fn ($q) => $q->where('jurusan_id', $jurusanId));
        }

        if ($search = trim((string) $request->get('search'))) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('siswa', fn ($s) => $s->where('nama', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%"))
                    ->orWhereHas('industri', fn ($i) => $i->where('nama', 'like', "%{$search}%")
                        ->orWhere('wilayah', 'like', "%{$search}%"));
            });
        }

        $sort = $request->get('sort');
        if ($sort === 'nama_asc') {
            $query->orderBy(Siswa::select('nama')->whereColumn('siswa.id', 'pengajuan_pkl.siswa_id'), 'asc');
        } elseif ($sort === 'nama_desc') {
            $query->orderBy(Siswa::select('nama')->whereColumn('siswa.id', 'pengajuan_pkl.siswa_id'), 'desc');
        } else {
            $query->orderByDesc('updated_at')->orderByDesc('id');
        }

        $perPage = $this->resolvePerPage($request);
        $pengajuans = $query->paginate($perPage)->withQueryString();

        return view('hubin.persetujuan.index', compact(
            'pengajuans',
            'activeTab',
            'counts',
            'jurusans',
            'perPage'
        ));
    }

    public function approve(Request $request, string $id)
    {
        $pengajuan = PublicIdentifier::resolve($id, fn ($column, $value) => PengajuanPkl::with('siswa')->where($column, $value));
        $catatan = $request->input('catatan', 'Disahkan oleh Pokja Hubin.');

        $pengajuan->update(['status' => 'disetujui']);
        if ($pengajuan->siswa) {
            $pengajuan->siswa->update(['status_pkl' => 'Sedang PKL']);
        }

        $this->recordApproval($pengajuan->id, 'disetujui', $catatan, $request);
        LogAktivitas::catat('Persetujuan Hubin', 'Pengajuan PKL', "Hubin mengesahkan pengajuan {$pengajuan->uuid}", $request->user()?->id);

        return back()->with('success', 'Pengajuan PKL berhasil disahkan. Surat Pengantar PKL siap diterbitkan.');
    }

    public function reject(Request $request, string $id)
    {
        $data = $request->validate([
            'catatan' => ['required', 'string', 'max:1000'],
        ]);

        $pengajuan = PublicIdentifier::resolve($id, fn ($column, $value) => PengajuanPkl::where($column, $value));
        $pengajuan->update(['status' => 'ditolak']);

        $this->recordApproval($pengajuan->id, 'ditolak', $data['catatan'], $request);
        LogAktivitas::catat('Penolakan Hubin', 'Pengajuan PKL', "Hubin menolak pengajuan {$pengajuan->uuid}", $request->user()?->id);

        return back()->with('success', 'Pengajuan PKL ditolak beserta catatan untuk siswa.');
    }

    public function batchApprove(Request $request)
    {
        $items = PengajuanPkl::with('siswa')->where('status', 'menunggu_hubinmas')->get();
        foreach ($items as $pengajuan) {
            $pengajuan->update(['status' => 'disetujui']);
            if ($pengajuan->siswa) {
                $pengajuan->siswa->update(['status_pkl' => 'Sedang PKL']);
            }
            $this->recordApproval($pengajuan->id, 'disetujui', 'Disahkan secara massal oleh Pokja Hubin.', $request);
        }

        LogAktivitas::catat('Persetujuan Massal Hubin', 'Pengajuan PKL', "Hubin mengesahkan {$items->count()} pengajuan PKL", $request->user()?->id);

        return redirect()->route('hubin.persetujuan.index', ['tab' => 'disetujui'])
            ->with('success', "{$items->count()} pengajuan PKL berhasil disahkan.");
    }

    private function recordApproval(int $pengajuanId, string $status, string $catatan, Request $request): void
    {
        if (!Schema::hasTable('approval')) {
            return;
        }

        $guruId = $request->user()?->guru?->id;
        if (!$guruId) {
            return;
        }

        DB::table('approval')->updateOrInsert(
            ['pengajuan_id' => $pengajuanId, 'tahap' => 'hubinmas'],
            [
                'guru_id' => $guruId,
                'status' => $status,
                'catatan' => $catatan,
                'diproses_pada' => now(),
            ]
        );
    }

    public function monitoring(Request $request)
    {
        $jurusans = Jurusan::where('status', 'aktif')->orderBy('nama')->get();
        $rombels = Rombel::where('status', 'aktif')
            ->when($request->integer('jurusan_id'), fn ($q, $id) => $q->where('jurusan_id', $id))
            ->orderBy('nama_kode')
            ->get();

        $query = $this->monitoringQuery($request);
        $perPage = $this->resolvePerPage($request);
        $siswas = $query->paginate($perPage)->withQueryString();

        $siswaIds = $siswas->pluck('id')->all();
        $attendanceStats = empty($siswaIds)
            ? []
            : DB::table('absensi')
                ->whereIn('siswa_id', $siswaIds)
                ->selectRaw("siswa_id, COUNT(*) as total, SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir")
                ->groupBy('siswa_id')
                ->get()
                ->mapWithKeys(fn ($r) => [
                    (int) $r->siswa_id => [
                        'total' => (int) $r->total,
                        'hadir' => (int) $r->hadir,
                        'pct' => $r->total > 0 ? round(($r->hadir / $r->total) * 100, 1) : 0,
                    ],
                ])
                ->all();

        $totalSiswa = Siswa::count();
        $totalAktif = PengajuanPkl::where('status', 'disetujui')->count();
        $totalMenunggu = PengajuanPkl::whereIn('status', ['menunggu_walikelas', 'menunggu_kaprog', 'menunggu_hubinmas', 'menunggu'])->count();
        $totalBelum = max(0, $totalSiswa - $totalAktif - $totalMenunggu);

        return view('hubin.monitoring.index', compact(
            'siswas',
            'jurusans',
            'rombels',
            'attendanceStats',
            'totalSiswa',
            'totalAktif',
            'totalMenunggu',
            'totalBelum',
            'perPage'
        ));
    }

    public function exportMonitoring(Request $request)
    {
        $siswas = $this->monitoringQuery($request)->get();
        $siswaIds = $siswas->pluck('id')->all();
        $attendanceStats = empty($siswaIds)
            ? []
            : DB::table('absensi')
                ->whereIn('siswa_id', $siswaIds)
                ->selectRaw("siswa_id, COUNT(*) as total, SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir")
                ->groupBy('siswa_id')
                ->get()
                ->mapWithKeys(fn ($r) => [
                    (int) $r->siswa_id => $r->total > 0 ? round(($r->hadir / $r->total) * 100, 1) . '%' : '-',
                ])
                ->all();

        $columns = [
            ['label' => 'Nama Siswa', 'width' => 28],
            ['label' => 'NISN', 'width' => 16],
            ['label' => 'Jurusan', 'width' => 14],
            ['label' => 'Kelas', 'width' => 16],
            ['label' => 'Mitra Industri', 'width' => 30],
            ['label' => 'Guru Pembimbing', 'width' => 26],
            ['label' => 'Mulai PKL', 'width' => 16, 'align' => 'Center'],
            ['label' => 'Selesai PKL', 'width' => 16, 'align' => 'Center'],
            ['label' => 'Kehadiran', 'width' => 14, 'align' => 'Center'],
            ['label' => 'Status PKL', 'width' => 18, 'align' => 'Center'],
        ];

        $rows = $siswas->map(fn ($s) => [
            $s->nama,
            $s->nisn ?? '-',
            $s->jurusan?->singkatan ?: ($s->jurusan?->kode ?? '-'),
            $s->rombel?->nama_kode ?? $s->rombel?->nama_rombel ?? '-',
            $s->pengajuanPkl?->industri?->nama ?? 'Belum Ditempatkan',
            $s->penugasanPembimbing?->pembimbing?->nama ?? '-',
            $s->pengajuanPkl?->tanggal_mulai?->format('d/m/Y') ?? '-',
            $s->pengajuanPkl?->tanggal_selesai?->format('d/m/Y') ?? '-',
            $attendanceStats[$s->id] ?? '-',
            $s->status_pkl ?: ($s->pengajuanPkl?->status ?? 'Belum Mengajukan'),
        ]);

        return ExcelExporter::download(
            'monitoring-siswa-hubin.xls',
            'Monitoring Siswa PKL',
            $columns,
            $rows,
            ['title' => 'Monitoring Siswa PKL Lintas Jurusan', 'subtitle' => 'Pokja Hubungan Industri (Hubin)']
        );
    }

    private function monitoringQuery(Request $request)
    {
        $query = Siswa::with(['jurusan', 'rombel', 'pengajuanPkl.industri', 'penugasanPembimbing.pembimbing']);

        if ($jurusanId = $request->integer('jurusan_id')) {
            $query->where('jurusan_id', $jurusanId);
        }

        if ($rombelId = $request->integer('rombel_id')) {
            $query->where('rombel_id', $rombelId);
        }

        if ($status = $request->get('status')) {
            if ($status === 'belum') {
                $query->whereDoesntHave('pengajuanPkl');
            } elseif ($status === 'disetujui') {
                $query->whereHas('pengajuanPkl', fn ($q) => $q->where('status', 'disetujui'));
            } elseif ($status === 'menunggu') {
                $query->whereHas('pengajuanPkl', fn ($q) => $q->whereIn('status', ['menunggu', 'menunggu_walikelas', 'menunggu_kaprog', 'menunggu_hubinmas']));
            } elseif ($status === 'selesai') {
                $query->where('status_pkl', 'Selesai');
            }
        }

        if ($search = trim((string) $request->get('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%")
                    ->orWhereHas('rombel', fn ($r) => $r->where('nama_kode', 'like', "%{$search}%"))
                    ->orWhereHas('pengajuanPkl.industri', fn ($i) => $i->where('nama', 'like', "%{$search}%"));
            });
        }

        $sort = $request->get('sort');
        if ($sort === 'nama_asc') {
            $query->orderBy('nama');
        } elseif ($sort === 'nama_desc') {
            $query->orderByDesc('nama');
        } else {
            $query->orderByDesc('id');
        }

        return $query;
    }

    public function industri(Request $request)
    {
        $query = Industri::with('jurusans');

        if ($statusMou = $request->get('status_mou')) {
            if ($statusMou === 'aktif') {
                $query->whereNotNull('mou_berlaku_sampai')->whereDate('mou_berlaku_sampai', '>', today()->addDays(60));
            } elseif ($statusMou === 'segera_habis') {
                $query->whereNotNull('mou_berlaku_sampai')
                    ->whereDate('mou_berlaku_sampai', '>=', today())
                    ->whereDate('mou_berlaku_sampai', '<=', today()->addDays(60));
            } elseif ($statusMou === 'kedaluwarsa') {
                $query->whereNotNull('mou_berlaku_sampai')->whereDate('mou_berlaku_sampai', '<', today());
            } elseif ($statusMou === 'belum_mou') {
                $query->whereNull('mou_berlaku_sampai');
            }
        }

        if ($search = trim((string) $request->get('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('bidang_usaha', 'like', "%{$search}%")
                    ->orWhere('wilayah', 'like', "%{$search}%")
                    ->orWhere('no_mou', 'like', "%{$search}%");
            });
        }

        $sort = $request->get('sort');
        if ($sort === 'nama_desc') {
            $query->orderByDesc('nama');
        } else {
            $query->orderBy('nama');
        }

        $perPage = $this->resolvePerPage($request);
        $industris = $query->paginate($perPage)->withQueryString();
        $jurusans = Jurusan::where('status', 'aktif')->orderBy('nama')->get();

        $totalMitra = Industri::count();
        $totalKuota = (int) Industri::sum('kuota');
        $mouAktif = Industri::whereNotNull('mou_berlaku_sampai')->whereDate('mou_berlaku_sampai', '>=', today())->count();
        $mouSegera = Industri::whereNotNull('mou_berlaku_sampai')
            ->whereDate('mou_berlaku_sampai', '>=', today())
            ->whereDate('mou_berlaku_sampai', '<=', today()->addDays(60))
            ->count();

        return view('hubin.industri.index', compact(
            'industris',
            'jurusans',
            'totalMitra',
            'totalKuota',
            'mouAktif',
            'mouSegera',
            'perPage'
        ));
    }

    public function storeIndustri(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:200'],
            'bidang_usaha' => ['nullable', 'string', 'max:150'],
            'wilayah' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'kuota' => ['required', 'integer', 'min:0', 'max:500'],
            'no_mou' => ['nullable', 'string', 'max:100'],
            'mou_berlaku_sampai' => ['nullable', 'date'],
            'kontak_nama' => ['nullable', 'string', 'max:150'],
            'kontak_no_hp' => ['nullable', 'string', 'max:50'],
            'kontak_email' => ['nullable', 'email', 'max:100'],
            'status' => ['nullable', 'in:aktif,tidak_aktif,dalam_proses'],
        ]);

        $industri = Industri::create(array_merge($data, [
            'alamat' => $data['alamat'] ?? ($data['wilayah'] ?? '-'),
            'kontak_nama' => $data['kontak_nama'] ?? '-',
            'kontak_no_hp' => $data['kontak_no_hp'] ?? '-',
            'kontak_email' => $data['kontak_email'] ?? '-',
            'status' => $data['status'] ?? 'aktif',
        ]));

        LogAktivitas::catat('Tambah Mitra Hubin', 'Mitra Industri', "Hubin menambahkan mitra {$industri->nama}", $request->user()?->id);

        return back()->with('success', "Mitra industri {$industri->nama} berhasil ditambahkan.");
    }

    public function updateIndustri(Request $request, int $id)
    {
        $industri = Industri::findOrFail($id);
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:200'],
            'bidang_usaha' => ['nullable', 'string', 'max:150'],
            'wilayah' => ['nullable', 'string', 'max:100'],
            'kuota' => ['required', 'integer', 'min:0', 'max:500'],
            'no_mou' => ['nullable', 'string', 'max:100'],
            'mou_berlaku_sampai' => ['nullable', 'date'],
            'kontak_nama' => ['nullable', 'string', 'max:150'],
            'kontak_no_hp' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'in:aktif,tidak_aktif,dalam_proses'],
        ]);

        $industri->update($data);
        LogAktivitas::catat('Perbarui Mitra Hubin', 'Mitra Industri', "Hubin memperbarui mitra {$industri->nama}", $request->user()?->id);

        return back()->with('success', "Data mitra {$industri->nama} berhasil diperbarui.");
    }

    public function laporan()
    {
        $rekapJurusan = $this->buildLaporanJurusan();
        $summary = [
            'total_siswa' => $rekapJurusan->sum('total_siswa'),
            'ditempatkan' => $rekapJurusan->sum('ditempatkan'),
            'belum_ditempatkan' => $rekapJurusan->sum('belum_ditempatkan'),
            'sudah_dinilai' => $rekapJurusan->sum('sudah_dinilai'),
            'rata_kehadiran' => $rekapJurusan->where('rata_kehadiran', '>', 0)->count() > 0
                ? round($rekapJurusan->where('rata_kehadiran', '>', 0)->avg('rata_kehadiran'), 1)
                : 0,
        ];

        return view('hubin.laporan.index', compact('rekapJurusan', 'summary'));
    }

    public function exportLaporan()
    {
        $rekapJurusan = $this->buildLaporanJurusan();

        $columns = [
            ['label' => 'Jurusan', 'width' => 30],
            ['label' => 'Total Siswa', 'width' => 14, 'align' => 'Center'],
            ['label' => 'Ditempatkan', 'width' => 14, 'align' => 'Center'],
            ['label' => 'Belum Ditempatkan', 'width' => 18, 'align' => 'Center'],
            ['label' => 'Sudah Dinilai', 'width' => 14, 'align' => 'Center'],
            ['label' => 'Rata Kehadiran (%)', 'width' => 18, 'align' => 'Center'],
        ];

        $rows = $rekapJurusan->map(fn ($r) => [
            $r['nama'],
            $r['total_siswa'],
            $r['ditempatkan'],
            $r['belum_ditempatkan'],
            $r['sudah_dinilai'],
            $r['rata_kehadiran'] . '%',
        ]);

        return ExcelExporter::download(
            'laporan-pkl-lintas-jurusan-hubin.xls',
            'Rekap Lintas Jurusan',
            $columns,
            $rows,
            ['title' => 'Laporan Rekapitulasi PKL Lintas Jurusan', 'subtitle' => 'Pokja Hubungan Industri (Hubin)']
        );
    }

    private function buildLaporanJurusan()
    {
        $jurusans = Jurusan::where('status', 'aktif')->with(['siswas.pengajuanPkl'])->orderBy('nama')->get();
        $nilaiIds = DB::table('penilaian')->whereNotNull('nilai_akhir')->pluck('siswa_id')->flip();
        $absensiBySiswa = DB::table('absensi')
            ->selectRaw("siswa_id, COUNT(*) as total, SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir")
            ->groupBy('siswa_id')
            ->get()
            ->keyBy('siswa_id');

        return $jurusans->map(function ($jurusan) use ($nilaiIds, $absensiBySiswa) {
            $totalSiswa = $jurusan->siswas->count();
            $ditempatkan = $jurusan->siswas->filter(fn ($s) => $s->pengajuanPkl?->status === 'disetujui')->count();
            $sudahDinilai = $jurusan->siswas->filter(fn ($s) => isset($nilaiIds[$s->id]))->count();

            $totalAbs = 0;
            $totalHadir = 0;
            foreach ($jurusan->siswas as $s) {
                if ($row = $absensiBySiswa->get($s->id)) {
                    $totalAbs += (int) $row->total;
                    $totalHadir += (int) $row->hadir;
                }
            }

            return [
                'kode' => $jurusan->singkatan ?: $jurusan->kode,
                'nama' => $jurusan->nama,
                'total_siswa' => $totalSiswa,
                'ditempatkan' => $ditempatkan,
                'belum_ditempatkan' => max(0, $totalSiswa - $ditempatkan),
                'sudah_dinilai' => $sudahDinilai,
                'rata_kehadiran' => $totalAbs > 0 ? round(($totalHadir / $totalAbs) * 100, 1) : 0,
            ];
        })->values();
    }

    public function surat(Request $request)
    {
        $jurusans = Jurusan::where('status', 'aktif')->orderBy('nama')->get();
        $query = PengajuanPkl::with(['siswa.rombel', 'siswa.jurusan', 'industri'])
            ->where('status', 'disetujui');

        if ($jurusanId = $request->integer('jurusan_id')) {
            $query->whereHas('siswa', fn ($q) => $q->where('jurusan_id', $jurusanId));
        }

        if ($search = trim((string) $request->get('search'))) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('siswa', fn ($s) => $s->where('nama', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%"))
                    ->orWhereHas('industri', fn ($i) => $i->where('nama', 'like', "%{$search}%"));
            });
        }

        $sort = $request->get('sort');
        if ($sort === 'nama_asc') {
            $query->orderBy(Siswa::select('nama')->whereColumn('siswa.id', 'pengajuan_pkl.siswa_id'), 'asc');
        } elseif ($sort === 'nama_desc') {
            $query->orderBy(Siswa::select('nama')->whereColumn('siswa.id', 'pengajuan_pkl.siswa_id'), 'desc');
        } else {
            $query->orderByDesc('updated_at')->orderByDesc('id');
        }

        $perPage = $this->resolvePerPage($request);
        $surats = $query->paginate($perPage)->withQueryString();

        return view('hubin.surat.index', compact('surats', 'jurusans', 'perPage'));
    }

    public function cetakSurat(string $id)
    {
        $pengajuan = PublicIdentifier::resolve($id, fn ($column, $value) => PengajuanPkl::with(['siswa.rombel', 'siswa.jurusan', 'industri'])->where($column, $value));
        $siswa = $pengajuan->siswa;

        return view('siswa.ajukan-pkl.surat-pengantar', compact('pengajuan', 'siswa'));
    }
}
