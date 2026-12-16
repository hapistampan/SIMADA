<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\TahunAjaran;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RecentAttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $this->command?->info('📅 Seeding Recent Attendance (sampai hari ini)...');

        $activeTa = TahunAjaran::where('status_aktif', true)->first()
            ?? TahunAjaran::latest()->first();

        $taId = $activeTa ? $activeTa->id : 1;

        $students = User::where('role', 'siswa')->get();
        if ($students->isEmpty()) {
            $this->command?->warn('⚠️ Tidak ada siswa.');
            return;
        }

        $startDate = Carbon::parse('2026-10-19');
        $endDate = Carbon::today(); // 2026-10-27

        $period = CarbonPeriod::create($startDate, $endDate);
        $dates = [];
        foreach ($period as $dt) {
            if ($dt->isWeekday()) {
                $dates[] = $dt->format('Y-m-d');
            }
        }

        $now = now()->format('Y-m-d H:i:s');
        $insertBatch = [];

        foreach ($dates as $dateStr) {
            // Cek apakah tanggal ini sudah ada record absensi
            $existingCount = Attendance::where('date', $dateStr)->count();
            if ($existingCount > 0) {
                // Hapus agar fresh dan konsisten
                Attendance::where('date', $dateStr)->delete();
            }

            foreach ($students as $siswa) {
                // Distribusi status: 94% hadir, 3% terlambat, 1.5% izin, 1% sakit, 0.5% alfa
                $rand = rand(1, 1000);
                if ($rand <= 930) {
                    $status = 'hadir';
                    $minute = rand(45, 74); // 06:45 - 07:14
                    $hour = $minute >= 60 ? 7 : 6;
                    $min = $minute >= 60 ? $minute - 60 : $minute;
                    $checkIn = sprintf('%02d:%02d:%02d', $hour, $min, rand(0, 59));
                    $keterangan = null;
                    $isApproved = true;
                } elseif ($rand <= 960) {
                    $status = 'terlambat';
                    $checkIn = sprintf('07:%02d:%02d', rand(16, 35), rand(0, 59));
                    $keterangan = 'Terlambat karena kendala lalu lintas';
                    $isApproved = true;
                } elseif ($rand <= 975) {
                    $status = 'izin';
                    $checkIn = null;
                    $alasan = ['Keperluan keluarga mendesak', 'Mengurus dokumen kependudukan', 'Menghadiri acara keluarga'];
                    $keterangan = $alasan[array_rand($alasan)];
                    $isApproved = true;
                } elseif ($rand <= 990) {
                    $status = 'sakit';
                    $checkIn = null;
                    $alasan = ['Demam dan flu berat', 'Sakit kepala / migrain', 'Pemeriksaan dokter / kontrol'];
                    $keterangan = $alasan[array_rand($alasan)];
                    $isApproved = true;
                } else {
                    $status = 'alfa';
                    $checkIn = null;
                    $keterangan = null;
                    $isApproved = false;
                }

                $insertBatch[] = [
                    'user_id' => $siswa->id,
                    'id_siswa' => $siswa->id_siswa,
                    'date' => $dateStr,
                    'check_in' => $checkIn,
                    'status' => $status,
                    'keterangan' => $keterangan,
                    'bukti_gambar' => null,
                    'is_approved' => $isApproved,
                    'tahun_ajaran_id' => $taId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk($insertBatch, 1000) as $chunk) {
            DB::table('attendances')->insert($chunk);
        }

        $this->command?->info('✅ Berhasil generate ' . count($insertBatch) . ' record absensi untuk tanggal ' . implode(', ', $dates));
    }
}
