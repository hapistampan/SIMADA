<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tambahkan kolom standar SPK SMART untuk prestasi:
     *  - tingkat_lomba    : level kompetisi (Nasional/Internasional, Provinsi/Kota, Sekolah/Kecamatan)
     *  - peringkat_juara  : posisi/juara (Juara 1, Juara 2, Juara 3, Peserta)
     *  - poin             : bobot poin yang dihitung otomatis berdasarkan matriks rubrik
     *
     * Kolom lama (tingkat_prestasi, peringkat, point) DIPERTAHANKAN untuk kompatibilitas mundur.
     * Data lama akan dimigrasikan otomatis ke kolom baru.
     */
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            if (!Schema::hasColumn('certificates', 'tingkat_lomba')) {
                $table->string('tingkat_lomba')->nullable()->after('tingkat_prestasi')
                    ->comment('Level lomba: Nasional/Internasional | Provinsi/Kota | Sekolah/Kecamatan');
            }
            if (!Schema::hasColumn('certificates', 'peringkat_juara')) {
                $table->string('peringkat_juara')->nullable()->after('tingkat_lomba')
                    ->comment('Peringkat juara: Juara 1 | Juara 2 | Juara 3 | Peserta');
            }
            if (!Schema::hasColumn('certificates', 'poin')) {
                $table->integer('poin')->nullable()->after('peringkat_juara')
                    ->comment('Bobot poin SPK otomatis berdasarkan matriks rubrik prestasi');
            }
        });

        // Migrasi data lama → kolom baru
        // Normalisasi tingkat_prestasi → tingkat_lomba
        DB::statement("
            UPDATE certificates
            SET tingkat_lomba = CASE
                WHEN LOWER(tingkat_prestasi) LIKE '%nasional%' OR LOWER(tingkat_prestasi) LIKE '%internasional%'
                    THEN 'Nasional/Internasional'
                WHEN LOWER(tingkat_prestasi) LIKE '%provinsi%' OR LOWER(tingkat_prestasi) LIKE '%kabupaten%' OR LOWER(tingkat_prestasi) LIKE '%kota%'
                    THEN 'Provinsi/Kota'
                ELSE 'Sekolah/Kecamatan'
            END
            WHERE tingkat_lomba IS NULL AND tingkat_prestasi IS NOT NULL
        ");

        // Normalisasi peringkat → peringkat_juara
        DB::statement("
            UPDATE certificates
            SET peringkat_juara = CASE
                WHEN LOWER(peringkat) LIKE '%emas%' OR LOWER(peringkat) LIKE '%juara 1%' OR peringkat = '1' OR LOWER(peringkat) LIKE '%juara i%'
                    THEN 'Juara 1'
                WHEN LOWER(peringkat) LIKE '%perak%' OR LOWER(peringkat) LIKE '%juara 2%' OR peringkat = '2' OR LOWER(peringkat) LIKE '%juara ii%'
                    THEN 'Juara 2'
                WHEN LOWER(peringkat) LIKE '%perunggu%' OR LOWER(peringkat) LIKE '%juara 3%' OR peringkat = '3' OR LOWER(peringkat) LIKE '%juara iii%'
                    THEN 'Juara 3'
                ELSE 'Peserta'
            END
            WHERE peringkat_juara IS NULL AND peringkat IS NOT NULL
        ");

        // Hitung poin berdasarkan matriks rubrik (untuk data lama yang belum punya poin)
        DB::statement("
            UPDATE certificates
            SET poin = CASE
                -- Nasional/Internasional
                WHEN tingkat_lomba = 'Nasional/Internasional' AND peringkat_juara = 'Juara 1' THEN 100
                WHEN tingkat_lomba = 'Nasional/Internasional' AND peringkat_juara = 'Juara 2' THEN 90
                WHEN tingkat_lomba = 'Nasional/Internasional' AND peringkat_juara = 'Juara 3' THEN 80
                WHEN tingkat_lomba = 'Nasional/Internasional' AND peringkat_juara = 'Peserta'  THEN 50
                -- Provinsi/Kota
                WHEN tingkat_lomba = 'Provinsi/Kota' AND peringkat_juara = 'Juara 1' THEN 75
                WHEN tingkat_lomba = 'Provinsi/Kota' AND peringkat_juara = 'Juara 2' THEN 65
                WHEN tingkat_lomba = 'Provinsi/Kota' AND peringkat_juara = 'Juara 3' THEN 55
                WHEN tingkat_lomba = 'Provinsi/Kota' AND peringkat_juara = 'Peserta'  THEN 35
                -- Sekolah/Kecamatan
                WHEN tingkat_lomba = 'Sekolah/Kecamatan' AND peringkat_juara = 'Juara 1' THEN 50
                WHEN tingkat_lomba = 'Sekolah/Kecamatan' AND peringkat_juara = 'Juara 2' THEN 40
                WHEN tingkat_lomba = 'Sekolah/Kecamatan' AND peringkat_juara = 'Juara 3' THEN 30
                WHEN tingkat_lomba = 'Sekolah/Kecamatan' AND peringkat_juara = 'Peserta'  THEN 20
                ELSE COALESCE(point, 0)
            END
            WHERE tingkat_lomba IS NOT NULL AND peringkat_juara IS NOT NULL
        ");
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn(array_filter(['tingkat_lomba', 'peringkat_juara', 'poin'], function ($col) {
                return Schema::hasColumn('certificates', $col);
            }));
        });
    }
};
