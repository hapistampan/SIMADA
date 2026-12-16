<?php

namespace Database\Seeders;

use App\Models\AnggotaEkskul;
use App\Models\Ekstrakurikuler;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Database\Seeder;

class EkskulSeeder extends Seeder
{
    /**
     * Seed 12 Ekstrakurikuler, Pembina dari Guru yang sudah ada,
     * dan keikutsertaan 360 siswa secara proporsional.
     *
     * Logika:
     * - Kelas X  : Wajib Pramuka + 1 ekskul pilihan acak (total 2)
     * - Kelas XI  : 1-2 ekskul pilihan acak
     * - Kelas XII : 1-2 ekskul pilihan acak
     *
     * Distribusi siswa ke ekskul pilihan dibuat merata (round-robin shuffle).
     */
    public function run(): void
    {
        // =============================================
        // 1. DEFINISI EKSKUL & MAPPING PEMBINA
        // =============================================
        // Pembina diidentifikasi berdasarkan email guru dari GuruSeeder.
        // Setiap ekskul memiliki 1-2 pembina.
        $ekskulData = [
            [
                'nama_ekskul' => 'Pramuka',
                'pembina'     => 'guru.ppkn@sekolah.sch.id',       // Guru PPKn → Pramuka
            ],
            [
                'nama_ekskul' => 'Paskibra',
                'pembina'     => 'guru.sejarah@sekolah.sch.id',    // Guru Sejarah → Paskibra
            ],
            [
                'nama_ekskul' => 'Palang Merah Remaja (PMR)',
                'pembina'     => 'guru.ipa@sekolah.sch.id',        // Guru IPA → PMR
            ],
            [
                'nama_ekskul' => 'Futsal',
                'pembina'     => 'guru.pjok@sekolah.sch.id',       // Guru PJOK → Futsal
            ],
            [
                'nama_ekskul' => 'Bola Basket',
                'pembina'     => 'guru.pjok@sekolah.sch.id',       // Guru PJOK → Basket
            ],
            [
                'nama_ekskul' => 'Voli',
                'pembina'     => 'guru.pjok@sekolah.sch.id',       // Guru PJOK → Voli
            ],
            [
                'nama_ekskul' => 'Badminton',
                'pembina'     => 'guru.pjok@sekolah.sch.id',       // Guru PJOK → Badminton
            ],
            [
                'nama_ekskul' => 'English Club',
                'pembina'     => 'guru.bing@sekolah.sch.id',       // Guru Bahasa Inggris → English Club
            ],
            [
                'nama_ekskul' => 'Karya Ilmiah Remaja (KIR)',
                'pembina'     => 'guru.kimia@sekolah.sch.id',      // Guru Kimia → KIR
            ],
            [
                'nama_ekskul' => 'Seni Musik / Band',
                'pembina'     => 'guru.senibudaya@sekolah.sch.id', // Guru Seni Budaya → Musik
            ],
            [
                'nama_ekskul' => 'Seni Tari & Budaya',
                'pembina'     => 'guru.senibudaya@sekolah.sch.id', // Guru Seni Budaya → Tari
            ],
            [
                'nama_ekskul' => 'Komputer & IT Club',
                'pembina'     => 'guru.simkomdig@sekolah.sch.id',  // Guru Simkomdig → IT Club
            ],
        ];

        // =============================================
        // 2. BUAT DATA EKSTRAKURIKULER
        // =============================================
        Ekstrakurikuler::query()->delete(); // Bersihkan data lama
        AnggotaEkskul::query()->delete();

        $ekskulModels = [];

        foreach ($ekskulData as $data) {
            $pembina = User::where('email', $data['pembina'])->first();

            $ekskul = Ekstrakurikuler::create([
                'nama_ekskul' => $data['nama_ekskul'],
                'pembina_id'  => $pembina?->id,
            ]);

            $ekskulModels[$data['nama_ekskul']] = $ekskul;

            $pembinaName = $pembina ? $pembina->name : '(belum ada)';
            $this->command->info("  🏅 {$data['nama_ekskul']} — Pembina: {$pembinaName}");
        }

        // =============================================
        // 3. SIAPKAN DAFTAR EKSKUL
        // =============================================
        $pramuka = $ekskulModels['Pramuka'];

        // Ekskul pilihan = semua kecuali Pramuka
        $ekskulPilihan = collect($ekskulModels)->filter(function ($ekskul) use ($pramuka) {
            return $ekskul->id !== $pramuka->id;
        })->values();

        // =============================================
        // 4. DAFTARKAN SISWA KE EKSKUL
        // =============================================
        $allSiswa = User::where('role', 'siswa')
            ->with('kelas')
            ->get();

        if ($allSiswa->isEmpty()) {
            $this->command->warn('⚠️  Tidak ada siswa ditemukan. Jalankan SiswaSeeder terlebih dahulu.');
            return;
        }

        // Kelompokkan siswa berdasarkan tingkatan kelas
        $siswaKelasX   = collect();
        $siswaKelasXI  = collect();
        $siswaKelasXII = collect();

        foreach ($allSiswa as $siswa) {
            if (!$siswa->kelas) continue;

            $namaKelas = $siswa->kelas->nama_kelas;

            if (str_starts_with($namaKelas, 'X.')) {
                // Pastikan bukan XI atau XII
                if (!str_starts_with($namaKelas, 'XI') && !str_starts_with($namaKelas, 'XII')) {
                    $siswaKelasX->push($siswa);
                } elseif (str_starts_with($namaKelas, 'XII')) {
                    $siswaKelasXII->push($siswa);
                } elseif (str_starts_with($namaKelas, 'XI')) {
                    $siswaKelasXI->push($siswa);
                }
            } elseif (str_starts_with($namaKelas, 'XI.')) {
                $siswaKelasXI->push($siswa);
            } elseif (str_starts_with($namaKelas, 'XII.')) {
                $siswaKelasXII->push($siswa);
            }
        }

        $this->command->newLine();
        $this->command->info("📊 Distribusi siswa per tingkatan:");
        $this->command->info("   Kelas X   : {$siswaKelasX->count()} siswa");
        $this->command->info("   Kelas XI  : {$siswaKelasXI->count()} siswa");
        $this->command->info("   Kelas XII : {$siswaKelasXII->count()} siswa");

        $insertBatch = [];

        // ----- KELAS X: Pramuka (wajib) + 1 ekskul pilihan -----
        $this->command->newLine();
        $this->command->info("🔄 Mendaftarkan siswa Kelas X (Pramuka + 1 pilihan)...");

        $shuffledPilihan = $ekskulPilihan->shuffle();
        $pilihanIndex = 0;

        foreach ($siswaKelasX as $siswa) {
            // Pramuka wajib
            $insertBatch[] = [
                'ekskul_id'  => $pramuka->id,
                'siswa_id'   => $siswa->id,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // 1 ekskul pilihan (round-robin agar merata)
            $pilihanEkskul = $shuffledPilihan[$pilihanIndex % $shuffledPilihan->count()];
            $insertBatch[] = [
                'ekskul_id'  => $pilihanEkskul->id,
                'siswa_id'   => $siswa->id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $pilihanIndex++;
        }

        // ----- KELAS XI: 1-2 ekskul pilihan -----
        $this->command->info("🔄 Mendaftarkan siswa Kelas XI (1-2 pilihan)...");

        $shuffledPilihan = $ekskulPilihan->shuffle();
        $pilihanIndex = 0;

        foreach ($siswaKelasXI as $idx => $siswa) {
            // Ekskul pilihan pertama (round-robin)
            $pilihan1 = $shuffledPilihan[$pilihanIndex % $shuffledPilihan->count()];
            $insertBatch[] = [
                'ekskul_id'  => $pilihan1->id,
                'siswa_id'   => $siswa->id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $pilihanIndex++;

            // 50% siswa mendapat ekskul kedua
            if ($idx % 2 === 0) {
                // Pilih ekskul berbeda dari yang pertama
                $pilihan2 = $shuffledPilihan[($pilihanIndex) % $shuffledPilihan->count()];
                if ($pilihan2->id === $pilihan1->id) {
                    $pilihan2 = $shuffledPilihan[($pilihanIndex + 1) % $shuffledPilihan->count()];
                }
                $insertBatch[] = [
                    'ekskul_id'  => $pilihan2->id,
                    'siswa_id'   => $siswa->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $pilihanIndex++;
            }
        }

        // ----- KELAS XII: 1-2 ekskul pilihan -----
        $this->command->info("🔄 Mendaftarkan siswa Kelas XII (1-2 pilihan)...");

        $shuffledPilihan = $ekskulPilihan->shuffle();
        $pilihanIndex = 0;

        foreach ($siswaKelasXII as $idx => $siswa) {
            // Ekskul pilihan pertama (round-robin)
            $pilihan1 = $shuffledPilihan[$pilihanIndex % $shuffledPilihan->count()];
            $insertBatch[] = [
                'ekskul_id'  => $pilihan1->id,
                'siswa_id'   => $siswa->id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $pilihanIndex++;

            // 50% siswa mendapat ekskul kedua
            if ($idx % 2 === 0) {
                $pilihan2 = $shuffledPilihan[($pilihanIndex) % $shuffledPilihan->count()];
                if ($pilihan2->id === $pilihan1->id) {
                    $pilihan2 = $shuffledPilihan[($pilihanIndex + 1) % $shuffledPilihan->count()];
                }
                $insertBatch[] = [
                    'ekskul_id'  => $pilihan2->id,
                    'siswa_id'   => $siswa->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $pilihanIndex++;
            }
        }

        // =============================================
        // 5. BULK INSERT (efisien, tanpa duplikasi)
        // =============================================
        // Insert dalam chunk 100 row agar tidak overload
        foreach (array_chunk($insertBatch, 100) as $chunk) {
            AnggotaEkskul::insert($chunk);
        }

        // =============================================
        // 6. STATISTIK AKHIR
        // =============================================
        $this->command->newLine();
        $this->command->info("✅ Selesai! Data Ekstrakurikuler berhasil di-seed.");
        $this->command->newLine();

        $this->command->info("📊 Statistik Anggota per Ekskul:");
        $this->command->info("   ┌─────────────────────────────────────┬──────────┐");
        $this->command->info("   │ Ekskul                              │ Anggota  │");
        $this->command->info("   ├─────────────────────────────────────┼──────────┤");

        foreach ($ekskulModels as $nama => $ekskul) {
            $count = AnggotaEkskul::where('ekskul_id', $ekskul->id)->count();
            $namaPadded = str_pad($nama, 35);
            $countPadded = str_pad((string) $count, 8);
            $this->command->info("   │ {$namaPadded} │ {$countPadded} │");
        }

        $this->command->info("   ├─────────────────────────────────────┼──────────┤");
        $totalPendaftaran = AnggotaEkskul::count();
        $this->command->info("   │ TOTAL PENDAFTARAN                   │ " . str_pad((string) $totalPendaftaran, 8) . " │");
        $this->command->info("   └─────────────────────────────────────┴──────────┘");
    }
}
