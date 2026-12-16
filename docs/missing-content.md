# Missing Content & Source Discrepancies — SMK Darul Amal Babelan Bekasi

Dokumen ini mencatat seluruh konten, aset media, dokumen unduhan, dan inkonsistensi faktual yang **belum ditemukan**, **rusak (HTTP 404)**, **terkunci kata sandi**, atau **memerlukan konfirmasi sekolah** berdasarkan audit menyeluruh terhadap `https://smkdarulamal.sch.id/` dan `https://ppdb.smkdarulamal.sch.id/`.

Sesuai prinsip akurasi konten, item di bawah ini **tidak boleh dikarang atau diganti gambar AI secara diam-diam**. Pada Fase 5, seluruh bagian terkait akan diberi label transparan atau menanti pasokan materi resmi dari pihak sekolah.

---

## 1. Aset Gambar Hilang / Rusak (HTTP 404 Not Found) di Server Referensi

Dari total **85 aset gambar unik** yang terdeteksi dalam HTML halaman referensi, sebanyak **62 berkas arsip tahun 2020 dan 2022 mengembalikan `HTTP 404 Not Found`** (kemungkinan hilang saat migrasi hosting WordPress sekitar Juli 2025).

| Kategori | Jumlah Hilang (404) | Rincian Aset yang Hilang di Sumber | Dampak pada Website Baru |
| :--- | :---: | :--- | :--- |
| **Branding** | 1 | `Logo-SMK-Darul-Amal-Babelan-Bekasi-2.png` (2020) | Tergantikan oleh `logo-smk-darul-amal-header.webp`, `favicon-smk-darul-amal.webp`, dan `public/images/logo.png` (200 OK). |
| **Hero** | 1 | `Banner-SMK-Darul-Amal-Bekasi.webp` (2022) | Tergantikan oleh `hero-banner-smk-darul-amal-2025.webp` (1920x641, 200 OK). |
| **Profil Pimpinan** | 1 | `Ir-Rahmat-Sapaat-M.Pd_.png` (Foto Kepala Sekolah) | **Perlu foto resmi Kepala Sekolah aktif 2026.** Jangan gunakan foto generik/AI. |
| **Program Keahlian (AKL & TMI)** | 2 | `accounting.jpg` (AKL) dan `0_JYMpoEBCEWYs82oc.png` (TMI) | **Perlu foto praktik siswa jurusan AKL & TMI.** *(Catatan: dalam `brosur-ppdb-smk-2026-depan-a4.png` terdapat foto kegiatan pengelasan, CNC/bubut, & lab komputer di bingkai kolase brosur, namun file terpisah resolusi penuhnya belum tersedia).* |
| **Fasilitas Sekolah** | 11 | Bengkel Praktikum TMI (3 foto), Lab Komputer (2 foto), Lapangan Olahraga (2 foto), Pondok Pesantren (2 foto), Sarana Ibadah (2 foto) | **Seluruh foto individual fasilitas hilang (404).** Perlu penyediaan ulang dari arsip sekolah agar halaman Fasilitas & Galeri tidak menggunakan foto stok palsu. |
| **Galeri Ekstrakurikuler** | 43 | Band (4), Futsal (4), Marawis (5), Marching Band (6), Paskibra (8), Pramuka (6), Silat (6), Volly (4) | **Seluruh 43 foto dokumentasi ekskul 2022 hilang (404).** Saat ini hanya tersedia 8 emblem logo ekstrakurikuler (`255x200`, 200 OK). |
| **PPDB Header** | 1 | `Header-PPDB-Online-Telusur-Alumni.jpg` | Tersedia banner 2025 dan Brosur 2026 lengkap sebagai pengganti fungsional. |
| **Info Loker / BKK** | 2 | `PT-NS-Group-2-1-1-1.jpg` (flyer loker 2019) & `Chat-via-whatsapp-1-1.png` | Flyer asli PT NS Group 404, namun banner thumbnail `PT-NS-Group.jpg` (810x450) tersedia (200 OK). |

---

## 2. Konten Wajib Website Baru yang Belum Tersedia di Situs Referensi

1. **Sejarah Sekolah & Legalitas Lembaga (`Profil`)**
   - Tidak ditemukan pada halaman Profil SMK maupun Profil Yayasan.
   - **Data yang belum ada:** Tahun berdiri SMK Darul Amal, nama pendiri, SK Izin Operasional/Pendirian, Nomor Pokok Sekolah Nasional (NPSN), riwayat kepemimpinan, serta akta legalitas YAPKIS.
   - *Catatan:* Di kode sistem informasi sebelumnya tertulis kota "Indramayu" dan alamat fiktif "Jl. Pendidikan No. 1, Jakarta Selatan" pada template `welcome.blade.php` lama — seluruhnya wajib diperbaiki ke **Kp. Buni RT.014/08, Desa Buni Bakti, Babelan, Kab. Bekasi**.

2. **Berita, Artikel Kegiatan & Prestasi Sekolah Terkini (`Berita & Informasi`)**
   - Situs referensi tidak memiliki berita/artikel sekolah sama sekali selain 1 pos bawaan `Hello world!` (2026-07-16) dan 6 info lowongan kerja lama (2019–2020).
   - **Yang belum ada:** Liputan kegiatan sekolah (MPLS, LKS, wisuda, kunjungan industri, bakti sosial), pengumuman kelulusan/kalender akademik, maupun daftar prestasi siswa/ekstrakurikuler terkini.

3. **Lowongan Kerja BKK Aktif**
   - Seluruh 6 postingan pada kategori *Lowongan Kerja* berasal dari tahun **2019–2020**.
   - **Kewajiban Akurasi:** Tidak boleh menampilkan loker 2019–2020 sebagai lowongan aktif. Harus ditampilkan dalam sub-tab/label **"Arsip BKK (2019–2020 — Ditutup)"** hingga sekolah menyediakan info loker terbaru.

4. **Deskripsi, Jadwal, dan Pembina per Fasilitas & Ekstrakurikuler**
   - Halaman Fasilitas dan Ekstrakurikuler referensi hanya mencantumkan judul poin dan foto (yang kini 404).
   - **Yang belum ada:** Spesifikasi ruang (kapasitas lab/bengkel, daftar mesin/perangkat), uraian pembina ekstrakurikuler, jadwal latihan rutin, dan catatan prestasi tiap ekskul (termasuk klarifikasi daftar cabang seperti *Hadroh* vs *Marawis* serta *Club Komputer* & *Rohis* antara Beranda, Halaman Ekskul, dan Brosur 2026).

5. **Dokumen Unduhan Resmi PDF (`/public/documents`)**
   - Tombol *"Download Brosur"* pada `/brosur/` menaut ke berkas JPEG (`brosur-SMK-2026-scaled-1.jpg`), bukan `.pdf`. Plugin *ThemeNcode PDF Viewer* terpasang di WordPress tetapi tidak ada dokumen PDF terlampir pada halaman publik mana pun.
   - **Yang belum ada:** Brosur PPDB dalam format PDF siap cetak, Buku Saku/Tata Tertib Siswa, Silabus Kurikulum AKL & TMI, serta Kalender Akademik PDF.

6. **Video Profil Resmi / Dokumentasi Video Tertanam**
   - Tautan YouTube resmi tersedia (`youtube.com/channel/UCxIdRArU7wb2JvKnZ_FWuUA` / `@smkdarulamal3590`), namun pada situs referensi belum ada video spesifik yang disematkan.

---

## 3. Kesalahan Editorial, Kontradiksi & Konten Bermasalah pada Situs Referensi

Beberapa temuan di situs asli harus **ditandai atau dikonfirmasi pihak sekolah** sebelum dipublikasikan secara definitif:

1. **Kesalahan Copy-Paste Visi & Misi Jurusan Teknik Mekanik Industri (TMI):**
   - Pada `https://smkdarulamal.sch.id/kompetensi-keahlian-teknik-mekanik-industri/`, bagian **Visi** dan **Misi** masih tertulis *"di bidang Keuangan"* dan *"dalam bidang Akuntansi"* (salinan keliru dari halaman Akuntansi).
   - **Tindakan Fase 5:** Jangan mengarang Visi & Misi TMI secara sepihak; tandai pada halaman TMI bahwa Visi & Misi resmi khusus kompetensi keahlian TMI sedang menunggu pembaruan/konfirmasi kaprodi TMI (sambil mengacu pada Visi & Misi SMK Darul Amal secara umum).

2. **Inkonsistensi Tahun Ajaran PPDB & Penamaan:**
   - Brosur resmi (diunggah 2026-04) bertuliskan **SPMB Tahun Pelajaran 2026 / 2027**.
   - Formulir portal `https://ppdb.smkdarulamal.sch.id/` bertuliskan **Tahun Ajaran 2027 / 2028**.
   - Menu navigasi menggunakan istilah `PPDB Online`, sedangkan brosur menggunakan istilah resmi terbaru `SPMB (Sistem Penerimaan Murid Baru)`.

3. **Nomor Kontak Panitia SPMB 11 Digit:**
   - Pada `Brosur-SMK-2026-bagian-depan-A4-scaled-1.png`, nomor kontak atas nama `S.M. Kubro, A.Md.Kom` tertulis `0856 8574 462` (11 digit, kemungkinan kurang 1 digit atau format lama). Perlu konfirmasi pihak panitia agar tombol WhatsApp tidak salah tujuan.

4. **Teks Profil Yayasan yang Tercampur & Typo:**
   - Halaman Profil Yayasan memuat 5 butir misi bernuansa pemerintahan daerah (*"Menciptakan Kabupaten yang kondusif"*, *"Mengemukakan pemerintahan yang bersih dan berwibawa"*). Halaman baru perlu merapikan penyajian atau menandai konteks teks asli yayasan secara hati-hati tanpa memalsukan isi.
   - Typo pada sumber: *Ekstarkurikuler*, *Perserta Didik*, *Mencipatakan*, *Surat Kena Lahir*. Perbaikan ejaan baku Bahasa Indonesia diperbolehkan tanpa mengubah makna faktual.

5. **Metadata SEO & Halaman Terproteksi / Spam:**
   - Seluruh halaman situs sumber tidak memiliki `<meta name="description">`.
   - Halaman `/data-ppdb/` terkunci kata sandi WordPress (`password-protected`) sehingga datanya tidak tersedia untuk publik.
   - Footer HTML asli mengandung puluhan tautan SEO spam eksternal berbahaya — **wajib dibersihkan total** pada rebuild.
