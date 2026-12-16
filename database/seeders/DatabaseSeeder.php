<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Initial Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sekolah.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        // Initial Kepala Sekolah
        User::create([
            'name' => 'Dr. H. Ahmad Kepala',
            'email' => 'kepala@sekolah.com',
            'password' => bcrypt('kepala123'),
            'role' => 'kepala_sekolah',
        ]);

        // Initial Guru
        User::create([
            'name' => 'Budi Guru',
            'email' => 'guru@sekolah.com',
            'password' => bcrypt('guru123'),
            'role' => 'guru',
        ]);

        // Initial Siswa
        User::create([
            'name' => 'Andi Siswa',
            'email' => 'siswa@sekolah.com',
            'password' => bcrypt('siswa123'),
            'role' => 'siswa',
        ]);

        // Initial Criteria (Total bobot = 100%)
        \App\Models\Criterion::create(['name' => 'Nilai Akademik', 'type' => 'benefit', 'weight' => 40]);
        \App\Models\Criterion::create(['name' => 'Kehadiran', 'type' => 'benefit', 'weight' => 25]);
        \App\Models\Criterion::create(['name' => 'Prestasi', 'type' => 'benefit', 'weight' => 25]);
        \App\Models\Criterion::create(['name' => 'Ekstrakurikuler', 'type' => 'benefit', 'weight' => 10]);

        // Seed 44 mata pelajaran (AKL & TMI)
        $this->call(SubjectSeeder::class);

        // Seed 25 guru dummy dengan relasi mapel
        $this->call(GuruSeeder::class);

        // Seed jurusan, kelas, dan 360 siswa dummy
        $this->call(SiswaSeeder::class);

        // Seed 12 ekskul + pembina + keikutsertaan siswa
        $this->call(EkskulSeeder::class);

        // Seed Jadwal Akademis & Ekskul
        $this->call(JadwalSeeder::class);

        // Seed Nilai Akademis, Absensi, & Ekskul — TA 2026/2027 Ganjil
        $this->call(NilaiDanAbsensiSeeder::class);

        // Seed Prestasi & Sertifikat Siswa (Non-Akademik & Akademik)
        $this->call(CertificateSeeder::class);

        // Seed Absensi Terbaru sampai hari ini
        $this->call(RecentAttendanceSeeder::class);
    }
}
