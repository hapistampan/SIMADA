<?php

namespace App\Observers;

use App\Models\Certificate;

class CertificateObserver
{
    /**
     * Dipanggil sebelum data Certificate disimpan (creating & updating).
     * Tugas: normalkan nilai tingkat_lomba & peringkat_juara,
     *        lalu hitung poin secara otomatis berdasarkan matriks rubrik SPK.
     */
    public function saving(Certificate $certificate): void
    {
        // ------------------------------------------------------------------
        // 1. Normalkan tingkat_lomba
        // ------------------------------------------------------------------
        $tingkatRaw = $certificate->tingkat_lomba ?? $certificate->tingkat_prestasi ?? '';
        $certificate->tingkat_lomba = Certificate::normalizeTingkatLomba($tingkatRaw);

        // Sinkronkan kolom lama agar tetap konsisten
        $certificate->tingkat_prestasi = $certificate->tingkat_lomba;

        // ------------------------------------------------------------------
        // 2. Normalkan peringkat_juara
        // ------------------------------------------------------------------
        $peringkatRaw = $certificate->peringkat_juara ?? $certificate->peringkat ?? '';
        $certificate->peringkat_juara = Certificate::normalizePeringkatJuara($peringkatRaw);

        // Sinkronkan kolom lama agar tetap konsisten
        $certificate->peringkat = $certificate->peringkat_juara;

        // ------------------------------------------------------------------
        // 3. Hitung poin otomatis berdasarkan matriks rubrik
        // ------------------------------------------------------------------
        $calculatedPoin = Certificate::hitungPoin(
            $certificate->tingkat_lomba,
            $certificate->peringkat_juara
        );

        $certificate->poin  = $calculatedPoin;
        $certificate->point = $calculatedPoin; // Sinkronkan kolom lama
    }
}
