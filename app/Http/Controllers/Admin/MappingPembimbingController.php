<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ExcelExporter;
use App\Models\PembimbingPenugasan;
use App\Models\PengajuanPkl;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\Rombel;
use App\Models\Industri;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MappingPembimbingController extends Controller
{
    public function index(Request $request)
    {
        $query = PengajuanPkl::with([
            'siswa.rombel',
            'siswa.jurusan',
            'industri',
            'penugasan.pembimbing'
        ])->where('status', 'disetujui');

        // Search Filter (nama siswa, NIS, industri, nama pembimbing, NIP)
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('siswa', function ($sq) use ($search) {
                    $sq->where('nama', 'like', "%{$search}%")
                       ->orWhere('nis', 'like', "%{$search}%");
                })->orWhereHas('industri', function ($iq) use ($search) {
                    $iq->where('nama', 'like', "%{$search}%");
                })->orWhereHas('penugasan.pembimbing', function ($gq) use ($search) {
                    $gq->where('nama', 'like', "%{$search}%")
                       ->orWhere('nip', 'like', "%{$search}%");
                });
            });
        }

        // Jurusan Filter
        if ($jurusanId = $request->input('jurusan_id')) {
            if ($jurusanId !== 'all') {
                $query->whereHas('siswa', function ($sq) use ($jurusanId) {
                    $sq->where('jurusan_id', $jurusanId);
                });
            }
        }

        // Rombel Filter
        if ($rombelId = $request->input('rombel_id')) {
            if ($rombelId !== 'all') {
                $query->whereHas('siswa', function ($sq) use ($rombelId) {
                    $sq->where('rombel_id', $rombelId);
                });
            }
        }

        // Guru Pembimbing Filter
        if ($guruId = $request->input('guru_id')) {
            if ($guruId !== 'all') {
                $query->whereHas('penugasan', function ($pq) use ($guruId) {
                    $pq->where('pembimbing_guru_id', $guruId);
                });
            }
        }

        // Status Mapping Filter (Sudah Dipetakan / Belum Dipetakan)
        $statusMapping = $request->input('status_mapping', 'all');
        if ($statusMapping === 'sudah') {
            $query->whereHas('penugasan');
        } elseif ($statusMapping === 'belum') {
            $query->whereDoesntHave('penugasan');
        }

        $sort = $request->get('sort');
        if ($sort === 'nama_asc') {
            $query->orderBy(Siswa::select('nama')->whereColumn('siswa.id', 'pengajuan_pkl.siswa_id'), 'asc');
        } elseif ($sort === 'nama_desc') {
            $query->orderBy(Siswa::select('nama')->whereColumn('siswa.id', 'pengajuan_pkl.siswa_id'), 'desc');
        } else {
            $query->orderByDesc('updated_at')->orderByDesc('id');
        }

        $pengajuans = $query->paginate($this->resolvePerPage($request))->withQueryString();

        // 3 Summary Stats Cards
        $totalSiswaPkl = PengajuanPkl::where('status', 'disetujui')->count();

        $sudahMemilikiPembimbing = PembimbingPenugasan::whereHas('pengajuan', function ($q) {
            $q->where('status', 'disetujui');
        })->count();

        $belumMemilikiPembimbing = max(0, $totalSiswaPkl - $sudahMemilikiPembimbing);
        $persenTerpetakan = $totalSiswaPkl > 0 ? round(($sudahMemilikiPembimbing / $totalSiswaPkl) * 100, 1) : 0;

        // Master Data for dropdowns
        $jurusans = Jurusan::where('status', 'aktif')->orderBy('nama')->get();
        $rombels = Rombel::orderBy('nama_rombel')->get();
        $gurus = Guru::where('status_akun', 'aktif')->orderBy('nama')->get();
        
        // Semua siswa aktif untuk search modal (tidak dibatasi hanya yang punya PKL)
        $semuaSiswaPkl = Siswa::with(['rombel', 'jurusan', 'pengajuanPkl.industri', 'penugasanPembimbing'])->orderBy('nama')->get();

        return view('admin.mapping-pembimbing.index', compact(
            'pengajuans',
            'totalSiswaPkl',
            'sudahMemilikiPembimbing',
            'belumMemilikiPembimbing',
            'persenTerpetakan',
            'jurusans',
            'rombels',
            'gurus',
            'semuaSiswaPkl',
            'statusMapping'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'pembimbing_guru_id' => 'required|exists:guru,id',
            'tanggal_mulai' => 'required|date',
        ]);

        $siswa = Siswa::findOrFail($validated['siswa_id']);
        
        // Get or create Pengajuan PKL for this student
        $pengajuan = PengajuanPkl::where('siswa_id', $siswa->id)->first();
        if (!$pengajuan) {
            $defaultIndustri = Industri::first();
            if (!$defaultIndustri) {
                return redirect()->back()->withErrors([
                    'siswa_id' => 'Tambahkan minimal satu mitra industri sebelum membuat penempatan PKL.',
                ]);
            }

            $pengajuan = PengajuanPkl::create([
                'siswa_id' => $siswa->id,
                'industri_id' => $defaultIndustri->id,
                'tanggal_mulai' => $validated['tanggal_mulai'],
                'tanggal_selesai' => date('Y-m-d', strtotime('+3 months', strtotime($validated['tanggal_mulai']))),
                'status' => 'disetujui',
                'dibuat_pada' => now(),
            ]);
        }

        PembimbingPenugasan::updateOrCreate(
            [
                'siswa_id' => $siswa->id,
                'pengajuan_id' => $pengajuan->id,
            ],
            [
                'pembimbing_guru_id' => $validated['pembimbing_guru_id'],
                'tanggal_mulai' => $validated['tanggal_mulai'],
            ]
        );

        $guru = Guru::find($validated['pembimbing_guru_id']);
        $guruNama = $guru ? $guru->nama : 'Guru';

        LogAktivitas::catat('Tambah Data', 'Mapping Pembimbing', 'Menugaskan guru pembimbing ' . $guruNama . ' untuk siswa ' . $siswa->nama);

        return redirect()->route('admin.mapping-pembimbing.index')
            ->with('success', "Guru pembimbing {$guruNama} berhasil ditugaskan untuk siswa {$siswa->nama}!");
    }

    public function update(Request $request, $id)
    {
        $penugasan = PembimbingPenugasan::findOrFail($id);

        $validated = $request->validate([
            'pembimbing_guru_id' => 'required|exists:guru,id',
            'tanggal_mulai' => 'required|date',
        ]);

        $penugasan->update($validated);

        LogAktivitas::catat('Edit Data', 'Mapping Pembimbing', 'Memperbarui penugasan guru pembimbing untuk siswa ' . ($penugasan->siswa?->nama ?? 'Siswa'));

        return redirect()->route('admin.mapping-pembimbing.index')
            ->with('success', "Data penugasan pembimbing berhasil diperbarui!");
    }

    public function destroy($id)
    {
        $penugasan = PembimbingPenugasan::findOrFail($id);
        $siswaNama = $penugasan->siswa ? $penugasan->siswa->nama : 'Siswa';

        $penugasan->delete();

        LogAktivitas::catat('Hapus Data', 'Mapping Pembimbing', 'Menghapus penugasan pembimbing untuk ' . $siswaNama);

        return redirect()->route('admin.mapping-pembimbing.index')
            ->with('success', "Penugasan pembimbing untuk {$siswaNama} berhasil dihapus (status kembali Belum Dipetakan).");
    }

    public function export(Request $request): StreamedResponse
    {
        $query = PengajuanPkl::with([
            'siswa.rombel',
            'siswa.jurusan',
            'industri',
            'penugasan.pembimbing'
        ])->where('status', 'disetujui');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('siswa', function ($sq) use ($search) {
                    $sq->where('nama', 'like', "%{$search}%")
                       ->orWhere('nis', 'like', "%{$search}%");
                });
            });
        }

        $pengajuans = $query->orderBy('id', 'asc')->get();

        $columns = [
            ['label' => 'No', 'width' => 6, 'type' => 'number', 'align' => 'center'],
            ['label' => 'Nama Siswa', 'width' => 30],
            ['label' => 'NIS', 'width' => 16, 'align' => 'center'],
            ['label' => 'Rombel', 'width' => 18, 'align' => 'center'],
            ['label' => 'Jurusan', 'width' => 14, 'align' => 'center'],
            ['label' => 'Industri Mitra DUDI', 'width' => 30],
            ['label' => 'Guru Pembimbing', 'width' => 28],
            ['label' => 'NIP Pembimbing', 'width' => 22, 'align' => 'center'],
            ['label' => 'Tanggal Mulai PKL', 'width' => 16, 'align' => 'center'],
            ['label' => 'Status Mapping', 'width' => 18, 'align' => 'center'],
        ];

        $no = 1;
        $rows = [];
        foreach ($pengajuans as $p) {
            $penugasan = $p->penugasan;
            $guru = $penugasan ? $penugasan->pembimbing : null;

            $rows[] = [
                $no++,
                $p->siswa ? $p->siswa->nama : '-',
                $p->siswa ? $p->siswa->nis : '-',
                $p->siswa && $p->siswa->rombel ? $p->siswa->rombel->nama_kode : '-',
                $p->siswa && $p->siswa->jurusan ? $p->siswa->jurusan->kode : '-',
                $p->industri ? $p->industri->nama : '-',
                $guru ? $guru->nama : 'Belum Dipetakan',
                $guru ? $guru->nip : '-',
                $penugasan && $penugasan->tanggal_mulai ? $penugasan->tanggal_mulai->format('d/m/Y') : ($p->tanggal_mulai ? $p->tanggal_mulai->format('d/m/Y') : '-'),
                $guru ? 'Sudah Dipetakan' : 'Belum Dipetakan',
            ];
        }

        return ExcelExporter::download(
            'mapping_pembimbing_pkl_' . date('Ymd_His') . '.xls',
            'Mapping Pembimbing',
            $columns,
            $rows,
            ['title' => 'MAPPING PEMBIMBING PKL SISWA', 'brand' => '4338CA']
        );
    }
}
