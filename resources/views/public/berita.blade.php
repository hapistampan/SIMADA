@extends('layouts.public')

@section('title', $seo['title'] ?? 'Berita & Informasi – SMK Darul Amal')
@section('meta_description', $seo['description'] ?? '')
@section('og_image', asset($seo['og_image'] ?? 'images/hero/hero-banner-smk-darul-amal-2025.webp'))

@section('content')

<x-site.page-header
    title="Berita &amp; Informasi BKK"
    subtitle="Pusat informasi Bursa Kerja Khusus (BKK), rekrutmen alumni industri, dan arsip publikasi SMK Darul Amal Babelan Bekasi."
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Berita & BKK'],
    ]" />

<section class="py-20 bg-ivory-100">
    <div class="container mx-auto max-w-7xl px-4 md:px-8 space-y-10">

        {{-- Transparent Archival Notice Banner --}}
        <div class="p-6 rounded-2xl bg-amber-50 border border-amber-300 shadow-sm flex flex-col md:flex-row items-center gap-5">
            <div class="w-10 h-10 rounded-xl bg-amber-600 text-white flex items-center justify-center shrink-0 font-bold">
                !
            </div>
            <div class="space-y-1 text-center md:text-left text-xs text-amber-900">
                <span class="font-bold text-sm block">Status Arsip Informasi Publik:</span>
                <p class="leading-relaxed">
                    Seluruh artikel lowongan kerja BKK yang tercantum di bawah ini merupakan data arsip resmi periode 2019–2020 dari website sekolah. <strong>Seluruh masa pendaftaran lowongan kerja ini telah berakhir/ditutup</strong> dan ditampilkan sebagai dokumentasi rekam jejak kemitraan industri sekolah.
                </p>
            </div>
        </div>

        {{-- 6 Articles Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($articles as $post)
                <div class="bg-white rounded-2xl border border-ivory-300 overflow-hidden shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
                    <div>
                        {{-- Post Image --}}
                        @if(!empty($post['image']))
                            <div class="h-48 overflow-hidden bg-navy-950">
                                <img src="{{ asset($post['image']) }}"
                                     alt="{{ $post['title'] }}"
                                     class="w-full h-full object-cover"
                                     loading="lazy">
                            </div>
                        @endif

                        <div class="p-6 space-y-3">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-100 text-amber-800 border border-amber-300">
                                    {{ $post['archived_badge'] ?? 'Arsip BKK' }}
                                </span>
                                <span class="text-xs text-site-muted">{{ $post['date'] ?? '' }}</span>
                            </div>

                            <h3 class="font-bold text-navy-900 text-base leading-snug">
                                <a href="{{ route('berita.detail', $post['slug']) }}" class="hover:text-gold-700 transition-colors">
                                    {{ $post['title'] }}
                                </a>
                            </h3>

                            <p class="text-xs text-site-body leading-relaxed line-clamp-3">
                                {{ $post['summary'] }}
                            </p>
                        </div>
                    </div>

                    <div class="p-6 pt-0 border-t border-ivory-200 mt-4 flex items-center justify-between">
                        <span class="text-[11px] text-site-muted">{{ $post['author'] ?? 'BKK Sekolah' }}</span>
                        <a href="{{ route('berita.detail', $post['slug']) }}"
                           class="text-xs font-bold text-navy-900 hover:text-gold-700 inline-flex items-center gap-1">
                            <span>Baca Detail Arsip</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>

@endsection
