<?php

namespace Tests\Feature;

use App\Models\Industri;
use App\Models\Jurusan;
use App\Models\PengajuanPkl;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HubinPagesTest extends TestCase
{
    use RefreshDatabase;

    private function createHubinUser(): User
    {
        return User::create([
            'username' => 'hubin',
            'email' => 'hubin@smkn1gunungputri.sch.id',
            'password_hash' => Hash::make('password'),
            'tipe_akun' => 'guru',
            'dibuat_pada' => now(),
        ]);
    }

    public function test_all_hubin_pages_render_successfully(): void
    {
        $user = $this->createHubinUser();
        $jurusan = Jurusan::create([
            'kode' => 'RPL',
            'nama' => 'Rekayasa Perangkat Lunak',
            'singkatan' => 'RPL',
            'status' => 'aktif',
        ]);
        $rombel = Rombel::create([
            'jurusan_id' => $jurusan->id,
            'nama_rombel' => 'XII RPL 1',
            'nama_kode' => 'XII RPL 1',
            'tingkat' => 'XII',
            'tahun_ajaran' => '2026/2027',
            'status' => 'aktif',
        ]);
        $siswaUser = User::create([
            'username' => 'siswa_hubin_test',
            'email' => 'siswahubin@smkn1gunungputri.sch.id',
            'password_hash' => Hash::make('password'),
            'tipe_akun' => 'siswa',
            'dibuat_pada' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id' => $siswaUser->id,
            'jurusan_id' => $jurusan->id,
            'rombel_id' => $rombel->id,
            'nama' => 'Siswa Hubin Test',
            'nisn' => '0099887766',
            'nis' => '123456',
            'jenis_kelamin' => 'L',
            'status_pkl' => 'Menunggu Konfirmasi',
        ]);
        $industri = Industri::create([
            'nama' => 'PT Mitra Contoh',
            'bidang_usaha' => 'Teknologi Informasi',
            'alamat' => 'Jl. Raya Gunungputri No. 1',
            'wilayah' => 'Bogor',
            'kontak_nama' => 'Budi HRD',
            'kontak_no_hp' => '081234567890',
            'kontak_email' => 'hrd@mitracontoh.co.id',
            'kuota' => 10,
            'status' => 'aktif',
            'mou_berlaku_sampai' => now()->addMonths(6),
        ]);
        $pengajuan = PengajuanPkl::create([
            'siswa_id' => $siswa->id,
            'industri_id' => $industri->id,
            'tanggal_mulai' => now(),
            'tanggal_selesai' => now()->addMonths(3),
            'status' => 'menunggu_hubinmas',
        ]);

        $this->actingAs($user);

        $this->get(route('hubin.persetujuan.index'))->assertOk()->assertSee('Siswa Hubin Test');
        $this->get(route('hubin.monitoring.index'))->assertOk()->assertSee('Monitoring Siswa PKL');
        $this->get(route('hubin.industri.index'))->assertOk()->assertSee('PT Mitra Contoh');
        $this->get(route('hubin.laporan.index'))->assertOk()->assertSee('Rekap &amp; Laporan', false);
        $this->get(route('hubin.surat.index'))->assertOk()->assertSee('Surat &amp; Dokumen', false);
        $this->get(route('hubin.profile'))->assertOk()->assertSee('Profil Hubin');

        // Approve pengajuan
        $this->post(route('hubin.persetujuan.approve', $pengajuan->uuid))
            ->assertRedirect();

        $this->assertDatabaseHas('pengajuan_pkl', [
            'id' => $pengajuan->id,
            'status' => 'disetujui',
        ]);
        $this->assertDatabaseHas('siswa', [
            'id' => $siswa->id,
            'status_pkl' => 'Sedang PKL',
        ]);

        // Tambah mitra industri
        $this->post(route('hubin.industri.store'), [
            'nama' => 'PT Baru Sejahtera',
            'bidang_usaha' => 'Manufaktur',
            'alamat' => 'Jl. Raya Gunungputri No. 99',
            'wilayah' => 'Gunungputri',
            'kontak_nama' => 'Siti HRD',
            'kontak_no_hp' => '081298765432',
            'kontak_email' => 'hrd@barusejahtera.co.id',
            'kuota' => 8,
            'status_kemitraan' => 'aktif',
        ])->assertRedirect(route('hubin.industri.index'));

        $this->assertDatabaseHas('industri', [
            'nama' => 'PT Baru Sejahtera',
            'kuota' => 8,
        ]);
    }
}
