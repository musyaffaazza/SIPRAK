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
            ->assertSee('data-slide-pagination', false)
            ->assertSee('aria-label="Selanjutnya"', false)
            ->assertDontSee('Selanjutnya ›')
            ->assertDontSee('‹ Sebelumnya')
            ->assertDontSee('Slide 1 / 2')
            ->assertDontSee('Menampilkan')
            ->assertDontSee('Tampil:')
            ->assertSee('Siswa Bimbingan 10')
            ->assertSee('Siswa Bimbingan 04')
            ->assertDontSee('Siswa Bimbingan 03')
            ->assertDontSee('Siswa Bimbingan 01');

        // Slide 2 shows remaining 3 students (3 down to 1) while Total Bimbingan stays 10
        $pageTwo = $this->get(route('pembimbing.murid.index', ['page' => 2]));
        $pageTwo->assertOk()
            ->assertSee('aria-label="Sebelumnya"', false)
            ->assertDontSee('‹ Sebelumnya')
            ->assertDontSee('Selanjutnya ›')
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
            ->assertSee('data-slide-pagination', false)
            ->assertSee('Siswa Bimbingan 03')
            ->assertDontSee('Siswa Bimbingan 02');

        $this->get(route('pembimbing.murid.index', ['search' => 'Bimbingan 0']))
            ->assertOk()
            ->assertSee('data-slide-pagination', false)
            ->assertSee('Siswa Bimbingan 09')
            ->assertDontSee('Siswa Bimbingan 12')
            ->assertSee('Reset');
    }

    public function test_pembimbing_can_select_another_student_to_grade(): void
    {
        $user = $this->seedPembimbingWithStudents(2);
        $this->actingAs($user);
        $selectedStudentId = DB::table('siswa')->where('nama', 'Siswa Bimbingan 01')->value('id');

        $this->get(route('pembimbing.nilai.index', ['siswa_id' => $selectedStudentId]))
            ->assertOk()
            ->assertSee('Beri Nilai — Siswa Bimbingan 01');
    }

    public function test_pembimbing_jurnal_shows_student_directory_before_detail(): void
    {
        $user = $this->seedPembimbingWithStudents(2);
        $this->actingAs($user);
        $selectedStudentId = DB::table('siswa')->where('nama', 'Siswa Bimbingan 01')->value('id');

        DB::table('jurnal')->insert([
            'siswa_id' => $selectedStudentId,
            'tanggal' => '2027-01-10',
            'kegiatan' => 'Monitoring jaringan core',
            'deskripsi' => 'Melakukan pengecekan konektivitas switch core dan patching kabel.',
            'status' => 'diajukan',
            'dibuat_pada' => now(),
        ]);

        $this->get(route('pembimbing.jurnal.index'))
            ->assertOk()
            ->assertSee('Pilih Murid untuk Review Jurnal')
            ->assertSee('Buka Jurnal')
            ->assertSee('1 Menunggu Review')
            ->assertDontSee('Jurnal — Siswa Bimbingan 01');

        $this->get(route('pembimbing.jurnal.index', ['siswa_id' => $selectedStudentId]))
            ->assertOk()
            ->assertSee('Jurnal — Siswa Bimbingan 01')
            ->assertSee('Monitoring jaringan core')
            ->assertSee('Kembali ke Daftar Jurnal Murid');
    }

    public function test_pembimbing_absensi_matches_overview_and_detail_flow(): void
    {
        $user = $this->seedPembimbingWithStudents(2);
        $this->actingAs($user);
        $selectedStudentId = DB::table('siswa')->where('nama', 'Siswa Bimbingan 01')->value('id');

        DB::table('absensi')->insert([
            'siswa_id' => $selectedStudentId,
            'tanggal' => '2027-01-11',
            'status' => 'hadir',
            'jam_masuk' => '07:45:00',
            'jam_keluar' => '17:00:00',
            'keterangan' => 'Hadir tepat waktu',
            'dibuat_pada' => now(),
        ]);

        $this->get(route('pembimbing.absensi.index'))
            ->assertOk()
            ->assertSee('Rekap Absensi Siswa PKL')
            ->assertSee('Lihat Rekap Absensi')
            ->assertSee('data-slide-pagination', false);

        $this->get(route('pembimbing.absensi.index', ['siswa_id' => $selectedStudentId]))
            ->assertOk()
            ->assertSee('Rekap Absensi — Siswa Bimbingan 01')
            ->assertSee('Matriks Kehadiran Bulanan')
            ->assertSee('Daftar Detail Presensi Harian');
    }

    public function test_slide_pagination_renders_across_all_roles(): void
    {
        $pembimbing = $this->seedPembimbingWithStudents(8);

        $this->actingAs($pembimbing)
            ->get(route('pembimbing.absensi.index'))
            ->assertOk()
            ->assertSee('data-slide-pagination', false);

        $kaprogUser = User::create([
            'username' => 'kaprog.slide',
            'email' => 'kaprog.slide@example.test',
            'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'guru',
            'dibuat_pada' => now(),
        ]);
        $kaprogGuru = Guru::create([
            'user_id' => $kaprogUser->id,
            'nip' => 'NIP-KAPROG-SLIDE',
            'nama' => 'Kaprog Slide',
            'roles_list' => ['Kaprog'],
        ]);
        DB::table('jurusan')->where('kode', 'RPL')->update(['kaprog_guru_id' => $kaprogGuru->id]);

        foreach (['kaprog.murid-pkl.index', 'kaprog.penempatan-industri.index', 'kaprog.persetujuan.index'] as $routeName) {
            $this->actingAs($kaprogUser->fresh())
                ->get(route($routeName))
                ->assertOk()
                ->assertSee('data-slide-pagination', false);
        }

        $waliUser = User::create([
            'username' => 'wali.slide',
            'email' => 'wali.slide@example.test',
            'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'guru',
            'dibuat_pada' => now(),
        ]);
        $waliGuru = Guru::create([
            'user_id' => $waliUser->id,
            'nip' => 'NIP-WALI-SLIDE',
            'nama' => 'Wali Slide',
            'roles_list' => ['Wali Kelas'],
        ]);
        DB::table('rombel')->where('nama_kode', 'XII RPL 1')->update(['wali_kelas_guru_id' => $waliGuru->id]);

        foreach (['wali-kelas.murid.index', 'wali-kelas.persetujuan.index', 'wali-kelas.absensi.index'] as $routeName) {
            $this->actingAs($waliUser->fresh())
                ->get(route($routeName))
                ->assertOk()
                ->assertSee('data-slide-pagination', false);
        }
    }
}
