<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jurnal', function (Blueprint $table) {
            $table->text('catatan_pembimbing')->nullable()->after('kendala');
            $table->dateTime('ditinjau_pada')->nullable()->after('dibuat_pada');
        });

        Schema::table('penilaian', function (Blueprint $table) {
            $table->decimal('nilai_teknis', 5, 2)->nullable()->after('nilai_pembimbing');
            $table->decimal('nilai_sikap', 5, 2)->nullable()->after('nilai_teknis');
            $table->decimal('nilai_kedisiplinan', 5, 2)->nullable()->after('nilai_sikap');
        });

        Schema::table('absensi', function (Blueprint $table) {
            $table->enum('status_verifikasi', ['menunggu', 'disetujui', 'ditolak'])
                ->default('menunggu')->after('status');
            $table->text('verifikasi_catatan')->nullable()->after('keterangan');
            $table->unsignedInteger('diverifikasi_guru_id')->nullable()->after('verifikasi_catatan');
            $table->dateTime('diverifikasi_pada')->nullable()->after('diverifikasi_guru_id');
            $table->foreign('diverifikasi_guru_id')->references('id')->on('guru')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropForeign(['diverifikasi_guru_id']);
            $table->dropColumn(['status_verifikasi', 'verifikasi_catatan', 'diverifikasi_guru_id', 'diverifikasi_pada']);
        });

        Schema::table('jurnal', function (Blueprint $table) {
            $table->dropColumn(['catatan_pembimbing', 'ditinjau_pada']);
        });

        Schema::table('penilaian', function (Blueprint $table) {
            $table->dropColumn(['nilai_teknis', 'nilai_sikap', 'nilai_kedisiplinan']);
        });
    }
};
