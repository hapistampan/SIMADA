# Product Requirements Document (PRD)
## Sistem Informasi Presensi Siswa, Akademik Terpadu, & SPK SMART Multi-Tier
### SMK Darul Amal Indramayu

---

### Informasi Dokumen
| Atribut | Keterangan |
| :--- | :--- |
| **Nama Produk** | Sistem Informasi Presensi, Akademik, & SPK SMART (Siswa-App) |
| **Instansi Pengguna** | SMK Darul Amal Indramayu |
| **Versi Dokumen** | 2.5 (Production Release) |
| **Status Dokumen** | Disetujui / Implementasi Selesai (*Production Ready*) |
| **Tech Stack Utama** | Laravel 11 (PHP 8.3), MySQL 8.0, Blade, Tailwind CSS, Alpine.js, Maatwebsite Excel, Google Gemini Interactions API |
| **Penulis / Pemilik** | Tim Pengembang Sistem Informasi Sekolah & BKK SMK Darul Amal |

---

## 1. Executive Summary & Latar Belakang

### 1.1 Latar Belakang Masalah
SMK Darul Amal Indramayu merupakan lembaga pendidikan kejuruan yang membina dua program keahlian utama:
1. **AKL (Akuntansi dan Keuangan Lembaga)**
2. **TMI (Teknik Mekanik Industri)**

Sebelum sistem ini dibangun, sekolah menghadapi sejumlah tantangan operasional dan manajerial:
- **Presensi Manual & Rawan Manipulasi:** Proses presensi harian siswa mengandalkan lembaran kertas absen konvensional yang memakan waktu jam pelajaran, rentan hilang, lambat direkap, dan sulit diverifikasi secara *real-time*.
- **Subjektivitas Penentuan Siswa Terbaik:** Pemilihan siswa berprestasi dan peraih beasiswa atau penghargaan seringkali hanya didasarkan pada nilai rapor akademis semata, mengabaikan aspek kedisiplinan (kehadiran), keaktifan ekstrakurikuler, dan rekam jejak prestasi kejuaraan non-akademik.
- **Ketiadaan Pemetaan Karir BKK (Bursa Kerja Khusus):** Siswa tingkat akhir (Kelas XII) membutuhkan rekomendasi penyaluran industri yang objektif dan berbasis data kinerja holistik, baik untuk penempatan kerja di Dunia Usaha / Dunia Industri (DUDI), magang industri lanjutan, maupun rekomendasi jalur prestasi perguruan tinggi (SNBP/Beasiswa).

### 1.2 Visi & Tujuan Produk
Membangun ekosistem tata kelola akademik digital terpadu yang menggabungkan:
1. **Presensi Cerdas Berbasis Kartu Pelajar QR:** Otomasi absensi dengan enkripsi token dan verifikasi instan.
2. **Sistem Pendukung Keputusan (SPK) Berbasis Metode SMART (*Simple Multi-Attribute Rating Technique*):** Evaluasi kinerja siswa berbasis pembobotan multi-kriteria transparan.
3. **Arsitektur Pemeringkatan Multi-Tier:** Pemisahan ranking per kelas, per konsentrasi keahlian (jurusan), per angkatan, hingga puncaknya **Juara Umum Calon Lulusan (Khusus Kelas 12)** dengan sistem rekomendasi bimbingan karir BKK otomatis.
4. **Buku Rapor Siswa & Pelaporan Eksekutif Standar Kedinasan:** Rapor terpadu per siswa serta modul pelaporan cetak formal bagi Kepala Sekolah.
5. **Asisten Kecerdasan Buatan (AI Chatbot) Kontekstual:** Didukung LLM Google Gemini dengan *system prompt* dinamis yang terhubung langsung ke basis data sekolah.

---

## 2. Pengguna Sistem & Role-Based Access Control (RBAC)

Sistem membagi hak akses ke dalam 4 peran (*roles*) dengan batasan keamanan ketat:

```mermaid
flowchart TD
    Auth([Login Multi-Role]) --> Router{Role Router}
    Router -->|admin| AdminModule[Panel Administrator]
    Router -->|guru| GuruModule[Panel Guru & Pengajar]
    Router -->|siswa| SiswaModule[Portal Siswa Mandiri]
    Router -->|kepala_sekolah| KepsekModule[Dashboard Eksekutif Kepala Sekolah]

    AdminModule --> MasterData[Master Data & Tahun Ajaran]
    AdminModule --> SpkEngine[Engine SPK SMART & Sync Excel]
    AdminModule --> UserMgmt[Manajemen Pengguna & Cetak ID Card]

    GuruModule --> QrScanner[Scanner Presensi QR]
    GuruModule --> InputNilai[Input Nilai Mapel & Ekskul]
    GuruModule --> VerifSertif[Rubrik & Verifikasi Prestasi]

    SiswaModule --> SiswaCard[Kartu Pelajar Digital & QR]
    SiswaModule --> SiswaRank[Lihat Ranking & Rekomendasi Karir]
    SiswaModule --> SiswaRapor[Akses Buku Rapor Terpadu]

    KepsekModule --> KepsekAnalytics[Trend & Distribusi Absensi]
    KepsekModule --> KepsekLaporan[Cetak Laporan Kedinasan Nilai & Prestasi]
```

### 2.1 Matriks Wewenang & Hak Akses
| Modul / Kemampuan | Admin | Guru | Siswa | Kepala Sekolah |
| :--- | :---: | :---: | :---: | :---: |
| **Kelola Master Pengguna (Siswa, Guru, Kepsek)** |  Full |  Read-Only |  Profile Sendiri |  Read-Only |
| **Cetak Kartu Pelajar (ID Card + QR Code)** |  Ya |  Tidak |  Tampil Digital |  Tidak |
| **Kelola Kriteria & Bobot SPK SMART** |  Ya |  Tidak |  Tidak |  Read-Only |
| **Eksekusi Perhitungan & Reset SPK SMART** |  Ya |  Tidak |  Tidak |  Read-Only |
| **Import Multi-Sheet Excel Data Nilai Fix** |  Ya |  Tidak |  Tidak |  Tidak |
| **Scan Presensi QR Siswa** |  Lihat Log |  Eksekusi Scan |  Kirim Izin |  Lihat Log |
| **Persetujuan / Penolakan Izin Absensi** |  Ya |  Ya |  Tidak |  Tidak |
| **Input & Penguncian Nilai Mata Pelajaran** |  Tidak |  Ya |  Tidak |  Tidak |
| **Input & Validasi Sertifikat Prestasi** |  Tidak |  Ya |  Upload Bukti |  Read-Only |
| **Lihat Rapor Terpadu Siswa** |  Semua Siswa |  Siswa Kelasnya |  Milik Sendiri |  Semua Siswa |
| **Cetak Laporan Formal Kedinasan (PDF/Excel)** |  Tidak |  Export Absen |  Cetak Rapor |  Semua Laporan |
| **Konsultasi AI Chatbot (Gemini)** |  Konteks Admin |  Konteks Guru |  Konteks Siswa |  Konteks Manajerial |

---

## 3. Spesifikasi Kebutuhan Fungsional (Functional Requirements)

### 3.1 Modul 1: Manajemen Master Data Akademik
1. **Tahun Ajaran & Semester:** Pengaturan tahun ajaran aktif (contoh: `2026/2027`) beserta semester ganjil/genap. Hanya satu tahun ajaran yang berstatus aktif dalam satu waktu.
2. **Program Keahlian (Jurusan):**
   - Kode: `AKL` | Nama: Akuntansi dan Keuangan Lembaga
   - Kode: `TMI` | Nama: Teknik Mekanik Industri
3. **Rombongan Belajar (Kelas):**
   - Struktur penamaan terstandarisasi: `{Tingkat}.{Paralel} {Jurusan}`
   - Total 18 Kelas aktif: 
     - Tingkat 10: `X.1 AKL`, `X.2 AKL`, `X.3 AKL`, `X.1 TMI`, `X.2 TMI`, `X.3 TMI`
     - Tingkat 11: `XI.1 AKL`, `XI.2 AKL`, `XI.3 AKL`, `XI.1 TMI`, `XI.2 TMI`, `XI.3 TMI`
     - Tingkat 12: `XII.1 AKL`, `XII.2 AKL`, `XII.3 AKL`, `XII.1 TMI`, `XII.2 TMI`, `XII.3 TMI`
4. **Mata Pelajaran & Ekstrakurikuler:** Pengelolaan daftar mata pelajaran, KKM (Kriteria Ketuntasan Minimal = 75), dan unit kegiatan ekskul (Pramuka, PMR, Paskibra, Futsal, Rohis, IT Club, Musik, dll).
5. **Jadwal Pelajaran Terstruktur:** Pemetaan jadwal harian per kelas, mencakup jam mulai, jam selesai, guru pengampu, dan ruang kelas.

---

### 3.2 Modul 2: Presensi Cerdas & Kartu Pelajar Digital (QR Scanner)
1. **Kartu Pelajar Terintegrasi:**
   - Sistem men-generate ID Siswa unik 10-digit (contoh: `1000000018`).
   - Kartu pelajar fisik dapat dicetak langsung dari sistem dengan format standar kartu ID (dilengkapi logo SMK Darul Amal, identitas siswa, pasfoto, dan QR Code).
2. **Dual Mode Scanning:**
   - **Mode Kamera Web / Perangkat Pintar:** Menggunakan pustaka scanner visual kamera langsung pada browser guru.
   - **Mode USB Hardware Scanner:** Input otomatis pada kolom pemindaian cepat dengan *throttling debounce* untuk mencegah dobel pemindaian.
3. **Logika Validasi Jam Masuk & Keterlambatan:**
   - Jadwal masuk standar: Pukul `07:00:00 WIB`.
   - Presensi sebelum atau sama dengan pukul 07:00 tercatat sebagai **Hadir**.
   - Presensi setelah pukul 07:00 tercatat otomatis sebagai **Terlambat**.
   - Siswa yang tidak memindai hingga batas akhir hari pembelajaran otomatis dikompilasi sebagai **Alfa (Tanpa Keterangan)**.
4. **Pengajuan Izin & Sakit Online:**
   - Siswa dapat mengunggah surat izin orang tua atau surat keterangan dokter melalui portal siswa.
   - Guru memiliki panel persetujuan (*Approve / Reject*) terhadap permohonan yang masuk.

---

### 3.3 Modul 3: Engine SPK SMART Multi-Tier (Core Innovation)

#### A. Kriteria & Pembobotan Standar SPK SMART
Sistem menggunakan 4 pilar kriteria evaluasi komprehensif:

| Kode | Kriteria | Sifat (Type) | Bobot Asli ($w_j$) | Bobot Normalisasi ($W_j$) | Sumber Data Mentah (*Raw Score*) |
| :---: | :--- | :---: | :---: | :---: | :--- |
| **C1** | **Nilai Akademik** | Benefit | 40% | $0.40$ | Rata-rata nilai rapor seluruh mata pelajaran (Skala 0–100) |
| **C2** | **Kehadiran Siswa** | Benefit | 25% | $0.25$ | Persentase rekapitulasi kehadiran efektif (Skala 0–100%) |
| **C3** | **Poin Prestasi** | Benefit | 25% | $0.25$ | Akumulasi bobot sertifikat lomba / nilai dari tabel sinkronisasi |
| **C4** | **Ekstrakurikuler** | Benefit | 10% | $0.10$ | Jumlah dan keaktifan keikutsertaan ekskul (Skala poin 0–100) |
| **TOTAL** | | | **100%** | **1.00** | |

#### B. Formulasi Matematis Metode SMART
1. **Normalisasi Bobot Kriteria:**
   $$W_j = \frac{w_j}{\sum_{k=1}^{m} w_k}$$
   *Karena total bobot kriteria telah terkalibrasi menjadi 100, maka $\sum w_k = 100$.*

2. **Perhitungan Nilai Utilitas Kriteria (Utility Function):**
   Untuk kriteria bertipe **Benefit** (semakin besar semakin baik):
   $$u_i(A_j) = \frac{C_{\text{out}} - C_{\min}}{C_{\max} - C_{\min}}$$
   Untuk kriteria bertipe **Cost** (semakin kecil semakin baik):
   $$u_i(A_j) = \frac{C_{\max} - C_{\text{out}}}{C_{\max} - C_{\min}}$$
   *Catatan Khusus:* Jika dalam satu rombel nilai maksimum sama dengan nilai minimum ($C_{\max} \le C_{\min}$), fungsi utilitas menghasilkan nilai mutlak $1.0$.

3. **Perhitungan Nilai Akhir Total (Final Score):**
   $$u(A_j) = \sum_{j=1}^{m} W_j \cdot u_i(A_j)$$
   Nilai akhir kemudian dikonversikan ke skala 0–100 dengan presisi dua desimal:
   $$\text{Final Score} = \text{round}\left( u(A_j) \times 100, \, 2 \right)$$

```mermaid
flowchart LR
    Raw[Raw Scores Siswa] --> MinMax["Cari C_max & C_min per Kelas"]
    MinMax --> Utility["Hitung Nilai Utilitas u(A_j)"]
    Weights["Bobot Kriteria C1..C4"] --> Norm["Normalisasi Bobot W_j"]
    Utility & Norm --> Sum["Kalkulasi Final Score SMART: Σ (W_j × Utility) × 100"]
    Sum --> Tier1["Tier 1: Rank Per Kelas (1-20)"]
    Sum --> Tier2["Tier 2: Rank Per Jurusan & Tingkat (1-60)"]
    Sum --> Tier3["Tier 3: Rank Per Angkatan (1-120)"]
    Sum --> Tier4["Tier 4: Juara Umum Kelas 12 (1-120)"]
    Tier4 --> BKK["Engine Rekomendasi Karir & BKK"]
```

#### C. Arsitektur Pemeringkatan Multi-Tier
Sistem tidak lagi mencampur seluruh tingkatan kelas dalam satu papan ranking global, melainkan membaginya ke dalam 4 tingkatan terstruktur:
1. **Tier 1 — Peringkat Per Kelas (`rank_kelas`):** Menentukan juara 1 s.d. 20 di masing-masing dari 18 kelas paralel.
2. **Tier 2 — Peringkat Per Jurusan pada Tingkat (`rank_jurusan_tingkat`):** Membandingkan siswa di jurusan dan angkatan yang sama (contoh: Juara AKL Tingkat 10, Juara TMI Tingkat 12).
3. **Tier 3 — Peringkat Per Angkatan (`rank_tingkat`):** Menentukan ranking siswa dalam satu tahun angkatan penuh (Angkatan 10, Angkatan 11, atau Angkatan 12).
4. **Tier 4 — Juara Umum Calon Lulusan (Khusus Kelas 12) & Bimbingan Karir BKK (`rank_juara_umum`):**
   - Khusus mengisolasi 120 siswa Kelas 12 (XII AKL dan XII TMI).
   - Menghubungkan skor SMART dengan **Aturan Keputusan Rekomendasi Karir BKK**:

| Peringkat Juara Umum | Syarat Tambahan | Rekomendasi Bimbingan Karir & Bursa Kerja Khusus |
| :---: | :--- | :--- |
| **Top 1 – 5** | Nilai Tertinggi Sekolah | **Prioritas Utama BKK:** Rekomendasi Industri Unggulan / Jalur Prestasi PTN (SNBP) |
| **Top 6 – 20** | Performa Sangat Baik | **Rekomendasi Penempatan Kerja:** Industri Mitra (DUDI) Unggulan & Program Magang Lanjutan |
| **Top 21 – 50** | Nilai Akademik $\ge 85$ | **Rekomendasi Studi Lanjut:** Perguruan Tinggi Negeri / Beasiswa Ikatan Dinas |
| **Top 21 – 50** | Nilai Akademik $< 85$ | **Rekomendasi Penyaluran Kerja:** BKK Mandiri / Pelatihan Sertifikasi Kompetensi Profesi |
| **Peringkat > 50** | Poin Prestasi $\ge 70$ | **Rekomendasi Jalur Portofolio:** Penyaluran Keahlian Praktis & Wirausaha Kreatif Mandiri |
| **Peringkat > 50** | Poin Prestasi $< 70$ | **Program Pembinaan Kesiapan Kerja:** Pelatihan Uji Kompetensi & Sertifikasi BNSP (BKK) |

---

### 3.4 Modul 4: Integrasi Data Excel Multi-Sheet & Data Mentah Terpadu
Untuk memenuhi kebutuhan pengolahan data riil sekolah dari dokumen *Data Nilai Fix.xlsx*:
1. **Multi-Sheet Reading Engine:** Membaca file workbook secara otomatis melintasi seluruh nama sheet rombel (`X.1 AKL`, `X.2 AKL`, ..., `XII.3 TMI`).
2. **Kolom Ekstraksi Terstandarisasi:**
   - `NIS` $\rightarrow$ Dipetakan ke identitas unik siswa
   - `Nama Siswa` $\rightarrow$ Sinkronisasi nama lengkap
   - `Kelas` & `Jurusan` $\rightarrow$ Parsing otomatis tingkat angkatan (10, 11, 12)
   - `Rata-Rata` $\rightarrow$ Disimpan ke `rata_rata_nilai`
   - `Kehadiran (%)` $\rightarrow$ Disimpan ke `persentase_kehadiran`
   - `Prestasi (Poin)` $\rightarrow$ Disimpan ke `poin_prestasi`
3. **Penyimpanan Terisolasi (`smart_raw_scores`):** Memastikan proses kalkulasi SPK dapat dilakukan berulang kali dalam milidetik tanpa membebani tabel transaksional harian.

---

### 3.5 Modul 5: Rubrik Poin Prestasi & Verifikasi Sertifikat
Setiap sertifikat atau bukti kejuaraan yang diajukan siswa dikonversikan menjadi bobot poin baku secara otomatis melalui model observer [`Certificate.php`](file:///c:/laragon/www/absen-siswa/app/Models/Certificate.php):

| Tingkat Lomba / Kejuaraan | Peringkat Juara | Nilai Bobot Poin |
| :--- | :--- | :---: |
| **Nasional / Internasional** | Juara 1 / Medali Emas | **100** |
| **Nasional / Internasional** | Juara 2 / Medali Perak | **90** |
| **Nasional / Internasional** | Juara 3 / Medali Perunggu | **80** |
| **Nasional / Internasional** | Peserta / Kontingen Resmi | **50** |
| **Provinsi / Kota** | Juara 1 | **75** |
| **Provinsi / Kota** | Juara 2 | **65** |
| **Provinsi / Kota** | Juara 3 | **55** |
| **Provinsi / Kota** | Peserta | **35** |
| **Sekolah / Kecamatan** | Juara 1 | **50** |
| **Sekolah / Kecamatan** | Juara 2 | **40** |
| **Sekolah / Kecamatan** | Juara 3 | **30** |
| **Sekolah / Kecamatan** | Peserta | **20** |

---

### 3.6 Modul 6: Rapor Terpadu & Pelaporan Cetak Kedinasan
1. **Rapor Komprehensif Satu Lembar Terpadu:** Menggabungkan 4 dimensi penilaian:
   - Capaian Akademik (Daftar seluruh nilai mata pelajaran, KKM, predikat A/B/C/D, status ketuntasan).
   - Log Rekapitulasi Presensi (Jumlah Hadir, Terlambat, Sakit, Izin, Alfa, dan riwayat 20 absensi terakhir).
   - Rekam Jejak Prestasi & Sertifikat Resmi (Foto bukti piagam, tanggal terbit, nomor sertifikat).
   - Hasil Evaluasi SPK SMART (Skor Utilitas akhir, bobot kriteria, peringkat kelas, angkatan, dan juara umum).
2. **Cetak Kedinasan Resmi:** Dilengkapi Kop Surat Resmi SMK Darul Amal, titimangsa otomatis, serta kolom tanda tangan Wali Kelas dan Kepala Sekolah.
3. **Ekspor File:** Tersedia ekspor file `.xls` (Microsoft Excel) dan dialog cetak instan ke PDF melalui browser.

---

### 3.7 Modul 7: Asisten AI Cerdas Terintegrasi (Google Gemini)
1. **Dynamic System Context Injection:** Saat pengguna membuka widget percakapan AI, sistem secara dinamis menyusun prompt sistem yang memuat data riil pengguna (kelas, perolehan nilai, ranking SMART, rekap absensi, jadwal aktif).
2. **Multi-Role Behavior Adaptation:**
   - Untuk Siswa: Berperan sebagai konselor bimbingan karir dan tutor belajar ramah.
   - Untuk Guru: Berperan sebagai asisten kurikulum dan analisis ketuntasan siswa.
   - Untuk Admin/Kepsek: Berperan sebagai analis kebijakan manajerial dan statistik sekolah.
3. **Graceful Fallback Mode:** Jika `GEMINI_API_KEY` belum terisi atau kuota API tercapai, sistem secara otomatis beralih ke engine fallback cerdas berbasis database lokal tanpa memunculkan error 500 ke antarmuka pengguna.

---

## 4. Standar Desain Antarmuka (UI/UX Zero-Slop Architecture)

Mengacu pada arahan desain *Taste*, *UI/UX Pro Max*, dan *Ponytail*:

```
Palette Tokens SMK Darul Amal:
├── Background      : #f8fafc (Slate 50) / Dark: #0f172a
├── Surface Dark    : #0f294a (Heritage Navy Institutional)
├── Primary Accent  : #1e40af (Deep Royal Navy)
├── Secondary       : #15803d (Forest Emerald - Attendance & Success)
├── Warning/Award   : #b45309 (Warm Amber - Ranking & Trophies)
├── Medical Status  : #0284c7 (Sky Blue - Sick Leaves)
├── Danger          : #dc2626 (Crimson - Alfa & Violations)
└── Border Line     : #e2e8f0 (Slate 200 Crisp Solid Borders)
```

### 4.1 Prinsip Desain Utama
1. **Pemberantasan Total Warna "AI Slop":** Tidak ada gradien ungu neon (`#4f46e5`, `#6366f1`, `#7c3aed`, `#ec4899`), tidak ada gelembung dekoratif blur `filter: blur-3xl`, dan tidak ada efek kartu kaca *glassmorphism* berlebihan.
2. **Tipografi & Skalabilitas:** Menggunakan *font family* tegas (Plus Jakarta Sans / Inter) dengan angka bertipe tabular (`tabular-nums`) pada seluruh tabel nilai dan skor utilitas SPK.
3. **Efisiensi Kode (Ponytail Protocol):** Memprioritaskan elemen native HTML5/CSS3 yang ringan, responsif pada ponsel dan monitor desktop sekolah, serta bebas dari dependensi JavaScript pihak ketiga yang berlebihan.

---

## 5. Arsitektur Basis Data & Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ ATTENDANCES : has
    USERS ||--o{ SCORES : has
    USERS ||--o{ SUBJECT_SCORES : has
    USERS ||--o{ CERTIFICATES : earns
    USERS ||--o{ RANKING_RESULTS : achieves
    USERS ||--o{ ANGGOTA_EKSKUL : joins
    USERS }|--|| KELAS : belongs_to
    KELAS }|--|| JURUSAN : belongs_to
    CRITERIA ||--o{ SCORES : evaluates
    SUBJECTS ||--o{ SUBJECT_SCORES : categorized_as
    EKSTRAKURIKULER ||--o{ ANGGOTA_EKSKUL : has_members
    USERS ||--o{ SMART_RAW_SCORES : syncs

    USERS {
        bigint id PK
        string name
        string email
        string role "admin|guru|siswa|kepala_sekolah"
        string id_siswa "Unique NIS 10-digit"
        string id_guru "Unique NIP"
        bigint kelas_id FK
        bigint jurusan_id FK
    }

    KELAS {
        bigint id PK
        string nama_kelas "X.1 AKL, XII.3 TMI, etc"
        bigint jurusan_id FK
    }

    JURUSAN {
        bigint id PK
        string kode_jurusan "AKL|TMI"
        string nama_jurusan
    }

    ATTENDANCES {
        bigint id PK
        bigint user_id FK
        date date
        time check_in
        string status "hadir|terlambat|izin|sakit|alfa"
        boolean is_approved
    }

    CRITERIA {
        bigint id PK
        string name "Nilai Akademik, Kehadiran, etc"
        string type "benefit|cost"
        float weight "Bobot persentase"
    }

    RANKING_RESULTS {
        bigint id PK
        bigint user_id FK
        string tingkat "10|11|12"
        string kelas
        string jurusan "AKL|TMI"
        float final_score
        int rank_kelas
        int rank_jurusan_tingkat
        int rank_tingkat
        int rank_juara_umum
        string rekomendasi_karir
    }

    SMART_RAW_SCORES {
        bigint id PK
        string nis
        string nama_siswa
        string kelas
        string jurusan
        float rata_rata_nilai
        float persentase_kehadiran
        int poin_prestasi
        int jumlah_ekskul
    }

    CERTIFICATES {
        bigint id PK
        bigint siswa_id FK
        string title
        string tingkat_lomba "Nasional/Internasional|Provinsi/Kota|Sekolah/Kecamatan"
        string peringkat_juara "Juara 1|Juara 2|Juara 3|Peserta"
        int poin "Nilai Bobot Rubrik"
        string bukti_gambar
    }
```

---

## 6. Persyaratan Non-Fungsional (Non-Functional Requirements)

### 6.1 Performa & Skalabilitas (Performance SLAs)
1. **Kalkulasi SPK SMART Massal:** Waktu eksekusi perhitungan utilitas dan peringkat multi-tier untuk 360+ siswa wajib selesai di bawah **1.5 detik** menggunakan transaksi database atomik (`DB::transaction`).
2. **Latensi Scanning Presensi:** Respon verifikasi presensi QR dari saat kamera mendeteksi token hingga data tersimpan di basis data wajib berada di bawah **300 milidetik**.
3. **Waktu Muat Halaman (Page Load Time):** Dashboard pengguna wajib memiliki waktu muat di bawah 1.0 detik pada jaringan lokal sekolah (LAN) atau 1.8 detik pada jaringan seluler 4G.

### 6.2 Keamanan & Integritas Data (Security & Data Integrity)
1. **Validasi Role & Route Protection:** Seluruh rute dilindungi oleh middleware `auth` dan middleware `role:{role_name}` untuk menjamin proteksi otorisasi bertingkat.
2. **Proteksi ID Card QR Token:** Data token QR dienkripsi menggunakan hashing berbasis `app.key` untuk mencegah pemalsuan kode absensi fisik.
3. **Perlindungan Session & CSRF:** Seluruh form pengiriman data wajib diverifikasi dengan token proteksi CSRF Laravel (`@csrf`).
4. **Audit Trail Pelaporan:** Seluruh laporan formal nilai dan absensi mencatat tanggal dan jam cetak yang tidak dapat diubah oleh pengguna.

### 6.3 Kompatibilitas Lingkungan (Compatibility)
- **Sistem Operasi:** Windows Server / Linux (Ubuntu 22.04 LTS / Debian 12 / Laragon Local Environment).
- **Web Server:** Nginx 1.24+ / Apache 2.4+.
- **Database Engine:** MySQL 8.0+ / MariaDB 10.6+.
- **Dukungan Peramban (Browser):** Google Chrome versi 100+, Mozilla Firefox 100+, Microsoft Edge, Safari iOS 15+, dan Chrome Android.

---

## 7. Rencana Rilis & Milestone Pengembangan

| Tahap | Milestone | Fitur Utama yang Dirilis | Status |
| :---: | :--- | :--- | :---: |
| **Fase 1** | Pondasi Master Data & Presensi | CRUD Pengguna, Kelas, Jurusan, Presensi QR, dan Dashboard Guru/Siswa. | **Selesai (v1.0)** |
| **Fase 2** | Evaluasi Nilai & Sertifikat | Input nilai mata pelajaran, KKM, upload bukti sertifikat, dan buku rapor siswa. | **Selesai (v1.5)** |
| **Fase 3** | Mesin SPK SMART Multi-Tier | Algoritma Utilitas SMART, Import Excel multi-sheet, pemisahan ranking 4 tingkat. | **Selesai (v2.0)** |
| **Fase 4** | Juara Umum & Bimbingan Karir BKK | Pemetaan karir lulusan Kelas 12, prioritas penempatan DUDI, dan PTN. | **Selesai (v2.2)** |
| **Fase 5** | Perombakan UI Zero-Slop & AI | Eradikasi total warna ungu slop, palet institusional navy/emerald, dan chatbot Gemini. | **Selesai (v2.5)** |
| **Fase 6** | *Future Roadmap* (Fase Lanjutan) | Aplikasi Android Siswa (PWA), Notifikasi WhatsApp Gateway ke Orang Tua Siswa. | *Direncanakan* |

---

### Lampiran: Standar Titimangsa Kedinasan
Dokumen ini disusun untuk merepresentasikan status mutakhir sistem pada:
- **Lokasi:** Indramayu, Jawa Barat
- **Lembaga:** SMK Darul Amal Indramayu
- **Dokumen Terkait:** [`CLAUDE.md`](file:///c:/laragon/www/absen-siswa/CLAUDE.md) dan Diagram Relasi Sistem.
