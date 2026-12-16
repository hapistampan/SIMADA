@extends('layouts.public')

@section('title', $seo['title'] ?? 'SMK Darul Amal Babelan Bekasi')
@section('meta_description', $seo['description'] ?? '')
@section('og_image', asset($seo['og_image'] ?? 'images/hero/hero-banner-smk-darul-amal-2025.webp'))

@section('content')

{{-- ── 1. HERO SECTION ────────────────────────────────────────── --}}
<section class="relative bg-navy-950 text-white pt-32 pb-20 md:pt-40 md:pb-28 overflow-hidden">
    {{-- Subtle decorative institutional backdrop --}}
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#C89B3C_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none"></div>
    <div class="absolute top-0 right-1/4 w-96 h-96 bg-gold-700/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="container mx-auto max-w-7xl px-4 md:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            {{-- Text Column --}}
            <div class="lg:col-span-7 space-y-6">
                {{-- Badges --}}
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-gold-700/20 text-gold-600 border border-gold-700/40">
                        <span class="w-2 h-2 rounded-full bg-gold-700 animate-pulse"></span>
                        Terakreditasi "A" BAN-S/M
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-navy-800 text-ivory-100/90 border border-navy-700">
                        Babelan · Kabupaten Bekasi
                    </span>
                </div>

                {{-- Headline --}}
                <h1 class="font-editorial text-4xl sm:text-5xl lg:text-6xl font-bold text-white leading-[1.15] tracking-tight">
                    Mencetak Generasi <span class="text-gold-600 italic">Berakhlak Mulia</span> &amp; Unggul Berteknologi.
                </h1>

                {{-- Subtitle --}}
                <p class="text-base sm:text-lg text-ivory-100/80 leading-relaxed max-w-2xl">
                    {{ $school['identity']['motto'] ?? 'Berakhlak Mulia, Berilmu, Berteknologi, Bermartabat dan Mandiri' }}. Di bawah naungan {{ $school['identity']['foundation'] ?? 'YAPKIS Darul Amal' }}.
                </p>

                {{-- Action Buttons --}}
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ route('ppdb') }}"
                       class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg text-sm font-bold bg-gold-700 text-navy-950 hover:bg-gold-600 transition-all shadow-lg shadow-gold-700/20">
                        <span>Pendaftaran SPMB 2026/2027</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                    <a href="{{ route('programs') }}"
                       class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg text-sm font-semibold bg-navy-800/80 hover:bg-navy-800 text-white border border-navy-700 transition-all">
                        <span>Program Keahlian</span>
                    </a>
                </div>

                {{-- Value Props Icons --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-6 border-t border-navy-800/80">
                    <div class="space-y-0.5">
                        <div class="text-xl sm:text-2xl font-bold font-editorial text-gold-600">Terakreditasi A</div>
                        <div class="text-xs text-ivory-100/60">Status Unggul BAN-S/M</div>
                    </div>
                    <div class="space-y-0.5">
                        <div class="text-xl sm:text-2xl font-bold font-editorial text-gold-600">2 Jurusan</div>
                        <div class="text-xs text-ivory-100/60">AKL &amp; Teknik Mekanik</div>
                    </div>
                    <div class="space-y-0.5">
                        <div class="text-xl sm:text-2xl font-bold font-editorial text-gold-600">SPP Gratis</div>
                        <div class="text-xs text-ivory-100/60">Khusus Anak Yatim</div>
                    </div>
                    <div class="space-y-0.5">
                        <div class="text-xl sm:text-2xl font-bold font-editorial text-gold-600">Sistem Digital</div>
                        <div class="text-xs text-ivory-100/60">Presensi QR &amp; SPK SMART</div>
                    </div>
                </div>

            </div>

            {{-- Visual / Banner Column --}}
            <div class="lg:col-span-5 relative">
                <div class="relative rounded-2xl overflow-hidden border border-navy-700/80 shadow-2xl bg-navy-900 group">
                    <img src="{{ asset('images/hero/hero-banner-smk-darul-amal-2025.webp') }}"
                         alt="Banner SMK Darul Amal Babelan Bekasi"
                         class="w-full h-auto object-cover transform transition-transform duration-500 group-hover:scale-105"
                         loading="eager">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy-950/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between text-xs text-ivory-100/80">
                        <div class="flex items-center gap-2">
                            <img src="{{ asset('images/branding/badge-smk-bisa-smk-hebat.webp') }}"
                                 alt="Badge SMK Bisa SMK Hebat"
                                 class="h-8 w-auto object-contain bg-white/90 rounded px-1 py-0.5"
                                 onerror="this.style.display='none'">
                            <span>SMK Bisa · SMK Hebat</span>
                        </div>
                        <span class="text-gold-600 font-semibold">T.A. 2026/2027</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ── 2. SAMBUTAN & PROFIL SINGKAT ────────────────────────────── --}}
<section class="py-20 bg-ivory-100">
    <div class="container mx-auto max-w-7xl px-4 md:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            {{-- Foto Tokoh Pendiri / Ketua Yayasan --}}
            <div class="lg:col-span-5 space-y-4">
                <div class="bg-white rounded-2xl border border-ivory-300 p-6 shadow-sm">
                    <div class="flex items-center gap-5">
                        <img src="{{ asset('images/profile/ketua-umum-yapkis-kh-madrais-hajar-lc.jpg') }}"
                             alt="KH. Madrais Hajar, Lc"
                             class="w-24 h-24 rounded-xl object-cover border border-ivory-300 shadow-sm shrink-0"
                             onerror="this.src='{{ asset('images/branding/favicon-smk-darul-amal.webp') }}'">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-gold-700">Ketua Umum Yayasan</span>
                            <h3 class="font-editorial text-lg font-bold text-navy-900 mt-0.5">
                                {{ $school['profile']['yayasan']['ketua_umum'] ?? 'KH. Madrais Hajar, Lc' }}
                            </h3>
                            <p class="text-xs text-site-muted mt-1">YAPKIS Darul 'Amal Babelan</p>
                        </div>
                    </div>
                    <blockquote class="mt-4 pt-4 border-t border-ivory-200 text-sm text-site-body italic leading-relaxed">
                        "Pendidikan Darul 'Amal mengarahkan pembinaan peserta didik sebagai kader pemimpin bangsa dan pembina umat dengan mengintegrasikan Olah Rasa, Olah Rasio, dan Olah Raga."
                    </blockquote>
                </div>

                {{-- Sambutan Pimpinan Sekolah Card --}}
                <div class="bg-navy-900 text-white rounded-2xl p-6 shadow-sm border border-navy-800">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-semibold uppercase tracking-wider text-gold-600">Pimpinan Sekolah</span>
                        <span class="text-xs text-ivory-100/60">{{ $school['identity']['principal'] ?? 'Ir. Rahmat Sapaat, M.Pd' }}</span>
                    </div>
                    <p class="text-sm text-ivory-100/90 leading-relaxed">
                        {{ $school['profile']['sambutan']['isi'][1] ?? 'Selamat datang di Website resmi SMK Darul Amal Bekasi guna mengakses informasi tentang profil, kompetensi keahlian, dan aktivitas sekolah.' }}
                    </p>
                    <div class="mt-4 pt-3 border-t border-navy-800 text-right">
                        <a href="{{ route('profil') }}#sambutan" class="text-xs font-semibold text-gold-600 hover:text-gold-700 inline-flex items-center gap-1">
                            <span>Baca Sambutan Lengkap</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Profil Narasi --}}
            <div class="lg:col-span-7 space-y-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-gold-700">Profil Sekolah</span>
                    <h2 class="font-editorial text-3xl md:text-4xl font-bold text-navy-900 mt-2 leading-tight">
                        Menyiapkan Tenaga Menengah Produktif &amp; Siap Kerja
                    </h2>
                </div>
                <p class="text-site-body leading-relaxed text-base sm:text-lg">
                    {{ $school['profile']['summary'] ?? 'SMK Darul Amal menyiapkan peserta didik agar menjadi manusia yang Berakhlak Mulia yang Produktif mampu bekerja sendiri, mengisi Lowongan Pekerjaan yang ada didunia usaha dan industri sebagai Tenaga Kerja tingkat menengah sesuai dengan kompetensi dalam program keahlian yang dipilihnya.' }}
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="p-4 rounded-xl bg-white border border-ivory-300">
                        <div class="w-8 h-8 rounded-lg bg-navy-900 text-gold-600 flex items-center justify-center font-bold text-sm mb-3">01</div>
                        <h4 class="font-semibold text-navy-900 text-sm mb-1">Kurikulum Selaras Industri</h4>
                        <p class="text-xs text-site-muted leading-relaxed">Pembelajaran teori dan praktik yang disesuaikan dengan kebutuhan riil kawasan industri Bekasi.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-white border border-ivory-300">
                        <div class="w-8 h-8 rounded-lg bg-navy-900 text-gold-600 flex items-center justify-center font-bold text-sm mb-3">02</div>
                        <h4 class="font-semibold text-navy-900 text-sm mb-1">Karakter &amp; Nilai Islami</h4>
                        <p class="text-xs text-site-muted leading-relaxed">Pembiasaan shalat berjamaah, akhlak karimah, dan nilai kepesantrenan di bawah naungan YAPKIS.</p>
                    </div>
                </div>

                <div class="pt-2">
                    <a href="{{ route('profil') }}"
                       class="inline-flex items-center gap-2 text-sm font-semibold text-navy-900 hover:text-gold-700 transition-colors">
                        <span>Pelajari Sejarah, Visi, Misi &amp; Yayasan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/></svg>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ── 3. 4 PILAR KEUNGGULAN SEKOLAH ──────────────────────────── --}}
<section class="py-20 bg-white border-y border-ivory-300">
    <div class="container mx-auto max-w-7xl px-4 md:px-8">
        <x-site.section-title
            eyebrow="Mengapa Memilih Kami"
            title="Keunggulan Belajar di SMK Darul Amal"
            subtitle="Komitmen penuh menghadirkan pendidikan vokasi yang bermutu, terjangkau, dan selaras dengan era digital." />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($school['profile']['reasons_to_choose'] ?? [] as $reason)
                <div class="p-6 rounded-2xl bg-ivory-100 border border-ivory-300 hover:border-gold-700/50 hover:shadow-md transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-navy-900 text-gold-600 flex items-center justify-center mb-5 text-xl">
                            <span class="font-bold text-sm font-editorial">0{{ $loop->iteration }}</span>
                        </div>
                        <h3 class="font-bold text-navy-900 text-lg mb-2 leading-snug">
                            {{ $reason['title'] }}
                        </h3>
                        <p class="text-site-body text-sm leading-relaxed">
                            {{ $reason['desc'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── 4. PROGRAM KEAHLIAN ────────────────────────────────────── --}}
<section class="py-20 bg-ivory-100">
    <div class="container mx-auto max-w-7xl px-4 md:px-8">
        <x-site.section-title
            eyebrow="Kompetensi Keahlian"
            title="Dua Pilihan Jurusan Masa Depan"
            subtitle="Dirancang spesifik untuk membekali keterampilan kerja siap pakai sesuai kebutuhan dunia usaha dan manufaktur." />

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            @foreach($school['programs'] ?? [] as $slug => $prog)
                <div class="bg-white rounded-2xl border border-ivory-300 overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                    <div>
                        {{-- Header Banner --}}
                        <div class="bg-navy-900 text-white p-6 sm:p-8 relative overflow-hidden">
                            <div class="flex items-center justify-between mb-3">
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-gold-700 text-navy-950">
                                    {{ $prog['badge'] ?? 'Kejuruan' }}
                                </span>
                                <span class="text-sm font-bold text-gold-600 tracking-wider">
                                    {{ $prog['code'] ?? '' }}
                                </span>
                            </div>
                            <h3 class="font-editorial text-2xl sm:text-3xl font-bold text-white mb-2">
                                {{ $prog['name'] }}
                            </h3>
                            <p class="text-ivory-100/80 text-xs sm:text-sm line-clamp-2 leading-relaxed">
                                {{ $prog['description'] }}
                            </p>
                        </div>

                        {{-- Competencies Preview --}}
                        <div class="p-6 sm:p-8 space-y-4">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-site-muted">Kompetensi yang Dipelajari:</h4>
                            <ul class="space-y-2 text-sm text-site-body">
                                @foreach(array_slice($prog['competencies'] ?? [], 0, 4) as $comp)
                                    <li class="flex items-start gap-2.5">
                                        <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                        <span>{{ $comp }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    {{-- Card Footer --}}
                    <div class="p-6 sm:p-8 pt-0 border-t border-ivory-200 mt-4 flex items-center justify-between">
                        <span class="text-xs text-site-muted">
                            {{ count($prog['competencies'] ?? []) }} modul kompetensi
                        </span>
                        <a href="{{ route('programs.detail', $prog['slug'] ?? $slug) }}"
                           class="inline-flex items-center gap-1.5 text-sm font-bold text-navy-900 hover:text-gold-700 transition-colors">
                            <span>Detail Jurusan</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── 5. FASILITAS PENUNJANG ──────────────────────────────────── --}}
<section class="py-20 bg-white border-y border-ivory-300">
    <div class="container mx-auto max-w-7xl px-4 md:px-8">
        <x-site.section-title
            eyebrow="Sarana &amp; Prasarana"
            title="Fasilitas Pembelajaran Lengkap"
            subtitle="Mendukung praktik bengkel manufaktur, laboratorium TIK, dan kegiatan ibadah harian santri." />

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach(array_slice($school['facilities'] ?? [], 0, 6) as $fac)
                <div class="p-6 rounded-2xl bg-ivory-100 border border-ivory-300 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-gold-700">{{ $fac['category'] }}</span>
                        <span class="text-xs px-2 py-0.5 rounded bg-ivory-200 text-site-muted">Resmi</span>
                    </div>
                    <h3 class="font-bold text-navy-900 text-base leading-snug">
                        {{ $fac['title'] }}
                    </h3>
                    <p class="text-xs text-site-body leading-relaxed">
                        {{ $fac['desc'] }}
                    </p>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('fasilitas') }}"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-lg text-sm font-semibold bg-navy-900 text-white hover:bg-navy-800 transition-colors">
                <span>Lihat Seluruh 10 Fasilitas Sekolah</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ── 6. EKSTRAKURIKULER UNGGULAN ────────────────────────────── --}}
<section class="py-20 bg-ivory-100">
    <div class="container mx-auto max-w-7xl px-4 md:px-8">
        <x-site.section-title
            eyebrow="Pengembangan Karakter &amp; Minat"
            title="Ekstrakurikuler Siswa"
            subtitle="Menumbuhkan jiwa kepemimpinan, sportivitas, kreativitas seni, dan ketangkasan teknologi." />

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
            @foreach(array_slice($school['extracurriculars'] ?? [], 0, 8) as $ekskul)
                <div class="bg-white rounded-2xl p-5 border border-ivory-300 text-center flex flex-col items-center hover:border-gold-700/60 hover:shadow-sm transition-all group">
                    <div class="w-20 h-20 rounded-xl bg-ivory-100 border border-ivory-200 flex items-center justify-center p-2 mb-3 group-hover:scale-105 transition-transform">
                        @if(!empty($ekskul['emblem']))
                            <img src="{{ asset($ekskul['emblem']) }}"
                                 alt="{{ $ekskul['name'] }}"
                                 class="max-w-full max-h-full object-contain"
                                 loading="lazy">
                        @else
                            <span class="text-2xl font-editorial font-bold text-navy-900">DA</span>
                        @endif
                    </div>
                    <span class="text-xs font-semibold text-gold-700 uppercase tracking-wider mb-1">{{ $ekskul['category'] }}</span>
                    <h3 class="font-bold text-navy-900 text-sm leading-snug">{{ $ekskul['short'] ?? $ekskul['name'] }}</h3>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('ekstrakurikuler') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-navy-900 hover:text-gold-700 transition-colors">
                <span>Pelajari Seluruh Kegiatan Ekstrakurikuler</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ── 7. MITRA INDUSTRI (DUDI) ───────────────────────────────── --}}
<section class="py-16 bg-navy-950 text-white">
    <div class="container mx-auto max-w-7xl px-4 md:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-xs font-bold uppercase tracking-widest text-gold-600">Sinergi Vokasi</span>
            <h2 class="font-editorial text-2xl md:text-3xl font-bold text-white mt-2">
                Kemitraan Dunia Usaha &amp; Industri (DUDI)
            </h2>
            <p class="text-xs sm:text-sm text-ivory-100/70 mt-2">
                Kerjasama aktif untuk Praktik Kerja Lapangan (PKL), uji kompetensi kejuruan, dan rekrutmen alumni.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($school['industry_partners'] ?? [] as $partner)
                <div class="p-5 rounded-xl bg-navy-900 border border-navy-800 text-left">
                    <span class="text-xs text-gold-600 font-semibold block mb-1">{{ $partner['type'] }}</span>
                    <h4 class="font-bold text-white text-sm mb-1.5">{{ $partner['name'] }}</h4>
                    <p class="text-xs text-ivory-100/70 leading-relaxed">{{ $partner['focus'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── 8. ARSIP BKK & BERITA ──────────────────────────────────── --}}
<section class="py-20 bg-ivory-100">
    <div class="container mx-auto max-w-7xl px-4 md:px-8">
        <x-site.section-title
            eyebrow="Bursa Kerja Khusus &amp; Informasi"
            title="Kanal Bursa Kerja Khusus (BKK)"
            subtitle="Rekam jejak penyaluran tenaga kerja dan informasi karir alumni SMK Darul Amal." />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach(array_slice($school['news_and_bkk'] ?? [], 0, 3) as $post)
                <div class="bg-white rounded-2xl border border-ivory-300 overflow-hidden shadow-sm flex flex-col justify-between">
                    <div>
                        @if(!empty($post['image']))
                            <div class="h-44 overflow-hidden bg-navy-950">
                                <img src="{{ asset($post['image']) }}"
                                     alt="{{ $post['title'] }}"
                                     class="w-full h-full object-cover"
                                     loading="lazy">
                            </div>
                        @endif
                        <div class="p-6">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-100 text-amber-800 border border-amber-300">
                                    {{ $post['archived_badge'] ?? 'Arsip BKK' }}
                                </span>
                                <span class="text-xs text-site-muted">{{ $post['date'] ?? '' }}</span>
                            </div>
                            <h3 class="font-bold text-navy-900 text-base mb-2 leading-snug">
                                <a href="{{ route('berita.detail', $post['slug']) }}" class="hover:text-gold-700 transition-colors">
                                    {{ $post['title'] }}
                                </a>
                            </h3>
                            <p class="text-xs text-site-body line-clamp-3 leading-relaxed">
                                {{ $post['summary'] }}
                            </p>
                        </div>
                    </div>
                    <div class="p-6 pt-0 border-t border-ivory-200 mt-4">
                        <a href="{{ route('berita.detail', $post['slug']) }}" class="text-xs font-bold text-navy-900 hover:text-gold-700 inline-flex items-center gap-1">
                            <span>Baca Arsip Lengkap</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('berita') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-navy-900 hover:text-gold-700 transition-colors">
                <span>Buka Seluruh Arsip Berita &amp; BKK</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ── 9. CTA PENDAFTARAN SPMB ────────────────────────────────── --}}
<section class="py-20 bg-navy-900 text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#C89B3C_1px,transparent_1px)] [background-size:20px_20px] pointer-events-none"></div>

    <div class="container mx-auto max-w-5xl px-4 md:px-8 text-center relative z-10 space-y-6">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-gold-700/20 text-gold-600 border border-gold-700/40">
            SPMB Tahun Ajaran 2026 / 2027
        </span>

        <h2 class="font-editorial text-3xl sm:text-4xl md:text-5xl font-bold text-white max-w-3xl mx-auto leading-tight">
            Daftarkan Diri Anda Sekarang di SMK Darul Amal Babelan
        </h2>

        <p class="text-sm sm:text-base text-ivory-100/80 max-w-2xl mx-auto leading-relaxed">
            Biaya terjangkau dengan skema transparan, potongan alumni, serta komitmen sosial <strong>SPP GRATIS untuk Anak Yatim</strong>.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-4 pt-4">
            <a href="{{ route('ppdb') }}"
               class="px-8 py-4 rounded-lg text-sm font-bold bg-gold-700 text-navy-950 hover:bg-gold-600 transition-all shadow-xl shadow-gold-700/20">
                Informasi &amp; Alur Pendaftaran SPMB
            </a>
            <a href="{{ $school['identity']['whatsapp_url'] ?? '#' }}" target="_blank" rel="noopener"
               class="px-8 py-4 rounded-lg text-sm font-semibold bg-navy-800 hover:bg-navy-700 text-white border border-navy-700 transition-all inline-flex items-center gap-2">
                <span>Hubungi Panitia WhatsApp</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
    </div>
</section>

@endsection
