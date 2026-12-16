<?php

namespace App\Services\Ai;

use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\User;
use Illuminate\Http\UploadedFile;

class AiDocumentService
{
    public function __construct(
        private readonly AiRouterService $router
    ) {
    }

    /**
     * Ekstrak tingkat lomba, peringkat, tanggal, & deskripsi dari gambar sertifikat via Gemini Vision.
     */
    public function scanCertificateImage(UploadedFile $file): array
    {
        $base64 = base64_encode(file_get_contents($file->getRealPath()));
        $mimeType = $file->getMimeType() ?: 'image/jpeg';

        $systemPrompt = 'Anda adalah asisten OCR dokumen sertifikat lomba sekolah SMK Darul Amal. '
            . 'Ekstrak informasi dari gambar sertifikat/piagam ke JSON valid tanpa teks tambahan.';

        $instruction = 'Baca gambar sertifikat/piagam ini dan kembalikan JSON dengan tepat key berikut: '
            . '{"tingkat_lomba": "Nasional/Internasional | Provinsi/Kota | Sekolah/Kecamatan", '
            . '"peringkat_juara": "Juara 1 | Juara 2 | Juara 3 | Peserta", '
            . '"nama_lomba": "string ringkas nama acara/lomba dan penyelenggara", '
            . '"tanggal_terbit": "YYYY-MM-DD atau null jika tidak terbaca", '
            . '"catatan": "string ringkas tingkat keyakinan hasil pembacaan"}. '
            . 'Jika bukan sertifikat/piagam, isi catatan dengan peringatan bahwa gambar tidak terlihat seperti sertifikat.';

        $res = $this->router->dispatchVision($systemPrompt, $instruction, $base64, $mimeType, true);
        if (($res['status'] ?? 0) !== 200) {
            return [
                'success' => false,
                'status' => $res['status'] ?? 503,
                'error' => $res['error'] ?? 'vision_unavailable',
            ];
        }

        $parsed = $this->decodeJsonReply($res['reply']);
        if (!$parsed) {
            return ['success' => false, 'status' => 422, 'error' => 'parse_failed'];
        }

        $tingkatNorm = Certificate::normalizeTingkatLomba($parsed['tingkat_lomba'] ?? '');
        $peringkatNorm = Certificate::normalizePeringkatJuara($parsed['peringkat_juara'] ?? '');
        $poin = Certificate::hitungPoin($tingkatNorm, $peringkatNorm);

        $issuedAt = null;
        if (!empty($parsed['tanggal_terbit']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', trim((string) $parsed['tanggal_terbit']))) {
            $issuedAt = trim((string) $parsed['tanggal_terbit']);
        }

        return [
            'success' => true,
            'provider' => $res['provider'],
            'tier' => $res['tier'],
            'data' => [
                // Format dropdown di guru/certificates.blade.php menggunakan spasi di sekitar slash
                'tingkat_prestasi' => str_replace('/', ' / ', $tingkatNorm),
                'peringkat' => $peringkatNorm,
                'poin' => $poin,
                'description' => trim((string) ($parsed['nama_lomba'] ?? '')),
                'issued_at' => $issuedAt,
                'catatan' => trim((string) ($parsed['catatan'] ?? '')),
            ],
        ];
    }

    /**
     * Verifikasi & rangkum surat dokter / surat izin ketidakhadiran siswa via Gemini Vision.
     */
    public function verifyAttendanceLetter(UploadedFile $file): array
    {
        $base64 = base64_encode(file_get_contents($file->getRealPath()));
        $mimeType = $file->getMimeType() ?: 'image/jpeg';

        $systemPrompt = 'Anda adalah asisten verifikasi dokumen izin/sakit siswa SMK Darul Amal. '
            . 'Nilai apakah gambar benar-benar surat dokter, surat izin orang tua/wali, atau dokumen pendukung absensi, lalu kembalikan JSON valid.';

        $instruction = 'Analisis gambar bukti izin/sakit ini dan kembalikan JSON dengan tepat key berikut: '
            . '{"is_valid_document": true/false, '
            . '"suggested_status": "sakit | izin", '
            . '"ringkasan_keterangan": "1-2 kalimat bahasa Indonesia rapi berisi alasan izin/sakit yang terbaca", '
            . '"catatan_verifikasi": "penjelasan singkat kejelasan foto & informasi tanggal/penerbit"}.';

        $res = $this->router->dispatchVision($systemPrompt, $instruction, $base64, $mimeType, true);
        if (($res['status'] ?? 0) !== 200) {
            return [
                'success' => false,
                'status' => $res['status'] ?? 503,
                'error' => $res['error'] ?? 'vision_unavailable',
            ];
        }

        $parsed = $this->decodeJsonReply($res['reply']);
        if (!$parsed) {
            return ['success' => false, 'status' => 422, 'error' => 'parse_failed'];
        }

        $statusRaw = strtolower(trim((string) ($parsed['suggested_status'] ?? 'izin')));
        $suggestedStatus = str_contains($statusRaw, 'sakit') ? 'sakit' : 'izin';

        return [
            'success' => true,
            'provider' => $res['provider'],
            'tier' => $res['tier'],
            'data' => [
                'is_valid_document' => (bool) ($parsed['is_valid_document'] ?? false),
                'suggested_status' => $suggestedStatus,
                'ringkasan_keterangan' => trim((string) ($parsed['ringkasan_keterangan'] ?? '')),
                'catatan_verifikasi' => trim((string) ($parsed['catatan_verifikasi'] ?? '')),
            ],
        ];
    }

    /**
     * Hasilkan narasi Catatan Wali Kelas yang personal untuk rapor siswa (dengan fallback lokal 0-token).
     */
    public function generateRaporNarrative(User $student, array $studentData): array
    {
        $academic = $studentData['academicSummary'] ?? [];
        $attendance = $studentData['attendanceSummary'] ?? [];
        $nonAcademic = $studentData['nonAcademicSummary'] ?? [];
        $ranking = $studentData['ranking'] ?? null;

        $payload = [
            'nama' => $student->name,
            'kelas' => $student->kelas?->nama_kelas ?? '-',
            'rata_rata_akademik' => $academic['average'] ?? 0,
            'mapel_tuntas' => $academic['tuntas_count'] ?? 0,
            'mapel_remedial' => $academic['remedial_count'] ?? 0,
            'persentase_kehadiran' => $attendance['percentage'] ?? 0,
            'jumlah_alpa' => $attendance['alfa'] ?? 0,
            'total_prestasi' => $nonAcademic['total_prestasi'] ?? 0,
            'total_ekskul' => $nonAcademic['total_ekskul'] ?? 0,
            'skor_smart' => $ranking?->final_score,
            'rank_kelas' => $ranking?->rank_kelas,
        ];

        $systemPrompt = 'Anda adalah Wali Kelas SMK Darul Amal yang menulis Catatan Wali Kelas pada rapor resmi siswa. '
            . 'Gunakan bahasa Indonesia yang santun, objektif, memotivasi, sepanjang 2 hingga 3 kalimat saja (tanpa markdown/bullet).';

        $prompt = 'Buatkan Catatan Wali Kelas untuk rapor berdasarkan data berikut: ' . json_encode($payload, JSON_UNESCAPED_UNICODE);

        $res = $this->router->dispatch(AiRouterService::TIER_LITE, $systemPrompt, $prompt, []);
        if (($res['status'] ?? 0) === 200 && !empty($res['reply'])) {
            return [
                'success' => true,
                'narrative' => trim($res['reply']),
                'provider' => $res['provider'],
                'tier' => $res['tier'] ?? AiRouterService::TIER_LITE,
            ];
        }

        // Fallback lokal 0-token jika API tidak tersedia / kuota habis
        return [
            'success' => true,
            'narrative' => $this->buildLocalRaporNarrative($student->name, $payload),
            'provider' => 'Template Cerdas Lokal',
            'tier' => 'tier0_local',
        ];
    }

    /**
     * Hasilkan draf surat panggilan orang tua atau pengumuman resmi sekolah (dengan fallback lokal).
     */
    public function generateSchoolLetter(string $type, array $params): array
    {
        if ($type === 'panggilan_ortu') {
            $student = User::with('kelas')->where('role', 'siswa')->findOrFail($params['student_id']);
            $alpaCount = Attendance::where('user_id', $student->id)
                ->whereIn('status', ['alpa', 'alfa', 'alpha'])
                ->count();

            $context = [
                'jenis_surat' => 'Surat Panggilan Orang Tua / Wali Siswa',
                'sekolah' => 'SMK Darul Amal Babelan Bekasi',
                'alamat' => 'Kp. Buni RT.014/08, Desa Buni Bakti, Babelan, Kab. Bekasi',
                'nama_siswa' => $student->name,
                'nis' => $student->id_siswa ?? '-',
                'kelas' => $student->kelas?->nama_kelas ?? '-',
                'jumlah_alpa' => $alpaCount,
                'tanggal_pertemuan' => $params['tanggal_pertemuan'] ?? now()->addDays(2)->translatedFormat('l, d F Y'),
                'keperluan' => $params['topik'] ?? 'Pembinaan kedisiplinan dan kehadiran siswa',
            ];

            $instruction = 'Susun draf surat panggilan orang tua/wali resmi SMK Darul Amal yang siap disalin dan dicetak (nomor surat placeholder, salam pembuka, isi tegas namun santun, jadwal pertemuan, penutup). Data: '
                . json_encode($context, JSON_UNESCAPED_UNICODE);
        } else {
            $context = [
                'jenis_surat' => 'Pengumuman Resmi Sekolah',
                'sekolah' => 'SMK Darul Amal Babelan Bekasi',
                'topik' => $params['topik'] ?? 'Informasi Kegiatan Akademik Sekolah',
                'tanggal' => now()->translatedFormat('d F Y'),
            ];

            $instruction = 'Susun pengumuman resmi sekolah yang ringkas, rapi, dan informatif untuk siswa/orang tua berdasarkan data: '
                . json_encode($context, JSON_UNESCAPED_UNICODE);
        }

        $systemPrompt = 'Anda adalah staf Tata Usaha (TU) SMK Darul Amal yang ahli menyusun korespondensi dan surat resmi sekolah dalam bahasa Indonesia baku.';
        $res = $this->router->dispatch(AiRouterService::TIER_LITE, $systemPrompt, $instruction, []);

        if (($res['status'] ?? 0) === 200 && !empty($res['reply'])) {
            return [
                'success' => true,
                'letter' => trim($res['reply']),
                'provider' => $res['provider'],
                'tier' => $res['tier'] ?? AiRouterService::TIER_LITE,
            ];
        }

        return [
            'success' => true,
            'letter' => $this->buildLocalLetterFallback($type, $context),
            'provider' => 'Template Resmi Lokal',
            'tier' => 'tier0_local',
        ];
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

    private function buildLocalRaporNarrative(string $name, array $d): string
    {
        $avg = (float) ($d['rata_rata_akademik'] ?? 0);
        $alpa = (int) ($d['jumlah_alpa'] ?? 0);
        $remedial = (int) ($d['mapel_remedial'] ?? 0);
        $prestasi = (int) ($d['total_prestasi'] ?? 0);

        $akademikPart = $avg >= 85
            ? "{$name} menunjukkan capaian akademik yang sangat baik dengan rata-rata nilai {$avg}"
            : ($avg >= 75
                ? "{$name} menunjukkan perkembangan belajar yang baik dan konsisten dengan rata-rata nilai {$avg}"
                : "{$name} perlu meningkatkan fokus belajar pada {$remedial} mata pelajaran yang masih di bawah KKM (rata-rata {$avg})");

        $disiplinPart = $alpa >= 3
            ? ", namun kedisiplinan kehadiran perlu segera ditingkatkan mengingat terdapat {$alpa} catatan tanpa keterangan (alpa)."
            : ' serta menjaga kedisiplinan dan partisipasi kegiatan sekolah dengan baik.';

        $prestasiPart = $prestasi > 0
            ? " Terus pertahankan prestasi yang telah diraih ({$prestasi} catatan prestasi) dan kembangkan potensi di semester berikutnya."
            : ' Terus tingkatkan motivasi belajar dan keaktifan dalam kegiatan sekolah di semester mendatang.';

        return $akademikPart . $disiplinPart . $prestasiPart;
    }

    private function buildLocalLetterFallback(string $type, array $ctx): string
    {
        if ($type === 'panggilan_ortu') {
            return "SMK DARUL AMAL BABELAN BEKASI\n"
                . "{$ctx['alamat']}\n"
                . "==================================================\n"
                . "Nomor : .../SMK-DA/BK/" . date('Y') . "\n"
                . "Hal   : Panggilan Orang Tua / Wali Siswa\n\n"
                . "Yth. Bapak/Ibu Orang Tua/Wali dari {$ctx['nama_siswa']}\n"
                . "Kelas {$ctx['kelas']} (NIS: {$ctx['nis']})\n\n"
                . "Dengan hormat,\n"
                . "Sehubungan dengan catatan ketidakhadiran tanpa keterangan (alpa) ananda sebanyak {$ctx['jumlah_alpa']} hari serta {$ctx['keperluan']}, kami mengundang Bapak/Ibu untuk hadir ke sekolah pada:\n"
                . "- Hari/Tanggal : {$ctx['tanggal_pertemuan']}\n"
                . "- Tempat       : Ruang BK / Tata Usaha SMK Darul Amal\n\n"
                . "Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.\n\n"
                . "Hormat kami,\nWali Kelas / Kesiswaan SMK Darul Amal";
        }

        return "PENGUMUMAN RESMI\n"
            . "SMK DARUL AMAL BABELAN BEKASI\n"
            . "Tanggal: {$ctx['tanggal']}\n\n"
            . "Perihal: {$ctx['topik']}\n\n"
            . "Diberitahukan kepada seluruh siswa/siswi dan orang tua/wali murid SMK Darul Amal mengenai {$ctx['topik']}. "
            . "Mohon seluruh pihak memperhatikan jadwal dan ketentuan yang berlaku.\n\n"
            . "Hormat kami,\nTata Usaha SMK Darul Amal";
    }
}
