<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        return Siswa::with(['rombel', 'pengajuanPkl.industri', 'penugasanPembimbing.pembimbing'])
            ->whereHas('penugasanPembimbing', fn ($query) => $query->where('pembimbing_guru_id', $guruId))
            ->withMax('pengajuanPkl', 'updated_at')
            ->orderByDesc('pengajuan_pkl_max_updated_at')
            ->orderByDesc('id');
    }

    public function index(Request $request)
    {
        $guru = $this->guru($request);
        $baseQuery = $this->studentsFor($guru->id);
        $totalStudents = (clone $baseQuery)->count();
        $query = clone $baseQuery;

        if ($search = trim((string) $request->get('search'))) {
            $query->where(fn ($q) => $q->where('nama', 'like', "%{$search}%")
                ->orWhere('nisn', 'like', "%{$search}%")
                ->orWhere('nis', 'like', "%{$search}%"));
        }

        $perPage = (int) $request->input('per_page', 7);
        if (!in_array($perPage, [7, 10, 15, 25], true)) {
            $perPage = 7;
        }

        $students = $query->paginate($perPage)->withQueryString();
        $selected = $students->firstWhere('nisn', '0068192341') ?? $students->first();

        return view('pembimbing.daftar-murid.index', compact('students', 'selected', 'totalStudents', 'perPage'));
    }

    public function jurnal(Request $request)
    {
        $guru = $this->guru($request);
        $students = $this->studentsFor($guru->id)->get();
        $student = $students->firstWhere('id', (int) $request->get('siswa_id'))
            ?? $students->firstWhere('nisn', '0068192341')
            ?? $students->first();
        $items = $student ? DB::table('jurnal')->where('siswa_id', $student->id)->orderByDesc('tanggal')->get() : collect();
        $active = $items->firstWhere('tanggal', $request->get('tanggal')) ?? $items->first();

        return view('pembimbing.jurnal.index', compact('students', 'student', 'items', 'active'));
    }

    public function absensi(Request $request)
    {
        $guru = $this->guru($request);
        $students = $this->studentsFor($guru->id)->get();
        $student = $students->firstWhere('id', (int) $request->get('siswa_id')) ?? $students->firstWhere('nisn', '0068192341') ?? $students->first();
        $items = $student ? DB::table('absensi')->where('siswa_id', $student->id)->orderByDesc('tanggal')->get() : collect();
        return view('pembimbing.absensi-murid.index', compact('students', 'student', 'items'));
    }

    public function nilai(Request $request)
    {
        $guru = $this->guru($request);
        $students = $this->studentsFor($guru->id)->get();
        $student = $students->firstWhere('id', (int) $request->get('siswa_id')) ?? $students->firstWhere('nisn', '0068192341') ?? $students->first();
        $nilai = $student ? DB::table('penilaian')->where('siswa_id', $student->id)->first() : null;
        $attendance = $student ? DB::table('absensi')->where('siswa_id', $student->id)->get() : collect();
        $kedisiplinan = $attendance->count() ? round($attendance->where('status', 'hadir')->count() / $attendance->count() * 100, 2) : 0;
        return view('pembimbing.beri-nilai.index', compact('students', 'student', 'nilai', 'kedisiplinan'));
    }

    public function reviewJurnal(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);
        $guru = $this->guru($request);
        $jurnal = DB::table('jurnal')->where('id', $id)->firstOrFail();
        $this->assignedStudent((int) $jurnal->siswa_id, $guru->id);

        DB::table('jurnal')->where('id', $id)->update([
            'guru_id' => $guru->id,
            'status' => $data['status'],
            'catatan_pembimbing' => $data['catatan'] ?? null,
            'ditinjau_pada' => now('UTC'),
        ]);

        return redirect()->route('pembimbing.jurnal.index', [
            'siswa_id' => $jurnal->siswa_id,
            'tanggal' => $jurnal->tanggal,
        ])->with('success', 'Jurnal berhasil ditinjau.');
    }

    public function verifyAbsensi(Request $request, int $id)
    {
        $data = $request->validate([
            'status_verifikasi' => ['required', 'in:disetujui,ditolak'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);
        $guru = $this->guru($request);
        $absensi = DB::table('absensi')->where('id', $id)->firstOrFail();
        $this->assignedStudent((int) $absensi->siswa_id, $guru->id);
        if (in_array($absensi->status_verifikasi, ['disetujui', 'ditolak'], true)) {
            return back()->with('success', 'Absensi sudah diverifikasi.');
        }

        DB::table('absensi')->where('id', $id)->update([
            'status_verifikasi' => $data['status_verifikasi'],
            'verifikasi_catatan' => $data['catatan'] ?? null,
            'diverifikasi_guru_id' => $guru->id,
            'diverifikasi_pada' => now(),
        ]);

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
        DB::table('penilaian')->updateOrInsert(
            ['siswa_id' => $student->id, 'pengajuan_id' => $pengajuan->id],
            [
                'guru_id' => $guru->id,
                'nilai_pembimbing' => $nilaiAkhir,
                'nilai_teknis' => $data['teknis'],
                'nilai_sikap' => $data['sikap'],
                'nilai_kedisiplinan' => $kedisiplinan,
                'nilai_akhir' => $nilaiAkhir,
                'catatan' => $data['catatan'] ?? null,
                'dinilai_pada' => now(),
            ]
        );

        return redirect()->route('pembimbing.nilai.index', ['siswa_id' => $student->id])
            ->with('success', 'Nilai berhasil disimpan.');
    }
}
