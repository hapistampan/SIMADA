@extends('layouts.public')

@section('title', $seo['title'] ?? 'Profil – SMK Darul Amal Babelan Bekasi')
@section('meta_description', $seo['description'] ?? '')
@section('og_image', asset($seo['og_image'] ?? 'images/hero/hero-banner-smk-darul-amal-2025.webp'))

@section('content')

<x-site.page-header
    title="Profil &amp; Identitas Sekolah"
    subtitle="Sejarah pendirian, visi misi kelembagaan, yayasan penaung, serta komitmen mutu pendidikan vokasi di SMK Darul Amal."
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Profil Sekolah'],
    ]" />

{{-- ── 1. IDENTITAS SEKOLAH ───────────────────────────────────── --}}
<section class="py-16 bg-white border-b border-ivory-300">
    <div class="container mx-auto max-w-6xl px-4 md:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-gold-700">Identitas Resmi</span>
                <h2 class="font-editorial text-3xl font-bold text-navy-900 mt-2 mb-4">
                    SMK Darul Amal Babelan
                </h2>
                <p class="text-site-body leading-relaxed text-sm mb-6">
                    {{ $school['profile']['summary'] ?? '' }}
                </p>

                <div class="space-y-3 text-sm">
                    <div class="flex items-start gap-3 py-2 border-b border-ivory-200">
                        <span class="w-36 text-site-muted font-medium shrink-0">Nama Sekolah</span>
                        <span class="font-semibold text-navy-900">{{ $school['identity']['name'] }}</span>
                    </div>
                    <div class="flex items-start gap-3 py-2 border-b border-ivory-200">
                        <span class="w-36 text-site-muted font-medium shrink-0">Akreditasi</span>
                        <span class="font-semibold text-emerald-700">Terakreditasi "A" BAN-S/M</span>
                    </div>
                    <div class="flex items-start gap-3 py-2 border-b border-ivory-200">
                        <span class="w-36 text-site-muted font-medium shrink-0">Yayasan Penaung</span>
                        <span class="font-semibold text-navy-900">{{ $school['identity']['foundation'] }}</span>
                    </div>
                    <div class="flex items-start gap-3 py-2 border-b border-ivory-200">
                        <span class="w-36 text-site-muted font-medium shrink-0">Kepala Sekolah</span>
                        <span class="font-semibold text-navy-900">{{ $school['identity']['principal'] }}</span>
                    </div>
                    <div class="flex items-start gap-3 py-2 border-b border-ivory-200">
                        <span class="w-36 text-site-muted font-medium shrink-0">Alamat Lengkap</span>
                        <span class="text-site-body">{{ $school['identity']['address'] }}</span>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="rounded-2xl overflow-hidden border border-ivory-300 bg-navy-950 p-2 shadow-md">
                    <img src="{{ asset('images/hero/hero-banner-smk-darul-amal-2025.webp') }}"
                         alt="Gedung SMK Darul Amal"
                         class="w-full h-auto rounded-xl object-cover">
                </div>
                <div class="p-4 rounded-xl bg-ivory-100 border border-ivory-300 flex items-center justify-between text-xs text-site-muted">
                    <span>Motto: <strong class="text-navy-900">"{{ $school['identity']['motto'] }}"</strong></span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── 2. VISI, MISI & TUJUAN SEKOLAH ─────────────────────────── --}}
<section id="visi-misi" class="py-20 bg-ivory-100">
    <div class="container mx-auto max-w-6xl px-4 md:px-8 space-y-16">
        
        {{-- Visi --}}
        <div class="bg-navy-900 text-white rounded-2xl p-8 md:p-12 text-center max-w-4xl mx-auto shadow-sm border border-navy-800">
            <span class="text-xs font-bold uppercase tracking-widest text-gold-600">Visi Sekolah</span>
            <h3 class="font-editorial text-2xl md:text-3xl font-bold text-white mt-3 leading-relaxed">
                "{{ $school['profile']['visi'] }}"
            </h3>
        </div>

        {{-- Misi & Tujuan --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            {{-- Misi Card --}}
            <div class="bg-white rounded-2xl p-8 border border-ivory-300 shadow-sm">
                <div class="flex items-center gap-3 mb-6">
                    <span class="w-10 h-10 rounded-xl bg-navy-900 text-gold-600 flex items-center justify-center font-bold text-sm">M</span>
                    <h3 class="font-editorial text-2xl font-bold text-navy-900">Misi Sekolah</h3>
                </div>
                <ul class="space-y-4 text-sm text-site-body">
                    @foreach($school['profile']['misi'] ?? [] as $misi)
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full bg-gold-100 text-gold-800 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">
                                {{ $loop->iteration }}
                            </span>
                            <span class="leading-relaxed">{{ $misi }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Tujuan Card --}}
            <div class="bg-white rounded-2xl p-8 border border-ivory-300 shadow-sm">
                <div class="flex items-center gap-3 mb-6">
                    <span class="w-10 h-10 rounded-xl bg-navy-900 text-gold-600 flex items-center justify-center font-bold text-sm">T</span>
                    <h3 class="font-editorial text-2xl font-bold text-navy-900">Tujuan Sekolah</h3>
                </div>
                <ul class="space-y-4 text-sm text-site-body">
                    @foreach($school['profile']['tujuan'] ?? [] as $tujuan)
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full bg-navy-800/10 text-navy-900 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">
                                {{ $loop->iteration }}
                            </span>
                            <span class="leading-relaxed">{{ $tujuan }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

        </div>

    </div>
</section>

{{-- ── 3. PROFIL YAYASAN (YAPKIS DARUL 'AMAL) ──────────────────── --}}
<section id="yayasan" class="py-20 bg-white border-y border-ivory-300">
    <div class="container mx-auto max-w-6xl px-4 md:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            
            <div class="lg:col-span-4 text-center">
                <div class="bg-ivory-100 p-6 rounded-2xl border border-ivory-300 inline-block">
                    <img src="{{ asset('images/profile/ketua-umum-yapkis-kh-madrais-hajar-lc.jpg') }}"
                         alt="KH. Madrais Hajar, Lc"
                         class="w-44 h-44 rounded-xl object-cover mx-auto border-2 border-white shadow-md">
                    <h4 class="font-editorial text-lg font-bold text-navy-900 mt-4 mb-0.5">
                        {{ $school['profile']['yayasan']['ketua_umum'] }}
                    </h4>
                    <p class="text-xs text-gold-700 font-semibold">Ketua Umum Yayasan YAPKIS</p>
                </div>
            </div>

            <div class="lg:col-span-8 space-y-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-gold-700">Yayasan Penaung</span>
                    <h2 class="font-editorial text-3xl font-bold text-navy-900 mt-1">
                        {{ $school['profile']['yayasan']['nama'] }}
                    </h2>
                </div>
                <p class="text-site-body leading-relaxed text-sm sm:text-base">
                    {{ $school['profile']['yayasan']['deskripsi'] }}
                </p>

                <div class="p-6 rounded-xl bg-ivory-100 border border-ivory-300 space-y-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-navy-900">Visi Yayasan</span>
                    <blockquote class="text-sm italic text-site-body leading-relaxed">
                        "{{ $school['profile']['yayasan']['visi'] }}"
                    </blockquote>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="p-4 rounded-xl border border-ivory-300">
                        <span class="text-xs font-bold uppercase text-gold-700">Konsep Pembinaan</span>
                        <h4 class="font-bold text-navy-900 text-sm mt-1 mb-1">{{ $school['profile']['yayasan']['filosofi']['konsep'] }}</h4>
                        <p class="text-xs text-site-muted leading-relaxed">{{ $school['profile']['yayasan']['filosofi']['deskripsi'] }}</p>
                    </div>
                    <div class="p-4 rounded-xl border border-ivory-300">
                        <span class="text-xs font-bold uppercase text-gold-700">Metode Pendidikan</span>
                        <h4 class="font-bold text-navy-900 text-sm mt-1 mb-1">{{ $school['profile']['yayasan']['filosofi']['metode'] }}</h4>
                        <p class="text-xs text-site-muted leading-relaxed">{{ $school['profile']['yayasan']['filosofi']['metode_deskripsi'] }}</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ── 4. SAMBUTAN KEPALA SEKOLAH ──────────────────────────────── --}}
<section id="sambutan" class="py-20 bg-ivory-100">
    <div class="container mx-auto max-w-4xl px-4 md:px-8">
        <div class="bg-white rounded-2xl border border-ivory-300 p-8 md:p-12 shadow-sm space-y-6">
            
            <div class="border-b border-ivory-200 pb-6 text-center space-y-2">
                <span class="text-xs font-bold uppercase tracking-widest text-gold-700">Sambutan Pimpinan Sekolah</span>
                <h2 class="font-editorial text-2xl md:text-3xl font-bold text-navy-900">
                    Ir. Rahmat Sapaat, M.Pd
                </h2>
                <p class="text-xs text-site-muted">Kepala SMK Darul Amal Babelan Bekasi</p>
            </div>

            {{-- Honest Notice for Photo --}}
            <x-site.missing-notice
                type="photo"
                label="Foto Resmi Kepala Sekolah"
                reason="Foto resmi Kepala Sekolah berstatus 404 pada direktori server sumber dan menunggu pembaharuan berkas foto resolusi tinggi dari pihak sekolah." />

            <div class="text-sm font-semibold text-navy-900 italic text-center">
                {{ $school['profile']['sambutan']['pembuka'] }}
            </div>

            <div class="space-y-4 text-site-body text-sm sm:text-base leading-relaxed">
                @foreach($school['profile']['sambutan']['isi'] as $paragraf)
                    <p>{{ $paragraf }}</p>
                @endforeach
            </div>

            <div class="pt-4 border-t border-ivory-200 text-center font-medium text-navy-900 text-sm">
                {{ $school['profile']['sambutan']['penutup'] }}
            </div>

        </div>
    </div>
</section>

@endsection
