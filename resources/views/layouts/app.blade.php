<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK DARUL AMAL - Portal Akademik</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <!-- BoxIcons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- Custom CSS (Global Design System) -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <div id="app" class="app-container">
        <!-- Mobile Sidebar Backdrop -->
        <div id="sidebar-backdrop" class="sidebar-backdrop" style="display: none;" onclick="toggleMobileSidebar()"></div>

        <!-- Sidebar (Deep Navy with Gold Highlights) -->
        <aside class="sidebar" id="app-sidebar">
            <div class="sidebar-brand">
                <img src="{{ asset('images/branding/favicon-smk-darul-amal.webp') }}" alt="Logo SMK Darul Amal" onerror="this.src='{{ asset('images/logo.png') }}'">
                <div class="sidebar-brand-text">
                    <span class="sidebar-brand-title">SMK DARUL AMAL</span>
                    <span class="sidebar-brand-subtitle">Portal Akademik</span>
                </div>
            </div>
            <ul class="nav-menu">
                @if(auth()->user()->role === 'admin')
                    <li><a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class='bx bx-grid-alt'></i> <span>Dashboard</span></a></li>
                    <li><a href="{{ route('admin.users') }}" class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}"><i class='bx bx-group'></i> <span>Data Pengguna</span></a></li>
                    <li><a href="{{ route('admin.tahun_ajaran') }}" class="nav-link {{ request()->routeIs('admin.tahun_ajaran*') ? 'active' : '' }}"><i class='bx bx-calendar-event'></i> <span>Tahun Ajaran</span></a></li>
                    <li><a href="{{ route('admin.jurusan') }}" class="nav-link {{ request()->routeIs('admin.jurusan*') ? 'active' : '' }}"><i class='bx bx-book-bookmark'></i> <span>Data Jurusan</span></a></li>
                    <li><a href="{{ route('admin.kelas') }}" class="nav-link {{ request()->routeIs('admin.kelas*') ? 'active' : '' }}"><i class='bx bx-building-house'></i> <span>Data Kelas</span></a></li>
                    <li><a href="{{ route('admin.subjects') }}" class="nav-link {{ request()->routeIs('admin.subjects*') ? 'active' : '' }}"><i class='bx bx-book-open'></i> <span>Mata Pelajaran</span></a></li>
                    <li><a href="{{ route('admin.schedules') }}" class="nav-link {{ request()->routeIs('admin.schedules*') ? 'active' : '' }}"><i class='bx bx-time'></i> <span>Manajemen Jadwal</span></a></li>
                    <li><a href="{{ route('admin.ekskul') }}" class="nav-link {{ request()->routeIs('admin.ekskul*') ? 'active' : '' }}"><i class='bx bx-football'></i> <span>Ekstrakurikuler</span></a></li>
                    <li><a href="{{ route('admin.criteria') }}" class="nav-link {{ request()->routeIs('admin.criteria*') ? 'active' : '' }}"><i class='bx bx-list-check'></i> <span>Kriteria & Bobot</span></a></li>
                    <li><a href="{{ route('admin.smart') }}" class="nav-link {{ request()->routeIs('admin.smart*') ? 'active' : '' }}"><i class='bx bx-calculator'></i> <span>Perhitungan SMART</span></a></li>
                    <li><a href="{{ route('admin.attendance') }}" class="nav-link {{ request()->routeIs('admin.attendance*') ? 'active' : '' }}"><i class='bx bx-calendar-check'></i> <span>Data Absensi</span></a></li>
                    <li><a href="{{ route('laporan.nilai.excel') }}" class="nav-link"><i class='bx bx-spreadsheet'></i> <span>Export Nilai Excel</span></a></li>
                    <li><a href="javascript:void(0)" onclick="toggleAiChat()" class="nav-link"><i class='bx bx-bot'></i> <span>Asisten AI</span> <span class="nav-badge-ai">AI</span></a></li>
                    <li><a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}"><i class='bx bx-user'></i> <span>Edit Profil</span></a></li>
                @elseif(auth()->user()->role === 'guru')
                    <li><a href="{{ route('guru.dashboard') }}" class="nav-link {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}"><i class='bx bx-grid-alt'></i> <span>Dashboard</span></a></li>
                    <li><a href="{{ route('guru.input') }}" class="nav-link {{ request()->routeIs('guru.input*') ? 'active' : '' }}"><i class='bx bx-edit'></i> <span>Input Nilai</span></a></li>
                    <li><a href="{{ route('guru.subject_scores') }}" class="nav-link {{ request()->routeIs('guru.subject_scores*') ? 'active' : '' }}"><i class='bx bx-book'></i> <span>Nilai Mapel</span></a></li>
                    <li><a href="{{ route('guru.attendance') }}" class="nav-link {{ request()->routeIs('guru.attendance*') ? 'active' : '' }}"><i class='bx bx-calendar-check'></i> <span>Data Absensi</span></a></li>
                    <li><a href="{{ route('guru.scan') }}" class="nav-link {{ request()->routeIs('guru.scan*') ? 'active' : '' }}"><i class='bx bx-qr-scan'></i> <span>Scan QR</span></a></li>
                    <li><a href="{{ route('guru.certificates') }}" class="nav-link {{ request()->routeIs('guru.certificates*') ? 'active' : '' }}"><i class='bx bx-certification'></i> <span>Sertifikat</span></a></li>
                    <li><a href="javascript:void(0)" onclick="toggleAiChat()" class="nav-link"><i class='bx bx-bot'></i> <span>Asisten AI</span> <span class="nav-badge-ai">AI</span></a></li>
                    <li><a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}"><i class='bx bx-user'></i> <span>Edit Profil</span></a></li>
                @elseif(auth()->user()->role === 'siswa')
                    <li><a href="{{ route('siswa.dashboard') }}" class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}"><i class='bx bx-grid-alt'></i> <span>Dashboard</span></a></li>
                    <li><a href="{{ route('rapor.siswa', auth()->id()) }}" class="nav-link {{ request()->routeIs('rapor.siswa*') ? 'active' : '' }}"><i class='bx bx-file'></i> <span>Rapor Akademik</span></a></li>
                    <li><a href="{{ route('siswa.attendance') }}" class="nav-link {{ request()->routeIs('siswa.attendance*') ? 'active' : '' }}"><i class='bx bx-history'></i> <span>Riwayat Absensi</span></a></li>
                    <li><a href="{{ route('siswa.certificates') }}" class="nav-link {{ request()->routeIs('siswa.certificates*') ? 'active' : '' }}"><i class='bx bx-certification'></i> <span>Sertifikat Saya</span></a></li>
                    <li><a href="javascript:void(0)" onclick="toggleAiChat()" class="nav-link"><i class='bx bx-bot'></i> <span>Asisten AI</span> <span class="nav-badge-ai">AI</span></a></li>
                    <li><a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}"><i class='bx bx-user'></i> <span>Edit Profil</span></a></li>
                @elseif(auth()->user()->role === 'kepala_sekolah')
                    <li><a href="{{ route('kepala_sekolah.dashboard') }}" class="nav-link {{ request()->routeIs('kepala_sekolah.dashboard') ? 'active' : '' }}"><i class='bx bx-grid-alt'></i> <span>Dashboard</span></a></li>
                    <li><a href="{{ route('kepala_sekolah.attendance') }}" class="nav-link {{ request()->routeIs('kepala_sekolah.attendance*') ? 'active' : '' }}"><i class='bx bx-calendar-check'></i> <span>Laporan Kehadiran</span></a></li>
                    <li><a href="{{ route('kepala_sekolah.grades') }}" class="nav-link {{ request()->routeIs('kepala_sekolah.grades*') ? 'active' : '' }}"><i class='bx bx-bar-chart-alt-2'></i> <span>Laporan Nilai</span></a></li>
                    <li><a href="{{ route('kepala_sekolah.prestasi') }}" class="nav-link {{ request()->routeIs('kepala_sekolah.prestasi*') ? 'active' : '' }}"><i class='bx bx-award'></i> <span>Laporan Prestasi</span></a></li>
                    <li><a href="javascript:void(0)" onclick="toggleAiChat()" class="nav-link"><i class='bx bx-bot'></i> <span>Asisten AI</span> <span class="nav-badge-ai">AI</span></a></li>
                    <li><a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}"><i class='bx bx-user'></i> <span>Edit Profil</span></a></li>
                @endif
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="mobile-menu-toggle" onclick="toggleMobileSidebar()" aria-label="Toggle Navigation">
                        <i class='bx bx-menu'></i>
                    </button>
                    <h2>@yield('title', 'Dashboard')</h2>
                </div>
                <div class="topbar-right">
                    <div class="user-badge">
                        <i class='bx bx-user-circle' style="font-size: 1.1rem; color: var(--royal-gold);"></i>
                        <span>{{ auth()->user()->name }}</span>
                        <span class="user-role-pill">{{ ucfirst(auth()->user()->role) }}</span>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-logout" title="Keluar dari sistem">
                            <i class='bx bx-log-out'></i> <span>Logout</span>
                        </button>
                    </form>

                    <button id="theme-toggle" class="theme-toggle-btn" title="Ganti mode tampilan">
                        <i class='bx bx-moon'></i>
                    </button>
                </div>
            </header>
            
            <div class="content-wrapper">
                @if(session('success'))
                    <div style="background: var(--success-subtle); color: var(--success); border: 1px solid var(--success-border); padding: 0.85rem 1.25rem; border-radius: 0.5rem; margin-bottom: 1.25rem; font-size: 0.875rem; font-weight: 600; display: flex; align-items: center; gap: 0.5rem;">
                        <i class='bx bx-check-circle' style="font-size: 1.25rem;"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div role="alert" style="background: var(--danger-subtle); color: var(--danger); border: 1px solid var(--danger-border); padding: 0.85rem 1.25rem; border-radius: 0.5rem; margin-bottom: 1.25rem; font-size: 0.875rem; font-weight: 600; display: flex; align-items: center; gap: 0.5rem;">
                        <i class='bx bx-error-circle' style="font-size: 1.25rem;"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div style="background: var(--danger-subtle); color: var(--danger); border: 1px solid var(--danger-border); padding: 0.85rem 1.25rem; border-radius: 0.5rem; margin-bottom: 1.25rem; font-size: 0.875rem;">
                        <div style="font-weight: 700; margin-bottom: 0.25rem; display: flex; align-items: center; gap: 0.35rem;">
                            <i class='bx bx-error-circle' style="font-size: 1.2rem;"></i>
                            <span>Mohon periksa kesalahan berikut:</span>
                        </div>
                        <ul style="margin: 0; padding-left: 1.5rem; font-size: 0.825rem;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <!-- AI Chatbot Floating Component -->
    @include('components.ai_chatbot')

    <script>
        // Theme Toggle
        const themeToggle = document.getElementById('theme-toggle');
        const root = document.documentElement;
        
        themeToggle.addEventListener('click', () => {
            const currentTheme = root.getAttribute('data-theme');
            if (currentTheme === 'dark') {
                root.removeAttribute('data-theme');
                themeToggle.innerHTML = "<i class='bx bx-moon'></i>";
            } else {
                root.setAttribute('data-theme', 'dark');
                themeToggle.innerHTML = "<i class='bx bx-sun'></i>";
            }
        });

        // Mobile Sidebar Toggle
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const isOpen = sidebar.classList.contains('mobile-open');

            if (isOpen) {
                sidebar.classList.remove('mobile-open');
                backdrop.style.display = 'none';
            } else {
                sidebar.classList.add('mobile-open');
                backdrop.style.display = 'block';
            }
        }
    </script>
</body>
</html>
