<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SiswaPengajuanPklTest extends TestCase
{
    use RefreshDatabase;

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
}
