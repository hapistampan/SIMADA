# Page Structure & Information Architecture — SMK Darul Amal Babelan Bekasi

Dokumen ini merancang struktur 9 halaman utama website baru SMK Darul Amal Babelan Bekasi menggunakan arsitektur Laravel Blade modular yang memisahkan **data konten terverifikasi** (`config/school.php` atau `app/Data/SchoolProfileData.php`) dari **komponen UI** (`resources/views/components/site/*`). Website ini tetap terhubung rapi ke portal internal **Sistem Informasi Akademik, Presensi QR & SPK SMART** (`/login`, `/dashboard`).

---

## 1. Peta Rute & Struktur Navigasi Global

### Header Navigasi Utama (Sticky, Responsif Desktop & Mobile)
- **Top Utility Bar (Desktop):**
  - Alamat singkat (`Kp. Buni RT.014/08, Babelan, Kab. Bekasi`) + tautan Google Maps
  - Kontak cepat (`0857-7853-1150` via WhatsApp & `info@smkdarulamal.sch.id`)
  - Ikon Sosial Media (Facebook, Instagram, YouTube) + Pintasan **Portal Akademik / Login**
- **Navbar Utama:**
  - Brand Logo (`logo-smk-darul-amal-header.webp` / lambang `favicon-smk-darul-amal.webp`) + teks *SMK DARUL AMAL — Babelan, Kab. Bekasi*
  - Menu Utama (Desktop dropdown & Mobile accordion drawer):
    1. **Beranda** (`/`)
    2. **Profil** *(Dropdown)* → Profil & Identitas SMK (`/profil`), Visi Misi & Yayasan (`/profil#yayasan`), Sambutan Kepala Sekolah (`/profil#sambutan`)
    3. **Program Keahlian** *(Dropdown)* → Semua Program (`/program-keahlian`), Akuntansi & Keuangan Lembaga (`/program-keahlian/akuntansi`), Teknik Mekanik Industri (`/program-keahlian/teknik-mekanik-industri`)
    4. **Fasilitas & Ekskul** *(Dropdown)* → Fasilitas Sekolah (`/fasilitas`), Ekstrakurikuler (`/ekstrakurikuler`), Galeri Kegiatan (`/galeri`)
    5. **SPMB / PPDB** (`/ppdb`)
    6. **Berita & BKK** (`/berita`)
    7. **Kontak** (`/kontak`)
  - **CTA Kanan:** Tombol sekunder **Portal Akademik** (`/login` atau `/dashboard`) & tombol utama **Daftar SPMB** (`/ppdb`)

### Footer Institutional Premium (4 Kolom + Peta/Kontak)
1. **Identitas Sekolah & Yayasan:** Logo SMK Darul Amal, keterangan ringkas di bawah naungan YAPKIS Darul 'Amal, Akreditasi A, tombol Media Sosial (Facebook, Instagram, YouTube).
2. **Navigasi Institusi:** Profil & Yayasan, Program Keahlian AKL & TMI, Fasilitas Sekolah, Ekstrakurikuler, Galeri Dokumentasi.
3. **Informasi & Layanan:** Info SPMB / PPDB & Rincian Biaya, Unduh Brosur Digital, Berita & Arsip BKK, Portal Akademik (Absensi & SPK SMART).
4. **Kontak & Lokasi Resmi:** Alamat lengkap Babelan Bekasi, WhatsApp `0857-7853-1150`, Email `info@smkdarulamal.sch.id`, tombol *Buka di Google Maps*.

---

## 2. Rincian Struktur Konten per Halaman (9 Halaman Utama)

### Halaman 1: HOME (`/`)
**Route:** `GET /` (menggantikan landing page lama `welcome.blade.php` yang sebelumnya masih menggunakan foto Unsplash generik & alamat fiktif)

1. **Hero Section Editorial:**
   - Badge resmi: `TERAKREDITASI "A" · YAPKIS DARUL AMAL BEKASI`
   - Headline tegas & berwibawa + subheadline berbasis misi resmi sekolah
   - CTA Utama: **Daftar SPMB Sekarang** (`/ppdb`) & **Jelajahi Program Keahlian** (`/program-keahlian`) + tautan YouTube Resmi
   - Visual Hero: Menampilkan foto asli banner siswa (`public/images/hero/hero-banner-smk-darul-amal-2025.webp`) dalam bingkai editorial navy/emas (bukan ilustrasi mockup fiktif "Budi Santoso XII IPA 1").
2. **Ringkasan Profil Sekolah:**
   - Kutipan pengantar resmi SMK Darul Amal (*"menyiapkan peserta didik agar menjadi manusia yang Berakhlak Mulia yang Produktif..."*) + pendamping `ilustrasi-profil-smk-darul-amal.webp` atau lencana Akreditasi A + metrik faktual terverifikasi (`Terakreditasi A`, `2 Program Keahlian`, `7+ Mitra Industri`, `Gratis SPP Yatim`).
   - Tautan ke halaman lengkap `/profil`.
3. **Sambutan Sekolah (Highlight):**
   - Ringkasan sambutan Kepala Sekolah (`Ir. Rahmat Sapaat, M.Pd` — disertai label konfirmasi foto resmi karena berkas foto asli 2020 berstatus 404) + tombol baca selengkapnya ke `/profil#sambutan`.
4. **Keunggulan Sekolah ("Alasan Memilih Kami"):**
   - 3 kartu terstruktur: *Pilihan Bidang Keahlian*, *Pembekalan Kewirausahaan*, dan *Hemat Biaya & Gratis SPP Yatim* (plus highlight dukungan Portal Akademik Digital QR & SPK SMART yang terintegrasi di aplikasi Laravel ini).
5. **Program Keahlian (AKL & TMI):**
   - 2 kartu program keahlian lengkap dengan deskripsi inti, ringkasan kompetensi (7 poin AKL / 14 poin TMI), prospek kerja/sertifikasi (MYOB/Accurate untuk AKL; Bubut/CNC/AutoCAD/Hidrolik untuk TMI), dan tombol detail ke `/program-keahlian`.
6. **Fasilitas & Ekstrakurikuler Ringkas:**
   - **Fasilitas:** Daftar 8 sarana prasarana dari Brosur 2026 & website (Bengkel Praktek Mesin, Lab Komputer, Ruang Praktek Akuntansi, Ruang Belajar, Perpustakaan, Pondok Pesantren, Masjid/Musholla, Lapangan Olahraga, Studio Musik, Internet) + tautan `/fasilitas`.
   - **Ekstrakurikuler Unggulan:** Menampilkan 8 emblem resmi (`public/images/extracurricular/ekskul-ikon-*.webp`) beserta nama unit resmi (*Pramuka Kholbiwasa, Paskipada, Futsal, Pencak Silat IPSI, Marching Band Gita Bahana, Plada Band, Club Komputer, Rohis* + Volly, Marawis, Hadroh) + tautan `/ekstrakurikuler`.
7. **Berita, Mitra DUDI & Arsip Info Loker BKK:**
   - Menampilkan Mitra Kerjasama Industri dari Brosur 2026 (7 mitra DUDI).
   - Menampilkan kartu Informasi/BKK dengan pemisahan label transparan (`Arsip BKK 2019–2020`) dan banner ajakan pembaruan berita ke `/berita`.
8. **CTA Pendaftaran SPMB/PPDB + Ringkasan Biaya & Kontak:**
   - Highlight jadwal Maret–Juli (Senin–Sabtu 08.00–17.00 WIB), ringkasan biaya mulai Rp 1.130.000 (Yatim) / Rp 1.830.000 (Alumni) / Rp 2.330.000 (Umum), tombol menuju `/ppdb` dan WhatsApp Panitia.
9. **Footer Institutional Premium.**

---

### Halaman 2: PROFIL (`/profil`)
**Route:** `GET /profil`
- **Section A — Sejarah & Identitas Sekolah:** Ringkasan identitas resmi (Alamat Babelan Bekasi, Naungan YAPKIS, Akreditasi A), ditambah kotak informasi transparan berlabel *"Catatan Sejarah & Data Legalitas (Tahun Berdiri, NPSN, SK Pendirian) sedang menunggu konfirmasi resmi arsip sekolah"*.
- **Section B — Profil, Visi, Misi & Tujuan SMK Darul Amal:** Seluruh poin Visi, 5 Misi, dan 5 Tujuan SMK disajikan rapi dengan penomoran tipografis tegas.
- **Section C — Profil Yayasan (YAPKIS Darul 'Amal):** Menampilkan foto resmi `ketua-umum-yapkis-kh-madrais-hajar-lc.jpg`, filosofi *Olah Rasa, Olah Rasio, Olah Raga*, metode *al-Tarbiyyah, al-Ta'lim, al-Takdiib*, Visi, Misi, dan Tujuan Yayasan.
- **Section D — Sambutan Kepala Sekolah:** Teks lengkap sambutan `Ir. Rahmat Sapaat, M.Pd` disertai bingkai profil berlabel status foto arsip 2020 yang rusak (404) di sumber.

---

### Halaman 3: PROGRAM KEAHLIAN (`/program-keahlian`)
**Routes:** `GET /program-keahlian` (dan detail/tab atau sub-route `/program-keahlian/akuntansi`, `/program-keahlian/teknik-mekanik-industri`)
- **Overview Kedua Jurusan** + perbandingan fokus keahlian dan peluang karier.
- **Detail AKL (Akuntansi & Keuangan Lembaga):**
  - Deskripsi Akuntansi Keuangan & Auditing
  - Visi, Misi & Tujuan Jurusan (verbatim dari sumber)
  - 7 Kompetensi Keahlian Program (termasuk Spreadsheet, MYOB & Accurate)
- **Detail TMI (Teknik Mekanik Industri):**
  - Deskripsi Permesinan Industri, CNC, AutoCAD, Hidrolik & Pneumatik
  - Notice transparan pada sub-blok Visi & Misi Jurusan TMI *(karena teks di situs referensi keliru menyalin Visi-Misi Akuntansi)*
  - 14 Kompetensi Keahlian Program
- **Mitra Kerjasama Industri (DUDI):** Daftar 7 mitra resmi dari Brosur 2026 (`BLK Provinsi`, `PT. AICOOL`, `PT. API`, `CV. Servitama Teknindo`, `CV. Rahmajaya Teknik`, `Instansi Pemerintahan`, `PT. Unggul Semesta`).
- **Galeri Kegiatan Jurusan:** Menampilkan status jujur bahwa foto khusus jurusan di situs referensi berstatus 404 (memungkinkan pratinjau terkurasi dari brosur resmi 2026 atau slot berlabel menanti unggahan foto bengkel/lab asli).

---

### Halaman 4: FASILITAS (`/fasilitas`)
**Route:** `GET /fasilitas`
- **Katalog Sarana & Prasarana Lengkap:** Menggabungkan 6 item halaman Fasilitas + daftar 8 Sarpras pada Brosur 2026 dalam kartu-kartu rapi:
  - Ruang Belajar & Perpustakaan
  - Bengkel Praktek Mesin (TMI)
  - Ruang Praktek Akuntansi & Laboratorium Komputer + Akses Internet
  - Sarana Ibadah (Masjid & Musholla) & Pondok Pesantren Darul Amal
  - Lapangan / Sarana Olahraga & Studio Musik
- **Galeri Foto Fasilitas:** Karena seluruh 11 foto fasilitas pada halaman sumber mengalami `HTTP 404`, setiap slot galeri diberi penanda status jujur (*Dokumentasi foto fasilitas belum tersedia / 404 di server lama — menanti arsip sekolah*) atau menampilkan pratinjau brosur resmi terkait tanpa memakai gambar stok palsu.

---

### Halaman 5: EKSTRAKURIKULER (`/ekstrakurikuler`)
**Route:** `GET /ekstrakurikuler`
- **Pengantar Pendidikan Karakter & Bakat Siswa** (definisi resmi dari halaman sumber).
- **Katalog Unit Ekstrakurikuler Resmi (11 Unit dari Website & Brosur 2026):**
  - 8 unit dengan **emblem resmi terverifikasi (`255x200 .webp`)**: Pramuka (*Kholbiwasa 02183–02184*), Paskibra (*Paskipada*), Futsal (*Futsal Club*), Pencak Silat (*IPSI*), Marching Band (*Gita Bahana*), Band (*Plada Band*), Club Komputer (*Computer Science Club*), dan Rohis.
  - 3 unit tambahan tanpa emblem terpisah di website: **Volly Club**, **Marawis**, dan **Hadroh** (tercantum di halaman ekskul & brosur 2026).
- **Dokumentasi Kegiatan:** Menyatakan secara jelas status 43 foto galeri 2022 yang mengalami 404 di situs referensi, plus mengarahkan ke dokumentasi kegiatan yang termuat di kolase Brosur 2026.

---

### Halaman 6: PPDB / SPMB (`/ppdb`)
**Route:** `GET /ppdb`
- **Informasi & Jadwal Pendaftaran:** Maret – Juli, Senin – Sabtu pukul `08.00 – 17.00 WIB` (dengan catatan transparan keselarasan Brosur 2026/2027 dan portal online 2027/2028).
- **Alur Pendaftaran (5 Langkah Visual):** Dari isi formulir hingga pengumuman kelulusan seleksi.
- **Rincian Biaya Pendaftaran Resmi (Tabel Aksesibel + Pratinjau Infografis Asli `ppdb-rincian-biaya-2026.jpg`):**
  - Rincian 6 komponen biaya total `Rp 2.330.000`, jalur Alumni Darul Amal `Rp 1.830.000`, jalur Yatim `Rp 1.130.000` + badge **"SPP GRATIS UNTUK YATIM"**.
- **Persyaratan Berkas Pendaftaran (11 Poin Checklist):** Termasuk ketentuan Map Merah (Teknik Mesin) & Map Biru (Akuntansi).
- **Brosur Digital Resmi 2026/2027:** Penampil gambar resolusi tinggi (`brosur-ppdb-smk-2026-depan-a4.png` dan `brosur-ppdb-smk-2026-dalam-a4.jpg`) + tombol **Unduh Brosur Lengkap (`brosur-ppdb-smk-2026-utama.jpg`)** + catatan belum tersedianya versi `.pdf`.
- **Tombol Aksi & Kontak Panitia SPMB:** Tautan ke Portal Formulir `https://ppdb.smkdarulamal.sch.id/`, Google Form cadangan, serta tombol WhatsApp Panitia (`Mar'a Aini, SE`, `Niswah Mutiah, S.E.Sy`, serta catatan konfirmasi nomor `S.M. Kubro, A.Md.Kom` + CS sekolah `0857-7853-1150`).

---

### Halaman 7: BERITA & INFORMASI (`/berita` & `/berita/{slug}`)
**Routes:** `GET /berita` dan `GET /berita/{slug}`
- **Filter Tab / Kategori:** `Semua`, `Berita Sekolah (Terbaru)`, `Arsip Lowongan Kerja (BKK 2019–2020)`.
- **Peringatan Akurasi Konten:**
  - Bagian *Berita Sekolah Terbaru* secara jujur menampilkan status bahwa belum ada rilis berita terbaru dari situs referensi (hanya terdapat pos instalasi `Hello world!` yang diabaikan).
  - Bagian *Arsip BKK* menampilkan **6 artikel lowongan kerja (PT Indoaluminium Intikarsa Industri, PT Framas Indonesia, PT Nusahadi Citraharmonis [2 pos], PT NS Group, PT HCMI)** dengan badge merah-abu tegas **`ARSIP 2019–2020 · PENDAFTARAN SUDAH DITUTUP`** dan tetap menyediakan 4 gambar arsip perusahaan yang berhasil diunduh (`public/images/activities/loker-*.jpg`).
- **Halaman Detail Artikel (`/berita/{slug}`):** Breadcrumb, tanggal terbit, badge status arsip, rincian isi lowongan secara utuh (persyaratan & berkas historis), gambar terkait jika ada, dan tautan kembali ke arsip.

---

### Halaman 8: GALERI (`/galeri`)
**Route:** `GET /galeri`
- **Filter Kategori Interaktif (Alpine.js):** `Semua`, `Brosur & Kegiatan 2026`, `Emblem Ekstrakurikuler`, `Arsip BKK & Mitra Industri`, `Video Profil`.
- **Konten Galeri Terverifikasi:** Menampilkan seluruh gambar lokal terunduh (Hero 2025, Brosur A4 Depan & Dalam yang memuat kolase kegiatan siswa, 8 Emblem Ekskul, 4 Foto Perusahaan BKK, Potret Ketua YAPKIS), lengkap dengan lightbox/modal pratinjau zoom.
- **Transparansi Foto Hilang:** Panel informasi khusus yang mencatat daftar 54 foto dokumentasi asli Fasilitas (11 foto) dan Ekstrakurikuler (43 foto) dari situs 2020/2022 yang saat ini rusak (`404`) di server lama.

---

### Halaman 9: KONTAK (`/kontak`)
**Route:** `GET /kontak`
- **Kartu Informasi Kontak Utama:**
  - Alamat Lengkap: `Kp. Buni RT.014/RW.08, Desa Buni Bakti, Kecamatan Babelan, Kabupaten Bekasi, Jawa Barat`
  - Telepon / WhatsApp Resmi: `0857-7853-1150` (`https://wa.me/6285778531150`)
  - Email Resmi: `info@smkdarulamal.sch.id`
  - Jam Layanan SPMB: Senin – Sabtu, `08.00 – 17.00 WIB` *(jam layanan reguler luar SPMB diberi label menanti konfirmasi)*
  - Kontak Panitia SPMB & Kanal Media Sosial (Facebook, Instagram, YouTube).
- **Peta Lokasi Interaktif (Google Maps Embed):** Peta tersemat berpusat pada koordinat resmi terverifikasi `-6.1119166, 107.0433909` (*SMK Darul Amal*) + tombol `Buka di Google Maps`.
- **CTA WhatsApp & Portal Akademik.**

---

## 3. Arsitektur Komponen & Pemisahan Data (Modular Architecture)

Untuk menghindari duplikasi HTML dan memisahkan data konten dari tampilan UI (`CLAUDE.md` & `ponytail`), struktur file di Fase 5 dirancang sebagai berikut:

- **Layer Data Terpusat:**
  - `app/Data/SchoolContent.php` (atau `config/school.php`) — berisi seluruh array data terverifikasi: profil sekolah, yayasan, sambutan, daftar AKL & TMI, fasilitas, ekstrakurikuler, biaya & syarat SPMB, arsip 6 artikel BKK beserta slug-nya, mitra DUDI, dan daftar aset gambar lokal.
- **Controller Publik:**
  - `app/Http/Controllers/PublicWebsiteController.php` — menangani rute bersih untuk ke-9 halaman publik (`home`, `profil`, `programs`, `programDetail`, `facilities`, `extracurricular`, `ppdb`, `news`, `newsDetail`, `gallery`, `contact`) dengan SEO metadata per halaman.
- **Layout & Reusable Blade Components (`resources/views/components/site/`):**
  - `resources/views/layouts/public.blade.php` — master layout publik (SEO meta tags, font Google Fonts, Alpine.js, Tailwind config palette, skip-link aksesibilitas, `<x-site.navbar>`, `<x-site.footer>`).
  - `<x-site.navbar />` — top bar + sticky navigation bar + mobile drawer.
  - `<x-site.footer />` — 4-kolom footer institusional bersih tanpa spam.
  - `<x-site.page-header />` — banner pembuka halaman dalam dengan breadcrumb semantik.
  - `<x-site.section-title />` — eyebrow badge, heading editorial, dan subjudul seragam.
  - `<x-site.missing-notice />` — komponen banner/placeholder berlabel yang jujur untuk konten/foto berstatus `404` atau belum tersedia.
  - **Halaman Views (`resources/views/public/`):** `home.blade.php`, `profil.blade.php`, `program-keahlian.blade.php`, `fasilitas.blade.php`, `ekstrakurikuler.blade.php`, `ppdb.blade.php`, `berita.blade.php`, `berita-detail.blade.php`, `galeri.blade.php`, `kontak.blade.php`.
