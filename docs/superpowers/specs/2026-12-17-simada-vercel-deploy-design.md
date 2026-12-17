# SIMADA — Deploy ke Vercel + MySQL Cloud

**Tanggal:** 2026-12-17
**Status:** Berjalan — verifikasi lokal SELESAI, menunggu kredensial TiDB + R2 dari pemilik
**Repo:** `C:\startup\SIMADA` → `github.com/hapistampan/SIMADA` (branch `main`)

---

## 1. Intent & Why

SIMADA (Sistem Informasi Akademik, Absensi Siswa & SPK SMART — SMK Darul Amal) udah
jalan sebagai aplikasi Laravel tapi belum pernah live. Tujuan dokumen ini: **mengubah
repo jadi production deployment yang bisa diakses tim sekolah dari browser**, tanpa
menambah atau mengubah fitur.

Kenapa Vercel: repo ini memang sudah disiapkan untuk Vercel oleh collaborator
sebelumnya (`vercel.json`, `api/index.php` dengan penanganan serverless, dan 3 commit
terakhir semuanya perbaikan spesifik Vercel). Membangun jalur deploy lain berarti
membuang pekerjaan itu.

---

## 2. Goals

- G1. Aplikasi live di Vercel, bisa diakses publik, halaman publik + login jalan.
- G2. Database MySQL di cloud (bukan SQLite, bukan MySQL lokal) — persistent.
- G3. Seluruh 40 migration + seed dieksekusi sekali dengan bersih.
- G4. Login ke-4 role (admin, guru, siswa, kepala_sekolah) berfungsi.
- G5. Upload bukti absen/sertifikat persisten (tidak hilang antar deploy).
- G6. Kredensial tidak pernah masuk ke git.

## 3. Non-Goals

- Nggak nambah fitur baru.
- Nggak redesign UI / nggak sentuh `CLAUDE.md` design rules (anti-AI-slop).
- Nggak ganti stack (tetap Laravel + Blade + Tailwind).
- Nggak setup CI/CD otomatis — deploy manual via `vercel --prod` dulu.
- Nggak migrasi data produksi lama (belum ada; app belum pernah live).

## 4. Anti-Goals (gagal walau teknis "berhasil")

- **AG1. Data hilang.** Upload bukti absen/sertifikat lenyap karena disk serverless
  temporary, atau DB-nya SQLite yang tiap deploy di-reset.
- **AG2. Kredensial bocor.** `.env`, token R2/TiDB/Vercel masuk ke commit.
- **AG3. Akun default publik hidup di production.** `admin@sekolah.com`/`admin123`
  bisa dipakai siapa pun yang baca repo.
- **AG4. Situs live tapi 500 di semua halaman** (DB salah, APP_KEY kosong, TLS gagal).

---

## 5. Constraints (fakta teknis, bukan pilihan)

| # | Constraint | Sumber |
|---|---|---|
| C1 | Laravel **v13.5.0**, butuh PHP `^8.3` | `composer.lock` |
| C2 | Runtime Vercel `vercel-php@0.7.4` = **PHP 8.3.x**, include `pdo_mysql`, `mysqli`, `mysqlnd` | npm `vercel-php` README |
| C3 | **Nggak bisa `php artisan` di Vercel.** Migration & seed wajib jalan dari mesin lokal. | sifat serverless |
| C4 | **Disk Vercel ephemeral.** File yang ditulis ke `storage/` hilang. | sifat serverless |
| C5 | Migration memakai **raw MySQL DDL**: `DB::statement("ALTER TABLE ... MODIFY COLUMN ... ENUM(...)")` (3 migration) + `->change()` (4 tempat). **Ini mematikan bila pakai Postgres.** | `database/migrations/*` |
| C6 | **Nggak perlu `npm run build`.** Nol `@vite` di 67 blade; aset statis di `public/css/style.css` + Tailwind via CDN. `buildCommand` sekarang (cuma `composer install`) sudah benar. | grep `resources/views` |
| C7 | Vercel CLI sudah login sebagai akun **`luthinaja`** | `vercel whoami` |
| C8 | Aset gambar publik cuma 8 file; `public/build` tidak ada dan di-`.gitignore` (tidak masalah, lihat C6) | cek filesystem |
| C9 | `.vercelignore` sudah mengecualikan `/docs`, `/skills`, `/CLAUDE.md`, `/tests` | `.vercelignore` |

---

## 6. Approaches

### A. Pakai MySQL sekolah yang sudah ada (cPanel/hosting)
Minta kredensial DB ke tim + izinkan remote access (cPanel → *Remote MySQL*).
- **Plus:** gratis, data tetap satu tempat, nggak daftar akun baru.
- **Minus:** butuh izin tim; shared hosting sering memblokir port 3306 dari luar;
  kalau hosting-nya mati, production ikut mati.
- **Ditolak karena:** bergantung pada pihak lain yang tidak ada di percakapan ini,
  dan bisa berhenti di tengah jalan menunggu akses.

### B. Buat MySQL cloud baru khusus deploy — **DIPILIH**
TiDB Cloud **Starter** (MySQL-compatible, wire protocol + TLS).
- **Plus:** $0/bulan (free allowance **5 GiB row storage + 50M Request Units/bulan
  per instance**, sampai 5 instance — jauh lebih dari cukup untuk aplikasi sekolah);
  port 3306-style selalu terbuka dari mana pun; ada **integration resmi Vercel**;
  mandiri, tidak menunggu siapa pun.
- **Minus:** akun baru; **bukan MySQL 100%** — ada risiko inkompatibilitas DDL (lihat §8 R1).
- **Dipilih karena:** satu-satunya opsi yang sepenuhnya di bawah kendali kita, gratis,
  dan memenuhi constraint "MySQL" dari pemilik.

### C. Local dulu (Laragon), Vercel belakangan
MySQL 8.0.30 sudah terpasang di mesin ini.
- **Plus:** paling cepat kelihatan hasilnya.
- **Minus:** **bukan deploy.** Menunda bagian yang justru jadi tugas.
- **Ditolak karena:** tidak memenuhi intent. Bisa dipakai sebagai *langkah verifikasi*
  di dalam B (lihat §7 tahap 2), bukan sebagai pengganti.

---

## 7. Decisions (yang sudah diputuskan)

1. **Target:** Vercel production, akun `luthinaja`, deploy via `vercel --prod`
   dari `C:\startup\SIMADA`.
2. **Database:** TiDB Cloud Starter, MySQL-compatible, koneksi TLS.
   - `config/database.php` sudah mendukung `MYSQL_ATTR_SSL_CA` → tinggal set env.
   - Port dan CA diambil dari string koneksi TiDB (bukan default 3306).
3. **Migration & seed:** dijalankan **lokal** (`php artisan migrate --force`) ke DB
   remote. Tidak ada mekanisme migration di Vercel.
4. **Aset:** tetap statis. `buildCommand` **tidak** ditambah `npm run build` (C6).
5. **Session/cache/queue:** sudah benar di `vercel.json`
   (`SESSION_DRIVER=cookie`, `CACHE_STORE=array`, `QUEUE_CONNECTION=sync`).
6. **Upload:** wajib `UPLOAD_DISK=s3` **dan** `FILESYSTEM_DISK=s3` + Cloudflare R2
   (lihat §8 R2) — ini syarat G5.
7. **`.env` produksi** tidak pernah di-commit (`.gitignore` sudah menutup `.env*`).
   Nilai env diisi sebagai **environment variables di dashboard Vercel**.

### Keputusan builder (call saya, bukan persetujuan pemilik)

- **D1 — `FILESYSTEM_DISK=s3` ikut diset.** Terverifikasi di kode: write memakai
  `config('filesystems.upload_disk')` (`AttendanceController:237`, `GuruController:159`),
  tetapi **10 tempat di view membaca dengan `Storage::url(...)` yang memakai disk
  _default_** (`FILESYSTEM_DISK`, default `local`). Tanpa D1, file masuk R2 tapi semua
  link "Bukti" jadi `/storage/...` → mati. D1 murni env, **tanpa ubah kode**, jadi tidak
  melanggar non-goal "tanpa ubah fitur".
- **D2 — CA TiDB dibundel sebagai file publik `certs/tidb-ca.pem`.**
  `config/database.php` meneruskan `MYSQL_ATTR_SSL_CA` ke PDO, yang butuh **path file**,
  bukan isi PEM. Sertifikat CA itu publik, jadi meng-commit-nya tidak melanggar G6.
  Path-nya diisi di env sebagai `MYSQL_ATTR_SSL_CA=certs/tidb-ca.pem`.
- **D3 — Scope Vercel: personal `luthinaja`, nama project `simada`.** Tidak ada
  `.vercel/` di repo, jadi deploy pertama akan membuat project baru. Bisa dipindah ke
  team nanti. Menentukan hostname default → terkait Q3.
- **D4 — Backup database tidak masuk scope v1.** TiDB Starter memang bukan backup
  harian; risikonya diterima untuk rilis pertama dan dicatat di sini agar sadar.
- **D5 — AI chatbot tidak diberi key di v1.** `AiRouterService:74` mengembalikan
  `error: 'unconfigured'` bila key kosong → **tanpa 500**, widget hanya tidak bisa
  membalas. `.env.example` juga tidak punya key. Dapat key nanti tinggal isi env.
- **D6 — 4 password default diganti acak, walau datanya asli.** Data seed memang asli
  (§10 Q1), tetapi `admin123` / `kepala123` / `guru123` / `siswa123` tertulis terbuka
  di `DatabaseSeeder:23,31,39,47` — siapa pun yang membaca repo langsung jadi admin.
  Ini melanggar AG3. **Call:** seed jalan penuh, lalu keempat password diganti ke string
  acak 16 karakter dan diserahkan ke pemilik **satu kali**. Pemilik bebas mengganti
  kapan pun. Bila pemilik justru ingin `admin123` dipertahankan, tinggal bilang —
  ini call, bukan keharusan.
  **UPDATE (2026-12-17): pemilik MEMUTUSKAN mempertahankan password default —
  D6 tidak dijalankan; risiko AG3 diterima secara sadar oleh pemilik.**

### Environment variables yang dibutuhkan di Vercel

```
APP_KEY                     # php artisan key:generate --show
APP_URL=https://simada.vercel.app # dibentuk D3, dijawab Q3
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=mysql
DB_HOST=...                 # host TiDB (bukan 127.0.0.1)
DB_PORT=...                 # port TiDB
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...
MYSQL_ATTR_SSL_CA=certs/tidb-ca.pem   # path file, bukan isi PEM (D2)
UPLOAD_DISK=s3              # jalur WRITE  (AttendanceController:237, GuruController:159)
FILESYSTEM_DISK=s3          # jalur READ   (10x Storage::url() di view) — wajib, lihat D1
AWS_ACCESS_KEY_ID=...       # R2
AWS_SECRET_ACCESS_KEY=...   # R2
AWS_BUCKET=...
AWS_ENDPOINT=...            # R2 endpoint
AWS_URL=...                 # R2 public URL
AWS_USE_PATH_STYLE_ENDPOINT=true
```

Tidak ada `GROQ_API_KEY` / `GEMINI_API_KEY` untuk v1 (D5).

Catatan: `vercel.json` sudah menyetel `APP_ENV`, `APP_DEBUG`, `APP_TIMEZONE`,
`SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION`, `VIEW_COMPILED_PATH` —
variabel di dashboard **menimpa** itu, jadi isi hanya yang berbeda.

---

## 8. Risks

### R1 — DDL mentah bisa gagal di TiDB (risiko terbesar)
Tiga migration menjalankan MySQL mentah, contoh:
`ALTER TABLE attendances MODIFY COLUMN status ENUM('hadir', 'izin', ...) NOT NULL`.
TiDB mendukung `ALTER TABLE ... MODIFY COLUMN` dan tipe `ENUM`, **tapi tidak dijamin
100% kompatibel**, terutama kombinasi `MODIFY COLUMN ... ENUM ... DEFAULT ...`
di `2026_10_27_225520` dan `2026_10_29_111149`.

**Mitigasi:** jalankan `php artisan migrate` ke TiDB **sebelum** deploy Vercel.
Kalau gagal di migration ke-N, rollback lalu pilih jalur cadangan:
- **R1a:** perbaiki migration itu saja (rewrite ke bentuk yang didukung TiDB).
- **R1b:** pindah ke MySQL asli: **Oracle Cloud Always Free VM** (MySQL asli, selalu
  gratis, butuh kartu) atau **AWS RDS free tier 12 bulan**. Migrasi = pindah `DB_HOST`
  saja, kode tidak berubah.
- **R1c (tidak dipilih):** Postgres — mustahil tanpa menulis ulang migration (C5).

### R2 — Upload hilang tanpa R2, dan link-nya bisa mati tanpa `FILESYSTEM_DISK`
Default `UPLOAD_DISK=public` menulis ke disk lokal → hilang tiap deploy (C4).
**Dua jalur berbeda:** write pakai `UPLOAD_DISK`
(`AttendanceController:237`, `GuruController:159,198`), baca pakai disk default
(`Storage::url()` di **10 tempat** view: `attendance`, `attendance_list`,
`certificates`, `rapor`). Set hanya `UPLOAD_DISK=s3` → file di R2, link `/storage/...` mati.
**Mitigasi:** set **keduanya** `UPLOAD_DISK=s3` dan `FILESYSTEM_DISK=s3` (D1).
**Status:** akun R2 **belum ada** — pemilik mendaftar sendiri (§10 Q2). Sampai env R2
diisi, fitur upload menulis ke disk lokal (akan hilang) → **wajib R2 aktif sebelum
ada siswa yang upload.**

### R3 — `installCommand` memakai `dnf` (package manager Amazon Linux)
```
dnf install -y php8.3-cli ... || dnf install -y php-cli ... || true
```
Kalau build image Vercel bukan Amazon Linux, rantai ini gagal diam-diam (`|| true`)
dan `buildCommand` harus menyelamatkan diri dengan meng-install composer via curl.
**Mitigasi:** pastikan build sukses sekali; kalau gagal, ganti `installCommand`
dengan bentuk yang tidak bergantung pada distro.

### R4 — Akun default & data dummy masuk production
`DatabaseSeeder` membuat `admin@sekolah.com`/`admin123`, `kepala@sekolah.com`/`kepala123`,
`guru@sekolah.com`/`guru123`, `siswa@sekolah.com`/`siswa123`, **plus 360 siswa dummy,
25 guru dummy, 44 mata pelajaran, 12 ekskul, nilai & absensi dummy**.
**Mitigasi:** lihat §10 Q1 — keputusan pemilik.

### R5 — `CLAUDE.md` menyebut "Laravel 11"
Faktanya Laravel **13.5.0** (C1). Dokumen itu basi. **Tidak mempengaruhi deploy**,
tapi jangan dipakai sebagai acuan versi.

---

## 9. Urutan Kerja (untuk builder)

**Tergantung pemilik (bisa paralel):** (A) daftar Cloudflare R2 → serahkan 4 nilai AWS;
(B) konfirmasi/ubah 4 password akun (D6).

1. Verifikasi build lokal: `composer install`, `.env`, `php artisan key:generate`.
2. Buat TiDB Cloud Starter (MySQL-compatible), ambil host/port/user/password + CA.
3. Simpan CA sebagai `certs/tidb-ca.pem` (D2), commit-nya aman — sertifikat publik.
4. Set `.env` lokal → `DB_CONNECTION=mysql` + kredensial TiDB + `MYSQL_ATTR_SSL_CA`.
5. **Jalankan `php artisan migrate --force`** ke TiDB. *Gerbang: kalau gagal, hentikan
   dan eskalasi ke R1 — jangan deploy.*
6. **Jalankan `php artisan db:seed --force`** (seed penuh, §10 Q1).
   Lalu ganti 4 password akun ke acak 16 karakter (D6), catat untuk diserahkan.
   *Gerbang: `SELECT COUNT(*) FROM users` harus masuk akal, bukan 0 dan bukan dobel.*
7. Verifikasi lokal: `php artisan serve`, buka `/`, login ke-4 role, buka halaman
   absensi + sertifikat (memastikan relasi seed benar).
8. Set environment variables di dashboard Vercel (tabel §7). Env R2 boleh menyusul
   selama belum ada siswa yang upload (R2).
9. `vercel --prod` → dapat URL `https://simada.vercel.app`.
10. Smoke test production: `/`, `/login`, login 4 role, halaman ber-DB,
    `/css/style.css` (route statis), dan **cek link "Bukti" benar menunjuk R2** (D1).
11. Commit + push (dokumen ini, `certs/tidb-ca.pem`, perubahan apa pun).

---

## 10. Pertanyaan pemilik — SUDAH DIJAWAB

Dokumen ini sudah lewat **builder check** oleh reviewer independen. Tiga pertanyaan
di bawah sudah dijawab; sisanya diselesaikan sebagai call builder (D1–D6 di §7).

**Q1 — Seed apa di production? → SEED PENUH.**
Pemilik menyatakan isi `DatabaseSeeder` itu **data asli**, bukan dummy (meski komentar
di `DatabaseSeeder:64,66` menulis "dummy" — komentar itu basi, abaikan). Jadi seluruh
rantai `DatabaseSeeder` dijalankan: 4 akun, kriteria SPK, 44 mata pelajaran, 25 guru,
360 siswa, 12 ekskul, jadwal, nilai & absensi TA 2026/2027, sertifikat.
**Konsekuensi keamanan ditangani di D6.**

**Q2 — R2: pemilik daftar sendiri.** Belum ada akun. Pemilik mendaftar
(Cloudflare R2, gratis, tanpa kartu) lalu menyerahkan 4 nilai:
`AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_BUCKET`, `AWS_ENDPOINT` + `AWS_URL`.
Langkah pendaftaran masuk ke §9 sebagai tahap tergantung pemilik.
*Bila R2 belum siap saat deploy:* jalankan tahap 1–8 tanpa env R2, fitur upload akan
menulis ke `local` (hilang) — **aktifkan R2 sebelum ada siswa yang upload.**

**Q3 — Domain: `*.vercel.app` dulu.** `APP_URL = https://simada.vercel.app`
(dibentuk D3). Domain sekolah menyusul tanpa deploy ulang.

---

## 11. Yang diserahkan ke builder

Semua di §7 (keputusan), §8 (risikonya sudah bermitigasi), §9 (urutan).
Tiga pertanyaan §10 dijawab pemilik **sebelum** tahap 4 dijalankan.

---

## 12. Log eksekusi

| Tahap §9 | Status | Catatan |
|---|---|---|
| 1. Verifikasi build lokal | ✅ | `composer install` (dev + no-dev) sukses, `php artisan key:generate`, Laravel 13.5.0 |
| 2-4. TiDB + CA + `.env` | ✅ | TiDB Cloud Starter cluster `simada` (AWS Tokyo, MySQL compatible, v8.5.3). CA = ISRG Root X1, disimpan di `certs/tidb-ca.pem`. Koneksi TLS dari lokal terverifikasi, database `simada` dibuat |
| 5. Migrate (gerbang R1) | ✅ **LULUS** | 40/40 migration sukses di TiDB, termasuk 3 raw DDL ENUM — risiko terbesar R1 tidak terjadi |
| 6. Seed (gerbang jumlah data) | ✅ | Seed sukses di TiDB: 1 admin, 1 kepala_sekolah, 27 guru, 361 siswa, 39.710 absensi, 60.508 nilai, 65 sertifikat, 44 mapel — sesuai hasil lokal. Password **tetap default** (D6 dibatalkan pemilik) |
| 7. Verifikasi lokal | ✅ | `/`, `/login`, `/css/style.css` → 200; login 4 role; halaman ber-DB → 200 |
| 8. Env Vercel | ✅ | 11 variabel × Production + Preview (APP_URL, DB_*, MYSQL_ATTR_SSL_CA, UPLOAD_DISK/FILESYSTEM_DISK) + APP_KEY sebagai Secret di kedua environment |
| 9. `vercel --prod` | ✅ | Deploy READY, ter-alias ke `https://simada-rho.vercel.app` |
| 10. Smoke test production | ✅ | `/`, `/login`, `/css/style.css` → 200; login 4 role; 12 halaman ber-DB → 200 (admin/kepala/guru/siswa) |
| 11. Commit + push | ✅ | `86100a2`, `c6feadd` |
| 12. Penyimpanan berkas | ✅ | R2 gugur (aktivasi wajib checkout/kartu) → **Backblaze B2 private + redirect presigned**, lihat §13 |

**Perubahan kode saat tahap verifikasi** (semua murni plumbing/ukuran halaman, tanpa ubah fitur):

1. `config/database.php` — path `MYSQL_ATTR_SSL_CA` relatif kini di-resolve ke `base_path()`.
   PDO butuh path absolut dan cwd Vercel tidak dijamin = root project.
2. `resources/views/admin/users.blade.php` — 389 modal edit per-user diganti **satu modal +
   data JSON** (`EDIT_USER_DATA` + `openEditModal()`). Alasan: 5,85 MB > limit response
   Vercel 4,5 MB → 500 "Response payload too large". Kini **1,46 MB**. Perilaku UI identik
   (verified: form action, NIS/NIP/kelas/mapel terisi benar, toggle group per-role benar).
3. `resources/views/kepala_sekolah/grades.blade.php` — inline style per sel diganti kelas
   CSS (`.gsc` / `.gsclow` / `.gsna`). Alasan sama: 5,86 MB → **1,40 MB**.

**Catatan performa:** halaman berat dulu lambat karena `SubjectScore::finalScoresByStudent()`
menarik **60.508 baris** dan meng-hydrate-nya jadi 60.000 model Eloquent — 46 detik
(24 detik hanya untuk hydrate), padahal query SQL-nya sendiri 2,1 detik. Kini pemilihan
satu baris per (siswa, mapel) dilakukan di SQL lewat window function
(`ROW_NUMBER() OVER (PARTITION BY user_id, subject_id ORDER BY (tipe_nilai='nilai_akhir') DESC, id DESC)`),
sehingga baris turun ke 11.013 dan tidak ada hydrate model.

Hasil: fungsi **46,3s → 1,77s (26x)** dengan hasil **identik 100%** (diverifikasi
membandingkan seluruh 361 siswa terhadap algoritma lama). Halaman `/kepala-sekolah/grades`
lokal **58,8s → 12,5s**; di production TTFB **6,3s** (baseline halaman sederhana 5,3s).

Sisa waktu request production (~5s) adalah boot fungsi + TLS ke TiDB + tulis sesi —
bukan query berat lagi. Belum ada caching (di luar lingkup spec).

---

## 13. Penyimpanan berkas: Cloudflare R2 → Backblaze B2

R2 **tidak dapat dipakai**: aktivasi R2 wajib lewat checkout (kartu atau PayPal) dan
pemilik tidak punya keduanya. Opsi publik gratis lain juga gugur — bucket publik B2
menuntut riwayat pembayaran atau biaya satu kali $1,00.

Solusi yang dipakai: **B2 private + redirect presigned** (tanpa kartu, tanpa masa
berlaku link, tanpa ubah tampilan):

- Bucket `simada` (**private**), endpoint `s3.us-east-005.backblazeb2.com`, region `us-east-005`.
- Application Key `simada` — read/write, dikecualikan hanya ke bucket `simada`, tanpa kedaluwarsa.
- `AWS_URL=/files` → `Storage::url()` menghasilkan `/files/<path>` (8 pemakaian di view, semua `bukti_gambar`).
- Route baru `GET /files/{path}` (publik) me-**redirect 302** ke URL presigned B2 (30 menit).
  Link selalu valid karena ditandatangani ulang tiap kali diminta, dan file diunduh
  langsung dari B2 — bukan lewat fungsi Vercel.
- `UPLOAD_DISK` dan `FILESYSTEM_DISK` keduanya `s3` (tulis dan baca).

Env ditambahkan (× Production + Preview): `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`,
`AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_URL`, `AWS_ENDPOINT`,
`AWS_USE_PATH_STYLE_ENDPOINT`.

**Verifikasi end-to-end di production (17 Des 2026):**

1. `Storage::put()` dari lokal → `bool(true)` — B2 menerima tulisan.
2. `GET /files/attendance_proofs/_probe.txt` → 302 → URL presigned → **200**, isi file cocok.
3. Upload sungguhan lewat form siswa (`POST /siswa/attendance/request`, foto PNG) →
   baris tersimpan dengan `bukti_gambar = attendance_proofs/….png`; halaman
   `GET /siswa/attendance` menampilkan `href="/files/attendance_proofs/….png"`;
   link itu → 302 → **200 `image/png`**.
4. Data tes dikembalikan persis ke kondisi seed (39.710 absensi; baris 39524 kembali
   `sakit` tanpa bukti) dan file tes dihapus dari B2.