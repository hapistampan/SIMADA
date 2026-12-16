<?php

namespace App\Services\Ai;

use App\Models\AnggotaEkskul;
use App\Models\Certificate;
use App\Models\RankingResult;
use App\Models\SmartRawScore;
use App\Models\SubjectScore;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AiCareerTutorService
{
    private const AKL_ONLY_KEYWORDS = [
        'akuntansi', 'perbankan', 'pajak', 'etika profesi', 'pengolah angka', 'spreadsheet', 'myob', 'accurate',
    ];

    private const TMI_ONLY_KEYWORDS = [
        'mesin', 'mekanik', 'bubut', 'frais', 'gerinda', 'cnc', 'pengelasan', 'smaw', 'mig/mag', 'tig',
        'fabrikasi', 'manufaktur', 'pneumatik', 'kelistrikan mesin', 'k3',
    ];

    public function __construct(
        private readonly AiRouterService $router
    ) {
    }

    /**
     * Profil akademik & non-akademik siswa (agregasi AVG per mapel, kuat/lemah, ekskul, sertifikat).
     */
    public function getStudentAcademicProfile(User $student): array
    {
        $student->loadMissing(['kelas.jurusan']);

        $kelasName = $student->kelas?->nama_kelas ?? '';
        $jurusanCode = strtoupper(trim((string) ($student->kelas?->jurusan?->kode_jurusan ?? '')));
        if (!$jurusanCode) {
            $jurusanCode = str_contains(strtoupper($kelasName), 'TMI') ? 'TMI' : 'AKL';
        }

        $tingkat = '10';
        if (str_contains(strtoupper($kelasName), 'XII') || str_contains($kelasName, '12')) {
            $tingkat = '12';
        } elseif (str_contains(strtoupper($kelasName), 'XI') || str_contains($kelasName, '11')) {
            $tingkat = '11';
        }

        $allSubjectRows = SubjectScore::latestFinalPerSubjectForUser($student->id, true)
            ->filter(fn($row) => $row->subject !== null)
            ->map(fn($row) => (object) [
                'id' => $row->subject_id,
                'nama_mapel' => $row->subject->nama_mapel,
                'avg_score' => round((float) $row->score, 1),
            ])
            ->sortByDesc('avg_score')
            ->values();

        $subjectAverages = $allSubjectRows
            ->filter(fn($row) => $this->isSubjectRelevantToMajor($row->nama_mapel, $jurusanCode))
            ->values();

        // Fallback jika semua mapel kebetulan lintas jurusan
        if ($subjectAverages->isEmpty()) {
            $subjectAverages = $allSubjectRows;
        }

        $topSubjects = $subjectAverages->take(3)->map(fn($r) => [
            'nama_mapel' => $r->nama_mapel,
            'rata_nilai' => (float) $r->avg_score,
        ])->values()->all();

        $weakSubjects = $subjectAverages->sortBy('avg_score')->take(3)->map(fn($r) => [
            'nama_mapel' => $r->nama_mapel,
            'rata_nilai' => (float) $r->avg_score,
        ])->values()->all();

        $ekskul = AnggotaEkskul::with('ekskul:id,nama_ekskul')
            ->where('siswa_id', $student->id)
            ->get()
            ->map(fn($a) => [
                'nama' => $a->ekskul?->nama_ekskul ?? '-',
                'predikat' => $a->predikat ?? '-',
            ])->values()->all();

        $certs = Certificate::where('siswa_id', $student->id)
            ->orderByDesc('poin')
            ->take(5)
            ->get()
            ->map(fn($c) => [
                'tingkat' => $c->tingkat_lomba ?? $c->tingkat_prestasi,
                'peringkat' => $c->peringkat_juara ?? $c->peringkat,
                'poin' => (int) ($c->poin ?? $c->point ?? 0),
                'deskripsi' => $c->description,
            ])->values()->all();

        $programs = config('school.programs', []);
        $programInfo = $jurusanCode === 'TMI'
            ? ($programs['teknik-mekanik-industri'] ?? [])
            : ($programs['akuntansi'] ?? []);

        return [
            'nama' => $student->name,
            'nis' => $student->id_siswa ?? '-',
            'kelas' => $kelasName ?: '-',
            'tingkat' => $tingkat,
            'jurusan_kode' => $jurusanCode,
            'jurusan_nama' => $programInfo['name'] ?? $jurusanCode,
            'top_subjects' => $topSubjects,
            'weak_subjects' => $weakSubjects,
            'ekskul' => $ekskul,
            'certificates' => $certs,
            'career_prospects' => $programInfo['career_prospects'] ?? [],
        ];
    }

    /**
     * Rekomendasi Karir BKK Personal (memakai Tier 2 Analitik & cache harian per siswa).
     */
    public function generatePersonalBkkRecommendation(User $student, bool $useCache = true): array
    {
        $cacheKey = "ai_bkk_advice_{$student->id}_" . date('Y-m-d');
        if ($useCache && Cache::has($cacheKey)) {
            return Cache::get($cacheKey) + ['cached' => true];
        }

        $profile = $this->getStudentAcademicProfile($student);
        $ranking = RankingResult::where('user_id', $student->id)->first();
        $raw = SmartRawScore::where('user_id', $student->id)->first();

        $payload = [
            'siswa' => [
                'nama' => $profile['nama'],
                'kelas' => $profile['kelas'],
                'jurusan' => $profile['jurusan_nama'] . " ({$profile['jurusan_kode']})",
                'tingkat' => $profile['tingkat'],
            ],
            'smart' => [
                'skor_akhir' => $ranking?->final_score,
                'rank_kelas' => $ranking?->rank_kelas,
                'rank_juara_umum_kls_12' => $ranking?->rank_juara_umum,
                'rata_nilai' => $raw?->rata_rata_nilai,
                'kehadiran_pct' => $raw?->persentase_kehadiran,
            ],
            'mapel_terkuat' => $profile['top_subjects'],
            'mapel_perlu_penguatan' => $profile['weak_subjects'],
            'sertifikat' => $profile['certificates'],
            'ekskul' => $profile['ekskul'],
            'opsi_karir_resmi_sekolah' => $profile['career_prospects'],
        ];

        $systemPrompt = 'Anda adalah Konsultan Bursa Kerja Khusus (BKK) resmi SMK Darul Amal. '
            . 'Susun rekomendasi karir, penyaluran industri (DUDI), sertifikasi BNSP/keahlian, atau studi lanjut yang personal dan realistis dalam Bahasa Indonesia terstruktur (3 bagian ringkas dengan bullet points, tebalkan posisi/kompetensi kunci). Jangan mengarang nama perusahaan di luar data.';

        $prompt = 'Berikan rekomendasi BKK & kesiapan karir personal untuk siswa ini: ' . json_encode($payload, JSON_UNESCAPED_UNICODE);

        $res = $this->router->dispatch(AiRouterService::TIER_STANDARD, $systemPrompt, $prompt, []);
        if (($res['status'] ?? 0) === 200 && !empty($res['reply'])) {
            $output = [
                'success' => true,
                'advice' => trim($res['reply']),
                'profile' => $profile,
                'provider' => $res['provider'],
                'tier' => $res['tier'] ?? AiRouterService::TIER_STANDARD,
                'cached' => false,
            ];
            Cache::put($cacheKey, $output, now()->endOfDay());
            return $output;
        }

        return [
            'success' => true,
            'advice' => $this->buildLocalBkkAdvice($profile, $ranking),
            'profile' => $profile,
            'provider' => 'Analisis BKK Lokal',
            'tier' => 'tier0_local',
            'cached' => false,
        ];
    }

    /**
     * Hasilkan ringkasan materi & 3 latihan soal UKK adaptif berdasarkan mapel terlemah / pilihan siswa.
     */
    public function generateUkkPracticeQuiz(User $student, ?string $chosenSubject = null): array
    {
        $profile = $this->getStudentAcademicProfile($student);
        $weakest = $profile['weak_subjects'][0] ?? null;

        $targetSubject = trim((string) $chosenSubject) !== ''
            ? trim((string) $chosenSubject)
            : ($weakest['nama_mapel'] ?? ($profile['jurusan_kode'] === 'TMI' ? 'Teknik Pemesinan CNC' : 'Praktikum Akuntansi Perusahaan Dagang'));

        $targetAvg = $weakest && $weakest['nama_mapel'] === $targetSubject ? $weakest['rata_nilai'] : null;

        $systemPrompt = 'Anda adalah Guru Pembimbing UKK SMK Darul Amal. '
            . 'Kembalikan JSON VALID tanpa markdown backticks untuk materi belajar singkat dan 3 soal latihan pilihan ganda sesuai mata pelajaran SMK tersebut.';

        $prompt = 'Buatkan ringkasan materi & 3 soal latihan tingkat SMK jurusan ' . $profile['jurusan_kode']
            . ' untuk mata pelajaran "' . $targetSubject . '" dalam format JSON persis berikut: '
            . '{"subject_name": "nama mapel", "ringkasan_materi": ["poin 1", "poin 2", "poin 3"], '
            . '"questions": [{"question": "pertanyaan", "options": {"A": "...", "B": "...", "C": "...", "D": "..."}, "answer": "A", "explanation": "penjelasan singkat"}]}';

        $res = $this->router->dispatch(AiRouterService::TIER_LITE, $systemPrompt, $prompt, []);
        if (($res['status'] ?? 0) === 200 && !empty($res['reply'])) {
            $parsed = $this->decodeJsonReply($res['reply']);
            if ($parsed && !empty($parsed['questions']) && is_array($parsed['questions'])) {
                return [
                    'success' => true,
                    'quiz' => [
                        'subject_name' => $parsed['subject_name'] ?? $targetSubject,
                        'current_avg' => $targetAvg,
                        'jurusan' => $profile['jurusan_kode'],
                        'ringkasan_materi' => array_slice((array) ($parsed['ringkasan_materi'] ?? []), 0, 4),
                        'questions' => array_slice($parsed['questions'], 0, 3),
                    ],
                    'provider' => $res['provider'],
                    'tier' => $res['tier'] ?? AiRouterService::TIER_LITE,
                ];
            }
        }

        return [
            'success' => true,
            'quiz' => $this->buildLocalQuizFallback($targetSubject, $profile['jurusan_kode'], $targetAvg),
            'provider' => 'Bank Soal Adaptif Lokal',
            'tier' => 'tier0_local',
        ];
    }

    private function isSubjectRelevantToMajor(string $subjectName, string $jurusanCode): bool
    {
        $lower = strtolower($subjectName);
        if ($jurusanCode === 'AKL') {
            foreach (self::TMI_ONLY_KEYWORDS as $kw) {
                if (str_contains($lower, $kw)) {
                    return false;
                }
            }
        } elseif ($jurusanCode === 'TMI') {
            foreach (self::AKL_ONLY_KEYWORDS as $kw) {
                if (str_contains($lower, $kw)) {
                    return false;
                }
            }
        }

        return true;
    }

    private function decodeJsonReply(string $raw): ?array
    {
        $clean = trim($raw);
        if (str_starts_with($clean, '```')) {
            $clean = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $clean);
        }
        $decoded = json_decode((string) $clean, true);
        return is_array($decoded) ? $decoded : null;
    }

    private function buildLocalBkkAdvice(array $profile, ?RankingResult $ranking): string
    {
        $topMapel = !empty($profile['top_subjects'])
            ? collect($profile['top_subjects'])->map(fn($m) => "{$m['nama_mapel']} ({$m['rata_nilai']})")->implode(', ')
            : 'Kompetensi Kejuruan Utama';

        $prospek = !empty($profile['career_prospects'])
            ? implode('; ', array_slice($profile['career_prospects'], 0, 3))
            : 'Penempatan Industri Mitra (DUDI)';

        $rankInfo = $ranking && $ranking->rank_juara_umum
            ? "Juara Umum Kelas XII peringkat **#{$ranking->rank_juara_umum}** (Skor SMART **{$ranking->final_score}**)"
            : ($ranking ? "Peringkat kelas **#{$ranking->rank_kelas}** (Skor SMART **{$ranking->final_score}**)" : 'Evaluasi berjalan');

        $sertifikasi = $profile['jurusan_kode'] === 'TMI'
            ? 'Sertifikasi Kompetensi BNSP Pemesinan/Las & K3 Industri'
            : 'Sertifikasi Kompetensi BNSP Akuntansi Komputer (MYOB/Accurate) & Perpajakan Dasar';

        return "### Rekomendasi Karir & BKK Personal — {$profile['nama']}\n\n"
            . "* **Profil & Posisi SMART:** Jurusan **{$profile['jurusan_nama']}** ({$profile['kelas']}), {$rankInfo}.\n"
            . "* **Kekuatan Mapel Teratas:** {$topMapel}.\n"
            . "* **Target Posisi Karir Utama:** {$prospek}.\n"
            . "* **Rekomendasi Langkah Persiapan:**\n"
            . "  * Siapkan portofolio praktik & ikuti **{$sertifikasi}**.\n"
            . "  * Konsultasikan kesiapan berkas lamaran/magang dengan tim **BKK SMK Darul Amal**.";
    }

    private function buildLocalQuizFallback(string $subjectName, string $jurusanCode, ?float $avg): array
    {
        if ($jurusanCode === 'TMI') {
            return [
                'subject_name' => $subjectName,
                'current_avg' => $avg,
                'jurusan' => $jurusanCode,
                'ringkasan_materi' => [
                    'Selalu terapkan prosedur Keselamatan dan Kesehatan Kerja (K3) sebelum mengoperasikan mesin perkakas.',
                    'Pastikan ketelitian pembacaan alat ukur presisi (Jangka Sorong 0,02/0,05 mm & Mikrometer 0,01 mm).',
                    'Periksa gambar kerja (toleransi, kekasaran permukaan, dan urutan langkah pemesinan) sebelum eksekusi.',
                ],
                'questions' => [
                    [
                        'question' => 'Alat ukur mekanik presisi yang memiliki ketelitian hingga 0,01 mm untuk mengukur diameter luar poros adalah...',
                        'options' => [
                            'A' => 'Mistar baja',
                            'B' => 'Mikrometer luar (Outside Micrometer)',
                            'C' => 'Busur derajat',
                            'D' => 'Waterpass',
                        ],
                        'answer' => 'B',
                        'explanation' => 'Mikrometer luar standar memiliki tingkat ketelitian 0,01 mm dan ideal untuk pengukuran diameter poros presisi.',
                    ],
                    [
                        'question' => 'Alat pelindung diri (APD) yang wajib dipakai untuk melindungi mata dari serpihan geram saat membubut atau menggerinda adalah...',
                        'options' => [
                            'A' => 'Sarung tangan kain longgar',
                            'B' => 'Kacamata pelindung (Safety Glasses)',
                            'C' => 'Topi kain biasa',
                            'D' => 'Earplug saja',
                        ],
                        'answer' => 'B',
                        'explanation' => 'Safety glasses melindungi mata dari beram panas dan percikan api gerinda; sarung tangan kain longgar justru berbahaya terlilit spindel mesin berputar.',
                    ],
                    [
                        'question' => 'Pada pemrograman mesin CNC dasar, kode G00 digunakan untuk fungsi...',
                        'options' => [
                            'A' => 'Gerakan pemakanan lurus (linear interpolation)',
                            'B' => 'Gerakan cepat tanpa pemakanan (rapid positioning)',
                            'C' => 'Menghentikan program secara permanen',
                            'D' => 'Mengaktifkan pendingin (coolant)',
                        ],
                        'answer' => 'B',
                        'explanation' => 'G00 adalah perintah rapid positioning untuk memindahkan pahat secara cepat ke koordinat target tanpa penyayatan.',
                    ],
                ],
            ];
        }

        return [
            'subject_name' => $subjectName,
            'current_avg' => $avg,
            'jurusan' => $jurusanCode,
            'ringkasan_materi' => [
                'Pahami saldo normal setiap kelompok akun (Aset & Beban di Debit; Liabilitas, Ekuitas, & Pendapatan di Kredit).',
                'Pastikan setiap transaksi dicatat berdasarkan bukti transaksi yang sah (faktur, kuitansi, nota kredit/debet).',
                'Lakukan rekonsiliasi saldo buku besar dengan laporan neraca saldo sebelum menyusun jurnal penyesuaian.',
            ],
            'questions' => [
                [
                    'question' => 'Apabila perusahaan membeli perlengkapan kantor secara kredit, maka pengaruhnya pada persamaan dasar akuntansi adalah...',
                    'options' => [
                        'A' => 'Aset bertambah dan Ekuitas bertambah',
                        'B' => 'Aset bertambah dan Liabilitas (Utang) bertambah',
                        'C' => 'Aset berkurang dan Liabilitas berkurang',
                        'D' => 'Aset tetap dan Ekuitas berkurang',
                    ],
                    'answer' => 'B',
                    'explanation' => 'Perlengkapan (Aset) bertambah di sisi Debit, sementara pembelian kredit menambah Utang Usaha (Liabilitas) di sisi Kredit.',
                ],
                [
                    'question' => 'Saldo normal untuk akun Beban Gaji dan Akun Kas berturut-turut berada di sisi...',
                    'options' => [
                        'A' => 'Debit dan Debit',
                        'B' => 'Kredit dan Debit',
                        'C' => 'Debit dan Kredit',
                        'D' => 'Kredit dan Kredit',
                    ],
                    'answer' => 'A',
                    'explanation' => 'Baik akun Beban maupun Aset (Kas) memiliki saldo normal di sisi Debit.',
                ],
                [
                    'question' => 'Laporan keuangan yang menyajikan informasi mengenai pendapatan dan beban perusahaan selama satu periode akuntansi adalah...',
                    'options' => [
                        'A' => 'Neraca (Laporan Posisi Keuangan)',
                        'B' => 'Laporan Laba Rugi',
                        'C' => 'Laporan Perubahan Ekuitas',
                        'D' => 'Laporan Arus Kas',
                    ],
                    'answer' => 'B',
                    'explanation' => 'Laporan Laba Rugi merangkum seluruh pendapatan dan beban untuk mengetahui laba atau rugi bersih dalam periode berjalan.',
                ],
            ],
        ];
    }
}
