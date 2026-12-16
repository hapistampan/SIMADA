<?php

namespace App\Imports;

use App\Models\SmartRawScore;
use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeImport;

/**
 * DataNilaiImport
 *
 * Membaca file Excel "Data Nilai Fix.xlsx" yang berisi multi-sheet.
 * Setiap sheet merepresentasikan satu kelas (contoh: 'X.1 AKL', 'X.1 TMI', dll.).
 *
 * Kolom yang diambil per baris data:
 *   [NIS] [Nama Siswa] [Kelas] [Jurusan] ... [Rata-Rata] [Kehadiran (%)] [Prestasi (Poin)]
 *
 * Kolom nilai mata pelajaran perorangan DIABAIKAN — hanya kolom agregat yang diambil.
 */
class DataNilaiImport implements WithMultipleSheets
{
    /** @var string|null Tahun ajaran aktif */
    private ?string $tahunAjaran;

    /** @var int Total baris yang berhasil diimport */
    public int $importedCount = 0;

    /** @var array Log error per baris */
    public array $errors = [];

    public function __construct(?string $tahunAjaran = null)
    {
        $this->tahunAjaran = $tahunAjaran;
    }

    /**
     * Buat satu SheetImport per sheet yang ada.
     * Nama sheet dipakai sebagai context kelas jika kolom Kelas kosong di Excel.
     */
    public function sheets(): array
    {
        // Kembalikan array kosong — kita daftarkan sheet secara dinamis
        // setelah spreadsheet dibaca di SheetImport.
        // Untuk mendukung multi-sheet tanpa tahu nama sheet-nya, gunakan index.
        return [
            // Index 0 ke atas — semua sheet akan diproses via SheetImport
            // Gunakan WithAllSheets sebagai fallback
        ];
    }

    /**
     * Karena nama sheet tidak diketahui, implementasikan di sini.
     * Maatwebsite\Excel akan memanggil allSheets() secara otomatis
     * jika kelas ini di-extend dengan AllSheetsImport.
     */
    public function getTahunAjaran(): ?string
    {
        return $this->tahunAjaran;
    }
}

