@extends('layouts.public')

@section('title', $seo['title'] ?? 'Detail Program – SMK Darul Amal')
@section('meta_description', $seo['description'] ?? '')
@section('og_image', asset($seo['og_image'] ?? 'images/hero/hero-banner-smk-darul-amal-2025.webp'))

@section('content')

<x-site.page-header
    title="{{ $program['name'] }} ({{ $program['code'] }})"
    subtitle="{{ $program['badge'] }} · Terakreditasi 'A' BAN-S/M"
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Program Keahlian', 'url' => route('programs')],
        ['label' => $program['code']],
    ]" />

<section class="py-16 bg-white">
    <div class="container mx-auto max-w-5xl px-4 md:px-8 space-y-12">

        {{-- Overview Box --}}
        <div class="space-y-4">
            <span class="text-xs font-bold uppercase tracking-widest text-gold-700">Deskripsi Program</span>
            <h2 class="font-editorial text-3xl font-bold text-navy-900">
                Tentang Kompetensi Keahlian {{ $program['name'] }}
            </h2>
            <p class="text-site-body leading-relaxed text-base sm:text-lg">
                {{ $program['description'] }}
            </p>
        </div>

        {{-- Notice for Practice Photos --}}
        <x-site.missing-notice
            type="photo"
            label="{{ $program['image_fallback_label'] ?? 'Foto Praktik Jurusan' }}"
            reason="Dokumentasi foto kegiatan bengkel/lab asli berstatus 404 pada tautan server lama. Website menampilkan foto resmi setelah verifikasi ulang pihak sekolah." />

        @if(!empty($program['editorial_note']))
            <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200 text-sm text-amber-900 leading-relaxed">
                <strong class="font-bold block mb-1">Catatan Redaksi Arsip:</strong>
                {{ $program['editorial_note'] }}
            </div>
        @endif

        {{-- Visi, Misi & Tujuan Jurusan --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-6 rounded-2xl bg-ivory-100 border border-ivory-300">
                <span class="text-xs font-bold uppercase tracking-wider text-gold-700 block mb-2">Visi Jurusan</span>
                <p class="text-xs text-site-body italic leading-relaxed">"{{ $program['visi'] }}"</p>
            </div>
            <div class="p-6 rounded-2xl bg-ivory-100 border border-ivory-300">
                <span class="text-xs font-bold uppercase tracking-wider text-gold-700 block mb-2">Misi Jurusan</span>
                <p class="text-xs text-site-body leading-relaxed">{{ $program['misi'] }}</p>
            </div>
            <div class="p-6 rounded-2xl bg-ivory-100 border border-ivory-300">
                <span class="text-xs font-bold uppercase tracking-wider text-gold-700 block mb-2">Tujuan Jurusan</span>
                <p class="text-xs text-site-body leading-relaxed">{{ $program['tujuan'] }}</p>
            </div>
        </div>

        {{-- Daftar Seluruh Kompetensi --}}
        <div class="space-y-4">
            <span class="text-xs font-bold uppercase tracking-widest text-navy-900">Kurikulum &amp; Keterampilan</span>
            <h3 class="font-editorial text-2xl font-bold text-navy-900">
                Daftar Kompetensi Pembelajaran
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2">
                @foreach($program['competencies'] ?? [] as $comp)
                    <div class="p-3.5 rounded-xl border border-ivory-300 bg-ivory-50 flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-navy-900 text-gold-600 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">
                            {{ $loop->iteration }}
                        </span>
                        <span class="text-xs sm:text-sm text-site-body leading-relaxed">{{ $comp }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Prospek Kerja / Peluang Karir --}}
        <div class="space-y-4 pt-6 border-t border-ivory-200">
            <span class="text-xs font-bold uppercase tracking-widest text-navy-900">Peluang Karir</span>
            <h3 class="font-editorial text-2xl font-bold text-navy-900">
                Prospek Lapangan Kerja Lulusan
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 pt-2">
                @foreach($program['career_prospects'] ?? [] as $career)
                    <div class="p-4 rounded-xl bg-ivory-100 border border-ivory-300 flex items-center gap-3">
                        <svg class="w-5 h-5 text-gold-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                        <span class="text-xs sm:text-sm font-semibold text-navy-900">{{ $career }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- CTA Bottom --}}
        <div class="bg-navy-950 text-white rounded-2xl p-8 sm:p-10 text-center space-y-4">
            <h3 class="font-editorial text-2xl font-bold text-white">
                Siap Menjadi Bagian dari {{ $program['code'] }} SMK Darul Amal?
            </h3>
            <p class="text-xs sm:text-sm text-ivory-100/80 max-w-xl mx-auto">
                Pendaftaran siswa baru dibuka untuk gelombang 2026/2027. Dapatkan seragam lengkap, kemudahan cicilan, dan komitmen SPP gratis yatim.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                <a href="{{ route('ppdb') }}"
                   class="px-6 py-3 rounded-lg text-xs font-bold bg-gold-700 text-navy-950 hover:bg-gold-600 transition-colors">
                    Daftar SPMB Sekarang
                </a>
                <a href="{{ route('programs') }}"
                   class="px-6 py-3 rounded-lg text-xs font-semibold bg-navy-800 text-white border border-navy-700 hover:bg-navy-700 transition-colors">
                    Lihat Program Lain
                </a>
            </div>
        </div>

    </div>
</section>

@endsection
