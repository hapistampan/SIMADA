<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel `smart_raw_scores` menyimpan nilai mentah (Raw Score) SPK SMART per siswa
     * yang bersumber dari import Excel "Data Nilai Fix.xlsx".
     *
     * Kolom ini menjadi satu-satunya sumber kebenaran (source of truth) untuk
     * perhitungan Utility SMART, sehingga tidak perlu bergabung dengan tabel
     * users/attendances/scores saat export/laporan SPK.
     */
    public function up(): void
    {
        Schema::create('smart_raw_scores', function (Blueprint $table) {
            $table->id();

            // FK ke tabel users (nullable agar bisa simpan sebelum user ada di DB)
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');

            // Identitas siswa (dari Excel — disimpan agar tidak bergantung pada tabel users)
            $table->string('nis', 30)->nullable()->comment('NIS siswa');
            $table->string('nama_siswa')->nullable()->comment('Nama lengkap siswa');
            $table->string('kelas', 30)->nullable()->comment('Nama kelas, contoh: X.1 AKL');
            $table->string('jurusan', 20)->nullable()->comment('Kode jurusan, contoh: AKL');

            // Nilai mentah (Raw Score) — langsung dari Excel
            $table->decimal('rata_rata_nilai', 6, 2)->nullable()
                ->comment('Rata-rata nilai akademik (0-100) dari kolom "Rata-Rata" Excel');
            $table->decimal('persentase_kehadiran', 6, 2)->nullable()
                ->comment('Persentase kehadiran (0-100) dari kolom "Kehadiran (%)" Excel');
            $table->integer('poin_prestasi')->nullable()->default(0)
                ->comment('Poin prestasi SPK dari kolom "Prestasi (Poin)" Excel');
            $table->integer('jumlah_ekskul')->nullable()->default(0)
                ->comment('Jumlah keterlibatan ekskul (dihitung dari relasi DB)');

            // Metadata import
            $table->string('sumber')->default('manual')
                ->comment('Asal data: "excel_import" | "manual" | "auto_sync"');
            $table->string('tahun_ajaran')->nullable()
                ->comment('Tahun ajaran, contoh: 2026/2027');
            $table->timestamp('imported_at')->nullable()
                ->comment('Waktu import terakhir dari Excel');

            $table->timestamps();

            // Index untuk query cepat
            $table->index('nis');
            $table->index('kelas');
            $table->index('jurusan');
            $table->index(['kelas', 'jurusan']);
            $table->unique(['user_id', 'tahun_ajaran'], 'smart_raw_scores_user_ta_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('smart_raw_scores');
    }
};
