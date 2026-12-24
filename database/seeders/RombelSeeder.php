<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RombelSeeder extends Seeder
{
    public function run(): void
    {
        $rpl = DB::table('jurusan')->where('kode', 'RPL')->first();

        if (!$rpl) {
            return;
        }

        $rombels = [
            ['kode_rombel' => 'XII-RPL-1', 'nama_rombel' => 'XII RPL 1'],
            ['kode_rombel' => 'XII-RPL-2', 'nama_rombel' => 'XII RPL 2'],
            ['kode_rombel' => 'XII-RPL-3', 'nama_rombel' => 'XII RPL 3'],
        ];

        foreach ($rombels as $rombel) {
            DB::table('rombel')->updateOrInsert(
                ['kode_rombel' => $rombel['kode_rombel']],
                [
                    'nama_kode' => $rombel['nama_rombel'],
                    'nama_rombel' => $rombel['nama_rombel'],
                    'tingkat' => 'XII',
                    'jurusan_id' => $rpl->id,
                    'jumlah_siswa' => 36,
                    'siswa_terdata' => 0,
                    'tahun_ajaran' => '2026/2027',
                    'semester' => 'Ganjil',
                    'status' => 'aktif',
                    'updated_at' => now(),
                ]
            );
        }
    }
}
