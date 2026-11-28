<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    private function siswa(Request $request)
    {
        return $request->user()->siswa()->with(['rombel', 'jurusan', 'pengajuanPkl.industri'])->firstOrFail();
    }

    public function dashboard(Request $request)
    {
        $siswa = $this->siswa($request);
        $absensi = DB::table('absensi')->where('siswa_id', $siswa->id)->get();
        $jurnalBelum = DB::table('jurnal')->where('siswa_id', $siswa->id)->whereIn('status', ['draft', 'ditolak'])->count();
        return view('siswa.dashboard.dashboard', compact('siswa', 'absensi', 'jurnalBelum'));
    }

    public function ajukanPkl(Request $request)
    {
        $siswa = $this->siswa($request);
        $industri = DB::table('industri')->where('status', 'aktif')->orderBy('nama')->get();
        return view('siswa.ajukan-pkl.ajukan-pkl', compact('siswa', 'industri'));
    }

    public function simpanPengajuan(Request $request)
    {
        $siswa = $this->siswa($request);
        $data = $request->validate(['industri_id' => ['required', 'integer', 'exists:industri,id'], 'industri_nama' => ['nullable', 'string', 'max:255'], 'industri_alamat' => ['nullable', 'string', 'max:500'], 'industri_latitude' => ['nullable', 'numeric'], 'industri_longitude' => ['nullable', 'numeric'], 'tanggal_mulai' => ['required', 'date'], 'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'], 'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip', 'max:5120']]);
        unset($data['industri_nama'], $data['industri_alamat'], $data['industri_latitude'], $data['industri_longitude']);
        unset($data['dokumen']);
        $dokumenUrl = $siswa->pengajuanPkl?->dokumen_url;
        if ($request->hasFile('dokumen')) {
            $dokumenUrl = $request->file('dokumen')->store('dokumen-pkl', 'public');
        }
        DB::table('pengajuan_pkl')->updateOrInsert(['siswa_id' => $siswa->id], [...$data, 'dokumen_url' => $dokumenUrl, 'status' => 'menunggu_walikelas', 'dibuat_pada' => now(), 'updated_at' => now(), 'created_at' => now()]);
        return redirect()->route('siswa.dashboard')->with('success', 'Pengajuan PKL berhasil dikirim.');
    }

    public function jurnal(Request $request) { $siswa = $this->siswa($request); $items = DB::table('jurnal')->where('siswa_id', $siswa->id)->orderByDesc('tanggal')->get(); return view('siswa.jurnal.jurnal', compact('siswa', 'items')); }
    public function tulisJurnal(Request $request) { $siswa = $this->siswa($request); return view('siswa.jurnal.tulis-jurnal', compact('siswa')); }
    public function simpanJurnal(Request $request)
    {
        $siswa = $this->siswa($request);
        $data = $request->validate(['tanggal' => ['required', 'date'], 'kegiatan' => ['required', 'string', 'min:50', 'max:1000'], 'bukti' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120']]);
        $bukti = $request->hasFile('bukti') ? $request->file('bukti')->store('jurnal', 'public') : null;
        DB::table('jurnal')->updateOrInsert(['siswa_id' => $siswa->id, 'tanggal' => $data['tanggal']], ['kegiatan' => $data['kegiatan'], 'deskripsi' => $data['kegiatan'], 'bukti_url' => $bukti, 'status' => $request->input('mode') === 'draft' ? 'draft' : 'diajukan', 'dibuat_pada' => now()]);
        return redirect()->route('siswa.jurnal')->with('success', 'Jurnal berhasil disimpan.');
    }
    public function absensi(Request $request) { $siswa = $this->siswa($request); $items = DB::table('absensi')->where('siswa_id', $siswa->id)->orderByDesc('tanggal')->get(); return view('siswa.absensi.absensi', compact('siswa', 'items')); }
    public function simpanHadir(Request $request)
    {
        $siswa = $this->siswa($request);
        DB::table('absensi')->updateOrInsert(
            ['siswa_id' => $siswa->id, 'tanggal' => now()->toDateString()],
            ['status' => 'hadir', 'jam_masuk' => now()->format('H:i:s'), 'keterangan' => 'Presensi hadir via SIPRAK', 'dibuat_pada' => now()]
        );
        return redirect()->route('siswa.absensi')->with('success', 'Presensi hadir berhasil dikirim.');
    }
    public function simpanIzin(Request $request)
    {
        $siswa = $this->siswa($request);
        $data = $request->validate(['jenis_izin' => ['required', 'string', 'max:100'], 'tanggal_mulai' => ['required', 'date'], 'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'], 'keterangan' => ['nullable', 'string', 'max:1000'], 'dokumen_izin' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120']]);
        $dokumen = $request->file('dokumen_izin')->store('izin', 'public');
        DB::table('absensi')->updateOrInsert(['siswa_id' => $siswa->id, 'tanggal' => $data['tanggal_mulai']], ['status' => 'izin', 'keterangan' => $data['jenis_izin'].' | '.$data['keterangan'], 'bukti_url' => $dokumen, 'dibuat_pada' => now()]);
        return redirect()->route('siswa.absensi')->with('izin_terkirim', true);
    }
    public function simpanSakit(Request $request)
    {
        $siswa = $this->siswa($request);
        $data = $request->validate(['faskes' => ['required', 'string', 'max:200'], 'diagnosa' => ['required', 'string', 'max:200'], 'tanggal_mulai' => ['required', 'date'], 'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'], 'catatan' => ['nullable', 'string', 'max:1000'], 'dokumen_sakit' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120']]);
        $dokumen = $request->file('dokumen_sakit')->store('sakit', 'public');
        DB::table('absensi')->updateOrInsert(['siswa_id' => $siswa->id, 'tanggal' => $data['tanggal_mulai']], ['status' => 'sakit', 'keterangan' => $data['diagnosa'].' | '.$data['catatan'], 'bukti_url' => $dokumen, 'dibuat_pada' => now()]);
        return redirect()->route('siswa.absensi')->with('sakit_terkirim', true);
    }
    public function nilai(Request $request) { $siswa = $this->siswa($request); $items = DB::table('penilaian')->where('siswa_id', $siswa->id)->get(); return view('siswa.nilai.nilai', compact('siswa', 'items')); }
}
