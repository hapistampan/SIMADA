<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kelas;
use App\Models\Subject;
use App\Models\SubjectScore;
use App\Models\Attendance;
use App\Models\RankingResult;
use App\Models\Certificate;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KepalaSekolahController extends Controller
{
    public function dashboard(\App\Services\Ai\AiAnalyticsService $analytics)
    {
        $totalSiswa = User::where('role', 'siswa')->count();
        $totalGuru = User::where('role', 'guru')->count();
        $totalPrestasi = Certificate::where('type', 'non-akademik')->count();
        $totalPrestasiAkademik = Certificate::where('type', 'akademik')->count();
        $totalPrestasiAll = Certificate::count();

        // Kehadiran Hari Ini (dengan fallback jika hari ini libur / belum ada absensi)
        $today = Carbon::today()->toDateString();
        $todayAttendances = Attendance::where('date', $today)->get();
        $isShowingToday = true;
        $displayDate = Carbon::today()->translatedFormat('l, d F Y');

        if ($todayAttendances->isEmpty()) {
            $latestDate = Attendance::max('date');
            if ($latestDate) {
                $today = $latestDate;
                $todayAttendances = Attendance::where('date', $today)->get();
                $isShowingToday = false;
                $displayDate = Carbon::parse($latestDate)->translatedFormat('l, d F Y');
            }
        }
        
        $hadir = $todayAttendances->where('status', 'hadir')->count();
        $terlambat = $todayAttendances->where('status', 'terlambat')->count();
        $izin = $todayAttendances->where('status', 'izin')->count();
        $sakit = $todayAttendances->where('status', 'sakit')->count();
        $alfa = $todayAttendances->whereIn('status', ['alfa', 'alpha', 'alpa'])->count();
        
        $totalAbsenHariIni = $hadir + $terlambat;
        $persentaseKehadiran = $totalSiswa > 0 
            ? round(($totalAbsenHariIni / $totalSiswa) * 100, 1) 
            : 0;

        // Peringkat Siswa Terbaik (Top 5 dari SMART)
        $topStudents = RankingResult::with('user.kelas')
            ->orderBy('rank', 'asc')
            ->take(5)
            ->get();

        // Chart data kehadiran 7 hari terakhir
        $attendanceChart = [];
        $baseDate = $isShowingToday ? Carbon::today() : Carbon::parse($today);
        for ($i = 6; $i >= 0; $i--) {
            $date = (clone $baseDate)->subDays($i)->toDateString();
            $label = (clone $baseDate)->subDays($i)->translatedFormat('d M');
            $count = Attendance::where('date', $date)
                ->whereIn('status', ['hadir', 'terlambat'])
                ->count();
            $attendanceChart[] = [
                'label' => $label,
                'count' => $count
            ];
        }

        // Prestasi Siswa Terbaru
        $recentPrestasi = Certificate::with(['siswa.kelas', 'guru'])
            ->latest('issued_at')
            ->take(6)
            ->get();

        $earlyWarning = $analytics->getEarlyWarningSummary();

        return view('kepala_sekolah.dashboard', compact(
            'totalSiswa', 
            'totalGuru', 
            'totalPrestasi', 
            'totalPrestasiAkademik',
            'totalPrestasiAll',
            'persentaseKehadiran',
            'hadir',
            'terlambat',
            'izin',
            'sakit',
            'alfa',
            'topStudents',
            'attendanceChart',
            'recentPrestasi',
            'displayDate',
            'isShowingToday',
            'earlyWarning'
        ));
    }

    public function attendanceClasses()
    {
        $kelas = Kelas::with('jurusan')->get();
        return view('kepala_sekolah.attendance_classes', compact('kelas'));
    }

    public function attendanceDates($class_id)
    {
        $kelas = Kelas::findOrFail($class_id);
        
        $availableDates = Attendance::whereHas('user', function($q) use ($class_id) {
            $q->where('kelas_id', $class_id);
        })->select('date')->distinct()->orderBy('date', 'desc')->get();

        return view('kepala_sekolah.attendance_dates', compact('kelas', 'availableDates'));
    }

    public function attendanceList($class_id, $date)
    {
        $kelas = Kelas::findOrFail($class_id);
        
        $attendances = Attendance::with('user')
            ->where('date', $date)
            ->whereHas('user', function($query) use ($class_id) {
                $query->where('kelas_id', $class_id);
            })
            ->orderBy('check_in', 'desc')->get();
            
        $formattedDate = \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y');

        return view('kepala_sekolah.attendance_list', compact('kelas', 'attendances', 'date', 'formattedDate'));
    }

    public function printAttendance($class_id, $date)
    {
        $kelas = Kelas::with('jurusan')->findOrFail($class_id);

        $attendances = Attendance::with('user')
            ->where('date', $date)
            ->whereHas('user', function($query) use ($class_id) {
                $query->where('kelas_id', $class_id);
            })
            ->orderBy('check_in', 'desc')->get();
            
        $formattedDate = Carbon::parse($date)->translatedFormat('l, d F Y');

        return view('kepala_sekolah.print_attendance', compact('kelas', 'attendances', 'date', 'formattedDate'));
    }

    public function grades(Request $request)
    {
        $kelas = Kelas::with('jurusan')->get();
        $subjects = Subject::all();
        $kelasId = $request->input('kelas_id');

        $recap = $this->buildGradesRecap($kelasId, $subjects);

        return view('kepala_sekolah.grades', compact('kelas', 'subjects', 'kelasId', 'recap'));
    }

    public function printGrades(Request $request)
    {
        $kelasId = $request->input('kelas_id');
        $selectedKelas = $kelasId ? Kelas::with('jurusan')->find($kelasId) : null;
        $subjects = Subject::all();

        $recap = $this->buildGradesRecap($kelasId, $subjects);

        return view('kepala_sekolah.print_grades', compact('selectedKelas', 'subjects', 'recap'));
    }

    /**
     * Susun rekapitulasi nilai akhir mapel dan skor SMART per siswa.
     */
    private function buildGradesRecap($kelasId, $subjects)
    {
        $studentsQuery = User::where('role', 'siswa')->with(['kelas.jurusan']);
        if ($kelasId) {
            $studentsQuery->where('kelas_id', $kelasId);
        }
        $students = $studentsQuery->orderBy('name')->get();
        $studentIds = $students->pluck('id');

        $scoresGrouped = SubjectScore::finalScoresByStudent($studentIds);
        $rankings = RankingResult::whereIn('user_id', $studentIds)->get()->keyBy('user_id');

        return $students->map(function ($student) use ($subjects, $scoresGrouped, $rankings) {
            $scores = [];
            $studentScores = $scoresGrouped->get($student->id, []);

            $totalScore = 0;
            $scoreCount = 0;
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

            return (object)[
                'student' => $student,
                'scores' => $scores,
                'average' => $average,
                'smart_score' => $rankingObj ? $rankingObj->final_score : null,
                'smart_rank' => $rankingObj ? $rankingObj->rank : null,
            ];
        });
    }

    public function prestasi(Request $request)
    {
        $kelas = Kelas::with('jurusan')->get();
        $kelasId = $request->input('kelas_id');
        $type = $request->input('type');
        $tingkat = $request->input('tingkat');
        $search = $request->input('search');

        $query = Certificate::with(['siswa.kelas.jurusan', 'guru']);
        $this->applyPrestasiFilters($query, $request);

        $certificates = $query->orderBy('issued_at', 'desc')->paginate(15)->withQueryString();

        // Summary Statistics
        $totalPrestasi = Certificate::count();
        $totalNonAkademik = Certificate::where('type', 'non-akademik')->count();
        $totalAkademik = Certificate::where('type', 'akademik')->count();
        $totalSiswaBerprestasi = Certificate::distinct('siswa_id')->count('siswa_id');

        return view('kepala_sekolah.prestasi', compact(
            'certificates',
            'kelas',
            'kelasId',
            'type',
            'tingkat',
            'search',
            'totalPrestasi',
            'totalNonAkademik',
            'totalAkademik',
            'totalSiswaBerprestasi'
        ));
    }

    public function printPrestasi(Request $request)
    {
        $kelasId = $request->input('kelas_id');
        $type = $request->input('type');
        $tingkat = $request->input('tingkat');
        $search = $request->input('search');

        $selectedKelas = $kelasId ? Kelas::with('jurusan')->find($kelasId) : null;

        $query = Certificate::with(['siswa.kelas.jurusan', 'guru']);
        $this->applyPrestasiFilters($query, $request);

        $certificates = $query->orderBy('issued_at', 'desc')->get();
        $formattedDate = Carbon::today()->translatedFormat('d F Y');

        return view('kepala_sekolah.print_prestasi', compact(
            'certificates',
            'selectedKelas',
            'type',
            'tingkat',
            'formattedDate'
        ));
    }

    /**
     * Terapkan filter kelas, kategori, tingkat (kompatibel format lama & baru), dan pencarian prestasi.
     */
    private function applyPrestasiFilters($query, Request $request): void
    {
        $kelasId = $request->input('kelas_id');
        $type = $request->input('type');
        $tingkat = $request->input('tingkat');
        $search = $request->input('search');

        if ($kelasId) {
            $query->whereHas('siswa', function ($q) use ($kelasId) {
                $q->where('kelas_id', $kelasId);
            });
        }

        if ($type && in_array($type, ['non-akademik', 'akademik'])) {
            $query->where('type', $type);
        }

        if ($tingkat) {
            $normTingkat = Certificate::normalizeTingkatLomba($tingkat);
            $spacedTingkat = str_replace('/', ' / ', $normTingkat);
            $query->where(function ($q) use ($tingkat, $normTingkat, $spacedTingkat) {
                $q->whereIn('tingkat_lomba', [$tingkat, $normTingkat, $spacedTingkat])
                  ->orWhereIn('tingkat_prestasi', [$tingkat, $normTingkat, $spacedTingkat]);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('certificate_code', 'like', "%{$search}%")
                  ->orWhereHas('siswa', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%")
                         ->orWhere('id_siswa', 'like', "%{$search}%");
                  });
            });
        }
    }
}
