@extends('layouts.public')

@section('title', $seo['title'] ?? 'Arsip BKK – SMK Darul Amal')
@section('meta_description', $seo['description'] ?? '')
@section('og_image', asset($seo['og_image'] ?? 'images/hero/hero-banner-smk-darul-amal-2025.webp'))

@section('content')

<x-site.page-header
    title="{{ $article['title'] }}"
    subtitle="{{ $article['category'] ?? 'Arsip BKK' }} · Dipublikasikan {{ $article['date'] ?? '' }}"
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Berita & BKK', 'url' => route('berita')],
        ['label' => 'Detail Arsip'],
    ]" />

<section class="py-16 bg-white">
    <div class="container mx-auto max-w-4xl px-4 md:px-8 space-y-8">

        {{-- Prominent Archival Badge Alert --}}
        <div class="p-5 rounded-2xl bg-rose-50 border-2 border-rose-300 text-xs sm:text-sm text-rose-900 flex items-start gap-3">
            <svg class="w-6 h-6 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
            <div>
                <strong class="font-bold block mb-1">ARSIP HISTORIS TAHUN {{ substr($article['date'] ?? '2020', -4) }} · PENDAFTARAN TELAH DITUTUP</strong>
                <span>Informasi lowongan kerja ini merupakan rekam jejak bursa kerja khusus dan tidak lagi menerima pendaftaran aktif. Dokumen ini disimpan sebagai arsip transparansi publik SMK Darul Amal.</span>
            </div>
        </div>

        {{-- Featured Image if present --}}
        @if(!empty($article['image']))
            <div class="rounded-2xl overflow-hidden border border-ivory-300 bg-navy-950 max-h-96">
                <img src="{{ asset($article['image']) }}"
                     alt="{{ $article['title'] }}"
                     class="w-full h-auto object-cover">
            </div>
        @endif

        {{-- Meta info bar --}}
        <div class="flex flex-wrap items-center justify-between gap-4 py-3 border-y border-ivory-200 text-xs text-site-muted">
            <div class="flex items-center gap-4">
                <span>Penulis: <strong class="text-navy-900">{{ $article['author'] ?? 'BKK SMK Darul Amal' }}</strong></span>
                <span>Kategori: <strong class="text-gold-700">{{ $article['category'] ?? 'BKK' }}</strong></span>
            </div>
            <span>Tanggal: {{ $article['date'] ?? '-' }}</span>
        </div>

        {{-- Article Body --}}
        <div class="space-y-4 text-site-body leading-relaxed text-sm sm:text-base">
            @if(is_array($article['content'] ?? null))
                @foreach($article['content'] as $par)
                    @if(str_starts_with(trim($par), '-'))
                        <div class="flex items-start gap-2.5 pl-4">
                            <span class="w-1.5 h-1.5 rounded-full bg-navy-900 shrink-0 mt-2.5"></span>
                            <span>{{ ltrim(trim($par), '- ') }}</span>
                        </div>
                    @else
                        <p class="{{ str_contains($par, 'Kualifikasi') ? 'font-bold text-navy-900 pt-2' : '' }}">{{ $par }}</p>
                    @endif
                @endforeach
            @else
                <p>{{ $article['summary'] ?? '' }}</p>
            @endif
        </div>

        {{-- Navigation Footer --}}
        <div class="pt-8 border-t border-ivory-200 flex items-center justify-between">
            <a href="{{ route('berita') }}"
               class="inline-flex items-center gap-2 text-xs font-bold text-navy-900 hover:text-gold-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                <span>Kembali ke Indeks Berita &amp; BKK</span>
            </a>
            <a href="{{ route('ppdb') }}"
               class="px-4 py-2 rounded-lg text-xs font-bold bg-gold-700 text-navy-950 hover:bg-gold-600 transition-colors">
                Info Pendaftaran SPMB
            </a>
        </div>

    </div>
</section>

@endsection
