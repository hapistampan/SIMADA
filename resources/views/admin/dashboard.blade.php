@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<!-- Welcome Banner (Solid Institutional Navy & Royal Gold) -->
<div class="welcome-banner mb-6">
    <div class="banner-content">
        <h2>Selamat Datang, <span>{{ auth()->user()->name }}</span> 👋</h2>
        <p style="max-width: 620px;">
            Panel Administrator SMK Darul Amal. Pantau data akademik, kriteria SPK SMART, dan kelola operasional sekolah melalui satu ekosistem terpadu.
        </p>
    </div>
    <div class="banner-icon">
        <i class='bx bx-building-house'></i>
    </div>
</div>

<!-- AI Assistant Quick Launch Card (Institutional Navy & Gold) -->
<div class="card ai-launch-card mb-6">
    <div class="flex justify-between items-center flex-wrap gap-4">
        <div class="flex items-center gap-4">
            <div class="ai-launch-icon">
                <i class='bx bx-bot'></i>
            </div>
            <div>
                <h4 style="margin: 0; font-size: 1.05rem; font-weight: 700; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem;">
                    Asisten AI Akademik <span class="ai-badge-chip">GEMINI 3.5 FLASH</span>
                </h4>
                <p style="margin: 0.25rem 0 0 0; font-size: 0.85rem; color: var(--text-muted);">
                    Konsultasikan analisis data sekolah, kriteria SPK SMART, atau cari data siswa &amp; peringkat secara instan.
                </p>
            </div>
        </div>
        <div class="flex gap-2 flex-wrap">
            <button type="button" onclick="toggleAiChat('Bandingkan performa jurusan AKL vs TMI')" class="btn btn-secondary">
                <i class='bx bx-pie-chart-alt-2'></i> AKL vs TMI
            </button>
            <button type="button" onclick="toggleAiChat('5 siswa dengan catatan alpa terbanyak')" class="btn btn-secondary">
                <i class='bx bx-error-alt'></i> Siswa Alpa Tinggi
            </button>
            <button type="button" onclick="toggleAiChat()" class="btn btn-gold">
                <i class='bx bx-message-square-dots'></i> Buka Chat AI
            </button>
        </div>
    </div>
</div>

@include('components.ai_early_warning')

<!-- Stats Grid -->
<div class="stats-grid mb-8">
    <!-- Stat 1 -->
    <div class="metric-card">
        <div class="metric-icon" style="background: var(--navy-subtle); color: var(--primary-navy); border: 1px solid rgba(10, 30, 57, 0.16);">
            <i class='bx bxs-group'></i>
        </div>
        <div class="metric-info">
            <p class="metric-label">Total Siswa</p>
            <h3 class="metric-value">{{ $stats['total_siswa'] }}</h3>
        </div>
    </div>
    
    <!-- Stat 2 -->
    <div class="metric-card">
        <div class="metric-icon" style="background: var(--gold-subtle); color: var(--royal-gold-hover); border: 1px solid var(--gold-border);">
            <i class='bx bxs-bar-chart-alt-2'></i>
        </div>
        <div class="metric-info">
            <p class="metric-label">Kriteria Penilaian</p>
            <h3 class="metric-value">{{ $stats['total_kriteria'] }}</h3>
        </div>
    </div>

    <!-- Stat 3 -->
    <div class="metric-card">
        <div class="metric-icon" style="background: var(--success-subtle); color: var(--success); border: 1px solid var(--success-border);">
            <i class='bx bxs-school'></i>
        </div>
        <div class="metric-info">
            <p class="metric-label">Status Sistem</p>
            <h3 class="metric-value" style="font-size: 1.25rem; color: var(--success);">Aktif (2026/2027)</h3>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<h3 class="section-title"><i class='bx bx-bolt-circle'></i> Aksi Cepat</h3>
<div class="quick-actions">
    <a href="{{ route('admin.users') }}" class="action-card">
        <div class="action-icon"><i class='bx bx-user-plus'></i></div>
        <div class="action-text">Kelola Pengguna</div>
    </a>
    <a href="{{ route('admin.kelas') }}" class="action-card">
        <div class="action-icon"><i class='bx bx-building-house'></i></div>
        <div class="action-text">Data Kelas</div>
    </a>
    <a href="{{ route('admin.schedules') }}" class="action-card">
        <div class="action-icon"><i class='bx bx-time-five'></i></div>
        <div class="action-text">Atur Jadwal</div>
    </a>
    <a href="{{ route('admin.smart') }}" class="action-card">
        <div class="action-icon"><i class='bx bx-calculator'></i></div>
        <div class="action-text">Perhitungan SMART</div>
    </a>
</div>
@endsection
