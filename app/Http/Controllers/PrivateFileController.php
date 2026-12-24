<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Siswa;
use App\Support\PublicIdentifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PrivateFileController extends Controller
{
    public function pengajuan(Request $request, string $identifier, string $document)
    {
        $columns = [
            'surat_izin_ortu' => 'surat_izin_ortu_url',
            'surat_kesediaan_dudi' => 'surat_kesediaan_dudi_url',
            'pakta_integritas' => 'pakta_integritas_url',
            'portofolio' => 'portofolio_url',
            'surat_balasan' => 'dokumen_url',
        ];
        abort_unless(isset($columns[$document]), 404);

        $pengajuan = PublicIdentifier::resolve(
            $identifier,
            fn ($column, $value) => \App\Models\PengajuanPkl::with('siswa')->where($column, $value)
        );
        abort_unless($this->canViewStudent($request, $pengajuan->siswa), 403);

        return $this->download($pengajuan->{$columns[$document]});
    }

    public function jurnal(Request $request, string $identifier)
    {
        $record = PublicIdentifier::resolve($identifier, fn ($column, $value) => DB::table('jurnal')->where($column, $value));
        $siswa = Siswa::findOrFail($record->siswa_id);
        abort_unless($this->canViewStudent($request, $siswa), 403);

        return $this->download($record->bukti_url);
    }

    public function absensi(Request $request, string $identifier)
    {
        $record = PublicIdentifier::resolve($identifier, fn ($column, $value) => DB::table('absensi')->where($column, $value));
        $siswa = Siswa::findOrFail($record->siswa_id);
        abort_unless($this->canViewStudent($request, $siswa), 403);

        return $this->download($record->bukti_url);
    }

    private function download(?string $path)
    {
        abort_unless($path && Storage::disk('public')->exists($path), 404);

        $disk = Storage::disk('local');
        if (!$disk->exists($path)) {
            $disk = Storage::disk('public');
        }
        abort_unless($disk->exists($path), 404);

        return $disk->download($path);
    }

    private function canViewStudent(Request $request, Siswa $siswa): bool
    {
        $user = $request->user();
        if ((int) $siswa->user_id === (int) $user->id || $user->hasRole('admin')) {
            return true;
        }

        $guru = $user->guru;
        if (!$guru) {
            return false;
        }
        if ($user->hasRole('wali-kelas') && $siswa->rombel()->where('wali_kelas_guru_id', $guru->id)->exists()) {
            return true;
        }
        if ($user->hasRole('kaprog') && Jurusan::where('kaprog_guru_id', $guru->id)->whereKey($siswa->jurusan_id)->exists()) {
            return true;
        }

        return $user->hasRole('pembimbing')
            && $siswa->penugasanPembimbing()->where('pembimbing_guru_id', $guru->id)->exists();
    }
}
