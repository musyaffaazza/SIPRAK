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


class PersetujuanController extends WaliKelasBaseController
{
    /**
     * Detail pengajuan approval wali kelas.
     */
    public function showPersetujuan(Request $request, $id)
    {
        $rombel = $this->resolveRombel($request);
        $pengajuan = PublicIdentifier::resolve((string) $id, fn ($column, $value) => PengajuanPkl::with(['siswa.rombel.jurusan', 'siswa.user', 'industri', 'penugasan.pembimbing'])
            ->where($column, $value)
            ->whereHas('siswa', fn ($q) => $q->where('rombel_id', $rombel->id)));

        $siswa = $pengajuan->siswa;
        $industri = $pengajuan->industri;
        $attendanceTotal = DB::table('absensi')->where('siswa_id', $siswa->id)->count();
        $attendancePresent = DB::table('absensi')->where('siswa_id', $siswa->id)->where('status', 'hadir')->count();
        $attendance = $attendanceTotal > 0 ? round(($attendancePresent / $attendanceTotal) * 100, 1) : 0;

        return view('wali-kelas.persetujuan.show', [
            'rombel' => $rombel,
            'jurusanSingkatan' => $rombel->jurusan?->singkatan ?: 'RPL',
            'rombelAktifNama' => $rombel->nama_rombel ?: ($rombel->nama_kode ?: 'Rombel Aktif'),
            'totalSiswaNav' => Siswa::where('rombel_id', $rombel->id)->count(),
            'menungguNav' => $this->pendingApprovalCount($rombel->id),
            'pengajuan' => $pengajuan,
            'siswa' => $siswa,
            'industri' => $industri,
            'attendance' => $attendance,
            'characterGrade' => 'A',
        ]);
    }


    /**
     * Persetujuan page.
     */
    public function persetujuan(Request $request)
    {
        $rombel = $this->resolveRombel($request);
        $jurusanSingkatan = $rombel->jurusan?->singkatan ?: 'RPL';
        $rombelAktifNama = $rombel->nama_rombel ?: 'Rombel Aktif';

        $activeTab = $request->get('tab', 'menunggu');

        $totalSiswaNav = Siswa::where('rombel_id', $rombel->id)->count();

        // Exact details for the 3 pending submissions in the screenshots
        $pendingDetails = [
            '0064019283' => [
                'nama' => 'Dimas Kurniawan',
                'gender' => 'Laki-laki',
                'nisn' => '0064019283',
                'avatar_initials' => 'DK',
                'avatar_bg' => 'bg-amber-100 text-amber-700',
                'submitted_time' => '04 Sep 2026 · 09:15 WIB (Diajukan 2 hari lalu)',
                'company_name' => 'CV Media Solusi Digital',
                'bidang' => 'UI/UX & Web Frontend',
                'alamat' => 'Jl. Raya Pajajaran No. 42, Bogor',
                'relevansi' => 'Sesuai Jurusan',
                'attachments' => [
                    ['label' => 'Form 1A (Permohonan Siswa) PDF', 'icon' => 'file'],
                    ['label' => 'Surat Kesediaan DU/DI', 'icon' => 'check'],
                ],
                'catatan_siswa' => 'Telah konfirmasi dengan HRD Bapak Irfan untuk penempatan periode 1 semester.',
            ],
            '0065182901' => [
                'nama' => 'Anisa Rahmawati',
                'gender' => 'Perempuan',
                'nisn' => '0065182901',
                'avatar_initials' => 'AR',
                'avatar_bg' => 'bg-rose-100 text-rose-700',
                'submitted_time' => '05 Sep 2026 · 14:20 WIB (Diajukan kemarin)',
                'company_name' => 'PT Indocyber Global Teknologi',
                'bidang' => 'Backend Developer Java / Node.js',
                'alamat' => 'Graha Indocyber, Jakarta Barat',
                'relevansi' => '100% Relevan RPL',
                'attachments' => [
                    ['label' => 'Form 1A PDF', 'icon' => 'file'],
                    ['label' => 'Surat Rekomendasi Perusahaan', 'icon' => 'mail'],
                ],
                'catatan_siswa' => 'Melampirkan hasil tes teknis dasar dan surat balasan acceptance email dari DU/DI.',
            ],
            '0067341908' => [
                'nama' => 'Farhan Maulana',
                'gender' => 'Laki-laki',
                'nisn' => '0067341908',
                'avatar_initials' => 'FM',
                'avatar_bg' => 'bg-sky-100 text-sky-700',
                'submitted_time' => '06 Sep 2026 · 08:30 WIB (Diajukan hari ini)',
                'company_name' => 'PT Solusi Net Pratama',
                'bidang' => 'Network Engineer & Cloud Support',
                'alamat' => 'Sentul Industrial Estate, Bogor',
                'relevansi' => '92% Relevan RPL',
                'attachments' => [
                    ['label' => 'Form 1A PDF', 'icon' => 'file'],
                    ['label' => 'Portofolio Sertifikasi Mikrotik MTCNA', 'icon' => 'badge'],
                ],
                'catatan_siswa' => 'Mendapat kuota 1 orang dari relasi alumni, mohon verifikasi izin orang tua terlampir.',
            ],
        ];

        // Query real submissions for this rombel
        $allPengajuans = PengajuanPkl::with(['siswa', 'industri'])
            ->whereHas('siswa', function($q) use ($rombel) {
                $q->where('rombel_id', $rombel->id);
            })
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        $countMenunggu = $allPengajuans->whereIn('status', ['menunggu_walikelas', 'menunggu'])->count();
        $countDisetujui = $allPengajuans->whereIn('status', ['disetujui', 'menunggu_kaprog', 'menunggu_hubinmas'])->count();
        $countDitolak = $allPengajuans->where('status', 'ditolak')->count();

        $menungguTabCount = $countMenunggu;
        $disetujuiTabCount = $countDisetujui;
        $ditolakTabCount = $countDitolak;

        $menungguNav = $menungguTabCount;

        if ($activeTab === 'semua') {
            $pengajuans = $allPengajuans;
        } elseif ($activeTab === 'disetujui') {
            $pengajuans = $allPengajuans->whereIn('status', ['disetujui', 'menunggu_kaprog', 'menunggu_hubinmas']);
        } elseif ($activeTab === 'ditolak') {
            $pengajuans = $allPengajuans->where('status', 'ditolak');
        } else {
            $pengajuans = $allPengajuans->whereIn('status', ['menunggu_walikelas', 'menunggu']);
        }

        $search = trim((string) $request->get('search', ''));
        if ($search !== '') {
            $needle = strtolower($search);
            $pengajuans = $pengajuans->filter(function ($pengajuan) use ($needle) {
                return str_contains(strtolower((string) $pengajuan->siswa?->nama), $needle)
                    || str_contains(strtolower((string) $pengajuan->siswa?->nisn), $needle);
            });
        }

        $sort = $request->get('sort');
        if ($sort === 'nama_asc') {
            $pengajuans = $pengajuans->sortBy(fn ($p) => mb_strtolower((string) $p->siswa?->nama));
        } elseif ($sort === 'nama_desc') {
            $pengajuans = $pengajuans->sortByDesc(fn ($p) => mb_strtolower((string) $p->siswa?->nama));
        }

        $pengajuans = $this->paginateCollection($pengajuans->values(), $this->resolvePerPage($request), $request);

        return view('wali-kelas.persetujuan.index', compact(
            'rombel',
            'jurusanSingkatan',
            'rombelAktifNama',
            'totalSiswaNav',
            'menungguNav',
            'activeTab',
            'menungguTabCount',
            'disetujuiTabCount',
            'ditolakTabCount',
            'pengajuans',
            'pendingDetails'
        ));
    }

    /**
     * Batch approve all pending applications.
     */
    public function batchApprove(Request $request)
    {
        $rombel = $this->resolveRombel($request);
        $user = Auth::user();
        $guru = $user?->guru;

        $pengajuans = PengajuanPkl::whereHas('siswa', function($q) use ($rombel) {
                $q->where('rombel_id', $rombel->id);
            })
            ->whereIn('status', ['menunggu_walikelas', 'menunggu'])
            ->get();

        foreach ($pengajuans as $p) {
            $p->update(['status' => 'menunggu_kaprog']);
            DB::table('approval')->updateOrInsert(
                ['pengajuan_id' => $p->id, 'tahap' => 'walikelas'],
                [
                    'guru_id' => $guru?->id ?? 1,
                    'status' => 'disetujui',
                    'catatan' => 'Disetujui secara cepat (Batch E-Sign) oleh Wali Kelas.',
                    'diproses_pada' => now(),
                ]
            );
        }

        return redirect()->route('wali-kelas.persetujuan.index', ['tab' => 'disetujui'])
            ->with('success', 'Semua berkas pengajuan PKL berhasil ditandatangani dan diteruskan ke Kepala Program.');
    }

    /**
     * Approve PKL application from Wali Kelas level.
     */
    public function approve(Request $request, $id)
    {
        $rombel = $this->resolveRombel($request);
        $pengajuan = PublicIdentifier::resolve((string) $id, fn ($column, $value) => PengajuanPkl::where($column, $value)
            ->whereIn('status', ['menunggu_walikelas', 'menunggu'])
            ->whereHas('siswa', fn ($q) => $q->where('rombel_id', $rombel->id)));
        $user = Auth::user();
        $guru = $user?->guru;

        // Move to next step: menunggu_kaprog
        $pengajuan->update(['status' => 'menunggu_kaprog']);

        DB::table('approval')->updateOrInsert(
            ['pengajuan_id' => $pengajuan->id, 'tahap' => 'walikelas'],
            [
                'guru_id' => $guru?->id ?? 1,
                'status' => 'disetujui',
                'catatan' => $request->input('catatan', 'Disetujui oleh Wali Kelas.'),
                'diproses_pada' => now(),
            ]
        );

        return redirect()->route('wali-kelas.persetujuan.index', ['tab' => 'disetujui'])
            ->with('success', 'Pengajuan PKL berhasil disetujui dan diteruskan ke Kepala Program.');
    }

    /**
     * Reject PKL application.
     */
    public function reject(Request $request, $id)
    {
        $rombel = $this->resolveRombel($request);
        $pengajuan = PublicIdentifier::resolve((string) $id, fn ($column, $value) => PengajuanPkl::where($column, $value)
            ->whereIn('status', ['menunggu_walikelas', 'menunggu'])
            ->whereHas('siswa', fn ($q) => $q->where('rombel_id', $rombel->id)));
        $user = Auth::user();
        $guru = $user?->guru;

        $pengajuan->update(['status' => 'ditolak']);

        DB::table('approval')->updateOrInsert(
            ['pengajuan_id' => $pengajuan->id, 'tahap' => 'walikelas'],
            [
                'guru_id' => $guru?->id ?? 1,
                'status' => 'ditolak',
                'catatan' => $request->input('catatan', 'Ditolak oleh Wali Kelas.'),
                'diproses_pada' => now(),
            ]
        );

        return back()->with('success', 'Pengajuan PKL berhasil ditolak.');
    }

    /**
     * Export CSV persetujuan PKL siswa rombel aktif.
     */
    public function export(Request $request)
    {
        $rombel = $this->resolveRombel($request);
        $pengajuans = PengajuanPkl::with(['siswa', 'industri', 'penugasan.pembimbing'])
            ->whereHas('siswa', fn ($q) => $q->where('rombel_id', $rombel->id))
            ->orderByDesc('updated_at')
            ->get();

        $filename = 'Rekap_Persetujuan_PKL_' . str_replace(' ', '_', $rombel->nama_rombel ?: 'Rombel_Aktif') . '_' . date('Ymd') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($pengajuans) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['No', 'Nama Siswa', 'NISN', 'Mitra Industri', 'Bidang Usaha', 'Pembimbing', 'Status Pengajuan', 'Tanggal Mulai', 'Tanggal Selesai']);

            foreach ($pengajuans as $idx => $p) {
                $status = match ($p->status) {
                    'menunggu_walikelas', 'menunggu' => 'Menunggu Tinjauan',
                    'disetujui', 'menunggu_kaprog', 'menunggu_hubinmas' => 'Sudah Disetujui',
                    'ditolak' => 'Ditolak',
                    default => ucfirst(str_replace('_', ' ', (string) $p->status)),
                };

                fputcsv($handle, [
                    $idx + 1,
                    $this->safeCsvCell($p->siswa?->nama ?? '-'),
                    $this->safeCsvCell($p->siswa?->nisn ?? '-'),
                    $this->safeCsvCell($p->industri?->nama ?? '-'),
                    $this->safeCsvCell($p->industri?->bidang_usaha ?? '-'),
                    $this->safeCsvCell($p->penugasan?->pembimbing?->nama ?? 'Belum Ditugaskan'),
                    $this->safeCsvCell($status),
                    $this->safeCsvCell($p->tanggal_mulai?->format('Y-m-d') ?? '-'),
                    $this->safeCsvCell($p->tanggal_selesai?->format('Y-m-d') ?? '-'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

}
