<?php

namespace App\Http\Controllers\Siswa\Absensi;

use App\Http\Controllers\Siswa\SiswaController;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AbsensiController extends SiswaController
{
    private function existingAttendance(int $siswaId, string $tanggal): bool
    {
        return DB::table('absensi')
            ->where('siswa_id', $siswaId)
            ->where('tanggal', $tanggal)
            ->exists();
    }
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
        $tanggal = now()->toDateString();
        if ($this->existingAttendance($siswa->id, $tanggal)) {
            return back()->withErrors(['absensi' => 'Absensi untuk tanggal ini sudah tercatat dan tidak dapat ditimpa.']);
        }

        $absensiUuid = (string) Str::uuid7();
        DB::table('absensi')->insert([
            'uuid' => $absensiUuid,
            'kode' => 'ABS-' . str_replace('-', '', $tanggal) . '-' . strtoupper(Str::random(6)),
            'siswa_id' => $siswa->id,
            'tanggal' => $tanggal,
            'status' => 'hadir',
            'status_verifikasi' => 'menunggu',
            'jam_masuk' => now()->format('H:i:s'),
            'keterangan' => 'Presensi hadir via SIPRAK',
            'dibuat_pada' => now(),
        ]);

        LogAktivitas::catat('Presensi Hadir', 'Absensi PKL', "Siswa {$siswa->nama} mencatat hadir ({$tanggal})", $request->user()?->id);

        return redirect()->route('siswa.absensi')->with('success', 'Presensi hadir berhasil dikirim.');
    }

    public function izin(Request $request)
    {
        $siswa = $this->siswa($request);
        if (!$this->hasPenempatanPkl($siswa)) {
            return $this->penempatanRequiredRedirect('siswa.absensi');
        }
        $data = $request->validate(['jenis_izin' => ['required', 'string', 'max:100'], 'tanggal_mulai' => ['required', 'date'], 'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'], 'keterangan' => ['nullable', 'string', 'max:1000'], 'dokumen_izin' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120']]);
        if ($this->existingAttendance($siswa->id, $data['tanggal_mulai'])) {
            return back()->withErrors(['absensi' => 'Absensi pada tanggal tersebut sudah tercatat dan tidak dapat diubah.']);
        }

        $dokumen = $request->file('dokumen_izin')->store('izin', 'public');
        $absensiUuid = (string) Str::uuid7();
        DB::table('absensi')->insert([
            'uuid' => $absensiUuid,
            'kode' => 'ABS-' . str_replace('-', '', $data['tanggal_mulai']) . '-' . strtoupper(Str::random(6)),
            'siswa_id' => $siswa->id,
            'tanggal' => $data['tanggal_mulai'],
            'status' => 'izin',
            'status_verifikasi' => 'menunggu',
            'keterangan' => $data['jenis_izin'] . ' | ' . ($data['keterangan'] ?? ''),
            'bukti_url' => $dokumen,
            'dibuat_pada' => now(),
        ]);

        LogAktivitas::catat('Presensi Izin', 'Absensi PKL', "Siswa {$siswa->nama} mencatat izin ({$data['tanggal_mulai']})", $request->user()?->id);

        return redirect()->route('siswa.absensi')->with('izin_terkirim', true);
    }

    public function sakit(Request $request)
    {
        $siswa = $this->siswa($request);
        if (!$this->hasPenempatanPkl($siswa)) {
            return $this->penempatanRequiredRedirect('siswa.absensi');
        }
        $data = $request->validate(['faskes' => ['required', 'string', 'max:200'], 'diagnosa' => ['required', 'string', 'max:200'], 'tanggal_mulai' => ['required', 'date'], 'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'], 'catatan' => ['nullable', 'string', 'max:1000'], 'dokumen_sakit' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120']]);
        if ($this->existingAttendance($siswa->id, $data['tanggal_mulai'])) {
            return back()->withErrors(['absensi' => 'Absensi pada tanggal tersebut sudah tercatat dan tidak dapat diubah.']);
        }

        $dokumen = $request->file('dokumen_sakit')->store('sakit', 'public');
        $absensiUuid = (string) Str::uuid7();
        DB::table('absensi')->insert([
            'uuid' => $absensiUuid,
            'kode' => 'ABS-' . str_replace('-', '', $data['tanggal_mulai']) . '-' . strtoupper(Str::random(6)),
            'siswa_id' => $siswa->id,
            'tanggal' => $data['tanggal_mulai'],
            'status' => 'sakit',
            'status_verifikasi' => 'menunggu',
            'keterangan' => $data['diagnosa'] . ' | ' . ($data['catatan'] ?? ''),
            'bukti_url' => $dokumen,
            'dibuat_pada' => now(),
        ]);

        LogAktivitas::catat('Presensi Sakit', 'Absensi PKL', "Siswa {$siswa->nama} mencatat sakit ({$data['tanggal_mulai']})", $request->user()?->id);

        return redirect()->route('siswa.absensi')->with('sakit_terkirim', true);
    }
}
