<?php

use App\Http\Controllers\Admin\JurusanController;
use App\Http\Controllers\Admin\RombelController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\LogAktivitasController;
use App\Http\Controllers\Admin\IndustriController;
use App\Http\Controllers\Kaprog\MuridPklController;
use App\Http\Controllers\Kaprog\PersetujuanPklController;
use App\Http\Controllers\Kaprog\PenempatanIndustriController;
use App\Http\Controllers\Kaprog\LaporanPklController;
use App\Http\Controllers\WaliKelas\MuridController as WaliKelasMuridController;
use App\Http\Controllers\Siswa\Absensi\AbsensiController as SiswaAbsensiController;
use App\Http\Controllers\Siswa\AjukanPkl\AjukanPklController;
use App\Http\Controllers\Siswa\Dashboard\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\Jurnal\JurnalController as SiswaJurnalController;
use App\Http\Controllers\Siswa\Nilai\NilaiController as SiswaNilaiController;
use App\Http\Controllers\Siswa\Profil\ProfilController as SiswaProfilController;
use App\Http\Controllers\Pembimbing\DashboardController as PembimbingDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/login', fn() => view()->exists('login') ? view('login') : view('auth.login'))->name('login');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'user_id' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    $userId = trim($request->input('user_id'));
    $password = $request->input('password');

    $account = \App\Models\User::where('username', $userId)->orWhere('email', $userId)->first();
    if (!$account) {
        $account = \App\Models\Guru::where('nip', $userId)->orWhere('email', $userId)->with('user')->first()?->user;
    }
    if (!$account) {
        $account = \App\Models\Siswa::where(function ($query) use ($userId) {
            $query->where('nisn', $userId)->orWhere('nis', $userId)->orWhere('email', $userId);
        })->with('user')->first()?->user;
    }

    if ($account && \Illuminate\Support\Facades\Hash::check($password, $account->password_hash)) {
        \Illuminate\Support\Facades\Auth::login($account, $request->boolean('remember'));
        $request->session()->regenerate();

        $user = \Illuminate\Support\Facades\Auth::user();
        if ($user->siswa) {
            return redirect()->route('siswa.dashboard');
        }
        $guru = \App\Models\Guru::where('user_id', $user->id)->first();

        $isWaliKelas = str_contains(strtolower($user->username), 'walikelas')
            || str_contains(strtolower($user->username), 'wali')
            || ($guru && ($guru->rombelWali()->exists() || in_array('Wali Kelas', (array) $guru->roles_list)));

        $isKaprog = str_contains(strtolower($user->username), 'kaprog')
            || ($guru && ($guru->jurusanKaprog()->exists() || in_array('Kaprog', (array) $guru->roles_list)));

        if ($isWaliKelas) {
            return redirect()->route('wali-kelas.murid.index');
        }

        if ($isKaprog) {
            return redirect()->route('kaprog.murid-pkl.index');
        }

        $isPembimbing = $guru && (
            in_array('Pembimbing PKL', (array) $guru->roles_list)
            || in_array('Pembimbing', (array) $guru->roles_list)
            || \Illuminate\Support\Facades\DB::table('pembimbing_penugasan')->where('pembimbing_guru_id', $guru->id)->exists()
        );
        if ($isPembimbing) {
            return redirect()->route('pembimbing.murid.index');
        }

        // Akun administrator (akun 'admin' bawaan, atau akun non-guru) tetap
        // diarahkan ke panel admin.
        if ($user->isAdminAkun() || $guru === null) {
            return redirect()->route('admin.jurusan.index');
        }

        // Guru dengan data & role selain Wali Kelas/Kaprog (mis. Pembimbing PKL
        // atau Guru) belum punya halaman sendiri. Jangan jatuh ke panel admin.
        \Illuminate\Support\Facades\Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->withErrors([
            'user_id' => 'Akun Anda belum memiliki halaman sesuai role (Wali Kelas / Kaprog), sehingga tidak dapat mengakses panel admin. Silakan hubungi administrator.',
        ]);
    }

    return back()->withErrors(['user_id' => 'USER ID atau kata sandi salah.'])->onlyInput('user_id');
})->name('login.post');

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

// Forgot password: show form & handle reset
Route::get('/forgot-password', function () {
    return view()->exists('forgot-password') ? view('forgot-password') : view('auth.forgot-password');
})->name('password.request');

Route::post('/forgot-password', function (\Illuminate\Http\Request $request) {
    $data = $request->validate([
        'user_id' => ['required', 'string', 'max:50'],
        'current_password' => ['required', 'string'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $userId = trim($data['user_id']);
    $user = \App\Models\User::where('username', $userId)->first();
    if (!$user) {
        $user = \App\Models\Guru::where('nip', $userId)->with('user')->first()?->user;
    }
    if (!$user) {
        $user = \App\Models\Siswa::where(function ($query) use ($userId) {
            $query->where('nisn', $userId)->orWhere('nis', $userId);
        })->with('user')->first()?->user;
    }

    if (!$user) {
        return back()->withErrors(['user_id' => 'USER ID tidak ditemukan.'])->withInput();
    }

    if (!\Illuminate\Support\Facades\Hash::check($data['current_password'], $user->password_hash)) {
        return back()->withErrors(['current_password' => 'Password lama salah.'])->withInput();
    }

    $user->password_hash = \Illuminate\Support\Facades\Hash::make($data['password']);
    $user->save();

    return redirect()->route('login')->with('success', 'Kata sandi berhasil diubah. Silakan login dengan kata sandi baru.');
})->name('password.reset');

Route::prefix('admin')->name('admin.')->middleware('admin.only')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.jurusan.index'));
    Route::get('/profile', function () {
        $user = \Illuminate\Support\Facades\Auth::user();
        return view('admin.profile.index', compact('user'));
    })->name('profile');
    Route::put('/profile', function (\Illuminate\Http\Request $request) {
        $user = \Illuminate\Support\Facades\Auth::user();
        $data = $request->validate([
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        if (!empty($data['password'])) {
            $user->password_hash = \Illuminate\Support\Facades\Hash::make($data['password']);
        }
        if ($request->hasFile('avatar')) {
            if ($user->avatar_url) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar_url);
            }
            $user->avatar_url = $request->file('avatar')->store('profile', 'public');
        }
        $user->save();
        return redirect()->route('admin.profile')->with('success', 'Profil berhasil diperbarui.');
    })->name('profile.update');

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
    Route::get('/jurnal/{siswa_id?}', [WaliKelasMuridController::class, 'jurnal'])->name('jurnal.index');
    Route::post('/jurnal/{id}/catatan', [WaliKelasMuridController::class, 'simpanCatatanJurnal'])->name('jurnal.catatan');
    Route::get('/absensi/{siswa_id?}', [WaliKelasMuridController::class, 'absensi'])->name('absensi.index');
    Route::get('/absensi/{siswa_id}/pdf', [WaliKelasMuridController::class, 'unduhAbsensiPdf'])->name('absensi.pdf');

    // Dapodik Sync
    Route::post('/dapodik/sync', fn() => redirect()->back()->with('success', 'Sinkronisasi data berhasil!'))->name('dapodik.sync');
});

Route::prefix('pembimbing')->name('pembimbing.')->middleware(['auth', 'role.only:pembimbing'])->group(function () {
    Route::get('/', fn () => redirect()->route('pembimbing.murid.index'));
    Route::get('/daftar-murid', [PembimbingDashboardController::class, 'index'])->name('murid.index');
    Route::get('/daftar-murid/export', [PembimbingDashboardController::class, 'exportRekap'])->name('murid.export');
    Route::get('/jurnal', [PembimbingDashboardController::class, 'jurnal'])->name('jurnal.index');
    Route::post('/jurnal/{id}/review', [PembimbingDashboardController::class, 'reviewJurnal'])->name('jurnal.review');
    Route::get('/absensi', [PembimbingDashboardController::class, 'absensi'])->name('absensi.index');
    Route::post('/absensi/{id}/verifikasi', [PembimbingDashboardController::class, 'verifyAbsensi'])->name('absensi.verifikasi');
    Route::get('/beri-nilai', [PembimbingDashboardController::class, 'nilai'])->name('nilai.index');
    Route::post('/beri-nilai', [PembimbingDashboardController::class, 'simpanNilai'])->name('nilai.store');
});

// Kaprog Routes
Route::prefix('kaprog')->name('kaprog.')->middleware(['auth', 'role.only:kaprog'])->group(function () {
    Route::get('/', fn() => redirect()->route('kaprog.murid-pkl.index'));

    // Profile
    Route::get('/profile', function () {
        $user = \Illuminate\Support\Facades\Auth::user();
        return view('kaprog.profile.index', compact('user'));
    })->name('profile');
    Route::put('/profile', function (\Illuminate\Http\Request $request) {
        $user = \Illuminate\Support\Facades\Auth::user();
        $data = $request->validate([
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        if (!empty($data['password'])) {
            $user->password_hash = \Illuminate\Support\Facades\Hash::make($data['password']);
        }
        if ($request->hasFile('avatar')) {
            if ($user->avatar_url) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar_url);
            }
            $user->avatar_url = $request->file('avatar')->store('profile', 'public');
        }
        $user->save();

        return redirect()->route('kaprog.profile')->with('success', 'Profil berhasil diperbarui.');
    })->name('profile.update');

    // Murid PKL
    Route::get('/murid-pkl', [MuridPklController::class, 'index'])->name('murid-pkl.index');
    Route::get('/murid-pkl/export', [MuridPklController::class, 'export'])->name('murid-pkl.export');
    Route::post('/murid-pkl/store-penempatan', [MuridPklController::class, 'storePenempatan'])->name('murid-pkl.store-penempatan');
    Route::post('/murid-pkl/verifikasi', [MuridPklController::class, 'verifikasi'])->name('murid-pkl.verifikasi');

    // Persetujuan PKL
    Route::get('/persetujuan', [PersetujuanPklController::class, 'index'])->name('persetujuan.index');
    Route::get('/persetujuan/export', [PersetujuanPklController::class, 'export'])->name('persetujuan.export');
    Route::post('/persetujuan/batch-approve', [PersetujuanPklController::class, 'batchApprove'])->name('persetujuan.batch-approve');
    Route::post('/persetujuan/{id}/approve', [PersetujuanPklController::class, 'approve'])->name('persetujuan.approve');
    Route::post('/persetujuan/{id}/reject', [PersetujuanPklController::class, 'reject'])->name('persetujuan.reject');
    Route::post('/persetujuan/{id}/dispensasi', [PersetujuanPklController::class, 'dispensasi'])->name('persetujuan.dispensasi');

    // Penempatan Industri
    Route::get('/penempatan-industri', [PenempatanIndustriController::class, 'index'])->name('penempatan-industri.index');
    Route::post('/penempatan-industri', [PenempatanIndustriController::class, 'store'])->name('penempatan-industri.store');
    Route::get('/penempatan-industri/export', [PenempatanIndustriController::class, 'export'])->name('penempatan-industri.export');

    // Laporan PKL
    Route::get('/laporan', [LaporanPklController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [LaporanPklController::class, 'export'])->name('laporan.export');
});

// Wali Kelas Routes
Route::prefix('wali-kelas')->name('wali-kelas.')->middleware(['auth', 'role.only:wali-kelas'])->group(function () {
    Route::get('/', fn() => redirect()->route('wali-kelas.murid.index'));

    // Murid PKL Dashboard
    Route::get('/daftar-murid', [WaliKelasMuridController::class, 'index'])->name('murid.index');
    Route::get('/daftar-murid/export', [WaliKelasMuridController::class, 'export'])->name('murid.export');
    Route::get('/daftar-murid/cetak', [WaliKelasMuridController::class, 'cetak'])->name('murid.cetak');

    // Persetujuan PKL
    Route::get('/persetujuan', [WaliKelasMuridController::class, 'persetujuan'])->name('persetujuan.index');
    Route::get('/persetujuan/{id}', [WaliKelasMuridController::class, 'showPersetujuan'])->name('persetujuan.show');
    Route::post('/persetujuan/batch-approve', [WaliKelasMuridController::class, 'batchApprove'])->name('persetujuan.batch-approve');
    Route::post('/persetujuan/{id}/approve', [WaliKelasMuridController::class, 'approve'])->name('persetujuan.approve');
    Route::post('/persetujuan/{id}/reject', [WaliKelasMuridController::class, 'reject'])->name('persetujuan.reject');

    // Monitoring Jurnal & Absensi
    Route::get('/jurnal/{siswa_id?}', [WaliKelasMuridController::class, 'jurnal'])->name('jurnal.index');
    Route::post('/jurnal/{id}/catatan', [WaliKelasMuridController::class, 'simpanCatatanJurnal'])->name('jurnal.catatan');
    Route::get('/absensi/{siswa_id?}', [WaliKelasMuridController::class, 'absensi'])->name('absensi.index');
    Route::post('/absensi/{siswa_id}/supervisi', [WaliKelasMuridController::class, 'simpanSupervisi'])->name('absensi.supervisi');
    Route::get('/absensi/{siswa_id}/pdf', [WaliKelasMuridController::class, 'unduhAbsensiPdf'])->name('absensi.pdf');
});

Route::prefix('siswa')->name('siswa.')->middleware('auth')->group(function () {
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


