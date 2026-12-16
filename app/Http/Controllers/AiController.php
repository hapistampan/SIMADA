<?php

namespace App\Http\Controllers;

use App\Models\AiMessage;
use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\Criterion;
use App\Models\JadwalAkademis;
use App\Models\Kelas;
use App\Models\RankingResult;
use App\Models\Setting;
use App\Models\SmartRawScore;
use App\Models\SubjectScore;
use App\Models\User;
use App\Services\Ai\AiAnalyticsService;
use App\Services\Ai\AiCareerTutorService;
use App\Services\Ai\AiDocumentService;
use App\Services\Ai\AiRouterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class AiController extends Controller
{
    public function __construct(
        private readonly AiAnalyticsService $analytics,
        private readonly AiRouterService $router,
        private readonly AiDocumentService $documents,
        private readonly AiCareerTutorService $careerTutor
    ) {
    }

    /**
     * Ambil riwayat chat terakhir milik user & status kuota harian.
     */
    public function history()
    {
        $user = auth()->user();
        $messages = AiMessage::where('user_id', $user->id)
            ->where('channel', 'chat')
            ->where('is_archived', false)
            ->orderByDesc('id')
            ->take(100)
            ->get()
            ->reverse()
            ->values()
            ->map(fn($m) => [
                'role' => $m->role,
                'text' => $m->content,
                'provider' => $m->provider,
                'tier' => $m->model_tier,
                'time' => $m->created_at?->format('H:i'),
            ]);

        return response()->json([
            'success' => true,
            'messages' => $messages,
            'quota' => $this->router->getQuotaStatus($user),
        ]);
    }

    /**
     * Bersihkan tampilan riwayat chat milik user (arsipkan agar kuota harian tetap akurat).
     */
    public function clearHistory()
    {
        $user = auth()->user();
        AiMessage::where('user_id', $user->id)
            ->where('channel', 'chat')
            ->where('is_archived', false)
            ->update(['is_archived' => true]);

        return response()->json([
            'success' => true,
            'quota' => $this->router->getQuotaStatus($user),
        ]);
    }

    /**
     * Handle incoming chat message with tiered model routing, whitelisted analytics,
     * What-If SMART simulator, daily quota enforcement, and DB chat persistence.
     */
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:2000',
            'history' => 'nullable|array|max:12',
            'history.*.role' => 'required_with:history|string|in:user,model,assistant',
            'history.*.text' => 'required_with:history|string|max:2000',
        ]);

        $user = auth()->user();
        $message = trim($request->input('message'));
        $quota = $this->router->getQuotaStatus($user);

        // Deteksi intent analitik & bangun konteks hemat token berbasis DB
        $detectedIntents = $this->detectAnalyticsIntents($user, $message);
        $contextData = $this->buildContext($user, $message, $detectedIntents);

        // 1. Database-First Routing (0 Token API):
        // Jika pertanyaan seputar data internal sekolah/database, jawab langsung dari DB tanpa membakar token Gemini/Groq.
        $localDbReply = $this->tryLocalDatabaseReply($user, $message, $contextData);
        if ($localDbReply !== null) {
            $tier = 'tier0_local';
            $providerUsed = 'Basis Data Lokal';
            $notice = 'Dijawab langsung dari database sekolah (0 token API).';

            AiMessage::create([
                'user_id' => $user->id,
                'channel' => 'chat',
                'role' => 'user',
                'content' => $message,
            ]);
            AiMessage::create([
                'user_id' => $user->id,
                'channel' => 'chat',
                'role' => 'model',
                'content' => $localDbReply,
                'provider' => $providerUsed,
                'model_tier' => $tier,
            ]);

            return response()->json([
                'success' => true,
                'reply' => $localDbReply,
                'provider' => $providerUsed,
                'tier' => $tier,
                'is_limit' => false,
                'notice' => $notice,
                'quota' => $this->router->getQuotaStatus($user),
            ]);
        }

        // 2. Jika kuota harian user sudah habis, layani dari analitik & fallback lokal (0 token API)
        if ($quota['exceeded']) {
            return response()->json([
                'success' => true,
                'reply' => $this->getLocalFallbackReply($user, $message, $contextData),
                'is_limit' => true,
                'tier' => 'tier0_local',
                'quota' => $quota,
                'notice' => "Batas kuota harian Asisten AI ({$quota['used']}/{$quota['limit']} pesan) tercapai. Menampilkan jawaban dari basis data sekolah.",
            ]);
        }

        // Ambil 6 giliran terakhir dari DB (tahan manipulasi riwayat klien)
        $recentHistory = AiMessage::where('user_id', $user->id)
            ->where('channel', 'chat')
            ->where('is_archived', false)
            ->orderByDesc('id')
            ->take(6)
            ->get()
            ->reverse()
            ->map(fn($m) => ['role' => $m->role, 'text' => $m->content])
            ->values()
            ->all();

        $systemPrompt = $this->buildSystemPrompt($user, $contextData);
        $tier = $this->router->classifyTier($message, $detectedIntents);

        $replyText = null;
        $providerUsed = 'Basis Data Lokal';
        $notice = null;
        $isLimit = false;

        try {
            $result = $this->router->dispatch($tier, $systemPrompt, $message, $recentHistory);

            if (($result['status'] ?? 0) === 200 && !empty($result['reply'])) {
                $replyText = $result['reply'];
                $providerUsed = $result['provider'];
                $tier = $result['tier'] ?? $tier;
            } elseif (($result['status'] ?? 0) === 429) {
                $isLimit = true;
                $tier = 'tier0_local';
                $notice = 'Batas kuota API eksternal tercapai (HTTP 429). Jawaban dialihkan ke basis data lokal.';
                $replyText = "⚠️ **Asisten AI eksternal sedang mencapai batas permintaan (rate limit).**\n\nBerikut hasil analisis langsung dari basis data sekolah:\n\n"
                    . $this->getLocalFallbackReply($user, $message, $contextData);
            } elseif (($result['error'] ?? '') === 'unconfigured') {
                $tier = 'tier0_local';
                $notice = 'API Key AI belum diatur di .env. Jawaban disajikan dari basis data lokal.';
                $replyText = $this->getLocalFallbackReply($user, $message, $contextData);
            } else {
                $tier = 'tier0_local';
                $notice = 'Layanan AI luar sedang tidak dapat dihubungi. Menampilkan data langsung dari database sekolah.';
                $replyText = $this->getLocalFallbackReply($user, $message, $contextData);
            }
        } catch (\Throwable $e) {
            Log::error('AiController Exception: ' . $e->getMessage());
            $tier = 'tier0_local';
            $notice = 'Terjadi kendala jaringan AI luar. Menampilkan respon dari basis data lokal.';
            $replyText = $this->getLocalFallbackReply($user, $message, $contextData);
        }

        // Simpan percakapan ke DB agar persisten & tercatat pada kuota harian
        AiMessage::create([
            'user_id' => $user->id,
            'channel' => 'chat',
            'role' => 'user',
            'content' => $message,
        ]);
        AiMessage::create([
            'user_id' => $user->id,
            'channel' => 'chat',
            'role' => 'model',
            'content' => $replyText,
            'provider' => $providerUsed,
            'model_tier' => $tier,
        ]);

        $updatedQuota = $this->router->getQuotaStatus($user);

        return response()->json([
            'success' => true,
            'reply' => $replyText,
            'provider' => $providerUsed,
            'tier' => $tier,
            'is_limit' => $isLimit,
            'notice' => $notice,
            'quota' => $updatedQuota,
        ]);
    }

    /**
     * OCR Sertifikat Lomba (Guru & Admin) menggunakan Gemini Multimodal.
     */
    public function scanCertificate(Request $request)
    {
        $user = auth()->user();
        if (!in_array($user->role, ['admin', 'guru'], true)) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'bukti_gambar' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $quota = $this->router->getQuotaStatus($user);
        if ($quota['exceeded']) {
            return response()->json([
                'success' => false,
                'message' => "Kuota AI harian ({$quota['used']}/{$quota['limit']}) telah tercapai. Silakan isi form secara manual.",
                'quota' => $quota,
            ], 429);
        }

        $res = $this->documents->scanCertificateImage($request->file('bukti_gambar'));
        if (!$res['success']) {
            return response()->json([
                'success' => false,
                'message' => ($res['status'] ?? 0) === 429
                    ? 'API Gemini sedang mencapai batas limit sementara. Silakan coba 1 menit lagi atau isi manual.'
                    : 'Gambar sertifikat belum dapat dibaca otomatis oleh AI. Silakan isi secara manual.',
                'quota' => $quota,
            ], 422);
        }

        $this->recordUsage($user->id, 'ocr_certificate', 'Scan gambar sertifikat', json_encode($res['data'], JSON_UNESCAPED_UNICODE), $res['provider'], $res['tier']);

        return response()->json([
            'success' => true,
            'data' => $res['data'],
            'provider' => $res['provider'],
            'quota' => $this->router->getQuotaStatus($user),
        ]);
    }

    /**
     * OCR & Verifikasi Surat Izin / Sakit (Siswa, Guru, Admin).
     */
    public function verifyAttendanceLetter(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'bukti_gambar' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $quota = $this->router->getQuotaStatus($user);
        if ($quota['exceeded']) {
            return response()->json([
                'success' => false,
                'message' => "Kuota AI harian ({$quota['used']}/{$quota['limit']}) telah tercapai. Silakan isi keterangan secara manual.",
                'quota' => $quota,
            ], 429);
        }

        $res = $this->documents->verifyAttendanceLetter($request->file('bukti_gambar'));
        if (!$res['success']) {
            return response()->json([
                'success' => false,
                'message' => ($res['status'] ?? 0) === 429
                    ? 'API Gemini sedang sibuk (rate limit). Silakan isi status dan alasan secara manual.'
                    : 'Dokumen belum terbaca otomatis. Pastikan foto surat jelas dan tidak blur, atau isi secara manual.',
                'quota' => $quota,
            ], 422);
        }

        $this->recordUsage($user->id, 'ocr_attendance', 'Verifikasi surat izin/sakit', json_encode($res['data'], JSON_UNESCAPED_UNICODE), $res['provider'], $res['tier']);

        return response()->json([
            'success' => true,
            'data' => $res['data'],
            'provider' => $res['provider'],
            'quota' => $this->router->getQuotaStatus($user),
        ]);
    }

    /**
     * Generator Catatan Wali Kelas otomatis untuk Rapor Siswa (Admin, Guru, Kepala Sekolah).
     */
    public function generateRaporNarrative(User $user)
    {
        $actor = auth()->user();
        if (!in_array($actor->role, ['admin', 'guru', 'kepala_sekolah'], true)) {
            abort(403, 'Akses ditolak.');
        }
        if ($user->role !== 'siswa') {
            abort(404, 'Siswa tidak ditemukan.');
        }

        $quota = $this->router->getQuotaStatus($actor);
        $studentData = app(SiswaReportController::class)->getStudentData($user);

        if ($quota['exceeded']) {
            return response()->json([
                'success' => false,
                'message' => "Kuota AI harian ({$quota['used']}/{$quota['limit']}) telah tercapai.",
                'quota' => $quota,
            ], 429);
        }

        $res = $this->documents->generateRaporNarrative($user, $studentData);
        if (($res['tier'] ?? '') !== 'tier0_local') {
            $this->recordUsage($actor->id, 'rapor_narrative', "Catatan rapor: {$user->name}", $res['narrative'], $res['provider'], $res['tier']);
        }

        return response()->json([
            'success' => true,
            'narrative' => $res['narrative'],
            'provider' => $res['provider'],
            'tier' => $res['tier'],
            'quota' => $this->router->getQuotaStatus($actor),
        ]);
    }

    /**
     * Generator Surat Panggilan Orang Tua / Pengumuman Resmi (Admin, Guru, Kepala Sekolah).
     */
    public function generateSchoolLetter(Request $request)
    {
        $actor = auth()->user();
        if (!in_array($actor->role, ['admin', 'guru', 'kepala_sekolah'], true)) {
            abort(403, 'Akses ditolak.');
        }

        $data = $request->validate([
            'type' => 'required|in:panggilan_ortu,pengumuman',
            'student_id' => ['required_if:type,panggilan_ortu', 'nullable', Rule::exists('users', 'id')->where('role', 'siswa')],
            'tanggal_pertemuan' => 'nullable|string|max:100',
            'topik' => 'nullable|string|max:300',
        ]);

        $quota = $this->router->getQuotaStatus($actor);
        if ($quota['exceeded']) {
            return response()->json([
                'success' => false,
                'message' => "Kuota AI harian ({$quota['used']}/{$quota['limit']}) telah tercapai.",
                'quota' => $quota,
            ], 429);
        }

        $res = $this->documents->generateSchoolLetter($data['type'], $data);
        if (($res['tier'] ?? '') !== 'tier0_local') {
            $this->recordUsage($actor->id, 'school_letter', "Draft {$data['type']}", $res['letter'], $res['provider'], $res['tier']);
        }

        return response()->json([
            'success' => true,
            'letter' => $res['letter'],
            'provider' => $res['provider'],
            'tier' => $res['tier'],
            'quota' => $this->router->getQuotaStatus($actor),
        ]);
    }

    /**
     * Rekomendasi Karir & BKK Personal (Siswa untuk diri sendiri; Staf untuk siswa mana pun).
     */
    public function recommendBkk(Request $request, ?User $user = null)
    {
        $actor = auth()->user();
        if ($user) {
            if ($user->role !== 'siswa') {
                abort(404, 'Siswa tidak ditemukan.');
            }
            if ($user->id !== $actor->id && !in_array($actor->role, ['admin', 'guru', 'kepala_sekolah'], true)) {
                abort(403, 'Akses ditolak.');
            }
            $target = $user;
        } else {
            if ($actor->role !== 'siswa') {
                return response()->json(['success' => false, 'message' => 'Parameter siswa diperlukan.'], 422);
            }
            $target = $actor;
        }

        $quota = $this->router->getQuotaStatus($actor);
        if ($quota['exceeded']) {
            return response()->json([
                'success' => false,
                'message' => "Kuota AI harian ({$quota['used']}/{$quota['limit']}) telah tercapai.",
                'quota' => $quota,
            ], 429);
        }

        $res = $this->careerTutor->generatePersonalBkkRecommendation($target);
        if (!($res['cached'] ?? false) && ($res['tier'] ?? '') !== 'tier0_local') {
            $this->recordUsage($actor->id, 'bkk_advisor', "Rekomendasi BKK: {$target->name}", $res['advice'], $res['provider'], $res['tier']);
        }

        return response()->json([
            'success' => true,
            'advice' => $res['advice'],
            'profile' => $res['profile'],
            'provider' => $res['provider'],
            'tier' => $res['tier'],
            'quota' => $this->router->getQuotaStatus($actor),
        ]);
    }

    /**
     * Generator Materi & Latihan Soal UKK Adaptif (Siswa & Staf).
     */
    public function generateUkkQuiz(Request $request)
    {
        $actor = auth()->user();
        $data = $request->validate([
            'subject' => 'nullable|string|max:120',
        ]);

        $quota = $this->router->getQuotaStatus($actor);
        if ($quota['exceeded']) {
            return response()->json([
                'success' => false,
                'message' => "Kuota AI harian ({$quota['used']}/{$quota['limit']}) telah tercapai.",
                'quota' => $quota,
            ], 429);
        }

        $res = $this->careerTutor->generateUkkPracticeQuiz($actor, $data['subject'] ?? null);
        if (($res['tier'] ?? '') !== 'tier0_local') {
            $subj = $res['quiz']['subject_name'] ?? 'UKK';
            $this->recordUsage($actor->id, 'ukk_tutor', "Latihan UKK: {$subj}", json_encode($res['quiz'], JSON_UNESCAPED_UNICODE), $res['provider'], $res['tier']);
        }

        return response()->json([
            'success' => true,
            'quiz' => $res['quiz'],
            'provider' => $res['provider'],
            'tier' => $res['tier'],
            'quota' => $this->router->getQuotaStatus($actor),
        ]);
    }

    private function recordUsage(int $userId, string $channel, string $promptLabel, string $responseSummary, ?string $provider, ?string $tier): void
    {
        AiMessage::create([
            'user_id' => $userId,
            'channel' => $channel,
            'role' => 'user',
            'content' => $promptLabel,
            'is_archived' => true,
        ]);
        AiMessage::create([
            'user_id' => $userId,
            'channel' => $channel,
            'role' => 'model',
            'content' => $responseSummary,
            'provider' => $provider,
            'model_tier' => $tier,
            'is_archived' => true,
        ]);
    }

    /**
     * Get suggestions pills for quick launcher based on role.
     */
    public function suggestions()
    {
        $role = auth()->user()->role;

        if ($role === 'siswa') {
            $suggestions = [
                'Berapa ranking SMART saya dan rincian skornya?',
                'Simulasi What-If: jika nilai naik 5 dan kehadiran 98%',
                'Rekomendasi karir BKK & mapel terkuat saya',
                'Materi belajar & persiapan UKK mapel terlemah saya',
            ];
        } elseif ($role === 'guru') {
            $suggestions = [
                'Jadwal mengajar saya hari ini',
                '5 siswa dengan catatan alpa terbanyak',
                'Siswa yang butuh pembinaan nilai di bawah KKM',
                'Panduan bobot kriteria SPK SMART',
            ];
        } elseif ($role === 'kepala_sekolah') {
            $suggestions = [
                'Ringkasan Early Warning & siswa butuh perhatian hari ini',
                'Bandingkan performa jurusan AKL vs TMI',
                '5 siswa dengan catatan alpa terbanyak',
                'Top 5 siswa peringkat teratas SMART',
            ];
        } else {
            $suggestions = [
                'Ringkasan Early Warning sistem hari ini',
                'Bandingkan performa jurusan AKL vs TMI',
                '5 siswa dengan catatan alpa terbanyak',
                'Top 5 Juara Umum SPK SMART',
            ];
        }

        return response()->json([
            'success' => true,
            'role' => $role,
            'suggestions' => $suggestions,
        ]);
    }

    /**
     * Deteksi intent query analitik / simulasi dari teks user.
     */
    private function detectAnalyticsIntents(User $user, string $query): array
    {
        $q = strtolower($query);
        $intents = [];

        if (str_contains($q, 'simulasi') || str_contains($q, 'what-if') || str_contains($q, 'what if') || str_contains($q, 'seandainya') || str_contains($q, 'kalau nilai') || str_contains($q, 'jika nilai')) {
            $intents[] = 'what_if';
        }

        if (str_contains($q, 'bkk') || str_contains($q, 'karir') || str_contains($q, 'karier') || str_contains($q, 'kerja') || str_contains($q, 'kuliah') || str_contains($q, 'magang') || str_contains($q, 'dudi')) {
            $intents[] = 'bkk_career';
        }

        if (str_contains($q, 'ukk') || str_contains($q, 'latihan soal') || str_contains($q, 'mapel terlemah') || str_contains($q, 'persiapan ujian') || str_contains($q, 'materi belajar')) {
            $intents[] = 'ukk_tutor';
        }

        if (in_array($user->role, ['admin', 'guru', 'kepala_sekolah'], true)) {
            if ((str_contains($q, 'alpa') || str_contains($q, 'alfa') || str_contains($q, 'bolos') || str_contains($q, 'absen')) && (str_contains($q, 'terbanyak') || str_contains($q, 'sering') || str_contains($q, 'siapa') || str_contains($q, 'daftar') || str_contains($q, 'top'))) {
                $intents[] = 'top_absent';
            }

            if (str_contains($q, 'remedial') || str_contains($q, 'kkm') || str_contains($q, 'di bawah 75') || str_contains($q, 'dibawah 75') || str_contains($q, 'nilai rendah')) {
                $intents[] = 'remedial_students';
            }
        }

        if (in_array($user->role, ['admin', 'kepala_sekolah'], true)) {
            if ((str_contains($q, 'bandingkan') || str_contains($q, 'perbandingan') || str_contains($q, 'vs') || str_contains($q, 'performa')) && (str_contains($q, 'akl') || str_contains($q, 'tmi') || str_contains($q, 'jurusan'))) {
                $intents[] = 'compare_majors';
            }

            if (str_contains($q, 'early warning') || str_contains($q, 'peringatan') || str_contains($q, 'butuh perhatian') || str_contains($q, 'masalah hari ini')) {
                $intents[] = 'early_warning';
            }
        }

        return $intents;
    }

    /**
     * Ekstrak parameter simulasi What-If sederhana dari prompt bahasa Indonesia.
     */
    private function parseWhatIfParameters(string $query): array
    {
        $q = strtolower($query);
        $params = [];

        if (preg_match('/nilai\s*(?:rata[- ]?rata\s*)?(?:naik|tambah|\+)\s*(\d+(?:\.\d+)?)/i', $q, $m)) {
            $params['delta_nilai'] = (float) $m[1];
        } elseif (preg_match('/nilai\s*(?:rata[- ]?rata\s*)?(?:jadi|menjadi|=|ke)\s*(\d+(?:\.\d+)?)/i', $q, $m)) {
            $params['target_nilai'] = (float) $m[1];
        }

        if (preg_match('/kehadiran\s*(?:naik|tambah|\+)\s*(\d+(?:\.\d+)?)\s*%?/i', $q, $m)) {
            $params['delta_kehadiran'] = (float) $m[1];
        } elseif (preg_match('/kehadiran\s*(?:jadi|menjadi|=|ke)?\s*(\d+(?:\.\d+)?)\s*%/i', $q, $m)) {
            $params['target_kehadiran'] = (float) $m[1];
        }

        if (preg_match('/prestasi\s*(?:poin\s*)?(?:naik|tambah|\+)\s*(\d+)/i', $q, $m)) {
            $params['delta_prestasi'] = (int) $m[1];
        } elseif (preg_match('/prestasi\s*(?:poin\s*)?(?:jadi|menjadi|=|ke)?\s*(\d+)/i', $q, $m)) {
            $params['target_prestasi'] = (int) $m[1];
        } elseif (str_contains($q, 'juara')) {
            $tingkat = Certificate::normalizeTingkatLomba($q);
            $peringkat = Certificate::normalizePeringkatJuara($q);
            $params['target_prestasi'] = Certificate::hitungPoin($tingkat, $peringkat);
        }

        if (preg_match('/ekskul\s*(?:jadi|menjadi|=|ke)?\s*(\d+)/i', $q, $m)) {
            $params['target_ekskul'] = (int) $m[1];
        }

        return $params;
    }

    /**
     * Context Pruning & Dynamic Entity Resolution + Whitelisted Analytics.
     */
    private function buildContext(User $user, string $query = '', array $detectedIntents = []): array
    {
        $data = [
            'sekolah' => 'SMK DARUL AMAL',
            'hari_ini' => ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][date('w')] . ', ' . date('d/m/Y'),
            'user' => [
                'nama' => $user->name,
                'role' => $user->role,
            ],
        ];

        $criteria = Criterion::all(['name', 'weight']);
        if ($criteria->isNotEmpty()) {
            $totalWeight = (float) $criteria->sum('weight');
            $data['kriteria_spk_smart'] = $criteria->map(function ($c) use ($totalWeight) {
                $pct = $totalWeight > 0 ? round(($c->weight / $totalWeight) * 100, 1) : $c->weight;
                return "{$c->name} ({$pct}%)";
            })->values()->all();
        }

        if ($user->role === 'siswa') {
            $user->loadMissing(['kelas.jurusan']);

            $data['siswa'] = [
                'nis' => $user->id_siswa ?? '-',
                'kelas' => $user->kelas->nama_kelas ?? '-',
                'jurusan' => $user->kelas->jurusan->nama_jurusan ?? '-',
            ];

            $attStats = Attendance::where('user_id', $user->id)
                ->selectRaw("count(*) as total, sum(status in ('hadir', 'terlambat')) as hadir, sum(status in ('alfa','alpha','alpa')) as alpa")
                ->first();

            $totalAtt = (int) ($attStats->total ?? 0);
            $hadirCount = (int) ($attStats->hadir ?? 0);
            $pctKehadiran = $totalAtt > 0 ? round(($hadirCount / $totalAtt) * 100, 1) : 100.0;
            $alpaCount = (int) ($attStats->alpa ?? 0);

            $rawScore = SmartRawScore::where('nis', $user->id_siswa)->first();
            if ($rawScore && $rawScore->persentase_kehadiran > 0) {
                $pctKehadiran = (float) $rawScore->persentase_kehadiran;
            }

            $data['kehadiran'] = [
                'persentase' => "{$pctKehadiran}%",
                'catatan_alpa' => $alpaCount . ' hari',
                'status_disiplin' => $alpaCount >= 5 ? 'Peringatan SP' : ($alpaCount >= 3 ? 'Perlu Perhatian' : 'Tertib'),
            ];

            $finalScores = SubjectScore::latestFinalPerSubjectForUser($user->id);
            $avgScore = $finalScores->isNotEmpty() ? $finalScores->avg('score') : null;
            $data['akademik'] = [
                'rata_rata_nilai' => $avgScore !== null ? round((float) $avgScore, 1) : ($rawScore ? (float) $rawScore->rata_rata_nilai : 0),
            ];

            if ($rawScore) {
                $poinPrestasi = (int) $rawScore->poin_prestasi;
            } else {
                $certs = Certificate::where('siswa_id', $user->id)->get();
                if ($certs->isNotEmpty()) {
                    $calcMethod = Setting::where('key', 'prestasi_calc_method')->value('value') ?? 'highest';
                    $weights = $certs->map(fn($c) => (int) Certificate::getPrestasiScoreWeight($c));
                    $poinPrestasi = ($calcMethod === 'sum') ? (int) min(100, $weights->sum()) : (int) $weights->max();
                } else {
                    $poinPrestasi = 0;
                }
            }
            $data['prestasi'] = ['poin_prestasi' => $poinPrestasi];

            $smart = RankingResult::where('user_id', $user->id)->first();
            $data['spk_smart'] = [
                'skor_akhir' => $smart ? $smart->final_score : ($rawScore ? 'Tersinkronisasi' : 'Belum Dihitung'),
                'rank_kelas' => $smart ? $smart->rank_kelas : '-',
                'rank_tingkat' => $smart ? $smart->rank_tingkat : '-',
                'rank_juara_umum_kls_12' => ($smart && $smart->rank_juara_umum) ? $smart->rank_juara_umum : null,
                'rekomendasi_karir' => ($smart && $smart->rekomendasi_karir) ? $smart->rekomendasi_karir : null,
            ];

            if (in_array('what_if', $detectedIntents, true)) {
                $data['simulasi_what_if_smart'] = $this->analytics->simulateSmartWhatIf($user, $this->parseWhatIfParameters($query));
            }
            if (in_array('bkk_career', $detectedIntents, true) || in_array('ukk_tutor', $detectedIntents, true)) {
                $data['profil_kejuruan_siswa'] = $this->careerTutor->getStudentAcademicProfile($user);
            }
        } elseif ($user->role === 'guru') {
            $data['guru'] = [
                'nip' => $user->id_guru ?? '-',
                'mapel' => $user->subject->nama_mapel ?? 'Semua Mapel',
            ];

            $hariIni = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][date('w')];
            $todayTeaching = JadwalAkademis::where('guru_id', $user->id)
                ->where('hari', $hariIni)
                ->with(['subject:id,nama_mapel', 'kelas:id,nama_kelas'])
                ->take(5)
                ->get();

            $data['jadwal_hari_ini'] = $todayTeaching->map(function ($j) {
                return "{$j->start_time}-{$j->end_time} {$j->kelas->nama_kelas} ({$j->subject->nama_mapel})";
            })->implode('; ') ?: 'Tidak ada jam mengajar hari ini.';

            $data['kunci_nilai'] = Setting::where('key', 'grades_locked')->value('value') === 'true' ? 'Terkunci' : 'Terbuka';
        } elseif ($user->role === 'kepala_sekolah') {
            $today = date('Y-m-d');
            $hadirCount = Attendance::where('date', $today)->whereIn('status', ['hadir', 'terlambat'])->count();

            $data['statistik'] = [
                'total_siswa' => User::where('role', 'siswa')->count(),
                'total_guru' => User::where('role', 'guru')->count(),
                'siswa_hadir_hari_ini' => $hadirCount,
            ];

            $top5 = RankingResult::with(['user:id,name,kelas_id', 'user.kelas:id,nama_kelas'])
                ->whereNotNull('rank_juara_umum')
                ->orderBy('rank_juara_umum', 'asc')
                ->take(5)
                ->get();

            if ($top5->isEmpty()) {
                $top5 = RankingResult::with(['user:id,name,kelas_id', 'user.kelas:id,nama_kelas'])
                    ->orderBy('rank', 'asc')
                    ->take(5)
                    ->get();
            }

            $data['top_5_siswa'] = $top5->map(function ($r) {
                $kelas = $r->kelas ?: (($r->user && $r->user->kelas) ? $r->user->kelas->nama_kelas : '-');
                $nama = $r->user ? $r->user->name : 'Siswa';
                $rankNum = $r->rank_juara_umum ?? $r->rank;
                return "#{$rankNum}: {$nama} ({$kelas}, Skor: {$r->final_score})";
            })->implode('; ');
        } else {
            $data['statistik'] = [
                'total_siswa' => User::where('role', 'siswa')->count(),
                'total_guru' => User::where('role', 'guru')->count(),
                'total_kelas' => Kelas::count(),
            ];

            $top5 = RankingResult::with(['user:id,name,kelas_id', 'user.kelas:id,nama_kelas'])
                ->whereNotNull('rank_juara_umum')
                ->orderBy('rank_juara_umum', 'asc')
                ->take(5)
                ->get();

            if ($top5->isNotEmpty()) {
                $data['top_5_juara_umum'] = $top5->map(function ($r) {
                    $kelas = $r->kelas ?: (($r->user && $r->user->kelas) ? $r->user->kelas->nama_kelas : '-');
                    $nama = $r->user ? $r->user->name : 'Siswa';
                    return "Juara Umum #{$r->rank_juara_umum}: {$nama} ({$kelas}, Skor: {$r->final_score})";
                })->values()->all();
            }
        }

        // Jalankan whitelisted analytics tools yang diminta oleh prompt
        if (in_array('top_absent', $detectedIntents, true)) {
            $data['analitik_alpa_terbanyak'] = $this->analytics->getTopAbsentStudents();
        }
        if (in_array('remedial_students', $detectedIntents, true)) {
            $data['analitik_siswa_remedial'] = $this->analytics->getRemedialStudents();
        }
        if (in_array('compare_majors', $detectedIntents, true)) {
            $data['perbandingan_jurusan_akl_tmi'] = $this->analytics->compareMajorsPerformance();
        }
        if (in_array('early_warning', $detectedIntents, true)) {
            $data['early_warning_hari_ini'] = $this->analytics->getEarlyWarningSummary();
        }

        // Pencarian entitas dinamis sesuai role
        if (!empty($query)) {
            $entities = $this->searchRelevantEntities($query, $user);
            if (!empty($entities)) {
                $data['hasil_pencarian_database'] = $entities;

                // Jika staf meminta simulasi What-If untuk siswa spesifik yang ditemukan
                if (in_array('what_if', $detectedIntents, true) && $user->role !== 'siswa' && !empty($entities['siswa'][0]['id'])) {
                    $targetStudent = User::with('kelas')->find($entities['siswa'][0]['id']);
                    if ($targetStudent) {
                        $data['simulasi_what_if_smart'] = [
                            'siswa' => $targetStudent->name,
                            'hasil' => $this->analytics->simulateSmartWhatIf($targetStudent, $this->parseWhatIfParameters($query)),
                        ];
                    }
                }
            }
        }

        return $data;
    }

    /**
     * Search relevant entities from database based on user's query keywords & RBAC.
     */
    private function searchRelevantEntities(string $query, User $currentUser): array
    {
        $entities = [];
        $clean = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', strtolower($query));
        $words = array_values(array_filter(explode(' ', $clean), function ($w) {
            $stopWords = [
                'data', 'spesifik', 'mengenai', 'siswa', 'siswi', 'murid', 'guru', 'kelas', 'jurusan',
                'atas', 'nama', 'halo', 'asisten', 'ai', 'darul', 'amal', 'tolong', 'mohon', 'bisa',
                'siapa', 'cari', 'carikan', 'lihat', 'cek', 'tentang', 'apakah', 'berapa', 'nilai',
                'ranking', 'peringkat', 'smart', 'dan', 'di', 'ke', 'dari', 'yang', 'ini', 'itu',
                'pada', 'untuk', 'skor', 'akhir', 'adalah', 'ada', 'mau', 'tanya', 'simulasi',
                'what', 'kalau', 'jika', 'naik', 'bandingkan', 'performa', 'alpa', 'terbanyak', 'remedial',
            ];
            return strlen($w) >= 3 && !in_array($w, $stopWords);
        }));

        if (empty($words)) {
            return $entities;
        }

        if (in_array($currentUser->role, ['admin', 'guru', 'kepala_sekolah'], true)) {
            $matchedStudents = User::where('role', 'siswa')
                ->where(function ($q) use ($words) {
                    foreach ($words as $w) {
                        $q->where('name', 'like', "%{$w}%");
                    }
                })
                ->with(['kelas.jurusan'])
                ->take(3)
                ->get();

            if ($matchedStudents->isEmpty()) {
                $matchedStudents = User::where('role', 'siswa')
                    ->where(function ($q) use ($words) {
                        foreach ($words as $w) {
                            $q->orWhere('name', 'like', "%{$w}%")
                              ->orWhere('id_siswa', 'like', "%{$w}%");
                        }
                    })
                    ->with(['kelas.jurusan'])
                    ->take(3)
                    ->get();
            }

            if ($matchedStudents->isNotEmpty()) {
                $entities['siswa'] = $matchedStudents->map(function ($s) {
                    $rr = RankingResult::where('user_id', $s->id)->first();
                    $raw = SmartRawScore::where('nis', $s->id_siswa)->first();
                    $attStats = Attendance::where('user_id', $s->id)
                        ->selectRaw("count(*) as total, sum(status in ('hadir', 'terlambat')) as hadir, sum(status in ('alfa','alpha','alpa')) as alpa")
                        ->first();
                    $tot = (int) ($attStats->total ?? 0);
                    $hadir = (int) ($attStats->hadir ?? 0);
                    $pct = $tot > 0 ? round(($hadir / $tot) * 100, 1) . '%' : ($raw ? $raw->persentase_kehadiran . '%' : '100%');

                    return [
                        'id' => $s->id,
                        'nama' => $s->name,
                        'nis' => $s->id_siswa ?? '-',
                        'kelas' => $s->kelas->nama_kelas ?? '-',
                        'jurusan' => $s->kelas->jurusan->nama_jurusan ?? '-',
                        'rata_rata_nilai' => $raw ? (float) $raw->rata_rata_nilai : '-',
                        'kehadiran' => $pct,
                        'catatan_alpa' => (int) ($attStats->alpa ?? 0) . ' hari',
                        'poin_prestasi' => $raw ? (int) $raw->poin_prestasi : 0,
                        'peringkat_spk_smart' => [
                            'skor_akhir' => $rr ? (float) $rr->final_score : ($raw ? 'Tersinkronisasi' : '-'),
                            'rank_juara_umum' => $rr && $rr->rank_juara_umum ? (int) $rr->rank_juara_umum : '-',
                            'rank_kelas' => $rr && $rr->rank_kelas ? (int) $rr->rank_kelas : '-',
                            'rank_tingkat' => $rr && $rr->rank_tingkat ? (int) $rr->rank_tingkat : '-',
                        ],
                    ];
                })->toArray();
            }
        }

        if ($currentUser->role === 'admin' || $currentUser->role === 'kepala_sekolah') {
            $teacherQuery = User::where('role', 'guru');
            $teacherQuery->where(function ($q) use ($words) {
                foreach ($words as $w) {
                    $q->orWhere('name', 'like', "%{$w}%")
                      ->orWhere('id_guru', 'like', "%{$w}%");
                }
            });
            $matchedTeachers = $teacherQuery->with('subject')->take(2)->get();
            if ($matchedTeachers->isNotEmpty()) {
                $entities['guru'] = $matchedTeachers->map(function ($g) {
                    return [
                        'nama' => $g->name,
                        'nip' => $g->id_guru ?? '-',
                        'mapel' => $g->subject->nama_mapel ?? 'Semua Mapel',
                    ];
                })->toArray();
            }

            $classQuery = Kelas::query();
            $classQuery->where(function ($q) use ($words) {
                foreach ($words as $w) {
                    $q->orWhere('nama_kelas', 'like', "%{$w}%");
                }
            });
            $matchedClasses = $classQuery->with(['jurusan'])->take(2)->get();
            if ($matchedClasses->isNotEmpty()) {
                $entities['kelas'] = $matchedClasses->map(function ($k) {
                    return [
                        'nama_kelas' => $k->nama_kelas,
                        'jurusan' => $k->jurusan->nama_jurusan ?? '-',
                        'jumlah_siswa' => User::where('kelas_id', $k->id)->where('role', 'siswa')->count(),
                    ];
                })->toArray();
            }
        }

        return $entities;
    }

    /**
     * Compact, token-efficient system prompt.
     */
    private function buildSystemPrompt(User $user, array $context): string
    {
        $roleName = match ($user->role) {
            'siswa' => 'Siswa',
            'guru' => 'Guru Pengajar',
            'kepala_sekolah' => 'Kepala Sekolah',
            default => 'Administrator',
        };

        $contextJson = json_encode($context, JSON_UNESCAPED_UNICODE);

        return <<<PROMPT
Anda adalah "Asisten AI Darul Amal", asisten virtual resmi SMK DARUL AMAL.
Lawan bicara: {$user->name} ({$roleName}).

DATA RESMI & HASIL ANALITIK TERKINI (DARI BASIS DATA SEKOLAH):
{$contextJson}

ATURAN WAJIB:
1. Jawab ringkas, terstruktur (bullet points, tebalkan nama & angka penting).
2. Jika ada 'simulasi_what_if_smart', jelaskan perbandingan angka saat ini vs hasil simulasi beserta proyeksi peringkatnya secara presisi tanpa mengubah angka.
3. Jika ada 'analitik_alpa_terbanyak', 'analitik_siswa_remedial', 'perbandingan_jurusan_akl_tmi', atau 'early_warning_hari_ini', rangkum temuan angka nyata tersebut dan beri saran tindak lanjut yang konkret.
4. Jika ada 'hasil_pencarian_database', tampilkan datanya secara akurat.
5. Jangan pernah mengarang angka atau menyebut data di luar JSON di atas.
PROMPT;
    }

    /**
     * Coba jawab pertanyaan langsung dari database sekolah tanpa memanggil API eksternal (0 token).
     * Mengembalikan null jika pertanyaan berada di luar cakupan query database.
     */
    private function tryLocalDatabaseReply(User $user, string $query, array $context): ?string
    {
        $q = strtolower($query);

        if (!empty($context['simulasi_what_if_smart'])) {
            $simData = $context['simulasi_what_if_smart']['hasil'] ?? $context['simulasi_what_if_smart'];
            $cur = $simData['saat_ini'] ?? [];
            $sim = $simData['simulasi'] ?? [];
            $deltaStr = ($sim['selisih_skor'] ?? 0) >= 0 ? "+{$sim['selisih_skor']}" : (string) ($sim['selisih_skor'] ?? 0);
            $rankJU = !empty($sim['proyeksi_rank_juara_umum'])
                ? "\n* **Proyeksi Juara Umum Kls XII:** #{$cur['rank_juara_umum']} → **#{$sim['proyeksi_rank_juara_umum']}**"
                : '';

            return "### Simulasi What-If SPK SMART\n\n"
                . "* **Nilai Akademik:** {$cur['rata_rata_nilai']} → **{$sim['rata_rata_nilai']}**\n"
                . "* **Kehadiran:** {$cur['kehadiran_pct']}% → **{$sim['kehadiran_pct']}%**\n"
                . "* **Poin Prestasi:** {$cur['poin_prestasi']} → **{$sim['poin_prestasi']}**\n"
                . "* **Jumlah Ekskul:** {$cur['jumlah_ekskul']} → **{$sim['jumlah_ekskul']}**\n\n"
                . "📊 **Proyeksi Skor SMART:** **{$cur['skor_smart']}** → **{$sim['proyeksi_skor_smart']}** (`{$deltaStr} poin`)\n"
                . "* **Proyeksi Peringkat Kelas:** #{$cur['rank_kelas']} → **#{$sim['proyeksi_rank_kelas']}**\n"
                . "* **Proyeksi Peringkat Angkatan:** #{$cur['rank_tingkat']} → **#{$sim['proyeksi_rank_tingkat']}**"
                . $rankJU;
        }

        if (!empty($context['early_warning_hari_ini'])) {
            $ew = $context['early_warning_hari_ini'];
            $reply = "### Ringkasan Early Warning Sekolah ({$ew['tanggal']})\n\n";
            $reply .= "* **Siswa Alpa Tinggi (>= 3x):** **{$ew['high_alpa_count']} siswa**\n";
            $reply .= "* **Siswa Rawan Akademik (>= 3 mapel < 75):** **{$ew['remedial_risk_count']} siswa**\n";
            $reply .= "* **Pengajuan Izin/Sakit Menunggu Validasi:** **{$ew['pending_attendance_approvals']} pengajuan**\n";
            if (!empty($ew['top_high_alpa'])) {
                $reply .= "\n**Prioritas Pembinaan Kedisiplinan:**\n";
                foreach (array_slice($ew['top_high_alpa'], 0, 3) as $s) {
                    $reply .= "* **{$s['nama']}** ({$s['kelas']}) — **{$s['total_alpa']}x alpa**\n";
                }
            }
            return trim($reply);
        }

        if (!empty($context['perbandingan_jurusan_akl_tmi'])) {
            $cmp = $context['perbandingan_jurusan_akl_tmi'];
            $akl = $cmp['AKL'] ?? [];
            $tmi = $cmp['TMI'] ?? [];
            return "### Perbandingan Performa Jurusan AKL vs TMI\n\n"
                . "* **AKL ({$akl['jumlah_siswa']} siswa):** Rata Nilai **{$akl['rata_rata_nilai']}**, Kehadiran **{$akl['rata_kehadiran_pct']}%**, Rata Skor SMART **{$akl['rata_skor_smart']}**, Top 20 Kls XII: **{$akl['top_20_calon_lulusan']} siswa**\n"
                . "* **TMI ({$tmi['jumlah_siswa']} siswa):** Rata Nilai **{$tmi['rata_rata_nilai']}**, Kehadiran **{$tmi['rata_kehadiran_pct']}%**, Rata Skor SMART **{$tmi['rata_skor_smart']}**, Top 20 Kls XII: **{$tmi['top_20_calon_lulusan']} siswa**";
        }

        if (!empty($context['analitik_alpa_terbanyak'])) {
            $reply = "### 5 Siswa dengan Catatan Alpa Terbanyak\n\n";
            foreach ($context['analitik_alpa_terbanyak'] as $i => $s) {
                $no = $i + 1;
                $reply .= "* {$no}. **{$s['nama']}** (`{$s['nis']}` · {$s['kelas']}) — **{$s['total_alpa']} hari alpa**\n";
            }
            return trim($reply);
        }

        if (!empty($context['analitik_siswa_remedial'])) {
            $reply = "### Siswa dengan Mapel Di Bawah KKM (< 75) Terbanyak\n\n";
            foreach ($context['analitik_siswa_remedial'] as $i => $s) {
                $no = $i + 1;
                $reply .= "* {$no}. **{$s['nama']}** ({$s['kelas']}) — **{$s['jumlah_mapel_dibawah_kkm']} mapel** (rata-rata remedial: **{$s['rata_nilai_remedial']}**)\n";
            }
            return trim($reply);
        }

        if (!empty($context['hasil_pencarian_database']['siswa'])) {
            $siswaList = $context['hasil_pencarian_database']['siswa'];
            $reply = "Ditemukan data siswa di sistem SMK Darul Amal:\n\n";
            foreach ($siswaList as $s) {
                $smart = $s['peringkat_spk_smart'] ?? [];
                $juara = $smart['rank_juara_umum'] !== '-' ? "Juara Umum ke-**{$smart['rank_juara_umum']}**" : "Peringkat Kelas ke-**{$smart['rank_kelas']}**";
                $reply .= "### {$s['nama']} (NIS: `{$s['nis']}`)\n";
                $reply .= "* **Kelas & Jurusan:** {$s['kelas']} ({$s['jurusan']})\n";
                $reply .= "* **Rata-rata Nilai:** **{$s['rata_rata_nilai']}**\n";
                $reply .= "* **Kehadiran:** **{$s['kehadiran']}** (Alpa: {$s['catatan_alpa']})\n";
                $reply .= "* **Poin Prestasi:** **{$s['poin_prestasi']} poin**\n";
                $reply .= "* **Hasil SPK SMART:** Skor **{$smart['skor_akhir']}** ({$juara})\n\n";
            }
            return trim($reply);
        }

        if (str_contains($q, 'kriteria') || str_contains($q, 'bobot') || str_contains($q, 'rumus')) {
            $crit = $context['kriteria_spk_smart'] ?? [];
            $critText = !empty($crit) ? implode("\n* ", $crit) : "Nilai Akademik (40%)\n* Kehadiran (25%)\n* Prestasi (25%)\n* Ekstrakurikuler (10%)";
            return "### Bobot Kriteria SPK SMART SMK Darul Amal\n\nKriteria penilaian yang aktif saat ini:\n* {$critText}\n\n*Catatan:* Metode SMART menormalisasi seluruh kriteria ke dalam skala 0–100% untuk menentukan peringkat siswa.";
        }

        if (str_contains($q, 'juara') || str_contains($q, 'top 5') || str_contains($q, 'terbaik') || str_contains($q, 'peringkat teratas')) {
            $top = $context['top_5_juara_umum'] ?? [];
            if (!empty($top)) {
                return "### Top Juara Umum SPK SMART SMK Darul Amal\n\n* " . implode("\n* ", $top);
            }
        }

        if ($user->role === 'siswa') {
            if (str_contains($q, 'ranking') || str_contains($q, 'smart') || str_contains($q, 'peringkat') || str_contains($q, 'skor')) {
                $smart = $context['spk_smart'] ?? [];
                $rankKelas = $smart['rank_kelas'] ?? '-';
                $rankTingkat = $smart['rank_tingkat'] ?? '-';
                $score = $smart['skor_akhir'] ?? '-';
                $juara12 = $smart['rank_juara_umum_kls_12'] ?? null;
                $karir = $smart['rekomendasi_karir'] ?? null;
                $critList = !empty($context['kriteria_spk_smart']) ? implode(', ', $context['kriteria_spk_smart']) : 'Nilai Akademik (40%), Kehadiran (25%), Prestasi (25%), Ekstrakurikuler (10%)';

                $juaraText = $juara12 ? "\n- 👑 **Juara Umum Kelas XII:** Peringkat ke-**{$juara12}** (Calon Lulusan)\n- 💼 **Rekomendasi Karir BKK:** {$karir}" : '';

                return "Halo **{$user->name}**! 👋\n\nHasil evaluasi **SPK Metode SMART** Anda:\n- 📊 **Skor Akhir SMART:** **{$score}** poin\n- 🏫 **Peringkat di Kelas:** Ke-**{$rankKelas}**\n- 🎓 **Peringkat Se-Angkatan:** Ke-**{$rankTingkat}**{$juaraText}\n\n💡 **Bobot Kriteria Aktif:** {$critList}\n\nAnda juga bisa ketik: *\"Simulasi What-If: jika nilai naik 5 dan kehadiran 98%\"* untuk memproyeksikan kenaikan peringkat Anda.";
            }

            if (str_contains($q, 'absen') || str_contains($q, 'kehadiran') || str_contains($q, 'alpa') || str_contains($q, 'izin') || str_contains($q, 'sakit')) {
                $att = $context['kehadiran'] ?? [];
                return "Halo **{$user->name}**! 📅\n\nRekapitulasi kehadiran Anda:\n- 📈 **Persentase Kehadiran:** **{$att['persentase']}**\n- ❌ **Catatan Alpa:** {$att['catatan_alpa']}\n- 🛡️ **Status Disiplin:** **{$att['status_disiplin']}**";
            }

            if (str_contains($q, 'sertifikat') || str_contains($q, 'prestasi') || str_contains($q, 'lomba')) {
                $poin = $context['prestasi']['poin_prestasi'] ?? 0;
                return "Halo **{$user->name}**! 🏅\n\n- **Total Poin Prestasi Anda:** **{$poin} poin**\n\n📌 **Rubrik Poin Sertifikat:**\n* Nasional/Internasional: Juara 1 (100), Juara 2 (90), Juara 3 (80), Peserta (50)\n* Provinsi/Kota: Juara 1 (75), Juara 2 (65), Juara 3 (55), Peserta (35)\n* Sekolah/Kecamatan: Juara 1 (50), Juara 2 (40), Juara 3 (30), Peserta (20)";
            }

            if (str_contains($q, 'nilai') || str_contains($q, 'akademik') || str_contains($q, 'rapor')) {
                $rata = $context['akademik']['rata_rata_nilai'] ?? 0;
                return "Halo **{$user->name}**! 📚\n\n- **Rata-rata Nilai Akademik:** **{$rata}** (Skala 0-100)\n\nUntuk melihat rincian per mata pelajaran, buka menu **Rapor Akademik**.";
            }
        } elseif ($user->role === 'guru') {
            if (str_contains($q, 'jadwal') || str_contains($q, 'kunci nilai')) {
                $jadwal = $context['jadwal_hari_ini'] ?? 'Tidak ada jam mengajar hari ini.';
                return "Halo Bapak/Ibu **{$user->name}**! 👨‍🏫\n\n**Jadwal Mengajar Hari Ini:**\n{$jadwal}\n- Status Kunci Nilai: **{$context['kunci_nilai']}**";
            }
        } elseif ($user->role === 'kepala_sekolah') {
            if (str_contains($q, 'statistik') || str_contains($q, 'ringkasan') || str_contains($q, 'hadir hari ini') || str_contains($q, 'total siswa')) {
                $stat = $context['statistik'] ?? [];
                $top5 = $context['top_5_siswa'] ?? '-';
                return "Selamat datang Bapak/Ibu Kepala Sekolah. 🏛️\n\n**Ringkasan Cepat ({$context['hari_ini']}):**\n- 👥 Total Siswa: **{$stat['total_siswa']}** | Guru: **{$stat['total_guru']}**\n- 📅 Siswa Hadir Hari Ini: **{$stat['siswa_hadir_hari_ini']}** siswa\n- 🌟 **Top 5 Juara Umum SMART (Kelas XII):**\n{$top5}";
            }
        }

        return null;
    }

    /**
     * Fallback basis data lokal (0 token API) — mendukung seluruh fitur analitik & simulasi What-If.
     */
    private function getLocalFallbackReply(User $user, string $query, array $context): string
    {
        $localReply = $this->tryLocalDatabaseReply($user, $query, $context);
        if ($localReply !== null) {
            return $localReply;
        }

        $q = strtolower($query);

        if (!empty($context['profil_kejuruan_siswa']) && $user->role === 'siswa') {
            $prof = $context['profil_kejuruan_siswa'];
            if (str_contains($q, 'ukk') || str_contains($q, 'latihan') || str_contains($q, 'mapel terlemah') || str_contains($q, 'materi')) {
                $weakList = collect($prof['weak_subjects'] ?? [])->map(fn($m) => "* **{$m['nama_mapel']}** (rata-rata **{$m['rata_nilai']}**)")->implode("\n");
                return "### Fokus Belajar & Persiapan UKK ({$prof['jurusan_kode']})\n\n"
                    . "Mata pelajaran yang paling perlu diperkuat saat ini:\n"
                    . ($weakList ?: "* Kompetensi Kejuruan {$prof['jurusan_kode']}") . "\n\n"
                    . "Gunakan kartu **Tutor Belajar & UKK Adaptif (AI)** di Dashboard Siswa untuk mengerjakan 3 soal latihan instan pada mapel terlemah Anda!";
            }
            $topList = collect($prof['top_subjects'] ?? [])->map(fn($m) => "{$m['nama_mapel']} ({$m['rata_nilai']})")->implode(', ');
            $careers = implode('; ', array_slice($prof['career_prospects'] ?? [], 0, 3));
            return "### Konsultasi Karir & BKK ({$prof['jurusan_nama']})\n\n"
                . "* **Mapel Terkuat:** " . ($topList ?: '-') . "\n"
                . "* **Prospek Karir Utama:** " . ($careers ?: 'Penempatan Industri Mitra DUDI') . "\n\n"
                . "Klik tombol **Analisis Karir Personal (AI)** di Dashboard untuk mendapatkan rencana sertifikasi & penyaluran BKK yang lengkap.";
        }

        return "Halo **{$user->name}**! Saya adalah **Aida Bot**.\n\nSaya dapat membantu Anda dengan:\n* 🏆 **Ranking, Simulasi What-If & Skor SPK SMART**\n* 📅 **Rekap Kehadiran & Deteksi Alpa**\n* 📊 **Analitik Performa Jurusan AKL vs TMI**\n* 🏅 **Rubrik & Poin Sertifikat Prestasi**\n\nSilakan tanyakan hal yang ingin Anda ketahui!";
    }
}
