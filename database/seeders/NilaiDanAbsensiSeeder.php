<?php

namespace Database\Seeders;

use App\Models\AnggotaEkskul;
use App\Models\Attendance;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Score;
use App\Models\Subject;
use App\Models\SubjectScore;
use App\Models\TahunAjaran;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NilaiDanAbsensiSeeder extends Seeder
{
    /**
     * ================================================================
     *  SEEDER DATA DUMMY NILAI & ABSENSI LENGKAP
     *  Tahun Ajaran 2026/2027 Semester Ganjil (Juli - Oktober 2026)
     * ================================================================
     *
     *  Logika Profil Siswa (3 Cluster):
     *  ┌───────────┬──────┬────────────┬──────────────┬──────────────┬────────────┐
     *  │ Cluster   │ %    │ Kehadiran  │ Formatif     │ UTS          │ Ekskul     │
     *  ├───────────┼──────┼────────────┼──────────────┼──────────────┼────────────┤
     *  │ A Prestasi│ 20%  │ 98-100%    │ 85-98        │ 85-98        │ A (95-100%)│
     *  │ B Reguler │ 70%  │ 88-97%     │ 75-84        │ 75-84        │ B (85-94%) │
     *  │ C Masalah │ 10%  │ <85%       │ 50-74        │ 55-72        │ C (<80%)   │
     *  └───────────┴──────┴────────────┴──────────────┴──────────────┴────────────┘
     *
     *  Output:
     *  - Rekap Absensi Harian (Juli-Oktober 2026) per siswa
     *  - Nilai Akademis (Formatif 1-4 + UTS + Nilai Akhir) per mapel per siswa
     *  - Nilai Ekskul (Predikat + Deskripsi Catatan Pembina)
     *  - Score criteria (SMART) untuk ranking
     *
     *  Rumus Nilai Akhir = (Rata-rata Formatif × 40%) + (UTS × 60%)
     */

    // ─── Konfigurasi Cluster ────────────────────────────────────────
    private const CLUSTERS = [
        'A' => [
            'label'             => 'Berprestasi',
            'pct'               => 0.20,
            'hadir_pct_min'     => 98,
            'hadir_pct_max'     => 100,
            'alpha_min'         => 0,
            'alpha_max'         => 0,
            'formatif_min'      => 85,
            'formatif_max'      => 98,
            'uts_min'           => 85,
            'uts_max'           => 98,
            'ekskul_hadir_min'  => 95,
            'ekskul_hadir_max'  => 100,
            'ekskul_predikat'   => 'A',
        ],
        'B' => [
            'label'             => 'Reguler',
            'pct'               => 0.70,
            'hadir_pct_min'     => 88,
            'hadir_pct_max'     => 97,
            'alpha_min'         => 0,
            'alpha_max'         => 1,
            'formatif_min'      => 75,
            'formatif_max'      => 84,
            'uts_min'           => 75,
            'uts_max'           => 84,
            'ekskul_hadir_min'  => 85,
            'ekskul_hadir_max'  => 94,
            'ekskul_predikat'   => 'B',
        ],
        'C' => [
            'label'             => 'Bermasalah/Remidial',
            'pct'               => 0.10,
            'hadir_pct_min'     => 70,
            'hadir_pct_max'     => 84,
            'alpha_min'         => 3,
            'alpha_max'         => 7,
            'formatif_min'      => 50,
            'formatif_max'      => 74,
            'uts_min'           => 55,
            'uts_max'           => 72,
            'ekskul_hadir_min'  => 60,
            'ekskul_hadir_max'  => 79,
            'ekskul_predikat'   => 'C',
        ],
    ];

    // ─── Mapping Mapel per Jurusan ──────────────────────────────────
    // Mapel umum untuk semua jurusan
    private const MAPEL_UMUM = [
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
        'Simulasi dan Komunikasi Digital (Simkomdig)',
        'Fisika',
        'Kimia',
        'Ekonomi Bisnis',
        'Bimbingan Konseling (BK)',
        'Projek Penguatan Profil Pelajar Pancasila (P5)',
        'Produk Kreatif dan Kewirausahaan (PKK)',
    ];

    private const MAPEL_TMI = [
        'Gambar Teknik Mesin',
        'Teknologi Mekanik',
        'Kelistrikan Mesin dan Konversi Energi',
        'Mekanika Teknik dan Elemen Mesin',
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
    ];

    private const MAPEL_AKL = [
        'Etika Profesi',
        'Aplikasi Pengolah Angka / Spreadsheet',
        'Akuntansi Dasar',
        'Perbankan Dasar',
        'Praktikum Akuntansi Perusahaan Jasa',
        'Praktikum Akuntansi Perusahaan Dagang',
        'Praktikum Akuntansi Perusahaan Manufaktur',
        'Praktikum Akuntansi Lembaga / Instansi Pemerintah',
        'Akuntansi Keuangan',
        'Komputer Akuntansi (MYOB / Accurate)',
        'Administrasi Pajak',
    ];

    // ─── Catatan Pembina Ekskul ─────────────────────────────────────
    private const CATATAN_PREDIKAT = [
        'A' => [
            'Menunjukkan dedikasi tinggi dan konsistensi dalam setiap kegiatan ekskul. Berpotensi menjadi pemimpin.',
            'Aktif, disiplin, dan menjadi teladan bagi anggota lainnya. Prestasi sangat memuaskan.',
            'Sangat antusias dan menunjukkan perkembangan keterampilan yang luar biasa. Patut dipertahankan.',
            'Memiliki inisiatif tinggi, selalu hadir tepat waktu, dan berkontribusi positif dalam setiap kegiatan.',
            'Menguasai materi dan keterampilan dengan sangat baik. Layak diikutsertakan dalam kompetisi.',
        ],
        'B' => [
            'Cukup aktif dan menunjukkan minat yang baik dalam kegiatan ekskul. Perlu ditingkatkan konsistensinya.',
            'Kehadiran cukup baik, namun perlu lebih aktif dalam berpartisipasi. Potensi untuk berkembang ada.',
            'Menunjukkan kemajuan yang stabil. Disarankan untuk lebih sering berlatih di luar jadwal.',
            'Sikap kooperatif dan mampu bekerja sama dalam tim. Perlu meningkatkan kehadiran.',
            'Memiliki dasar keterampilan yang baik. Dengan latihan lebih intensif, bisa meraih predikat A.',
        ],
        'C' => [
            'Kehadiran kurang memadai sehingga perkembangan keterampilan terhambat. Perlu perhatian khusus.',
            'Minat terhadap ekskul masih perlu ditingkatkan. Disarankan konsultasi dengan wali kelas.',
            'Sering tidak hadir tanpa keterangan. Perlu bimbingan dan motivasi agar lebih aktif.',
            'Partisipasi dalam kegiatan masih sangat minim. Diharapkan ada perbaikan di semester berikutnya.',
            'Keterampilan dasar belum dikuasai dengan baik akibat minimnya kehadiran. Perlu pendampingan.',
        ],
    ];

    // ─── Periode Semester ───────────────────────────────────────────
    private const SEMESTER_START = '2026-07-13'; // Senin, 13 Juli 2026 (awal semester ganjil)
    private const SEMESTER_END   = '2026-10-17'; // Sabtu, 17 Oktober 2026

    // ─── Hari libur nasional / cuti bersama Jul-Okt 2026 ────────────
    private const HOLIDAYS = [
        '2026-07-17', // Isra Mi'raj Nabi Muhammad SAW
        '2026-07-29', // Tahun Baru Hijriyah 1448 H
        '2026-08-17', // Hari Kemerdekaan RI
        '2026-10-07', // Maulid Nabi Muhammad SAW
    ];

    /**
     * Run the seeder.
     */
    public function run(): void
    {
        $startTime = microtime(true);

        $this->command->newLine();
        $this->command->info('╔══════════════════════════════════════════════════════════════╗');
        $this->command->info('║   SEEDER NILAI & ABSENSI — TA 2026/2027 GANJIL             ║');
        $this->command->info('║   360 Siswa × 44 Mapel × 4 Bulan (Jul-Okt 2026)            ║');
        $this->command->info('╚══════════════════════════════════════════════════════════════╝');
        $this->command->newLine();

        // ═══════════════════════════════════════════════════════════
        // STEP 1: Pastikan Tahun Ajaran 2026/2027 Ganjil aktif
        // ═══════════════════════════════════════════════════════════
        $this->command->info('📅 STEP 1: Menyiapkan Tahun Ajaran...');
        $tahunAjaran = $this->ensureTahunAjaran();
        $this->command->info("   ✅ Tahun Ajaran: {$tahunAjaran->nama_tahun} — {$tahunAjaran->semester} (ID: {$tahunAjaran->id})");

        // ═══════════════════════════════════════════════════════════
        // STEP 2: Ambil semua data yang diperlukan
        // ═══════════════════════════════════════════════════════════
        $this->command->info('📦 STEP 2: Memuat data siswa, kelas, mapel, dan ekskul...');

        $allSiswa = User::where('role', 'siswa')
            ->with(['kelas.jurusan'])
            ->get();

        if ($allSiswa->count() < 360) {
            $this->command->warn("⚠️  Jumlah siswa ditemukan: {$allSiswa->count()} (diharapkan 360). Jalankan SiswaSeeder terlebih dahulu.");
        }

        $allSubjects = Subject::all()->keyBy('nama_mapel');
        $allEkskulAnggota = AnggotaEkskul::all()->groupBy('siswa_id');

        $this->command->info("   📊 {$allSiswa->count()} siswa, {$allSubjects->count()} mapel dimuat.");

        // ═══════════════════════════════════════════════════════════
        // STEP 3: Assign cluster profil ke setiap siswa
        // ═══════════════════════════════════════════════════════════
        $this->command->info('🎯 STEP 3: Mengassign cluster profil siswa...');
        $clusterMap = $this->assignClusters($allSiswa);

        $countA = collect($clusterMap)->where(fn($v) => $v === 'A')->count();
        $countB = collect($clusterMap)->where(fn($v) => $v === 'B')->count();
        $countC = collect($clusterMap)->where(fn($v) => $v === 'C')->count();

        $this->command->info("   🏅 Cluster A (Berprestasi)       : {$countA} siswa");
        $this->command->info("   📗 Cluster B (Reguler)            : {$countB} siswa");
        $this->command->info("   ⚠️  Cluster C (Bermasalah/Remidial): {$countC} siswa");

        // ═══════════════════════════════════════════════════════════
        // STEP 4: Generate Hari Efektif KBM
        // ═══════════════════════════════════════════════════════════
        $this->command->info('📆 STEP 4: Menghitung hari efektif KBM...');
        $hariEfektif = $this->getHariEfektif();
        $totalHariEfektif = count($hariEfektif);
        $this->command->info("   📊 Total hari efektif (Senin-Jumat, excl. libur): {$totalHariEfektif} hari");

        // ═══════════════════════════════════════════════════════════
        // STEP 5: Bersihkan data lama (hanya untuk TA ini)
        // ═══════════════════════════════════════════════════════════
        $this->command->info('🧹 STEP 5: Membersihkan data lama TA 2026/2027 Ganjil...');
        $this->cleanOldData($tahunAjaran->id);
        $this->command->info('   ✅ Data lama dibersihkan.');

        // ═══════════════════════════════════════════════════════════
        // STEP 6: Generate Absensi Harian
        // ═══════════════════════════════════════════════════════════
        $this->command->info('📝 STEP 6: Generating absensi harian (ini mungkin memerlukan beberapa detik)...');
        $attendanceStats = $this->generateAttendance($allSiswa, $clusterMap, $hariEfektif, $tahunAjaran);
        $this->command->info("   ✅ {$attendanceStats['total']} record absensi berhasil dibuat.");

        // ═══════════════════════════════════════════════════════════
        // STEP 7: Generate Nilai Akademis (Formatif + UTS + Akhir)
        // ═══════════════════════════════════════════════════════════
        $this->command->info('📚 STEP 7: Generating nilai akademis per mapel...');
        $nilaiStats = $this->generateNilaiAkademis($allSiswa, $clusterMap, $allSubjects, $tahunAjaran);
        $this->command->info("   ✅ {$nilaiStats['total']} record nilai berhasil dibuat.");
        $this->command->info("   📊 Rata-rata Nilai Akhir: {$nilaiStats['avg_akhir']}");

        // ═══════════════════════════════════════════════════════════
        // STEP 8: Generate Nilai Ekskul
        // ═══════════════════════════════════════════════════════════
        $this->command->info('🏅 STEP 8: Generating nilai ekskul...');
        $ekskulStats = $this->generateNilaiEkskul($allSiswa, $clusterMap, $allEkskulAnggota);
        $this->command->info("   ✅ {$ekskulStats['total']} anggota ekskul diperbarui predikat & deskripsi.");

        // ═══════════════════════════════════════════════════════════
        // STEP 9: Generate Score Criteria (SMART ranking)
        // ═══════════════════════════════════════════════════════════
        $this->command->info('🏆 STEP 9: Generating score criteria untuk ranking SMART...');
        $criteriaStats = $this->generateScoreCriteria($allSiswa, $clusterMap, $attendanceStats, $nilaiStats, $tahunAjaran);
        $this->command->info("   ✅ {$criteriaStats['total']} record score criteria dibuat.");

        // ═══════════════════════════════════════════════════════════
        // RINGKASAN AKHIR
        // ═══════════════════════════════════════════════════════════
        $elapsed = round(microtime(true) - $startTime, 2);

        $this->command->newLine();
        $this->command->info('╔══════════════════════════════════════════════════════════════╗');
        $this->command->info('║                    ✅ SEEDER SELESAI!                       ║');
        $this->command->info('╠══════════════════════════════════════════════════════════════╣');
        $this->command->info("║  📅 Tahun Ajaran    : {$tahunAjaran->nama_tahun} {$tahunAjaran->semester}");
        $this->command->info("║  👨‍🎓 Total Siswa     : {$allSiswa->count()}");
        $this->command->info("║  📝 Record Absensi  : {$attendanceStats['total']}");
        $this->command->info("║  📚 Record Nilai    : {$nilaiStats['total']}");
        $this->command->info("║  🏅 Ekskul Updated  : {$ekskulStats['total']}");
        $this->command->info("║  🏆 Score Criteria  : {$criteriaStats['total']}");
        $this->command->info("║  ⏱️  Waktu Eksekusi  : {$elapsed} detik");
        $this->command->info('╚══════════════════════════════════════════════════════════════╝');
        $this->command->newLine();

        // Statistik per cluster
        $this->printClusterStats($allSiswa, $clusterMap, $attendanceStats, $nilaiStats);
    }

    // ═════════════════════════════════════════════════════════════════
    //  HELPER: Pastikan Tahun Ajaran 2026/2027 Ganjil ada dan aktif
    // ═════════════════════════════════════════════════════════════════
    private function ensureTahunAjaran(): TahunAjaran
    {
        // Nonaktifkan semua TA lain terlebih dahulu
        TahunAjaran::where('status_aktif', true)->update(['status_aktif' => false]);

        return TahunAjaran::firstOrCreate(
            [
                'nama_tahun' => '2026/2027',
                'semester'   => 'Ganjil',
            ],
            [
                'status_aktif' => true,
            ]
        );
    }

    // ═════════════════════════════════════════════════════════════════
    //  HELPER: Assign cluster profil ke siswa secara acak proporsional
    // ═════════════════════════════════════════════════════════════════
    private function assignClusters($allSiswa): array
    {
        $total = $allSiswa->count();
        $countA = (int) round($total * 0.20); // 72
        $countC = (int) round($total * 0.10); // 36
        $countB = $total - $countA - $countC; // 252

        // Shuffle siswa IDs dan assign cluster
        $shuffledIds = $allSiswa->pluck('id')->shuffle()->values();
        $map = [];
        $idx = 0;

        for ($i = 0; $i < $countA; $i++) {
            $map[$shuffledIds[$idx++]] = 'A';
        }
        for ($i = 0; $i < $countB; $i++) {
            $map[$shuffledIds[$idx++]] = 'B';
        }
        for ($i = 0; $i < $countC; $i++) {
            $map[$shuffledIds[$idx++]] = 'C';
        }

        return $map;
    }

    // ═════════════════════════════════════════════════════════════════
    //  HELPER: Hitung hari efektif KBM (Senin-Jumat, exclude libur)
    // ═════════════════════════════════════════════════════════════════
    private function getHariEfektif(): array
    {
        $start = Carbon::parse(self::SEMESTER_START);
        $end   = Carbon::parse(self::SEMESTER_END);
        $holidays = array_flip(self::HOLIDAYS);

        $hariEfektif = [];
        $period = CarbonPeriod::create($start, $end);

        foreach ($period as $date) {
            // Hanya Senin-Jumat
            if ($date->isWeekday() && !isset($holidays[$date->format('Y-m-d')])) {
                $hariEfektif[] = $date->format('Y-m-d');
            }
        }

        return $hariEfektif;
    }

    // ═════════════════════════════════════════════════════════════════
    //  HELPER: Bersihkan data lama untuk TA tertentu
    // ═════════════════════════════════════════════════════════════════
    private function cleanOldData(int $tahunAjaranId): void
    {
        // Hapus attendance untuk periode Juli-Oktober 2026
        Attendance::where('tahun_ajaran_id', $tahunAjaranId)->delete();

        // Hapus subject_scores untuk TA ini
        SubjectScore::where('tahun_ajaran_id', $tahunAjaranId)->delete();

        // Hapus scores criteria untuk TA ini
        Score::where('tahun_ajaran_id', $tahunAjaranId)->delete();

        // Reset predikat & deskripsi di anggota_ekskul (set null, bukan hapus anggota)
        AnggotaEkskul::query()->update(['predikat' => null, 'deskripsi' => null]);
    }

    // ═════════════════════════════════════════════════════════════════
    //  GENERATE ABSENSI HARIAN
    //  Menghasilkan rekap hadir/sakit/izin/alpa untuk setiap siswa
    //  sesuai profil cluster-nya.
    // ═════════════════════════════════════════════════════════════════
    private function generateAttendance($allSiswa, $clusterMap, $hariEfektif, $tahunAjaran): array
    {
        $totalHari = count($hariEfektif);
        $insertBatch = [];
        $perSiswaStats = []; // [user_id => [hadir, sakit, izin, alpa]]
        $now = now()->format('Y-m-d H:i:s');

        foreach ($allSiswa as $siswa) {
            $cluster = $clusterMap[$siswa->id] ?? 'B';
            $cfg = self::CLUSTERS[$cluster];

            // Hitung jumlah alpha berdasarkan cluster
            $alphaCount = rand($cfg['alpha_min'], $cfg['alpha_max']);

            // Hitung target kehadiran
            $targetHadirPct = rand($cfg['hadir_pct_min'], $cfg['hadir_pct_max']) / 100;
            $targetHadir = (int) round($totalHari * $targetHadirPct);

            // Sisanya: sakit + izin + alpa
            $tidakHadir = $totalHari - $targetHadir;

            // Untuk Cluster C, alpha sudah ditentukan, sisa izin/sakit
            if ($tidakHadir < $alphaCount) {
                $alphaCount = $tidakHadir;
            }

            $sisaTidakHadir = $tidakHadir - $alphaCount;
            // Bagi sisa antara sakit dan izin
            $sakitCount = (int) round($sisaTidakHadir * 0.6); // 60% sakit
            $izinCount  = $sisaTidakHadir - $sakitCount;        // 40% izin

            // Buat array status untuk setiap hari
            $statusArray = array_merge(
                array_fill(0, $targetHadir, 'hadir'),
                array_fill(0, $sakitCount, 'sakit'),
                array_fill(0, $izinCount, 'izin'),
                array_fill(0, $alphaCount, 'alpa')
            );

            // Pastikan jumlahnya pas
            while (count($statusArray) < $totalHari) {
                $statusArray[] = 'hadir';
            }
            $statusArray = array_slice($statusArray, 0, $totalHari);
            shuffle($statusArray); // Acak distribusi

            // Statistik per siswa
            $stats = ['hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0];

            foreach ($hariEfektif as $idx => $tanggal) {
                $status = $statusArray[$idx];
                $stats[$status]++;

                // Generate check_in time berdasarkan status
                $checkIn = null;
                $keterangan = null;
                $isApproved = null;

                if ($status === 'hadir') {
                    // Cluster A: selalu tepat waktu (07:00-07:15)
                    // Cluster B: biasanya tepat waktu (06:55-07:20)
                    // Cluster C: kadang terlambat (07:00-07:30)
                    $checkIn = match ($cluster) {
                        'A' => sprintf('%02d:%02d:00', 7, rand(0, 14)),
                        'B' => sprintf('%02d:%02d:00', rand(6, 7), $this->randomMinute($cluster)),
                        'C' => sprintf('%02d:%02d:00', 7, rand(0, 30)),
                    };
                    $isApproved = true;
                } elseif ($status === 'sakit') {
                    $keterangan = $this->getRandomKeterangan('sakit');
                    $isApproved = true;
                } elseif ($status === 'izin') {
                    $keterangan = $this->getRandomKeterangan('izin');
                    $isApproved = true;
                }
                // alpa: check_in null, keterangan null, is_approved null

                $insertBatch[] = [
                    'user_id'         => $siswa->id,
                    'id_siswa'        => $siswa->id_siswa,
                    'date'            => $tanggal,
                    'check_in'        => $checkIn,
                    'status'          => $status,
                    'keterangan'      => $keterangan,
                    'bukti_gambar'    => null,
                    'is_approved'     => $isApproved,
                    'tahun_ajaran_id' => $tahunAjaran->id,
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ];
            }

            $perSiswaStats[$siswa->id] = $stats;
        }

        // Bulk insert dalam chunks (1000 per chunk untuk kecepatan)
        $chunks = array_chunk($insertBatch, 1000);
        $progressBar = $this->command->getOutput()->createProgressBar(count($chunks));
        $progressBar->setFormat('   ⏳ Inserting absensi: %current%/%max% chunks [%bar%] %percent:3s%%');
        $progressBar->start();

        foreach ($chunks as $chunk) {
            DB::table('attendances')->insert($chunk);
            $progressBar->advance();
        }

        $progressBar->finish();
        $this->command->newLine();

        return [
            'total'    => count($insertBatch),
            'per_siswa' => $perSiswaStats,
        ];
    }

    // ═════════════════════════════════════════════════════════════════
    //  GENERATE NILAI AKADEMIS
    //  Formatif 1-4 + UTS + Nilai Akhir per mapel per siswa
    // ═════════════════════════════════════════════════════════════════
    private function generateNilaiAkademis($allSiswa, $clusterMap, $allSubjects, $tahunAjaran): array
    {
        $insertBatch = [];
        $now = now()->format('Y-m-d H:i:s');
        $totalNilaiAkhirSum = 0;
        $totalNilaiAkhirCount = 0;
        $perSiswaNilaiAkhir = []; // [user_id => rata-rata nilai akhir dari semua mapel]

        foreach ($allSiswa as $siswa) {
            $cluster = $clusterMap[$siswa->id] ?? 'B';
            $cfg = self::CLUSTERS[$cluster];

            // Tentukan mapel yang relevan berdasarkan jurusan
            $mapelSiswa = $this->getMapelForSiswa($siswa, $allSubjects);
            $sumNilaiAkhir = 0;
            $countMapel = 0;

            foreach ($mapelSiswa as $subjectId) {
                // Generate 3-4 nilai formatif
                $jumlahFormatif = rand(3, 4);
                $formatifScores = [];

                for ($f = 1; $f <= $jumlahFormatif; $f++) {
                    $score = $this->randomScore($cfg['formatif_min'], $cfg['formatif_max']);
                    $formatifScores[] = $score;

                    $insertBatch[] = [
                        'user_id'         => $siswa->id,
                        'subject_id'      => $subjectId,
                        'score'           => $score,
                        'tahun_ajaran_id' => $tahunAjaran->id,
                        'tipe_nilai'      => "formatif_{$f}",
                        'created_at'      => $now,
                        'updated_at'      => $now,
                    ];
                }

                // Generate nilai UTS
                $utsScore = $this->randomScore($cfg['uts_min'], $cfg['uts_max']);
                $insertBatch[] = [
                    'user_id'         => $siswa->id,
                    'subject_id'      => $subjectId,
                    'score'           => $utsScore,
                    'tahun_ajaran_id' => $tahunAjaran->id,
                    'tipe_nilai'      => 'uts',
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ];

                // Hitung Nilai Akhir: (Rata-rata Formatif × 40%) + (UTS × 60%)
                $avgFormatif = array_sum($formatifScores) / count($formatifScores);
                $nilaiAkhir = round(($avgFormatif * 0.40) + ($utsScore * 0.60), 2);

                $insertBatch[] = [
                    'user_id'         => $siswa->id,
                    'subject_id'      => $subjectId,
                    'score'           => $nilaiAkhir,
                    'tahun_ajaran_id' => $tahunAjaran->id,
                    'tipe_nilai'      => 'nilai_akhir',
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ];

                $sumNilaiAkhir += $nilaiAkhir;
                $countMapel++;
                $totalNilaiAkhirSum += $nilaiAkhir;
                $totalNilaiAkhirCount++;
            }

            // Rata-rata nilai akhir semua mapel untuk siswa ini
            $perSiswaNilaiAkhir[$siswa->id] = $countMapel > 0
                ? round($sumNilaiAkhir / $countMapel, 2)
                : 0;
        }

        // Bulk insert dalam chunks
        $chunks = array_chunk($insertBatch, 1000);
        $progressBar = $this->command->getOutput()->createProgressBar(count($chunks));
        $progressBar->setFormat('   ⏳ Inserting nilai: %current%/%max% chunks [%bar%] %percent:3s%%');
        $progressBar->start();

        foreach ($chunks as $chunk) {
            DB::table('subject_scores')->insert($chunk);
            $progressBar->advance();
        }

        $progressBar->finish();
        $this->command->newLine();

        $avgAkhir = $totalNilaiAkhirCount > 0
            ? round($totalNilaiAkhirSum / $totalNilaiAkhirCount, 2)
            : 0;

        return [
            'total'         => count($insertBatch),
            'avg_akhir'     => $avgAkhir,
            'per_siswa_avg' => $perSiswaNilaiAkhir,
        ];
    }

    // ═════════════════════════════════════════════════════════════════
    //  GENERATE NILAI EKSKUL (Update predikat & deskripsi)
    // ═════════════════════════════════════════════════════════════════
    private function generateNilaiEkskul($allSiswa, $clusterMap, $allEkskulAnggota): array
    {
        $updatedCount = 0;

        foreach ($allSiswa as $siswa) {
            $cluster = $clusterMap[$siswa->id] ?? 'B';
            $predikat = self::CLUSTERS[$cluster]['ekskul_predikat'];

            // Ambil semua keanggotaan ekskul siswa ini
            $anggotaList = $allEkskulAnggota->get($siswa->id, collect());

            foreach ($anggotaList as $anggota) {
                // Pilih deskripsi catatan pembina secara acak dari pool
                $catatanPool = self::CATATAN_PREDIKAT[$predikat];
                $deskripsi = $catatanPool[array_rand($catatanPool)];

                AnggotaEkskul::where('id', $anggota->id)->update([
                    'predikat'  => $predikat,
                    'deskripsi' => $deskripsi,
                ]);

                $updatedCount++;
            }
        }

        return ['total' => $updatedCount];
    }

    // ═════════════════════════════════════════════════════════════════
    //  GENERATE SCORE CRITERIA (untuk SMART Ranking)
    //  - Kriteria 1: Nilai Akademik (benefit, weight 50)
    //  - Kriteria 2: Ketidakhadiran (cost, weight 20)
    //  - Kriteria 3: Prestasi (benefit, weight 30)
    // ═════════════════════════════════════════════════════════════════
    private function generateScoreCriteria($allSiswa, $clusterMap, $attendanceStats, $nilaiStats, $tahunAjaran): array
    {
        // Ambil criteria IDs
        $criteria = DB::table('criteria')->get()->keyBy('name');

        $nilaiAkademikId  = $criteria->get('Nilai Akademik')?->id;
        $ketidakhadiranId = $criteria->get('Ketidakhadiran')?->id;
        $prestasiId       = $criteria->get('Prestasi')?->id;

        if (!$nilaiAkademikId || !$ketidakhadiranId || !$prestasiId) {
            $this->command->warn('   ⚠️  Criteria tidak lengkap. Pastikan DatabaseSeeder sudah dijalankan.');
            return ['total' => 0];
        }

        $insertBatch = [];
        $now = now()->format('Y-m-d H:i:s');

        foreach ($allSiswa as $siswa) {
            $cluster = $clusterMap[$siswa->id] ?? 'B';
            $stats = $attendanceStats['per_siswa'][$siswa->id] ?? ['hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0];
            $avgNilaiAkhir = $nilaiStats['per_siswa_avg'][$siswa->id] ?? 0;

            // Skor Nilai Akademik = rata-rata nilai akhir semua mapel (0-100)
            $insertBatch[] = [
                'user_id'         => $siswa->id,
                'criterion_id'    => $nilaiAkademikId,
                'score'           => $avgNilaiAkhir,
                'tahun_ajaran_id' => $tahunAjaran->id,
                'created_at'      => $now,
                'updated_at'      => $now,
            ];

            // Skor Ketidakhadiran = jumlah hari alpa (cost criterion, semakin kecil semakin baik)
            $totalAlpa = $stats['alpa'] ?? 0;
            $insertBatch[] = [
                'user_id'         => $siswa->id,
                'criterion_id'    => $ketidakhadiranId,
                'score'           => $totalAlpa,
                'tahun_ajaran_id' => $tahunAjaran->id,
                'created_at'      => $now,
                'updated_at'      => $now,
            ];

            // Skor Prestasi: berdasarkan cluster
            // Cluster A: 85-100, Cluster B: 65-84, Cluster C: 40-64
            $prestasiScore = match ($cluster) {
                'A' => rand(85, 100),
                'B' => rand(65, 84),
                'C' => rand(40, 64),
            };
            $insertBatch[] = [
                'user_id'         => $siswa->id,
                'criterion_id'    => $prestasiId,
                'score'           => $prestasiScore,
                'tahun_ajaran_id' => $tahunAjaran->id,
                'created_at'      => $now,
                'updated_at'      => $now,
            ];
        }

        // Bulk insert
        foreach (array_chunk($insertBatch, 500) as $chunk) {
            DB::table('scores')->insert($chunk);
        }

        return ['total' => count($insertBatch)];
    }

    // ═════════════════════════════════════════════════════════════════
    //  HELPER: Mendapatkan daftar subject_id mapel per siswa
    //  berdasarkan jurusan (AKL / TMI)
    // ═════════════════════════════════════════════════════════════════
    private function getMapelForSiswa($siswa, $allSubjects): array
    {
        $subjectIds = [];

        // Mapel umum
        foreach (self::MAPEL_UMUM as $nama) {
            if ($subject = $allSubjects->get($nama)) {
                $subjectIds[] = $subject->id;
            }
        }

        // Mapel jurusan
        $kodeJurusan = $siswa->kelas?->jurusan?->kode_jurusan ?? '';

        if (stripos($kodeJurusan, 'AKL') !== false) {
            foreach (self::MAPEL_AKL as $nama) {
                if ($subject = $allSubjects->get($nama)) {
                    $subjectIds[] = $subject->id;
                }
            }
        } else {
            // Default: TMI
            foreach (self::MAPEL_TMI as $nama) {
                if ($subject = $allSubjects->get($nama)) {
                    $subjectIds[] = $subject->id;
                }
            }
        }

        return $subjectIds;
    }

    // ═════════════════════════════════════════════════════════════════
    //  HELPER: Generate random score dengan distribusi normal-ish
    // ═════════════════════════════════════════════════════════════════
    private function randomScore(int $min, int $max): float
    {
        // Gunakan rata-rata 2 random untuk distribusi yang lebih mendekati tengah
        $r1 = rand($min * 100, $max * 100);
        $r2 = rand($min * 100, $max * 100);
        return round(($r1 + $r2) / 200, 1);
    }

    // ═════════════════════════════════════════════════════════════════
    //  HELPER: Random menit untuk check-in
    // ═════════════════════════════════════════════════════════════════
    private function randomMinute(string $cluster): int
    {
        return match ($cluster) {
            'A' => rand(0, 10),
            'B' => rand(0, 20),
            'C' => rand(5, 35),
            default => rand(0, 15),
        };
    }

    // ═════════════════════════════════════════════════════════════════
    //  HELPER: Random keterangan absensi
    // ═════════════════════════════════════════════════════════════════
    private function getRandomKeterangan(string $status): string
    {
        $sakit = [
            'Demam tinggi, istirahat di rumah.',
            'Flu dan batuk, ke dokter.',
            'Sakit perut, tidak bisa masuk.',
            'Sakit kepala migrain.',
            'Alergi kulit, perlu istirahat.',
            'Sakit gigi, ke dokter gigi.',
            'Diare, butuh istirahat total.',
            'Tipes, rawat jalan.',
            'Masuk angin, kurang enak badan.',
            'Vertigo, tidak memungkinkan masuk.',
        ];

        $izin = [
            'Acara keluarga (pernikahan saudara).',
            'Mengurus surat pindah domisili.',
            'Mengantar orang tua ke rumah sakit.',
            'Mengikuti lomba di luar sekolah.',
            'Urusan keluarga mendesak.',
            'Mengurus perpanjangan KTP/KIA.',
            'Ada keperluan keluarga di luar kota.',
            'Menghadiri pemakaman kerabat.',
            'Izin mengikuti kegiatan daerah.',
            'Mengantarkan adik/kakak ke sekolah baru.',
        ];

        $pool = $status === 'sakit' ? $sakit : $izin;
        return $pool[array_rand($pool)];
    }

    // ═════════════════════════════════════════════════════════════════
    //  PRINT: Statistik detail per cluster
    // ═════════════════════════════════════════════════════════════════
    private function printClusterStats($allSiswa, $clusterMap, $attendanceStats, $nilaiStats): void
    {
        $this->command->info('📊 STATISTIK PER CLUSTER:');
        $this->command->info('┌──────────────────────────┬───────────────┬───────────────┬───────────────┐');
        $this->command->info('│ Metrik                   │ Cluster A     │ Cluster B     │ Cluster C     │');
        $this->command->info('├──────────────────────────┼───────────────┼───────────────┼───────────────┤');

        $clusterData = ['A' => [], 'B' => [], 'C' => []];

        foreach ($allSiswa as $siswa) {
            $c = $clusterMap[$siswa->id] ?? 'B';
            $stats = $attendanceStats['per_siswa'][$siswa->id] ?? ['hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0];
            $totalHari = $stats['hadir'] + $stats['sakit'] + $stats['izin'] + $stats['alpa'];
            $hadirPct = $totalHari > 0 ? round(($stats['hadir'] / $totalHari) * 100, 1) : 0;

            $clusterData[$c][] = [
                'hadir_pct' => $hadirPct,
                'alpa'      => $stats['alpa'],
                'nilai_avg' => $nilaiStats['per_siswa_avg'][$siswa->id] ?? 0,
            ];
        }

        // Hitung rata-rata per cluster
        foreach (['Kehadiran (%)', 'Rata-rata Alpha', 'Rata-rata Nilai'] as $metrik) {
            $vals = [];
            foreach (['A', 'B', 'C'] as $c) {
                $data = collect($clusterData[$c]);
                $val = match ($metrik) {
                    'Kehadiran (%)'   => $data->avg('hadir_pct'),
                    'Rata-rata Alpha' => $data->avg('alpa'),
                    'Rata-rata Nilai' => $data->avg('nilai_avg'),
                };
                $vals[$c] = $val !== null ? number_format($val, 1) : '0.0';
            }

            $metrikPad = str_pad($metrik, 24);
            $valA = str_pad($vals['A'], 13);
            $valB = str_pad($vals['B'], 13);
            $valC = str_pad($vals['C'], 13);
            $this->command->info("│ {$metrikPad} │ {$valA} │ {$valB} │ {$valC} │");
        }

        $this->command->info('└──────────────────────────┴───────────────┴───────────────┴───────────────┘');
        $this->command->newLine();
    }
}
