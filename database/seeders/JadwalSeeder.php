<?php

namespace Database\Seeders;

use App\Models\Ekstrakurikuler;
use App\Models\Kelas;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalSeeder extends Seeder
{
    /**
     * Waktu jampel (45 menit per jampel)
     */
    private $waktuKbm = [
        'Senin' => [
            1 => ['07:15', '08:00'],
            2 => ['08:00', '08:45'],
            3 => ['08:45', '09:30'],
            // 09:30 - 09:50 Istirahat
            4 => ['09:50', '10:35'],
            5 => ['10:35', '11:20'],
            6 => ['11:20', '12:05'],
            // 12:05 - 12:50 ISOMA
            7 => ['12:50', '13:35'],
            8 => ['13:35', '14:20'],
            9 => ['14:20', '15:05'],
        ],
        'Selasa' => [
            1 => ['07:15', '08:00'],
            2 => ['08:00', '08:45'],
            3 => ['08:45', '09:30'],
            4 => ['09:50', '10:35'],
            5 => ['10:35', '11:20'],
            6 => ['11:20', '12:05'],
            7 => ['12:50', '13:35'],
            8 => ['13:35', '14:20'],
            9 => ['14:20', '15:05'],
        ],
        'Rabu' => [
            1 => ['07:15', '08:00'],
            2 => ['08:00', '08:45'],
            3 => ['08:45', '09:30'],
            4 => ['09:50', '10:35'],
            5 => ['10:35', '11:20'],
            6 => ['11:20', '12:05'],
            7 => ['12:50', '13:35'],
            8 => ['13:35', '14:20'],
            9 => ['14:20', '15:05'],
        ],
        'Kamis' => [
            1 => ['07:15', '08:00'],
            2 => ['08:00', '08:45'],
            3 => ['08:45', '09:30'],
            4 => ['09:50', '10:35'],
            5 => ['10:35', '11:20'],
            6 => ['11:20', '12:05'],
            7 => ['12:50', '13:35'],
            8 => ['13:35', '14:20'],
            9 => ['14:20', '15:05'],
        ],
        'Jumat' => [
            1 => ['07:30', '08:15'],
            2 => ['08:15', '09:00'],
            3 => ['09:00', '09:45'],
            // 09:45 - 10:05 Istirahat
            4 => ['10:05', '10:50'],
            5 => ['10:50', '11:35'],
            // 11:35 - 13:05 Jeda Sholat Jumat
            6 => ['13:05', '13:50'],
            7 => ['13:50', '14:35'],
            8 => ['14:35', '15:20'],
        ]
    ];

    private $waktuEkskul = [
        1 => ['07:30', '09:30'], // Sesi 1
        2 => ['09:30', '11:30']  // Sesi 2
    ];

    public function run(): void
    {
        DB::table('jadwal_akademis')->truncate();
        DB::table('jadwal_ekskul')->truncate();

        $this->seedJadwalAkademis();
        $this->seedJadwalEkskul();

        $this->command->info('✅ Berhasil generate jadwal akademis & ekskul tanpa bentrok.');
    }

    private function seedJadwalAkademis()
    {
        $kelasList = Kelas::with('jurusan')->get();
        $guruList = User::where('role', 'guru')->get();
        
        // Cache subject by name
        $subjects = Subject::all()->keyBy('nama_mapel');
        
        // Fungsi helper untuk cari mapel mirip (karena di SubjectSeeder namanya bisa panjang)
        $findSubjectId = function($keyword) use ($subjects) {
            foreach ($subjects as $name => $subject) {
                if (stripos($name, $keyword) !== false) return $subject->id;
            }
            return null;
        };

        // Kebutuhan mapel per minggu (total harus pas 44)
        // Umum = 28 jampel. Sisa 16 jampel untuk kejuruan (pas 44)
        $mapelUmum = [
            'Bahasa Indonesia' => 4,
            'Bahasa Inggris' => 4,
            'Matematika' => 4,
            'Agama Islam' => 3,
            'Pendidikan Pancasila' => 2, // PPKn
            'Pendidikan Jasmani' => 3, // PJOK
            'Sejarah' => 2,
            'Seni Budaya' => 2,
            'Bahasa Jawa' => 2,
            'Projek Penguatan' => 2, // P5 (dikurangi jadi 2 agar pas 44)
        ]; // Total: 28 Jampel
        
        $mapelAKL = [
            'Praktikum Akuntansi Perusahaan' => 6, // Akan diblok 3-3 atau 2-2-2
            'Komputer Akuntansi' => 4, // MYOB, diblok 2-2
            'Administrasi Pajak' => 3,
            'Akuntansi Keuangan' => 3,
        ]; // Total: 16 Jampel

        $mapelTMI = [
            'Pemesinan Bubut' => 6, // Asumsi ini praktek (6 jam). Diblok 3-3
            'Pengelasan SMAW' => 4, // Diblok 2-2
            'Gambar Teknik Mesin' => 3,
            'Pekerjaan Dasar Teknik' => 3, // Fallback ke Keselamatan dan Kesehatan Kerja / atau yg ada
        ]; // Total: 16 Jampel
        
        // Tracking jadwal terisi
        $jadwalKelas = []; // $jadwalKelas[$kelas_id][$hari][$jam_ke] = true
        $jadwalGuru = [];  // $jadwalGuru[$guru_id][$hari][$jam_ke] = true
        
        $hariJam = [
            'Senin' => 9, 'Selasa' => 9, 'Rabu' => 9, 'Kamis' => 9, 'Jumat' => 8
        ];

        foreach ($kelasList as $kelas) {
            $isAkl = stripos($kelas->jurusan->kode_jurusan, 'AKL') !== false;
            $kebutuhan = $mapelUmum;
            if ($isAkl) {
                foreach($mapelAKL as $k => $v) $kebutuhan[$k] = $v;
            } else {
                foreach($mapelTMI as $k => $v) $kebutuhan[$k] = $v;
            }

            foreach ($kebutuhan as $keyword => $jmlJam) {
                $subjectId = $findSubjectId($keyword);
                // Jika tidak ada, pakai fallback mapel pertama saja
                if (!$subjectId) {
                    $subjectId = Subject::first()->id;
                }

                // Cari guru yang ngajar mapel ini (atau ambil random guru jika tidak ada spesifik)
                $guruIds = $guruList->where('subject_id', $subjectId)->pluck('id')->toArray();
                $guruId = !empty($guruIds) ? $guruIds[array_rand($guruIds)] : $guruList->random()->id;

                // Tentukan blok (Misal: jika 6, blok 3-3. Jika 4, blok 2-2)
                $sisaJam = $jmlJam;
                while ($sisaJam > 0) {
                    $blok = min(3, $sisaJam); // Maksimal blok 3 jam beruntun
                    
                    // Khusus praktikum / kejuruan, usahakan blok lebih besar jika memungkinkan
                    if ($jmlJam >= 4 && $sisaJam >= 4) {
                        $blok = 4; // Coba blok 4 jika memungkinkan
                    }
                    if ($sisaJam < $blok) $blok = $sisaJam;

                    // Cari slot kosong yang cukup untuk $blok jam berturut-turut
                    $slotDitemukan = false;
                    foreach ($hariJam as $hari => $maxJam) {
                        if ($slotDitemukan) break;

                        for ($jamMulai = 1; $jamMulai <= $maxJam - $blok + 1; $jamMulai++) {
                            // Cek apakah jam 11:35 - 13:05 hari jumat (KBM akademis dilarang)
                            // Di definisi, hari Jumat KBM hanya jam 1-5 dan 6-8. Jeda ada di antara jam 5 dan 6.
                            // Jam pelajaran tidak pernah melintasi jam istirahat dalam sistem index ini.
                            // Yang penting index berurutan.
                            // TAPI: jam 4-5 jumat (sebelum sholat), jam 6-8 (setelah sholat). 
                            // Kita tidak boleh mem-blok yang melewati jeda (yaitu jamMulai=5 dengan blok=2, akan pakai jam 5 dan 6. Ini menyeberang sholat Jumat).
                            if ($hari == 'Jumat' && $jamMulai <= 5 && ($jamMulai + $blok - 1) >= 6) {
                                continue; // Menyeberang jeda sholat jumat, hindari.
                            }

                            // Cek ketersediaan
                            $bisa = true;
                            for ($i = 0; $i < $blok; $i++) {
                                $j = $jamMulai + $i;
                                if (isset($jadwalKelas[$kelas->id][$hari][$j]) || isset($jadwalGuru[$guruId][$hari][$j])) {
                                    $bisa = false;
                                    break;
                                }
                            }

                            if ($bisa) {
                                // Insert ke DB & tandai terisi
                                $inserts = [];
                                for ($i = 0; $i < $blok; $i++) {
                                    $j = $jamMulai + $i;
                                    $jadwalKelas[$kelas->id][$hari][$j] = true;
                                    $jadwalGuru[$guruId][$hari][$j] = true;
                                    
                                    $inserts[] = [
                                        'guru_id' => $guruId,
                                        'kelas_id' => $kelas->id,
                                        'subject_id' => $subjectId,
                                        'hari' => $hari,
                                        'jam_ke' => $j,
                                        'start_time' => $this->waktuKbm[$hari][$j][0],
                                        'end_time' => $this->waktuKbm[$hari][$j][1],
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ];
                                }
                                DB::table('jadwal_akademis')->insert($inserts);
                                
                                $sisaJam -= $blok;
                                $slotDitemukan = true;
                                break;
                            }
                        }
                    }

                    // Jika sangat mentok tidak ada slot berurutan, kurangi blok menjadi 1 (Pecah)
                    if (!$slotDitemukan) {
                        if ($blok > 1) {
                            $sisaJam -= 1;
                            // Coba insert 1 jam saja
                            foreach ($hariJam as $hari => $maxJam) {
                                for ($j = 1; $j <= $maxJam; $j++) {
                                    if ($hari == 'Jumat' && $j >= 4 && $j <= 5) {
                                        // Optional: Hindari menyeberang istirahat jumat jika memungkinkan
                                    }
                                    if (!isset($jadwalKelas[$kelas->id][$hari][$j]) && !isset($jadwalGuru[$guruId][$hari][$j])) {
                                        $jadwalKelas[$kelas->id][$hari][$j] = true;
                                        $jadwalGuru[$guruId][$hari][$j] = true;
                                        DB::table('jadwal_akademis')->insert([
                                            'guru_id' => $guruId,
                                            'kelas_id' => $kelas->id,
                                            'subject_id' => $subjectId,
                                            'hari' => $hari,
                                            'jam_ke' => $j,
                                            'start_time' => $this->waktuKbm[$hari][$j][0],
                                            'end_time' => $this->waktuKbm[$hari][$j][1],
                                            'created_at' => now(),
                                            'updated_at' => now(),
                                        ]);
                                        break 2;
                                    }
                                }
                            }
                        } else {
                            // Mentok total (tidak ada satupun slot yang kosong), keluar dari loop
                            $sisaJam = 0; 
                            $this->command->warn("Mentok jadwal kelas {$kelas->nama_kelas} mapel {$keyword}");
                        }
                    }
                }
            }
        }
    }

    private function seedJadwalEkskul()
    {
        $ekskulList = Ekstrakurikuler::all();
        
        $inserts = [];
        foreach ($ekskulList as $ekskul) {
            // Sesi 1: Pramuka & Olahraga (Futsal, Basket, Voli, Badminton, Paskibra, PMR)
            // Sesi 2: Seni, IT, English Club, KIR
            
            $nama = strtolower($ekskul->nama_ekskul);
            if (str_contains($nama, 'pramuka') || str_contains($nama, 'olahraga') || str_contains($nama, 'futsal') || 
                str_contains($nama, 'basket') || str_contains($nama, 'voli') || str_contains($nama, 'badminton') || 
                str_contains($nama, 'paskibra') || str_contains($nama, 'pmr')) {
                $sesi = 1;
            } else {
                $sesi = 2;
            }

            $inserts[] = [
                'pembina_id' => $ekskul->pembina_id,
                'ekskul_id' => $ekskul->id,
                'hari' => 'Sabtu',
                'sesi' => $sesi,
                'start_time' => $this->waktuEkskul[$sesi][0],
                'end_time' => $this->waktuEkskul[$sesi][1],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('jadwal_ekskul')->insert($inserts);
    }
}
