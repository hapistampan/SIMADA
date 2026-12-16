<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SiswaSeeder extends Seeder
{
    /**
     * Seed Jurusan, Kelas, dan 360 Siswa dummy
     * untuk jurusan AKL (Akuntansi) dan TMI (Teknik Mesin).
     *
     * Ketentuan:
     * - 2 Jurusan: AKL, TMI
     * - 3 Tingkatan: X, XI, XII
     * - 3 Rombel per tingkatan → 9 kelas per jurusan → 18 kelas total
     * - 20 siswa per kelas → 360 siswa total
     * - Gender: TMI 85% L / 15% P, AKL 85% P / 15% L
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID'); // Faker locale Indonesia

        $hashedPassword = Hash::make('admin123');

        // =============================================
        // 1. BUAT JURUSAN
        // =============================================
        $jurusanData = [
            [
                'kode_jurusan' => 'AKL',
                'nama_jurusan' => 'Akuntansi dan Keuangan Lembaga',
                'male_count'   => 3,   // 15% Laki-laki
                'female_count' => 17,  // 85% Perempuan
            ],
            [
                'kode_jurusan' => 'TMI',
                'nama_jurusan' => 'Teknik Mesin Industri',
                'male_count'   => 17,  // 85% Laki-laki
                'female_count' => 3,   // 15% Perempuan
            ],
        ];

        $tingkatan = ['X', 'XI', 'XII'];
        $rombel    = [1, 2, 3];

        $siswaCounter = 1;       // Counter global untuk email & NISN
        $nisnBase     = 1000000001; // NISN 10 digit dimulai dari sini

        foreach ($jurusanData as $jData) {
            // Buat atau ambil jurusan yang sudah ada
            $jurusan = Jurusan::firstOrCreate(
                ['kode_jurusan' => $jData['kode_jurusan']],
                ['nama_jurusan' => $jData['nama_jurusan']]
            );

            $this->command->info("📁 Jurusan: {$jurusan->nama_jurusan} ({$jurusan->kode_jurusan})");

            foreach ($tingkatan as $tingkat) {
                foreach ($rombel as $nomorRombel) {
                    // Format nama kelas: "X.1 AKL", "XI.2 TMI", dll
                    $namaKelas = "{$tingkat}.{$nomorRombel} {$jData['kode_jurusan']}";

                    // Buat atau ambil kelas yang sudah ada
                    $kelas = Kelas::firstOrCreate(
                        ['nama_kelas' => $namaKelas],
                        ['jurusan_id' => $jurusan->id]
                    );

                    $this->command->info("  📚 Kelas: {$namaKelas}");

                    // =============================================
                    // Buat siswa LAKI-LAKI sesuai rasio jurusan
                    // =============================================
                    for ($i = 0; $i < $jData['male_count']; $i++) {
                        $nisn  = (string) ($nisnBase + $siswaCounter - 1);
                        $email = "siswa{$siswaCounter}@sekolah.sch.id";

                        User::create([
                            'name'       => $faker->firstName('male') . ' ' . $faker->lastName('male'),
                            'email'      => $email,
                            'password'   => $hashedPassword,
                            'role'       => 'siswa',
                            'id_siswa'   => $nisn,
                            'kelas_id'   => $kelas->id,
                            'jurusan_id' => $jurusan->id,
                            'phone'      => $faker->numerify('08##########'),
                        ]);

                        $siswaCounter++;
                    }

                    // =============================================
                    // Buat siswa PEREMPUAN sesuai rasio jurusan
                    // =============================================
                    for ($i = 0; $i < $jData['female_count']; $i++) {
                        $nisn  = (string) ($nisnBase + $siswaCounter - 1);
                        $email = "siswa{$siswaCounter}@sekolah.sch.id";

                        User::create([
                            'name'       => $faker->firstName('female') . ' ' . $faker->lastName('female'),
                            'email'      => $email,
                            'password'   => $hashedPassword,
                            'role'       => 'siswa',
                            'id_siswa'   => $nisn,
                            'kelas_id'   => $kelas->id,
                            'jurusan_id' => $jurusan->id,
                            'phone'      => $faker->numerify('08##########'),
                        ]);

                        $siswaCounter++;
                    }
                }
            }
        }

        $totalSiswa = $siswaCounter - 1;
        $this->command->newLine();
        $this->command->info("✅ Selesai! Total {$totalSiswa} siswa berhasil dibuat.");
        $this->command->info("   📧 Email  : siswa1@sekolah.sch.id s/d siswa{$totalSiswa}@sekolah.sch.id");
        $this->command->info("   🔑 Password: admin123 (untuk semua siswa)");
        $this->command->info("   🆔 NISN   : {$nisnBase} s/d " . ($nisnBase + $totalSiswa - 1));
    }
}
