# Content Inventory — SMK Darul Amal Babelan Bekasi

Dokumen ini merupakan hasil audit menyeluruh (**PHASE 1–3**) terhadap website referensi publik **SMK Darul Amal Babelan Bekasi** (`https://smkdarulamal.sch.id/` dan portal terkait `https://ppdb.smkdarulamal.sch.id/`) yang diakses pada **25 November 2026**.

Seluruh data di bawah ini diekstrak secara langsung dari halaman HTML publik, sitemap WordPress (`wp-sitemap.xml`), endpoint REST publik (`wp-json/wp/v2/`), dan berkas gambar brosur resmi 2026 yang tersedia secara publik — tanpa mengarang fakta atau melewati proteksi akses apa pun.

---

## 1. Ringkasan Eksekutif Audit Website Referensi

| Parameter | Nilai Terobservasi |
| :--- | :--- |
| **Domain Utama** | `https://smkdarulamal.sch.id/` |
| **Subdomain Terhubung (Navigasi)** | `https://ppdb.smkdarulamal.sch.id/` |
| **Platform / CMS** | WordPress + Elementor (Server LiteSpeed, PHP 8.3.37) |
| **Sitemap Publik** | `https://smkdarulamal.sch.id/wp-sitemap.xml` |
| **Total URL Diaudit** | **30 URL** (16 Pages, 7 Posts, 1 Footer CPT, 2 Categories, 2 Tags, 1 Author, 1 Subdomain PPDB) |
| **Status Akses Halaman** | **30/30 mengembalikan HTTP 200 OK** (1 halaman `data-ppdb` berstatus password-protected) |
| **Total Aset Gambar Ditemukan** | **85 aset unik** (23 berhasil diunduh HTTP 200; **62 gambar arsip 2020/2022 HTTP 404**) |
| **Dokumen PDF / Unduhan** | **0 file PDF** (tombol *Download Brosur* menaut ke file gambar `.jpg` brosur 2026) |
| **Temuan Keamanan Kritikal** | **Injeksi SEO spam terdeteksi** di bagian `<footer>` HTML asli (puluhan tautan eksternal tak terkait di bawah copyright) |

---

## 2. Identitas & Informasi Kontak Sekolah Terverifikasi

Informasi berikut muncul konsisten pada Header, Footer, Halaman Profil, PPDB, dan Brosur Resmi 2026:

- **Nama Resmi Sekolah:** SMK Darul Amal Babelan Bekasi
- **Naungan Yayasan:** Yayasan Pendidikan dan Kesejahteraan Islam (YAPKIS) Darul 'Amal (`KH Madrais Hajar, Lc` selaku Ketua Umum YAPKIS — tertera pada gambar di halaman Profil Yayasan)
- **Kepala Sekolah (Sumber 2020):** `Ir. Rahmat Sapaat, M.Pd` *(berasal dari nama berkas foto pada halaman Sambutan Kepala Sekolah; perlu konfirmasi jabatan terkini 2026)*
- **Status Akreditasi:** **Terakreditasi "A"** *(tertera pada Hero Banner 2025/07 dan Brosur SPMB 2026/2027)*
- **Alamat Resmi:** Kp. Buni RT.014/RW.08, Desa Buni Bakti, Kecamatan Babelan, Kabupaten Bekasi, Jawa Barat
- **Koordinat Google Maps:** `-6.1119166, 107.0433909`
  - Tautan Pendek 1 (Header): `https://goo.gl/maps/VgrMZcAMH5BpfQtTA`
  - Tautan Pendek 2 (Footer): `https://goo.gl/maps/1UeTrQsmRebNR5LW9`
  - URL Tujuan Terverifikasi: `https://www.google.com/maps/place/SMK+Darul+Amal/@-6.1119166,107.0433909,15z`
- **Telepon / WhatsApp Utama Sekolah:** `0857-7853-1150` / `085778531150` (`https://wa.me/6285778531150`, note `tel:tel:+6285778531150` di sumber memiliki kesalahan skema ganda)
- **Email Resmi:** `info@smkdarulamal.sch.id`
- **Media Sosial Resmi:**
  - Facebook: `https://www.facebook.com/smkdarulamal.official/`
  - Instagram: `https://www.instagram.com/smkdarulamal.official/`
  - YouTube: `https://www.youtube.com/channel/UCxIdRArU7wb2JvKnZ_FWuUA` *(juga `@smkdarulamal3590` dari sistem lokal)*
- **Kontak Panitia SPMB / PPDB (Sumber Brosur 2026/2027):**
  - `0858 8212 8556` — **Mar'a Aini, SE**
  - `0857 7190 2677` — **Niswah Mutiah, S.E.Sy**
  - `0856 8574 462` — **S.M. Kubro, A.Md.Kom** *(tertulis 11 digit di brosur, perlu konfirmasi digit terakhir)*

---

## 3. Struktur Menu Navigasi Referensi

Menu navigasi utama (`<header>`) pada `https://smkdarulamal.sch.id/`:
1. **Home** → `https://smkdarulamal.sch.id/`
2. **Profile SMK** *(dropdown)*:
   - Profile SMK Darul Amal Bekasi → `/profil-smk-darul-amal-bekasi/`
   - Profile Yayasan Darul Amal → `/profil-yayasan-darul-amal/`
   - Sambutan Kepala Sekolah → `/sambutan-kepala-sekolah/`
3. **Kompetensi Keahlian** *(dropdown)*:
   - Akuntansi & Keuangan Lembaga → `/kompetensi-keahlian-akuntansi/`
   - Teknik Mekanik Industri → `/kompetensi-keahlian-teknik-mekanik-industri/`
4. **Fasilitas** → `/fasilitas-smk-darul-amal/`
5. **Ekstarkurikuler** *(ejaan pada sumber asli)* → `/ekstarkurikuler-smk-darul-amal/`
6. **PPDB Online** *(dropdown)* → PPDB SMK Darul Amal → `https://ppdb.smkdarulamal.sch.id/` *(Catatan: halaman `/ppdb-smk-darul-amal/` tetap dapat diakses lewat tombol "Let's Join Us !" di Beranda)*
7. **Brosur** → `/brosur/`
8. **Info Loker** → `/category/lowongan-kerja/`

---

## 4. Inventaris Detail per Halaman

### 4.1. Halaman Utama & Profil Lembaga

#### 1. Beranda (Home)
- **Nama Halaman:** Home
- **URL Sumber:** `https://smkdarulamal.sch.id/`
- **Judul (`<title>`):** `SMK DARUL AMAL BABELAN BEKASI`
- **Meta Description:** *(Kosong pada sumber)*
- **Status Akses:** `200 OK`
- **Informasi & Konten Relevan:**
  - **Top Bar:** Phone `085778531150`, Lokasi Sekolah `Babelan Kab. Bekasi`, ikon Facebook, Instagram, YouTube.
  - **Hero Banner:** Teks pada gambar banner 2025: *"DAFTAR SEKARANG! SMK Darul Amal Terakreditasi 'A' — Berakhlak Mulia, Berilmu, Berteknologi, Bermartabat dan Mandiri — www.smkdarulamal.sch.id"*.
  - **Profil Singkat (`SMK DARUL AMAL`):** *"SMK Darul Amal menyiapkan peserta didik agar menjadi manusia yang Berakhlak Mulia yang Produktif mampu bekerja sendiri, mengisi Lowongan Pekerjaan yang ada didunia usaha dan industri sebagai Tenaga Kerja tingkat menengah sesuai dengan kompetensi dalam program keahlian yang dipilihnya."* + Tombol `Profil Lengkap`.
  - **Alasan Memilih Kami ! (3 Poin Keunggulan):**
    1. *Pilihan Bidang Keahlian:* "Memilih program studi sesuai minat, serta menyesuaikan dengan kebutuhan Industri dan ketersediaan Lapangan Kerja"
    2. *Pembekalan kewirausahaan:* "Tidak hanya mendapatkan materi Praktek dan Teori, tetapi juga pembekalan Kewirausahaan. Harapan setelah lulus bisa menciptakan Lapangan Kerja"
    3. *Hemat Biaya:* "Biaya Pendidikan relatif lebih Terjangkau, kemungkinan besar bisa diterima di berbagai Industri atau Perusahaan setelah lulus pendidikan."
  - **Ekstrakurikuler Unggulan:** Menampilkan 8 kartu emblem: Club Komputer, Futsal, Paskipada (Paskibra), Pramuka Kholbiwasa, Marching Band Gita Bahana, Plada Band, Pencak Silat (IPSI), Rohis.
  - **Banner Motto & CTA:** *"Berakhlak Mulia, Berilmu, Berteknologi, Bermartabat dan Mandiri"* + Tombol `Let's Join Us !` → `/ppdb-smk-darul-amal/`.
  - **Widget Lowongan Kerja (4 kartu terbaru 2019–2020):** PT Indoaluminium Intikarsa Industri, Lowongan PT Framas Indonesia, Lowongan PT Nusahadi Citraharmonis, Lowongan PT NS Group (paginasi `1`, `2`).
  - **Footer Resmi:** Visi singkat, link Kompetensi Keahlian (di footer hanya tercantum `Akuntansi & Keuangan Lembaga`), Alamat Sekolah, Via G-Maps, WhatsApp `0857-7853-1150`, Email `info@smkdarulamal.sch.id`, Media Sosial, `© Copyright – SMK Darul Amal Bekasi`. *(Diikuti injeksi spam eksternal di bawah footer pada situs sumber).*
- **Gambar Digunakan:**
  - `Logo-SMK-Darul-Amal-Bekasi.webp` (607x160 — 200 OK)
  - `Logo-SMK-Darul-Amal-Babelan-Bekasi-2.webp` (150x150 favicon — 200 OK)
  - `Banner-SMK-Darul-Amal.webp` (1920x641 — 200 OK)
  - `Banner-SMK-Darul-Amal-Bekasi.webp` (slider 2022 — **404 Not Found**)
  - `Vector.webp` (2000x2000 — 200 OK)
  - 8 ikon emblem ekskul `255x200` (semua 200 OK)
  - `PT-Indoaluminium-Intikarsa-Industri.jpg` (810x450 — 200 OK)
- **Dokumen / Unduhan:** Tidak ada.

#### 2. Profil SMK Darul Amal Bekasi
- **Nama Halaman:** Profil SMK Darul Amal Bekasi
- **URL Sumber:** `https://smkdarulamal.sch.id/profil-smk-darul-amal-bekasi/`
- **Judul:** `Profil SMK Darul Amal Bekasi – SMK DARUL AMAL BABELAN BEKASI`
- **Meta Description:** *(Kosong pada sumber)*
- **Status Akses:** `200 OK` (Dipublikasikan `2020-03-05`)
- **Informasi & Konten Relevan (Verbatim):**
  - **VISI:** *"Terwujudnya Pribadi Islam Yang Berakhlak Mulia, Berilmu, Berteknologi, Bermartabat Dan Mandiri"*
  - **MISI:**
    1. Melaksanakan Nilai dan Norma Keagamaan Dalam Kehidupan Sehari - hari, Baik Dilingkungan Sekolah, Keluarga Dan Masyarakat
    2. Meningkatkan Pendidikan Dan Latihan Secara Efektif Dan Efisien Sesuai Dengan Kompetensi Perserta Didik *(sic: Perserta)*
    3. Mencipatakan *(sic)* Suasana Kondusif Diantara Warga Sekolah
    4. Menjalin Hubungan Kerja Sama Antara Sekolah, Komite, Dunia Usaha, Dunia Industri Dan Masyarakat
    5. Mewujudkan Lulusan Yang Siap Mengisi Dunia Usaha, Dunia Industri Dan Instansi, Serta Memiliki Kemampuan Untuk Berwirausaha Dan Mandiri
  - **TUJUAN:**
    1. Terciptanya Kepribadian Peserta Didik Yang Berakhlak Mulia
    2. Terlaksananya Layanan Pendidikan Dan Pelatihan Bagi Peserta Didik Sesuai Dengan Kompetensi Keahliannya
    3. Terciptanya Peserta Didik Yang Produktif, Kreatif Dan Inovatif
    4. Terciptanya Peserta Didik Yang Memiliki Ilmu Pengetahuan Dan Teknologi, Seni Serta Mampu Mengembangkan Diri Dikemudian Hari Baik Secara Mandiri Maupun Melanjutkan Pada Jenjang Pendidikan Yang Lebih Tinggi
    5. Meningkatnya Profesionalisme Pendidik Dan Tenaga Kependidikan Sesuai Dengan Tuntutan Program Pembelajaran Yang Berbasis Kompetensi dan Berorientasi Pada Life Skill
- **Gambar Digunakan:** `Logo-SMK-Darul-Amal-Babelan-Bekasi-2.png` (**404 Not Found** pada konten; logo header & favicon 200 OK).
- **Dokumen / Unduhan:** Tidak ada.

#### 3. Profil Yayasan Darul Amal
- **Nama Halaman:** Profil Yayasan Darul Amal
- **URL Sumber:** `https://smkdarulamal.sch.id/profil-yayasan-darul-amal/`
- **Judul:** `Profil Yayasan Darul Amal – SMK DARUL AMAL BABELAN BEKASI`
- **Meta Description:** *(Kosong pada sumber)*
- **Status Akses:** `200 OK` (Dipublikasikan `2020-03-05`)
- **Informasi & Konten Relevan:**
  - **Deskripsi Lembaga:** Yayasan Pendidikan dan Kesejahteraan Islam (YAPKIS) Darul ‘Amal adalah sebagai lembaga yang bergerak dibidang pendidikan dan sosial Islam.
  - **Ketua Umum YAPKIS (dari aset gambar `images.jpg`):** `KH Madrais Hajar Lc` — Ketua Umum YAPKIS Darul Amal Bekasi.
  - **VISI & Konsep Pendidikan Yayasan:**
    - Visi *(catatan redaksi sumber memuat frasa pemerintahan daerah)*: *"Dengan Imtaq dan Teknologi menjadikan Kabupaten termaju di Jawa Barat dan penyangga terdepan ibu kota dan Negara"*
    - Konsep pembinaan kader pemimpin bangsa & pembina umat: integrasi keimanan, ibadah, amal shaleh dengan keilmuan, teknologi, dan kebugaran jasmani (**Olah Rasa, Olah Rasio, dan Olah Raga**).
    - Metode pendidikan Islam di Darul 'Amal: integrasi proses **al-Tarbiyyah, al-Ta'lilm, al-Takdiib** (pengasuhan, perawatan, pembinaan, pengurusan melalui pembelajaran).
    - Mencetak SDM berkualitas, cerdas, religius, terampil dalam kerangka *akhlakul karimah*, insan seimbang Spiritual, Intelektual, dan Moral (*generasi ulul albab*), serta mengantarkan santri menjadi pemimpin formal dan informal di masyarakat.
  - **MISI Yayasan (11 butir pada sumber):** Pemberdayaan aspek kognitif/afektif/psikomotorik; pembinaan santri (keagamaan & pengetahuan umum/agama); pendidikan Islam bermutu berlandaskan QS. 9:122 (*rahmatan lil alamin*); tata kelola pondok pesantren profesional Islami (QS. 56:26, QS. 9:105, QS. 67:2); citra positif pesantren berwawasan sains, TI & budaya modern Islami (QS. 39:18). *(Tercatat pula 5 butir teks misi daerah seperti "Menciptakan Kabupaten yang kondusif", "Pelayanan yang prima kepada masyarakat", "Mengemukakan pemerintahan yang bersih dan berwibawa" yang tampaknya tercampur dari naskah visi-misi Kabupaten pada sumber asli).*
  - **TUJUAN:** *"Tercapainya manusia yang berilmu dan bertaqwa kepada Allah Subhanahu wa Ta’ala, berakhlak mulia dan mampu mengaktualisasikan diri dalam kehidupan bermasyarakat yang plural berdasarkan Al-Quran dan As-Sunnah"*.
- **Gambar Digunakan:** `images.jpg` (212x180 — 200 OK, potret KH Madrais Hajar Lc).
- **Dokumen / Unduhan:** Tidak ada.

#### 4. Sambutan Kepala Sekolah
- **Nama Halaman:** Sambutan Kepala Sekolah
- **URL Sumber:** `https://smkdarulamal.sch.id/sambutan-kepala-sekolah/`
- **Judul:** `Sambutan Kepala Sekolah – SMK DARUL AMAL BABELAN BEKASI`
- **Meta Description:** *(Kosong pada sumber)*
- **Status Akses:** `200 OK` (Dipublikasikan `2020-03-05`)
- **Informasi & Konten Relevan:**
  - **Tokoh (teridentifikasi dari nama file gambar):** `Ir. Rahmat Sapaat, M.Pd`
  - **Teks Sambutan (Verbatim):** Mengawali dengan *Bismillahirohmannirrohim* dan *Assalamualaikum Warahmatullah Wabarakatuh*, rasa syukur atas pembaruan website `www.smkdarulamal.sch.id`, ucapan selamat datang kepada pimpinan, guru, karyawan, siswa, dan masyarakat umum untuk mengakses profil, aktivitas, dan fasilitas sekolah, ajakan saran/kritik membangun, harapan agar website menjadi wahana interaksi positif dan silaturahmi, serta penutup ajakan bekerja dan berkarya demi anak bangsa.
- **Gambar Digunakan:** `Ir-Rahmat-Sapaat-M.Pd_.png` (**404 Not Found** pada server sumber).
- **Dokumen / Unduhan:** Tidak ada.

---

### 4.2. Kompetensi Keahlian (Program Studi)

#### 5. Kompetensi Keahlian Akuntansi dan Keuangan Lembaga (AKL)
- **Nama Halaman:** Kompetensi Keahlian Akuntansi
- **URL Sumber:** `https://smkdarulamal.sch.id/kompetensi-keahlian-akuntansi/`
- **Judul:** `Kompetensi Keahlian Akuntansi – SMK DARUL AMAL BABELAN BEKASI`
- **Meta Description:** *(Kosong pada sumber)*
- **Status Akses:** `200 OK` (Dipublikasikan `2020-03-05`)
- **Informasi & Konten Relevan:**
  - **Nama Jurusan:** Akuntansi Dan Keuangan Lembaga (`AKL`)
  - **Deskripsi:** Kompetensi keahlian akuntansi bertujuan menyiapkan laporan keuangan yang akurat bagi manajer, pengambil kebijakan, pemegang saham, kreditur, maupun pemilik melalui pencatatan pembukuan, akuntansi keuangan (pencatatan, klasifikasi, peringkasan, interpretasi, komunikasi), serta pengenalan disiplin *auditing*.
  - **Visi Jurusan:** *"Menjadi jurusan yang mampu menyiapkan SDM tingkat Menengah di bidang Keuangan yang kompeten dan berakhlak mulia untuk mengisi pasar kerja di era globalisasi"*
  - **Misi Jurusan:** *"Menyelenggarakan pendidikan dan pelatihan kejuruan tingkat menengah yang berkualitas dalam bidang Akuntansi dengan kebutuhan lingkungan bisnis global"*
  - **Tujuan Jurusan:** *"Membekali peserta didik dengan keterampilan, pengetahuan dan sikap agar kompeten"*
  - **Keahlian Program (7 Kompetensi):**
    1. Mengelola bukti transaksi keuangan
    2. Mengelola buku jurnal
    3. Menyelesaikan siklus akuntansi perusahaan jasa
    4. Menyelesaikan siklus akuntansi perusahaan dagang
    5. Menyelesaikan siklus akuntansi perusahaan manufaktur
    6. Mampu mengoperasikan aplikasi Spreadsheet
    7. Mampu mengoperasikan aplikasi akuntansi komputer MYOB dan Accurate
- **Gambar Digunakan:** `accounting.jpg` (**404 Not Found** pada server sumber).
- **Dokumen / Unduhan:** Tidak ada.

#### 6. Kompetensi Keahlian Teknik Mekanik Industri (TMI)
- **Nama Halaman:** Kompetensi Keahlian Teknik Mekanik Industri
- **URL Sumber:** `https://smkdarulamal.sch.id/kompetensi-keahlian-teknik-mekanik-industri/`
- **Judul:** `Kompetensi Keahlian Teknik Mekanik Industri – SMK DARUL AMAL BABELAN BEKASI`
- **Meta Description:** *(Kosong pada sumber)*
- **Status Akses:** `200 OK` (Dipublikasikan `2020-03-05`)
- **Informasi & Konten Relevan:**
  - **Nama Jurusan:** Teknik Mekanik Industri (`TMI`)
  - **Deskripsi:** Mempelajari bidang permesinan industri meliputi Kekuatan Bahan dan Komponen Mesin, Kelistrikan dan Konversi Energy, Logam, Teknik Mesin, K3, Alat Ukur Dasar/Mekanik, Perkakas Bertenaga/Operasi, Mesin CNC, Gambar Teknik/Autocad, Merakit dan Memasang Komponen Permesinan, serta Memelihara dan Memperbaiki Komponen Sistem Hidrolik dan Sistem Pneumatik.
  - **Visi / Misi / Tujuan di Sumber Asli:** *(PERHATIAN: Pada halaman web sumber asli, blok Visi dan Misi TMI masih berisi teks copy-paste milik Akuntansi: "bidang Keuangan" dan "bidang Akuntansi" — dicatat di `missing-content.md` untuk dikonfirmasi sekolah!)* Tujuan tertulis: *"Membekali peserta didik dengan keterampilan, pengetahuan dan sikap agar kompeten"*.
  - **Keahlian Program (14 Kompetensi pada sumber):**
    1. Menggunakan perkakas tangan
    2. Menggunakan perkakas tangan bertenaga
    3. Menggunakan perkakas untuk pekerjaan presisi
    4. Mengukur dengan menggunakan alat ukur
    5. Menggambar dan Membaca sketsa
    6. Membaca gambar teknik
    7. Mempersiapkan gambar teknik
    8. Bekerja dengan mesin umum
    9. Mempergunakan mesin bubut, frais, gerinda
    10. Membongkar, mengganti, dan merakit komponen pemesinan
    11. Membongkar/memperbaiki/mengganti/merakit *(tertulis "merak")* dan memasang komponen
    12. Memelihara komponen sistem hidrolik
    13. Memelihara dan memperbaiki komponen sistem hidrolik
    14. Pemeliharaan/servis sistem injeksi bahan bakar diesel
- **Gambar Digunakan:** `0_JYMpoEBCEWYs82oc.png` (**404 Not Found** pada server sumber).
- **Dokumen / Unduhan:** Tidak ada.

---

### 4.3. Fasilitas & Ekstrakurikuler

#### 7. Fasilitas SMK Darul Amal
- **Nama Halaman:** Fasilitas
- **URL Sumber:** `https://smkdarulamal.sch.id/fasilitas-smk-darul-amal/`
- **Judul:** `Fasilitas – SMK DARUL AMAL BABELAN BEKASI`
- **Meta Description:** *(Kosong pada sumber)*
- **Status Akses:** `200 OK` (Dipublikasikan `2020-03-05`)
- **Informasi & Konten Relevan:**
  - Daftar fasilitas yang tertera pada halaman web:
    1. **Bengkel Praktek Mesin** (3 slot gambar pada sumber — seluruhnya 404)
    2. **Laboratorium Komputer** (2 slot gambar — seluruhnya 404)
    3. **Internet** (tanpa foto)
    4. **Pondok Pesantren** (2 slot gambar — seluruhnya 404)
    5. **Sarana Ibadah** (2 slot gambar — seluruhnya 404)
    6. **Lapangan Olahraga** (2 slot gambar — seluruhnya 404)
  - *Tambahan fasilitas dari Brosur Resmi SPMB 2026/2027:* **Ruang Belajar, Perpustakaan, Ruang Praktek Akuntansi, Musholla, dan Studio Musik**.
  - *Catatan:* Halaman web tidak memuat teks deskripsi per fasilitas.
- **Gambar Digunakan:** 11 foto fasilitas pada galeri Elementor (seluruhnya **404 Not Found** di server sumber; lihat `asset-inventory.csv`).
- **Dokumen / Unduhan:** Tidak ada.

#### 8. Ekstrakurikuler SMK Darul Amal
- **Nama Halaman:** Ekstarkurikuler SMK Darul Amal *(typo slug pada sumber)*
- **URL Sumber:** `https://smkdarulamal.sch.id/ekstarkurikuler-smk-darul-amal/`
- **Judul:** `Ekstarkurikuler SMK Darul Amal – SMK DARUL AMAL BABELAN BEKASI`
- **Meta Description:** *(Kosong pada sumber)*
- **Status Akses:** `200 OK` (Dipublikasikan `2020-03-05`)
- **Informasi & Konten Relevan:**
  - Definisi pembuka: *"Ekstrakurikuler adalah kegiatan pendidikan yang dilakukan oleh peserta didik di luar jam belajar kurikulum standar sebagai perluasan dari kegiatan kurikulum dan dilakukan di bawah bimbingan sekolah dengan tujuan untuk mengembangkan kepribadian, bakat, minat, dan kemampuan peserta didik yang lebih luas atau di luar minat yang dikembangkan oleh kurikulum."*
  - Daftar cabang pada halaman Ekstrakurikuler (8): **Futsal**, **Marching Band** *(Gita Bahana)*, **Pramuka** *(Kholbiwasa Gudep 02183–02184)*, **Band** *(Plada Band)*, **Paskibraka** *(Paskipada)*, **Pencak Silat** *(IPSI)*, **Volly Club**, **Marawis**.
  - Tambahan cabang pada Home (2025/07): **Club Komputer** (*Computer Science Club*) & **Rohis** (*Rohis SMK Darul Amal*).
  - Tambahan cabang pada Brosur 2026: **Hadroh** & **Grup Band**.
- **Gambar Digunakan:** 43 foto galeri `Ekstrakurikuler-*-SMK-Darul-Amal-Bekasi-*.webp` (seluruhnya **404 Not Found** di server sumber). 8 gambar emblem/ikon di Beranda (`255x200`) berhasil diunduh **200 OK**.
- **Dokumen / Unduhan:** Tidak ada.

---

### 4.4. PPDB / SPMB & Brosur

#### 9. Halaman Informasi PPDB (Website Utama)
- **Nama Halaman:** PPDB SMK Darul Amal
- **URL Sumber:** `https://smkdarulamal.sch.id/ppdb-smk-darul-amal/`
- **Judul:** `PPDB SMK Darul Amal – SMK DARUL AMAL BABELAN BEKASI`
- **Status Akses:** `200 OK` (Dipublikasikan `2020-03-05`, aset biaya diperbarui `2026-04`)
- **Informasi & Konten Relevan:**
  - **Jadwal PPDB:** Bulan Maret – Juli
  - **Waktu Pendaftaran:** Senin – Sabtu, pukul `08.00 – 17.00 WIB`
  - **CTA Brosur:** `Lihat Brosur` → `/index.php/brosur/`
  - **Syarat Pendaftaran (11 Poin Verbatim):**
    1. Menyerahkan Photo Copy Surat Keterangan Lulus SMP / MTS
    2. Menyerahkan Photo Copy Ijazah SMP/MTs yang di Legalisir 2 Lembar
    3. Menyerahkan Photo Copy Akte Kelahiran / Surat Kena *(sic: Kenal)* Lahir Dari Desa Setempat 2 Lembar
    4. Menyerahkan Photo Copy Kartu NISN 2 Lembar
    5. Menyerahkan Photo Copy Kartu Keluarga 2 Lembar
    6. Menyerahkan Photo Copy KTP Orang Tua 2 Lembar
    7. Pas Photo Ukuran 2x3 dan 3x4 Masing-Masing 3 Lembar
    8. Map Warna Merah Teknik Mesin 2 Buah (Ket. 1 Map Business File & Map Karton/Biasa)
    9. Map Warna Biru Akuntansi 2 Buah (Ket. 1 Map Business File & Map Karton/Biasa)
    10. Mencantumkan Nomor Handphone
    11. Membayar dan Melunasi Keuangan Pendaftaran
  - **Rincian Biaya Pendaftaran (Diekstrak dari gambar resmi `biaya-new.jpg.jpeg` edisi April 2026):**
    1. Pendaftaran / Formulir: `Rp. 150.000`
    2. Bangunan (Bagi Lulusan Di Luar Darul Amal): `Rp. 1.000.000`
    3. SPP Bulan Juli: `Rp. 200.000`
    4. Seragam (Batik, PDH, Almamater/Werpak, Olahraga): `Rp. 800.000`
    5. Atribut Pakaian: `Rp. 30.000`
    6. Kegiatan Ta'aruf MPLS: `Rp. 150.000`
    - **JUMLAH TOTAL (Pendaftar Umum):** **Rp. 2.330.000**
    - **Lulusan Darul Amal:** **Rp. 1.830.000**
    - **YATIM:** **Rp. 1.130.000** *(+ keterangan **SPP GRATIS UNTUK YATIM** di Brosur 2026)*
  - **Iframe Formulir:** `https://docs.google.com/forms/d/e/1FAIpQLSfHdiQcI647mXfEQQNPi2_tgUROSN02vgYbF8z_Ede_YrJcvw/viewform?embedded=true`
- **Gambar Digunakan:** `biaya-new.jpg.jpeg` (996x754 — 200 OK), `Header-PPDB-Online-Telusur-Alumni.jpg` (**404 Not Found**).

#### 10. Portal PPDB Online (Subdomain Khusus)
- **Nama Halaman:** PPDB SMK Darul Amal (Portal PPDB Perorangan)
- **URL Sumber:** `https://ppdb.smkdarulamal.sch.id/`
- **Judul:** `PPDB SMK Darul Amal – SMK DARUL AMAL BABELAN BEKASI`
- **Status Akses:** `200 OK`
- **Informasi & Konten Relevan:**
  - Memuat informasi Jadwal, Waktu, 11 Syarat Pendaftaran & gambar `biaya-new.jpg.jpeg`.
  - Menyediakan tautan masuk pendaftar (`https://ppdb.smkdarulamal.sch.id/user/login.php` — *"Sudah mendaftar? Login akun pengguna"*).
  - Menyediakan **Formulir Pendaftaran Online 9 Bagian** untuk **Tahun Ajaran 2027 / 2028** *(selisih 1 tahun dibanding Brosur 2026/2027)*:
    - 01. Data Pendaftaran (Email, Jurusan: Akuntansi Keuangan Lembaga / Teknik Mekanik Industri)
    - 02. Identitas Calon Siswa (NIK KK, NIK Calon Siswa, Nama Lengkap, JK, NISN, Tempat & Tanggal Lahir, Agama)
    - 03. Data Asal Sekolah (SMP/MTs/Sederajat — pencarian NPSN atau input manual)
    - 04. Alamat dan Kontak (Alamat, RT, RW, Dusun, Provinsi, Kab/Kota, Kecamatan, Desa/Kelurahan, Transportasi, No HP/Telp, Email Siswa)
    - 05. Informasi KPS (Penerima KPS Ya/Tidak, No KPS)
    - 06. Data Periodik (Tinggi Badan, Berat Badan, Jarak & Waktu Tempuh, Jumlah Saudara Kandung)
    - 07. Catatan Prestasi (Jenis, Tingkat, Nama Prestasi)
    - 08. Orang Tua Calon Siswa (Data Ayah & Ibu Kandung: Nama, Tahun Lahir, Pekerjaan, Pendidikan, Penghasilan/Bulan)
    - 09. Pernyataan & Kirim Pendaftaran.
- **Gambar Digunakan:** `assets/favicon.png?v=2` (64x64 — 200 OK), `assets/Logo-SMK-Darul-Amal-Bekasi.webp` (identik dengan logo header utama — 200 OK), `assets/biaya-new.jpg.jpeg` (996x754 — 200 OK).

#### 11. Brosur Digital
- **Nama Halaman:** Brosur
- **URL Sumber:** `https://smkdarulamal.sch.id/brosur/`
- **Judul:** `Brosur – SMK DARUL AMAL BABELAN BEKASI`
- **Status Akses:** `200 OK` (Diperbarui `2026-07-16`)
- **Informasi Tambahan yang Diekstrak dari Visual Brosur 2026/2027:**
  - **Judul Program:** `SPMB — Sistem Penerimaan Murid Baru Tahun Pelajaran 2026 / 2027`
  - **Tagline:** *"Sekolah Unggul, Berkarakter, dan Berprestasi"*
  - **Akreditasi:** `A` (Lencana emas Akreditasi A)
  - **Alur Pendaftaran (5 Tahap):**
    1. Mengisi Formulir di website `www.smkdarulamal.sch.id`
    2. Menyerahkan Berkas Pendaftaran
    3. Membayar biaya pendaftaran
    4. Tes minat, bakat dan karakter
    5. Pengumuman penerimaan siswa lolos seleksi
  - **Mitra Kerjasama Industri (7 Entitas Terdaftar):**
    1. Balai Latihan Kerja (BLK) Provinsi
    2. PT. AICOOL
    3. PT. API (Ambulan Pintar Indonesia)
    4. CV. Servitama Teknindo
    5. CV. Rahmajaya Teknik
    6. Instansi Pemerintahan
    7. PT. Unggul Semesta (Unggul Daihen Welding Technology)
  - **Keunggulan Sosial:** **"SPP GRATIS UNTUK YATIM"**
- **Gambar & Tautan Unduhan:**
  - `Brosur-SMK-2026-bagian-depan-A4-scaled-1.png` (2560x1978 — 200 OK)
  - `Brosur-SMK-2026-bagian-dalam-A4-scaled-1.jpg` (2560x1978 — 200 OK)
  - Tautan tombol `Download Brosur` → `brosur-SMK-2026-scaled-1.jpg` (1657x2560 — 200 OK; format `.jpg`, bukan `.pdf`)

#### 12. Data PPDB *(Terkunci)*
- **Nama Halaman:** Data PPDB
- **URL Sumber:** `https://smkdarulamal.sch.id/data-ppdb/`
- **Judul:** `Data PPDB – SMK DARUL AMAL BABELAN BEKASI`
- **Status Akses:** `200 OK` namun **dilindungi kata sandi WordPress** (*"This content is password-protected. To view it, please enter the password below."*). Tidak dilewati / tidak diekstrak sesuai aturan batasan akses.

---

### 4.5. Info Loker / Arsip Berita (Posts & Archives)

> **Catatan Penting:** Seluruh artikel kategori Lowongan Kerja berasal dari rentang **Juni 2019 – Maret 2020** (lebih dari 6 tahun lalu). Website baru **wajib memberi label Arsip / Sudah Ditutup** dan tidak menampilkannya sebagai lowongan aktif.

| No | Nama Pos / Arsip | URL Sumber | Tanggal Terbit | Status | Ringkasan Konten & Gambar |
| :---: | :--- | :--- | :---: | :---: | :--- |
| 13 | Arsip Kategori Lowongan Kerja | `/category/lowongan-kerja/` | — | `200 OK` | Indeks arsip 6 lowongan kerja lama (2019–2020). Thumbnail: `PT-Indoaluminium-Intikarsa-Industri.jpg`. |
| 14 | PT Indoaluminium Intikarsa Industri | `/2020/03/05/pt-indoaluminium-intikarsa-industri/` | 2020-03-05 | `200 OK` | Lowongan Junior Operator Produksi (20–27 th, SMK Mesin/Otomotif, sertifikat PPKPI/BLK, TB min 165 cm). Gambar: `PT-Indoaluminium-Intikarsa-Industri.jpg` (200 OK), `Chat-via-whatsapp-1-1.png` (**404**). |
| 15 | Lowongan PT Framas Indonesia | `/2019/07/23/lowongan-pt-framas-indonesia/` | 2019-07-23 | `200 OK` | Rekrutmen bagi alumni BLK Bekasi (seleksi 23 Juli 2019 di BLK Kompetensi Jl. KH Agus Salim No. 206 Bekasi). Thumbnail di WP Media ID 2285 (`PT-Framas-Indonesia.jpg` 200 OK). |
| 16 | Lowongan PT Nusahadi Citraharmonis (Magang #2) | `/2019/07/23/lowongan-pt-nusahadi-citraharmonis-2/` | 2019-07-23 | `200 OK` | Loker Magang seleksi 26 Juli 2019 di Kawasan Industri MM2100 Blok DD-4 Cikarang Barat. Kontak panitia BLK: Bu Tiromli, Bu Siska, Melati. Thumbnail di WP Media ID 2286 (`PT-Nusahadi-Citraharmonis.jpg` 200 OK). |
| 17 | Lowongan PT NS Group | `/2019/07/22/lowongan-pt-ns-group/` | 2019-07-22 | `200 OK` | Tidak ada teks; isi berupa gambar flyer `PT-NS-Group-2-1-1-1.jpg` (**404 Not Found** pada halaman pos; tersedia banner arsip WP Media ID 2284 `PT-NS-Group.jpg` 200 OK). |
| 18 | Lowongan PT Hitachi Construction Machinery Indonesia | `/2019/07/06/lowongan-pt-hitachi-construction-machinery-indonesia/` | 2019-07-06 | `200 OK` | Program Pemagangan (OJT) Welding, Painting, Assembly PT HCMI (batas berkas 12 Juli 2019). Tanpa gambar konten. |
| 19 | Lowongan PT Nusahadi Citraharmonis (Magang #1) | `/2019/06/21/lowongan-pt-nusahadi-citraharmonis/` | 2019-06-21 | `200 OK` | Tes penerimaan 25 calon karyawan magang tanggal 25 Juni 2019 di MM2100 Cikarang Barat. Gambar: `Chat-via-whatsapp-1-1.png` (**404**). |
| 20 | Hello world! | `/2026/07/16/hello-world/` | 2026-07-16 | `200 OK` | Pos bawaan instalasi WordPress (*"Welcome to WordPress. This is your first post..."*). Dihapus/diabaikan pada website baru. |

---

### 4.6. Halaman Bawaan, Teknis & Arsip Tambahan (Tidak Dimigrasi sebagai Konten Publik)

| No | Halaman / Arsip | URL Sumber | Status | Keterangan Audit |
| :---: | :--- | :--- | :---: | :--- |
| 21 | Sample Page | `/sample-page/` | `200 OK` | Halaman contoh default WordPress ("XYZ Doohickey Company"). |
| 22 | Sample Page (2) | `/sample-page-2/` | `200 OK` | Halaman contoh default WordPress duplikat. |
| 23 | Laman Contoh | `/laman-contoh/` | `200 OK` | Halaman contoh default WordPress bahasa Indonesia. |
| 24 | ThemeNcode PDF Viewer | `/themencode-pdf-viewer/` | `200 OK` | Halaman internal plugin PDF viewer ("This page is used for Viewing PDF"). |
| 25 | ThemeNcode PDF Viewer SC | `/themencode-pdf-viewer-sc/` | `200 OK` | Halaman shortcode internal plugin PDF viewer. |
| 26 | Footer Template CPT | `/footer/footer/` | `200 OK` | Post type template footer (`elementor/footer`) dengan data kontak & spam terinjeksi. |
| 27 | Arsip Kategori Uncategorized | `/category/uncategorized/` | `200 OK` | Hanya berisi pos *Hello world!*. |
| 28 | Arsip Tag Lowongan Kerja Bekasi | `/tag/lowongan-kerja-bekasi/` | `200 OK` | Berisi 6 pos loker lama (2019–2020). |
| 29 | Arsip Tag Lowongan Kerja SMK | `/tag/lowongan-kerja-smk/` | `200 OK` | Berisi 6 pos loker lama (2019–2020). |
| 30 | Arsip Penulis (`dana`) | `/author/dana/` | `200 OK` | Arsip seluruh pos oleh user `dana` (1 Hello world + 6 loker lama). |
