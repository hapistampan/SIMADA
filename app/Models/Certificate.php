<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Observers\CertificateObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[ObservedBy([CertificateObserver::class])]
class Certificate extends Model
{
    protected $fillable = [
        'siswa_id',
        'guru_id',
        'type',
        'title',
        // Kolom baru (standar SPK SMART)
        'tingkat_lomba',
        'peringkat_juara',
        'poin',
        // Kolom lama (dipertahankan untuk kompatibilitas mundur)
        'tingkat_prestasi',
        'peringkat',
        'point',
        // Kolom umum
        'description',
        'bukti_gambar',
        'issued_at',
        'certificate_code',
    ];

    protected $casts = [
        'issued_at' => 'date',
        'poin'      => 'integer',
        'point'     => 'integer',
    ];

    // =========================================================================
    // MATRIKS RUBRIK POIN PRESTASI
    // =========================================================================

    /**
     * Matriks poin berdasarkan tingkat lomba dan peringkat juara.
     * Digunakan sebagai acuan kalkulasi Raw Score kriteria Prestasi pada SPK SMART.
     *
     *  Tingkat Nasional / Internasional:
     *    Juara 1 = 100 | Juara 2 = 90 | Juara 3 = 80 | Peserta = 50
     *
     *  Tingkat Provinsi / Kota:
     *    Juara 1 = 75  | Juara 2 = 65 | Juara 3 = 55 | Peserta = 35
     *
     *  Tingkat Sekolah / Kecamatan:
     *    Juara 1 = 50  | Juara 2 = 40 | Juara 3 = 30 | Peserta = 20
     */
    public static function getRubrikMatrix(): array
    {
        return [
            'Nasional/Internasional' => [
                'Juara 1' => 100,
                'Juara 2' => 90,
                'Juara 3' => 80,
                'Peserta' => 50,
            ],
            'Provinsi/Kota' => [
                'Juara 1' => 75,
                'Juara 2' => 65,
                'Juara 3' => 55,
                'Peserta' => 35,
            ],
            'Sekolah/Kecamatan' => [
                'Juara 1' => 50,
                'Juara 2' => 40,
                'Juara 3' => 30,
                'Peserta' => 20,
            ],
        ];
    }

    // =========================================================================
    // NORMALISASI INPUT
    // =========================================================================

    /**
     * Normalkan berbagai variasi input tingkat lomba ke nilai standar:
     * 'Nasional/Internasional' | 'Provinsi/Kota' | 'Sekolah/Kecamatan'
     */
    public static function normalizeTingkatLomba(?string $tingkat): string
    {
        $t = strtolower(trim($tingkat ?? ''));

        if (str_contains($t, 'internasional') || str_contains($t, 'nasional')) {
            return 'Nasional/Internasional';
        }
        if (str_contains($t, 'provinsi') || str_contains($t, 'kabupaten') || str_contains($t, 'kota')) {
            return 'Provinsi/Kota';
        }

        return 'Sekolah/Kecamatan';
    }

    /**
     * Normalkan berbagai variasi input peringkat ke nilai standar:
     * 'Juara 1' | 'Juara 2' | 'Juara 3' | 'Peserta'
     */
    public static function normalizePeringkatJuara(?string $peringkat): string
    {
        $p = strtolower(trim($peringkat ?? ''));

        if (str_contains($p, 'emas') || str_contains($p, 'juara 1') || $p === '1' || str_contains($p, 'juara i')) {
            return 'Juara 1';
        }
        if (str_contains($p, 'perak') || str_contains($p, 'juara 2') || $p === '2' || str_contains($p, 'juara ii')) {
            return 'Juara 2';
        }
        if (str_contains($p, 'perunggu') || str_contains($p, 'juara 3') || $p === '3' || str_contains($p, 'juara iii')) {
            return 'Juara 3';
        }

        return 'Peserta';
    }

    // Alias untuk backward compatibility dengan kode lama
    public static function normalizeTingkatCategory(?string $tingkat): string
    {
        // Konversi format lama (dengan spasi) ke format baru (dengan slash)
        $result = self::normalizeTingkatLomba($tingkat);
        // Kembalikan format lama untuk backward compat
        return str_replace('/', ' / ', $result);
    }

    public static function normalizePeringkatCategory(?string $peringkat): string
    {
        return self::normalizePeringkatJuara($peringkat);
    }

    // =========================================================================
    // KALKULASI POIN
    // =========================================================================

    /**
     * Hitung poin berdasarkan tingkat lomba dan peringkat juara.
     *
     * @param  string $tingkatLomba  Nilai ternormalisasi tingkat lomba
     * @param  string $peringkatJuara Nilai ternormalisasi peringkat juara
     * @return int    Poin bobot prestasi (0-100)
     */
    public static function hitungPoin(string $tingkatLomba, string $peringkatJuara): int
    {
        $matrix = self::getRubrikMatrix();

        // Coba exact match dulu
        if (isset($matrix[$tingkatLomba][$peringkatJuara])) {
            return $matrix[$tingkatLomba][$peringkatJuara];
        }

        // Fallback: normalisasi ulang lalu coba lagi
        $tNorm = self::normalizeTingkatLomba($tingkatLomba);
        $pNorm = self::normalizePeringkatJuara($peringkatJuara);

        return $matrix[$tNorm][$pNorm] ?? 0;
    }

    /**
     * Alias backward-compatible untuk GuruController & SmartController lama.
     *
     * Mendukung dua cara pemanggilan:
     *   1. Certificate::getPrestasiScoreWeight($cert)              — objek Certificate
     *   2. Certificate::getPrestasiScoreWeight($tingkat, $peringkat) — string langsung
     */
    public static function getPrestasiScoreWeight($tingkat, ?string $peringkat = null): int
    {
        if ($tingkat instanceof self) {
            // Prioritaskan kolom poin/point yang sudah tersimpan
            if (!is_null($tingkat->poin) && $tingkat->poin > 0) {
                return (int) $tingkat->poin;
            }
            if (!is_null($tingkat->point) && $tingkat->point > 0) {
                return (int) $tingkat->point;
            }
            // Kalkulasi dari atribut model
            $t = $tingkat->tingkat_lomba ?? $tingkat->tingkat_prestasi ?? '';
            $p = $tingkat->peringkat_juara ?? $tingkat->peringkat ?? '';
            return self::hitungPoin(
                self::normalizeTingkatLomba($t),
                self::normalizePeringkatJuara($p)
            );
        }

        // Pemanggilan dengan string
        $tNorm = self::normalizeTingkatLomba($tingkat);
        if ($peringkat === null || trim($peringkat) === '') {
            // Default ke Juara 1 jika peringkat tidak disertakan (data lama)
            return self::getRubrikMatrix()[$tNorm]['Juara 1'] ?? 50;
        }

        return self::hitungPoin($tNorm, self::normalizePeringkatJuara($peringkat));
    }

    // =========================================================================
    // ACCESSOR
    // =========================================================================

    /**
     * Hitung poin secara dinamis (berguna saat poin belum tersimpan di DB).
     */
    public function getCalculatedScoreAttribute(): int
    {
        if (!is_null($this->poin) && $this->poin > 0) {
            return (int) $this->poin;
        }
        if (!is_null($this->point) && $this->point > 0) {
            return (int) $this->point;
        }

        $t = $this->tingkat_lomba ?? $this->tingkat_prestasi ?? '';
        $p = $this->peringkat_juara ?? $this->peringkat ?? '';

        // Fallback: coba ekstrak peringkat dari deskripsi (data lama)
        if (!$p && $this->description) {
            if (preg_match('/Peringkat:\s*([^\-]+)/i', $this->description, $matches)) {
                $p = trim($matches[1]);
            }
        }

        return self::hitungPoin(
            self::normalizeTingkatLomba($t),
            self::normalizePeringkatJuara($p)
        );
    }

    // =========================================================================
    // RELASI
    // =========================================================================

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    // =========================================================================
    // BACKWARD COMPAT: metode lama (jangan dihapus – masih dipakai di banyak tempat)
    // =========================================================================

    /** @deprecated Gunakan getRubrikMatrix() */
    public static function getRubricMatrix(): array
    {
        // Kembalikan format lama (spasi di sekitar slash) agar view lama tidak error
        return [
            'Nasional / Internasional' => [
                'Juara 1' => 100, 'Juara 2' => 90, 'Juara 3' => 80, 'Peserta' => 50,
            ],
            'Provinsi / Kota' => [
                'Juara 1' => 75, 'Juara 2' => 65, 'Juara 3' => 55, 'Peserta' => 35,
            ],
            'Sekolah / Kecamatan' => [
                'Juara 1' => 50, 'Juara 2' => 40, 'Juara 3' => 30, 'Peserta' => 20,
            ],
        ];
    }
}
