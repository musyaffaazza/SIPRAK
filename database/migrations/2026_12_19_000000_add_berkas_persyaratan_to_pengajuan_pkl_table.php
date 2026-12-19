<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_pkl', function (Blueprint $table) {
            $table->string('surat_izin_ortu_url', 255)->nullable()->after('dokumen_url');
            $table->string('surat_kesediaan_dudi_url', 255)->nullable()->after('surat_izin_ortu_url');
            $table->string('pakta_integritas_url', 255)->nullable()->after('surat_kesediaan_dudi_url');
            $table->string('portofolio_url', 255)->nullable()->after('pakta_integritas_url');
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_pkl', function (Blueprint $table) {
            $table->dropColumn([
                'surat_izin_ortu_url',
                'surat_kesediaan_dudi_url',
                'pakta_integritas_url',
                'portofolio_url',
            ]);
        });
    }
};
