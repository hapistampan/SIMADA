@extends('layouts.public')

@section('title', $seo['title'] ?? 'Galeri – SMK Darul Amal Babelan Bekasi')
@section('meta_description', $seo['description'] ?? '')
@section('og_image', asset($seo['og_image'] ?? 'images/hero/hero-banner-smk-darul-amal-2025.webp'))

@section('content')

<x-site.page-header
    title="Galeri &amp; Dokumentasi Visual"
    subtitle="Arsip visual resmi SMK Darul Amal Babelan Bekasi meliputi logo, banner institusi, lambang ekstrakurikuler, dan brosur SPMB."
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Galeri'],
    ]" />

<section class="py-20 bg-ivory-100" x-data="{ tab: 'all' }">
    <div class="container mx-auto max-w-7xl px-4 md:px-8 space-y-12">

        {{-- Tabs --}}
        <div class="flex flex-wrap items-center justify-center gap-2">
            <button @click="tab = 'all'"
                    :class="tab === 'all' ? 'bg-navy-900 text-white' : 'bg-white text-site-body border border-ivory-300'"
                    class="px-4 py-2 rounded-full text-xs font-semibold transition-all">
                Semua Aset Terverifikasi
            </button>
            <button @click="tab = 'branding'"
                    :class="tab === 'branding' ? 'bg-navy-900 text-white' : 'bg-white text-site-body border border-ivory-300'"
                    class="px-4 py-2 rounded-full text-xs font-semibold transition-all">
                Branding &amp; Banner
            </button>
            <button @click="tab = 'ekskul'"
                    :class="tab === 'ekskul' ? 'bg-navy-900 text-white' : 'bg-white text-site-body border border-ivory-300'"
                    class="px-4 py-2 rounded-full text-xs font-semibold transition-all">
                Lambang Ekstrakurikuler
            </button>
            <button @click="tab = 'ppdb'"
                    :class="tab === 'ppdb' ? 'bg-navy-900 text-white' : 'bg-white text-site-body border border-ivory-300'"
                    class="px-4 py-2 rounded-full text-xs font-semibold transition-all">
                Brosur &amp; Dokumen SPMB
            </button>
        </div>

        {{-- Gallery Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            {{-- 1. Hero Banner 2025 --}}
            <div x-show="tab === 'all' || tab === 'branding'" class="bg-white rounded-2xl border border-ivory-300 overflow-hidden shadow-sm">
                <div class="h-48 bg-navy-950 flex items-center justify-center p-2 overflow-hidden">
                    <img src="{{ asset('images/hero/hero-banner-smk-darul-amal-2025.webp') }}"
                         alt="Hero Banner 2025"
                         class="w-full h-full object-cover">
                </div>
                <div class="p-4 space-y-1">
                    <span class="text-[11px] font-bold uppercase text-gold-700">Banner Institusi</span>
                    <h4 class="font-bold text-navy-900 text-sm">Banner Utama Website Sekolah 2025</h4>
                    <p class="text-xs text-site-muted">Dimensi: 1920 × 641 px</p>
                </div>
            </div>

            {{-- 2. Ilustrasi Profil --}}
            <div x-show="tab === 'all' || tab === 'branding'" class="bg-white rounded-2xl border border-ivory-300 overflow-hidden shadow-sm">
                <div class="h-48 bg-navy-950 flex items-center justify-center p-4">
                    <img src="{{ asset('images/hero/ilustrasi-profil-smk-darul-amal.webp') }}"
                         alt="Ilustrasi Profil"
                         class="max-h-full max-w-full object-contain">
                </div>
                <div class="p-4 space-y-1">
                    <span class="text-[11px] font-bold uppercase text-gold-700">Visual Profil</span>
                    <h4 class="font-bold text-navy-900 text-sm">Ilustrasi Profil SMK Darul Amal</h4>
                    <p class="text-xs text-site-muted">Dimensi: 2000 × 2000 px</p>
                </div>
            </div>

            {{-- 3. KH Madrais Hajar, Lc --}}
            <div x-show="tab === 'all' || tab === 'branding'" class="bg-white rounded-2xl border border-ivory-300 overflow-hidden shadow-sm">
                <div class="h-48 bg-ivory-200 flex items-center justify-center p-4">
                    <img src="{{ asset('images/profile/ketua-umum-yapkis-kh-madrais-hajar-lc.jpg') }}"
                         alt="KH. Madrais Hajar, Lc"
                         class="h-36 w-36 rounded-xl object-cover border-2 border-white shadow-sm">
                </div>
                <div class="p-4 space-y-1">
                    <span class="text-[11px] font-bold uppercase text-gold-700">Tokoh Pendiri</span>
                    <h4 class="font-bold text-navy-900 text-sm">KH. Madrais Hajar, Lc (Ketua Yayasan)</h4>
                    <p class="text-xs text-site-muted">Ketua Umum YAPKIS Darul 'Amal</p>
                </div>
            </div>

            {{-- 4. Brosur SPMB Utama --}}
            <div x-show="tab === 'all' || tab === 'ppdb'" class="bg-white rounded-2xl border border-ivory-300 overflow-hidden shadow-sm">
                <div class="h-48 bg-ivory-200 flex items-center justify-center p-2 overflow-hidden">
                    <img src="{{ asset('images/ppdb/brosur-ppdb-smk-2026-utama.jpg') }}"
                         alt="Brosur SPMB Utama"
                         class="w-full h-full object-cover object-top">
                </div>
                <div class="p-4 space-y-1">
                    <span class="text-[11px] font-bold uppercase text-gold-700">Dokumen SPMB</span>
                    <h4 class="font-bold text-navy-900 text-sm">Brosur Resmi SPMB 2026/2027</h4>
                    <p class="text-xs text-site-muted">Resolusi: 1657 × 2560 px</p>
                </div>
            </div>

            {{-- 5. Brosur Depan A4 --}}
            <div x-show="tab === 'all' || tab === 'ppdb'" class="bg-white rounded-2xl border border-ivory-300 overflow-hidden shadow-sm">
                <div class="h-48 bg-ivory-200 flex items-center justify-center p-2 overflow-hidden">
                    <img src="{{ asset('images/ppdb/brosur-ppdb-smk-2026-depan-a4.png') }}"
                         alt="Brosur Depan A4"
                         class="w-full h-full object-cover object-top">
                </div>
                <div class="p-4 space-y-1">
                    <span class="text-[11px] font-bold uppercase text-gold-700">Dokumen SPMB</span>
                    <h4 class="font-bold text-navy-900 text-sm">Brosur Halaman Depan Format A4</h4>
                    <p class="text-xs text-site-muted">Resolusi: 2560 × 1978 px</p>
                </div>
            </div>

            {{-- 6. Brosur Dalam A4 --}}
            <div x-show="tab === 'all' || tab === 'ppdb'" class="bg-white rounded-2xl border border-ivory-300 overflow-hidden shadow-sm">
                <div class="h-48 bg-ivory-200 flex items-center justify-center p-2 overflow-hidden">
                    <img src="{{ asset('images/ppdb/brosur-ppdb-smk-2026-dalam-a4.jpg') }}"
                         alt="Brosur Dalam A4"
                         class="w-full h-full object-cover object-top">
                </div>
                <div class="p-4 space-y-1">
                    <span class="text-[11px] font-bold uppercase text-gold-700">Dokumen SPMB</span>
                    <h4 class="font-bold text-navy-900 text-sm">Brosur Halaman Dalam Format A4</h4>
                    <p class="text-xs text-site-muted">Resolusi: 2560 × 1978 px</p>
                </div>
            </div>

            {{-- 7-14. 8 Emblems Ekskul --}}
            @foreach($school['extracurriculars'] ?? [] as $ekskul)
                @if(!empty($ekskul['emblem']))
                    <div x-show="tab === 'all' || tab === 'ekskul'" class="bg-white rounded-2xl border border-ivory-300 overflow-hidden shadow-sm">
                        <div class="h-48 bg-ivory-100 flex items-center justify-center p-6">
                            <img src="{{ asset($ekskul['emblem']) }}"
                                 alt="{{ $ekskul['name'] }}"
                                 class="max-h-full max-w-full object-contain">
                        </div>
                        <div class="p-4 space-y-1">
                            <span class="text-[11px] font-bold uppercase text-gold-700">Emblem Ekstrakurikuler</span>
                            <h4 class="font-bold text-navy-900 text-sm">{{ $ekskul['name'] }}</h4>
                            <p class="text-xs text-site-muted">Ikon Vektor Resmi Sekolah</p>
                        </div>
                    </div>
                @endif
            @endforeach

        </div>

        {{-- Transparent Missing Documentation Notice --}}
        <div class="bg-white rounded-2xl border border-dashed border-amber-300 p-8 text-center space-y-3">
            <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center mx-auto font-bold text-sm">
                i
            </div>
            <h3 class="font-bold text-navy-900 text-base">Dokumentasi Foto Fisik Sekolah</h3>
            <p class="text-xs text-site-body max-w-2xl mx-auto leading-relaxed">
                Dokumentasi foto kegiatan belajar mengajar, suasana wisuda, dan ruang bengkel/laboratorium berstatus 404 pada tautan server lama. Website ini tidak menggunakan foto rekayasa AI dan akan memperbarui galeri kegiatan segera setelah foto resmi sekolah diserahkan.
            </p>
        </div>

    </div>
</section>

@endsection
