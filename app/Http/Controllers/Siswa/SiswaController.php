<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

abstract class SiswaController extends Controller
{
    protected function siswa(Request $request)
    {
        return $request->user()->siswa()->with([
            'rombel',
            'jurusan',
            'pengajuanPkl.industri.pembimbingGuru',
            'penugasanPembimbing.pembimbing',
        ])->firstOrFail();
    }

    protected function hasPenempatanPkl($siswa): bool
    {
        return $siswa->pengajuanPkl?->status === 'disetujui';
    }

    protected function penempatanRequiredRedirect(string $route)
    {
        return redirect()->route($route)->with('info', 'Silakan ajukan tempat PKL terlebih dahulu.');
    }

}
