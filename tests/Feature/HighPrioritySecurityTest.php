<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\PengajuanPkl;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HighPrioritySecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        User::create([
            'username' => 'siswa.limit',
            'email' => 'limit@example.test',
            'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'siswa',
            'dibuat_pada' => now(),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.post'), [
                'user_id' => 'siswa.limit',
                'password' => 'wrong-password',
            ])->assertStatus(302);
        }

        $this->post(route('login.post'), [
            'user_id' => 'siswa.limit',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_wali_kelas_cannot_access_other_rombel_student_jurnal_absensi_or_pdf(): void
    {
        $jurusan = Jurusan::create([
            'kode' => 'RPL',
            'nama' => 'Rekayasa Perangkat Lunak',
            'singkatan' => 'RPL',
            'bidang' => 'IT',
        ]);

        $waliUser = User::create([
            'username' => 'wali.a',
            'email' => 'walia@example.test',
            'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'guru',
            'dibuat_pada' => now(),
        ]);
        $waliGuru = Guru::create([
            'user_id' => $waliUser->id,
            'nip' => 'NIP-WALI-A',
            'nama' => 'Wali A',
            'roles_list' => ['Wali Kelas'],
        ]);

        $rombelA = Rombel::create([
            'kode_rombel' => 'XII-RPL-1',
            'nama_kode' => 'XII RPL 1',
            'nama_rombel' => 'XII RPL 1',
            'tingkat' => 'XII',
            'jurusan_id' => $jurusan->id,
            'wali_kelas_guru_id' => $waliGuru->id,
            'jumlah_siswa' => 30,
            'tahun_ajaran' => '2026/2027',
            'semester' => 'Ganjil',
            'status' => 'aktif',
        ]);
        $rombelB = Rombel::create([
            'kode_rombel' => 'XII-RPL-2',
            'nama_kode' => 'XII RPL 2',
            'nama_rombel' => 'XII RPL 2',
            'tingkat' => 'XII',
            'jurusan_id' => $jurusan->id,
            'jumlah_siswa' => 30,
            'tahun_ajaran' => '2026/2027',
            'semester' => 'Ganjil',
            'status' => 'aktif',
        ]);

        $siswaUserB = User::create([
            'username' => 'siswa.b',
            'email' => 'siswab@example.test',
            'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'siswa',
            'dibuat_pada' => now(),
        ]);
        $siswaB = Siswa::create([
            'user_id' => $siswaUserB->id,
            'nis' => '20001',
            'nisn' => '30001',
            'nama' => 'Siswa Rombel B',
            'rombel_id' => $rombelB->id,
            'jurusan_id' => $jurusan->id,
            'jenis_kelamin' => 'L',
            'status_akun' => 'aktif',
        ]);

        $jurnalId = DB::table('jurnal')->insertGetId([
            'siswa_id' => $siswaB->id,
            'tanggal' => '2026-09-10',
            'kegiatan' => 'Setup Server',
            'deskripsi' => 'Konfigurasi server produksi dan monitoring layanan.',
            'status' => 'diajukan',
            'dibuat_pada' => now(),
        ]);

        $this->actingAs($waliUser->fresh());

        $this->get(route('wali-kelas.murid.index', ['rombel_id' => $rombelB->id]))->assertForbidden();
        $this->get(route('wali-kelas.absensi.pdf', $siswaB->id))->assertNotFound();
        $this->post(route('wali-kelas.jurnal.catatan', $jurnalId), ['catatan' => 'Cek'])->assertForbidden();
        $this->post(route('wali-kelas.absensi.supervisi', $siswaB->id), ['catatan' => 'Cek'])->assertForbidden();

        $this->assertDatabaseHas('jurnal', ['id' => $jurnalId, 'status' => 'diajukan']);
    }

    public function test_kaprog_cannot_approve_or_place_student_from_other_jurusan(): void
    {
        $jurusanRpl = Jurusan::create([
            'kode' => 'RPL',
            'nama' => 'Rekayasa Perangkat Lunak',
            'singkatan' => 'RPL',
            'bidang' => 'IT',
        ]);
        $jurusanTei = Jurusan::create([
            'kode' => 'TEI',
            'nama' => 'Teknik Elektronika Industri',
            'singkatan' => 'TEI',
            'bidang' => 'Elektronika',
        ]);

        $kaprogUser = User::create([
            'username' => 'kaprog.tei',
            'email' => 'kaprog.tei@example.test',
            'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'guru',
            'dibuat_pada' => now(),
        ]);
        $kaprogGuru = Guru::create([
            'user_id' => $kaprogUser->id,
            'nip' => 'NIP-KAPROG-TEI',
            'nama' => 'Kaprog TEI',
            'roles_list' => ['Kaprog'],
            'jurusan_id' => $jurusanTei->id,
        ]);
        $jurusanTei->update(['kaprog_guru_id' => $kaprogGuru->id]);

        $rombelRpl = Rombel::create([
            'kode_rombel' => 'XII-RPL-1',
            'nama_kode' => 'XII RPL 1',
            'nama_rombel' => 'XII RPL 1',
            'tingkat' => 'XII',
            'jurusan_id' => $jurusanRpl->id,
            'jumlah_siswa' => 30,
            'tahun_ajaran' => '2026/2027',
            'semester' => 'Ganjil',
            'status' => 'aktif',
        ]);

        $siswaUserRpl = User::create([
            'username' => 'siswa.rpl',
            'email' => 'siswa.rpl@example.test',
            'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'siswa',
            'dibuat_pada' => now(),
        ]);
        $siswaRpl = Siswa::create([
            'user_id' => $siswaUserRpl->id,
            'nis' => '20002',
            'nisn' => '30002',
            'nama' => 'Siswa RPL',
            'rombel_id' => $rombelRpl->id,
            'jurusan_id' => $jurusanRpl->id,
            'jenis_kelamin' => 'L',
            'status_akun' => 'aktif',
        ]);

        $industriId = DB::table('industri')->insertGetId([
            'nama' => 'PT Lintas Jurusan',
            'alamat' => 'Bogor',
            'kontak_nama' => 'PIC',
            'kontak_no_hp' => '0812',
            'kontak_email' => 'pic@lintas.test',
            'kuota' => 10,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('industri_jurusan')->insert(['industri_id' => $industriId, 'jurusan_id' => $jurusanTei->id]);

        $pengajuan = PengajuanPkl::create([
            'siswa_id' => $siswaRpl->id,
            'industri_id' => $industriId,
            'tanggal_mulai' => '2027-01-01',
            'tanggal_selesai' => '2027-03-31',
            'status' => 'menunggu_kaprog',
            'dibuat_pada' => now(),
        ]);

        $this->actingAs($kaprogUser->fresh());

        $this->post(route('kaprog.persetujuan.approve', $pengajuan->id))
            ->assertSessionHasErrors('pengajuan');
        $this->post(route('kaprog.persetujuan.batch-approve'), [
            'selected_ids' => [$pengajuan->id],
        ])->assertRedirect();
        $this->post(route('kaprog.murid-pkl.store-penempatan'), [
            'siswa_id' => $siswaRpl->id,
            'industri_id' => $industriId,
        ])->assertNotFound();

        $this->assertDatabaseHas('pengajuan_pkl', [
            'id' => $pengajuan->id,
            'status' => 'menunggu_kaprog',
        ]);
    }

    public function test_sensitive_document_download_requires_student_ownership_or_staff_scope(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $jurusanId = DB::table('jurusan')->insertGetId([
            'kode' => 'RPL', 'nama' => 'Rekayasa Perangkat Lunak', 'singkatan' => 'RPL', 'status' => 'aktif',
        ]);
        $rombelId = DB::table('rombel')->insertGetId([
            'nama_kode' => 'XII RPL 1', 'jurusan_id' => $jurusanId, 'tahun_ajaran' => '2026/2027', 'status' => 'aktif',
        ]);
        $studentUser = User::create([
            'username' => 'file.owner', 'email' => 'file.owner@example.test', 'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'siswa', 'dibuat_pada' => now(),
        ]);
        $student = Siswa::create([
            'user_id' => $studentUser->id, 'nis' => 'FILE001', 'nisn' => 'FILE001N', 'nama' => 'Pemilik Berkas',
            'rombel_id' => $rombelId, 'jurusan_id' => $jurusanId, 'jenis_kelamin' => 'L', 'status_akun' => 'aktif',
        ]);
        $path = 'dokumen-pkl/surat_izin_ortu/izin.pdf';
        Storage::disk('public')->put($path, 'pdf-content');
        $pengajuan = \App\Models\PengajuanPkl::create([
            'siswa_id' => $student->id, 'industri_id' => DB::table('industri')->insertGetId([
                'nama' => 'PT File', 'alamat' => 'Bogor', 'kontak_nama' => 'PIC', 'kontak_no_hp' => '0812',
                'kontak_email' => 'pic@file.test', 'kuota' => 1, 'status' => 'aktif', 'created_at' => now(), 'updated_at' => now(),
            ]), 'tanggal_mulai' => now()->toDateString(), 'tanggal_selesai' => now()->addMonth()->toDateString(),
            'surat_izin_ortu_url' => $path, 'status' => 'menunggu_walikelas', 'dibuat_pada' => now(),
        ]);

        $this->actingAs($studentUser);
        $this->get(route('files.pengajuan', [$pengajuan->uuid, 'surat_izin_ortu']))->assertOk();

        $otherUser = User::create([
            'username' => 'file.other', 'email' => 'file.other@example.test', 'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'siswa', 'dibuat_pada' => now(),
        ]);
        $this->actingAs($otherUser);
        $this->get(route('files.pengajuan', [$pengajuan->uuid, 'surat_izin_ortu']))->assertForbidden();
    }

    public function test_admin_profile_upload_validates_image_mime_and_removes_previous_avatar(): void
    {
        Storage::fake('public');

        $admin = User::create([
            'username' => 'admin',
            'email' => 'admin@example.test',
            'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'guru',
            'dibuat_pada' => now(),
        ]);

        $this->actingAs($admin);

        $pngHeader = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $firstAvatar = UploadedFile::fake()->createWithContent('avatar1.png', $pngHeader);
        $this->put(route('admin.profile.update'), ['avatar' => $firstAvatar])
            ->assertRedirect(route('admin.profile'));

        $firstPath = $admin->fresh()->avatar_url;
        Storage::disk('public')->assertExists($firstPath);

        $this->put(route('admin.profile.update'), [
            'avatar' => UploadedFile::fake()->create('payload.svg', 10, 'image/svg+xml'),
        ])->assertSessionHasErrors('avatar');

        $secondAvatar = UploadedFile::fake()->createWithContent('avatar2.png', $pngHeader);
        $this->put(route('admin.profile.update'), ['avatar' => $secondAvatar])
            ->assertRedirect(route('admin.profile'));

        $secondPath = $admin->fresh()->avatar_url;
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);
    }
}
