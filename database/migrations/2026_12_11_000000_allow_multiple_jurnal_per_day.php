<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jurnal', function (Blueprint $table) {
            $table->index('siswa_id', 'jurnal_siswa_id_index');
            $table->dropUnique('jurnal_siswa_id_tanggal_unique');
        });
    }

    public function down(): void
    {
        Schema::table('jurnal', function (Blueprint $table) {
            $table->unique(['siswa_id', 'tanggal']);
            $table->dropIndex('jurnal_siswa_id_index');
        });
    }
};
