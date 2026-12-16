<?php

namespace App\Imports;

use App\Models\SmartRawScore;
use App\Models\Subject;
use App\Models\SubjectScore;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\AnggotaEkskul;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Import;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\ToArray;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;

class DataNilaiFixImport implements Import, WithMultipleSheets
{
    protected ?string $tahunAjaran;
    public int $totalProcessed = 0;
    public array $summaryBySheet = [];
    public array $subjectIdsByLowerName = [];
    public ?int $tahunAjaranId = null;

    public function __construct(?string $tahunAjaran = null)
    {
        $this->tahunAjaran = $tahunAjaran;
        $this->subjectIdsByLowerName = Subject::all()
            ->mapWithKeys(fn ($s) => [strtolower(trim($s->nama_mapel)) => $s->id])
            ->toArray();

        $this->tahunAjaranId = TahunAjaran::where('nama_tahun', $tahunAjaran)->value('id')
            ?? TahunAjaran::where('status_aktif', true)->value('id');
    }

    public function sheets(): array
    {
        // Daftar nama sheet kelas yang akan diimport
        $sheets = [
            'X.1 AKL', 'X.2 AKL', 'X.3 AKL',
            'X.1 TMI', 'X.2 TMI', 'X.3 TMI',
            'XI.1 AKL', 'XI.2 AKL', 'XI.3 AKL',
            'XI.1 TMI', 'XI.2 TMI', 'XI.3 TMI',
            'XII.1 AKL', 'XII.2 AKL', 'XII.3 AKL',
            'XII.1 TMI', 'XII.2 TMI', 'XII.3 TMI',
        ];

        $sheetImports = [];
        foreach ($sheets as $sheetName) {
            $sheetImports[$sheetName] = new ClassSheetImport($sheetName, $this->tahunAjaran, $this);
        }

        return $sheetImports;
    }
}

class ClassSheetImport implements ToArray, WithCalculatedFormulas
{
    private const NON_SUBJECT_HEADERS = [
        'no', 'nis', 'nama siswa', 'nama', 'kelas', 'jurusan',
        'rata-rata', 'rata rata', 'hadir', 'telat', 'terlambat',
        'sakit', 'izin', 'alfa', 'alpa', 'kehadiran (%)', 'kehadiran',
        'prestasi (poin)', 'prestasi',
    ];

    protected string $sheetName;
    protected ?string $tahunAjaran;
    protected DataNilaiFixImport $parent;

    public function __construct(string $sheetName, ?string $tahunAjaran, DataNilaiFixImport $parent)
    {
        $this->sheetName = $sheetName;
        $this->tahunAjaran = $tahunAjaran;
        $this->parent = $parent;
    }

    public function array(array $rows): void
    {
        if (empty($rows)) {
            return;
        }

        // Cari header index
        $headerRow = null;
        $headerIndex = -1;

        foreach ($rows as $idx => $row) {
            $rowNormalized = array_map(function($col) {
                return strtolower(trim((string)($col ?? '')));
            }, $row);

            if (in_array('nis', $rowNormalized) && (in_array('nama siswa', $rowNormalized) || in_array('nama', $rowNormalized))) {
                $headerRow = $rowNormalized;
                $headerIndex = $idx;
                break;
            }
        }

        if ($headerIndex === -1 || !$headerRow) {
            return;
        }

        // Mapping kolom berdasarkan nama header
        $colNis = array_search('nis', $headerRow);
        $colNama = array_search('nama siswa', $headerRow);
        if ($colNama === false) {
            $colNama = array_search('nama', $headerRow);
        }
        $colKelas = array_search('kelas', $headerRow);
        $colJurusan = array_search('jurusan', $headerRow);
        $colRataRata = array_search('rata-rata', $headerRow);
        if ($colRataRata === false) {
            $colRataRata = array_search('rata rata', $headerRow);
        }
        $colKehadiran = array_search('kehadiran (%)', $headerRow);
        if ($colKehadiran === false) {
            $colKehadiran = array_search('kehadiran', $headerRow);
        }
        $colPrestasi = array_search('prestasi (poin)', $headerRow);
        if ($colPrestasi === false) {
            $colPrestasi = array_search('prestasi', $headerRow);
        }

        // Petakan kolom mata pelajaran yang tersedia pada sheet
        $subjectCols = [];
        foreach ($headerRow as $colIdx => $headerName) {
            if ($headerName === '' || in_array($headerName, self::NON_SUBJECT_HEADERS, true)) {
                continue;
            }
            if (isset($this->parent->subjectIdsByLowerName[$headerName])) {
                $subjectCols[$colIdx] = $this->parent->subjectIdsByLowerName[$headerName];
            }
        }

        $importedInSheet = 0;

        DB::transaction(function () use (
            $rows,
            $headerIndex,
            $colNis,
            $colNama,
            $colKelas,
            $colJurusan,
            $colRataRata,
            $colKehadiran,
            $colPrestasi,
            $subjectCols,
            &$importedInSheet
        ) {
            // Loop setiap data setelah baris header
            for ($i = $headerIndex + 1; $i < count($rows); $i++) {
                $row = $rows[$i];

                $nis = isset($row[$colNis]) ? trim((string)$row[$colNis]) : null;
                if (!$nis || strtolower($nis) === 'total' || !is_numeric($nis)) {
                    continue;
                }

                $nama = isset($row[$colNama]) ? trim((string)$row[$colNama]) : null;
                $kelas = isset($row[$colKelas]) ? trim((string)$row[$colKelas]) : $this->sheetName;
                $jurusan = isset($row[$colJurusan]) ? trim((string)$row[$colJurusan]) : null;

                // Jika jurusan tidak terisi, ekstrak dari kelas misal 'X.1 AKL' -> 'AKL'
                if (!$jurusan && $kelas) {
                    $parts = explode(' ', $kelas);
                    $jurusan = end($parts);
                }

                $rataRata = ($colRataRata !== false && isset($row[$colRataRata])) ? (float)str_replace(',', '.', (string)$row[$colRataRata]) : 0;
                $kehadiran = ($colKehadiran !== false && isset($row[$colKehadiran])) ? (float)str_replace(',', '.', (string)$row[$colKehadiran]) : 0;
                $prestasi = ($colPrestasi !== false && isset($row[$colPrestasi])) ? (int)round((float)str_replace(',', '.', (string)$row[$colPrestasi])) : 0;

                // Cari user ID berdasarkan NIS atau Nama
                $user = User::where('id_siswa', $nis)->first();
                if (!$user && $nama) {
                    $user = User::where('name', $nama)->where('role', 'siswa')->first();
                }

                $userId = $user ? $user->id : null;

                // Hitung ekskul siswa dari relasi di database
                $jumlahEkskul = $userId ? AnggotaEkskul::where('siswa_id', $userId)->count() : 0;

                // Update or Create di tabel smart_raw_scores
                SmartRawScore::updateOrCreate(
                    [
                        'nis' => $nis,
                        'tahun_ajaran' => $this->tahunAjaran,
                    ],
                    [
                        'user_id' => $userId,
                        'nama_siswa' => $nama ?: ($user ? $user->name : 'Siswa ' . $nis),
                        'kelas' => $kelas ?: $this->sheetName,
                        'jurusan' => $jurusan,
                        'rata_rata_nilai' => $rataRata,
                        'persentase_kehadiran' => $kehadiran,
                        'poin_prestasi' => $prestasi,
                        'jumlah_ekskul' => $jumlahEkskul,
                        'sumber' => 'excel_import',
                        'imported_at' => now(),
                    ]
                );

                // Sinkronkan nilai_akhir per mata pelajaran ke subject_scores
                if ($userId && !empty($subjectCols)) {
                    foreach ($subjectCols as $colIdx => $subjectId) {
                        if (!isset($row[$colIdx]) || $row[$colIdx] === '') {
                            continue;
                        }
                        $rawScore = str_replace(',', '.', trim((string)$row[$colIdx]));
                        if (!is_numeric($rawScore)) {
                            continue;
                        }

                        $values = ['score' => round((float)$rawScore, 2)];
                        if ($this->parent->tahunAjaranId) {
                            $values['tahun_ajaran_id'] = $this->parent->tahunAjaranId;
                        }

                        SubjectScore::updateOrCreate(
                            [
                                'user_id' => $userId,
                                'subject_id' => $subjectId,
                                'tipe_nilai' => 'nilai_akhir',
                            ],
                            $values
                        );
                    }
                }

                $importedInSheet++;
                $this->parent->totalProcessed++;
            }
        });

        $this->parent->summaryBySheet[$this->sheetName] = $importedInSheet;
    }
}
