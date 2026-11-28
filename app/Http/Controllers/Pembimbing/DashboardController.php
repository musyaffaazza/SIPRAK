<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::with(['rombel', 'pengajuanPkl.industri', 'penugasanPembimbing.pembimbing'])
            ->whereHas('penugasanPembimbing');

        if ($search = trim((string) $request->get('search'))) {
            $query->where(fn ($q) => $q->where('nama', 'like', "%{$search}%")
                ->orWhere('nisn', 'like', "%{$search}%")
                ->orWhere('nis', 'like', "%{$search}%"));
        }

        $students = $query->orderBy('nama')->get();
        $selected = $students->firstWhere('nisn', '0068192341') ?? $students->first();

        return view('pembimbing.daftar-murid.index', compact('students', 'selected'));
    }

    public function jurnal(Request $request)
    {
        $students = Siswa::whereHas('penugasanPembimbing')->orderBy('nama')->get();
        $student = $students->firstWhere('id', (int) $request->get('siswa_id'))
            ?? $students->firstWhere('nisn', '0068192341')
            ?? $students->first();
        $items = $student ? DB::table('jurnal')->where('siswa_id', $student->id)->orderByDesc('tanggal')->get() : collect();

        return view('pembimbing.jurnal.index', compact('students', 'student', 'items'));
    }

    public function absensi(Request $request)
    {
        $students = Siswa::with('rombel')->whereHas('penugasanPembimbing')->orderBy('nama')->get();
        $student = $students->firstWhere('id', (int) $request->get('siswa_id')) ?? $students->firstWhere('nisn', '0068192341') ?? $students->first();
        $items = $student ? DB::table('absensi')->where('siswa_id', $student->id)->orderByDesc('tanggal')->get() : collect();
        return view('pembimbing.absensi-murid.index', compact('students', 'student', 'items'));
    }

    public function nilai(Request $request)
    {
        $students = Siswa::with(['rombel', 'pengajuanPkl.industri'])->whereHas('penugasanPembimbing')->orderBy('nama')->get();
        $student = $students->firstWhere('id', (int) $request->get('siswa_id')) ?? $students->firstWhere('nisn', '0068192341') ?? $students->first();
        $nilai = $student ? DB::table('penilaian')->where('siswa_id', $student->id)->first() : null;
        return view('pembimbing.beri-nilai.index', compact('students', 'student', 'nilai'));
    }
}
