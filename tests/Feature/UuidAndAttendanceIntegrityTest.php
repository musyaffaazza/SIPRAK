<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UuidAndAttendanceIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_guru_and_siswa_receive_uuid_and_readable_codes(): void
    {
        $guruUser = User::create([
            'username' => 'guru.uuid',
            'email' => 'guru.uuid@example.test',
            'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'guru',
            'dibuat_pada' => now(),
        ]);
        $guru = Guru::create([
            'user_id' => $guruUser->id,
            'nip' => 'NIP-UUID-001',
            'nama' => 'Guru UUID',
            'roles_list' => ['Guru'],
        ]);

        $jurusanId = DB::table('jurusan')->insertGetId([
            'kode' => 'RPL', 'nama' => 'Rekayasa Perangkat Lunak', 'singkatan' => 'RPL', 'status' => 'aktif',
        ]);
        $rombelId = DB::table('rombel')->insertGetId([
            'nama_kode' => 'XII RPL 1', 'jurusan_id' => $jurusanId, 'tahun_ajaran' => '2026/2027', 'status' => 'aktif',
        ]);
        $siswaUser = User::create([
            'username' => 'siswa.uuid',
            'email' => 'siswa.uuid@example.test',
            'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'siswa',
            'dibuat_pada' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id' => $siswaUser->id,
            'nis' => 'UUID001',
            'nisn' => 'UUIDN001',
            'nama' => 'Siswa UUID',
            'rombel_id' => $rombelId,
            'jurusan_id' => $jurusanId,
            'jenis_kelamin' => 'L',
            'status_akun' => 'aktif',
        ]);

        $this->assertMatchesRegularExpression('/^[0-9a-f-]{36}$/i', $guru->uuid);
        $this->assertMatchesRegularExpression('/^GRU-\d{6}$/', $guru->kode);
        $this->assertMatchesRegularExpression('/^[0-9a-f-]{36}$/i', $siswa->uuid);
        $this->assertMatchesRegularExpression('/^SIS-\d{6}$/', $siswa->kode);
        $this->assertSame($guru->uuid, $guru->getRouteKey());
        $this->assertSame($siswa->uuid, $siswa->getRouteKey());
    }

    public function test_student_cannot_overwrite_attendance_for_same_date(): void
    {
        $jurusanId = DB::table('jurusan')->insertGetId([
            'kode' => 'RPL', 'nama' => 'Rekayasa Perangkat Lunak', 'singkatan' => 'RPL', 'status' => 'aktif',
        ]);
        $rombelId = DB::table('rombel')->insertGetId([
            'nama_kode' => 'XII RPL 1', 'jurusan_id' => $jurusanId, 'tahun_ajaran' => '2026/2027', 'status' => 'aktif',
        ]);
        $userId = DB::table('users')->insertGetId([
            'username' => 'siswa.absensi', 'email' => 'siswa.absensi@example.test', 'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'siswa', 'dibuat_pada' => now(),
        ]);
        $siswaId = DB::table('siswa')->insertGetId([
            'user_id' => $userId, 'nis' => 'ABS001', 'nisn' => 'ABSN001', 'nama' => 'Siswa Absensi',
            'rombel_id' => $rombelId, 'jurusan_id' => $jurusanId, 'jenis_kelamin' => 'L', 'status_akun' => 'aktif',
        ]);
        $industriId = DB::table('industri')->insertGetId([
            'nama' => 'PT Absensi', 'alamat' => 'Bogor', 'kontak_nama' => 'PIC', 'kontak_no_hp' => '0812',
            'kontak_email' => 'pic@absensi.test', 'kuota' => 5, 'status' => 'aktif', 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('pengajuan_pkl')->insert([
            'uuid' => (string) \Illuminate\Support\Str::uuid7(), 'siswa_id' => $siswaId, 'industri_id' => $industriId,
            'tanggal_mulai' => now()->subDay(), 'tanggal_selesai' => now()->addMonth(), 'status' => 'disetujui',
            'dibuat_pada' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->actingAs(User::findOrFail($userId));
        $this->post(route('siswa.absensi.hadir'))->assertRedirect(route('siswa.absensi'));
        $this->post(route('siswa.absensi.hadir'))->assertSessionHasErrors('absensi');
        $this->assertDatabaseCount('absensi', 1);
        $this->assertNotNull(DB::table('absensi')->value('uuid'));
        $this->assertNotNull(DB::table('absensi')->value('kode'));
    }
}
