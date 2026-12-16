@extends('layouts.public')

@section('title', $seo['title'] ?? 'Fasilitas – SMK Darul Amal Babelan Bekasi')
@section('meta_description', $seo['description'] ?? '')
@section('og_image', asset($seo['og_image'] ?? 'images/hero/hero-banner-smk-darul-amal-2025.webp'))

@section('content')

<x-site.page-header
    title="Fasilitas &amp; Sarana Prasarana"
    subtitle="Lingkungan belajar kondusif dengan bengkel mekanik industri, laboratorium komputer, sarana ibadah, dan lingkungan pesantren yang asri."
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Fasilitas'],
    ]" />

<section class="py-20 bg-ivory-100">
    <div class="container mx-auto max-w-7xl px-4 md:px-8 space-y-12">

        {{-- Information Notice Banner --}}
        <div class="p-6 rounded-2xl bg-white border border-ivory-300 shadow-sm flex flex-col md:flex-row items-center gap-6">
            <div class="w-12 h-12 rounded-xl bg-navy-900 text-gold-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
            </div>
            <div class="space-y-1 text-center md:text-left">
                <h3 class="font-bold text-navy-900 text-base">Inventarisasi Sarana Sekolah Resmi</h3>
                <p class="text-xs text-site-body leading-relaxed">
                    Daftar fasilitas di bawah ini mencakup 10 titik sarana yang terdaftar resmi pada dokumen profil dan brosur SPMB SMK Darul Amal Babelan. Dokumentasi foto fisik yang berstatus 404 pada server lama diberi keterangan transparan tanpa rekayasa gambar AI.
                </p>
            </div>
        </div>

        {{-- 10 Facilities Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($school['facilities'] ?? [] as $fac)
                <div class="bg-white rounded-2xl border border-ivory-300 p-6 flex flex-col justify-between shadow-sm hover:border-gold-700/50 hover:shadow-md transition-all">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-gold-700">{{ $fac['category'] }}</span>
                            <span class="text-xs px-2.5 py-0.5 rounded-full bg-ivory-100 text-site-muted border border-ivory-200">
                                0{{ $loop->iteration }}
                            </span>
                        </div>

                        <h3 class="font-bold text-navy-900 text-lg leading-snug">
                            {{ $fac['title'] }}
                        </h3>

                        <p class="text-site-body text-xs leading-relaxed">
                            {{ $fac['desc'] }}
                        </p>
                    </div>

                    {{-- Status Footer --}}
                    <div class="mt-5 pt-4 border-t border-ivory-200">
                        <div class="flex items-center justify-between text-[11px] text-site-muted">
                            <span class="inline-flex items-center gap-1 text-site-muted">
                                <svg class="w-3.5 h-3.5 text-gold-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Fasilitas Aktif
                            </span>
                            <span class="italic text-[10px] text-site-muted/80">
                                {{ $fac['source_status'] ?? '' }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>

@endsection
