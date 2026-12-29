<?php

namespace App\Http\Controllers\Kaprog;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Jurusan;
use App\Models\Rombel;
use App\Models\Industri;
use App\Models\PengajuanPkl;
use Illuminate\Support\Facades\DB;

class MuridPklController extends Controller
{
    protected function jurusanId(Request $request): int
    {
        return $this->resolveKaprogJurusanId($request);
    }

    protected function filteredQuery(Request $request, int $jurusanId)
    {
        $query = Siswa::with(['rombel', 'pengajuanPkl.industri'])
            ->where('jurusan_id', $jurusanId);

        if ($request->filled('kelas')) {
            $query->whereHas('rombel', function ($q) use ($request) {
                $q->where('nama_kode', $request->kelas)->orWhere('nama_rombel', $request->kelas);
            });
        }

        if ($request->filled('industri')) {
            $query->whereHas('pengajuanPkl.industri', function ($q) use ($request) {
                $q->where('nama', 'LIKE', '%' . $request->industri . '%')
                    ->orWhere('industri.id', $request->industri);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%")
                    ->orWhere('nisn', 'LIKE', "%{$search}%")
                    ->orWhere('nis', 'LIKE', "%{$search}%")
                    ->orWhereHas('pengajuanPkl.industri', function ($iq) use ($search) {
                        $iq->where('nama', 'LIKE', "%{$search}%")
                            ->orWhere('pembimbing_nama', 'LIKE', "%{$search}%")
                            ->orWhere('kontak_nama', 'LIKE', "%{$search}%");
                    });
            });
        }

        return $query;
    }

    public function index(Request $request)
    {
        $jurusanId = $this->jurusanId($request);
        $jurusan = Jurusan::findOrFail($jurusanId);

        $rombels = Rombel::where('jurusan_id', $jurusanId)->orderBy('nama_kode')->get();
        $industris = Industri::whereHas('jurusans', function ($q) use ($jurusanId) {
            $q->where('jurusan.id', $jurusanId);
        })->orderBy('nama')->get();

        $allSiswas = $this->filteredQuery($request, $jurusanId)
            ->withMax('pengajuanPkl', 'updated_at')
            ->orderByDesc('pengajuan_pkl_max_updated_at')
            ->orderByDesc('id')
            ->get();

        $siswaIds = $allSiswas->pluck('id');
        $absensiMap = $siswaIds->isEmpty()
            ? collect()
            : DB::table('absensi')
                ->whereIn('siswa_id', $siswaIds)
                ->selectRaw("siswa_id, COUNT(*) as total, SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir")
                ->groupBy('siswa_id')
                ->get()
                ->keyBy('siswa_id');

        $formattedList = $allSiswas->map(function ($s) use ($absensiMap) {
            $pengajuan = $s->pengajuanPkl;
            $waitingKaprog = $pengajuan?->status === 'menunggu_kaprog';
            $isWaiting = $waitingKaprog || $s->status_pkl === 'Menunggu Konfirmasi';
            $isSelesai = in_array($s->status_pkl, ['Selesai', 'Selesai PKL'], true);
            $isAktif = $pengajuan?->status === 'disetujui' || in_array($s->status_pkl, ['Sedang PKL', 'Aktif Magang'], true);

            if ($waitingKaprog) {
                $posisi = 'Menunggu penempatan Kaprog';
                $status = 'Menunggu Persetujuan Kaprog';
                $avatarColor = 'amber';
            } elseif ($isWaiting) {
                $posisi = $pengajuan?->industri?->bidang_usaha ?? '-';
                $status = 'Menunggu Konfirmasi';
                $avatarColor = 'amber';
            } elseif ($isSelesai) {
                $posisi = $pengajuan?->industri?->bidang_usaha ?? '-';
                $status = 'Selesai PKL';
                $avatarColor = 'blue';
            } elseif ($isAktif) {
                $posisi = $pengajuan?->industri?->bidang_usaha ?? '-';
                $status = 'Aktif Magang';
                $avatarColor = 'blue';
            } else {
                $posisi = '-';
                $status = $s->status_pkl ?: 'Belum Terpetakan';
                $avatarColor = 'amber';
            }

            $att = $absensiMap->get($s->id);
            $kehadiran = ($att && $att->total > 0)
                ? number_format(($att->hadir / $att->total) * 100, 1)
                : null;

            $words = explode(' ', preg_replace('/[^a-zA-Z\s]/', '', $s->nama));
            $initials = '';
            foreach ($words as $w) {
                $w = trim($w);
                if ($w !== '') {
                    $initials .= strtoupper($w[0]);
                    if (strlen($initials) >= 2) {
                        break;
                    }
                }
            }
            if ($initials === '') {
                $initials = strtoupper(substr($s->nama, 0, 2));
            }

            return (object) [
                'id' => $s->id,
                'nisn' => $s->nisn,
                'nis' => $s->nis,
                'nama' => $s->nama,
                'initials' => $initials,
                'avatar_color' => $avatarColor,
                'kelas' => $s->rombel?->nama_kode ?: ($s->rombel?->nama_rombel ?? '-'),
                'industri' => $pengajuan?->industri?->nama ?? 'Belum Ditempatkan',
                'posisi' => $posisi,
                'is_warning_posisi' => false,
                'kehadiran' => $kehadiran,
                'status' => $status,
                'pengajuan_updated_at' => $s->pengajuan_pkl_max_updated_at ?? 0,
                'pengajuan_id' => $pengajuan?->id,
            ];
        });

        if ($request->filled('status')) {
            $statusFilter = $request->status;
            $formattedList = $formattedList->filter(function ($item) use ($statusFilter) {
                return strcasecmp($item->status, $statusFilter) === 0;
            })->values();
        }

        $sort = $request->get('sort');
        if ($sort === 'nama_asc') {
            $formattedList = $formattedList->sortBy(fn ($item) => mb_strtolower($item->nama))->values();
        } elseif ($sort === 'nama_desc') {
            $formattedList = $formattedList->sortByDesc(fn ($item) => mb_strtolower($item->nama))->values();
        }

        $jurusanSiswaIds = Siswa::where('jurusan_id', $jurusanId)->pluck('id');
        $totalSiswa = $jurusanSiswaIds->count();
        $sudahDitempatkan = Siswa::where('jurusan_id', $jurusanId)->whereHas('pengajuanPkl', function ($q) {
            $q->where('status', 'disetujui');
        })->count();
        $menungguKonfirmasi = Siswa::where('jurusan_id', $jurusanId)->where(function ($q) {
            $q->where('status_pkl', 'Menunggu Konfirmasi')
                ->orWhereHas('pengajuanPkl', function ($pq) {
                    $pq->where('status', 'menunggu_kaprog');
                });
        })->count();

        $jurusanAbsensi = $jurusanSiswaIds->isEmpty()
            ? null
            : DB::table('absensi')
                ->whereIn('siswa_id', $jurusanSiswaIds)
                ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir")
                ->first();
        $rataRataKehadiran = ($jurusanAbsensi && $jurusanAbsensi->total > 0)
            ? round(($jurusanAbsensi->hadir / $jurusanAbsensi->total) * 100, 1)
            : 0;

        $mitraCount = Industri::whereHas('jurusans', function ($q) use ($jurusanId) {
            $q->where('jurusan.id', $jurusanId);
        })->count();
        $persenDitempatkan = $totalSiswa > 0 ? round(($sudahDitempatkan / $totalSiswa) * 100, 1) : 0;
        $persenMenunggu = $totalSiswa > 0 ? round(($menungguKonfirmasi / $totalSiswa) * 100, 1) : 0;

        $perPage = $this->resolvePerPage($request);
        $paginatedSiswa = $this->paginateCollection($formattedList, $perPage, $request);
        $currentPage = $paginatedSiswa->currentPage();
        $paginatedSiswa->setCollection(
            $paginatedSiswa->getCollection()->map(function ($item, $idx) use ($currentPage, $perPage) {
                $item->no = str_pad(($currentPage - 1) * $perPage + $idx + 1, 2, '0', STR_PAD_LEFT);
                return $item;
            })
        );

        $allSiswaJurusan = Siswa::where('jurusan_id', $jurusanId)->with('rombel')->orderBy('nama')->get();

        return view('kaprog.murid-pkl.index', compact(
            'jurusan',
            'rombels',
            'industris',
            'allSiswaJurusan',
            'paginatedSiswa',
            'totalSiswa',
            'sudahDitempatkan',
            'menungguKonfirmasi',
            'rataRataKehadiran',
            'mitraCount',
            'persenDitempatkan',
            'persenMenunggu'
        ));
    }

    public function export(Request $request)
    {
        $jurusanId = $this->jurusanId($request);
        $jurusan = Jurusan::findOrFail($jurusanId);
        $siswas = $this->filteredQuery($request, $jurusanId)->get();

        $absensiMap = $siswas->isEmpty()
            ? collect()
            : DB::table('absensi')
                ->whereIn('siswa_id', $siswas->pluck('id'))
                ->selectRaw("siswa_id, COUNT(*) as total, SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir")
                ->groupBy('siswa_id')
                ->get()
                ->keyBy('siswa_id');

        $jurusanCode = $jurusan->singkatan ?: $jurusan->kode;
        $filename = 'Rekap_Murid_PKL_' . $jurusanCode . '_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($siswas, $absensiMap) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, ['No', 'NISN', 'NIS', 'Nama Siswa', 'Kelas', 'Industri', 'Bidang / Posisi', 'Kehadiran (%)', 'Status PKL']);

            $no = 1;
            foreach ($siswas as $s) {
                $att = $absensiMap->get($s->id);
                $kehadiran = ($att && $att->total > 0) ? round(($att->hadir / $att->total) * 100, 1) . '%' : '-';

                fputcsv($file, [
                    $no++,
                    $this->safeCsvCell($s->nisn),
                    $this->safeCsvCell($s->nis),
                    $this->safeCsvCell($s->nama),
                    $this->safeCsvCell($s->rombel?->nama_kode ?: ($s->rombel?->nama_rombel ?? '-')),
                    $this->safeCsvCell($s->pengajuanPkl?->industri?->nama ?? 'Belum Ditempatkan'),
                    $this->safeCsvCell($s->pengajuanPkl?->industri?->bidang_usaha ?? '-'),
                    $this->safeCsvCell($kehadiran),
                    $this->safeCsvCell($s->status_pkl ?: 'Belum Terpetakan'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function storePenempatan(Request $request)
    {
        $jurusanId = $this->jurusanId($request);
        $data = $request->validate([
            'siswa_id' => ['required', 'integer', 'exists:siswa,id'],
            'industri_id' => ['required', 'integer', 'exists:industri,id'],
            'posisi' => ['nullable', 'string', 'max:100'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        $siswa = Siswa::whereKey($data['siswa_id'])->where('jurusan_id', $jurusanId)->firstOrFail();
        abort_unless(Industri::whereKey($data['industri_id'])->whereHas('jurusans', fn ($query) => $query->where('jurusan.id', $jurusanId))->exists(), 403, 'Industri tidak terhubung dengan jurusan Anda.');
        $siswa->update(['status_pkl' => 'Sedang PKL']);

        PengajuanPkl::updateOrCreate(
            ['siswa_id' => $siswa->id],
            [
                'industri_id' => $data['industri_id'],
                'tanggal_mulai' => $data['tanggal_mulai'] ?? now()->toDateString(),
                'tanggal_selesai' => $data['tanggal_selesai'] ?? now()->addMonths(3)->toDateString(),
                'status' => 'disetujui',
            ]
        );

        return redirect()->back()->with('success', 'Penempatan industri untuk siswa berhasil disimpan!');
    }

    public function verifikasi(Request $request)
    {
        $jurusanId = $this->jurusanId($request);
        $pendingPengajuan = PengajuanPkl::where('status', 'menunggu_kaprog')
            ->whereHas('siswa', fn ($query) => $query->where('jurusan_id', $jurusanId))
            ->get();
        foreach ($pendingPengajuan as $p) {
            $p->update(['status' => 'disetujui']);
            $p->siswa?->update(['status_pkl' => 'Sedang PKL']);
        }

        return redirect()->back()->with('success', 'Berhasil menyetujui penempatan untuk siswa yang menunggu verifikasi Kaprog.');
    }
}
