<?php

namespace App\Http\Controllers\Siswa\AjukanPkl;

use App\Http\Controllers\Siswa\SiswaController;
use App\Models\PengajuanPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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
        $existing = $siswa->pengajuanPkl;
        if ($existing?->status === 'disetujui') {
            return redirect()->route('siswa.ajukan-pkl', ['status' => 1])
                ->withErrors(['pengajuan' => 'Pengajuan PKL Anda sudah disetujui dan tidak dapat diajukan ulang.']);
        }
        $isDraft = $request->input('action') === 'draft';
        $rules = [
            'industri_id' => ['required', 'integer', 'exists:industri,id'],
            'industri_nama' => ['nullable', 'string', 'max:255'],
            'industri_alamat' => ['nullable', 'string', 'max:500'],
            'industri_latitude' => ['nullable', 'numeric'],
            'industri_longitude' => ['nullable', 'numeric'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'],
        ];
        $messages = [];
        foreach (PengajuanPkl::BERKAS_PERSYARATAN as $doc) {
            $key = $doc['key'];
            $column = $doc['column'];
            $hasSaved = !empty($existing?->{$column}) && !$request->boolean("hapus_{$key}");
            $needFile = !$isDraft && $doc['required'] && !$hasSaved;
            $rules[$key] = [$needFile ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:5120'];
            $messages["{$key}.required"] = "{$doc['label']} wajib diunggah.";
            $messages["{$key}.mimes"] = "{$doc['label']} harus berformat PDF.";
            $messages["{$key}.max"] = "Ukuran {$doc['label']} maksimal 5 MB.";
        }
        $data = $request->validate($rules, $messages);
        unset($data['industri_nama'], $data['industri_alamat'], $data['industri_latitude'], $data['industri_longitude']);

        $berkasData = [];
        foreach (PengajuanPkl::BERKAS_PERSYARATAN as $doc) {
            $key = $doc['key'];
            $column = $doc['column'];
            unset($data[$key]);
            $currentPath = $existing?->{$column};
            if ($request->hasFile($key)) {
                $berkasData[$column] = $request->file($key)->store("dokumen-pkl/{$key}", 'public');
                if ($currentPath) {
                    Storage::disk('public')->delete($currentPath);
                }
            } elseif ($request->boolean("hapus_{$key}")) {
                if ($currentPath) {
                    Storage::disk('public')->delete($currentPath);
                }
                $berkasData[$column] = null;
            } else {
                $berkasData[$column] = $currentPath;
            }
        }

        $now = now();
        $payload = [...$data, ...$berkasData, 'status' => $isDraft ? 'draft' : 'menunggu_walikelas', 'updated_at' => $now];
        if ($existing) {
            DB::table('pengajuan_pkl')->where('id', $existing->id)->update($payload);
        } else {
            DB::table('pengajuan_pkl')->insert([...$payload, 'uuid' => (string) \Illuminate\Support\Str::uuid7(), 'siswa_id' => $siswa->id, 'dibuat_pada' => $now, 'created_at' => $now]);
        }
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
        $oldPath = $siswa->pengajuanPkl->dokumen_url;
        $path = $request->file('surat_balasan')->store('surat-balasan', 'public');
        if ($oldPath && $oldPath !== $path) {
            Storage::disk('public')->delete($oldPath);
        }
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
