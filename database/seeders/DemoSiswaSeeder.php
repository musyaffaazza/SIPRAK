<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoSiswaSeeder extends Seeder
{
    public function run(): void
    {
        $rombel = DB::table('rombel')->first();
        $jurusan = $rombel ? DB::table('jurusan')->where('id', $rombel->jurusan_id)->first() : DB::table('jurusan')->first();
        $user = DB::table('users')->where('username', 'raka.pratama')->first();
        $userId = $user?->id ?? DB::table('users')->insertGetId([
            'username' => 'raka.pratama',
            'email' => 'raka.pratama@smkn1gunungputri.sch.id',
            'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'siswa',
            'dibuat_pada' => now(),
        ]);

        DB::table('users')->where('id', $userId)->update(['password_hash' => Hash::make('password123'), 'tipe_akun' => 'siswa']);
        DB::table('siswa')->updateOrInsert(
            ['user_id' => $userId],
            ['nis' => '212210408', 'nisn' => '0068492011', 'nama' => 'Raka Pratama', 'rombel_id' => $rombel?->id, 'jurusan_id' => $jurusan?->id, 'jenis_kelamin' => 'L', 'email' => 'raka.pratama@smkn1gunungputri.sch.id', 'status_akun' => 'aktif', 'status_pkl' => 'Siap Terjun']
        );

        $azzaUser = DB::table('users')->where('username', 'azza')->first();
        $azzaUserId = $azzaUser?->id ?? DB::table('users')->insertGetId([
            'username' => 'azza',
            'email' => 'azza@smkn1gunungputri.sch.id',
            'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'siswa',
            'dibuat_pada' => now(),
        ]);

        DB::table('users')->where('id', $azzaUserId)->update([
            'email' => 'azza@smkn1gunungputri.sch.id',
            'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'siswa',
        ]);

        $azzaId = DB::table('siswa')->where('user_id', $azzaUserId)->value('id');
        if (!$azzaId) {
            $azzaId = DB::table('siswa')->insertGetId([
                'user_id' => $azzaUserId,
                'nis' => '2026001',
                'nisn' => '0080000001',
                'nama' => 'Azza',
                'rombel_id' => $rombel?->id,
                'jurusan_id' => $jurusan?->id,
                'jenis_kelamin' => 'L',
                'email' => 'azza@smkn1gunungputri.sch.id',
                'status_akun' => 'aktif',
                'status_pkl' => 'Menunggu Konfirmasi',
            ]);
        } else {
            DB::table('siswa')->where('id', $azzaId)->update([
                'nama' => 'Azza',
                'rombel_id' => $rombel?->id,
                'jurusan_id' => $jurusan?->id,
                'status_akun' => 'aktif',
                'status_pkl' => 'Menunggu Konfirmasi',
            ]);
        }

        $industriId = DB::table('industri')->value('id');
        if ($azzaId && $industriId) {
            DB::table('pengajuan_pkl')->updateOrInsert(
                ['siswa_id' => $azzaId],
                [
                    'industri_id' => $industriId,
                    'tanggal_mulai' => '2027-01-01',
                    'tanggal_selesai' => '2027-06-30',
                    'dokumen_url' => null,
                    'status' => 'menunggu_walikelas',
                    'dibuat_pada' => now(),
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        $hiiUser = DB::table('users')->where('username', 'hii')->first();
        $hiiUserId = $hiiUser?->id ?? DB::table('users')->insertGetId([
            'username' => 'hii',
            'email' => 'hii@smkn1gunungputri.sch.id',
            'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'siswa',
            'dibuat_pada' => now(),
        ]);

        DB::table('users')->where('id', $hiiUserId)->update([
            'email' => 'hii@smkn1gunungputri.sch.id',
            'password_hash' => Hash::make('password123'),
            'tipe_akun' => 'siswa',
        ]);

        DB::table('siswa')->updateOrInsert(
            ['user_id' => $hiiUserId],
            [
                'nis' => '2026002',
                'nisn' => '0080000002',
                'nama' => 'hii',
                'rombel_id' => $rombel?->id,
                'jurusan_id' => $jurusan?->id,
                'jenis_kelamin' => 'L',
                'email' => 'hii@smkn1gunungputri.sch.id',
                'status_akun' => 'aktif',
                'status_pkl' => 'Menunggu Konfirmasi',
            ]
        );
    }
}
