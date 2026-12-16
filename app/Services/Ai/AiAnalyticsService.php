<?php

namespace App\Services\Ai;

use App\Models\AnggotaEkskul;
use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\Criterion;
use App\Models\RankingResult;
use App\Models\Setting;
use App\Models\SmartRawScore;
use App\Models\SubjectScore;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AiAnalyticsService
{
    /**
     * Daftar siswa dengan catatan alpa terbanyak (1 query agregat).
     */
    public function getTopAbsentStudents(?string $kelasFilter = null, ?string $tingkat = null, int $limit = 5): array
    {
        $query = DB::table('attendances')
            ->join('users', 'attendances.user_id', '=', 'users.id')
            ->leftJoin('kelas', 'users.kelas_id', '=', 'kelas.id')
            ->where('users.role', 'siswa')
            ->whereIn('attendances.status', ['alpa', 'alfa', 'alpha'])
            ->select(
                'users.id',
                'users.name',
                'users.id_siswa as nis',
                'kelas.nama_kelas as kelas',
                DB::raw('COUNT(*) as total_alpa')
            )
            ->groupBy('users.id', 'users.name', 'users.id_siswa', 'kelas.nama_kelas')
            ->orderByDesc('total_alpa');

        if ($kelasFilter) {
            $query->where('kelas.nama_kelas', 'like', "%{$kelasFilter}%");
        }

        if ($tingkat) {
            $roman = match ($tingkat) {
                '10' => 'X.',
                '11' => 'XI.',
                '12' => 'XII.',
                default => null,
            };
            if ($roman) {
                $query->where('kelas.nama_kelas', 'like', "{$roman}%");
            }
        }

        return $query->limit($limit)->get()->map(fn($row) => [
            'nama' => $row->name,
            'nis' => $row->nis ?? '-',
            'kelas' => $row->kelas ?? '-',
            'total_alpa' => (int) $row->total_alpa,
        ])->all();
    }

    /**
     * Perbandingan performa jurusan AKL vs TMI (nilai, kehadiran, prestasi, skor SMART).
     */
    public function compareMajorsPerformance(): array
    {
        $rawByJurusan = DB::table('smart_raw_scores')
            ->whereIn('jurusan', ['AKL', 'TMI'])
            ->select(
                'jurusan',
                DB::raw('COUNT(*) as jumlah_siswa'),
                DB::raw('ROUND(AVG(rata_rata_nilai), 2) as rata_nilai'),
                DB::raw('ROUND(AVG(persentase_kehadiran), 2) as rata_kehadiran'),
                DB::raw('ROUND(AVG(poin_prestasi), 1) as rata_prestasi')
            )
            ->groupBy('jurusan')
            ->get()
            ->keyBy('jurusan');

        $rankByJurusan = DB::table('ranking_results')
            ->whereIn('jurusan', ['AKL', 'TMI'])
            ->select(
                'jurusan',
                DB::raw('ROUND(AVG(final_score), 2) as rata_skor_smart'),
                DB::raw('SUM(CASE WHEN tingkat = "12" AND rank_juara_umum <= 20 THEN 1 ELSE 0 END) as masuk_top_20_kls12')
            )
            ->groupBy('jurusan')
            ->get()
            ->keyBy('jurusan');

        $result = [];
        foreach (['AKL', 'TMI'] as $jurusan) {
            $raw = $rawByJurusan->get($jurusan);
            $rank = $rankByJurusan->get($jurusan);
            $result[$jurusan] = [
                'jumlah_siswa' => (int) ($raw->jumlah_siswa ?? 0),
                'rata_rata_nilai' => (float) ($raw->rata_nilai ?? 0),
                'rata_kehadiran_pct' => (float) ($raw->rata_kehadiran ?? 0),
                'rata_poin_prestasi' => (float) ($raw->rata_prestasi ?? 0),
                'rata_skor_smart' => (float) ($rank->rata_skor_smart ?? 0),
                'top_20_calon_lulusan' => (int) ($rank->masuk_top_20_kls12 ?? 0),
            ];
        }

        return $result;
    }

    /**
     * Daftar siswa dengan jumlah mata pelajaran di bawah KKM (< 75) terbanyak.
     */
    public function getRemedialStudents(?string $kelasFilter = null, int $limit = 5): array
    {
        $query = DB::table('subject_scores')
            ->join('users', 'subject_scores.user_id', '=', 'users.id')
            ->leftJoin('kelas', 'users.kelas_id', '=', 'kelas.id')
            ->where('users.role', 'siswa')
            ->where('subject_scores.score', '<', 75)
            ->select(
                'users.id',
                'users.name',
                'users.id_siswa as nis',
                'kelas.nama_kelas as kelas',
                DB::raw('COUNT(*) as jumlah_mapel_remedial'),
                DB::raw('ROUND(AVG(subject_scores.score), 1) as rata_nilai_remedial')
            )
            ->groupBy('users.id', 'users.name', 'users.id_siswa', 'kelas.nama_kelas')
            ->orderByDesc('jumlah_mapel_remedial');

        if ($kelasFilter) {
            $query->where('kelas.nama_kelas', 'like', "%{$kelasFilter}%");
        }

        return $query->limit($limit)->get()->map(fn($row) => [
            'nama' => $row->name,
            'nis' => $row->nis ?? '-',
            'kelas' => $row->kelas ?? '-',
            'jumlah_mapel_dibawah_kkm' => (int) $row->jumlah_mapel_remedial,
            'rata_nilai_remedial' => (float) $row->rata_nilai_remedial,
        ])->all();
    }

    /**
     * Simulasi What-If SPK SMART berbasis bobot aktif & batas min/max global nyata.
     */
    public function simulateSmartWhatIf(User $student, array $scenario = []): array
    {
        $criteria = Criterion::all();
        $totalWeight = (float) $criteria->sum('weight');
        if ($criteria->isEmpty() || $totalWeight <= 0) {
            return ['error' => 'Kriteria SPK SMART belum tersedia.'];
        }

        $raw = SmartRawScore::where('user_id', $student->id)
            ->orWhere(function ($q) use ($student) {
                if ($student->id_siswa) {
                    $q->where('nis', $student->id_siswa);
                }
            })
            ->first();

        $currentNilai = $raw ? (float) $raw->rata_rata_nilai : round((float) (SubjectScore::where('user_id', $student->id)->avg('score') ?? 0), 2);
        $currentKehadiran = $raw ? (float) $raw->persentase_kehadiran : $this->computeAttendancePct($student->id);
        $currentPrestasi = $raw ? (int) $raw->poin_prestasi : $this->computePrestasiPoints($student->id);
        $currentEkskul = $raw ? (int) $raw->jumlah_ekskul : AnggotaEkskul::where('siswa_id', $student->id)->count();

        // Hitung nilai simulasi berdasarkan input delta atau target; jika kosong pakai skenario peningkatan realistis
        $hasExplicitInput = isset($scenario['target_nilai']) || isset($scenario['delta_nilai'])
            || isset($scenario['target_kehadiran']) || isset($scenario['delta_kehadiran'])
            || isset($scenario['target_prestasi']) || isset($scenario['delta_prestasi'])
            || isset($scenario['target_ekskul']) || isset($scenario['delta_ekskul']);

        $simNilai = $hasExplicitInput
            ? ($scenario['target_nilai'] ?? ($currentNilai + ($scenario['delta_nilai'] ?? 0)))
            : ($currentNilai + 5);
        $simKehadiran = $hasExplicitInput
            ? ($scenario['target_kehadiran'] ?? ($currentKehadiran + ($scenario['delta_kehadiran'] ?? 0)))
            : max($currentKehadiran, 98.0);
        $simPrestasi = $hasExplicitInput
            ? ($scenario['target_prestasi'] ?? ($currentPrestasi + ($scenario['delta_prestasi'] ?? 0)))
            : max($currentPrestasi, min(100, $currentPrestasi + 25));
        $simEkskul = $hasExplicitInput
            ? ($scenario['target_ekskul'] ?? ($currentEkskul + ($scenario['delta_ekskul'] ?? 0)))
            : $currentEkskul;

        $simNilai = round(max(0, min(100, (float) $simNilai)), 2);
        $simKehadiran = round(max(0, min(100, (float) $simKehadiran)), 2);
        $simPrestasi = (int) round(max(0, min(100, (float) $simPrestasi)));
        $simEkskul = (int) max(0, min(10, (int) $simEkskul));

        $bounds = SmartRawScore::selectRaw('
            MIN(rata_rata_nilai) as min_nil, MAX(rata_rata_nilai) as max_nil,
            MIN(persentase_kehadiran) as min_had, MAX(persentase_kehadiran) as max_had,
            MIN(poin_prestasi) as min_pres, MAX(poin_prestasi) as max_pres,
            MIN(jumlah_ekskul) as min_eks, MAX(jumlah_ekskul) as max_eks
        ')->first();

        $minNil = min((float) ($bounds->min_nil ?? 0), $simNilai);
        $maxNil = max((float) ($bounds->max_nil ?? 100), $simNilai);
        $minHad = min((float) ($bounds->min_had ?? 0), $simKehadiran);
        $maxHad = max((float) ($bounds->max_had ?? 100), $simKehadiran);
        $minPres = min((float) ($bounds->min_pres ?? 0), $simPrestasi);
        $maxPres = max((float) ($bounds->max_pres ?? 100), $simPrestasi);
        $minEks = min((float) ($bounds->min_eks ?? 0), $simEkskul);
        $maxEks = max((float) ($bounds->max_eks ?? 1), $simEkskul);

        $simScore = 0.0;
        $currScoreCalc = 0.0;
        foreach ($criteria as $c) {
            $name = strtolower($c->name);
            $weightNorm = $c->weight / $totalWeight;

            if (str_contains($name, 'akademik') || str_contains($name, 'nilai')) {
                [$curVal, $newVal, $min, $max] = [$currentNilai, $simNilai, $minNil, $maxNil];
            } elseif (str_contains($name, 'hadir') || str_contains($name, 'absen')) {
                [$curVal, $newVal, $min, $max] = [$currentKehadiran, $simKehadiran, $minHad, $maxHad];
            } elseif (str_contains($name, 'prestasi') || str_contains($name, 'sertifikat')) {
                [$curVal, $newVal, $min, $max] = [$currentPrestasi, $simPrestasi, $minPres, $maxPres];
            } elseif (str_contains($name, 'ekskul') || str_contains($name, 'ekstrakurikuler')) {
                [$curVal, $newVal, $min, $max] = [$currentEkskul, $simEkskul, $minEks, $maxEks];
            } else {
                continue;
            }

            $currScoreCalc += $this->utility($curVal, $min, $max, $c->type) * $weightNorm;
            $simScore += $this->utility($newVal, $min, $max, $c->type) * $weightNorm;
        }

        $existingRanking = RankingResult::where('user_id', $student->id)->first();
        $currentScore = $existingRanking ? (float) $existingRanking->final_score : round($currScoreCalc * 100, 2);
        $projectedScore = round($simScore * 100, 2);

        $kelasName = $existingRanking?->kelas ?? $student->kelas?->nama_kelas;
        $tingkat = $existingRanking?->tingkat;

        $projectedRankKelas = $kelasName
            ? RankingResult::where('kelas', $kelasName)->where('user_id', '!=', $student->id)->where('final_score', '>', $projectedScore)->count() + 1
            : null;
        $projectedRankTingkat = $tingkat
            ? RankingResult::where('tingkat', $tingkat)->where('user_id', '!=', $student->id)->where('final_score', '>', $projectedScore)->count() + 1
            : null;
        $projectedRankJuaraUmum = ($tingkat === '12')
            ? RankingResult::where('tingkat', '12')->where('user_id', '!=', $student->id)->where('final_score', '>', $projectedScore)->count() + 1
            : null;

        return [
            'saat_ini' => [
                'rata_rata_nilai' => $currentNilai,
                'kehadiran_pct' => $currentKehadiran,
                'poin_prestasi' => $currentPrestasi,
                'jumlah_ekskul' => $currentEkskul,
                'skor_smart' => $currentScore,
                'rank_kelas' => $existingRanking?->rank_kelas,
                'rank_tingkat' => $existingRanking?->rank_tingkat,
                'rank_juara_umum' => $existingRanking?->rank_juara_umum,
            ],
            'simulasi' => [
                'rata_rata_nilai' => $simNilai,
                'kehadiran_pct' => $simKehadiran,
                'poin_prestasi' => $simPrestasi,
                'jumlah_ekskul' => $simEkskul,
                'proyeksi_skor_smart' => $projectedScore,
                'selisih_skor' => round($projectedScore - $currentScore, 2),
                'proyeksi_rank_kelas' => $projectedRankKelas,
                'proyeksi_rank_tingkat' => $projectedRankTingkat,
                'proyeksi_rank_juara_umum' => $projectedRankJuaraUmum,
            ],
        ];
    }

    /**
     * Ringkasan Early Warning harian (di-cache 1x per hari agar hemat resource & kuota).
     */
    public function getEarlyWarningSummary(bool $useCache = true): array
    {
        $cacheKey = 'ai_early_warning_' . date('Y-m-d');
        if (!$useCache) {
            Cache::forget($cacheKey);
        }

        return Cache::remember($cacheKey, now()->endOfDay(), function () {
            $highAlpaAll = DB::table('attendances')
                ->join('users', 'attendances.user_id', '=', 'users.id')
                ->leftJoin('kelas', 'users.kelas_id', '=', 'kelas.id')
                ->where('users.role', 'siswa')
                ->whereIn('attendances.status', ['alpa', 'alfa', 'alpha'])
                ->select('users.id', 'users.name', 'users.id_siswa as nis', 'kelas.nama_kelas as kelas', DB::raw('COUNT(*) as total_alpa'))
                ->groupBy('users.id', 'users.name', 'users.id_siswa', 'kelas.nama_kelas')
                ->havingRaw('COUNT(*) >= 3')
                ->orderByDesc('total_alpa')
                ->get();

            $remedialAll = DB::table('subject_scores')
                ->join('users', 'subject_scores.user_id', '=', 'users.id')
                ->leftJoin('kelas', 'users.kelas_id', '=', 'kelas.id')
                ->where('users.role', 'siswa')
                ->where('subject_scores.score', '<', 75)
                ->select('users.id', 'users.name', 'users.id_siswa as nis', 'kelas.nama_kelas as kelas', DB::raw('COUNT(*) as remedial_count'))
                ->groupBy('users.id', 'users.name', 'users.id_siswa', 'kelas.nama_kelas')
                ->havingRaw('COUNT(*) >= 3')
                ->orderByDesc('remedial_count')
                ->get();

            $pendingApprovals = Attendance::whereIn('status', ['izin', 'sakit'])
                ->whereNull('is_approved')
                ->count();

            return [
                'tanggal' => date('Y-m-d'),
                'high_alpa_count' => $highAlpaAll->count(),
                'top_high_alpa' => $highAlpaAll->take(5)->map(fn($r) => [
                    'id' => $r->id,
                    'nama' => $r->name,
                    'nis' => $r->nis ?? '-',
                    'kelas' => $r->kelas ?? '-',
                    'total_alpa' => (int) $r->total_alpa,
                ])->values()->all(),
                'remedial_risk_count' => $remedialAll->count(),
                'top_remedial' => $remedialAll->take(5)->map(fn($r) => [
                    'id' => $r->id,
                    'nama' => $r->name,
                    'nis' => $r->nis ?? '-',
                    'kelas' => $r->kelas ?? '-',
                    'mapel_dibawah_kkm' => (int) $r->remedial_count,
                ])->values()->all(),
                'pending_attendance_approvals' => $pendingApprovals,
                'majors_comparison' => $this->compareMajorsPerformance(),
            ];
        });
    }

    private function utility(float $val, float $min, float $max, string $type): float
    {
        if ($max <= $min) {
            return $val > 0 ? 1.0 : 0.0;
        }

        if (strtolower($type) === 'benefit') {
            return ($val - $min) / ($max - $min);
        }

        return ($max - $val) / ($max - $min);
    }

    private function computeAttendancePct(int $userId): float
    {
        $stats = Attendance::where('user_id', $userId)
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status IN ('hadir','terlambat') THEN 1 ELSE 0 END) as hadir")
            ->first();

        $total = (int) ($stats->total ?? 0);
        return $total > 0 ? round((((int) $stats->hadir) / $total) * 100, 2) : 100.0;
    }

    private function computePrestasiPoints(int $userId): int
    {
        $certs = Certificate::where('siswa_id', $userId)->get();
        if ($certs->isEmpty()) {
            return 0;
        }
        $method = Setting::where('key', 'prestasi_calc_method')->value('value') ?? 'highest';
        $weights = $certs->map(fn($c) => (int) Certificate::getPrestasiScoreWeight($c));
        return $method === 'sum' ? (int) min(100, $weights->sum()) : (int) $weights->max();
    }
}
