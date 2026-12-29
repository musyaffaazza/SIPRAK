<?php

use App\Http\Controllers\Admin\JurusanController;
use App\Http\Controllers\Admin\RombelController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\LogAktivitasController;
use App\Http\Controllers\Admin\IndustriController;
use App\Http\Controllers\Kaprog\MuridPklController;
use App\Http\Controllers\Kaprog\PersetujuanPklController;
use App\Http\Controllers\Kaprog\LaporanPklController;
use App\Http\Controllers\WaliKelas\MuridController as WaliKelasMuridController;
use App\Http\Controllers\WaliKelas\PersetujuanController as WaliKelasPersetujuanController;
use App\Http\Controllers\WaliKelas\JurnalController as WaliKelasJurnalController;
use App\Http\Controllers\WaliKelas\AbsensiController as WaliKelasAbsensiController;
use App\Http\Controllers\Siswa\Absensi\AbsensiController as SiswaAbsensiController;
use App\Http\Controllers\Siswa\AjukanPkl\AjukanPklController;
use App\Http\Controllers\Siswa\Dashboard\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\Jurnal\JurnalController as SiswaJurnalController;
use App\Http\Controllers\Siswa\Nilai\NilaiController as SiswaNilaiController;
use App\Http\Controllers\Siswa\Profil\ProfilController as SiswaProfilController;
use App\Http\Controllers\Pembimbing\DashboardController as PembimbingDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\PrivateFileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/login', fn() => view()->exists('login') ? view('login') : view('auth.login'))->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Forgot password: show form & handle reset
Route::get('/forgot-password', function () {
    return view()->exists('forgot-password') ? view('forgot-password') : view('auth.forgot-password');
})->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'resetPassword'])
    ->middleware('throttle:5,1')
    ->name('password.reset');

Route::middleware('auth')->group(function () {
    Route::get('/files/pengajuan/{identifier}/{document}', [PrivateFileController::class, 'pengajuan'])->name('files.pengajuan');
    Route::get('/files/jurnal/{identifier}', [PrivateFileController::class, 'jurnal'])->name('files.jurnal');
    Route::get('/files/absensi/{identifier}', [PrivateFileController::class, 'absensi'])->name('files.absensi');
});

Route::prefix('admin')->name('admin.')->middleware('admin.only')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.jurusan.index'));
    Route::get('/profile', [ProfileController::class, 'showAdmin'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'updateAdmin'])->name('profile.update');

    // Jurusan
    Route::get('/jurusan', [JurusanController::class, 'index'])->name('jurusan.index');
    Route::post('/jurusan', [JurusanController::class, 'store'])->name('jurusan.store');
    Route::put('/jurusan/{id}', [JurusanController::class, 'update'])->name('jurusan.update');
    Route::delete('/jurusan/{id}', [JurusanController::class, 'destroy'])->name('jurusan.destroy');
    Route::post('/jurusan/{id}/kurikulum', [JurusanController::class, 'updateKurikulum'])->name('jurusan.updateKurikulum');
    Route::post('/jurusan/{id}/industri', [JurusanController::class, 'syncIndustri'])->name('jurusan.syncIndustri');
    Route::get('/jurusan-export', [JurusanController::class, 'export'])->name('jurusan.export');
    Route::post('/jurusan/bulk-delete', [JurusanController::class, 'bulkDelete'])->name('jurusan.bulkDelete');

    // Rombel
    Route::get('/rombel', [RombelController::class, 'index'])->name('rombel.index');
    Route::post('/rombel', [RombelController::class, 'store'])->name('rombel.store');
    Route::put('/rombel/{id}', [RombelController::class, 'update'])->name('rombel.update');
    Route::delete('/rombel/{id}', [RombelController::class, 'destroy'])->name('rombel.destroy');
    Route::get('/rombel-export', [RombelController::class, 'export'])->name('rombel.export');
    Route::post('/rombel/bulk-delete', [RombelController::class, 'bulkDelete'])->name('rombel.bulkDelete');

    // Guru
    Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');
    Route::post('/guru', [GuruController::class, 'store'])->name('guru.store');
    Route::put('/guru/{id}', [GuruController::class, 'update'])->name('guru.update');
    Route::delete('/guru/{id}', [GuruController::class, 'destroy'])->name('guru.destroy');
    Route::post('/guru/{id}/toggle-status', [GuruController::class, 'toggleStatus'])->name('guru.toggleStatus');
    Route::post('/guru/{id}/send-email', [GuruController::class, 'sendEmail'])->name('guru.sendEmail');
    Route::post('/guru/bulk-role', [GuruController::class, 'bulkRole'])->name('guru.bulkRole');
    Route::post('/guru/bulk-invite', [GuruController::class, 'bulkInvite'])->name('guru.bulkInvite');
    Route::get('/guru-export', [GuruController::class, 'export'])->name('guru.export');
    Route::post('/guru/bulk-delete', [GuruController::class, 'bulkDelete'])->name('guru.bulkDelete');

    // Siswa
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
    Route::put('/siswa/{id}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/siswa/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
    Route::post('/siswa/bulk-activate', [SiswaController::class, 'bulkActivate'])->name('siswa.bulkActivate');
    Route::post('/siswa/bulk-rombel', [SiswaController::class, 'bulkRombel'])->name('siswa.bulkRombel');
    Route::post('/siswa/invite-pending', [SiswaController::class, 'invitePending'])->name('siswa.invitePending');
    Route::get('/siswa-export', [SiswaController::class, 'export'])->name('siswa.export');
    Route::post('/siswa/bulk-delete', [SiswaController::class, 'bulkDelete'])->name('siswa.bulkDelete');

    // Industri
    Route::get('/industri', [IndustriController::class, 'index'])->name('industri.index');
    Route::post('/industri', [IndustriController::class, 'store'])->name('industri.store');
    Route::put('/industri/{id}', [IndustriController::class, 'update'])->name('industri.update');
    Route::delete('/industri/{id}', [IndustriController::class, 'destroy'])->name('industri.destroy');
    Route::post('/industri/{id}/update-kuota', [IndustriController::class, 'updateKuota'])->name('industri.updateKuota');
    Route::get('/industri-export', [IndustriController::class, 'export'])->name('industri.export');
    Route::post('/industri/bulk-delete', [IndustriController::class, 'bulkDelete'])->name('industri.bulkDelete');

    // Mapping Pembimbing
    Route::get('/mapping-pembimbing', [\App\Http\Controllers\Admin\MappingPembimbingController::class, 'index'])->name('mapping-pembimbing.index');
    Route::post('/mapping-pembimbing', [\App\Http\Controllers\Admin\MappingPembimbingController::class, 'store'])->name('mapping-pembimbing.store');
    Route::put('/mapping-pembimbing/{id}', [\App\Http\Controllers\Admin\MappingPembimbingController::class, 'update'])->name('mapping-pembimbing.update');
    Route::delete('/mapping-pembimbing/{id}', [\App\Http\Controllers\Admin\MappingPembimbingController::class, 'destroy'])->name('mapping-pembimbing.destroy');
    Route::get('/mapping-pembimbing-export', [\App\Http\Controllers\Admin\MappingPembimbingController::class, 'export'])->name('mapping-pembimbing.export');

    // Log Aktivitas
    Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])->name('log-aktivitas.index');
    Route::get('/log-aktivitas-export', [LogAktivitasController::class, 'export'])->name('log-aktivitas.export');

    // Monitoring Jurnal & Absensi
    Route::get('/jurnal/{siswa_id?}', [WaliKelasJurnalController::class, 'jurnal'])->name('jurnal.index');
    Route::get('/jurnal/{siswa_id}/pdf', [WaliKelasJurnalController::class, 'unduhJurnalPdf'])->name('jurnal.pdf');
    Route::post('/jurnal/{id}/catatan', [WaliKelasJurnalController::class, 'simpanCatatanJurnal'])->name('jurnal.catatan');
    Route::get('/absensi/{siswa_id?}', [WaliKelasAbsensiController::class, 'absensi'])->name('absensi.index');
    Route::get('/absensi/{siswa_id}/pdf', [WaliKelasAbsensiController::class, 'unduhAbsensiPdf'])->name('absensi.pdf');
});

Route::prefix('pembimbing')->name('pembimbing.')->middleware(['auth', 'role.only:pembimbing'])->group(function () {
    Route::get('/', fn () => redirect()->route('pembimbing.murid.index'));
    Route::get('/profile', [ProfileController::class, 'showPembimbing'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'updatePembimbing'])->name('profile.update');
    Route::get('/daftar-murid', [PembimbingDashboardController::class, 'index'])->name('murid.index');
    Route::get('/daftar-murid/export', [PembimbingDashboardController::class, 'exportRekap'])->name('murid.export');
    Route::get('/jurnal', [PembimbingDashboardController::class, 'jurnal'])->name('jurnal.index');
    Route::post('/jurnal/{id}/review', [PembimbingDashboardController::class, 'reviewJurnal'])->name('jurnal.review');
    Route::get('/absensi', [PembimbingDashboardController::class, 'absensi'])->name('absensi.index');
    Route::post('/absensi/{id}/verifikasi', [PembimbingDashboardController::class, 'verifyAbsensi'])->name('absensi.verifikasi');
    Route::get('/beri-nilai', [PembimbingDashboardController::class, 'nilai'])->name('nilai.index');
    Route::post('/beri-nilai', [PembimbingDashboardController::class, 'simpanNilai'])->name('nilai.store');
});

// Hubin / Hubinmas Routes
Route::prefix('hubin')->name('hubin.')->middleware(['auth', 'role.only:hubin'])->group(function () {
    Route::get('/', fn () => redirect()->route('hubin.persetujuan.index'));
    Route::get('/profile', [ProfileController::class, 'showHubin'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'updateHubin'])->name('profile.update');

    // Persetujuan Akhir PKL
    Route::get('/persetujuan', [\App\Http\Controllers\Hubin\HubinController::class, 'persetujuan'])->name('persetujuan.index');
    Route::post('/persetujuan/batch-approve', [\App\Http\Controllers\Hubin\HubinController::class, 'batchApprove'])->name('persetujuan.batch-approve');
    Route::post('/persetujuan/{id}/approve', [\App\Http\Controllers\Hubin\HubinController::class, 'approve'])->name('persetujuan.approve');
    Route::post('/persetujuan/{id}/reject', [\App\Http\Controllers\Hubin\HubinController::class, 'reject'])->name('persetujuan.reject');

    // Monitoring Siswa PKL
    Route::get('/monitoring-siswa', [\App\Http\Controllers\Hubin\HubinController::class, 'monitoring'])->name('monitoring.index');
    Route::get('/monitoring-siswa/export', [\App\Http\Controllers\Hubin\HubinController::class, 'exportMonitoring'])->name('monitoring.export');

    // Mitra Industri & MoU
    Route::get('/industri', [\App\Http\Controllers\Hubin\IndustriController::class, 'index'])->name('industri.index');
    Route::post('/industri', [\App\Http\Controllers\Hubin\IndustriController::class, 'store'])->name('industri.store');
    Route::get('/industri-export', [\App\Http\Controllers\Hubin\IndustriController::class, 'export'])->name('industri.export');
    Route::post('/industri/bulk-delete', [\App\Http\Controllers\Hubin\IndustriController::class, 'bulkDelete'])->name('industri.bulkDelete');
    Route::put('/industri/{id}', [\App\Http\Controllers\Hubin\IndustriController::class, 'update'])->name('industri.update');
    Route::patch('/industri/{id}/update-kuota', [\App\Http\Controllers\Hubin\IndustriController::class, 'updateKuota'])->name('industri.updateKuota');
    Route::post('/industri/{id}/update-kuota', [\App\Http\Controllers\Hubin\IndustriController::class, 'updateKuota']);
    Route::delete('/industri/{id}', [\App\Http\Controllers\Hubin\IndustriController::class, 'destroy'])->name('industri.destroy');

    // Rekap & Laporan Lintas Jurusan
    Route::get('/laporan', [\App\Http\Controllers\Hubin\HubinController::class, 'laporan'])->name('laporan.index');
    Route::get('/laporan/export', [\App\Http\Controllers\Hubin\HubinController::class, 'exportLaporan'])->name('laporan.export');

    // Surat & Dokumen
    Route::get('/surat', [\App\Http\Controllers\Hubin\HubinController::class, 'surat'])->name('surat.index');
    Route::get('/surat/{id}/cetak', [\App\Http\Controllers\Hubin\HubinController::class, 'cetakSurat'])->name('surat.cetak');
});

// Kaprog Routes
Route::prefix('kaprog')->name('kaprog.')->middleware(['auth', 'role.only:kaprog'])->group(function () {
    Route::get('/', fn() => redirect()->route('kaprog.murid-pkl.index'));

    // Profile
    Route::get('/profile', [ProfileController::class, 'showKaprog'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'updateKaprog'])->name('profile.update');

    // Murid PKL
    Route::get('/murid-pkl', [MuridPklController::class, 'index'])->name('murid-pkl.index');
    Route::get('/murid-pkl/export', [MuridPklController::class, 'export'])->name('murid-pkl.export');
    Route::post('/murid-pkl/store-penempatan', [MuridPklController::class, 'storePenempatan'])->name('murid-pkl.store-penempatan');
    Route::post('/murid-pkl/verifikasi', [MuridPklController::class, 'verifikasi'])->name('murid-pkl.verifikasi');

    // Persetujuan PKL
    Route::get('/persetujuan', [PersetujuanPklController::class, 'index'])->name('persetujuan.index');
    Route::get('/persetujuan/export', [PersetujuanPklController::class, 'export'])->name('persetujuan.export');
    Route::post('/persetujuan/{id}/approve', [PersetujuanPklController::class, 'approve'])->name('persetujuan.approve');
    Route::post('/persetujuan/{id}/reject', [PersetujuanPklController::class, 'reject'])->name('persetujuan.reject');
    Route::post('/persetujuan/{id}/dispensasi', [PersetujuanPklController::class, 'dispensasi'])->name('persetujuan.dispensasi');

    // Laporan PKL
    Route::get('/laporan', [LaporanPklController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [LaporanPklController::class, 'export'])->name('laporan.export');
});

// Wali Kelas Routes
Route::prefix('wali-kelas')->name('wali-kelas.')->middleware(['auth', 'role.only:wali-kelas'])->group(function () {
    Route::get('/', fn() => redirect()->route('wali-kelas.murid.index'));
    Route::get('/profile', [ProfileController::class, 'showWaliKelas'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'updateWaliKelas'])->name('profile.update');

    // Murid PKL Dashboard
    Route::get('/daftar-murid', [WaliKelasMuridController::class, 'index'])->name('murid.index');
    Route::get('/daftar-murid/export', [WaliKelasMuridController::class, 'export'])->name('murid.export');
    Route::get('/daftar-murid/cetak', [WaliKelasMuridController::class, 'cetak'])->name('murid.cetak');

    // Persetujuan PKL
    Route::get('/persetujuan', [WaliKelasPersetujuanController::class, 'persetujuan'])->name('persetujuan.index');
    Route::get('/persetujuan/export', [WaliKelasPersetujuanController::class, 'export'])->name('persetujuan.export');
    Route::get('/persetujuan/{id}', [WaliKelasPersetujuanController::class, 'showPersetujuan'])->name('persetujuan.show');
    Route::post('/persetujuan/batch-approve', [WaliKelasPersetujuanController::class, 'batchApprove'])->name('persetujuan.batch-approve');
    Route::post('/persetujuan/{id}/approve', [WaliKelasPersetujuanController::class, 'approve'])->name('persetujuan.approve');
    Route::post('/persetujuan/{id}/reject', [WaliKelasPersetujuanController::class, 'reject'])->name('persetujuan.reject');

    // Monitoring Jurnal & Absensi
    Route::get('/jurnal/export', [WaliKelasJurnalController::class, 'export'])->name('jurnal.export');
    Route::get('/jurnal/{siswa_id?}', [WaliKelasJurnalController::class, 'jurnal'])->name('jurnal.index');
    Route::get('/jurnal/{siswa_id}/pdf', [WaliKelasJurnalController::class, 'unduhJurnalPdf'])->name('jurnal.pdf');
    Route::post('/jurnal/{id}/catatan', [WaliKelasJurnalController::class, 'simpanCatatanJurnal'])->name('jurnal.catatan');
    Route::get('/absensi/export', [WaliKelasAbsensiController::class, 'export'])->name('absensi.export');
    Route::get('/absensi/{siswa_id?}', [WaliKelasAbsensiController::class, 'absensi'])->name('absensi.index');
    Route::post('/absensi/{siswa_id}/supervisi', [WaliKelasAbsensiController::class, 'simpanSupervisi'])->name('absensi.supervisi');
    Route::get('/absensi/{siswa_id}/pdf', [WaliKelasAbsensiController::class, 'unduhAbsensiPdf'])->name('absensi.pdf');
});

Route::prefix('siswa')->name('siswa.')->middleware(['auth', 'role.only:siswa'])->group(function () {
    Route::get('/', [SiswaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/ajukan-pkl', [AjukanPklController::class, 'index'])->name('ajukan-pkl');
    Route::post('/ajukan-pkl', [AjukanPklController::class, 'store'])->name('ajukan-pkl.store');
    Route::post('/ajukan-pkl/surat-balasan', [AjukanPklController::class, 'unggahSuratBalasan'])->name('ajukan-pkl.surat-balasan');
    Route::get('/ajukan-pkl/surat-pengantar', [AjukanPklController::class, 'suratPengantar'])->name('ajukan-pkl.surat-pengantar');
    Route::get('/profil', [SiswaProfilController::class, 'index'])->name('profil');
    Route::put('/profil', [SiswaProfilController::class, 'update'])->name('profil.update');
    Route::get('/jurnal', [SiswaJurnalController::class, 'index'])->name('jurnal');
    Route::get('/jurnal/tulis', [SiswaJurnalController::class, 'tulis'])->name('jurnal.tulis');
    Route::post('/jurnal', [SiswaJurnalController::class, 'store'])->name('jurnal.store');
    Route::get('/jurnal/{id}/cetak', [SiswaJurnalController::class, 'cetak'])->name('jurnal.cetak');
    Route::get('/absensi', [SiswaAbsensiController::class, 'index'])->name('absensi');
    Route::post('/absensi/hadir', [SiswaAbsensiController::class, 'hadir'])->name('absensi.hadir');
    Route::post('/absensi/izin', [SiswaAbsensiController::class, 'izin'])->name('absensi.izin');
    Route::post('/absensi/sakit', [SiswaAbsensiController::class, 'sakit'])->name('absensi.sakit');
    Route::get('/nilai', [SiswaNilaiController::class, 'index'])->name('nilai');
});


