<?php

namespace App\Http\Controllers\Siswa\Nilai;

use App\Http\Controllers\Siswa\SiswaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NilaiController extends SiswaController
{
    public function index(Request $request)
    {
        $siswa = $this->siswa($request);
        $hasPenempatanPkl = $this->hasPenempatanPkl($siswa);
        $items = $hasPenempatanPkl
            ? DB::table('penilaian')->where('siswa_id', $siswa->id)->get()
            : collect();

        return view('siswa.nilai.index', compact('siswa', 'items', 'hasPenempatanPkl'));
    }
}
