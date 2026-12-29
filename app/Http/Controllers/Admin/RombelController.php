<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ExcelExporter;
use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RombelController extends Controller
{
    public function index(Request $request)
    {
        $query = Rombel::with(['jurusan', 'waliKelas', 'siswas' => function ($q) {
            $q->orderBy('nama')->select('id', 'rombel_id', 'nis', 'nisn', 'nama', 'jenis_kelamin', 'status_akun');
        }]);

        // Search Filter
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_rombel', 'like', "%{$search}%")
                  ->orWhere('kode_rombel', 'like', "%{$search}%")
                  ->orWhere('nama_kode', 'like', "%{$search}%")
                  ->orWhere('ruang', 'like', "%{$search}%")
                  ->orWhereHas('waliKelas', function ($sub) use ($search) {
                      $sub->where('nama', 'like', "%{$search}%")
                          ->orWhere('nip', 'like', "%{$search}%");
                  })
                  ->orWhereHas('jurusan', function ($sub) use ($search) {
                      $sub->where('nama', 'like', "%{$search}%")
                          ->orWhere('kode', 'like', "%{$search}%")
                          ->orWhere('singkatan', 'like', "%{$search}%");
                  });
            });
        }

        // Tingkat Filter (default 'XII' to match screenshot, or 'all' if selected)
        $selectedTingkat = $request->input('tingkat', 'XII');
        if ($selectedTingkat !== 'all') {
            $query->where('tingkat', 'XII');
        }

        // Program Keahlian / Jurusan Filter
        $selectedJurusan = $request->input('jurusan_id', 'all');
        if ($selectedJurusan !== 'all' && !empty($selectedJurusan)) {
            $query->where('jurusan_id', $selectedJurusan);
        }

        // Status Rombel Filter (default aktif)
        if ($status = $request->input('status')) {
            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        $perPage = $this->resolvePerPage($request);

        $sort = $request->get('sort');
        $rombelQuery = (clone $query)
            ->where('tingkat', 'XII')
            ->withCount('siswas');
        if ($sort === 'nama_asc') {
            $rombelQuery->orderBy('nama_kode', 'asc');
        } elseif ($sort === 'nama_desc') {
            $rombelQuery->orderBy('nama_kode', 'desc');
        } else {
            $rombelQuery->orderBy('id');
        }

        $rombels = $rombelQuery
            ->paginate($perPage)
            ->withQueryString();

        // Summary KPI Stats (always calculated across the whole school)
        $totalRombelAktif = Rombel::where('status', 'aktif')->where('tingkat', 'XII')->count();

        $totalSiswaTerdaftar = Siswa::whereHas('rombel', function ($q) {
            $q->where('tingkat', 'XII')->where('status', 'aktif');
        })->count();

        $totalWaliKelas = Rombel::where('status', 'aktif')
            ->where('tingkat', 'XII')
            ->whereNotNull('wali_kelas_guru_id')
            ->count();
        $persentaseWali = $totalRombelAktif > 0 ? round(($totalWaliKelas / $totalRombelAktif) * 100) : 0;

        // Form selection options
        $jurusans = Jurusan::where('status', 'aktif')->orderBy('nama')->get();
        $gurus = Guru::where('status_akun', 'aktif')->with('rombelWali')->orderBy('nama')->get();
        $tingkatList = ['XII'];
        return view('admin.rombel.index', compact(
            'rombels',
            'totalRombelAktif',
            'totalSiswaTerdaftar',
            'totalWaliKelas',
            'persentaseWali',
            'jurusans',
            'gurus',
            'tingkatList',
            'selectedTingkat',
            'selectedJurusan',
            'perPage'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_rombel' => 'required|string|max:50|unique:rombel,kode_rombel',
            'nama_rombel' => 'required|string|max:100',
            'tingkat' => 'required|in:XII',
            'ruang' => 'nullable|string|max:100',
            'jurusan_id' => 'required|exists:jurusan,id',
            'wali_kelas_guru_id' => 'nullable|exists:guru,id',
            'jumlah_siswa' => 'required|integer|min:1|max:50',
            'siswa_terdata' => 'nullable|integer|min:0|max:50',
            'tahun_ajaran' => 'required|string|max:15',
            'semester' => 'nullable|string|max:30',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $validated['semester'] = $validated['semester'] ?? 'Ganjil';
        $validated['nama_kode'] = $validated['nama_rombel'];
        if (!array_key_exists('siswa_terdata', $validated) || $validated['siswa_terdata'] === null) {
            $validated['siswa_terdata'] = 0;
        }
        if ($validated['siswa_terdata'] > $validated['jumlah_siswa']) {
            return back()->withErrors(['siswa_terdata' => 'Jumlah siswa terdata tidak boleh melebihi kapasitas rombel.'])->withInput();
        }

        $newWaliId = $validated['wali_kelas_guru_id'] ?? null;

        $rombel = DB::transaction(function () use ($validated, $newWaliId) {
            if (!empty($newWaliId)) {
                // If this guru is assigned to another rombel, detach old rombel and resync
                $otherRombels = Rombel::where('wali_kelas_guru_id', $newWaliId)->get();
                foreach ($otherRombels as $other) {
                    $other->update(['wali_kelas_guru_id' => null]);
                }
            }

            $created = Rombel::create($validated);

            if (!empty($newWaliId)) {
                Guru::find($newWaliId)?->syncAssignments();
            }

            return $created;
        });

        LogAktivitas::catat('Tambah Data', 'Master Rombel', 'Menambahkan rombel baru ' . ($rombel->nama_rombel ?: $rombel->kode_rombel));

        return redirect()->route('admin.rombel.index')
            ->with('success', "Rombel {$rombel->nama_rombel} ({$rombel->kode_rombel}) berhasil ditambahkan!");
    }

    public function update(Request $request, $id)
    {
        $rombel = Rombel::findOrFail($id);

        $validated = $request->validate([
            'kode_rombel' => 'required|string|max:50|unique:rombel,kode_rombel,' . $id,
            'nama_rombel' => 'required|string|max:100',
            'tingkat' => 'required|in:XII',
            'ruang' => 'nullable|string|max:100',
            'jurusan_id' => 'required|exists:jurusan,id',
            'wali_kelas_guru_id' => 'nullable|exists:guru,id',
            'jumlah_siswa' => 'required|integer|min:1|max:50',
            'siswa_terdata' => 'nullable|integer|min:0|max:50',
            'tahun_ajaran' => 'required|string|max:15',
            'semester' => 'nullable|string|max:30',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $validated['semester'] = $validated['semester'] ?? ($rombel->semester ?: 'Ganjil');
        $validated['nama_kode'] = $validated['nama_rombel'];
        if (!array_key_exists('siswa_terdata', $validated) || $validated['siswa_terdata'] === null) {
            $validated['siswa_terdata'] = 0;
        }
        if ($validated['siswa_terdata'] > $validated['jumlah_siswa']) {
            return back()->withErrors(['siswa_terdata' => 'Jumlah siswa terdata tidak boleh melebihi kapasitas rombel.'])->withInput();
        }

        $oldWaliGuruId = $rombel->wali_kelas_guru_id;
        $newWaliGuruId = $validated['wali_kelas_guru_id'] ?? null;

        DB::transaction(function () use ($rombel, $validated, $oldWaliGuruId, $newWaliGuruId) {
            if (!empty($newWaliGuruId) && $newWaliGuruId != $oldWaliGuruId) {
                // If new guru was assigned to another rombel, detach from that other rombel
                $otherRombels = Rombel::where('wali_kelas_guru_id', $newWaliGuruId)
                    ->where('id', '!=', $rombel->id)
                    ->get();
                foreach ($otherRombels as $other) {
                    $other->update(['wali_kelas_guru_id' => null]);
                }
            }

            $rombel->update($validated);

            if ($oldWaliGuruId && $oldWaliGuruId != $newWaliGuruId) {
                Guru::find($oldWaliGuruId)?->syncAssignments();
            }

            if ($newWaliGuruId) {
                Guru::find($newWaliGuruId)?->syncAssignments();
            }
        });

        LogAktivitas::catat('Edit Data', 'Master Rombel', 'Memperbarui data rombel ' . ($rombel->nama_rombel ?: $rombel->kode_rombel));

        return redirect()->route('admin.rombel.index')
            ->with('success', "Data Rombel {$rombel->nama_rombel} berhasil diperbarui!");
    }

    public function destroy($id)
    {
        $rombel = Rombel::findOrFail($id);
        $namaRombel = $rombel->nama_rombel ?: $rombel->nama_kode;
        $waliGuruId = $rombel->wali_kelas_guru_id;

        DB::transaction(function () use ($rombel, $namaRombel, $waliGuruId) {
            // Unlink or clean up related siswas if any
            Siswa::where('rombel_id', $rombel->id)->update(['rombel_id' => null]);
            $rombel->delete();

            if ($waliGuruId) {
                Guru::find($waliGuruId)?->syncAssignments();
            }

            LogAktivitas::catat('Hapus Data', 'Master Rombel', 'Menghapus rombel ' . $namaRombel);
        });

        return redirect()->route('admin.rombel.index')
            ->with('success', "Rombel {$namaRombel} berhasil dihapus dari sistem.");
    }

    public function bulkDelete(Request $request)
    {
        $ids = array_filter((array) $request->input('ids', []));
        if (!$ids) {
            return back()->with('info', 'Pilih minimal satu data.');
        }

        DB::transaction(function () use ($ids) {
            $rombels = Rombel::whereIn('id', $ids)->get();
            $waliGuruIds = $rombels->pluck('wali_kelas_guru_id')->filter()->unique()->values();

            foreach ($rombels as $rombel) {
                Siswa::where('rombel_id', $rombel->id)->update(['rombel_id' => null]);
                $rombel->delete();
            }

            foreach ($waliGuruIds as $wId) {
                Guru::find($wId)?->syncAssignments();
            }

            LogAktivitas::catat('Hapus Data', 'Master Rombel', 'Menghapus ' . $rombels->count() . ' rombel');
        });

        return back()->with('success', count($ids) . ' data berhasil dihapus.');
    }


    public function export(Request $request): StreamedResponse
    {
        $query = Rombel::with(['jurusan', 'waliKelas']);


        $query->where('tingkat', 'XII');


        if ($jurusanId = $request->input('jurusan_id')) {
            if ($jurusanId !== 'all') {
                $query->where('jurusan_id', $jurusanId);
            }
        }

        $rombels = $query->orderBy('id', 'asc')->get();

        $columns = [
            ['label' => 'No', 'width' => 6, 'type' => 'number', 'align' => 'center'],
            ['label' => 'Kode Rombel', 'width' => 16, 'align' => 'center'],
            ['label' => 'Nama Rombel', 'width' => 20, 'align' => 'center'],
            ['label' => 'Tingkat', 'width' => 10, 'align' => 'center'],
            ['label' => 'Program Keahlian (Jurusan)', 'width' => 30],
            ['label' => 'Ruang Kelas / Lab', 'width' => 20],
            ['label' => 'Wali Kelas', 'width' => 28],
            ['label' => 'NIP Wali Kelas', 'width' => 22, 'align' => 'center'],
            ['label' => 'Jumlah Siswa', 'width' => 13, 'type' => 'number', 'align' => 'center'],
            ['label' => 'Siswa Terdata', 'width' => 13, 'type' => 'number', 'align' => 'center'],
            ['label' => 'Status PKL', 'width' => 14, 'align' => 'center'],
            ['label' => 'Tahun Ajaran', 'width' => 14, 'align' => 'center'],
            ['label' => 'Semester', 'width' => 12, 'align' => 'center'],
            ['label' => 'Status Rombel', 'width' => 14, 'align' => 'center'],
        ];

        $no = 1;
        $rows = [];
        foreach ($rombels as $r) {
            $jurusanNama = $r->jurusan ? $r->jurusan->nama : '-';
            $waliNama = $r->waliKelas ? $r->waliKelas->nama : 'Belum Ditentukan';
            $waliNip = $r->waliKelas ? $r->waliKelas->nip : '-';

            $rows[] = [
                $no++,
                $r->kode_rombel ?: $r->nama_kode,
                $r->nama_rombel ?: $r->nama_kode,
                $r->tingkat,
                $jurusanNama,
                $r->ruang ?: '-',
                $waliNama,
                $waliNip,
                $r->jumlah_siswa,
                $r->siswa_terdata,
                $r->status_pkl,
                $r->tahun_ajaran,
                $r->semester,
                ucfirst($r->status),
            ];
        }

        return ExcelExporter::download(
            'master_data_rombel_' . date('Ymd_His') . '.xls',
            'Data Rombel',
            $columns,
            $rows,
            ['title' => 'MASTER DATA ROMBONGAN BELAJAR', 'brand' => '0F766E']
        );
    }
}
