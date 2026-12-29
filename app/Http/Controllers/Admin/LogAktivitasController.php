<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ExcelExporter;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $visibleLogs = LogAktivitas::where('aksi', '!=', 'Sinkronisasi');
        $query = (clone $visibleLogs)->with('user');
        $this->applyFilters($query, $request);

        $perPage = $this->resolvePerPage($request);

        $sort = $request->get('sort');
        if ($sort === 'nama_asc') {
            $query->orderBy('aksi', 'asc')->orderByDesc('id');
        } elseif ($sort === 'nama_desc') {
            $query->orderBy('aksi', 'desc')->orderByDesc('id');
        } else {
            $query->orderBy('dibuat_pada', 'desc');
        }

        $logs = $query->paginate($perPage)
                      ->withQueryString();

        $totalLog = (clone $visibleLogs)->count();
        $logHariIni = (clone $visibleLogs)->whereDate('dibuat_pada', today())->count();
        $penggunaAktif = (clone $visibleLogs)->distinct('user_id')->count('user_id');
        $otorisasiCount = (clone $visibleLogs)->whereIn('aksi', ['Ubah Status', 'Persetujuan', 'Menyetujui', 'Otorisasi'])->count();
        $mutasiCount = (clone $visibleLogs)->whereIn('aksi', ['Tambah Data', 'Edit Data', 'Hapus Data', 'Impor Data', 'Ekspor Data'])->count();
        $securityCount = (clone $visibleLogs)->where('modul', 'Autentikasi')->count();

        $modulList = (clone $visibleLogs)->select('modul')
                        ->whereNotNull('modul')
                        ->distinct()
                        ->orderBy('modul')
                        ->pluck('modul');

        $aksiList = (clone $visibleLogs)->select('aksi')
                        ->distinct()
                        ->orderBy('aksi')
                        ->pluck('aksi');

        return view('admin.log-aktivitas.index', compact(
            'logs',
            'totalLog',
            'logHariIni',
            'penggunaAktif',
            'otorisasiCount',
            'mutasiCount',
            'securityCount',
            'modulList',
            'aksiList',
            'perPage'
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $query = LogAktivitas::where('aksi', '!=', 'Sinkronisasi')->with('user')->orderBy('dibuat_pada', 'desc');
        $this->applyFilters($query, $request);
        $logs = $query->get();

        $columns = [
            ['label' => 'No', 'width' => 6, 'type' => 'number', 'align' => 'center'],
            ['label' => 'Pengguna', 'width' => 20],
            ['label' => 'Tipe', 'width' => 12, 'align' => 'center'],
            ['label' => 'Aksi', 'width' => 20],
            ['label' => 'Modul', 'width' => 20],
            ['label' => 'Deskripsi', 'width' => 46],
            ['label' => 'IP Address', 'width' => 16, 'align' => 'center'],
            ['label' => 'Waktu', 'width' => 18, 'align' => 'center'],
        ];

        $rows = [];
        foreach ($logs as $i => $log) {
            $rows[] = [
                $i + 1,
                $log->user?->username ?? '-',
                $log->user?->tipe_akun ?? '-',
                $log->aksi,
                $log->modul ?? '-',
                $log->deskripsi ?? '-',
                $log->ip_address ?? '-',
                $log->dibuat_pada?->format('d/m/Y H:i') ?? '-',
            ];
        }

        return ExcelExporter::download(
            'log_aktivitas_' . now()->format('Ymd_His') . '.xls',
            'Log Aktivitas',
            $columns,
            $rows,
            ['title' => 'LOG AKTIVITAS SISTEM', 'brand' => '334155']
        );
    }

    private function applyFilters($query, Request $request): void
    {
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('aksi', 'like', "%{$search}%")
                  ->orWhere('modul', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($sub) use ($search) {
                      $sub->where('username', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($role = $request->input('role')) {
            if ($role !== 'all') {
                $query->whereHas('user', fn ($user) => $user->where('tipe_akun', $role));
            }
        }

        if ($modul = $request->input('modul')) {
            if ($modul !== 'all') {
                $query->where('modul', $modul);
            }
        }

        if ($aksi = $request->input('aksi')) {
            if ($aksi !== 'all') {
                $query->where('aksi', $aksi);
            }
        }

        if ($from = $request->input('from')) {
            $query->whereDate('dibuat_pada', '>=', $from);
        }

        if ($to = $request->input('to')) {
            $query->whereDate('dibuat_pada', '<=', $to);
        }
    }
}
