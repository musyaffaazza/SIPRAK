<?php

namespace App\Http\Controllers\Siswa\Absensi;

use App\Http\Controllers\Siswa\SiswaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AbsensiController extends SiswaController
{
    public function index(Request $request)
    {
        $siswa = $this->siswa($request);
        $hasPenempatanPkl = $this->hasPenempatanPkl($siswa);
        $items = DB::table('absensi')->where('siswa_id', $siswa->id)->orderByDesc('tanggal')->get();
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();
        $riwayatPekanIni = $items
            ->filter(fn ($item) => $item->tanggal >= $weekStart->toDateString() && $item->tanggal <= $weekEnd->toDateString())
            ->take(5)
            ->values();
        if ($riwayatPekanIni->isEmpty()) {
            $riwayatPekanIni = $items->take(5)->values();
        }
        $persentasePekanIni = $riwayatPekanIni->isNotEmpty()
            ? round($riwayatPekanIni->where('status', 'hadir')->count() / $riwayatPekanIni->count() * 100)
            : 0;

        return view('siswa.absensi.index', compact('siswa', 'items', 'riwayatPekanIni', 'persentasePekanIni', 'hasPenempatanPkl'));
    }

    public function hadir(Request $request)
    {
        $siswa = $this->siswa($request);
        if (!$this->hasPenempatanPkl($siswa)) {
            return $this->penempatanRequiredRedirect('siswa.absensi');
        }
        DB::table('absensi')->updateOrInsert(
            ['siswa_id' => $siswa->id, 'tanggal' => now()->toDateString()],
            ['status' => 'hadir', 'jam_masuk' => now()->format('H:i:s'), 'keterangan' => 'Presensi hadir via SIPRAK', 'dibuat_pada' => now()]
        );

        return redirect()->route('siswa.absensi')->with('success', 'Presensi hadir berhasil dikirim.');
    }

    public function izin(Request $request)
    {
        $siswa = $this->siswa($request);
        if (!$this->hasPenempatanPkl($siswa)) {
            return $this->penempatanRequiredRedirect('siswa.absensi');
        }
        $data = $request->validate(['jenis_izin' => ['required', 'string', 'max:100'], 'tanggal_mulai' => ['required', 'date'], 'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'], 'keterangan' => ['nullable', 'string', 'max:1000'], 'dokumen_izin' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120']]);
        $dokumen = $request->file('dokumen_izin')->store('izin', 'public');
        DB::table('absensi')->updateOrInsert(['siswa_id' => $siswa->id, 'tanggal' => $data['tanggal_mulai']], ['status' => 'izin', 'keterangan' => $data['jenis_izin'].' | '.$data['keterangan'], 'bukti_url' => $dokumen, 'dibuat_pada' => now()]);

        return redirect()->route('siswa.absensi')->with('izin_terkirim', true);
    }

    public function sakit(Request $request)
    {
        $siswa = $this->siswa($request);
        if (!$this->hasPenempatanPkl($siswa)) {
            return $this->penempatanRequiredRedirect('siswa.absensi');
        }
        $data = $request->validate(['faskes' => ['required', 'string', 'max:200'], 'diagnosa' => ['required', 'string', 'max:200'], 'tanggal_mulai' => ['required', 'date'], 'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'], 'catatan' => ['nullable', 'string', 'max:1000'], 'dokumen_sakit' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120']]);
        $dokumen = $request->file('dokumen_sakit')->store('sakit', 'public');
        DB::table('absensi')->updateOrInsert(['siswa_id' => $siswa->id, 'tanggal' => $data['tanggal_mulai']], ['status' => 'sakit', 'keterangan' => $data['diagnosa'].' | '.$data['catatan'], 'bukti_url' => $dokumen, 'dibuat_pada' => now()]);

        return redirect()->route('siswa.absensi')->with('sakit_terkirim', true);
    }
}
