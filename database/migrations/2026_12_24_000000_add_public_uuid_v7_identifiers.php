<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    private array $tables = [
        'guru',
        'siswa',
        'pengajuan_pkl',
        'jurnal',
        'absensi',
    ];

    public function up(): void
    {
        foreach ($this->tables as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->uuid('uuid')->nullable()->unique();
            });

            DB::table($name)->select('id')->orderBy('id')->chunkById(500, function ($rows) use ($name) {
                foreach ($rows as $row) {
                    DB::table($name)->where('id', $row->id)->update(['uuid' => (string) Str::uuid7()]);
                }
            });
        }

        Schema::table('guru', function (Blueprint $table) {
            $table->string('kode', 30)->nullable()->unique();
        });
        DB::table('guru')->select('id')->orderBy('id')->chunkById(500, function ($rows) {
            foreach ($rows as $row) {
                DB::table('guru')->where('id', $row->id)->update([
                    'kode' => 'GRU-' . str_pad((string) $row->id, 6, '0', STR_PAD_LEFT),
                ]);
            }
        });

        Schema::table('siswa', function (Blueprint $table) {
            $table->string('kode', 30)->nullable()->unique();
        });
        DB::table('siswa')->select('id')->orderBy('id')->chunkById(500, function ($rows) {
            foreach ($rows as $row) {
                DB::table('siswa')->where('id', $row->id)->update([
                    'kode' => 'SIS-' . str_pad((string) $row->id, 6, '0', STR_PAD_LEFT),
                ]);
            }
        });

        Schema::table('absensi', function (Blueprint $table) {
            $table->string('kode', 32)->nullable()->unique();
        });
        DB::table('absensi')->select('id', 'tanggal')->orderBy('id')->chunkById(500, function ($rows) {
            foreach ($rows as $row) {
                $datePart = str_replace('-', '', substr((string) $row->tanggal, 0, 10)) ?: date('Ymd');
                DB::table('absensi')->where('id', $row->id)->update([
                    'kode' => 'ABS-' . $datePart . '-' . str_pad((string) $row->id, 6, '0', STR_PAD_LEFT),
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropUnique(['kode']);
            $table->dropColumn('kode');
        });

        Schema::table('siswa', function (Blueprint $table) {
            $table->dropUnique(['kode']);
            $table->dropColumn('kode');
        });

        Schema::table('guru', function (Blueprint $table) {
            $table->dropUnique(['kode']);
            $table->dropColumn('kode');
        });

        foreach (array_reverse($this->tables) as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropUnique(['uuid']);
                $table->dropColumn('uuid');
            });
        }
    }
};
