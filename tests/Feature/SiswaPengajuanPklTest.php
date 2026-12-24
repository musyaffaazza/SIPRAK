<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SiswaPengajuanPklTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_without_placement_cannot_access_journal_or_attendance_features(): void
    {
        $jurusanId = DB::table('jurusan')->insertGetId([
            'kode' => 'RPL', 'nama' => 'Rekayasa Perangkat Lunak', 'singkatan' => 'RPL', 'status' => 'aktif',
        ]);
        $rombelId = DB::table('rombel')->insertGetId([
            'nama_kode' => 'XII RPL 1', 'jurusan_id' => $jurusanId, 'tahun_ajaran' => '2026/2027', 'status' => 'aktif',
        ]);
        $userId = DB::table('users')->insertGetId([
            'username' => 'belum.pkl', 'email' => 'belum.pkl@example.test', 'password_hash' => Hash::make('password'),
            'tipe_akun' => 'siswa', 'dibuat_pada' => now(),
        ]);
        $siswaId = DB::table('siswa')->insertGetId([
            'user_id' => $userId, 'nis' => '123457', 'nisn' => '987655', 'nama' => 'Belum PKL',
            'rombel_id' => $rombelId, 'jurusan_id' => $jurusanId, 'jenis_kelamin' => 'L', 'status_akun' => 'aktif',
        ]);

        $this->actingAs(\App\Models\User::find($userId));

        $this->get(route('siswa.dashboard'))
            ->assertOk()
            ->assertDontSee('Persentase Kehadiran')
            ->assertDontSee('Status Jurnal Harian')
            ->assertDontSee('Absensi Hari Ini');

        $this->get(route('siswa.ajukan-pkl'))
            ->assertOk()
            ->assertSee('id="cari-industri"', false)
            ->assertSee('Cari nama, bidang, atau lokasi...');

        $industriId = DB::table('industri')->insertGetId([
            'nama' => 'PT Menunggu', 'alamat' => 'Bogor', 'kontak_nama' => 'PIC', 'kontak_no_hp' => '0812',
            'kontak_email' => 'pic@menunggu.test', 'kuota' => 10, 'status' => 'aktif',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('pengajuan_pkl')->insert([
            'siswa_id' => $siswaId, 'industri_id' => $industriId, 'tanggal_mulai' => '2027-01-01',
            'tanggal_selesai' => '2027-03-31', 'status' => 'menunggu_walikelas', 'dibuat_pada' => now(),
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->get(route('siswa.ajukan-pkl'))
            ->assertOk()
            ->assertSee('Status Pengajuan')
            ->assertSee('btn-open-detail-formulir', false)
            ->assertSee('modal-detail-formulir', false)
            ->assertDontSee('id="form-ajukan-pkl"');

        $this->get(route('siswa.jurnal'))
            ->assertOk()
            ->assertSee('data-placement-alert', false)
            ->assertSee('Akses Jurnal Terkunci')
            ->assertSee('Silakan ajukan tempat PKL terlebih dahulu agar fitur pencatatan jurnal harian dapat diaktifkan.');

        $this->get(route('siswa.absensi'))
            ->assertOk()
            ->assertSee('data-placement-alert', false)
            ->assertSee('Akses Presensi Terkunci')
            ->assertSee('Presensi belum tersedia')
            ->assertSee('Silakan ajukan tempat PKL terlebih dahulu agar fitur pencatatan presensi harian dapat diaktifkan.');

        $this->get(route('siswa.nilai'))
            ->assertOk()
            ->assertSee('Belum ada penempatan industri')
            ->assertDontSee('PT Menunggu')
            ->assertDontSee('Mitra Resmi SIPRAK')
            ->assertDontSee('Durasi PKL: 4 Bulan');

        $this->get(route('siswa.jurnal.tulis'))
            ->assertRedirect(route('siswa.jurnal'))
            ->assertSessionHas('info', 'Silakan ajukan tempat PKL terlebih dahulu.');

        $this->post(route('siswa.absensi.hadir'))
            ->assertRedirect(route('siswa.absensi'))
            ->assertSessionHas('info', 'Silakan ajukan tempat PKL terlebih dahulu.');
        $this->post(route('siswa.absensi.izin'))
            ->assertRedirect(route('siswa.absensi'));
        $this->post(route('siswa.absensi.sakit'))
            ->assertRedirect(route('siswa.absensi'));

        $this->assertDatabaseMissing('absensi', ['siswa_id' => $siswaId]);
    }

    public function test_approved_student_sees_read_only_status_and_cannot_resubmit(): void
    {
        $jurusanId = DB::table('jurusan')->insertGetId([
            'kode' => 'RPL', 'nama' => 'Rekayasa Perangkat Lunak', 'singkatan' => 'RPL', 'status' => 'aktif',
        ]);
        $rombelId = DB::table('rombel')->insertGetId([
            'nama_kode' => 'XII RPL 1', 'jurusan_id' => $jurusanId, 'tahun_ajaran' => '2026/2027', 'status' => 'aktif',
        ]);
        $userId = DB::table('users')->insertGetId([
            'username' => 'siswa.test', 'email' => 'siswa.test@example.test', 'password_hash' => Hash::make('password'),
            'tipe_akun' => 'siswa', 'dibuat_pada' => now(),
        ]);
        $siswaId = DB::table('siswa')->insertGetId([
            'user_id' => $userId, 'nis' => '123456', 'nisn' => '987654', 'nama' => 'Siswa Test',
            'rombel_id' => $rombelId, 'jurusan_id' => $jurusanId, 'jenis_kelamin' => 'L', 'status_akun' => 'aktif',
        ]);
        $industriId = DB::table('industri')->insertGetId([
            'nama' => 'PT Test', 'alamat' => 'Bogor', 'latitude' => -6.4, 'longitude' => 106.8,
            'radius_meter' => 100, 'kontak_nama' => 'PIC', 'kontak_no_hp' => '0812', 'kontak_email' => 'pic@test.invalid',
            'kuota' => 10, 'status' => 'aktif', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $pengajuanId = DB::table('pengajuan_pkl')->insertGetId([
            'siswa_id' => $siswaId, 'industri_id' => $industriId, 'tanggal_mulai' => '2027-01-01',
            'tanggal_selesai' => '2027-03-31', 'status' => 'disetujui', 'dibuat_pada' => now(),
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->actingAs(\App\Models\User::find($userId));

        $this->get(route('siswa.dashboard'))
            ->assertOk()
            ->assertSee('Persentase Kehadiran')
            ->assertSee('Status Jurnal Harian')
            ->assertSee('Absensi Hari Ini');

        $this->get(route('siswa.nilai'))
            ->assertOk()
            ->assertSee('PT Test')
            ->assertSee('Mitra Resmi SIPRAK');

        DB::table('absensi')->insert([
            ['siswa_id' => $siswaId, 'tanggal' => now()->toDateString(), 'status' => 'hadir', 'jam_masuk' => '08:00:00', 'dibuat_pada' => now()],
            ['siswa_id' => $siswaId, 'tanggal' => '2027-01-01', 'status' => 'hadir', 'jam_masuk' => '08:00:00', 'dibuat_pada' => now()],
        ]);

        $this->get(route('siswa.jurnal'))
            ->assertOk()
            ->assertSee(route('siswa.jurnal.tulis', ['baru' => 1]), false);

        $this->post(route('siswa.jurnal.store'), [
            'tanggal' => '2027-01-01',
            'kegiatan' => 'Konfigurasi VLAN switch core',
            'deskripsi' => 'Mengonfigurasi VLAN pada switch core, menguji konektivitas jaringan, dan mendokumentasikan hasil pengujian.',
        ])->assertRedirect(route('siswa.jurnal'));

        $this->assertDatabaseHas('jurnal', [
            'siswa_id' => $siswaId,
            'kegiatan' => 'Konfigurasi VLAN switch core',
            'deskripsi' => 'Mengonfigurasi VLAN pada switch core, menguji konektivitas jaringan, dan mendokumentasikan hasil pengujian.',
        ]);

        $journalId = DB::table('jurnal')->where('siswa_id', $siswaId)->value('id');
        $this->get(route('siswa.jurnal.tulis', ['id' => $journalId, 'tanggal' => '2027-01-01']))
            ->assertOk()
            ->assertSee('Judul Kegiatan')
            ->assertSee('Rincian Aktivitas')
            ->assertSee('Foto Dokumentasi Kegiatan');

        $this->get(route('siswa.ajukan-pkl'))
            ->assertOk()
            ->assertSee('modal-detail-formulir')
            ->assertDontSee('id="form-ajukan-pkl"');

        $this->post(route('siswa.ajukan-pkl.store'), [
            'industri_id' => $industriId,
            'tanggal_mulai' => '2027-02-01',
            'tanggal_selesai' => '2027-04-30',
        ])->assertRedirect(route('siswa.ajukan-pkl', ['status' => 1]));

        $this->assertDatabaseHas('pengajuan_pkl', [
            'id' => $pengajuanId, 'status' => 'disetujui', 'tanggal_mulai' => '2027-01-01',
        ]);
    }

    public function test_berkas_persyaratan_validation_and_wali_kelas_preview(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $jurusanId = DB::table('jurusan')->insertGetId([
            'kode' => 'RPL', 'nama' => 'Rekayasa Perangkat Lunak', 'singkatan' => 'RPL', 'status' => 'aktif',
        ]);
        $rombelId = DB::table('rombel')->insertGetId([
            'nama_kode' => 'XII RPL 2', 'jurusan_id' => $jurusanId, 'tahun_ajaran' => '2026/2027', 'status' => 'aktif',
        ]);
        $roleWaliId = DB::table('role')->insertGetId(['nama_role' => 'WaliKelas']);
        $waliUserId = DB::table('users')->insertGetId([
            'username' => 'wali.test', 'email' => 'wali@example.test', 'password_hash' => Hash::make('password'),
            'tipe_akun' => 'guru', 'dibuat_pada' => now(),
        ]);
        $guruId = DB::table('guru')->insertGetId([
            'user_id' => $waliUserId, 'nip' => '19800101', 'nama' => 'Wali Test', 'status_akun' => 'aktif',
        ]);
        DB::table('guru_role')->insert(['guru_id' => $guruId, 'role_id' => $roleWaliId]);
        DB::table('rombel')->where('id', $rombelId)->update(['wali_kelas_guru_id' => $guruId]);

        $siswaUserId = DB::table('users')->insertGetId([
            'username' => 'siswa.berkas', 'email' => 'berkas@example.test', 'password_hash' => Hash::make('password'),
            'tipe_akun' => 'siswa', 'dibuat_pada' => now(),
        ]);
        $siswaId = DB::table('siswa')->insertGetId([
            'user_id' => $siswaUserId, 'nis' => '111222', 'nisn' => '333444', 'nama' => 'Siswa Berkas',
            'rombel_id' => $rombelId, 'jurusan_id' => $jurusanId, 'jenis_kelamin' => 'L', 'status_akun' => 'aktif',
        ]);
        $industriId = DB::table('industri')->insertGetId([
            'nama' => 'PT Berkas', 'alamat' => 'Bogor', 'kontak_nama' => 'PIC', 'kontak_no_hp' => '0812',
            'kontak_email' => 'pic@berkas.test', 'kuota' => 5, 'status' => 'aktif',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->actingAs(\App\Models\User::find($siswaUserId));

        // 1. Submitting without the 3 required PDFs must fail (portfolio stays optional)
        $this->post(route('siswa.ajukan-pkl.store'), [
            'action' => 'ajukan',
            'industri_id' => $industriId,
            'tanggal_mulai' => '2027-01-01',
            'tanggal_selesai' => '2027-06-30',
        ])->assertSessionHasErrors(['surat_izin_ortu', 'surat_kesediaan_dudi', 'pakta_integritas'])
          ->assertSessionDoesntHaveErrors(['portofolio']);

        // 2. Draft save works without any files
        $this->post(route('siswa.ajukan-pkl.store'), [
            'action' => 'draft',
            'industri_id' => $industriId,
            'tanggal_mulai' => '2027-01-01',
            'tanggal_selesai' => '2027-06-30',
        ])->assertRedirect(route('siswa.ajukan-pkl'));

        // 3. Submitting with the 3 required PDFs and no portfolio succeeds
        $this->post(route('siswa.ajukan-pkl.store'), [
            'action' => 'ajukan',
            'industri_id' => $industriId,
            'tanggal_mulai' => '2027-01-01',
            'tanggal_selesai' => '2027-06-30',
            'surat_izin_ortu' => \Illuminate\Http\UploadedFile::fake()->create('izin.pdf', 100, 'application/pdf'),
            'surat_kesediaan_dudi' => \Illuminate\Http\UploadedFile::fake()->create('mou.pdf', 100, 'application/pdf'),
            'pakta_integritas' => \Illuminate\Http\UploadedFile::fake()->create('pakta.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('siswa.ajukan-pkl', ['status' => 1]));

        $pengajuan = \App\Models\PengajuanPkl::where('siswa_id', $siswaId)->firstOrFail();
        $this->assertNotNull($pengajuan->surat_izin_ortu_url);
        $this->assertNotNull($pengajuan->surat_kesediaan_dudi_url);
        $this->assertNotNull($pengajuan->pakta_integritas_url);
        $this->assertNull($pengajuan->portofolio_url);

        // 4. Wali kelas detail page renders real file links & optional status for portfolio
        $this->actingAs(\App\Models\User::find($waliUserId));
        $this->get(route('wali-kelas.persetujuan.show', $pengajuan->id))
            ->assertOk()
            ->assertSee('Berkas Wajib Lengkap (3/3)')
            ->assertSee(route('files.pengajuan', [$pengajuan->uuid, 'surat_izin_ortu']), false)
            ->assertSee(route('files.pengajuan', [$pengajuan->uuid, 'surat_kesediaan_dudi']), false)
            ->assertSee(route('files.pengajuan', [$pengajuan->uuid, 'pakta_integritas']), false)
            ->assertSee('Tidak Dilampirkan');

        // 5. After Wali Kelas approves, Kaprog persetujuan page includes the 4 real berkas & view URLs
        $this->post(route('wali-kelas.persetujuan.approve', $pengajuan->id))
            ->assertRedirect(route('wali-kelas.persetujuan.index', ['tab' => 'disetujui']));

        $roleKaprogId = DB::table('role')->insertGetId(['nama_role' => 'Kaprog']);
        $kaprogUserId = DB::table('users')->insertGetId([
            'username' => 'kaprog.test', 'email' => 'kaprog@example.test', 'password_hash' => Hash::make('password'),
            'tipe_akun' => 'guru', 'dibuat_pada' => now(),
        ]);
        $kaprogGuruId = DB::table('guru')->insertGetId([
            'user_id' => $kaprogUserId, 'nip' => '19800202', 'nama' => 'Kaprog Test', 'status_akun' => 'aktif',
        ]);
        DB::table('guru_role')->insert(['guru_id' => $kaprogGuruId, 'role_id' => $roleKaprogId]);
        DB::table('jurusan')->where('id', $jurusanId)->update(['kaprog_guru_id' => $kaprogGuruId]);

        $this->actingAs(\App\Models\User::find($kaprogUserId));
        $this->get(route('kaprog.persetujuan.index'))
            ->assertOk()
            ->assertSee('Formulir 1A: Surat Izin Orang Tua')
            ->assertSee('Surat Kesediaan Menerima dari DUDI (MoU)')
            ->assertSee('Pakta Integritas Siswa & Komitmen K3')
            ->assertSee('Curriculum Vitae & Portofolio Siswa')
            ->assertSee(basename($pengajuan->surat_izin_ortu_url))
            ->assertSee('3 Dokumen');
    }
}
