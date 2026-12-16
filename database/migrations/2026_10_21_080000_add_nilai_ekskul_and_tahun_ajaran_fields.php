<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom predikat & deskripsi pada anggota_ekskul,
     * dan tahun_ajaran_id pada subject_scores untuk mendukung
     * data nilai per semester.
     */
    public function up(): void
    {
        Schema::table('anggota_ekskul', function (Blueprint $table) {
            $table->enum('predikat', ['A', 'B', 'C', 'D'])->nullable()->after('siswa_id');
            $table->text('deskripsi')->nullable()->after('predikat');
        });

        Schema::table('subject_scores', function (Blueprint $table) {
            $table->foreignId('tahun_ajaran_id')->nullable()->constrained('tahun_ajaran')->nullOnDelete()->after('subject_id');
            $table->string('tipe_nilai')->nullable()->after('score'); // formatif_1, formatif_2, formatif_3, formatif_4, uts, nilai_akhir
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('anggota_ekskul', function (Blueprint $table) {
            $table->dropColumn(['predikat', 'deskripsi']);
        });

        Schema::table('subject_scores', function (Blueprint $table) {
            $table->dropForeign(['tahun_ajaran_id']);
            $table->dropColumn(['tahun_ajaran_id', 'tipe_nilai']);
        });
    }
};
