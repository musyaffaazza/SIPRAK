<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['username' => 'admin'],
            [
                'email' => 'admin@smkn1gunungputri.sch.id',
                'password_hash' => Hash::make('admin123'),
                'tipe_akun' => 'guru',
                'terakhir_login' => null,
                'dibuat_pada' => now(),
            ]
        );
    }
}
