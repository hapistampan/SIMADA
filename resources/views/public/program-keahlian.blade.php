@extends('layouts.public')

@section('title', $seo['title'] ?? 'Program Keahlian – SMK Darul Amal Babelan Bekasi')
@section('meta_description', $seo['description'] ?? '')
@section('og_image', asset($seo['og_image'] ?? 'images/hero/hero-banner-smk-darul-amal-2025.webp'))

@section('content')

<x-site.page-header
    title="Program Keahlian"
    subtitle="Pilihan kompetensi kejuruan unggulan yang terakreditasi 'A', memadukan keahlian teknis terapan, etika kerja Islami, dan kesiapan industri."
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Program Keahlian'],
    ]" />

<section class="py-20 bg-ivory-100">
    <div class="container mx-auto max-w-7xl px-4 md:px-8 space-y-16">

        {{-- Intro Card --}}
        <div class="bg-white rounded-2xl border border-ivory-300 p-8 shadow-sm max-w-3xl mx-auto text-center">
            <span class="text-xs font-bold uppercase tracking-widest text-gold-700">Pendidikan Vokasi Unggul</span>
            <h2 class="font-editorial text-2xl sm:text-3xl font-bold text-navy-900 mt-2 mb-3">
                Dua Jalur Karir Masa Depan
            </h2>
            <p class="text-site-body text-sm leading-relaxed">
                SMK Darul Amal menyelenggarakan 2 program keahlian yang memiliki serapan kerja tinggi di wilayah Bekasi dan Jabodetabek: Akuntansi &amp; Keuangan Lembaga untuk sektor finansial bisnis, serta Teknik Mekanik Industri untuk sektor manufaktur permesinan modern.
            </p>
        </div>

        {{-- Dual Programs Detailed Cards --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            @foreach($school['programs'] ?? [] as $key => $program)
                <div class="bg-white rounded-2xl border border-ivory-300 overflow-hidden shadow-sm flex flex-col justify-between">
                    <div>
                        {{-- Card Header --}}
                        <div class="bg-navy-900 text-white p-6 sm:p-8">
                            <div class="flex items-center justify-between mb-3">
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-gold-700 text-navy-950">
                                    {{ $program['badge'] }}
                                </span>
                                <span class="text-sm font-bold text-gold-600 tracking-wider">
                                    KODE: {{ $program['code'] }}
                                </span>
                            </div>
                            <h3 class="font-editorial text-2xl sm:text-3xl font-bold text-white mb-2">
                                {{ $program['name'] }}
                            </h3>
                            <p class="text-ivory-100/80 text-xs sm:text-sm leading-relaxed">
                                {{ $program['description'] }}
                            </p>
                        </div>

                        {{-- Body: Editorial Note if any --}}
                        <div class="p-6 sm:p-8 space-y-6">
                            @if(!empty($program['editorial_note']))
                                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 leading-relaxed">
                                    <strong class="font-semibold block mb-0.5">Catatan Redaksi Kurikulum:</strong>
                                    {{ $program['editorial_note'] }}
                                </div>
                            @endif

                            {{-- Visi & Misi Ringkas --}}
                            <div class="space-y-3">
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-gold-700">Visi Jurusan</span>
                                    <p class="text-xs text-site-body italic mt-1 leading-relaxed">
                                        "{{ $program['visi'] }}"
                                    </p>
                                </div>
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-gold-700">Misi Jurusan</span>
                                    <p class="text-xs text-site-body mt-1 leading-relaxed">
                                        {{ $program['misi'] }}
                                    </p>
                                </div>
                            </div>

                            {{-- Kompetensi Unggulan --}}
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-navy-900 block mb-3">Kompetensi yang Dipelajari:</span>
                                <ul class="space-y-2 text-xs text-site-body">
                                    @foreach(array_slice($program['competencies'] ?? [], 0, 5) as $comp)
                                        <li class="flex items-start gap-2">
                                            <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                            <span>{{ $comp }}</span>
                                        </li>
                                    @endforeach
                                    @if(count($program['competencies'] ?? []) > 5)
                                        <li class="text-xs text-site-muted italic pl-6">
                                            + {{ count($program['competencies']) - 5 }} materi kompetensi lanjutan lainnya...
                                        </li>
                                    @endif
                                </ul>
                            </div>

                            {{-- Prospek Karir --}}
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-navy-900 block mb-2">Prospek Karir Lulusan:</span>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($program['career_prospects'] ?? [] as $career)
                                        <span class="px-2.5 py-1 rounded-md text-[11px] font-medium bg-ivory-100 text-site-body border border-ivory-300">
                                            {{ $career }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- CTA Footer --}}
                    <div class="p-6 sm:p-8 pt-0 border-t border-ivory-200 mt-4 flex items-center justify-between">
                        <a href="{{ route('programs.detail', $program['slug'] ?? $key) }}"
                           class="inline-flex items-center gap-1.5 text-sm font-bold text-navy-900 hover:text-gold-700 transition-colors">
                            <span>Pelajari Selengkapnya</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                        <a href="{{ route('ppdb') }}"
                           class="px-4 py-2 rounded-lg text-xs font-bold bg-gold-700 text-navy-950 hover:bg-gold-600 transition-colors">
                            Daftar di Jurusan Ini
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>

@endsection
