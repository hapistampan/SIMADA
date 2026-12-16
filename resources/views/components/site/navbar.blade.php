<nav
    x-data="{
        open: false,
        scrolled: false,
        profilOpen: false,
        programOpen: false,
    }"
    x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 20 })"
    @keydown.escape.window="open = false; profilOpen = false; programOpen = false"
    class="fixed top-0 inset-x-0 z-50 transition-all duration-300"
    :class="scrolled ? 'bg-navy-900 shadow-lg shadow-black/20' : 'bg-navy-900/95'"
    aria-label="Navigasi utama"
>
    {{-- Top bar --}}
    <div class="hidden lg:block border-b border-navy-800/60">
        <div class="container mx-auto max-w-7xl px-6 flex items-center justify-between py-1.5 text-xs text-ivory-100/60">
            <div class="flex items-center gap-5">
                <a href="tel:+6285778531150" class="flex items-center gap-1.5 hover:text-gold-600 transition-colors">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                    0857-7853-1150
                </a>
                <span class="flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                    Kp. Buni, Buni Bakti, Babelan, Bekasi
                </span>
            </div>
            <div class="flex items-center gap-4">
                <a href="https://www.facebook.com/smkdarulamal.official" target="_blank" rel="noopener" aria-label="Facebook" class="hover:text-gold-600 transition-colors">
                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
                </a>
                <a href="https://www.instagram.com/smkdarulamal.official" target="_blank" rel="noopener" aria-label="Instagram" class="hover:text-gold-600 transition-colors">
                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"/></svg>
                </a>
                <a href="https://www.youtube.com/channel/UCxIdRArU7wb2JvKnZ_FWuUA" target="_blank" rel="noopener" aria-label="YouTube" class="hover:text-gold-600 transition-colors">
                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                </a>
            </div>
        </div>
    </div>

    {{-- Main nav --}}
    <div class="container mx-auto max-w-7xl px-4 md:px-6">
        <div class="flex h-16 items-center justify-between gap-4">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                <img src="{{ asset('images/branding/logo-smk-darul-amal-header.webp') }}"
                     alt="Logo SMK Darul Amal"
                     class="h-8 w-auto object-contain"
                     onerror="this.style.display='none'">
                <span class="hidden sm:block font-bold text-sm text-white leading-tight group-hover:text-gold-600 transition-colors">
                    SMK<br><span class="text-gold-600">Darul Amal</span>
                </span>
            </a>

            {{-- Desktop Menu --}}
            <div class="hidden lg:flex items-center gap-1">
                <a href="{{ route('home') }}"
                   class="px-3 py-2 text-sm font-medium text-ivory-100/80 hover:text-white hover:bg-navy-800/60 rounded-md transition-colors {{ request()->routeIs('home') ? 'text-gold-600' : '' }}">
                    Beranda
                </a>

                {{-- Profil Dropdown --}}
                <div class="relative" x-data="{ open: false }" @mouseenter="open=true" @mouseleave="open=false">
                    <button class="flex items-center gap-1 px-3 py-2 text-sm font-medium text-ivory-100/80 hover:text-white hover:bg-navy-800/60 rounded-md transition-colors {{ request()->routeIs('profil') ? 'text-gold-600' : '' }}">
                        Profil
                        <svg class="h-3.5 w-3.5 transition-transform" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-end="opacity-0 scale-95"
                         class="absolute top-full left-0 mt-1 w-52 origin-top-left rounded-lg bg-white shadow-xl border border-ivory-300 py-1 z-20">
                        <a href="{{ route('profil') }}" class="block px-4 py-2 text-sm text-site-body hover:bg-ivory-100 hover:text-navy-900 transition-colors">Profil Sekolah</a>
                        <a href="{{ route('profil') }}#visi-misi" class="block px-4 py-2 text-sm text-site-body hover:bg-ivory-100 hover:text-navy-900 transition-colors">Visi & Misi</a>
                        <a href="{{ route('profil') }}#yayasan" class="block px-4 py-2 text-sm text-site-body hover:bg-ivory-100 hover:text-navy-900 transition-colors">Profil Yayasan</a>
                        <a href="{{ route('profil') }}#sambutan" class="block px-4 py-2 text-sm text-site-body hover:bg-ivory-100 hover:text-navy-900 transition-colors">Sambutan Kepala Sekolah</a>
                    </div>
                </div>

                {{-- Program Dropdown --}}
                <div class="relative" x-data="{ open: false }" @mouseenter="open=true" @mouseleave="open=false">
                    <button class="flex items-center gap-1 px-3 py-2 text-sm font-medium text-ivory-100/80 hover:text-white hover:bg-navy-800/60 rounded-md transition-colors {{ request()->routeIs('programs*') ? 'text-gold-600' : '' }}">
                        Program
                        <svg class="h-3.5 w-3.5 transition-transform" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-end="opacity-0 scale-95"
                         class="absolute top-full left-0 mt-1 w-56 origin-top-left rounded-lg bg-white shadow-xl border border-ivory-300 py-1 z-20">
                        <a href="{{ route('programs') }}" class="block px-4 py-2 text-sm text-site-body hover:bg-ivory-100 hover:text-navy-900 transition-colors">Semua Program</a>
                        <div class="border-t border-ivory-200 my-1"></div>
                        <a href="{{ route('programs.detail', 'akl') }}" class="block px-4 py-2 text-sm text-site-body hover:bg-ivory-100 hover:text-navy-900 transition-colors">Akuntansi &amp; Keuangan Lembaga</a>
                        <a href="{{ route('programs.detail', 'tmi') }}" class="block px-4 py-2 text-sm text-site-body hover:bg-ivory-100 hover:text-navy-900 transition-colors">Teknik Mekanik Industri</a>
                    </div>
                </div>

                <a href="{{ route('fasilitas') }}"
                   class="px-3 py-2 text-sm font-medium text-ivory-100/80 hover:text-white hover:bg-navy-800/60 rounded-md transition-colors {{ request()->routeIs('fasilitas') ? 'text-gold-600' : '' }}">
                    Fasilitas
                </a>
                <a href="{{ route('ekstrakurikuler') }}"
                   class="px-3 py-2 text-sm font-medium text-ivory-100/80 hover:text-white hover:bg-navy-800/60 rounded-md transition-colors {{ request()->routeIs('ekstrakurikuler') ? 'text-gold-600' : '' }}">
                    Ekskul
                </a>
                <a href="{{ route('berita') }}"
                   class="px-3 py-2 text-sm font-medium text-ivory-100/80 hover:text-white hover:bg-navy-800/60 rounded-md transition-colors {{ request()->routeIs('berita*') ? 'text-gold-600' : '' }}">
                    Berita
                </a>
                <a href="{{ route('kontak') }}"
                   class="px-3 py-2 text-sm font-medium text-ivory-100/80 hover:text-white hover:bg-navy-800/60 rounded-md transition-colors {{ request()->routeIs('kontak') ? 'text-gold-600' : '' }}">
                    Kontak
                </a>
            </div>

            {{-- CTA Buttons --}}
            <div class="hidden lg:flex items-center gap-2.5 shrink-0">
                <a href="{{ route('login') }}"
                   class="px-4 py-2 text-xs font-semibold text-ivory-100/80 hover:text-white border border-navy-700 hover:border-ivory-100/40 rounded-md transition-colors">
                    Portal Akademik
                </a>
                <a href="{{ route('ppdb') }}"
                   class="px-4 py-2 text-xs font-bold text-navy-900 bg-gold-700 hover:bg-gold-800 rounded-md transition-colors shadow-sm">
                    Daftar SPMB
                </a>
            </div>

            {{-- Mobile Hamburger --}}
            <button @click="open = !open" class="lg:hidden p-2 text-ivory-100/80 hover:text-white rounded-md" aria-label="Toggle menu">
                <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="open"  class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile Drawer --}}
    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-end="opacity-0 -translate-y-2"
         class="lg:hidden bg-navy-900 border-t border-navy-800 pb-4">
        <div class="container mx-auto max-w-7xl px-4 py-3 flex flex-col gap-1">
            <a href="{{ route('home') }}"          class="px-3 py-2.5 text-sm font-medium text-ivory-100/80 hover:text-white hover:bg-navy-800/60 rounded-md">Beranda</a>
            <a href="{{ route('profil') }}"         class="px-3 py-2.5 text-sm font-medium text-ivory-100/80 hover:text-white hover:bg-navy-800/60 rounded-md">Profil</a>
            <a href="{{ route('programs') }}"       class="px-3 py-2.5 text-sm font-medium text-ivory-100/80 hover:text-white hover:bg-navy-800/60 rounded-md">Program Keahlian</a>
            <a href="{{ route('fasilitas') }}"      class="px-3 py-2.5 text-sm font-medium text-ivory-100/80 hover:text-white hover:bg-navy-800/60 rounded-md">Fasilitas</a>
            <a href="{{ route('ekstrakurikuler') }}" class="px-3 py-2.5 text-sm font-medium text-ivory-100/80 hover:text-white hover:bg-navy-800/60 rounded-md">Ekstrakurikuler</a>
            <a href="{{ route('berita') }}"         class="px-3 py-2.5 text-sm font-medium text-ivory-100/80 hover:text-white hover:bg-navy-800/60 rounded-md">Berita</a>
            <a href="{{ route('kontak') }}"         class="px-3 py-2.5 text-sm font-medium text-ivory-100/80 hover:text-white hover:bg-navy-800/60 rounded-md">Kontak</a>
            <div class="border-t border-navy-800 mt-2 pt-3 flex flex-col gap-2">
                <a href="{{ route('login') }}" class="px-4 py-2.5 text-sm font-semibold text-center text-ivory-100 border border-navy-700 rounded-md">Portal Akademik</a>
                <a href="{{ route('ppdb') }}"  class="px-4 py-2.5 text-sm font-bold text-center text-navy-900 bg-gold-700 hover:bg-gold-800 rounded-md">Daftar SPMB</a>
            </div>
        </div>
    </div>
</nav>
