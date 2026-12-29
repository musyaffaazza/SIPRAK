<?php

namespace App\Http\Controllers\WaliKelas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Rombel;
use App\Models\Guru;
use App\Models\PengajuanPkl;
use App\Models\Industri;
use App\Support\PublicIdentifier;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


abstract class WaliKelasBaseController extends Controller
{
    /**
     * Resolve the active rombel for the current user.
     */
    protected function resolveRombel(Request $request): ?Rombel
    {
        $user = Auth::user();
        $guru = $user?->guru;

        if ($user?->hasRole('admin')) {
            if ($request->filled('rombel_id')) {
                $r = Rombel::find($request->rombel_id);
                if ($r) {
                    return $r;
                }
            }

            return Rombel::first();
        }

        if ($request->filled('rombel_id')) {
            $requestedId = (int) $request->input('rombel_id');
            if ($guru) {
                $ownedRombel = Rombel::whereKey($requestedId)
                    ->where('wali_kelas_guru_id', $guru->id)
                    ->first();
                if ($ownedRombel) {
                    return $ownedRombel;
                }
            }
            abort(403, 'Anda tidak memiliki akses ke rombel ini.');
        }

        if ($guru) {
            $rombel = Rombel::where('wali_kelas_guru_id', $guru->id)->first();
            if ($rombel) {
                return $rombel;
            }
        }

        abort(403, 'Akun wali kelas belum terhubung ke rombel yang diampu.');
    }

    protected function pendingApprovalCount(int $rombelId): int
    {
        return PengajuanPkl::whereHas('siswa', fn ($q) => $q->where('rombel_id', $rombelId))
            ->whereIn('status', ['menunggu_walikelas', 'menunggu'])
            ->count();
    }
}
