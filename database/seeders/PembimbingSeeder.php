<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PembimbingSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'bambang.wijaya@smkn1gunungputri.sch.id';
        DB::table('users')->updateOrInsert(
            ['username' => 'pembimbing.bambang'],
            ['email' => $email, 'password_hash' => Hash::make('password123'), 'tipe_akun' => 'guru', 'dibuat_pada' => now()]
        );
        $userId = DB::table('users')->where('username', 'pembimbing.bambang')->value('id');

        DB::table('guru')->updateOrInsert(
            ['nip' => '197804122005011008'],
            ['user_id' => $userId, 'nama' => 'Drs. Bambang Wijaya, M.Pd.', 'jenis_kelamin' => 'Laki-laki', 'email' => $email, 'status_akun' => 'aktif', 'roles_list' => json_encode(['Pembimbing PKL']), 'kelas_diampu' => 'Pembimbing PKL Industri', 'keterangan_diampu' => 'Guru Pembimbing PKL DUDI', 'updated_at' => now()]
        );
    }
}
