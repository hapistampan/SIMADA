@extends('layouts.app')
@section('title', 'Data Pengguna')

@section('content')
<style>
    /* Premium Page Styles */
    .dashboard-header {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 1rem;
        padding: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-sm);
    }
    
    .dashboard-title h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 0.25rem;
    }
    
    .dashboard-title p {
        color: var(--text-muted);
        font-size: 0.875rem;
    }

    /* Main Tab Bar */
    .main-tab-bar {
        display: flex;
        gap: 0.5rem;
        background: var(--border);
        padding: 0.35rem;
        border-radius: 0.75rem;
        margin-bottom: 2rem;
        max-width: fit-content;
    }

    .main-tab-btn {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1.25rem;
        font-size: 0.95rem;
        font-weight: 600;
        border-radius: 0.5rem;
        border: none;
        background: transparent;
        color: var(--text-muted);
        cursor: pointer;
        transition: all var(--transition-fast);
    }

    .main-tab-btn:hover {
        color: var(--text-main);
    }

    .main-tab-btn.active {
        background: var(--surface);
        color: var(--primary);
        box-shadow: var(--shadow-sm);
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 0.75rem;
        padding: 1.25rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: var(--shadow-sm);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .stat-icon.academic {
        background: var(--gold-subtle);
        color: var(--royal-gold-hover);
        border: 1px solid var(--gold-border);
    }

    .stat-icon.non-academic {
        background: var(--success-subtle);
        color: var(--success);
        border: 1px solid var(--success-border);
    }

    .stat-icon.total-students {
        background: var(--navy-subtle);
        color: var(--primary-navy);
        border: 1px solid rgba(10, 30, 57, 0.16);
    }

    .stat-info h4 {
        font-size: 0.85rem;
        color: var(--text-muted);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .stat-info p {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-main);
    }

    /* Split Layout for Categorized Data */
    .split-layout {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 1.5rem;
        align-items: start;
    }

    @media (max-width: 992px) {
        .split-layout {
            grid-template-columns: 1fr;
        }
    }

    /* Sidebar Menu */
    .sidebar-menu {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 1rem;
        padding: 1rem;
        box-shadow: var(--shadow-sm);
    }

    .sidebar-header {
        font-weight: 700;
        font-size: 0.95rem;
        padding: 0.5rem 0.75rem;
        color: var(--text-main);
        border-bottom: 1px solid var(--border);
        margin-bottom: 0.75rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .sidebar-nav-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.75rem 1rem;
        color: var(--text-muted);
        text-decoration: none;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
        cursor: pointer;
        transition: all var(--transition-fast);
    }

    .sidebar-nav-item:hover, .sidebar-nav-item.active {
        background: var(--gold-subtle);
        color: var(--royal-gold-hover);
    }

    .sidebar-nav-item i {
        font-size: 1.15rem;
    }

    /* Accordion Major Section */
    .major-accordion {
        margin-top: 0.5rem;
    }

    .major-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.75rem;
        border-radius: 0.5rem;
        cursor: pointer;
        font-weight: 600;
        font-size: 0.875rem;
        color: var(--text-main);
        background: var(--background);
        margin-bottom: 0.25rem;
        transition: all var(--transition-fast);
    }

    .major-header:hover {
        background: var(--border);
    }

    .major-header-left {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        max-width: 80%;
    }

    .major-header-left span {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .major-classes {
        padding-left: 0.75rem;
        border-left: 2px solid var(--border);
        margin-left: 0.75rem;
        margin-top: 0.25rem;
        margin-bottom: 0.5rem;
    }

    .class-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.5rem 0.75rem;
        border-radius: 0.375rem;
        font-size: 0.85rem;
        color: var(--text-muted);
        text-decoration: none;
        cursor: pointer;
        margin-bottom: 0.15rem;
        transition: all var(--transition-fast);
    }

    .class-item:hover, .class-item.active {
        background: var(--gold-subtle);
        color: var(--royal-gold-hover);
        font-weight: 600;
    }

    .badge-count {
        background: var(--border);
        color: var(--text-muted);
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.15rem 0.45rem;
        border-radius: 9999px;
    }

    .class-item.active .badge-count, .sidebar-nav-item.active .badge-count {
        background: var(--primary);
        color: white;
    }

    /* Sub Tabs for Guru (Academic vs Non-Academic) */
    .sub-tabs-container {
        display: flex;
        gap: 0.5rem;
        border-bottom: 1px solid var(--border);
        margin-bottom: 1.5rem;
        padding-bottom: 0.25rem;
    }

    .sub-tab-btn {
        background: transparent;
        border: none;
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-muted);
        cursor: pointer;
        position: relative;
        transition: all var(--transition-fast);
    }

    .sub-tab-btn:hover {
        color: var(--text-main);
    }

    .sub-tab-btn.active {
        color: var(--primary);
    }

    .sub-tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--primary);
        border-radius: 99px;
    }

    /* Interactive Filters & Controls */
    .controls-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .search-wrapper {
        position: relative;
        flex: 1;
        max-width: 350px;
    }

    .search-wrapper i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 1.1rem;
    }

    .search-input {
        width: 100%;
        padding: 0.6rem 1rem 0.6rem 2.25rem;
        font-size: 0.875rem;
        border: 1px solid var(--border);
        border-radius: 0.5rem;
        background: var(--surface);
        color: var(--text-main);
        transition: all var(--transition-fast);
    }

    .search-input:focus {
        border-color: var(--royal-gold);
        box-shadow: 0 0 0 3px rgba(213, 164, 58, 0.18);
        outline: none;
    }

    /* Badge Types */
    .badge-type {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }

    .badge-type.academic {
        background: var(--gold-subtle);
        color: var(--royal-gold-hover);
    }

    .badge-type.non-academic {
        background: rgba(16, 185, 129, 0.1);
        color: var(--secondary);
    }

    .badge-type.role-siswa {
        background: rgba(245, 158, 11, 0.1);
        color: var(--warning);
    }

    /* Table Enhancements */
    .table-container {
        overflow-x: auto;
        border-radius: 0.75rem;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .custom-table th {
        background: var(--background);
        padding: 0.75rem 1rem;
        font-weight: 600;
        color: var(--text-muted);
        font-size: 0.85rem;
        border-bottom: 2px solid var(--border);
    }

    .custom-table td {
        padding: 0.875rem 1rem;
        font-size: 0.9rem;
        border-bottom: 1px solid var(--border);
        color: var(--text-main);
        vertical-align: middle;
    }

    .custom-table tr:hover td {
        background: rgba(243, 244, 246, 0.3);
    }

    [data-theme="dark"] .custom-table tr:hover td {
        background: rgba(31, 41, 55, 0.3);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem 1.5rem;
        color: var(--text-muted);
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        color: var(--border);
    }

    .empty-state h5 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
        color: var(--text-main);
    }

    /* Modal Backdrop Blur */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.4);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 50;
        transition: opacity 0.2s ease-out;
    }
</style>

@php
    $students = $users->where('role', 'siswa');
    $teachers = $users->where('role', 'guru');
    $teachersAcademic = $teachers->where('jenis_guru', 'akademis');
    $teachersNonAcademic = $teachers->where('jenis_guru', 'non_akademis');
    $principals = $users->where('role', 'kepala_sekolah');
@endphp

<!-- Header -->
<div class="dashboard-header">
    <div class="dashboard-title">
        <h3>Manajemen Pengguna</h3>
        <p>Kelola dan kategorikan data guru serta siswa dengan mudah</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('user-modal').classList.remove('hidden')">
        <i class='bx bx-plus-circle'></i> Tambah Pengguna
    </button>
</div>

<!-- Main Tabs -->
<div class="main-tab-bar">
    <button class="main-tab-btn active" id="tab-btn-guru" onclick="switchMainTab('guru')">
        <i class='bx bx-chalkboard'></i> Data Guru
    </button>
    <button class="main-tab-btn" id="tab-btn-siswa" onclick="switchMainTab('siswa')">
        <i class='bx bx-user-pin'></i> Data Siswa
    </button>
    <button class="main-tab-btn" id="tab-btn-kepala-sekolah" onclick="switchMainTab('kepala-sekolah')">
        <i class='bx bx-briefcase'></i> Data Kepala Sekolah
    </button>
</div>

<!-- GURU SECTION -->
<div id="section-guru" class="tab-section">
    <!-- Stats Row -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon academic">
                <i class='bx bx-book-bookmark'></i>
            </div>
            <div class="stat-info">
                <h4>Guru Akademis</h4>
                <p id="stats-guru-akademis">{{ $teachersAcademic->count() }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon non-academic">
                <i class='bx bx-run'></i>
            </div>
            <div class="stat-info">
                <h4>Guru Non-Akademis</h4>
                <p id="stats-guru-non-akademis">{{ $teachersNonAcademic->count() }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon total-students">
                <i class='bx bx-group'></i>
            </div>
            <div class="stat-info">
                <h4>Total Semua Guru</h4>
                <p id="stats-guru-total">{{ $teachers->count() }}</p>
            </div>
        </div>
    </div>

    <!-- Main Teachers Card -->
    <div class="card">
        <!-- Sub Tabs inside Teachers -->
        <div class="sub-tabs-container">
            <button class="sub-tab-btn active" id="subtab-all" onclick="filterTeachers('all')">
                Semua Guru
            </button>
            <button class="sub-tab-btn" id="subtab-akademis" onclick="filterTeachers('akademis')">
                Guru Akademis
            </button>
            <button class="sub-tab-btn" id="subtab-non-akademis" onclick="filterTeachers('non_akademis')">
                Guru Non-Akademis
            </button>
        </div>

        <!-- Filters -->
        <div class="controls-row">
            <div class="search-wrapper">
                <i class='bx bx-search'></i>
                <input type="text" id="search-guru" oninput="searchTeachers()" class="search-input" placeholder="Cari nama, email, NIP...">
            </div>
        </div>

        <!-- Teachers Table -->
        <div class="table-container">
            <table class="custom-table" id="table-teachers">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>NIP (ID Guru)</th>
                        <th>Email</th>
                        <th>Kategori</th>
                        <th>Spesialisasi & Mapel</th>
                        <th style="width: 100px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teachers as $teacher)
                    <tr class="teacher-row" data-kategori="{{ $teacher->jenis_guru ?? 'non_akademis' }}">
                        <td>
                            <div style="font-weight: 600; color: var(--text-main);">{{ $teacher->name }}</div>
                        </td>
                        <td>
                            <code style="font-size: 0.85rem; color: var(--primary);">{{ $teacher->id_guru ?? '-' }}</code>
                        </td>
                        <td>{{ $teacher->email }}</td>
                        <td>
                            @if(($teacher->jenis_guru ?? 'akademis') === 'akademis')
                                <span class="badge-type academic">
                                    <i class='bx bx-book-bookmark'></i> Akademis
                                </span>
                            @else
                                <span class="badge-type non-academic">
                                    <i class='bx bx-run'></i> Non-Akademis
                                </span>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight: 500; font-size: 0.85rem;">{{ $teacher->jurusan ? $teacher->jurusan->nama_jurusan : 'Guru Umum' }}</div>
                            <div style="color: var(--text-muted); font-size: 0.75rem; margin-top: 0.15rem;">
                                Mapel: {{ $teacher->subject ? $teacher->subject->nama_mapel : '-' }}
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; justify-content: center; gap: 0.5rem;">
                                <button onclick="openEditModal({{ $teacher->id }})" class="btn" style="padding: 0.35rem 0.5rem; color: var(--royal-gold-hover); background: var(--gold-subtle); border: 1px solid var(--gold-border);" title="Edit">
                                    <i class='bx bx-edit'></i>
                                </button>
                                <form action="{{ route('admin.users.destroy', $teacher->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus guru ini?');" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn" style="padding: 0.35rem 0.5rem; color: var(--danger); background: rgba(239, 68, 68, 0.1);" title="Hapus">
                                        <i class='bx bx-trash'></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class='bx bx-ghost'></i>
                                <h5>Data Guru Kosong</h5>
                                <p>Silakan tambah guru baru.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- SISWA SECTION (Grouped by Major & Class) -->
<div id="section-siswa" class="tab-section hidden">
    <!-- Stats Cards for Students -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon total-students">
                <i class='bx bx-group'></i>
            </div>
            <div class="stat-info">
                <h4>Total Siswa</h4>
                <p id="stats-siswa-total">{{ $students->count() }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon academic">
                <i class='bx bx-buildings'></i>
            </div>
            <div class="stat-info">
                <h4>Total Jurusan</h4>
                <p>{{ $jurusans->count() }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon non-academic">
                <i class='bx bx-cabinet'></i>
            </div>
            <div class="stat-info">
                <h4>Total Kelas</h4>
                <p>{{ $kelas->count() }}</p>
            </div>
        </div>
    </div>

    <!-- Category Split View -->
    <div class="split-layout">
        <!-- Sidebar Navigation (Jurusan & Kelas Tree) -->
        <div class="sidebar-menu">
            <div class="sidebar-header">
                <span>Kategori Kelas</span>
                <i class='bx bx-filter-alt' style="color: var(--text-muted);"></i>
            </div>
            
            <div class="sidebar-nav-item active" id="class-filter-all" onclick="filterSiswaByClass('all', 'Semua Siswa', '')">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <i class='bx bx-grid-alt'></i>
                    <span>Semua Siswa</span>
                </div>
                <span class="badge-count">{{ $students->count() }}</span>
            </div>

            <!-- Accordions for each Jurusan -->
            @foreach($jurusans as $jurusan)
                @php
                    $kelasInJurusan = $kelas->where('jurusan_id', $jurusan->id);
                    $studentsInJurusanCount = $students->filter(function($student) use ($jurusan) {
                        return $student->kelas && $student->kelas->jurusan_id == $jurusan->id;
                    })->count();
                @endphp
                <div class="major-accordion">
                    <div class="major-header" onclick="toggleAccordion('major-body-{{ $jurusan->id }}', this)">
                        <div class="major-header-left">
                            <i class='bx bx-chevron-down accordion-arrow'></i>
                            <span title="{{ $jurusan->nama_jurusan }}">{{ $jurusan->kode_jurusan ?? $jurusan->nama_jurusan }}</span>
                        </div>
                        <span class="badge-count" style="background: var(--gold-subtle); color: var(--royal-gold-hover); border: 1px solid var(--gold-border);">{{ $studentsInJurusanCount }}</span>
                    </div>
                    
                    <div class="major-classes" id="major-body-{{ $jurusan->id }}">
                        @foreach($kelasInJurusan as $kls)
                            @php
                                $studentsCount = $students->where('kelas_id', $kls->id)->count();
                            @endphp
                            <div class="class-item" id="class-item-{{ $kls->id }}" data-kelas-id="{{ $kls->id }}" data-kelas-name="{{ $kls->nama_kelas }}" data-jurusan-name="{{ $jurusan->nama_jurusan }}" onclick="filterSiswaByClass(this.dataset.kelasId, this.dataset.kelasName, this.dataset.jurusanName)">
                                <div style="display: flex; align-items: center; gap: 0.4rem;">
                                    <i class='bx bx-right-arrow-alt'></i>
                                    <span>{{ $kls->nama_kelas }}</span>
                                </div>
                                <span class="badge-count">{{ $studentsCount }}</span>
                            </div>
                        @endforeach
                        
                        @if($kelasInJurusan->isEmpty())
                            <div style="font-size: 0.75rem; color: var(--text-muted); padding: 0.5rem; text-align: center;">Tidak ada kelas</div>
                        @endif
                    </div>
                </div>
            @endforeach

            <!-- Students without class fallback -->
            @php
                $studentsNoClass = $students->whereNull('kelas_id');
            @endphp
            @if($studentsNoClass->isNotEmpty())
                <div class="sidebar-nav-item" id="class-filter-none" onclick="filterSiswaByClass('none', 'Siswa Tanpa Kelas', 'Unassigned')">
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <i class='bx bx-help-circle' style="color: var(--danger);"></i>
                        <span style="color: var(--danger);">Tanpa Kelas</span>
                    </div>
                    <span class="badge-count" style="background: rgba(239, 68, 68, 0.15); color: var(--danger);">{{ $studentsNoClass->count() }}</span>
                </div>
            @endif
        </div>

        <!-- Main Students Content Area -->
        <div class="card" style="margin: 0; min-height: 450px;">
            <!-- Heading -->
            <div style="border-bottom: 1px solid var(--border); padding-bottom: 1rem; margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
                <div>
                    <h4 id="active-siswa-title" style="font-size: 1.15rem; font-weight: 700; color: var(--text-main);">Semua Siswa</h4>
                    <p id="active-siswa-subtitle" style="font-size: 0.8rem; color: var(--text-muted);">Menampilkan seluruh daftar siswa di sekolah</p>
                </div>
                <div class="badge-count" id="active-siswa-count" style="font-size: 0.85rem; padding: 0.25rem 0.75rem; background: var(--gold-subtle); color: var(--royal-gold-hover); border: 1px solid var(--gold-border);">
                    Total: {{ $students->count() }} Siswa
                </div>
            </div>

            <!-- Controls (Search) -->
            <div class="controls-row">
                <div class="search-wrapper">
                    <i class='bx bx-search'></i>
                    <input type="text" id="search-siswa" oninput="searchSiswa()" class="search-input" placeholder="Cari nama, email, NIS...">
                </div>
            </div>

            <!-- Students Table -->
            <div class="table-container">
                <table class="custom-table" id="table-siswa">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NIS (ID Siswa)</th>
                            <th>Email</th>
                            <th>Kelas & Jurusan</th>
                            <th style="width: 120px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                        <tr class="siswa-row" data-kelas-id="{{ $student->kelas_id ?? 'none' }}">
                            <td>
                                <a href="{{ route('rapor.siswa', $student->id) }}" style="font-weight: 600; color: var(--text-main); text-decoration: none;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='var(--text-main)'" title="Lihat Rapor / Rekap Nilai Siswa">
                                    {{ $student->name }} <i class='bx bx-link-external' style="font-size: 0.75rem; color: var(--text-muted);"></i>
                                </a>
                            </td>
                            <td>
                                <code style="font-size: 0.85rem; color: var(--primary);">{{ $student->id_siswa ?? '-' }}</code>
                            </td>
                            <td>{{ $student->email }}</td>
                            <td>
                                @if($student->kelas)
                                    <span style="font-weight: 600; color: var(--text-main);">{{ $student->kelas->nama_kelas }}</span>
                                    <div style="color: var(--text-muted); font-size: 0.75rem; margin-top: 0.15rem;">
                                        {{ $student->kelas->jurusan->nama_jurusan ?? '-' }}
                                    </div>
                                @else
                                    <span style="color: var(--danger); font-size: 0.8rem; font-style: italic;">Belum diatur</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; justify-content: center; gap: 0.35rem;">
                                    <a href="{{ route('rapor.siswa', $student->id) }}" class="btn" style="padding: 0.35rem 0.5rem; color: var(--primary-navy); background: var(--navy-subtle); border: 1px solid rgba(10, 30, 57, 0.16);" title="Lihat Rapor / Rekap Siswa">
                                        <i class='bx bx-file-blank'></i>
                                    </a>
                                    @if($student->id_siswa)
                                    <a href="{{ route('admin.users.print_id', $student->id) }}" target="_blank" class="btn" style="padding: 0.35rem 0.5rem; color: var(--success); background: var(--success-subtle); border: 1px solid var(--success-border);" title="Cetak ID Card">
                                        <i class='bx bx-id-card'></i>
                                    </a>
                                    @endif
                                    <button onclick="openEditModal({{ $student->id }})" class="btn" style="padding: 0.35rem 0.5rem; color: var(--royal-gold-hover); background: var(--gold-subtle); border: 1px solid var(--gold-border);" title="Edit">
                                        <i class='bx bx-edit'></i>
                                    </button>
                                    <form action="{{ route('admin.users.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus siswa ini?');" style="margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn" style="padding: 0.35rem 0.5rem; color: var(--danger); background: rgba(239, 68, 68, 0.1);" title="Hapus">
                                            <i class='bx bx-trash'></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class='bx bx-ghost'></i>
                                    <h5>Data Siswa Kosong</h5>
                                    <p>Silakan tambah siswa baru.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                        
                        <!-- Visible fallback when JS filters result in 0 rows -->
                        <tr id="siswa-empty-row" class="hidden">
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class='bx bx-folder-open'></i>
                                    <h5>Tidak Ada Siswa</h5>
                                    <p>Tidak ada data siswa yang cocok dengan filter atau pencarian.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- KEPALA SEKOLAH SECTION -->
<div id="section-kepala-sekolah" class="tab-section hidden">
    <!-- Stats Row -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon total-students" style="background: var(--gold-subtle); color: var(--royal-gold-hover); border: 1px solid var(--gold-border);">
                <i class='bx bx-briefcase'></i>
            </div>
            <div class="stat-info">
                <h4>Total Kepala Sekolah</h4>
                <p id="stats-kepala-sekolah-total">{{ $principals->count() }}</p>
            </div>
        </div>
    </div>

    <!-- Main Principals Card -->
    <div class="card">
        <!-- Filters -->
        <div class="controls-row">
            <div class="search-wrapper">
                <i class='bx bx-search'></i>
                <input type="text" id="search-kepala-sekolah" oninput="searchPrincipals()" class="search-input" placeholder="Cari nama, email...">
            </div>
        </div>

        <!-- Principals Table -->
        <div class="table-container">
            <table class="custom-table" id="table-principals">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email (Username)</th>
                        <th>Role</th>
                        <th style="width: 100px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($principals as $principal)
                    <tr class="principal-row">
                        <td>
                            <div style="font-weight: 600; color: var(--text-main);">{{ $principal->name }}</div>
                        </td>
                        <td>{{ $principal->email }}</td>
                        <td>
                            <span class="badge-type academic" style="background: rgba(16, 185, 129, 0.1); color: var(--secondary);">
                                <i class='bx bx-briefcase'></i> Kepala Sekolah
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; justify-content: center; gap: 0.5rem;">
                                <button onclick="openEditModal({{ $principal->id }})" class="btn" style="padding: 0.35rem 0.5rem; color: var(--royal-gold-hover); background: var(--gold-subtle); border: 1px solid var(--gold-border);" title="Edit">
                                    <i class='bx bx-edit'></i>
                                </button>
                                <form action="{{ route('admin.users.destroy', $principal->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kepala sekolah ini?');" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn" style="padding: 0.35rem 0.5rem; color: var(--danger); background: rgba(239, 68, 68, 0.1);" title="Hapus">
                                        <i class='bx bx-trash'></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <i class='bx bx-ghost'></i>
                                <h5>Data Kepala Sekolah Kosong</h5>
                                <p>Silakan tambah kepala sekolah baru.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal: Tambah Pengguna -->
<div id="user-modal" class="hidden modal-overlay">
    <div class="card" style="width: 100%; max-width: 450px; max-height: 90vh; overflow-y: auto; margin: 1rem; border-radius: 1rem; box-shadow: var(--shadow-lg);">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); padding-bottom: 0.75rem; margin-bottom: 1.25rem;">
            <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-main);">Tambah Pengguna Baru</h3>
            <button type="button" onclick="document.getElementById('user-modal').classList.add('hidden')" style="background: transparent; border: none; font-size: 1.25rem; color: var(--text-muted); cursor: pointer; display: flex; align-items: center;">
                <i class='bx bx-x'></i>
            </button>
        </div>
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-input" placeholder="Masukkan nama lengkap" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Username (Email / NIP / NISN)</label>
                <input type="text" name="email" class="form-input" placeholder="Masukkan Email atau NISN/NIP" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Role</label>
                <select name="role" id="create-role" class="form-input" required onchange="handleCreateRoleChange(this.value)">
                    <option value="siswa">Siswa</option>
                    <option value="guru">Guru</option>
                    <option value="admin">Admin</option>
                    <option value="kepala_sekolah">Kepala Sekolah</option>
                </select>
            </div>
            
            <!-- Dynamic Fields -->
            <div class="form-group" id="id-siswa-group" style="display: block;">
                <label class="form-label">ID Siswa (NIS/NISN)</label>
                <input type="text" name="id_siswa" class="form-input" placeholder="Masukkan NIS siswa" autocomplete="off">
            </div>
            
            <div class="form-group" id="id-guru-group" style="display: none;">
                <label class="form-label">ID Guru (NIP)</label>
                <input type="text" name="id_guru" class="form-input" placeholder="Masukkan NIP guru" autocomplete="off">
            </div>
            
            <div class="form-group" id="id-admin-group" style="display: none;">
                <label class="form-label">ID Admin</label>
                <input type="text" name="id_admin" class="form-input" placeholder="Masukkan ID admin" autocomplete="off">
            </div>

            <!-- New Field: Jenis Guru -->
            <div class="form-group" id="jenis-guru-group" style="display: none;">
                <label class="form-label">Jenis Guru</label>
                <select name="jenis_guru" class="form-input">
                    <option value="akademis">Akademis (Mengajar Mata Pelajaran Umum)</option>
                    <option value="non_akademis">Non-Akademis (Praktik/Seni/Olahraga/Ekskul)</option>
                </select>
            </div>
            
            <div class="form-group" id="kelas-group" style="display: block;">
                <label class="form-label">Kelas (Khusus Siswa)</label>
                <select name="kelas_id" class="form-input">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelas as $kls)
                        <option value="{{ $kls->id }}">{{ $kls->nama_kelas }} ({{ $kls->jurusan->kode_jurusan ?? '' }})</option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group" id="jurusan-group" style="display: none;">
                <label class="form-label">Spesialisasi Jurusan (Khusus Guru)</label>
                <select name="jurusan_id" class="form-input">
                    <option value="">-- Guru Umum (Tidak ada spesialisasi) --</option>
                    @foreach($jurusans as $jur)
                        <option value="{{ $jur->id }}">{{ $jur->nama_jurusan }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group" id="subject-group" style="display: none;">
                <label class="form-label">Mata Pelajaran (Khusus Guru)</label>
                <select name="subject_id" class="form-input">
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    @foreach($subjects as $sub)
                        <option value="{{ $sub->id }}">{{ $sub->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Password</label>
                <div style="position: relative;">
                    <input type="password" name="password" id="create-password" class="form-input" required minlength="6" placeholder="Minimal 6 karakter" style="padding-right: 40px;">
                    <i class='bx bx-hide toggle-password' data-target="create-password" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--text-muted); font-size: 1.25rem;"></i>
                </div>
            </div>
            
            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.75rem; border-top: 1px solid var(--border); padding-top: 1rem;">
                <button type="button" class="btn" onclick="document.getElementById('user-modal').classList.add('hidden')" style="background: var(--background); border: 1px solid var(--border); color: var(--text-main);">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal: satu modal untuk semua pengguna, data diisi dari EDIT_USER_DATA -->
<div id="edit-modal" class="hidden modal-overlay">
    <div class="card" style="width: 100%; max-width: 450px; max-height: 90vh; overflow-y: auto; margin: 1rem; border-radius: 1rem; box-shadow: var(--shadow-lg);">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); padding-bottom: 0.75rem; margin-bottom: 1.25rem;">
            <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-main);">Edit Pengguna</h3>
            <button type="button" onclick="document.getElementById('edit-modal').classList.add('hidden')" style="background: transparent; border: none; font-size: 1.25rem; color: var(--text-muted); cursor: pointer; display: flex; align-items: center;">
                <i class='bx bx-x'></i>
            </button>
        </div>
        <form id="edit-user-form" action="#" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-input" required>
            </div>

            <div class="form-group">
                <label class="form-label">Username (Email / NIP / NISN)</label>
                <input type="text" name="email" class="form-input" required>
            </div>

            <div class="form-group">
                <label class="form-label">Role</label>
                <select name="role" id="edit-role" class="form-input" required onchange="handleEditRoleChange(this.value)">
                    <option value="siswa">Siswa</option>
                    <option value="guru">Guru</option>
                    <option value="admin">Admin</option>
                    <option value="kepala_sekolah">Kepala Sekolah</option>
                </select>
            </div>

            <!-- Dynamic Fields -->
            <div class="form-group" id="id-siswa-group-edit" style="display: none;">
                <label class="form-label">ID Siswa (NIS/NISN)</label>
                <input type="text" name="id_siswa" class="form-input" autocomplete="off">
            </div>

            <div class="form-group" id="id-guru-group-edit" style="display: none;">
                <label class="form-label">ID Guru (NIP)</label>
                <input type="text" name="id_guru" class="form-input" autocomplete="off">
            </div>

            <div class="form-group" id="id-admin-group-edit" style="display: none;">
                <label class="form-label">ID Admin</label>
                <input type="text" name="id_admin" class="form-input" autocomplete="off">
            </div>

            <div class="form-group" id="jenis-guru-group-edit" style="display: none;">
                <label class="form-label">Jenis Guru</label>
                <select name="jenis_guru" id="edit-jenis-guru" class="form-input">
                    <option value="akademis">Akademis (Mengajar Mata Pelajaran Umum)</option>
                    <option value="non_akademis">Non-Akademis (Praktik/Seni/Olahraga/Ekskul)</option>
                </select>
            </div>

            <div class="form-group" id="kelas-group-edit" style="display: none;">
                <label class="form-label">Kelas (Khusus Siswa)</label>
                <select name="kelas_id" id="edit-kelas" class="form-input">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelas as $kls)
                        <option value="{{ $kls->id }}">{{ $kls->nama_kelas }} ({{ $kls->jurusan->kode_jurusan ?? '' }})</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" id="jurusan-group-edit" style="display: none;">
                <label class="form-label">Spesialisasi Jurusan (Khusus Guru)</label>
                <select name="jurusan_id" id="edit-jurusan" class="form-input">
                    <option value="">-- Guru Umum (Tidak ada spesialisasi) --</option>
                    @foreach($jurusans as $jur)
                        <option value="{{ $jur->id }}">{{ $jur->nama_jurusan }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" id="subject-group-edit" style="display: none;">
                <label class="form-label">Mata Pelajaran (Khusus Guru)</label>
                <select name="subject_id" id="edit-subject" class="form-input">
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    @foreach($subjects as $sub)
                        <option value="{{ $sub->id }}">{{ $sub->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Password (Opsional)</label>
                <div style="position: relative;">
                    <input type="password" name="password" id="edit-password" class="form-input" minlength="6" placeholder="Kosongkan jika tidak ingin mengubah" style="padding-right: 40px;">
                    <i class='bx bx-hide toggle-password' data-target="edit-password" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--text-muted); font-size: 1.25rem;"></i>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.75rem; border-top: 1px solid var(--border); padding-top: 1rem;">
                <button type="button" class="btn" onclick="document.getElementById('edit-modal').classList.add('hidden')" style="background: var(--background); border: 1px solid var(--border); color: var(--text-main);">Batal</button>
                <button type="submit" class="btn btn-primary">Update Pengguna</button>
            </div>
        </form>
    </div>
</div>

<script>
    const EDIT_USER_DATA = {!! json_encode($users->mapWithKeys(fn ($u) => [$u->id => ['name' => $u->name, 'email' => $u->email, 'role' => $u->role, 'id_siswa' => $u->id_siswa, 'id_guru' => $u->id_guru, 'id_admin' => $u->id_admin, 'jenis_guru' => $u->jenis_guru, 'kelas_id' => $u->kelas_id, 'jurusan_id' => $u->jurusan_id, 'subject_id' => $u->subject_id]]), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!};
    const EDIT_USER_URL = '{{ route('admin.users.update', '__ID__') }}';

    function openEditModal(userId) {
        const d = EDIT_USER_DATA[userId];
        if (!d) return;

        document.getElementById('edit-user-form').action = EDIT_USER_URL.replace('__ID__', userId);
        document.querySelector('#edit-user-form [name=name]').value = d.name ?? '';
        document.querySelector('#edit-user-form [name=email]').value = d.email ?? '';
        document.getElementById('edit-role').value = d.role ?? '';
        document.querySelector('#edit-user-form [name=id_siswa]').value = d.id_siswa ?? '';
        document.querySelector('#edit-user-form [name=id_guru]').value = d.id_guru ?? '';
        document.querySelector('#edit-user-form [name=id_admin]').value = d.id_admin ?? '';
        document.getElementById('edit-jenis-guru').value = d.jenis_guru ?? 'akademis';
        document.getElementById('edit-kelas').value = d.kelas_id ?? '';
        document.getElementById('edit-jurusan').value = d.jurusan_id ?? '';
        document.getElementById('edit-subject').value = d.subject_id ?? '';
        handleEditRoleChange(d.role ?? '');
        document.getElementById('edit-modal').classList.remove('hidden');
    }
</script>

<script>
    // Global Filter state for Siswa
    let currentSiswaClassFilter = 'all';

    // 1. Switch between Guru, Siswa and Kepala Sekolah section tabs
    function switchMainTab(tab) {
        document.querySelectorAll('.main-tab-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.tab-section').forEach(sec => sec.classList.add('hidden'));

        if (tab === 'guru') {
            document.getElementById('tab-btn-guru').classList.add('active');
            document.getElementById('section-guru').classList.remove('hidden');
        } else if (tab === 'siswa') {
            document.getElementById('tab-btn-siswa').classList.add('active');
            document.getElementById('section-siswa').classList.remove('hidden');
        } else if (tab === 'kepala-sekolah') {
            document.getElementById('tab-btn-kepala-sekolah').classList.add('active');
            document.getElementById('section-kepala-sekolah').classList.remove('hidden');
        }
    }

    // searchPrincipals local filter
    function searchPrincipals() {
        const query = document.getElementById('search-kepala-sekolah').value.toLowerCase();
        const rows = document.querySelectorAll('.principal-row');
        rows.forEach(row => {
            const textContent = row.textContent.toLowerCase();
            if (textContent.includes(query)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // 2. Filter Teachers based on Academic vs Non-Academic
    function filterTeachers(category) {
        document.querySelectorAll('.sub-tab-btn').forEach(btn => btn.classList.remove('active'));
        
        if (category === 'all') {
            document.getElementById('subtab-all').classList.add('active');
        } else if (category === 'akademis') {
            document.getElementById('subtab-akademis').classList.add('active');
        } else {
            document.getElementById('subtab-non-akademis').classList.add('active');
        }

        const rows = document.querySelectorAll('.teacher-row');
        rows.forEach(row => {
            const rowCat = row.getAttribute('data-kategori');
            if (category === 'all' || rowCat === category) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
        
        // Clear search input on tab change to prevent confusing results
        document.getElementById('search-guru').value = '';
    }

    // 3. Search Teachers local filter
    function searchTeachers() {
        const query = document.getElementById('search-guru').value.toLowerCase();
        const activeSubtab = document.querySelector('.sub-tab-btn.active').id;
        let category = 'all';
        if (activeSubtab === 'subtab-akademis') category = 'akademis';
        if (activeSubtab === 'subtab-non-akademis') category = 'non_akademis';

        const rows = document.querySelectorAll('.teacher-row');
        rows.forEach(row => {
            const rowCat = row.getAttribute('data-kategori');
            const textContent = row.textContent.toLowerCase();
            const matchesCategory = (category === 'all' || rowCat === category);
            const matchesSearch = textContent.includes(query);

            if (matchesCategory && matchesSearch) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // 4. Toggle Accordions inside Sidebar
    function toggleAccordion(targetId, headerElement) {
        const body = document.getElementById(targetId);
        const arrow = headerElement.querySelector('.accordion-arrow');
        
        if (body.style.display === 'none') {
            body.style.display = 'block';
            arrow.style.transform = 'rotate(0deg)';
        } else {
            body.style.display = 'none';
            arrow.style.transform = 'rotate(-90deg)';
        }
    }

    // 5. Filter Siswa by Class (Left Sidebar trigger)
    function filterSiswaByClass(classId, className, majorName) {
        currentSiswaClassFilter = classId.toString();

        // Update active class styles in sidebar
        document.querySelectorAll('.sidebar-nav-item').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.class-item').forEach(el => el.classList.remove('active'));

        if (classId === 'all') {
            document.getElementById('class-filter-all').classList.add('active');
            document.getElementById('active-siswa-title').innerText = 'Semua Siswa';
            document.getElementById('active-siswa-subtitle').innerText = 'Menampilkan seluruh daftar siswa di sekolah';
        } else if (classId === 'none') {
            document.getElementById('class-filter-none').classList.add('active');
            document.getElementById('active-siswa-title').innerText = 'Siswa Tanpa Kelas';
            document.getElementById('active-siswa-subtitle').innerText = 'Menampilkan siswa yang belum memiliki alokasi kelas';
        } else {
            const activeItem = document.getElementById('class-item-' + classId);
            if (activeItem) activeItem.classList.add('active');
            document.getElementById('active-siswa-title').innerText = 'Kelas ' + className;
            document.getElementById('active-siswa-subtitle').innerText = 'Jurusan: ' + majorName;
        }

        // Apply row filtering
        const rows = document.querySelectorAll('.siswa-row');
        let visibleCount = 0;

        rows.forEach(row => {
            const rowClassId = row.getAttribute('data-kelas-id');
            if (classId === 'all' || rowClassId === currentSiswaClassFilter) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Update visible total count badge
        document.getElementById('active-siswa-count').innerText = 'Total: ' + visibleCount + ' Siswa';
        
        // Show/hide empty state row
        const emptyRow = document.getElementById('siswa-empty-row');
        if (visibleCount === 0) {
            emptyRow.classList.remove('hidden');
        } else {
            emptyRow.classList.add('hidden');
        }

        // Clear search input on filter change
        document.getElementById('search-siswa').value = '';
    }

    // 6. Search Siswa local filter
    function searchSiswa() {
        const query = document.getElementById('search-siswa').value.toLowerCase();
        const rows = document.querySelectorAll('.siswa-row');
        let visibleCount = 0;

        rows.forEach(row => {
            const rowClassId = row.getAttribute('data-kelas-id');
            const textContent = row.textContent.toLowerCase();
            const matchesClass = (currentSiswaClassFilter === 'all' || rowClassId === currentSiswaClassFilter);
            const matchesSearch = textContent.includes(query);

            if (matchesClass && matchesSearch) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        document.getElementById('active-siswa-count').innerText = 'Total: ' + visibleCount + ' Siswa';
        
        const emptyRow = document.getElementById('siswa-empty-row');
        if (visibleCount === 0) {
            emptyRow.classList.remove('hidden');
        } else {
            emptyRow.classList.add('hidden');
        }
    }

    // 7. Handle Create User Role Change Form fields toggle
    function handleCreateRoleChange(role) {
        document.getElementById('kelas-group').style.display = role === 'siswa' ? 'block' : 'none';
        document.getElementById('jurusan-group').style.display = role === 'guru' ? 'block' : 'none';
        document.getElementById('subject-group').style.display = role === 'guru' ? 'block' : 'none';
        document.getElementById('id-siswa-group').style.display = role === 'siswa' ? 'block' : 'none';
        document.getElementById('id-guru-group').style.display = role === 'guru' ? 'block' : 'none';
        document.getElementById('id-admin-group').style.display = role === 'admin' ? 'block' : 'none';
        document.getElementById('jenis-guru-group').style.display = role === 'guru' ? 'block' : 'none';
    }

    // 8. Handle Edit User Role Change Form fields toggle
    function handleEditRoleChange(role, userId = '') {
        const s = userId ? '-' + userId : '';
        document.getElementById('kelas-group-edit' + s).style.display = role === 'siswa' ? 'block' : 'none';
        document.getElementById('jurusan-group-edit' + s).style.display = role === 'guru' ? 'block' : 'none';
        document.getElementById('subject-group-edit' + s).style.display = role === 'guru' ? 'block' : 'none';
        document.getElementById('id-siswa-group-edit' + s).style.display = role === 'siswa' ? 'block' : 'none';
        document.getElementById('id-guru-group-edit' + s).style.display = role === 'guru' ? 'block' : 'none';
        document.getElementById('id-admin-group-edit' + s).style.display = role === 'admin' ? 'block' : 'none';
        document.getElementById('jenis-guru-group-edit' + s).style.display = role === 'guru' ? 'block' : 'none';
    }

    // Initialize toggle password behavior
    document.querySelectorAll('.toggle-password').forEach(function(icon) {
        icon.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (input.type === 'password') {
                input.type = 'text';
                this.classList.remove('bx-hide');
                this.classList.add('bx-show');
            } else {
                input.type = 'password';
                this.classList.remove('bx-show');
                this.classList.add('bx-hide');
            }
        });
    });

    // Make sure accordions open properly on page load
    document.addEventListener('DOMContentLoaded', () => {
        // Toggle all accordions to be open by default for scanning classes easily
        document.querySelectorAll('.major-accordion .major-classes').forEach(body => {
            body.style.display = 'block';
        });
    });
</script>
@endsection