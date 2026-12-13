<?php

namespace App\Http\Controllers\Siswa\AjukanPkl;

use App\Http\Controllers\Siswa\SiswaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AjukanPklController extends SiswaController
{
    public function index(Request $request)
    {
        $siswa = $this->siswa($request);
        $industri = DB::table('industri')->where('status', 'aktif')->orderBy('nama')->get();
        $approvals = collect();
        if ($siswa->pengajuanPkl) {
            $approvals = DB::table('approval')
                ->leftJoin('guru', 'guru.id', '=', 'approval.guru_id')
                ->where('approval.pengajuan_id', $siswa->pengajuanPkl->id)
                ->select('approval.*', 'guru.nama as guru_nama')
                ->orderByDesc('approval.diproses_pada')
                ->get();
        }
        $showForm = !$siswa->pengajuanPkl
            || in_array($siswa->pengajuanPkl->status, ['draft', 'ditolak'], true);

        return view('siswa.ajukan-pkl.index', compact('siswa', 'industri', 'approvals', 'showForm'));
    }

    public function store(Request $request)
    {
        $siswa = $this->siswa($request);
        if ($siswa->pengajuanPkl?->status === 'disetujui') {
            return redirect()->route('siswa.ajukan-pkl', ['status' => 1])
                ->withErrors(['pengajuan' => 'Pengajuan PKL Anda sudah disetujui dan tidak dapat diajukan ulang.']);
        }
        $isDraft = $request->input('action') === 'draft';
        $data = $request->validate(['industri_id' => ['required', 'integer', 'exists:industri,id'], 'industri_nama' => ['nullable', 'string', 'max:255'], 'industri_alamat' => ['nullable', 'string', 'max:500'], 'industri_latitude' => ['nullable', 'numeric'], 'industri_longitude' => ['nullable', 'numeric'], 'tanggal_mulai' => ['required', 'date'], 'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'], 'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip', 'max:5120']]);
        unset($data['industri_nama'], $data['industri_alamat'], $data['industri_latitude'], $data['industri_longitude'], $data['dokumen']);
        $dokumenUrl = $request->boolean('hapus_dokumen') ? null : $siswa->pengajuanPkl?->dokumen_url;
        if ($request->hasFile('dokumen')) {
            $dokumenUrl = $request->file('dokumen')->store('dokumen-pkl', 'public');
        }
        DB::table('pengajuan_pkl')->updateOrInsert(['siswa_id' => $siswa->id], [...$data, 'dokumen_url' => $dokumenUrl, 'status' => $isDraft ? 'draft' : 'menunggu_walikelas', 'dibuat_pada' => now(), 'updated_at' => now(), 'created_at' => now()]);
        if ($isDraft) {
            return redirect()->route('siswa.ajukan-pkl')->with('success', 'Draf pengajuan PKL berhasil disimpan.');
        }

        return redirect()->route('siswa.ajukan-pkl', ['status' => 1])->with('success', 'Pengajuan PKL berhasil dikirim dan sedang dalam antrean verifikasi.');
    }

    public function unggahSuratBalasan(Request $request)
    {
        $siswa = $this->siswa($request);
        if (!$siswa->pengajuanPkl) {
            return redirect()->route('siswa.ajukan-pkl')->withErrors(['surat_balasan' => 'Belum ada pengajuan PKL aktif.']);
        }
        $request->validate([
            'surat_balasan' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);
        $path = $request->file('surat_balasan')->store('surat-balasan', 'public');
        DB::table('pengajuan_pkl')->where('id', $siswa->pengajuanPkl->id)->update([
            'dokumen_url' => $path,
            'updated_at' => now(),
        ]);

        return redirect()->route('siswa.ajukan-pkl', ['status' => 1])->with('success', 'Surat balasan industri berhasil diunggah.');
    }

    public function suratPengantar(Request $request)
    {
        $siswa = $this->siswa($request);
        if (!$siswa->pengajuanPkl) {
            return redirect()->route('siswa.ajukan-pkl');
        }
        $jenis = $request->query('jenis', 'pengantar');

        return view('siswa.ajukan-pkl.surat-pengantar', compact('siswa', 'jenis'));
    }
}
