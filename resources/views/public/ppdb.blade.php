@extends('layouts.public')

@section('title', $seo['title'] ?? 'SPMB / PPDB 2026 – SMK Darul Amal Babelan')
@section('meta_description', $seo['description'] ?? '')
@section('og_image', asset($seo['og_image'] ?? 'images/ppdb/brosur-ppdb-smk-2026-utama.jpg'))

@section('content')

<x-site.page-header
    title="Penerimaan Murid Baru (SPMB / PPDB)"
    subtitle="Tahun Pelajaran 2026 / 2027 · SMK Darul Amal Babelan Bekasi Terakreditasi 'A'"
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Pendaftaran SPMB'],
    ]" />

<section class="py-16 bg-ivory-100">
    <div class="container mx-auto max-w-6xl px-4 md:px-8 space-y-14">

        {{-- Special Benefit Hero Banner --}}
        <div class="bg-gradient-to-r from-navy-950 via-navy-900 to-navy-950 text-white rounded-2xl p-8 sm:p-10 border border-gold-700/40 shadow-xl relative overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-3">
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-gold-700 text-navy-950 inline-block">
                        Komitmen Sosial Sekolah
                    </span>
                    <h2 class="font-editorial text-3xl sm:text-4xl font-bold text-white leading-tight">
                        {{ $school['ppdb']['special_benefit'] ?? 'SPP GRATIS UNTUK YATIM' }}
                    </h2>
                    <p class="text-ivory-100/80 text-sm leading-relaxed max-w-2xl">
                        SMK Darul Amal berkomitmen memastikan anak yatim tetap dapat mengenyam pendidikan kejuruan berkualitas bebas iuran bulanan SPP hingga lulus.
                    </p>
                </div>
                <div class="lg:col-span-4 bg-navy-800/80 rounded-xl p-5 border border-navy-700 text-xs space-y-2">
                    <div class="font-bold text-gold-600 uppercase tracking-wider">Jadwal Pendaftaran:</div>
                    <div class="text-white font-semibold text-sm">{{ $school['ppdb']['schedule_months'] }}</div>
                    <div class="text-ivory-100/70">{{ $school['ppdb']['schedule_days'] }} · {{ $school['ppdb']['schedule_hours'] }}</div>
                    <div class="pt-2 text-[11px] text-ivory-100/50">Sekretariat SPMB SMK Darul Amal Babelan</div>
                </div>
            </div>
        </div>

        {{-- ── 1. 5-STEP ALUR PENDAFTARAN ─────────────────────── --}}
        <div class="space-y-6">
            <div class="text-center max-w-xl mx-auto">
                <span class="text-xs font-bold uppercase tracking-widest text-gold-700">Tahapan Pendaftaran</span>
                <h3 class="font-editorial text-2xl sm:text-3xl font-bold text-navy-900 mt-1">
                    Alur Pendaftaran Siswa Baru
                </h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                @foreach($school['ppdb']['steps'] ?? [] as $step)
                    <div class="bg-white rounded-2xl p-5 border border-ivory-300 text-center flex flex-col justify-between shadow-sm relative">
                        <div class="space-y-2">
                            <div class="w-10 h-10 rounded-full bg-navy-900 text-gold-600 font-bold font-editorial text-lg flex items-center justify-center mx-auto">
                                {{ $step['step'] }}
                            </div>
                            <h4 class="font-bold text-navy-900 text-sm leading-snug">{{ $step['title'] }}</h4>
                            <p class="text-[11px] text-site-body leading-relaxed">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ── 2. RINCIAN BIAYA PENDIDIKAN ─────────────────────── --}}
        <div class="space-y-6">
            <div class="text-center max-w-xl mx-auto">
                <span class="text-xs font-bold uppercase tracking-widest text-gold-700">Transparansi Keuangan</span>
                <h3 class="font-editorial text-2xl sm:text-3xl font-bold text-navy-900 mt-1">
                    Rincian Biaya SPMB 2026/2027
                </h3>
                <p class="text-xs text-site-body mt-1">
                    Sesuai dokumen rincian keuangan resmi dari panitia SPMB.
                </p>
            </div>

            {{-- 3 Category Totals Summary --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="p-6 rounded-2xl bg-white border-2 border-navy-900 shadow-sm text-center space-y-1">
                    <span class="text-xs font-bold uppercase text-navy-900">Jalur Umum / Luar Darul Amal</span>
                    <div class="text-3xl font-bold font-editorial text-navy-900">
                        Rp {{ number_format($school['ppdb']['fees']['total_general'], 0, ',', '.') }}
                    </div>
                    <p class="text-[11px] text-site-muted">Termasuk pendaftaran, seragam, atribut, SPP Juli &amp; bangunan</p>
                </div>
                <div class="p-6 rounded-2xl bg-white border border-gold-700/60 shadow-sm text-center space-y-1">
                    <span class="text-xs font-bold uppercase text-gold-700">Alumni SMP/MTs Darul Amal</span>
                    <div class="text-3xl font-bold font-editorial text-gold-800">
                        Rp {{ number_format($school['ppdb']['fees']['total_alumni'], 0, ',', '.') }}
                    </div>
                    <p class="text-[11px] text-site-muted">Bebas uang bangunan Rp 1.000.000</p>
                </div>
                <div class="p-6 rounded-2xl bg-emerald-50 border border-emerald-300 shadow-sm text-center space-y-1">
                    <span class="text-xs font-bold uppercase text-emerald-800">Khusus Anak Yatim</span>
                    <div class="text-3xl font-bold font-editorial text-emerald-800">
                        Rp {{ number_format($school['ppdb']['fees']['total_yatim'], 0, ',', '.') }}
                    </div>
                    <p class="text-[11px] text-emerald-700">Bebas uang bangunan &amp; SPP gratis</p>
                </div>
            </div>

            {{-- Breakdown Table --}}
            <div class="bg-white rounded-2xl border border-ivory-300 overflow-hidden shadow-sm">
                <div class="p-4 bg-navy-900 text-white flex items-center justify-between">
                    <span class="font-bold text-sm">Tabel Pos Keuangan Administrasi Masuk</span>
                    <span class="text-xs text-gold-600">Dokumen Biaya Resmi</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-ivory-100 border-b border-ivory-300 text-navy-900 font-bold uppercase text-[11px]">
                            <tr>
                                <th class="p-3.5 text-center w-12">No</th>
                                <th class="p-3.5">Pos Pembayaran</th>
                                <th class="p-3.5">Keterangan</th>
                                <th class="p-3.5 text-right">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ivory-200">
                            @foreach($school['ppdb']['fees']['breakdown'] ?? [] as $item)
                                <tr class="hover:bg-ivory-50 transition-colors">
                                    <td class="p-3.5 text-center font-medium text-site-muted">{{ $item['no'] }}</td>
                                    <td class="p-3.5 font-semibold text-navy-900">{{ $item['item'] }}</td>
                                    <td class="p-3.5 text-site-muted text-xs">{{ $item['note'] }}</td>
                                    <td class="p-3.5 text-right font-mono font-bold text-navy-900">
                                        Rp {{ number_format($item['amount'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Infographic Visual --}}
            <div class="bg-white rounded-2xl border border-ivory-300 p-6 shadow-sm">
                <span class="text-xs font-bold uppercase tracking-wider text-navy-900 block mb-3">Foto Tabel Rincian Biaya SPMB:</span>
                <div class="max-w-xl mx-auto rounded-xl overflow-hidden border border-ivory-300">
                    <img src="{{ asset('images/ppdb/ppdb-rincian-biaya-2026.jpg') }}"
                         alt="Rincian Biaya SPMB SMK Darul Amal 2026"
                         class="w-full h-auto object-contain">
                </div>
            </div>
        </div>

        {{-- ── 3. SYARAT PENDAFTARAN ───────────────────────────── --}}
        <div class="space-y-6">
            <div class="text-center max-w-xl mx-auto">
                <span class="text-xs font-bold uppercase tracking-widest text-gold-700">Berkas Administrasi</span>
                <h3 class="font-editorial text-2xl sm:text-3xl font-bold text-navy-900 mt-1">
                    Persyaratan Dokumen Masuk
                </h3>
            </div>

            <div class="bg-white rounded-2xl border border-ivory-300 p-6 sm:p-8 shadow-sm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($school['ppdb']['requirements'] ?? [] as $req)
                        <div class="p-3 rounded-xl bg-ivory-50 border border-ivory-200 flex items-start gap-3 text-xs sm:text-sm">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            <span class="text-site-body leading-relaxed">{{ $req }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ── 4. BROSUR SPMB RESMI ────────────────────────────── --}}
        <div class="space-y-6">
            <div class="text-center max-w-xl mx-auto">
                <span class="text-xs font-bold uppercase tracking-widest text-gold-700">Dokumen Cetak</span>
                <h3 class="font-editorial text-2xl sm:text-3xl font-bold text-navy-900 mt-1">
                    Brosur SPMB SMK Darul Amal
                </h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl border border-ivory-300 p-4 shadow-sm text-center space-y-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-navy-900 block">Halaman Depan (A4)</span>
                    <div class="rounded-xl overflow-hidden border border-ivory-200">
                        <img src="{{ asset('images/ppdb/brosur-ppdb-smk-2026-depan-a4.png') }}"
                             alt="Brosur Halaman Depan"
                             class="w-full h-auto object-cover"
                             loading="lazy">
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-ivory-300 p-4 shadow-sm text-center space-y-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-navy-900 block">Halaman Dalam (A4)</span>
                    <div class="rounded-xl overflow-hidden border border-ivory-200">
                        <img src="{{ asset('images/ppdb/brosur-ppdb-smk-2026-dalam-a4.jpg') }}"
                             alt="Brosur Halaman Dalam"
                             class="w-full h-auto object-cover"
                             loading="lazy">
                    </div>
                </div>
            </div>

            <div class="text-center pt-2">
                <a href="{{ asset('images/ppdb/brosur-ppdb-smk-2026-utama.jpg') }}" download="Brosur-SPMB-SMK-Darul-Amal-2026.jpg"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-lg text-xs font-bold bg-navy-900 text-white hover:bg-navy-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                    <span>Unduh Brosur Resolusi Penuh (.JPG)</span>
                </a>
            </div>
        </div>

        {{-- ── 5. KONTAK PANITIA SPMB ─────────────────────────── --}}
        <div class="space-y-6">
            <div class="text-center max-w-xl mx-auto">
                <span class="text-xs font-bold uppercase tracking-widest text-gold-700">Layanan Informasi</span>
                <h3 class="font-editorial text-2xl sm:text-3xl font-bold text-navy-900 mt-1">
                    Kontak Panitia SPMB
                </h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($school['ppdb']['contacts'] ?? [] as $contact)
                    <div class="p-5 rounded-2xl bg-white border border-ivory-300 text-center flex flex-col justify-between shadow-sm">
                        <div class="space-y-1">
                            <span class="text-xs font-semibold text-gold-700 uppercase">{{ $contact['role'] }}</span>
                            <h4 class="font-bold text-navy-900 text-sm">{{ $contact['name'] }}</h4>
                            <p class="font-mono text-xs text-site-body font-semibold mt-1">{{ $contact['phone'] }}</p>
                            @if(!empty($contact['phone_note']))
                                <span class="text-[10px] text-site-muted italic block">{{ $contact['phone_note'] }}</span>
                            @endif
                        </div>
                        <a href="{{ $contact['whatsapp_url'] ?? '#' }}" target="_blank" rel="noopener"
                           class="mt-4 px-3 py-2 rounded-lg text-xs font-bold bg-green-700 hover:bg-green-600 text-white transition-colors inline-flex items-center justify-center gap-1.5">
                            <span>Hubungi WhatsApp</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</section>

@endsection
