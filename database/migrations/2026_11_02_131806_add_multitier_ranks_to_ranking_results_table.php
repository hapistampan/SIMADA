<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ranking_results', function (Blueprint $table) {
            $table->string('tingkat', 10)->nullable()->after('user_id')->comment('Tingkat kelas: 10, 11, 12');
            $table->string('kelas', 30)->nullable()->after('tingkat')->comment('Nama kelas: X.1 AKL, dst');
            $table->string('jurusan', 20)->nullable()->after('kelas')->comment('Jurusan: AKL, TMI');
            
            $table->integer('rank_kelas')->nullable()->after('final_score')->comment('Ranking di dalam kelasnya sendiri (1-20)');
            $table->integer('rank_jurusan_tingkat')->nullable()->after('rank_kelas')->comment('Ranking di jurusannya pada tingkat tersebut (1-60)');
            $table->integer('rank_tingkat')->nullable()->after('rank_jurusan_tingkat')->comment('Ranking se-angkatan (1-120)');
            $table->integer('rank_juara_umum')->nullable()->after('rank_tingkat')->comment('KHUSUS KELAS 12: Ranking Juara Umum Calon Lulusan (1-120)');
            
            $table->string('rekomendasi_karir', 150)->nullable()->after('rank_juara_umum')->comment('Rekomendasi jenjang karir/penyaluran kerja BKK/kuliah');
            
            $table->index(['tingkat', 'jurusan']);
            $table->index('kelas');
            $table->index('rank_juara_umum');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ranking_results', function (Blueprint $table) {
            $table->dropIndex(['tingkat', 'jurusan']);
            $table->dropIndex(['kelas']);
            $table->dropIndex(['rank_juara_umum']);
            
            $table->dropColumn([
                'tingkat',
                'kelas',
                'jurusan',
                'rank_kelas',
                'rank_jurusan_tingkat',
                'rank_tingkat',
                'rank_juara_umum',
                'rekomendasi_karir',
            ]);
        });
    }
};
