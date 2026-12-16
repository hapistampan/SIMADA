<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kelas;
use App\Models\Subject;
use App\Models\SubjectScore;
use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\AnggotaEkskul;
use App\Models\RankingResult;
use App\Models\Criterion;
use App\Models\Score;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SiswaReportController extends Controller
{
    /**
     * Memastikan hanya role berwenang atau siswa yang bersangkutan
     * yang bisa mengakses data siswa.
     */
    private function checkAccess(User $student)
    {
        if ($student->role !== 'siswa') {
            abort(404, 'Data siswa tidak ditemukan.');
        }

        $currentUser = auth()->user();
        $allowedRoles = ['admin', 'guru', 'kepala_sekolah'];

        if (!in_array($currentUser->role, $allowedRoles) && $currentUser->id !== $student->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat data rapor siswa ini.');
        }
    }

    /**
     * Mengumpulkan seluruh data akademis, non-akademis, dan absensi satu siswa.
     */
    public function getStudentData(User $user)
    {
        $user->load(['kelas.jurusan']);

        // 1. Nilai Akademis
        $subjects = Subject::orderBy('nama_mapel')->get();
        $subjectScores = SubjectScore::latestFinalPerSubjectForUser($user->id, true);

        $academicSummary = [
            'total_score' => 0,
            'scored_count' => 0,
            'average' => 0,
            'highest' => null,
            'lowest' => null,
            'tuntas_count' => 0,
            'remedial_count' => 0,
        ];

        $scoresList = [];
        foreach ($subjects as $subject) {
            $scoreItem = $subjectScores->get($subject->id);
            $val = $scoreItem ? $scoreItem->score : null;

            $gradeLetter = '-';
            $predicate = '-';
            $isTuntas = null;

            if ($val !== null) {
                $academicSummary['total_score'] += $val;
                $academicSummary['scored_count']++;
                $scoresList[] = $val;

                if ($val >= 85) {
                    $gradeLetter = 'A';
                    $predicate = 'Sangat Baik';
                } elseif ($val >= 75) {
                    $gradeLetter = 'B';
                    $predicate = 'Baik';
                } elseif ($val >= 65) {
                    $gradeLetter = 'C';
                    $predicate = 'Cukup';
                } else {
                    $gradeLetter = 'D';
                    $predicate = 'Kurang';
                }

                $isTuntas = $val >= 75;
                if ($isTuntas) {
                    $academicSummary['tuntas_count']++;
                } else {
                    $academicSummary['remedial_count']++;
                }
            }

            $subject->score_value = $val;
            $subject->grade_letter = $gradeLetter;
            $subject->predicate = $predicate;
            $subject->is_tuntas = $isTuntas;
        }

        if ($academicSummary['scored_count'] > 0) {
            $academicSummary['average'] = round($academicSummary['total_score'] / $academicSummary['scored_count'], 1);
            $academicSummary['highest'] = max($scoresList);
            $academicSummary['lowest'] = min($scoresList);
        }

        // 2. Nilai & Prestasi Non-Akademis
        $certificates = Certificate::where('siswa_id', $user->id)
            ->orderBy('issued_at', 'desc')
            ->get();

        $ekskuls = AnggotaEkskul::with('ekskul.pembina')
            ->where('siswa_id', $user->id)
            ->get();

        $nonAcademicSummary = [
            'total_prestasi' => $certificates->count(),
            'non_akademik_count' => $certificates->where('type', 'non-akademik')->count(),
            'akademik_count' => $certificates->where('type', 'akademik')->count(),
            'total_ekskul' => $ekskuls->count(),
        ];

        // 3. Rekapitulasi Absensi
        $attendances = Attendance::where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->get();

        $hadir = $attendances->where('status', 'hadir')->count();
        $terlambat = $attendances->where('status', 'terlambat')->count();
        $izin = $attendances->where('status', 'izin')->count();
        $sakit = $attendances->where('status', 'sakit')->count();
        $alfa = $attendances->whereIn('status', ['alfa', 'alpha', 'alpa'])->count();
        $totalDays = $attendances->count();

        $attendancePercentage = $totalDays > 0 
            ? round((($hadir + $terlambat) / $totalDays) * 100, 1) 
            : 0;

        $attendanceSummary = [
            'hadir' => $hadir,
            'terlambat' => $terlambat,
            'izin' => $izin,
            'sakit' => $sakit,
            'alfa' => $alfa,
            'total_recorded' => $totalDays,
            'percentage' => $attendancePercentage,
        ];

        $recentAttendances = $attendances->take(20);

        // 4. Evaluasi SMART
        $ranking = RankingResult::where('user_id', $user->id)->first();
        $totalRankedStudents = RankingResult::count();
        $criteria = Criterion::all();
        $criteriaScores = Score::where('user_id', $user->id)->pluck('score', 'criterion_id')->toArray();

        return compact(
            'user',
            'subjects',
            'academicSummary',
            'certificates',
            'ekskuls',
            'nonAcademicSummary',
            'attendanceSummary',
            'recentAttendances',
            'ranking',
            'totalRankedStudents',
            'criteria',
            'criteriaScores'
        );
    }

    /**
     * Tampilan Rapor & Rekap Lengkap Siswa (Web View)
     */
    public function show(User $user)
    {
        $this->checkAccess($user);
        $data = $this->getStudentData($user);

        return view('siswa.rapor', $data);
    }

    /**
     * Tampilan Cetak / Print Rapor Siswa (Format Rapor Resmi)
     */
    public function print(User $user)
    {
        $this->checkAccess($user);
        $data = $this->getStudentData($user);

        return view('siswa.print_rapor', $data);
    }

    /**
     * Export Rapor Satu Siswa ke Excel (.xls)
     */
    public function exportStudentExcel(User $user)
    {
        $this->checkAccess($user);
        $data = $this->getStudentData($user);

        $filename = 'Rapor_Siswa_' . Str::slug($user->name) . '_' . date('Ymd_His') . '.xls';

        return response()
            ->view('siswa.export_rapor_excel', $data)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Export Rekap Nilai Seluruh Kelas / Seluruh Siswa ke Excel (.xls)
     */
    public function exportClassGradesExcel(Request $request)
    {
        $currentUser = auth()->user();
        if (!in_array($currentUser->role, ['admin', 'guru', 'kepala_sekolah'])) {
            abort(403, 'Akses ditolak.');
        }

        $kelasId = $request->input('kelas_id');
        $selectedKelas = $kelasId ? Kelas::with('jurusan')->find($kelasId) : null;

        $subjects = Subject::orderBy('nama_mapel')->get();

        $studentsQuery = User::where('role', 'siswa')->with(['kelas.jurusan']);
        if ($kelasId) {
            $studentsQuery->where('kelas_id', $kelasId);
        }
        $students = $studentsQuery->orderBy('name')->get();
        $studentIds = $students->pluck('id');

        $scoresGrouped = SubjectScore::finalScoresByStudent($studentIds);

        $rankings = RankingResult::whereIn('user_id', $studentIds)->get()->keyBy('user_id');

        $attendanceStats = Attendance::whereIn('user_id', $studentIds)
            ->selectRaw("user_id,
                SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir,
                SUM(CASE WHEN status = 'terlambat' THEN 1 ELSE 0 END) as terlambat,
                SUM(CASE WHEN status = 'sakit' THEN 1 ELSE 0 END) as sakit,
                SUM(CASE WHEN status = 'izin' THEN 1 ELSE 0 END) as izin,
                SUM(CASE WHEN status IN ('alfa', 'alpha', 'alpa') THEN 1 ELSE 0 END) as alfa,
                COUNT(*) as total_recorded")
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        $prestasiCriterion = Criterion::where('name', 'like', '%prestasi%')->first();
        $dbPrestasiScores = $prestasiCriterion
            ? Score::where('criterion_id', $prestasiCriterion->id)->whereIn('user_id', $studentIds)->pluck('score', 'user_id')
            : collect();

        $certificatesGrouped = Certificate::whereIn('siswa_id', $studentIds)
            ->get()
            ->groupBy('siswa_id');

        $calcMethod = \App\Models\Setting::where('key', 'prestasi_calc_method')->value('value') ?? 'highest';

        $recap = $students->map(function ($student) use ($subjects, $scoresGrouped, $rankings, $attendanceStats, $certificatesGrouped, $dbPrestasiScores, $calcMethod) {
            $studentScores = $scoresGrouped->get($student->id, []);

            $totalScore = 0;
            $scoreCount = 0;
            $scores = [];
            foreach ($subjects as $subject) {
                $scoreVal = $studentScores[$subject->id] ?? null;
                $scores[$subject->id] = $scoreVal;

                if ($scoreVal !== null) {
                    $totalScore += $scoreVal;
                    $scoreCount++;
                }
            }

            $average = $scoreCount > 0 ? round($totalScore / $scoreCount, 1) : null;
            $rankingObj = $rankings->get($student->id);

            $att = $attendanceStats->get($student->id);
            $hadir = $att ? (int)$att->hadir : 0;
            $terlambat = $att ? (int)$att->terlambat : 0;
            $izin = $att ? (int)$att->izin : 0;
            $sakit = $att ? (int)$att->sakit : 0;
            $alfa = $att ? (int)$att->alfa : 0;
            $totalRecorded = $att ? (int)$att->total_recorded : 0;
            $attendancePercentage = $totalRecorded > 0 ? round((($hadir + $terlambat) / $totalRecorded) * 100, 1) : 0;

            // Nilai Prestasi: prioritaskan hitungan dari sertifikat jika ada,
            // jika tidak ada sertifikat gunakan nilai yang tersimpan di tabel scores,
            // jika keduanya belum ada maka default 0 (sesuai aturan SPK)
            $studentCerts = $certificatesGrouped->get($student->id, collect());
            if ($studentCerts->count() > 0) {
                $certWeights = $studentCerts->map(fn($c) => (int) Certificate::getPrestasiScoreWeight($c));
                $prestasiVal = ($calcMethod == 'highest') ? $certWeights->max() : min(100, $certWeights->sum());
            } elseif ($dbPrestasiScores->has($student->id)) {
                $prestasiVal = $dbPrestasiScores->get($student->id);
            } else {
                $prestasiVal = 0;
            }
            $prestasiVal = (int) round($prestasiVal);

            return (object)[
                'student' => $student,
                'scores' => $scores,
                'average' => $average,
                'hadir' => $hadir,
                'terlambat' => $terlambat,
                'izin' => $izin,
                'sakit' => $sakit,
                'alfa' => $alfa,
                'attendance_percentage' => $attendancePercentage,
                'prestasi' => $prestasiVal,
                'total_prestasi' => $prestasiVal,
                'smart_score' => $rankingObj ? $rankingObj->final_score : null,
                'smart_rank' => $rankingObj ? $rankingObj->rank : null,
            ];
        });

        $filename = 'Rekap_Nilai_' . ($selectedKelas ? Str::slug($selectedKelas->nama_kelas) : 'Semua_Kelas') . '_' . date('Ymd_His') . '.xls';

        return response()
            ->view('siswa.export_all_grades_excel', compact('selectedKelas', 'subjects', 'recap'))
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}
