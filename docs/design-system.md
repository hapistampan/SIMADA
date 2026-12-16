# Design System — SMK Darul Amal Babelan Bekasi

Sistem desain ini memadukan arahan visual website institusional pendidikan menengah kejuruan (**Navy Blue, Gold, Ivory, dan White**) dengan standar teknis proyek yang sudah terpasang (`CLAUDE.md`, `taste-skill`, `ui-ux-pro-max`, dan `ponytail`).

---

## 1. Prinsip Estetika & Anti-AI-Slop

1. **Institutional Authority & Heritage Craft:** Tampilan website sekolah kejuruan harus memancarkan kredibilitas lembaga pendidikan Islam terakreditasi **"A"**, kehangatan pesantren/karakter, serta ketegasan teknologi industri dan keuangan modern.
2. **Dilarang Keras "AI Slop":**
   - Tidak ada gradien ungu/violet/neon (`#4f46e5`, `#7c3aed`, `#ec4899`, atau bayangan bersinar neon).
   - Tidak ada kartu plastik buram berlebihan (*tacky glassmorphism*) maupun gelembung/bola dekoratif abstrak tanpa makna.
   - Menggunakan permukaan kertas/gading yang bersih, garis tepi `1px solid` presisi, hierarki ruang bernapas (*spacious layout*), dan fotografi sekolah autentik.
3. **Ponytail Minimalism:** HTML semantik ringkas, tidak ada pembungkus CSS berlapis tanpa guna, animasi masuk halus (`prefers-reduced-motion` friendly), dan elemen asli HTML/CSS sebelum menambah dependensi JS berat.

---

## 2. Palet Warna Resmi (Color Tokens)

Palet ini mengombinasikan **Navy Blue, Gold, Ivory, dan White** untuk website publik, sekaligus selaras dengan token internal portal akademik (`#1e40af`, `#15803d`, `#b45309`):

| Peran Token | Nama Warna | Kode Hex | Penggunaan Utama |
| :--- | :--- | :--- | :--- |
| **Primary Dark** | Deep Institutional Navy | `#0B1F3A` | Latar hero editorial, footer premium, teks aksen utama, header tabel |
| **Primary Base** | Academic Navy | `#132F56` | Section penekanan, kartu profil yayasan/sambutan, hover state navy |
| **Primary Accent** | Royal Academic Blue | `#1E40AF` | Tautan interaktif, ring fokus keyboard, tombol portal akademik (konsisten dengan SIAKAD) |
| **Accent Gold** | Heritage Gold | `#C89B3C` | Garis aksen pembagi (*divider*), badge Akreditasi "A", tombol CTA SPMB utama |
| **Gold Contrast** | Deep Antique Gold | `#A1761E` | Teks aksen emas di atas latar terang agar memenuhi kontras aksesibilitas WCAG |
| **Gold Tint** | Soft Parchment Gold | `#FBF6E8` | Latar highlight poin unggulan / pengumuman SPP Yatim |
| **Surface Light** | Pure White | `#FFFFFF` | Latar kartu utama, navbar saat di-scroll, tabel informasi |
| **Surface Warm** | Warm Academic Ivory | `#FAF8F3` | Latar halaman dan selang-seling section editorial (*alternating bands*) |
| **Surface Muted** | Cool Slate Ivory | `#F1F5F9` | Kontainer sekunder, blok catatan status/arsip, tabel zebra striping |
| **Text Primary** | Deep Charcoal Slate | `#0F172A` | Judul H1–H4 dan angka utama |
| **Text Body** | Neutral Charcoal | `#334155` | Paragraf narasi dan daftar kompetensi (minimal kontras > 7:1) |
| **Text Muted** | Muted Slate | `#64748B` | Tanggal, label arsip, breadcrumb, metadata gambar |
| **Border Hairline** | Warm Sand / Slate Border | `#E5E0D5` / `#E2E8F0` | Garis tepi kartu 1px yang bersih dan berkelas |
| **Semantic Success** | Emerald Forest | `#15803D` | Status jadwal aktif, syarat lengkap, indikator terverifikasi |
| **Semantic Warning** | Warm Amber | `#B45309` | Label peringatan konten arsip (2019–2020) atau catatan konfirmasi data |
| **Semantic Danger** | Institutional Crimson | `#B91C1C` | Penanda data/foto rusak 404 pada laporan atau arsip ditutup |

---

## 3. Tipografi (Typography System)

Menggunakan pasangan huruf modern-editorial yang berwibawa dan sangat terbaca di semua ukuran layar:

- **Font Utama UI & Heading (`sans`):** `Plus Jakarta Sans` (Weights: `400, 500, 600, 700, 800`)
- **Font Aksen Editorial (`serif`):** `Playfair Display` atau `Lora` (Weights: `600, 700`, termasuk *italic* untuk kutipan sambutan Kepala Sekolah, motto institusi, dan judul section berkelas)
- **Aturan Angka (`tabular-nums`):** Wajib pada tabel Rincian Biaya PPDB, jam layanan, dan penomoran langkah pendaftaran.

| Elemen | Skala Desktop (`lg`) | Skala Mobile | Line Height & Tracking |
| :--- | :--- | :--- | :--- |
| **Hero H1** | `3rem` (`48px`) – `3.5rem` (`56px`) Bold | `2.125rem` (`34px`) | `leading-[1.12] tracking-[-0.02em]` |
| **Page Title H1** | `2.5rem` (`40px`) Bold | `1.875rem` (`30px`) | `leading-[1.18] tracking-[-0.02em]` |
| **Section Title H2** | `2rem` (`32px`) – `2.25rem` (`36px`) Bold | `1.5rem` (`24px`) | `leading-[1.22] tracking-[-0.015em]` |
| **Card Title H3** | `1.25rem` (`20px`) – `1.375rem` (`22px`) Bold | `1.125rem` (`18px`) | `leading-[1.3]` |
| **Eyebrow / Label** | `0.75rem` (`12px`) Semibold Uppercase | `0.75rem` (`12px`) | `tracking-[0.14em]` (warna `#A1761E` / `#C89B3C`) |
| **Body Lead** | `1.125rem` (`18px`) Regular | `1rem` (`16px`) | `leading-[1.7]` |
| **Body Standard** | `1rem` (`16px`) Regular | `0.9375rem` (`15px`) | `leading-[1.7]` |
| **Caption / Meta** | `0.8125rem` (`13px`) | `0.8125rem` (`13px`) | `leading-[1.5]` |

---

## 4. Tata Letak, Ruang & Geometri (Layout & Spacing)

- **Lebar Maksimum Konten:** `max-w-7xl` (`1280px`) dengan padding horizontal `px-4 sm:px-6 lg:px-8`.
- **Lebar Konten Bacaan Panjang (Artikel / Sambutan):** `max-w-4xl` (`896px`) agar panjang baris tetap ideal (`65–75` karakter per baris).
- **Ritme Vertikal Section:**
  - Desktop: `py-20` (`80px`) hingga `py-24` (`96px`) antar section utama agar lega (*spacious*).
  - Mobile: `py-12` (`48px`) hingga `py-16` (`64px`).
- **Grid Responsif:**
  - Mobile (`< 640px`): 1 kolom bertumpuk dengan celah `gap-6`.
  - Tablet (`640px – 1023px`): 2 kolom (`md:grid-cols-2`).
  - Desktop (`>= 1024px`): 3–4 kolom (`lg:grid-cols-3`, `lg:grid-cols-4`, atau asimetris editorial `lg:grid-cols-12` rasio `7:5` / `5:7`).
- **Sudut Lengkung (Border Radius) Proporsional:**
  - Kartu besar & panel gambar: `rounded-2xl` (`16px`) atau `rounded-xl` (`12px`).
  - Input & tombol sekunder: `rounded-lg` (`8px`).
  - Badge status: `rounded-md` atau `rounded-full` secukupnya untuk pill kecil.

---

## 5. Katalog Komponen UI Utama

1. **Tombol (Buttons):**
   - **Primary CTA (Gold on Navy / Navy on Ivory):** `bg-[#C89B3C] text-[#0B1F3A] hover:bg-[#B88B2E] font-semibold` atau `bg-[#0B1F3A] text-white hover:bg-[#132F56]`.
   - **Secondary Outline:** `border border-[#0B1F3A]/20 text-[#0B1F3A] hover:border-[#0B1F3A] hover:bg-[#FAF8F3]`.
   - **Interactive State:** Transisi cepat `150ms–200ms ease`, ring fokus wajib `focus-visible:ring-2 focus-visible:ring-[#C89B3C] focus-visible:ring-offset-2`, area ketuk minimum `min-h-[44px]` pada mobile.

2. **Kartu Konten (Editorial Cards):**
   - Latar `#FFFFFF`, border `1px solid #E5E0D5`, shadow fisik ringan `0 1px 3px rgba(11, 31, 58, 0.05)`.
   - Hover state halus: `-translate-y-0.5` + shadow `0 12px 24px -8px rgba(11, 31, 58, 0.10)` + transisi border ke `#C89B3C]/50`.

3. **Komponen Penanda Kekosongan / Arsip (`<x-site.missing-notice>`):**
   - Digunakan secara konsisten setiap kali data di situs sumber hilang (404), kosong, atau kadaluarsa (misal foto fasilitas 404, lowongan 2019–2020, Visi Misi TMI, atau Sejarah Sekolah).
   - Gaya visual: permukaan `#FAF8F3` atau `#FFFBEB`, garis putus-putus atau kiri aksen `border-l-4 border-[#B45309]`, ikon informatif, dan keterangan jelas penyebab statusnya tanpa berpura-pura ada.

4. **Fotografi & Optimasi Media:**
   - Menggunakan aset lokal terverifikasi di `/public/images/...` melalui helper `asset()`.
   - Seluruh gambar selain *above-the-fold Hero* wajib memakai `loading="lazy" decoding="async"`.
   - Pembungkus gambar memakai rasio aspek terkunci (`aspect-[16/9]`, `aspect-[4/3]`, `aspect-square`) dengan `object-cover` untuk mencegah pergeseran tata letak (CLS = 0).

---

## 6. Interaksi Mikro, Aksesibilitas & SEO Teknis

- **Smooth Scrolling & Motion:** Menggunakan `scroll-behavior: smooth` pada CSS dan animasi masuk berbasis `IntersectionObserver` yang ringan (menggantikan atau meringankan AOS, dan menghormati `@media (prefers-reduced-motion: reduce)`).
- **Aksesibilitas (WCAG AA/AAA):**
  - Skip-to-main-content link di paling atas DOM.
  - Landmark HTML5 penuh (`<header>`, `<nav aria-label="Utama">`, `<main>`, `<section>`, `<article>`, `<footer>`).
  - Satu `<h1>` unik per halaman, hierarki `<h2>` -> `<h3>` urut, seluruh gambar memiliki `alt` deskriptif Bahasa Indonesia.
- **SEO Metadata Per Halaman:**
  - `<title>` dinamis per halaman (`[Judul Halaman] — SMK Darul Amal Babelan Bekasi`)
  - `<meta name="description">` unik dan faktual untuk ke-9 halaman (memperbaiki kekosongan total meta deskripsi pada situs sumber)
  - Open Graph (`og:title`, `og:description`, `og:image`, `og:url`, `og:type`) dan `<link rel="canonical">`.
