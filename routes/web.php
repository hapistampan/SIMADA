<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AcademicController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SmartController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\SiswaReportController;
use App\Http\Controllers\PublicWebsiteController;

// ── Public Website Routes ────────────────────────────────────────
Route::get('/',                         [PublicWebsiteController::class, 'home'])->name('home');
Route::get('/profil',                   [PublicWebsiteController::class, 'profil'])->name('profil');
Route::get('/program-keahlian',         [PublicWebsiteController::class, 'programs'])->name('programs');
Route::get('/program-keahlian/{slug}',  [PublicWebsiteController::class, 'programDetail'])->name('programs.detail');
Route::get('/fasilitas',                [PublicWebsiteController::class, 'fasilitas'])->name('fasilitas');
Route::get('/ekstrakurikuler',          [PublicWebsiteController::class, 'ekstrakurikuler'])->name('ekstrakurikuler');
Route::get('/ppdb',                     [PublicWebsiteController::class, 'ppdb'])->name('ppdb');
Route::get('/berita',                   [PublicWebsiteController::class, 'berita'])->name('berita');
Route::get('/berita/{slug}',            [PublicWebsiteController::class, 'beritaDetail'])->name('berita.detail');
Route::get('/galeri',                   [PublicWebsiteController::class, 'galeri'])->name('galeri');
Route::get('/kontak',                   [PublicWebsiteController::class, 'kontak'])->name('kontak');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Router based on role
Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    if ($role === 'admin') return redirect()->route('admin.dashboard');
    if ($role === 'guru') return redirect()->route('guru.dashboard');
    if ($role === 'siswa') return redirect()->route('siswa.dashboard');
    if ($role === 'kepala_sekolah') return redirect()->route('kepala_sekolah.dashboard');
    abort(403, 'Role pengguna tidak dikenali.');
})->middleware('auth')->name('dashboard');

use App\Http\Controllers\AiController;

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // AI Assistant Chat, Multimodal OCR & Document Generators
    Route::post('/ai/chat', [AiController::class, 'chat'])->name('ai.chat');
    Route::get('/ai/suggestions', [AiController::class, 'suggestions'])->name('ai.suggestions');
    Route::get('/ai/history', [AiController::class, 'history'])->name('ai.history');
    Route::delete('/ai/history', [AiController::class, 'clearHistory'])->name('ai.history.clear');
    Route::post('/ai/ocr/certificate', [AiController::class, 'scanCertificate'])->name('ai.ocr.certificate');
    Route::post('/ai/ocr/attendance-letter', [AiController::class, 'verifyAttendanceLetter'])->name('ai.ocr.attendance_letter');
    Route::post('/ai/rapor/narrative/{user}', [AiController::class, 'generateRaporNarrative'])->name('ai.rapor.narrative');
    Route::post('/ai/letter/generate', [AiController::class, 'generateSchoolLetter'])->name('ai.letter.generate');
    Route::post('/ai/bkk/recommend/{user?}', [AiController::class, 'recommendBkk'])->name('ai.bkk.recommend');
    Route::post('/ai/tutor/quiz', [AiController::class, 'generateUkkQuiz'])->name('ai.tutor.quiz');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Users
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.destroy');
    Route::get('/users/{id}/print-id', [AdminController::class, 'printIdCard'])->name('users.print_id');
    
    // Criteria
    Route::get('/criteria', [AdminController::class, 'criteria'])->name('criteria');
    Route::post('/criteria', [AdminController::class, 'storeCriterion'])->name('criteria.store');
    Route::put('/criteria/{id}', [AdminController::class, 'updateCriterion'])->name('criteria.update');
    Route::delete('/criteria/{id}', [AdminController::class, 'deleteCriterion'])->name('criteria.destroy');

    // Academic Years
    Route::get('/tahun-ajaran', [AcademicController::class, 'indexTahunAjaran'])->name('tahun_ajaran');
    Route::post('/tahun-ajaran', [AcademicController::class, 'storeTahunAjaran'])->name('tahun_ajaran.store');
    Route::put('/tahun-ajaran/{id}', [AcademicController::class, 'updateTahunAjaran'])->name('tahun_ajaran.update');
    Route::delete('/tahun-ajaran/{id}', [AcademicController::class, 'destroyTahunAjaran'])->name('tahun_ajaran.destroy');
    Route::patch('/tahun-ajaran/{id}/set-active', [AcademicController::class, 'setActiveTahunAjaran'])->name('tahun_ajaran.activate');

    // Majors (Jurusan)
    Route::get('/jurusan', [AcademicController::class, 'indexJurusan'])->name('jurusan');
    Route::post('/jurusan', [AcademicController::class, 'storeJurusan'])->name('jurusan.store');
    Route::put('/jurusan/{id}', [AcademicController::class, 'updateJurusan'])->name('jurusan.update');
    Route::delete('/jurusan/{id}', [AcademicController::class, 'destroyJurusan'])->name('jurusan.destroy');

    // Classes (Kelas)
    Route::get('/kelas', [AcademicController::class, 'indexKelas'])->name('kelas');
    Route::post('/kelas', [AcademicController::class, 'storeKelas'])->name('kelas.store');
    Route::put('/kelas/{id}', [AcademicController::class, 'updateKelas'])->name('kelas.update');
    Route::delete('/kelas/{id}', [AcademicController::class, 'destroyKelas'])->name('kelas.destroy');

    // Extracurriculars
    Route::get('/ekskul', [AcademicController::class, 'indexEkskul'])->name('ekskul');
    Route::post('/ekskul', [AcademicController::class, 'storeEkskul'])->name('ekskul.store');
    Route::put('/ekskul/{id}', [AcademicController::class, 'updateEkskul'])->name('ekskul.update');
    Route::delete('/ekskul/{id}', [AcademicController::class, 'destroyEkskul'])->name('ekskul.destroy');

    // Subjects (Mata Pelajaran)
    Route::get('/subjects', [ScheduleController::class, 'subjectsIndex'])->name('subjects');
    Route::post('/subjects', [ScheduleController::class, 'subjectsStore'])->name('subjects.store');
    Route::put('/subjects/{id}', [ScheduleController::class, 'subjectsUpdate'])->name('subjects.update');
    Route::delete('/subjects/{id}', [ScheduleController::class, 'subjectsDestroy'])->name('subjects.destroy');

    // Schedules (Jadwal)
    Route::get('/schedules', [ScheduleController::class, 'schedulesIndex'])->name('schedules');
    Route::post('/schedules', [ScheduleController::class, 'schedulesStore'])->name('schedules.store');
    Route::put('/schedules/{id}', [ScheduleController::class, 'schedulesUpdate'])->name('schedules.update');
    Route::delete('/schedules/{id}', [ScheduleController::class, 'schedulesDestroy'])->name('schedules.destroy');
    
    // SMART
    Route::get('/smart', [SmartController::class, 'index'])->name('smart');
    Route::post('/smart/calculate', [SmartController::class, 'calculate'])->name('smart.calculate');
    Route::post('/smart/reset', [SmartController::class, 'reset'])->name('smart.reset');
    Route::post('/smart/import', [SmartController::class, 'importExcel'])->name('smart.import');

    // Attendance
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance');
    Route::get('/attendance/qr', [AttendanceController::class, 'generateQR'])->name('attendance.qr');
});

// Guru Routes
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruController::class, 'dashboard'])->name('dashboard');
    Route::get('/input', [GuruController::class, 'input'])->name('input');
    Route::post('/scores', [GuruController::class, 'storeScore'])->name('scores.store');
    Route::post('/lock', [GuruController::class, 'lockGrades'])->name('scores.lock');
    
    // Subject Scores
    Route::get('/subject-scores', [GuruController::class, 'subjectScoresIndex'])->name('subject_scores');
    Route::post('/subject-scores', [GuruController::class, 'subjectScoresStore'])->name('subject_scores.store');
    
    // Attendance
    Route::get('/attendance', [AttendanceController::class, 'guruClasses'])->name('attendance');
    Route::get('/attendance/{class_id}/dates', [AttendanceController::class, 'guruDates'])->name('attendance.dates');
    Route::get('/attendance/{class_id}/dates/{date}', [AttendanceController::class, 'guruAttendanceList'])->name('attendance.list');
    Route::post('/attendance/{id}/approve', [AttendanceController::class, 'approve'])->name('attendance.approve');
    Route::post('/attendance/{id}/reject', [AttendanceController::class, 'reject'])->name('attendance.reject');
    Route::get('/attendance/export/{class_id}/{date}', [AttendanceController::class, 'export'])->name('attendance.export');
    Route::get('/scan', [AttendanceController::class, 'scan'])->name('scan');
    Route::post('/scan', [AttendanceController::class, 'store'])->name('scan.store');

    // Certificates
    Route::get('/certificates', [GuruController::class, 'certificates'])->name('certificates');
    Route::post('/certificates', [GuruController::class, 'storeCertificate'])->name('certificates.store');
    Route::delete('/certificates/{id}', [GuruController::class, 'destroyCertificate'])->name('certificates.destroy');
});

// Siswa Routes
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SmartController::class, 'siswaDashboard'])->name('dashboard');
    
    // Attendance Scan & Request
    Route::get('/attendance', [AttendanceController::class, 'siswaAttendance'])->name('attendance');
    Route::get('/attendance/request', [AttendanceController::class, 'createRequest'])->name('attendance.request');
    Route::post('/attendance/request', [AttendanceController::class, 'storeRequest'])->name('attendance.store_request');
    
    // Certificates
    Route::get('/certificates', [SiswaController::class, 'certificates'])->name('certificates');
    Route::get('/certificates/{id}/print', [SiswaController::class, 'printCertificate'])->name('certificates.print');

    // View Details
    Route::get('/{user}', [SiswaController::class, 'show'])->name('show');
});

// Kepala Sekolah Routes
Route::middleware(['auth', 'role:kepala_sekolah'])->prefix('kepala-sekolah')->name('kepala_sekolah.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\KepalaSekolahController::class, 'dashboard'])->name('dashboard');
    Route::get('/attendance', [App\Http\Controllers\KepalaSekolahController::class, 'attendanceClasses'])->name('attendance');
    Route::get('/attendance/{class_id}/dates', [App\Http\Controllers\KepalaSekolahController::class, 'attendanceDates'])->name('attendance.dates');
    Route::get('/attendance/{class_id}/dates/{date}', [App\Http\Controllers\KepalaSekolahController::class, 'attendanceList'])->name('attendance.list');
    Route::get('/attendance/{class_id}/dates/{date}/print', [App\Http\Controllers\KepalaSekolahController::class, 'printAttendance'])->name('attendance.print');
    Route::get('/grades', [App\Http\Controllers\KepalaSekolahController::class, 'grades'])->name('grades');
    Route::get('/grades/print', [App\Http\Controllers\KepalaSekolahController::class, 'printGrades'])->name('grades.print');
    Route::get('/prestasi', [App\Http\Controllers\KepalaSekolahController::class, 'prestasi'])->name('prestasi');
    Route::get('/prestasi/print', [App\Http\Controllers\KepalaSekolahController::class, 'printPrestasi'])->name('prestasi.print');
});

// Rapor Terpadu & Export Excel (Akademis, Non-Akademis, Absensi, SMART)
Route::middleware(['auth'])->group(function () {
    Route::get('/rapor/siswa/{user}', [SiswaReportController::class, 'show'])->name('rapor.siswa');
    Route::get('/rapor/siswa/{user}/print', [SiswaReportController::class, 'print'])->name('rapor.siswa.print');
    Route::get('/rapor/siswa/{user}/excel', [SiswaReportController::class, 'exportStudentExcel'])->name('rapor.siswa.excel');
    Route::get('/laporan/nilai/excel', [SiswaReportController::class, 'exportClassGradesExcel'])->name('laporan.nilai.excel');
});

// ── File (bukti absensi/sertifikat) ─────────────────────────────
// Bucket B2 private: redirect ke URL presigned supaya link selalu
// valid tanpa menyimpan kredensial di halaman.
Route::get('/files/{path}', function (string $path) {
    $disk = Storage::disk();

    if (method_exists($disk, 'providesTemporaryUrls') && $disk->providesTemporaryUrls()) {
        return redirect()->away($disk->temporaryUrl($path, now()->addMinutes(30)));
    }

    return $disk->response($path);
})->where('path', '.*')->name('files.show');


