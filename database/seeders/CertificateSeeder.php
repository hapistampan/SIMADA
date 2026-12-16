<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Criterion;
use App\Models\Score;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class CertificateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command?->info('🏆 Seeding Prestasi & Sertifikat Siswa...');

        // Bersihkan sertifikat lama
        Certificate::truncate();

        $students = User::where('role', 'siswa')->with('kelas')->orderBy('id')->get();
        $teachers = User::where('role', 'guru')->pluck('id')->toArray();

        if ($students->isEmpty() || empty($teachers)) {
            $this->command?->warn('⚠️ Tidak ada siswa atau guru ditemukan. Lewati seeding sertifikat.');
            return;
        }

        // Ambil siswa ranking atas / nilai prestasi tinggi untuk dipasangkan prestasi terbaik
        $prestasiCriterion = Criterion::where('name', 'like', '%prestasi%')->first();
        $topStudentIds = [];
        if ($prestasiCriterion) {
            $topStudentIds = Score::where('criterion_id', $prestasiCriterion->id)
                ->orderBy('score', 'desc')
                ->take(60)
                ->pluck('user_id')
                ->toArray();
        }

        // Jika tidak cukup, padukan dengan siswa acak
        $studentPool = !empty($topStudentIds) 
            ? $students->whereIn('id', $topStudentIds)->values()
            : $students;

        $certificatesData = [
            // ==================== NON-AKADEMIK (50 Prestasi) ====================
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Kejuaraan Futsal Pelajar SMK Tingkat Provinsi Jawa Barat',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Menjuarai kompetisi futsal pelajar tingkat provinsi dan dinobatkan sebagai Top Scorer.',
                'date' => '2026-08-20',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Pencak Silat Seni Tunggal Putra Tingkat Nasional (Kejurnas)',
                'tingkat_prestasi' => 'Nasional / Internasional',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Meraih Medali Emas pada Kejurnas Silat Remaja kategori Tunggal Baku.',
                'date' => '2026-09-14',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 2 Kejurnas Pencak Silat Kategori Tanding Kelas C Remaja',
                'tingkat_prestasi' => 'Nasional / Internasional',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Medali Perak Kejuaraan Nasional Pencak Silat Pelajar.',
                'date' => '2026-09-15',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 FLS2N Bidang Menyanyi Solo / Vokal Solo Tingkat Nasional',
                'tingkat_prestasi' => 'Nasional / Internasional',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Meraih medali emas kategori Vokal Solo Putra pada ajang FLS2N Nasional.',
                'date' => '2026-09-28',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 2 FLS2N Seni Tari Tradisional Kreasi Daerah Tingkat Provinsi',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Juara 2 Tari Tradisional Kreasi Nusantara FLS2N Jawa Barat.',
                'date' => '2026-08-25',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 O2SN Cabang Bulutangkis Tunggal Putra Tingkat Kota',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Medali Emas Tunggal Putra Olimpiade Olahraga Siswa Nasional tingkat Kota.',
                'date' => '2026-08-12',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 2 O2SN Cabang Renang 100m Gaya Bebas Tingkat Provinsi',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Medali Perak Cabor Renang 100m Gaya Bebas O2SN SMK.',
                'date' => '2026-08-16',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Lomba Kreasi Baris Berbaris (LKBB) Paskibra Tingkat Provinsi',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Membawa kontingen Paskibra sekolah meraih Juara Umum LKBB Jawa Barat.',
                'date' => '2026-09-05',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Komandan Peleton (Danton) Terbaik LKBB Paskibraka Tingkat Provinsi',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Penghargaan Danton Terbaik Tingkat Provinsi LKBB Pelajar.',
                'date' => '2026-09-05',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Musabaqah Tilawatil Qur\'an (MTQ) Antar Pelajar Tingkat Kabupaten',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Juara 1 Cabang Tilawah Remaja pada ajang MTQ Pelajar.',
                'date' => '2026-07-28',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 2 MTQ Cabang Hifdzil Qur\'an 5 Juz Pelajar Tingkat Kota',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Juara 2 Hifdzil Quran 5 Juz kategori SMK se-Kota.',
                'date' => '2026-07-29',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 2 National Youth Robotic Competition Line Follower Micro',
                'tingkat_prestasi' => 'Nasional / Internasional',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Medali Perak Kompetisi Robotik Nasional kategori Line Follower Micro Analog.',
                'date' => '2026-09-22',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 3 Kompetisi Sumo Robot Pelajar Tingkat Nasional',
                'tingkat_prestasi' => 'Nasional / Internasional',
                'peringkat' => 'Juara 3',
                'description' => 'Peringkat: Juara 3 - Medali Perunggu Sumo Robot RC 3Kg Nasional Robotic Challenge.',
                'date' => '2026-09-23',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Pertolongan Pertama PMR Wira Tingkat Kota',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Juara 1 Pertolongan Pertama pada Jumpa Bakti Gembira (JUMBARA) PMR.',
                'date' => '2026-08-30',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Penghargaan Pramuka Garuda Berprestasi Kwarda Jawa Barat',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Anugerah Pramuka Garuda Berprestasi Golongan Penegak Tingkat Daerah.',
                'date' => '2026-08-14',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Turnamen E-Sport MLBB Pelajar SMK Regional Jawa Barat',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Kapten tim Juara 1 Turnamen Mobile Legends Antar Pelajar SMK Se-Jabar.',
                'date' => '2026-10-02',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 2 Desain Poster Lingkungan Hidup FLS2N Tingkat Provinsi',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Karya poster digital terbaik ke-2 FLS2N tingkat Provinsi Jawa Barat.',
                'date' => '2026-08-26',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Debat Bahasa Indonesia Antar SMA/SMK Tingkat Kota',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - First Speaker dan Juara 1 Lomba Debat Bahasa Indonesia Pelajar.',
                'date' => '2026-09-18',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 3 Lomba Solo Gitar Akustik FLS2N Tingkat Provinsi',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 3',
                'description' => 'Peringkat: Juara 3 - Penampil Solo Gitar Klasik / Akustik FLS2N Tingkat Provinsi.',
                'date' => '2026-08-25',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Basket 3x3 Pelajar SMK Cup Tingkat Sekolah / Kecamatan',
                'tingkat_prestasi' => 'Sekolah / Kecamatan',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Juara 1 Turnamen Basket 3x3 Antar Kelas dan Sekolah Binaan.',
                'date' => '2026-10-10',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 2 Turnamen Bola Voli Pelajar Antar SMK Se-Kecamatan',
                'tingkat_prestasi' => 'Sekolah / Kecamatan',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Runner up Turnamen Voli Putra Hari Olahraga Nasional.',
                'date' => '2026-09-09',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Lomba Fotografi Jurnalistik Pelajar Tingkat Kota',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Karya foto human interest bertema "Semangat Vokasi Muda".',
                'date' => '2026-09-20',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 2 Lomba Video Kreatif Edukasi Keselamatan Kerja K3',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Video edukasi budaya safety bengkel mesin di lingkungan SMK.',
                'date' => '2026-10-05',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Kaligrafi Seni Islam Tingkat Kabupaten',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Juara 1 Seni Kaligrafi Khat Naskhi dan Diwani.',
                'date' => '2026-07-31',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Kejuaraan Taekwondo Antar Pelajar Kategori Kyorugi',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Medali Emas Taekwondo Under 58kg Putra Kejurkot Pelajar.',
                'date' => '2026-08-18',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 3 Kejuaraan Karate Antar Dojang Se-Jawa Barat',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 3',
                'description' => 'Peringkat: Juara 3 - Medali Perunggu Kumite Putra Kejurda Pelajar Jabar.',
                'date' => '2026-09-08',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 2 Catur Cepat Pelajar SMK Tingkat Kabupaten',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Juara 2 Turnamen Catur Cepat 15 Menit Remaja.',
                'date' => '2026-08-22',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Festival Monolog Teater Pelajar Tingkat Kota',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Aktor Monolog Terbaik Festival Seni Teater Remaja Kota.',
                'date' => '2026-09-12',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 2 Lomba Puisi Religi Antar Pelajar Tingkat Sekolah / Kecamatan',
                'tingkat_prestasi' => 'Sekolah / Kecamatan',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Lomba Cipta & Baca Puisi Peringatan Maulid Nabi.',
                'date' => '2026-10-06',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Festival Band Akustik Pelajar Tingkat Kota',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Juara 1 Festival Musik Akustik Pelajar Anti Narkoba.',
                'date' => '2026-09-19',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 2 Lomba Stand Up Comedy Edukatif Antar Kelas',
                'tingkat_prestasi' => 'Sekolah / Kecamatan',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Runner up Stand Up Comedy Pekan Kreativitas Siswa.',
                'date' => '2026-10-12',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Lomba Karya Inovasi Daur Ulang Sampah Plastik',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Inovasi paving block dari limbah plastik botol daur ulang.',
                'date' => '2026-09-25',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 English Debate Championship Tingkat Wilayah',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Champion & Best Speaker Wilayah Priangan Barat.',
                'date' => '2026-09-29',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 2 Lomba Pidato Bahasa Arab Pelajar Tingkat Kota',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Juara 2 Muhadharah Bahasa Arab Semarak Tahun Baru Hijriyah.',
                'date' => '2026-07-30',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Lomba Paduan Suara Harmoni Kebangsaan',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Paduan Suara Juara 1 Festival Lagu Nasional & Daerah.',
                'date' => '2026-08-15',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 3 Tenis Meja Ganda Putra Antar SMK Se-Kecamatan',
                'tingkat_prestasi' => 'Sekolah / Kecamatan',
                'peringkat' => 'Juara 3',
                'description' => 'Peringkat: Juara 3 - Medali Perunggu Turnamen Tenis Meja Pelajar.',
                'date' => '2026-09-11',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Lomba Desain Logo Kreatif HUT Sekolah',
                'tingkat_prestasi' => 'Sekolah / Kecamatan',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Desain logo terpilih sebagai logo resmi Milad SMK Darul Amal.',
                'date' => '2026-08-05',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 2 Lomba Cerdas Cermat Kewarganegaraan Empat Pilar',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Runner up LCC Sosialisasi 4 Pilar MPR RI Tingkat Kota.',
                'date' => '2026-08-28',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Lomba Tahfidz Juz 30 Tingkat Sekolah',
                'tingkat_prestasi' => 'Sekolah / Kecamatan',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Hafalan juz 30 lancar tanpa cela tajwid dan makhraj.',
                'date' => '2026-08-02',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 2 Lomba Tari Saman Antar Sanggar Pelajar',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Penari Ratoh Jaroe Juara 2 Festival Kebudayaan Pelajar.',
                'date' => '2026-09-02',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Lomba Story Telling Bahasa Inggris Tingkat Kota',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Juara 1 English Story Telling membawakan cerita rakyat nusantara.',
                'date' => '2026-09-17',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 3 Short Movie Dokumenter Budaya Lokal Tingkat Provinsi',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 3',
                'description' => 'Peringkat: Juara 3 - Produser film dokumenter pengrajin logam tradisional.',
                'date' => '2026-09-24',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Wall Magazine / Mading 3D Kreatif Pelajar',
                'tingkat_prestasi' => 'Sekolah / Kecamatan',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Mading 3 dimensi tema "Industri 4.0 dan Masa Depan Vokasi".',
                'date' => '2026-08-10',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 2 Kejuaraan Sepak Takraw Antar Sekolah Kejuruan',
                'tingkat_prestasi' => 'Sekolah / Kecamatan',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Posisi Tekong regu takraw runner-up turnamen antarkelas.',
                'date' => '2026-09-06',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Lomba Desain Maskot Kejuruan SMK',
                'tingkat_prestasi' => 'Sekolah / Kecamatan',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Karya maskot si Otomesin dinobatkan sebagai maskot jurusan TMI.',
                'date' => '2026-08-08',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Peserta Terpilih Jambore Pramuka Daerah Jawa Barat',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Peserta',
                'description' => 'Peringkat: Peserta - Utusan Kwarcab pada Jambore Daerah Penegak Jawa Barat.',
                'date' => '2026-07-22',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Peserta Terpilih Raimuna Nasional XII Gerakan Pramuka',
                'tingkat_prestasi' => 'Nasional / Internasional',
                'peringkat' => 'Peserta',
                'description' => 'Peringkat: Peserta - Delegasi Kwartir Nasional pada perhelatan Raimuna Nasional.',
                'date' => '2026-08-19',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Senam Kebugaran Jasmani Antar Kelas',
                'tingkat_prestasi' => 'Sekolah / Kecamatan',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Regu senam aerobik terbaik Pekan Olahraga Sekolah.',
                'date' => '2026-09-10',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 2 Desain Kemasan Produk UMKM Kreatif Pelajar',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Packaging design produk unggulan bazar kewirausahaan PKK.',
                'date' => '2026-10-08',
            ],
            [
                'type' => 'non-akademik',
                'title' => 'Juara 1 Lomba Yel-Yel Paskibra Semarak Kemerdekaan',
                'tingkat_prestasi' => 'Sekolah / Kecamatan',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Yel-yel terbaik dan terkompak peringatan HUT RI ke-81.',
                'date' => '2026-08-17',
            ],

            // ==================== AKADEMIK (15 Prestasi) ====================
            [
                'type' => 'akademik',
                'title' => 'Juara 1 Lomba Kompetensi Siswa (LKS) SMK Tingkat Nasional Bidang CNC Milling',
                'tingkat_prestasi' => 'Nasional / Internasional',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Medali Emas LKS Tingkat Nasional ke-34 Bidang CNC Milling & Pemrograman G-Code.',
                'date' => '2026-09-10',
            ],
            [
                'type' => 'akademik',
                'title' => 'Juara 1 LKS SMK Tingkat Provinsi Bidang Accounting / Akuntansi',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Juara 1 LKS Akuntansi dan Keuangan Lembaga Jawa Barat.',
                'date' => '2026-08-14',
            ],
            [
                'type' => 'akademik',
                'title' => 'Juara 2 LKS SMK Tingkat Nasional Bidang Computerized Accounting (MYOB)',
                'tingkat_prestasi' => 'Nasional / Internasional',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Medali Perak LKS Nasional Bidang Komputer Akuntansi Terapan.',
                'date' => '2026-09-11',
            ],
            [
                'type' => 'akademik',
                'title' => 'Juara 2 LKS SMK Tingkat Provinsi Bidang Industrial Automation & PLC',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Medali Perak LKS Jawa Barat Bidang Otomasi Industri dan Mekatronika.',
                'date' => '2026-08-15',
            ],
            [
                'type' => 'akademik',
                'title' => 'Juara 1 LKS SMK Tingkat Kota Bidang Mechanical Engineering CAD',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Juara 1 Desain Teknik Manufaktur dengan software Autodesk Inventor.',
                'date' => '2026-08-01',
            ],
            [
                'type' => 'akademik',
                'title' => 'Juara 3 LKS SMK Tingkat Provinsi Bidang Welding SMAW/GMAW',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 3',
                'description' => 'Peringkat: Juara 3 - Medali Perunggu Pengelasan Pelajar Tingkat Jawa Barat.',
                'date' => '2026-08-16',
            ],
            [
                'type' => 'akademik',
                'title' => 'Juara 1 Lomba Karya Tulis Ilmiah Remaja (LKIR) Terapan Tingkat Provinsi',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Karya ilmiah: Efisiensi Energi Mesin Bubut Konvensional Menggunakan Inverter VFD.',
                'date' => '2026-09-18',
            ],
            [
                'type' => 'akademik',
                'title' => 'Juara 2 Olimpiade Matematika Terapan SMK Tingkat Provinsi',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Medali Perak Olimpiade Matematika Terapan Vokasi.',
                'date' => '2026-08-27',
            ],
            [
                'type' => 'akademik',
                'title' => 'Juara 3 Olimpiade Fisika Terapan SMK Tingkat Kota',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 3',
                'description' => 'Peringkat: Juara 3 - Juara 3 Cepat Tepat Fisika Terapan Mekanika & Listrik.',
                'date' => '2026-08-20',
            ],
            [
                'type' => 'akademik',
                'title' => 'Juara 1 English Speech Competition Antar Pelajar SMK Tingkat Kota',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Best Speaker tema "Vocational Education in the Digital Era".',
                'date' => '2026-09-04',
            ],
            [
                'type' => 'akademik',
                'title' => 'Juara 2 Lomba Spreadsheet & Financial Modeling Pelajar Se-Jabar',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Kemahiran formula excel keuangan dan visualisasi dashboard.',
                'date' => '2026-09-16',
            ],
            [
                'type' => 'akademik',
                'title' => 'Juara 1 Cerdas Cermat Akuntansi Pajak Tingkat Kota',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Tim Juara 1 Tax Knowledge Competition Kanwil DJP.',
                'date' => '2026-08-11',
            ],
            [
                'type' => 'akademik',
                'title' => 'Juara 2 LKS SMK Tingkat Kota Bidang Pemesinan Bubut & Frais',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Presisi tinggi pengerjaan poros bertingkat dan roda gigi.',
                'date' => '2026-08-02',
            ],
            [
                'type' => 'akademik',
                'title' => 'Juara 1 Lomba Inovasi Teknologi Tepat Guna Mesin Pengupas Gabah Mini',
                'tingkat_prestasi' => 'Provinsi / Kota',
                'peringkat' => 'Juara 1',
                'description' => 'Peringkat: Juara 1 - Inovasi mesin pascapanen karya siswa bengkel manufaktur.',
                'date' => '2026-09-27',
            ],
            [
                'type' => 'akademik',
                'title' => 'Juara 2 Olimpiade Sains Terapan Nasional Bidang Kimia Industri',
                'tingkat_prestasi' => 'Nasional / Internasional',
                'peringkat' => 'Juara 2',
                'description' => 'Peringkat: Juara 2 - Medali Perak Pengujian Mutu dan Analisis Kimia Bahan.',
                'date' => '2026-09-21',
            ],
        ];

        $studentCount = $studentPool->count();
        $teacherCount = count($teachers);
        $insertedCount = 0;

        foreach ($certificatesData as $idx => $item) {
            $student = $studentPool[$idx % $studentCount];
            $guruId = $teachers[$idx % $teacherCount];

            $point = Certificate::getPrestasiScoreWeight($item['tingkat_prestasi'], $item['peringkat']);
            $code = sprintf('CERT-%s-%04d', date('Ymd', strtotime($item['date'])), $idx + 1);

            Certificate::create([
                'siswa_id' => $student->id,
                'guru_id' => $guruId,
                'type' => $item['type'],
                'tingkat_prestasi' => $item['tingkat_prestasi'],
                'peringkat' => $item['peringkat'],
                'point' => $point,
                'title' => $item['title'],
                'description' => $item['description'],
                'bukti_gambar' => null,
                'issued_at' => $item['date'],
                'certificate_code' => $code,
            ]);

            $insertedCount++;
        }

        $nonAkademikCount = Certificate::where('type', 'non-akademik')->count();
        $akademikCount = Certificate::where('type', 'akademik')->count();

        $this->command?->info("✅ Berhasil membuat {$insertedCount} sertifikat prestasi!");
        $this->command?->info("   - Non-Akademik: {$nonAkademikCount}");
        $this->command?->info("   - Akademik    : {$akademikCount}");
    }
}
