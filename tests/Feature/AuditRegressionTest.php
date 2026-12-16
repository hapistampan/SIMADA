<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\Criterion;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\RankingResult;
use App\Models\Setting;
use App\Models\Subject;
use App\Models\SubjectScore;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Services\Ai\AiCareerTutorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditRegressionTest extends TestCase
{
    use RefreshDatabase;

    private function seedAcademicFixture(): array
    {
        $tahun = TahunAjaran::create([
            'nama_tahun' => '2026/2027',
            'semester' => 'Ganjil',
            'status_aktif' => true,
        ]);

        $jurusan = Jurusan::create([
            'kode_jurusan' => 'AKL',
            'nama_jurusan' => 'Akuntansi dan Keuangan Lembaga',
        ]);

        $kelas = Kelas::create([
            'nama_kelas' => 'XII.1 AKL',
            'jurusan_id' => $jurusan->id,
        ]);

        $subject = Subject::create([
            'nama_mapel' => 'Akuntansi Keuangan',
        ]);

        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => 'password123',
            'role' => 'admin',
            'id_admin' => 'ADM01',
        ]);

        $kepsek = User::create([
            'name' => 'Kepala Sekolah Test',
            'email' => 'kepsek@test.local',
            'password' => 'password123',
            'role' => 'kepala_sekolah',
        ]);

        $guru = User::create([
            'name' => "Budi D'Amal",
            'email' => 'guru@test.local',
            'password' => 'password123',
            'role' => 'guru',
            'id_guru' => 'GRU01',
            'jenis_guru' => 'akademis',
            'subject_id' => $subject->id,
        ]);

        $siswa1 = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siswa1@test.local',
            'password' => 'password123',
            'role' => 'siswa',
            'id_siswa' => '1001',
            'kelas_id' => $kelas->id,
            'jurusan_id' => $jurusan->id,
        ]);

        $siswa2 = User::create([
            'name' => 'Andi Pratama',
            'email' => 'siswa2@test.local',
            'password' => 'password123',
            'role' => 'siswa',
            'id_siswa' => '1002',
            'kelas_id' => $kelas->id,
            'jurusan_id' => $jurusan->id,
        ]);

        return compact('tahun', 'jurusan', 'kelas', 'subject', 'admin', 'kepsek', 'guru', 'siswa1', 'siswa2');
    }

    public function test_subject_scores_index_and_store_target_nilai_akhir_and_allow_partial_zero_and_locked_error_banner(): void
    {
        $f = $this->seedAcademicFixture();

        // Formatif & UTS exist with lower ids than nilai_akhir
        $formatif = SubjectScore::create([
            'user_id' => $f['siswa1']->id,
            'subject_id' => $f['subject']->id,
            'tahun_ajaran_id' => $f['tahun']->id,
            'tipe_nilai' => 'formatif_1',
            'score' => 60,
        ]);
        SubjectScore::create([
            'user_id' => $f['siswa1']->id,
            'subject_id' => $f['subject']->id,
            'tahun_ajaran_id' => $f['tahun']->id,
            'tipe_nilai' => 'uts',
            'score' => 70,
        ]);
        SubjectScore::create([
            'user_id' => $f['siswa1']->id,
            'subject_id' => $f['subject']->id,
            'tahun_ajaran_id' => $f['tahun']->id,
            'tipe_nilai' => 'nilai_akhir',
            'score' => 88,
        ]);

        $this->actingAs($f['guru'])
            ->get(route('guru.subject_scores'))
            ->assertStatus(200)
            ->assertSee('value="88"', false)
            ->assertDontSee('class="score-input" required', false);

        // Save partial update (siswa1 updated, siswa2 set to 0)
        $this->actingAs($f['guru'])
            ->post(route('guru.subject_scores.store'), [
                'student_scores' => [
                    $f['siswa1']->id => '93.5',
                    $f['siswa2']->id => '0',
                ],
            ])
            ->assertRedirect();

        $this->assertSame(60.0, (float) $formatif->fresh()->score);
        $this->assertDatabaseHas('subject_scores', [
            'user_id' => $f['siswa1']->id,
            'subject_id' => $f['subject']->id,
            'tipe_nilai' => 'nilai_akhir',
            'score' => 93.5,
        ]);
        $this->assertDatabaseHas('subject_scores', [
            'user_id' => $f['siswa2']->id,
            'subject_id' => $f['subject']->id,
            'tipe_nilai' => 'nilai_akhir',
            'score' => 0,
        ]);

        $this->actingAs($f['guru'])
            ->get(route('guru.subject_scores'))
            ->assertStatus(200)
            ->assertSee('value="93.5"', false)
            ->assertSee('value="0"', false);

        // Locked grades should trigger session('error') banner rendered by layouts.app
        Setting::create(['key' => 'grades_locked', 'value' => 'true']);
        $this->actingAs($f['guru'])
            ->from(route('guru.subject_scores'))
            ->followingRedirects()
            ->post(route('guru.subject_scores.store'), [
                'student_scores' => [$f['siswa1']->id => '95'],
            ])
            ->assertSee('Nilai sudah dikunci, tidak bisa diubah!');
    }

    public function test_guru_input_and_smart_live_calculation_use_nilai_akhir_and_percentage_attendance(): void
    {
        $f = $this->seedAcademicFixture();
        $subject2 = Subject::create(['nama_mapel' => 'Matematika']);

        Criterion::create(['name' => 'Kehadiran', 'type' => 'benefit', 'weight' => 25]);
        Criterion::create(['name' => 'Nilai Akademik', 'type' => 'benefit', 'weight' => 40]);
        Criterion::create(['name' => 'Prestasi', 'type' => 'benefit', 'weight' => 20]);
        Criterion::create(['name' => 'Ekstrakurikuler', 'type' => 'benefit', 'weight' => 15]);

        // Mapel 1 & 2 for siswa1: formatif low, nilai_akhir=90 & 80 => avg 85
        // Mapel 1 & 2 for siswa2: formatif=99, nilai_akhir=70 & 70 => avg 70
        SubjectScore::create(['user_id' => $f['siswa1']->id, 'subject_id' => $f['subject']->id, 'tipe_nilai' => 'formatif_1', 'score' => 50]);
        SubjectScore::create(['user_id' => $f['siswa1']->id, 'subject_id' => $f['subject']->id, 'tipe_nilai' => 'nilai_akhir', 'score' => 90]);
        SubjectScore::create(['user_id' => $f['siswa1']->id, 'subject_id' => $subject2->id, 'tipe_nilai' => 'formatif_1', 'score' => 60]);
        SubjectScore::create(['user_id' => $f['siswa1']->id, 'subject_id' => $subject2->id, 'tipe_nilai' => 'nilai_akhir', 'score' => 80]);

        SubjectScore::create(['user_id' => $f['siswa2']->id, 'subject_id' => $f['subject']->id, 'tipe_nilai' => 'formatif_1', 'score' => 99]);
        SubjectScore::create(['user_id' => $f['siswa2']->id, 'subject_id' => $f['subject']->id, 'tipe_nilai' => 'nilai_akhir', 'score' => 70]);
        SubjectScore::create(['user_id' => $f['siswa2']->id, 'subject_id' => $subject2->id, 'tipe_nilai' => 'formatif_1', 'score' => 99]);
        SubjectScore::create(['user_id' => $f['siswa2']->id, 'subject_id' => $subject2->id, 'tipe_nilai' => 'nilai_akhir', 'score' => 70]);

        // Attendance: 3 hadir/terlambat, 1 alfa => 75% (NOT 100 - 10 = 90)
        foreach (['hadir', 'hadir', 'terlambat', 'alfa'] as $idx => $st) {
            Attendance::create([
                'user_id' => $f['siswa1']->id,
                'id_siswa' => $f['siswa1']->id_siswa,
                'date' => '2026-10-0' . ($idx + 1),
                'check_in' => '07:00:00',
                'status' => $st,
                'is_approved' => true,
            ]);
        }

        $res = $this->actingAs($f['guru'])->get(route('guru.input', ['student_id' => $f['siswa1']->id]));
        $res->assertStatus(200);
        $autoScores = $res->viewData('autoScores');
        $this->assertSame(85.0, (float) $autoScores['akademik']);
        $this->assertSame(75.0, (float) $autoScores['kehadiran']);

        // Calculate SMART from live DB: tie-breaker on rata_rata_nilai ranks siswa1 (85) above siswa2 (70)
        $this->actingAs($f['admin'])
            ->post(route('admin.smart.calculate'))
            ->assertRedirect();

        $this->assertDatabaseHas('ranking_results', [
            'user_id' => $f['siswa1']->id,
            'rank_kelas' => 1,
        ]);
        $this->assertDatabaseHas('ranking_results', [
            'user_id' => $f['siswa2']->id,
            'rank_kelas' => 2,
        ]);

        // Student dashboard must show only 2 subject entries (nilai_akhir), not 4
        $dashRes = $this->actingAs($f['siswa1'])->get(route('siswa.dashboard'))->assertStatus(200);
        $this->assertCount(2, $dashRes->viewData('subjectScores'));

        // Student detail (own access allowed, other student forbidden), rapor, kepsek recap, AI tutor profile
        $showRes = $this->actingAs($f['siswa1'])->get(route('siswa.show', $f['siswa1']->id))->assertStatus(200);
        $this->assertCount(2, $showRes->viewData('subjectScores'));
        $this->actingAs($f['siswa2'])->get(route('siswa.show', $f['siswa1']->id))->assertStatus(403);

        $this->actingAs($f['siswa1'])
            ->get(route('rapor.siswa', $f['siswa1']->id))
            ->assertStatus(200)
            ->assertSee('85');

        $gradesRes = $this->actingAs($f['kepsek'])
            ->get(route('kepala_sekolah.grades'))
            ->assertStatus(200);
        $recap = $gradesRes->viewData('recap')->firstWhere('student.id', $f['siswa1']->id);
        $this->assertSame(85.0, (float) $recap->average);

        $profile = app(AiCareerTutorService::class)->getStudentAcademicProfile($f['siswa1']);
        $this->assertSame(90.0, (float) $profile['top_subjects'][0]['rata_nilai']);
    }

    public function test_admin_smart_summary_shows_total_all_ranked_across_tabs(): void
    {
        $f = $this->seedAcademicFixture();
        RankingResult::create([
            'user_id' => $f['siswa1']->id,
            'kelas' => 'XII.1 AKL',
            'jurusan' => 'AKL',
            'tingkat' => '12',
            'final_score' => 95,
            'rank' => 1,
            'rank_juara_umum' => 1,
            'rank_tingkat' => 1,
            'rank_jurusan_tingkat' => 1,
            'rank_kelas' => 1,
            'batch_id' => '2026-12-16 00:00:00',
        ]);
        RankingResult::create([
            'user_id' => $f['siswa2']->id,
            'kelas' => 'X.1 AKL',
            'jurusan' => 'AKL',
            'tingkat' => '10',
            'final_score' => 84,
            'rank' => 2,
            'rank_tingkat' => 1,
            'rank_jurusan_tingkat' => 1,
            'rank_kelas' => 1,
            'batch_id' => '2026-12-16 00:00:00',
        ]);

        $this->actingAs($f['admin'])
            ->get(route('admin.smart', ['tab' => 'juara_umum']))
            ->assertStatus(200)
            ->assertSee('1 Siswa')
            ->assertSee('2 Siswa');
    }

    public function test_admin_user_crud_syncs_jurusan_from_kelas_and_clears_irrelevant_fields(): void
    {
        $f = $this->seedAcademicFixture();

        // Create siswa -> jurusan_id derived automatically from kelas_id
        $this->actingAs($f['admin'])->post(route('admin.users.store'), [
            'name' => 'Siswa Baru',
            'email' => 'siswabaru@test.local',
            'role' => 'siswa',
            'kelas_id' => $f['kelas']->id,
            'id_siswa' => '1099',
            'password' => 'secret123',
        ])->assertRedirect();

        $created = User::where('email', 'siswabaru@test.local')->firstOrFail();
        $this->assertSame($f['jurusan']->id, $created->jurusan_id);

        // Update siswa role to kepala_sekolah -> academic fields cleared
        $this->actingAs($f['admin'])->put(route('admin.users.update', $created->id), [
            'name' => 'Kepsek Baru',
            'email' => 'siswabaru@test.local',
            'role' => 'kepala_sekolah',
            'kelas_id' => $f['kelas']->id,
            'jurusan_id' => $f['jurusan']->id,
            'subject_id' => $f['subject']->id,
        ])->assertRedirect();

        $created->refresh();
        $this->assertSame('kepala_sekolah', $created->role);
        $this->assertNull($created->kelas_id);
        $this->assertNull($created->jurusan_id);
        $this->assertNull($created->subject_id);
        $this->assertNull($created->id_siswa);
    }

    public function test_attendance_export_and_admin_attendance_filter(): void
    {
        $f = $this->seedAcademicFixture();

        Attendance::create([
            'user_id' => $f['siswa1']->id,
            'id_siswa' => $f['siswa1']->id_siswa,
            'date' => '2026-10-26',
            'check_in' => '07:05:00',
            'status' => 'hadir',
            'is_approved' => true,
        ]);
        Attendance::create([
            'user_id' => $f['siswa2']->id,
            'id_siswa' => $f['siswa2']->id_siswa,
            'date' => '2026-10-27',
            'check_in' => '07:01:00',
            'status' => 'hadir',
            'is_approved' => true,
        ]);

        // Guru Excel export headers
        $exportRes = $this->actingAs($f['guru'])
            ->get(route('guru.attendance.export', ['class_id' => $f['kelas']->id, 'date' => '2026-10-27']));
        $exportRes->assertStatus(200);
        $this->assertStringContainsString('application/vnd.ms-excel', $exportRes->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment;', $exportRes->headers->get('Content-Disposition'));
        $exportRes->assertSee('Andi Pratama');

        // Admin attendance defaults to latest recorded date (2026-10-27)
        $adminAtt = $this->actingAs($f['admin'])->get(route('admin.attendance'))->assertStatus(200);
        $adminAtt->assertSee('Andi Pratama');
        $adminAtt->assertDontSee('Siti Aminah');

        // Explicit date filter shows older record
        $this->actingAs($f['admin'])
            ->get(route('admin.attendance', ['date' => '2026-10-26']))
            ->assertStatus(200)
            ->assertSee('Siti Aminah');
    }

    public function test_print_views_use_official_bekasi_identity_and_safe_apostrophes(): void
    {
        $f = $this->seedAcademicFixture();

        $cert = Certificate::create([
            'siswa_id' => $f['siswa1']->id,
            'guru_id' => $f['guru']->id,
            'type' => 'akademik',
            'tingkat_lomba' => 'Kabupaten',
            'peringkat_juara' => 'Juara 1',
            'tingkat_prestasi' => 'Kabupaten',
            'peringkat' => 'Juara 1',
            'poin' => 50,
            'point' => 50,
            'issued_at' => '2026-10-20',
            'certificate_code' => 'CERT-TEST1',
        ]);

        $this->actingAs($f['siswa1'])
            ->get(route('siswa.certificates.print', $cert->id))
            ->assertStatus(200)
            ->assertSee('SMK DARUL AMAL BABELAN BEKASI')
            ->assertSee("Budi D&#039;Amal", false)
            ->assertDontSee('SMA PRESTASI');

        $this->actingAs($f['siswa1'])
            ->get(route('rapor.siswa.print', $f['siswa1']->id))
            ->assertStatus(200)
            ->assertSee('Ir. Rahmat Sapaat, M.Pd')
            ->assertSee('Babelan')
            ->assertDontSee('Sukabumi');

        $this->actingAs($f['kepsek'])
            ->get(route('kepala_sekolah.attendance.print', ['class_id' => $f['kelas']->id, 'date' => '2026-10-27']))
            ->assertStatus(200)
            ->assertSee('Babelan')
            ->assertDontSee('Indramayu');

        $this->actingAs($f['kepsek'])
            ->get(route('kepala_sekolah.grades.print'))
            ->assertStatus(200)
            ->assertSee('Babelan')
            ->assertDontSee('Indramayu');

        $this->actingAs($f['kepsek'])
            ->get(route('kepala_sekolah.prestasi.print'))
            ->assertStatus(200)
            ->assertSee('Babelan')
            ->assertDontSee('BOGOR');
    }

    public function test_data_nilai_fix_import_syncs_smart_raw_scores_and_subject_nilai_akhir(): void
    {
        $f = $this->seedAcademicFixture();

        SubjectScore::create([
            'user_id' => $f['siswa1']->id,
            'subject_id' => $f['subject']->id,
            'tahun_ajaran_id' => $f['tahun']->id,
            'tipe_nilai' => 'formatif_1',
            'score' => 55,
        ]);

        $import = new \App\Imports\DataNilaiFixImport('2026/2027');
        $sheets = $import->sheets();
        $sheets['XII.1 AKL']->array([
            ['No', 'NIS', 'Nama Siswa', 'Kelas', 'Jurusan', 'Akuntansi Keuangan', 'Rata-Rata', 'Kehadiran (%)', 'Prestasi (Poin)'],
            [1, $f['siswa1']->id_siswa, $f['siswa1']->name, 'XII.1 AKL', 'AKL', 94.25, 94.25, 98.7, 90],
        ]);

        $this->assertSame(1, $import->totalProcessed);
        $this->assertDatabaseHas('smart_raw_scores', [
            'user_id' => $f['siswa1']->id,
            'nis' => $f['siswa1']->id_siswa,
            'rata_rata_nilai' => 94.25,
            'persentase_kehadiran' => 98.7,
            'poin_prestasi' => 90,
        ]);
        $this->assertDatabaseHas('subject_scores', [
            'user_id' => $f['siswa1']->id,
            'subject_id' => $f['subject']->id,
            'tipe_nilai' => 'nilai_akhir',
            'score' => 94.25,
        ]);
    }
}
