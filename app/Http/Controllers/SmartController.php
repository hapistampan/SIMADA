<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Criterion;
use App\Models\Score;
use App\Models\RankingResult;
use App\Models\SmartRawScore;
use App\Models\AnggotaEkskul;
use App\Imports\DataNilaiFixImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class SmartController extends Controller
{
    /**
     * Tampilan SPK SMART Multi-Tier:
     * - Tab 1: Juara Umum Calon Lulusan (Khusus Kelas 12 & Penuntun Karir BKK)
     * - Tab 2: Ranking Per Tingkat / Angkatan (Kelas 10, 11, 12)
     * - Tab 3: Ranking Per Jurusan (AKL / TMI per Tingkat)
     * - Tab 4: Ranking Per Kelas (X.1 AKL, X.2 AKL, dst. -> Rank 1-20)
     */
    public function index(Request $request)
    {
        $activeTab = $request->input('tab', 'juara_umum'); // default: juara_umum (khusus kelas 12)
        $selectedTingkat = $request->input('tingkat', '10');
        $selectedJurusan = $request->input('jurusan', 'AKL');
        $selectedKelas = $request->input('kelas', 'X.1 AKL');

        $query = RankingResult::with(['user.kelas.jurusan']);

        // Filter berdasarkan Tab Aktif
        if ($activeTab === 'juara_umum') {
            // KHUSUS KELAS 12: Juara Umum Calon Lulusan & Bimbingan Karir
            $query->where('tingkat', '12')->whereNotNull('rank_juara_umum')->orderBy('rank_juara_umum', 'asc');
        } elseif ($activeTab === 'tingkat') {
            // Filter Per Angkatan (Tingkat 10, 11, atau 12)
            $query->where('tingkat', $selectedTingkat)->orderBy('rank_tingkat', 'asc');
        } elseif ($activeTab === 'jurusan') {
            // Filter Per Jurusan pada Tingkat (misal: Kelas 10 AKL, Kelas 12 TMI)
            $query->where('tingkat', $selectedTingkat)
                  ->where('jurusan', $selectedJurusan)
                  ->orderBy('rank_jurusan_tingkat', 'asc');
        } elseif ($activeTab === 'kelas') {
            // Filter Per Kelas spesifik (misal: X.1 AKL -> Rank 1 sampai 20)
            $query->where('kelas', $selectedKelas)->orderBy('rank_kelas', 'asc');
        } else {
            // Mode keseluruhan
            $query->orderBy('final_score', 'desc');
        }

        $results = $query->get();

        // Data statistik & filter list
        $totalRawScores = SmartRawScore::count();
        $totalAllRanked = RankingResult::count();
        $totalKelas12 = RankingResult::where('tingkat', '12')->count();
        $topJuaraUmum = RankingResult::with('user')->where('tingkat', '12')->where('rank_juara_umum', 1)->first();

        $kelasList = SmartRawScore::distinct()->whereNotNull('kelas')->pluck('kelas')->sort()->values();
        if ($kelasList->isEmpty()) {
            $kelasList = \App\Models\Kelas::orderBy('nama_kelas')->pluck('nama_kelas');
        }

        $jurusanList = collect(['AKL', 'TMI']);
        $tingkatList = collect(['10', '11', '12']);

        return view('admin.smart', compact(
            'results',
            'activeTab',
            'selectedTingkat',
            'selectedJurusan',
            'selectedKelas',
            'totalRawScores',
            'totalAllRanked',
            'totalKelas12',
            'topJuaraUmum',
            'kelasList',
            'jurusanList',
            'tingkatList'
        ));
    }

    public function siswaDashboard()
    {
        $result = RankingResult::where('user_id', auth()->id())->first();
        $totalStudents = RankingResult::count();

        $today = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][date('w')];
        $kelas_id = auth()->user()->kelas_id;

        $schedules = collect();
        if ($kelas_id) {
            $schedules = \App\Models\JadwalAkademis::with(['teacher', 'subject'])
                ->where('kelas_id', $kelas_id)
                ->where('hari', $today)
                ->orderBy('start_time')
                ->get();
        }

        $subjectScores = \App\Models\SubjectScore::latestFinalPerSubjectForUser(auth()->id(), true)
            ->sortBy(fn ($item) => $item->subject?->nama_mapel ?? '')
            ->values();
        $academicProfile = app(\App\Services\Ai\AiCareerTutorService::class)->getStudentAcademicProfile(auth()->user());

        return view('siswa.dashboard', compact('result', 'totalStudents', 'schedules', 'today', 'subjectScores', 'academicProfile'));
    }

    /**
     * Import Data Nilai dari Excel "Data Nilai Fix.xlsx"
     */
    public function importExcel(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:20480',
            'tahun_ajaran' => 'nullable|string|max:50',
        ]);

        $tahunAjaran = $request->input('tahun_ajaran', '2026/2027');
        $import = new DataNilaiFixImport($tahunAjaran);

        try {
            Excel::import($import, $request->file('excel_file'));

            $total = $import->totalProcessed;
            return back()->with('success', "Berhasil mengimpor {$total} data siswa dari Excel ke database (SmartRawScore)!");
        } catch (\Throwable $e) {
            return back()->withErrors(['message' => 'Gagal membaca atau memproses file Excel: ' . $e->getMessage()]);
        }
    }

    /**
     * Jalankan Perhitungan SPK SMART Multi-Tier:
     * 1. Normalisasi Bobot Kriteria
     * 2. Hitung Utility SMART tiap siswa
     * 3. Klasifikasi Tingkat (10, 11, 12), Kelas, & Jurusan
     * 4. Hitung Rank Kelas (1-20), Rank Jurusan-Tingkat (1-60), Rank Tingkat (1-120)
     * 5. KHUSUS KELAS 12: Hitung Rank Juara Umum (1-120) & Rekomendasi Karir BKK
     */
    public function calculate(Request $request)
    {
        $this->ensureCriteriaSynchronized();

        $criteria = Criterion::all();
        if ($criteria->isEmpty()) {
            return back()->withErrors(['message' => 'Data kriteria SPK belum tersedia.']);
        }

        $totalWeight = $criteria->sum('weight');
        if ($totalWeight <= 0) {
            return back()->withErrors(['message' => 'Total bobot kriteria harus lebih besar dari 0.']);
        }

        $normalizedWeights = [];
        foreach ($criteria as $c) {
            $normalizedWeights[$c->id] = $c->weight / $totalWeight;
        }

        $hasRawScores = SmartRawScore::exists();

        if ($hasRawScores) {
            $this->calculateFromSmartRawScores($criteria, $normalizedWeights);
        } else {
            $this->calculateFromLiveDatabase($criteria, $normalizedWeights);
        }

        return back()->with('success', 'Perhitungan SPK SMART Multi-Tier berhasil dijalankan! Juara Umum Calon Lulusan (Kelas 12) & Rekomendasi Karir telah siap.');
    }

    /**
     * Parsing Tingkat dari Nama Kelas (misal: 'X.1 AKL' -> '10', 'XI.2 TMI' -> '11', 'XII.3 AKL' -> '12')
     */
    protected function parseTingkat(?string $kelas): string
    {
        $k = trim($kelas ?? '');
        if (preg_match('/^XII[\.\s_]/i', $k) || str_contains($k, 'XII')) {
            return '12';
        }
        if (preg_match('/^XI[\.\s_]/i', $k) || str_contains($k, 'XI')) {
            return '11';
        }
        if (preg_match('/^X[\.\s_]/i', $k) || str_contains($k, 'X')) {
            return '10';
        }
        if (str_contains($k, '12')) {
            return '12';
        }
        if (str_contains($k, '11')) {
            return '11';
        }
        return '10';
    }

    /**
     * Parsing Jurusan dari Kelas jika belum diset (misal: 'X.1 AKL' -> 'AKL', 'XII.2 TMI' -> 'TMI')
     */
    protected function parseJurusan(?string $jurusan, ?string $kelas): string
    {
        if ($jurusan && in_array(strtoupper(trim($jurusan)), ['AKL', 'TMI'])) {
            return strtoupper(trim($jurusan));
        }
        $k = strtoupper(trim($kelas ?? ''));
        if (str_contains($k, 'TMI') || str_contains($k, 'MESIN')) {
            return 'TMI';
        }
        return 'AKL';
    }

    /**
     * Perhitungan SPK SMART Multi-Tier berbasis Data Excel (SmartRawScore)
     * Menggunakan skala normalisasi global (0–100%) agar ranking lintas kelas
     * (Jurusan, Angkatan, dan Juara Umum Kelas 12) konsisten dan adil.
     */
    protected function calculateFromSmartRawScores($criteria, array $normalizedWeights)
    {
        $rawRecords = SmartRawScore::with('user')->get();
        if ($rawRecords->isEmpty()) {
            return;
        }

        $critKehadiran = $criteria->first(fn($c) => str_contains(strtolower($c->name), 'hadir') || str_contains(strtolower($c->name), 'absen'));
        $critAkademik = $criteria->first(fn($c) => str_contains(strtolower($c->name), 'akademik') || str_contains(strtolower($c->name), 'nilai'));
        $critPrestasi = $criteria->first(fn($c) => str_contains(strtolower($c->name), 'prestasi') || str_contains(strtolower($c->name), 'sertifikat'));
        $critEkskul = $criteria->first(fn($c) => str_contains(strtolower($c->name), 'ekskul') || str_contains(strtolower($c->name), 'ekstrakurikuler'));

        // Hitung C_min & C_max secara global agar utilitas semua siswa berada pada skala 0-100% yang sama
        $minKehadiran = (float) ($rawRecords->min('persentase_kehadiran') ?? 0);
        $maxKehadiran = (float) ($rawRecords->max('persentase_kehadiran') ?? 100);

        $minAkademik = (float) ($rawRecords->min('rata_rata_nilai') ?? 0);
        $maxAkademik = (float) ($rawRecords->max('rata_rata_nilai') ?? 100);

        $minPrestasi = (float) ($rawRecords->min('poin_prestasi') ?? 0);
        $maxPrestasi = (float) ($rawRecords->max('poin_prestasi') ?? 100);

        $minEkskul = (float) ($rawRecords->min('jumlah_ekskul') ?? 0);
        $maxEkskul = (float) ($rawRecords->max('jumlah_ekskul') ?? 1);

        $usersByNis = User::whereNotNull('id_siswa')->pluck('id', 'id_siswa');
        $allResults = [];

        DB::transaction(function () use (
            $rawRecords,
            $usersByNis,
            $critKehadiran,
            $critAkademik,
            $critPrestasi,
            $critEkskul,
            $minKehadiran,
            $maxKehadiran,
            $minAkademik,
            $maxAkademik,
            $minPrestasi,
            $maxPrestasi,
            $minEkskul,
            $maxEkskul,
            $normalizedWeights,
            &$allResults
        ) {
            foreach ($rawRecords as $item) {
                $userId = $item->user_id;
                if (!$userId && $item->nis && $usersByNis->has($item->nis)) {
                    $userId = $usersByNis->get($item->nis);
                    $item->update(['user_id' => $userId]);
                }

                $finalScore = 0;

                // 1. Kehadiran
                if ($critKehadiran) {
                    $uKehadiran = $this->calculateUtility((float)$item->persentase_kehadiran, $minKehadiran, $maxKehadiran, $critKehadiran->type);
                    $finalScore += $uKehadiran * $normalizedWeights[$critKehadiran->id];
                    if ($userId) {
                        Score::updateOrCreate(
                            ['user_id' => $userId, 'criterion_id' => $critKehadiran->id],
                            ['score' => (float)$item->persentase_kehadiran]
                        );
                    }
                }

                // 2. Akademik
                if ($critAkademik) {
                    $uAkademik = $this->calculateUtility((float)$item->rata_rata_nilai, $minAkademik, $maxAkademik, $critAkademik->type);
                    $finalScore += $uAkademik * $normalizedWeights[$critAkademik->id];
                    if ($userId) {
                        Score::updateOrCreate(
                            ['user_id' => $userId, 'criterion_id' => $critAkademik->id],
                            ['score' => (float)$item->rata_rata_nilai]
                        );
                    }
                }

                // 3. Prestasi
                if ($critPrestasi) {
                    $uPrestasi = $this->calculateUtility((float)$item->poin_prestasi, $minPrestasi, $maxPrestasi, $critPrestasi->type);
                    $finalScore += $uPrestasi * $normalizedWeights[$critPrestasi->id];
                    if ($userId) {
                        Score::updateOrCreate(
                            ['user_id' => $userId, 'criterion_id' => $critPrestasi->id],
                            ['score' => (int)$item->poin_prestasi]
                        );
                    }
                }

                // 4. Ekskul
                if ($critEkskul) {
                    $uEkskul = $this->calculateUtility((float)$item->jumlah_ekskul, $minEkskul, $maxEkskul, $critEkskul->type);
                    $finalScore += $uEkskul * $normalizedWeights[$critEkskul->id];
                    if ($userId) {
                        Score::updateOrCreate(
                            ['user_id' => $userId, 'criterion_id' => $critEkskul->id],
                            ['score' => (int)$item->jumlah_ekskul]
                        );
                    }
                }

                if ($userId) {
                    $kelasClean = $item->kelas ?: ($item->user?->kelas?->nama_kelas ?? 'X.1 AKL');
                    $tingkat = $this->parseTingkat($kelasClean);
                    $jurusan = $this->parseJurusan($item->jurusan, $kelasClean);

                    $allResults[] = [
                        'user_id' => $userId,
                        'name' => $item->nama_siswa,
                        'nis' => $item->nis,
                        'kelas' => $kelasClean,
                        'jurusan' => $jurusan,
                        'tingkat' => $tingkat,
                        'rata_rata_nilai' => (float)$item->rata_rata_nilai,
                        'poin_prestasi' => (int)$item->poin_prestasi,
                        'persentase_kehadiran' => (float)$item->persentase_kehadiran,
                        'final_score' => round($finalScore * 100, 2),
                    ];
                }
            }

            // Terapkan Logika Multi-Tier Ranking & Rekomendasi Karir Kelas 12
            $this->applyMultiTierRankings($allResults);

            $this->saveRankingResults($allResults);
        });
    }

    /**
     * Urutkan indeks array hasil secara deterministik berdasarkan skor akhir dan tie-breaker.
     */
    protected function sortIndicesDeterministically(array $indices, array $allResults): array
    {
        usort($indices, function ($a, $b) use ($allResults) {
            $resA = $allResults[$a];
            $resB = $allResults[$b];

            return ($resB['final_score'] <=> $resA['final_score'])
                ?: (($resB['rata_rata_nilai'] ?? 0) <=> ($resA['rata_rata_nilai'] ?? 0))
                ?: (($resB['persentase_kehadiran'] ?? 0) <=> ($resA['persentase_kehadiran'] ?? 0))
                ?: (($resB['poin_prestasi'] ?? 0) <=> ($resA['poin_prestasi'] ?? 0));
        });

        return $indices;
    }

    /**
     * Hitung Ranking Multi-Tier:
     * 1. Rank Kelas (1-20 per kelas)
     * 2. Rank Jurusan pada Tingkat (1-60 per jurusan per tingkat)
     * 3. Rank Tingkat / Angkatan (1-120 per tingkat)
     * 4. JUARA UMUM SEKOLAH: KHUSUS KELAS 12 SAJA (1-120) & Rekomendasi Karir BKK
     */
    protected function applyMultiTierRankings(array &$allResults): void
    {
        // 1. Rank Per Kelas (Juara Kelas 1-20)
        $byKelas = [];
        foreach ($allResults as $idx => $item) {
            $byKelas[$item['kelas']][] = $idx;
        }
        foreach ($byKelas as $indices) {
            $rank = 1;
            foreach ($this->sortIndicesDeterministically($indices, $allResults) as $idx) {
                $allResults[$idx]['rank_kelas'] = $rank++;
            }
        }

        // 2. Rank Per Jurusan pada Tingkat (misal: 10 AKL, 10 TMI, 11 AKL, dst.)
        $byTingkatJurusan = [];
        foreach ($allResults as $idx => $item) {
            $key = $item['tingkat'] . '_' . $item['jurusan'];
            $byTingkatJurusan[$key][] = $idx;
        }
        foreach ($byTingkatJurusan as $indices) {
            $rank = 1;
            foreach ($this->sortIndicesDeterministically($indices, $allResults) as $idx) {
                $allResults[$idx]['rank_jurusan_tingkat'] = $rank++;
            }
        }

        // 3. Rank Per Tingkat / Angkatan (10, 11, 12)
        $byTingkat = [];
        foreach ($allResults as $idx => $item) {
            $byTingkat[$item['tingkat']][] = $idx;
        }
        foreach ($byTingkat as $indices) {
            $rank = 1;
            foreach ($this->sortIndicesDeterministically($indices, $allResults) as $idx) {
                $allResults[$idx]['rank_tingkat'] = $rank++;
            }
        }

        // 4. JUARA UMUM SEKOLAH (KHUSUS KELAS 12 SAJA) & REKOMENDASI KARIR
        $grade12Indices = [];
        foreach ($allResults as $idx => $item) {
            if ($item['tingkat'] === '12') {
                $grade12Indices[] = $idx;
            } else {
                // Untuk kelas 10 & 11, juara umum kosong & fokus kenaikan kelas
                $allResults[$idx]['rank_juara_umum'] = null;
                $allResults[$idx]['rekomendasi_karir'] = 'Fokus Pembinaan Akademik & Kenaikan Kelas';
            }
        }

        $rank12 = 1;
        foreach ($this->sortIndicesDeterministically($grade12Indices, $allResults) as $idx) {
            $allResults[$idx]['rank_juara_umum'] = $rank12;

            // Rekomendasi Karir BKK / Kuliah untuk Siswa Kelas 12
            $akademik = $allResults[$idx]['rata_rata_nilai'] ?? 0;
            $prestasi = $allResults[$idx]['poin_prestasi'] ?? 0;

            if ($rank12 <= 5) {
                $rekomendasi = 'Prioritas Utama BKK: Rekomendasi Industri Unggulan / Jalur Prestasi PTN';
            } elseif ($rank12 <= 20) {
                $rekomendasi = 'Rekomendasi Penempatan Kerja Industri Mitra (DUDI) & Magang Lanjutan';
            } elseif ($rank12 <= 50) {
                if ($akademik >= 85) {
                    $rekomendasi = 'Rekomendasi Studi Lanjut Perguruan Tinggi (SNBP / Beasiswa Ikatan Dinas)';
                } else {
                    $rekomendasi = 'Rekomendasi Penyaluran Kerja BKK / Pelatihan Sertifikasi Kompetensi';
                }
            } else {
                if ($prestasi >= 70) {
                    $rekomendasi = 'Rekomendasi Jalur Portofolio Keahlian & Wirausaha Kreatif';
                } else {
                    $rekomendasi = 'Program Pembinaan Kesiapan Kerja & Sertifikasi BNSP (BKK)';
                }
            }

            $allResults[$idx]['rekomendasi_karir'] = $rekomendasi;
            $rank12++;
        }

        // Rank Global Fallback
        $globalIndices = array_keys($allResults);
        $globalRank = 1;
        foreach ($this->sortIndicesDeterministically($globalIndices, $allResults) as $idx) {
            $allResults[$idx]['rank'] = $globalRank++;
        }
    }

    /**
     * Hitung nilai Utilitas SMART (skala 0.0 - 1.0)
     */
    protected function calculateUtility(float $val, float $min, float $max, string $type): float
    {
        if ($max <= $min) {
            return $val > 0 ? 1.0 : 0.0;
        }

        if (strtolower($type) === 'benefit') {
            return ($val - $min) / ($max - $min);
        }

        return ($max - $val) / ($max - $min);
    }

    /**
     * Sinkronisasi Kriteria SPK Standar (total bobot 100%: 40 / 25 / 25 / 10)
     */
    protected function ensureCriteriaSynchronized()
    {
        $akademik = Criterion::where('name', 'like', '%akademik%')->first();
        if (!$akademik) {
            Criterion::create(['name' => 'Nilai Akademik', 'type' => 'benefit', 'weight' => 40]);
        }

        $kehadiran = Criterion::where('name', 'like', '%hadir%')->orWhere('name', 'like', '%absen%')->first();
        if ($kehadiran) {
            if ($kehadiran->type !== 'benefit' || strtolower($kehadiran->name) === 'ketidakhadiran') {
                $kehadiran->update(['name' => 'Kehadiran', 'type' => 'benefit']);
            }
        } else {
            Criterion::create(['name' => 'Kehadiran', 'type' => 'benefit', 'weight' => 25]);
        }

        $prestasi = Criterion::where('name', 'like', '%prestasi%')->first();
        if (!$prestasi) {
            Criterion::create(['name' => 'Prestasi', 'type' => 'benefit', 'weight' => 25]);
        }

        $ekskul = Criterion::where('name', 'like', '%ekskul%')->orWhere('name', 'like', '%ekstrakurikuler%')->first();
        if (!$ekskul) {
            Criterion::create(['name' => 'Ekstrakurikuler', 'type' => 'benefit', 'weight' => 10]);
        }
    }

    /**
     * Simpan hasil ranking SPK SMART secara atomik
     */
    protected function saveRankingResults(array $allResults): void
    {
        DB::transaction(function () use ($allResults) {
            RankingResult::query()->delete();
            $batchId = now()->toDateTimeString();
            foreach ($allResults as $res) {
                RankingResult::create([
                    'user_id' => $res['user_id'],
                    'tingkat' => $res['tingkat'],
                    'kelas' => $res['kelas'],
                    'jurusan' => $res['jurusan'],
                    'final_score' => $res['final_score'],
                    'rank' => $res['rank'],
                    'rank_kelas' => $res['rank_kelas'],
                    'rank_jurusan_tingkat' => $res['rank_jurusan_tingkat'],
                    'rank_tingkat' => $res['rank_tingkat'],
                    'rank_juara_umum' => $res['rank_juara_umum'],
                    'rekomendasi_karir' => $res['rekomendasi_karir'],
                    'batch_id' => $batchId,
                ]);
            }
        });
    }

    /**
     * Fallback perhitungan langsung dari database jika belum import Excel
     */
    protected function calculateFromLiveDatabase($criteria, array $normalizedWeights)
    {
        $students = User::with('kelas')->where('role', 'siswa')->get();
        $studentIds = $students->pluck('id');

        $prestasiCriterion = $criteria->first(fn($c) => str_contains(strtolower($c->name), 'prestasi'));
        $calcMethod = \App\Models\Setting::where('key', 'prestasi_calc_method')->value('value') ?? 'highest';
        $certsGrouped = \App\Models\Certificate::whereIn('siswa_id', $studentIds)->get()->groupBy('siswa_id');

        if ($prestasiCriterion) {
            foreach ($students as $student) {
                $certificates = $certsGrouped->get($student->id, collect());
                if ($certificates->isNotEmpty()) {
                    $poinList = $certificates->map(function ($cert) {
                        if (!is_null($cert->poin) && $cert->poin > 0) return (int)$cert->poin;
                        if (!is_null($cert->point) && $cert->point > 0) return (int)$cert->point;
                        return (int)\App\Models\Certificate::getPrestasiScoreWeight($cert);
                    });

                    $prestasiScore = ($calcMethod === 'sum') ? (int)round(min(100, $poinList->sum())) : (int)round($poinList->max());
                    Score::updateOrCreate(
                        ['user_id' => $student->id, 'criterion_id' => $prestasiCriterion->id],
                        ['score' => $prestasiScore]
                    );
                }
            }
        }

        // Batch-load semua skor, rata-rata mapel, dan statistik kehadiran (hindari N+1 query)
        $allScores = Score::whereIn('user_id', $studentIds)->get();
        $scoresByStudent = $allScores->groupBy('user_id')->map(fn($g) => $g->pluck('score', 'criterion_id'));
        $scoresByCriterion = $allScores->groupBy('criterion_id');

        $minMax = [];
        foreach ($criteria as $c) {
            $critScores = ($scoresByCriterion->get($c->id) ?? collect())->pluck('score');
            $minMax[$c->id] = [
                'min' => (float)($critScores->min() ?? 0),
                'max' => (float)($critScores->max() ?? 100),
            ];
        }

        $avgSubjectScores = \App\Models\SubjectScore::finalScoresByStudent($studentIds)
            ->map(fn ($scores) => count($scores) > 0 ? array_sum($scores) / count($scores) : 0.0);

        $attendancePctByUser = \App\Models\Attendance::whereIn('user_id', $studentIds)
            ->selectRaw("user_id, COUNT(*) as total, SUM(CASE WHEN status IN ('hadir','terlambat') THEN 1 ELSE 0 END) as hadir")
            ->groupBy('user_id')
            ->get()
            ->mapWithKeys(function ($row) {
                $pct = $row->total > 0 ? round(($row->hadir / $row->total) * 100, 2) : 0.0;
                return [$row->user_id => $pct];
            });

        $critAkademik = $criteria->first(fn($c) => str_contains(strtolower($c->name), 'akademik') || str_contains(strtolower($c->name), 'nilai'));
        $critKehadiran = $criteria->first(fn($c) => str_contains(strtolower($c->name), 'hadir') || str_contains(strtolower($c->name), 'absen'));

        $allResults = [];
        foreach ($students as $student) {
            $studentScoreMap = $scoresByStudent->get($student->id, collect());
            $finalScore = 0;

            foreach ($criteria as $c) {
                $val = (float)($studentScoreMap->get($c->id) ?? 0);
                $u = $this->calculateUtility($val, $minMax[$c->id]['min'], $minMax[$c->id]['max'], $c->type);
                $finalScore += $u * $normalizedWeights[$c->id];
            }

            $kelasClean = $student->kelas ? $student->kelas->nama_kelas : 'X.1 AKL';
            $tingkat = $this->parseTingkat($kelasClean);
            $jurusan = $this->parseJurusan($student->kelas?->jurusan?->kode_jurusan, $kelasClean);

            $rataNilai = $avgSubjectScores->has($student->id)
                ? round((float)$avgSubjectScores->get($student->id), 2)
                : ($critAkademik ? (float)($studentScoreMap->get($critAkademik->id) ?? 0) : 0.0);
            $poinPrestasi = $prestasiCriterion ? (int)round((float)($studentScoreMap->get($prestasiCriterion->id) ?? 0)) : 0;
            $pctKehadiran = $attendancePctByUser->has($student->id)
                ? (float)$attendancePctByUser->get($student->id)
                : ($critKehadiran ? (float)($studentScoreMap->get($critKehadiran->id) ?? 0) : 0.0);

            $allResults[] = [
                'user_id' => $student->id,
                'name' => $student->name,
                'nis' => $student->id_siswa,
                'kelas' => $kelasClean,
                'jurusan' => $jurusan,
                'tingkat' => $tingkat,
                'rata_rata_nilai' => $rataNilai,
                'poin_prestasi' => $poinPrestasi,
                'persentase_kehadiran' => $pctKehadiran,
                'final_score' => round($finalScore * 100, 2),
            ];
        }

        $this->applyMultiTierRankings($allResults);

        $this->saveRankingResults($allResults);
    }

    public function reset()
    {
        RankingResult::truncate();
        return back()->with('success', 'Hasil ranking berhasil direset.');
    }
}
