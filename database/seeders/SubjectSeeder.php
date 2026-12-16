<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Seed 44 Mata Pelajaran untuk jurusan AKL & TMI (SMK).
     */
    public function run(): void
    {
        $subjects = [
            // =============================================
            // MUATAN NASIONAL (Umum - Semua Jurusan)
            // =============================================
            'Agama Islam / Pendidikan Agama dan Budi Pekerti',
            'Pendidikan Pancasila dan Kewarganegaraan (PPKn)',
            'Bahasa Indonesia',
            'Bahasa Inggris',
            'Bahasa Jawa',
            'Matematika',
            'Sejarah Indonesia',
            'Seni Budaya',
            'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK / Penjaskes)',
            'Ilmu Pengetahuan Alam (IPA)',

            // =============================================
            // MUATAN ADAPTIF (Dasar Bidang Keahlian)
            // =============================================
            'Simulasi dan Komunikasi Digital (Simkomdig)',
            'Fisika',
            'Kimia',
            'Ekonomi Bisnis',

            // =============================================
            // LINTAS JURUSAN / PENGEMBANGAN DIRI
            // =============================================
            'Bimbingan Konseling (BK)',
            'Projek Penguatan Profil Pelajar Pancasila (P5)',
            'Produk Kreatif dan Kewirausahaan (PKK)',

            // =============================================
            // TEKNIK MESIN INDUSTRI (TMI) - Dasar (C2)
            // =============================================
            'Gambar Teknik Mesin',
            'Teknologi Mekanik',
            'Kelistrikan Mesin dan Konversi Energi',
            'Mekanika Teknik dan Elemen Mesin',

            // =============================================
            // TEKNIK MESIN INDUSTRI (TMI) - Kompetensi (C3)
            // =============================================
            'Teknik Pemesinan Bubut',
            'Teknik Pemesinan Frais',
            'Teknik Pemesinan Gerinda',
            'Teknik Pemesinan CNC',
            'Teknik Pengelasan SMAW',
            'Teknik Pengelasan MIG/MAG',
            'Teknik Pengelasan TIG',
            'Teknik Fabrikasi Logam dan Manufaktur',
            'Teknik Gambar Manufaktur',
            'Keselamatan dan Kesehatan Kerja (K3)',
            'Pneumatik',
            'Proyeksi Sistem Informasi',

            // =============================================
            // AKUNTANSI DAN KEUANGAN LEMBAGA (AKL) - Dasar (C2)
            // =============================================
            'Etika Profesi',
            'Aplikasi Pengolah Angka / Spreadsheet',
            'Akuntansi Dasar',
            'Perbankan Dasar',

            // =============================================
            // AKUNTANSI DAN KEUANGAN LEMBAGA (AKL) - Kompetensi (C3)
            // =============================================
            'Praktikum Akuntansi Perusahaan Jasa',
            'Praktikum Akuntansi Perusahaan Dagang',
            'Praktikum Akuntansi Perusahaan Manufaktur',
            'Praktikum Akuntansi Lembaga / Instansi Pemerintah',
            'Akuntansi Keuangan',
            'Komputer Akuntansi (MYOB / Accurate)',
            'Administrasi Pajak',
        ];

        // Hapus data mapel lama agar tidak ada duplikasi / sisa data sebelumnya
        Subject::query()->delete();

        foreach ($subjects as $nama) {
            Subject::create(['nama_mapel' => $nama]);
        }

        $this->command->info('✅ Berhasil memasukkan ' . count($subjects) . ' mata pelajaran.');
    }
}
