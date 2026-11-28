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
    }
}
