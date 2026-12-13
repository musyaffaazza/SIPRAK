<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PembimbingDaftarMuridPaginationTest extends TestCase
{
    use RefreshDatabase;

    private function seedPembimbingWithStudents(int $count = 10): User
    {
        $pembimbingUser = User::create([
            'username' => 'pembimbing.test',
            'email' => 'pembimbing@example.test',
            'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'guru',
            'dibuat_pada' => now(),
        ]);

        $guru = Guru::create([
            'user_id' => $pembimbingUser->id,
            'nip' => 'NIP-PEMBIMBING-1',
            'nama' => 'Guru Pembimbing Test',
            'roles_list' => ['Pembimbing'],
        ]);

        $jurusanId = DB::table('jurusan')->insertGetId([
            'kode' => 'RPL',
            'nama' => 'Rekayasa Perangkat Lunak',
            'singkatan' => 'RPL',
            'status' => 'aktif',
        ]);

        $rombelId = DB::table('rombel')->insertGetId([
            'nama_kode' => 'XII RPL 1',
            'jurusan_id' => $jurusanId,
            'tahun_ajaran' => '2026/2027',
            'status' => 'aktif',
        ]);

        $industriId = DB::table('industri')->insertGetId([
            'nama' => 'PT Mitra Slide',
            'alamat' => 'Bogor',
            'kontak_nama' => 'PIC',
            'kontak_no_hp' => '08123456789',
            'kontak_email' => 'pic@mitra.test',
            'kuota' => 50,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        for ($i = 1; $i <= $count; $i++) {
            $studentUserId = DB::table('users')->insertGetId([
                'username' => "siswa.{$i}",
                'email' => "siswa{$i}@example.test",
                'password_hash' => Hash::make('password123'),
                'tipe_akun' => 'siswa',
                'dibuat_pada' => now(),
            ]);

            $siswaId = DB::table('siswa')->insertGetId([
                'user_id' => $studentUserId,
                'nis' => str_pad((string) $i, 6, '0', STR_PAD_LEFT),
                'nisn' => '008000' . str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                'nama' => sprintf('Siswa Bimbingan %02d', $i),
                'rombel_id' => $rombelId,
                'jurusan_id' => $jurusanId,
                'jenis_kelamin' => 'L',
                'status_akun' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $pengajuanId = DB::table('pengajuan_pkl')->insertGetId([
                'siswa_id' => $siswaId,
                'industri_id' => $industriId,
                'tanggal_mulai' => '2027-01-01',
                'tanggal_selesai' => '2027-03-31',
                'status' => 'disetujui',
                'dibuat_pada' => now(),
                'created_at' => now(),
                'updated_at' => now()->addSeconds($i),
            ]);

            DB::table('pembimbing_penugasan')->insert([
                'siswa_id' => $siswaId,
                'pengajuan_id' => $pengajuanId,
                'pembimbing_guru_id' => $guru->id,
                'tanggal_mulai' => '2027-01-01',
            ]);
        }

        return $pembimbingUser->fresh();
    }

    public function test_daftar_murid_is_paginated_into_slides_and_shows_total_count(): void
    {
        $user = $this->seedPembimbingWithStudents(10);
        $this->actingAs($user);

        // Slide 1 shows newest 7 students (10 down to 4)
        $response = $this->get(route('pembimbing.murid.index'));
        $response->assertOk()
            ->assertSee('Slide 1 / 2')
            ->assertSee('Menampilkan')
            ->assertSee('1–7')
            ->assertSee('10')
            ->assertSee('Siswa Bimbingan 10')
            ->assertSee('Siswa Bimbingan 04')
            ->assertDontSee('Siswa Bimbingan 03')
            ->assertDontSee('Siswa Bimbingan 01');

        // Slide 2 shows remaining 3 students (3 down to 1) while Total Bimbingan stays 10
        $pageTwo = $this->get(route('pembimbing.murid.index', ['page' => 2]));
        $pageTwo->assertOk()
            ->assertSee('Slide 2 / 2')
            ->assertSee('8–10')
            ->assertSee('Siswa Bimbingan 03')
            ->assertSee('Siswa Bimbingan 01')
            ->assertDontSee('Siswa Bimbingan 10')
            ->assertSee('<b class="ml-2 text-2xl">10</b>', false);
    }

    public function test_search_and_per_page_work_with_slide_pagination(): void
    {
        $user = $this->seedPembimbingWithStudents(12);
        $this->actingAs($user);

        $this->get(route('pembimbing.murid.index', ['per_page' => 10]))
            ->assertOk()
            ->assertSee('Slide 1 / 2')
            ->assertSee('1–10')
            ->assertSee('Siswa Bimbingan 03')
            ->assertDontSee('Siswa Bimbingan 02');

        $this->get(route('pembimbing.murid.index', ['search' => 'Bimbingan 0']))
            ->assertOk()
            ->assertSee('Slide 1 / 2')
            ->assertSee('Siswa Bimbingan 09')
            ->assertDontSee('Siswa Bimbingan 12')
            ->assertSee('Reset');
    }
}
