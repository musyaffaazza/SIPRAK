<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SiswaJurnalAbsensiGateTest extends TestCase
{
    use RefreshDatabase;

    private function createPlacedStudent(): array
    {
        $jurusanId = DB::table('jurusan')->insertGetId([
            'kode' => 'RPL', 'nama' => 'Rekayasa Perangkat Lunak', 'singkatan' => 'RPL', 'status' => 'aktif',
        ]);
        $rombelId = DB::table('rombel')->insertGetId([
            'nama_kode' => 'XII RPL 1', 'jurusan_id' => $jurusanId, 'tahun_ajaran' => '2026/2027', 'status' => 'aktif',
        ]);
        $userId = DB::table('users')->insertGetId([
            'username' => 'naura', 'email' => 'naura@example.test', 'password_hash' => Hash::make('password'),
            'tipe_akun' => 'siswa', 'dibuat_pada' => now(),
        ]);
        $siswaId = DB::table('siswa')->insertGetId([
            'user_id' => $userId, 'nis' => '123458', 'nisn' => '987656', 'nama' => 'Naura',
            'rombel_id' => $rombelId, 'jurusan_id' => $jurusanId, 'jenis_kelamin' => 'P', 'status_akun' => 'aktif',
        ]);
        $industriId = DB::table('industri')->insertGetId([
            'nama' => 'PT Contoh', 'alamat' => 'Bogor', 'kontak_nama' => 'PIC', 'kontak_no_hp' => '0812',
            'kontak_email' => 'pic@contoh.test', 'kuota' => 10, 'status' => 'aktif',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('pengajuan_pkl')->insert([
            'siswa_id' => $siswaId, 'industri_id' => $industriId, 'tanggal_mulai' => now()->subDays(10)->toDateString(),
            'tanggal_selesai' => now()->addDays(60)->toDateString(), 'status' => 'disetujui', 'dibuat_pada' => now(),
            'created_at' => now(), 'updated_at' => now(),
        ]);

        return [User::findOrFail($userId), $siswaId];
    }

    public function test_student_must_have_absensi_hadir_to_write_new_jurnal(): void
    {
        [$user, $siswaId] = $this->createPlacedStudent();
        $today = now()->toDateString();
        $this->actingAs($user);

        // Belum absen
        $this->get(route('siswa.jurnal'))->assertOk()->assertSee('disabled', false);
        $this->get(route('siswa.jurnal.tulis', ['baru' => 1]))->assertRedirect(route('siswa.jurnal'));
        $this->post(route('siswa.jurnal.store'), [
            'tanggal' => $today,
            'kegiatan' => 'Tes',
            'deskripsi' => str_repeat('a', 60),
        ])->assertRedirect(route('siswa.jurnal'));
        $this->assertDatabaseCount('jurnal', 0);

        // Sakit & izin
        foreach (['sakit', 'izin'] as $status) {
            DB::table('absensi')->updateOrInsert(
                ['siswa_id' => $siswaId, 'tanggal' => $today],
                ['status' => $status, 'dibuat_pada' => now()]
            );
            $this->get(route('siswa.jurnal'))->assertOk()->assertSee("status absensi Anda {$status}.");
            $this->get(route('siswa.jurnal.tulis', ['baru' => 1]))->assertRedirect(route('siswa.jurnal'));
            $this->post(route('siswa.jurnal.store'), [
                'tanggal' => $today,
                'kegiatan' => 'Tes',
                'deskripsi' => str_repeat('a', 60),
            ])->assertRedirect(route('siswa.jurnal'));
            $this->assertDatabaseCount('jurnal', 0);
        }

        // Hadir tanpa jurnal => Perlu Diisi (Tertunda) = 1 Hari
        DB::table('absensi')->updateOrInsert(
            ['siswa_id' => $siswaId, 'tanggal' => $today],
            ['status' => 'hadir', 'jam_masuk' => '08:00:00', 'dibuat_pada' => now()]
        );
        DB::table('jurnal')->insert([
            'siswa_id' => $siswaId,
            'tanggal' => now()->subDays(4)->toDateString(),
            'kegiatan' => 'Jurnal Lama Tanggal 19',
            'deskripsi' => str_repeat('x', 60),
            'status' => 'diajukan',
            'dibuat_pada' => now()->subDays(4),
        ]);

        // Hadir hari ini tanpa jurnal => belum tertunda (baru tertunda keesokan harinya)
        $this->get(route('siswa.jurnal'))
            ->assertOk()
            ->assertSee(route('siswa.jurnal.tulis', ['baru' => 1]), false)
            ->assertViewHas('tertundaCount', 0);

        $this->get(route('siswa.jurnal.tulis', ['baru' => 1]))
            ->assertOk()
            ->assertDontSee('name="id"', false)
            ->assertDontSee('Jurnal Lama Tanggal 19');

        $this->post(route('siswa.jurnal.store'), [
            'tanggal' => $today,
            'kegiatan' => 'Belajar Laravel',
            'deskripsi' => str_repeat('a', 60),
        ])->assertRedirect(route('siswa.jurnal'));

        $this->assertDatabaseCount('jurnal', 2);
        $this->assertDatabaseHas('jurnal', ['siswa_id' => $siswaId, 'tanggal' => now()->subDays(4)->toDateString(), 'kegiatan' => 'Jurnal Lama Tanggal 19']);
        $this->assertDatabaseHas('jurnal', ['siswa_id' => $siswaId, 'tanggal' => $today, 'kegiatan' => 'Belajar Laravel']);
        $this->get(route('siswa.jurnal'))
            ->assertOk()
            ->assertViewHas('tertundaCount', 0)
            ->assertDontSee('Lengkapi Jurnal');

        // Hadir kemarin tanpa jurnal => baru masuk Perlu Diisi (Tertunda) = 1 Hari
        $yesterday = now()->subDay()->toDateString();
        DB::table('absensi')->insert(['siswa_id' => $siswaId, 'tanggal' => $yesterday, 'status' => 'hadir', 'jam_masuk' => '08:00:00', 'dibuat_pada' => now()]);
        $this->get(route('siswa.jurnal'))
            ->assertOk()
            ->assertViewHas('tertundaCount', 1)
            ->assertSee('Lengkapi Jurnal')
            ->assertSee(route('siswa.jurnal.tulis', ['tanggal' => $yesterday, 'baru' => 1]));

        // Jika kemarin ada draft, tetap dihitung 1 hari tertunda (tidak dobel) dan link mengarah ke edit draft
        $draftId = DB::table('jurnal')->insertGetId([
            'siswa_id' => $siswaId,
            'tanggal' => $yesterday,
            'kegiatan' => 'Draft Kemarin',
            'deskripsi' => str_repeat('d', 20),
            'status' => 'draft',
            'dibuat_pada' => now()->subDay(),
        ]);
        $this->get(route('siswa.jurnal'))
            ->assertOk()
            ->assertViewHas('tertundaCount', 1)
            ->assertSee('Lanjutkan')
            ->assertSee(route('siswa.jurnal.tulis', ['id' => $draftId, 'tanggal' => $yesterday]));
    }
}
