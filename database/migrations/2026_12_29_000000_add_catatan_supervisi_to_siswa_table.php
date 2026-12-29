<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('siswa', 'catatan_supervisi')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->text('catatan_supervisi')->nullable()->after('status_pkl');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('siswa', 'catatan_supervisi')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->dropColumn('catatan_supervisi');
            });
        }
    }
};
