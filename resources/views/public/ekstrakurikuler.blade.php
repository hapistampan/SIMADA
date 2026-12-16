@extends('layouts.public')

@section('title', $seo['title'] ?? 'Ekstrakurikuler – SMK Darul Amal Babelan Bekasi')
@section('meta_description', $seo['description'] ?? '')
@section('og_image', asset($seo['og_image'] ?? 'images/hero/hero-banner-smk-darul-amal-2025.webp'))

@section('content')

<x-site.page-header
    title="Kegiatan Ekstrakurikuler"
    subtitle="Wadah pembentukan karakter, pengembangan bakat seni, ketangkasan olahraga, kepemimpinan kepanduan, dan keterampilan teknologi santri."
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Ekstrakurikuler'],
    ]" />

<section class="py-20 bg-ivory-100" x-data="{ filter: 'all' }">
    <div class="container mx-auto max-w-7xl px-4 md:px-8 space-y-10">

        {{-- Category Filters --}}
        <div class="flex flex-wrap items-center justify-center gap-2">
            <button @click="filter = 'all'"
                    :class="filter === 'all' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-site-body border-ivory-300 hover:bg-ivory-200'"
                    class="px-4 py-2 rounded-full text-xs font-semibold border transition-all">
                Semua ({{ count($school['extracurriculars'] ?? []) }})
            </button>
            <button @click="filter = 'kepanduan'"
                    :class="filter === 'kepanduan' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-site-body border-ivory-300 hover:bg-ivory-200'"
                    class="px-4 py-2 rounded-full text-xs font-semibold border transition-all">
                Kepanduan &amp; Kedisiplinan
            </button>
            <button @click="filter = 'olahraga'"
                    :class="filter === 'olahraga' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-site-body border-ivory-300 hover:bg-ivory-200'"
                    class="px-4 py-2 rounded-full text-xs font-semibold border transition-all">
                Olahraga &amp; Bela Diri
            </button>
            <button @click="filter = 'seni'"
                    :class="filter === 'seni' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-site-body border-ivory-300 hover:bg-ivory-200'"
                    class="px-4 py-2 rounded-full text-xs font-semibold border transition-all">
                Seni &amp; Musik
            </button>
            <button @click="filter = 'keagamaan'"
                    :class="filter === 'keagamaan' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-site-body border-ivory-300 hover:bg-ivory-200'"
                    class="px-4 py-2 rounded-full text-xs font-semibold border transition-all">
                Keagamaan &amp; TIK
            </button>
        </div>

        {{-- 10 Extracurriculars Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($school['extracurriculars'] ?? [] as $ekskul)
                @php
                    $cat = strtolower($ekskul['category'] ?? '');
                    $filterCat = 'all';
                    if (str_contains($cat, 'kepanduan') || str_contains($cat, 'kedisiplinan') || str_contains($cat, 'baris')) {
                        $filterCat = 'kepanduan';
                    } elseif (str_contains($cat, 'olahraga') || str_contains($cat, 'bela diri') || str_contains($cat, 'silat') || str_contains($cat, 'futsal') || str_contains($cat, 'voli')) {
                        $filterCat = 'olahraga';
                    } elseif (str_contains($cat, 'musik') || str_contains($cat, 'seni') || str_contains($cat, 'band') || str_contains($cat, 'marching')) {
                        $filterCat = 'seni';
                    } else {
                        $filterCat = 'keagamaan';
                    }
                @endphp

                <div x-show="filter === 'all' || filter === '{{ $filterCat }}'"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="bg-white rounded-2xl border border-ivory-300 p-6 flex flex-col justify-between shadow-sm hover:border-gold-700/50 hover:shadow-md transition-all">
                    <div>
                        {{-- Emblem or Fallback Icon --}}
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-16 h-16 rounded-xl bg-ivory-100 border border-ivory-200 flex items-center justify-center p-2 shrink-0">
                                @if(!empty($ekskul['emblem']))
                                    <img src="{{ asset($ekskul['emblem']) }}"
                                         alt="{{ $ekskul['name'] }}"
                                         class="max-w-full max-h-full object-contain"
                                         loading="lazy">
                                @else
                                    <span class="text-xl font-editorial font-bold text-navy-900">DA</span>
                                @endif
                            </div>
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-gold-700 block mb-0.5">
                                    {{ $ekskul['category'] }}
                                </span>
                                <h3 class="font-bold text-navy-900 text-base leading-snug">
                                    {{ $ekskul['short'] ?? $ekskul['name'] }}
                                </h3>
                            </div>
                        </div>

                        <p class="text-xs text-site-body leading-relaxed">
                            {{ $ekskul['desc'] }}
                        </p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-ivory-200 text-[11px] text-site-muted flex items-center justify-between">
                        <span>Nama Lengkap:</span>
                        <span class="font-medium text-navy-900 text-right">{{ $ekskul['name'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>

@endsection
