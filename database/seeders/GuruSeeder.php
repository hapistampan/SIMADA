<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GuruSeeder extends Seeder
{
    /**
     * Seed 25 Guru dummy dengan NIP unik 18 digit, gelar akademik,
     * dan relasi subject_id ke mata pelajaran yang relevan.
     *
     * Catatan: Skema users hanya mendukung 1 subject_id per guru.
     * Guru ditugaskan ke mapel utamanya. Untuk multi-mapel,
     * gunakan tabel schedules (jadwal) untuk menghubungkan guru ke mapel lain.
     */
    public function run(): void
    {
        $hashedPassword = Hash::make('admin123');

        // Daftar guru beserta mapel utama yang diampu
        // Format: [nama, email, jenis_guru, nama_mapel yang diampu]
        $guruData = [
            // =============================================
            // GURU MAPEL UMUM / NASIONAL
            // =============================================
            [
                'name'       => 'H. Abdul Karim, S.Ag., M.Pd.I.',
                'email'      => 'guru.agama@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Agama Islam / Pendidikan Agama dan Budi Pekerti',
            ],
            [
                'name'       => 'Dra. Siti Nurhaliza, M.Pd.',
                'email'      => 'guru.ppkn@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Pendidikan Pancasila dan Kewarganegaraan (PPKn)',
            ],
            [
                'name'       => 'Ratna Dewi Anjani, S.Pd., M.Hum.',
                'email'      => 'guru.bindo@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Bahasa Indonesia',
            ],
            [
                'name'       => 'Diana Putri Lestari, S.Pd.',
                'email'      => 'guru.bing@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Bahasa Inggris',
            ],
            [
                'name'       => 'Endang Supriyati, S.Pd.',
                'email'      => 'guru.bjawa@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Bahasa Jawa',
            ],
            [
                'name'       => 'Ir. Bambang Suryanto, M.Si.',
                'email'      => 'guru.mtk@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Matematika',
            ],
            [
                'name'       => 'Agus Setiawan, S.Pd.',
                'email'      => 'guru.sejarah@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Sejarah Indonesia',
            ],
            [
                'name'       => 'Sri Wahyuni, S.Sn.',
                'email'      => 'guru.senibudaya@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Seni Budaya',
            ],
            [
                'name'       => 'Hendra Gunawan, S.Pd.',
                'email'      => 'guru.pjok@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK / Penjaskes)',
            ],
            [
                'name'       => 'Dr. Retno Wulandari, M.Pd.',
                'email'      => 'guru.ipa@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Ilmu Pengetahuan Alam (IPA)',
            ],

            // =============================================
            // GURU MAPEL ADAPTIF
            // =============================================
            [
                'name'       => 'Rizky Pratama, S.Kom., M.T.I.',
                'email'      => 'guru.simkomdig@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Simulasi dan Komunikasi Digital (Simkomdig)',
            ],
            [
                'name'       => 'Dr. Wahyu Hidayat, M.Si.',
                'email'      => 'guru.fisika@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Fisika',
            ],
            [
                'name'       => 'Nurul Hasanah, S.Si., M.Pd.',
                'email'      => 'guru.kimia@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Kimia',
            ],
            [
                'name'       => 'Dewi Kartika Sari, S.E., M.M.',
                'email'      => 'guru.ekbis@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Ekonomi Bisnis',
            ],

            // =============================================
            // GURU LINTAS JURUSAN
            // =============================================
            [
                'name'       => 'Yuni Astuti, S.Psi., M.Pd.',
                'email'      => 'guru.bk@sekolah.sch.id',
                'jenis_guru' => 'non_akademis',
                'mapel'      => 'Bimbingan Konseling (BK)',
            ],
            [
                'name'       => 'Andi Firmansyah, S.Pd., M.Pd.',
                'email'      => 'guru.pkk@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Produk Kreatif dan Kewirausahaan (PKK)',
            ],

            // =============================================
            // GURU PRODUKTIF - TEKNIK MESIN INDUSTRI (TMI)
            // =============================================
            [
                'name'       => 'Ir. Surya Dharma, S.T., M.T.',
                'email'      => 'guru.gambarteknik@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Gambar Teknik Mesin',
            ],
            [
                'name'       => 'Joko Purnomo, S.T., M.Eng.',
                'email'      => 'guru.pemesinan@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Teknik Pemesinan Bubut',
            ],
            [
                'name'       => 'Eko Prasetyo, S.T.',
                'email'      => 'guru.frais@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Teknik Pemesinan Frais',
            ],
            [
                'name'       => 'Budi Santoso, S.T., M.T.',
                'email'      => 'guru.cnc@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Teknik Pemesinan CNC',
            ],
            [
                'name'       => 'Darmawan Putra, A.Md.T.',
                'email'      => 'guru.las@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Teknik Pengelasan SMAW',
            ],
            [
                'name'       => 'Teguh Wibowo, S.T.',
                'email'      => 'guru.fabrikasi@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Teknik Fabrikasi Logam dan Manufaktur',
            ],
            [
                'name'       => 'Arif Rahman Hakim, S.T., M.K3.',
                'email'      => 'guru.k3@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Keselamatan dan Kesehatan Kerja (K3)',
            ],

            // =============================================
            // GURU PRODUKTIF - AKUNTANSI (AKL)
            // =============================================
            [
                'name'       => 'Hj. Sumiati, S.E., M.Ak.',
                'email'      => 'guru.akuntansi@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Akuntansi Dasar',
            ],
            [
                'name'       => 'Lina Marlina, S.E., M.Si.',
                'email'      => 'guru.akukeuangan@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Akuntansi Keuangan',
            ],
            [
                'name'       => 'Fitri Handayani, S.E., M.Ak.',
                'email'      => 'guru.pajak@sekolah.sch.id',
                'jenis_guru' => 'akademis',
                'mapel'      => 'Administrasi Pajak',
            ],
        ];

        $nipBase = 197500010120001; // NIP 18 digit base

        // Hapus guru dummy lama (hanya yang memiliki email @sekolah.sch.id pola guru.*)
        User::where('role', 'guru')
            ->where('email', 'like', 'guru.%@sekolah.sch.id')
            ->delete();

        $createdCount = 0;

        foreach ($guruData as $index => $guru) {
            // Cari subject_id berdasarkan nama mapel
            $subject = Subject::where('nama_mapel', $guru['mapel'])->first();

            if (!$subject) {
                $this->command->warn("⚠️  Mapel tidak ditemukan: {$guru['mapel']} — Guru {$guru['name']} dilewati.");
                continue;
            }

            $nip = (string) ($nipBase + $index);

            User::create([
                'name'       => $guru['name'],
                'email'      => $guru['email'],
                'password'   => $hashedPassword,
                'role'       => 'guru',
                'id_guru'    => $nip,
                'subject_id' => $subject->id,
                'jenis_guru' => $guru['jenis_guru'],
            ]);

            $createdCount++;
        }

        $this->command->newLine();
        $this->command->info("✅ Berhasil membuat {$createdCount} guru dummy.");
        $this->command->info("   🔑 Password : admin123 (untuk semua guru)");
        $this->command->info("   🆔 NIP      : {$nipBase} s/d " . ($nipBase + $createdCount - 1));
    }
}
