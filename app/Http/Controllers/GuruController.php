<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Criterion;
use App\Models\Score;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    public function dashboard()
    {
        $today = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][date('w')];
        $schedules = \App\Models\JadwalAkademis::with(['kelas', 'subject'])
            ->where('guru_id', auth()->id())
            ->where('hari', $today)
            ->orderBy('start_time')
            ->get();
            
        $allSchedules = \App\Models\JadwalAkademis::with(['kelas', 'subject'])
            ->where('guru_id', auth()->id())
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('start_time')
            ->get();

        return view('guru.dashboard', compact('schedules', 'allSchedules', 'today'));
    }

    public function input(Request $request)
    {
        $students = User::where('role', 'siswa')->with('kelas')->orderBy('kelas_id')->orderBy('name')->get();
        $groupedStudents = $students->groupBy(function($student) {
            return $student->kelas ? $student->kelas->nama_kelas : 'Tanpa Kelas';
        });
        
        $criteria = Criterion::all();
        
        $selectedStudent = null;
        $scores = [];

        $autoScores = [];
        if ($request->has('student_id')) {
            $selectedStudent = User::find($request->student_id);
            if ($selectedStudent) {
                $scores = Score::where('user_id', $selectedStudent->id)->pluck('score', 'criterion_id')->toArray();
                
                // Auto Calculate Academic Score (dari nilai_akhir per mapel)
                $finalSubjectScores = \App\Models\SubjectScore::latestFinalPerSubjectForUser($selectedStudent->id);
                $avgSubject = $finalSubjectScores->isNotEmpty() ? $finalSubjectScores->avg('score') : null;
                $autoScores['akademik'] = $avgSubject !== null ? round((float) $avgSubject, 2) : 0;
                
                // Auto Calculate Attendance Percentage (konsisten dengan kalkulasi SMART)
                $attendances = \App\Models\Attendance::where('user_id', $selectedStudent->id)->get();
                $totalAtt = $attendances->count();
                $hadirCount = $attendances->whereIn('status', ['hadir', 'terlambat'])->count();
                $autoScores['kehadiran'] = $totalAtt > 0 ? round(($hadirCount / $totalAtt) * 100, 2) : 0;

                // Auto Calculate Prestasi Score (dari data sertifikat/prestasi)
                $certificates = \App\Models\Certificate::where('siswa_id', $selectedStudent->id)->get();
                $prestasiScore = 0;
                if ($certificates->count() > 0) {
                    $calcMethod = \App\Models\Setting::where('key', 'prestasi_calc_method')->value('value') ?? 'highest';
                    $certScores = $certificates->map(function($c) {
                        return (int) \App\Models\Certificate::getPrestasiScoreWeight($c);
                    });
                    if ($calcMethod == 'highest') {
                        $prestasiScore = $certScores->max();
                    } else {
                        $prestasiScore = min(100, $certScores->sum());
                    }
                } else {
                    $prestasiCrit = \App\Models\Criterion::where('name', 'like', '%prestasi%')->first();
                    if ($prestasiCrit && isset($scores[$prestasiCrit->id])) {
                        $prestasiScore = $scores[$prestasiCrit->id];
                    }
                }
                $autoScores['prestasi'] = (int) round($prestasiScore);

            }
        }

        $isLocked = Setting::where('key', 'grades_locked')->value('value') === 'true';

        return view('guru.input', compact('groupedStudents', 'criteria', 'selectedStudent', 'scores', 'autoScores', 'isLocked'));
    }

    public function storeScore(Request $request)
    {
        $isLocked = Setting::where('key', 'grades_locked')->value('value') === 'true';
        if ($isLocked) {
            return back()->with('error', 'Nilai sudah dikunci, tidak bisa diubah!');
        }

        $request->validate([
            'student_id' => 'required|exists:users,id',
            'scores' => 'required|array',
            'scores.*' => 'numeric|min:0|max:100',
        ]);

        foreach ($request->scores as $criterionId => $value) {
            $criterion = \App\Models\Criterion::find($criterionId);
            $cleanValue = ($criterion && str_contains(strtolower($criterion->name), 'prestasi'))
                ? (int) round($value)
                : $value;

            Score::updateOrCreate(
                ['user_id' => $request->student_id, 'criterion_id' => $criterionId],
                ['score' => $cleanValue]
            );
        }

        return back()->with('success', 'Nilai berhasil disimpan!');
    }

    public function lockGrades()
    {
        Setting::updateOrCreate(['key' => 'grades_locked'], ['value' => 'true']);
        return back()->with('success', 'Nilai berhasil dikunci! Tidak ada lagi yang bisa mengubah nilai.');
    }

    public function certificates()
    {
        $students = User::where('role', 'siswa')->with('kelas')->orderBy('kelas_id')->orderBy('name')->get();
        $groupedStudents = $students->groupBy(function($student) {
            return $student->kelas ? $student->kelas->nama_kelas : 'Tanpa Kelas';
        });
        $certificates = \App\Models\Certificate::with('siswa')->where('guru_id', auth()->id())->latest()->get();
        return view('guru.certificates', compact('groupedStudents', 'certificates'));
    }

    public function storeCertificate(Request $request)
    {
        // Mendukung input dari nama field lama (tingkat_prestasi/peringkat)
        // MAUPUN nama field baru (tingkat_lomba/peringkat_juara)
        $tingkatInput  = $request->input('tingkat_lomba') ?? $request->input('tingkat_prestasi');
        $peringkatInput = $request->input('peringkat_juara') ?? $request->input('peringkat');

        $request->merge([
            'tingkat_lomba'   => $tingkatInput,
            'peringkat_juara' => $peringkatInput,
        ]);

        $request->validate([
            'siswa_id'        => ['required', Rule::exists('users', 'id')->where('role', 'siswa')],
            'type'            => 'required|in:akademik,non-akademik',
            'tingkat_lomba'   => 'required|string',
            'peringkat_juara' => 'required|string|max:100',
            'description'     => 'nullable|string|max:500',
            'bukti_gambar'    => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'issued_at'       => 'required|date',
        ]);

        $imagePath = null;
        if ($request->hasFile('bukti_gambar')) {
            $imagePath = $request->file('bukti_gambar')->store('certificates_proofs', config('filesystems.upload_disk'));
        }

        // Normalisasi nilai sebelum simpan
        $tingkatNorm   = \App\Models\Certificate::normalizeTingkatLomba($tingkatInput);
        $peringkatNorm = \App\Models\Certificate::normalizePeringkatJuara($peringkatInput);
        $calculatedPoin = \App\Models\Certificate::hitungPoin($tingkatNorm, $peringkatNorm);

        $finalDescription = $request->description;
        if ($peringkatNorm) {
            $finalDescription = "Peringkat: " . $peringkatNorm . ($request->description ? " - " . $request->description : "");
        }

        // Observer (CertificateObserver::saving) akan otomatis mengisi
        // tingkat_lomba, peringkat_juara, dan poin sebelum data disimpan ke DB.
        \App\Models\Certificate::create([
            'siswa_id'         => $request->siswa_id,
            'guru_id'          => auth()->id(),
            'type'             => $request->type ?? 'non-akademik',
            'title'            => null,
            'tingkat_lomba'    => $tingkatInput,   // Observer akan normalisasi
            'peringkat_juara'  => $peringkatInput, // Observer akan normalisasi
            'tingkat_prestasi' => $tingkatNorm,    // Kolom lama – disinkronkan
            'peringkat'        => $peringkatNorm,  // Kolom lama – disinkronkan
            'poin'             => $calculatedPoin, // Kolom baru
            'point'            => $calculatedPoin, // Kolom lama – disinkronkan
            'description'      => $finalDescription,
            'bukti_gambar'     => $imagePath,
            'issued_at'        => $request->issued_at,
            'certificate_code' => strtoupper(uniqid('CERT-')),
        ]);

        return back()->with('success', "Prestasi siswa berhasil dicatat! Poin SMART yang diperoleh: {$calculatedPoin} poin.");
    }

    public function destroyCertificate($id)
    {
        $certificate = \App\Models\Certificate::where('id', $id)->where('guru_id', auth()->id())->firstOrFail();
        if ($certificate->bukti_gambar) {
            Storage::disk(config('filesystems.upload_disk'))->delete($certificate->bukti_gambar);
        }
        $certificate->delete();
        return back()->with('success', 'Sertifikat berhasil dihapus!');
    }

    public function subjectScoresIndex(Request $request)
    {
        $students = User::where('role', 'siswa')->with('kelas')->orderBy('kelas_id')->orderBy('name')->get();
        $groupedStudents = $students->groupBy(function($student) {
            return $student->kelas ? $student->kelas->nama_kelas : 'Tanpa Kelas';
        });

        $subject = \App\Models\Subject::find(auth()->user()->subject_id);
        
        $subjectScores = [];
        if ($subject) {
            $subjectScores = \App\Models\SubjectScore::latestFinalScoresByUserForSubject($subject->id);
        }

        $isLocked = Setting::where('key', 'grades_locked')->value('value') === 'true';

        return view('guru.subject_scores', compact('groupedStudents', 'subject', 'subjectScores', 'isLocked'));
    }

    public function subjectScoresStore(Request $request)
    {
        $isLocked = Setting::where('key', 'grades_locked')->value('value') === 'true';
        if ($isLocked) {
            return back()->with('error', 'Nilai sudah dikunci, tidak bisa diubah!');
        }

        $request->validate([
            'student_scores' => 'required|array',
            'student_scores.*' => 'nullable|numeric|min:0|max:100',
        ]);

        $subjectId = auth()->user()->subject_id;
        
        if (!$subjectId) {
            return back()->with('error', 'Anda belum memiliki mata pelajaran yang diampu.');
        }

        $activeTahunAjaranId = \App\Models\TahunAjaran::where('status_aktif', true)->value('id');

        foreach ($request->student_scores as $studentId => $value) {
            if ($value !== null && $value !== '') {
                $values = ['score' => $value];
                if ($activeTahunAjaranId) {
                    $values['tahun_ajaran_id'] = $activeTahunAjaranId;
                }

                \App\Models\SubjectScore::updateOrCreate(
                    [
                        'user_id' => $studentId,
                        'subject_id' => $subjectId,
                        'tipe_nilai' => 'nilai_akhir',
                    ],
                    $values
                );
            }
        }

        return back()->with('success', 'Nilai kelas berhasil disimpan!');
    }
}

