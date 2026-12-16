<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicWebsiteController extends Controller
{
    private function school(): array
    {
        return config('school', []);
    }

    public function home()
    {
        $school = $this->school();
        return view('public.home', [
            'school'   => $school,
            'seo'      => [
                'title'       => 'SMK Darul Amal Babelan Bekasi – Sekolah Menengah Kejuruan Terakreditasi A',
                'description' => 'SMK Darul Amal Babelan Bekasi – sekolah kejuruan terakreditasi A dengan program keahlian Akuntansi & Keuangan Lembaga dan Teknik Mekanik Industri di Kabupaten Bekasi.',
                'og_image'    => 'images/hero/hero-banner-smk-darul-amal-2025.webp',
            ],
        ]);
    }

    public function profil()
    {
        return view('public.profil', [
            'school' => $this->school(),
            'seo'    => [
                'title'       => 'Profil Sekolah – SMK Darul Amal Babelan Bekasi',
                'description' => 'Profil, sejarah, visi & misi, serta yayasan SMK Darul Amal Babelan Bekasi.',
                'og_image'    => 'images/hero/ilustrasi-profil-smk-darul-amal.webp',
            ],
        ]);
    }

    public function programs()
    {
        return view('public.program-keahlian', [
            'school' => $this->school(),
            'seo'    => [
                'title'       => 'Program Keahlian – SMK Darul Amal Babelan Bekasi',
                'description' => 'Program keahlian AKL (Akuntansi & Keuangan Lembaga) dan TMI (Teknik Mekanik Industri) di SMK Darul Amal.',
                'og_image'    => 'images/hero/hero-banner-smk-darul-amal-2025.webp',
            ],
        ]);
    }

    public function programDetail(string $slug)
    {
        $school   = $this->school();
        $programs = $school['programs'] ?? [];
        $program  = collect($programs)->first(function ($p) use ($slug) {
            return ($p['slug'] ?? '') === $slug 
                || strtolower($p['code'] ?? '') === strtolower($slug)
                || ($slug === 'akl' && ($p['code'] ?? '') === 'AKL')
                || ($slug === 'tmi' && ($p['code'] ?? '') === 'TMI');
        });

        if (! $program) {
            abort(404);
        }

        return view('public.program-detail', [
            'school'  => $school,
            'program' => $program,
            'seo'     => [
                'title'       => ($program['name'] ?? $slug) . ' – SMK Darul Amal',
                'description' => $program['description'] ?? '',
                'og_image'    => 'images/hero/hero-banner-smk-darul-amal-2025.webp',
            ],
        ]);
    }

    public function fasilitas()
    {
        return view('public.fasilitas', [
            'school' => $this->school(),
            'seo'    => [
                'title'       => 'Fasilitas – SMK Darul Amal Babelan Bekasi',
                'description' => 'Fasilitas lengkap SMK Darul Amal meliputi laboratorium komputer, bengkel mekanik, perpustakaan, masjid, dan lainnya.',
                'og_image'    => 'images/hero/hero-banner-smk-darul-amal-2025.webp',
            ],
        ]);
    }

    public function ekstrakurikuler()
    {
        return view('public.ekstrakurikuler', [
            'school' => $this->school(),
            'seo'    => [
                'title'       => 'Ekstrakurikuler – SMK Darul Amal Babelan Bekasi',
                'description' => 'Kegiatan ekstrakurikuler SMK Darul Amal: Pramuka, Futsal, Paskibra, Marching Band, Silat, Band, Komputer, Rohis, Volly, dan Marawis.',
                'og_image'    => 'images/hero/hero-banner-smk-darul-amal-2025.webp',
            ],
        ]);
    }

    public function ppdb()
    {
        return view('public.ppdb', [
            'school' => $this->school(),
            'seo'    => [
                'title'       => 'SPMB / PPDB 2026 – SMK Darul Amal Babelan Bekasi',
                'description' => 'Informasi pendaftaran siswa baru SMK Darul Amal 2026: alur, persyaratan, biaya, dan jadwal SPMB.',
                'og_image'    => 'images/ppdb/brosur-ppdb-smk-2026-utama.jpg',
            ],
        ]);
    }

    public function berita()
    {
        $school   = $this->school();
        $articles = $school['news_and_bkk'] ?? $school['bkk_articles'] ?? [];
        return view('public.berita', [
            'school'   => $school,
            'articles' => $articles,
            'seo'      => [
                'title'       => 'Berita & Informasi – SMK Darul Amal Babelan Bekasi',
                'description' => 'Berita sekolah dan arsip lowongan kerja dari Bursa Kerja Khusus (BKK) SMK Darul Amal.',
                'og_image'    => 'images/hero/hero-banner-smk-darul-amal-2025.webp',
            ],
        ]);
    }

    public function beritaDetail(string $slug)
    {
        $school   = $this->school();
        $articles = $school['news_and_bkk'] ?? $school['bkk_articles'] ?? [];
        $article  = collect($articles)->firstWhere('slug', $slug);

        if (! $article) {
            abort(404);
        }

        return view('public.berita-detail', [
            'school'  => $school,
            'article' => $article,
            'seo'     => [
                'title'       => ($article['title'] ?? $slug) . ' – BKK SMK Darul Amal',
                'description' => $article['summary'] ?? $article['excerpt'] ?? '',
                'og_image'    => $article['image'] ?? 'images/hero/hero-banner-smk-darul-amal-2025.webp',
            ],
        ]);
    }

    public function galeri()
    {
        return view('public.galeri', [
            'school' => $this->school(),
            'seo'    => [
                'title'       => 'Galeri – SMK Darul Amal Babelan Bekasi',
                'description' => 'Dokumentasi kegiatan, fasilitas, dan ekstrakurikuler SMK Darul Amal Babelan Bekasi.',
                'og_image'    => 'images/hero/hero-banner-smk-darul-amal-2025.webp',
            ],
        ]);
    }

    public function kontak()
    {
        return view('public.kontak', [
            'school' => $this->school(),
            'seo'    => [
                'title'       => 'Kontak – SMK Darul Amal Babelan Bekasi',
                'description' => 'Hubungi SMK Darul Amal Babelan Bekasi – alamat, telepon, email, dan WhatsApp.',
                'og_image'    => 'images/hero/hero-banner-smk-darul-amal-2025.webp',
            ],
        ]);
    }
}
