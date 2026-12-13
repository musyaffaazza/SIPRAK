<?php

namespace App\Http\Controllers\Siswa\Dashboard;

use App\Http\Controllers\Siswa\SiswaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends SiswaController
{
    public function index(Request $request)
    {
        $siswa = $this->siswa($request);
        $hasPenempatanPkl = $this->hasPenempatanPkl($siswa);
        $absensi = $hasPenempatanPkl
            ? DB::table('absensi')->where('siswa_id', $siswa->id)->orderByDesc('tanggal')->get()
            : collect();
        $jurnalPending = $hasPenempatanPkl
            ? DB::table('jurnal')
                ->where('siswa_id', $siswa->id)
                ->whereIn('status', ['draft', 'ditolak'])
                ->orderBy('tanggal')
                ->get()
            : collect();
        $jurnalBelum = $jurnalPending->count();

        return view('siswa.dashboard.index', compact('siswa', 'absensi', 'jurnalBelum', 'jurnalPending', 'hasPenempatanPkl'));
    }
}
