@extends('layouts.public')

@section('title', $seo['title'] ?? 'Kontak – SMK Darul Amal Babelan Bekasi')
@section('meta_description', $seo['description'] ?? '')
@section('og_image', asset($seo['og_image'] ?? 'images/hero/hero-banner-smk-darul-amal-2025.webp'))

@section('content')

<x-site.page-header
    title="Hubungi Kami"
    subtitle="Sekretariat sekolah, panitia SPMB, dan peta lokasi SMK Darul Amal di Desa Buni Bakti, Kecamatan Babelan, Kabupaten Bekasi."
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Kontak'],
    ]" />

<section class="py-20 bg-ivory-100">
    <div class="container mx-auto max-w-7xl px-4 md:px-8 space-y-14">

        {{-- Contact Info Cards Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            
            {{-- Address --}}
            <div class="bg-white rounded-2xl p-6 border border-ivory-300 shadow-sm space-y-3">
                <div class="w-12 h-12 rounded-xl bg-navy-900 text-gold-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                </div>
                <span class="text-xs font-bold uppercase tracking-wider text-gold-700 block">Alamat Kampus</span>
                <h4 class="font-bold text-navy-900 text-sm">SMK Darul Amal</h4>
                <p class="text-xs text-site-body leading-relaxed">
                    {{ $school['identity']['address'] }}
                </p>
            </div>

            {{-- Phone & WhatsApp --}}
            <div class="bg-white rounded-2xl p-6 border border-ivory-300 shadow-sm space-y-3">
                <div class="w-12 h-12 rounded-xl bg-navy-900 text-gold-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                </div>
                <span class="text-xs font-bold uppercase tracking-wider text-gold-700 block">Telepon &amp; WhatsApp</span>
                <h4 class="font-bold text-navy-900 text-sm">Sekretariat Resmi</h4>
                <p class="text-xs text-site-body">
                    <a href="tel:{{ $school['identity']['phone_raw'] }}" class="font-semibold text-navy-900 hover:text-gold-700 block mb-1">
                        {{ $school['identity']['phone'] }}
                    </a>
                    Senin – Sabtu, 08.00 – 17.00 WIB
                </p>
            </div>

            {{-- Email --}}
            <div class="bg-white rounded-2xl p-6 border border-ivory-300 shadow-sm space-y-3">
                <div class="w-12 h-12 rounded-xl bg-navy-900 text-gold-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                </div>
                <span class="text-xs font-bold uppercase tracking-wider text-gold-700 block">Surat Elektronik</span>
                <h4 class="font-bold text-navy-900 text-sm">Email Resmi</h4>
                <p class="text-xs text-site-body">
                    <a href="mailto:{{ $school['identity']['email'] }}" class="font-semibold text-navy-900 hover:text-gold-700 block">
                        {{ $school['identity']['email'] }}
                    </a>
                </p>
            </div>

            {{-- Media Sosial --}}
            <div class="bg-white rounded-2xl p-6 border border-ivory-300 shadow-sm space-y-3">
                <div class="w-12 h-12 rounded-xl bg-navy-900 text-gold-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-.778.099-1.533.284-2.253"/></svg>
                </div>
                <span class="text-xs font-bold uppercase tracking-wider text-gold-700 block">Media Sosial</span>
                <h4 class="font-bold text-navy-900 text-sm">Kanal Resmi</h4>
                <div class="text-xs space-y-1">
                    <a href="{{ $school['identity']['socials']['facebook'] ?? '#' }}" target="_blank" rel="noopener" class="text-navy-900 hover:text-gold-700 block font-medium">Facebook: smkdarulamal.official</a>
                    <a href="{{ $school['identity']['socials']['instagram'] ?? '#' }}" target="_blank" rel="noopener" class="text-navy-900 hover:text-gold-700 block font-medium">Instagram: @smkdarulamal.official</a>
                </div>
            </div>

        </div>

        {{-- Google Maps Responsive Embed --}}
        <div class="bg-white rounded-2xl border border-ivory-300 overflow-hidden shadow-sm">
            <div class="p-6 bg-navy-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-gold-600 block mb-0.5">Lokasi Google Maps</span>
                    <h3 class="font-editorial text-xl font-bold text-white">Peta Lokasi SMK Darul Amal Babelan</h3>
                    <p class="text-xs text-ivory-100/70">Koordinat: -6.1119166, 107.0433909</p>
                </div>
                <a href="{{ $school['identity']['maps_short_url'] ?? '#' }}" target="_blank" rel="noopener"
                   class="px-4 py-2 rounded-lg text-xs font-bold bg-gold-700 text-navy-950 hover:bg-gold-600 transition-colors inline-flex items-center gap-1.5 self-start sm:self-auto">
                    <span>Buka di Google Maps</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
            <div class="h-96 w-full bg-ivory-200">
                <iframe src="{{ $school['identity']['maps_embed_url'] }}"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Peta Lokasi SMK Darul Amal Babelan">
                </iframe>
            </div>
        </div>

        {{-- Panitia SPMB WhatsApp Direct CTA Banner --}}
        <div class="bg-navy-950 text-white rounded-2xl p-8 sm:p-12 text-center space-y-4">
            <span class="text-xs font-bold uppercase tracking-widest text-gold-600">Layanan Respon Cepat</span>
            <h3 class="font-editorial text-2xl sm:text-3xl font-bold text-white">
                Butuh Bantuan atau Informasi Langsung?
            </h3>
            <p class="text-xs sm:text-sm text-ivory-100/80 max-w-xl mx-auto leading-relaxed">
                Panitia SPMB dan staf sekretariat SMK Darul Amal siap melayani pertanyaan seputar pendaftaran, program keahlian, dan jadwal kunjungan sekolah.
            </p>
            <div class="pt-2">
                <a href="{{ $school['identity']['whatsapp_url'] ?? '#' }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 px-8 py-3.5 rounded-lg text-sm font-bold bg-green-700 hover:bg-green-600 text-white transition-all shadow-lg shadow-green-700/20">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    <span>Hubungi WhatsApp: 0857-7853-1150</span>
                </a>
            </div>
        </div>

    </div>
</section>

@endsection
