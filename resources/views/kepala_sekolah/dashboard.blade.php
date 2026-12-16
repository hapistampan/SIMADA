@extends('layouts.app')
@section('title', 'Dashboard Kepala Sekolah')

@section('content')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 0.875rem;
        padding: 1.4rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 1.25rem;
        box-shadow: var(--shadow-sm);
        transition: transform var(--transition-normal), box-shadow var(--transition-normal), border-color var(--transition-fast);
        color: inherit;
    }
    
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        border-color: var(--royal-gold);
    }
    
    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.65rem;
        flex-shrink: 0;
    }
    
    .stat-details h3 {
        font-size: 1.65rem;
        font-weight: 800;
        color: var(--text-main);
        line-height: 1.2;
        font-variant-numeric: tabular-nums;
    }
    
    .stat-details p {
        color: var(--text-muted);
        font-size: 0.85rem;
        font-weight: 600;
    }

    .dashboard-split {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    @media (max-width: 992px) {
        .dashboard-split {
            grid-template-columns: 1fr;
        }
    }

    .breakdown-item {
        margin-bottom: 1.1rem;
    }

    .breakdown-header {
        display: flex;
        justify-content: space-between;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0.4rem;
    }

    .progress-bar {
        height: 8px;
        background: var(--border);
        border-radius: 4px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        border-radius: 4px;
        transition: width var(--transition-normal);
    }

    /* Trend Chart Bars */
    .trend-bars-container {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 0.75rem;
        height: 140px;
        padding-top: 1.5rem;
        border-bottom: 1px solid var(--border);
        margin-bottom: 0.75rem;
    }

    .trend-col {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        height: 100%;
        justify-content: flex-end;
    }

    .trend-bar {
        width: 100%;
        max-width: 32px;
        background: linear-gradient(180deg, var(--royal-gold) 0%, var(--primary-navy) 100%);
        border-radius: 6px 6px 0 0;
        transition: height 0.4s ease, filter 0.2s;
        position: relative;
    }

    .trend-bar:hover {
        filter: brightness(1.12);
    }

    .trend-value {
        font-size: 0.725rem;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 0.25rem;
    }

    .trend-label {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-top: 0.5rem;
    }

    .badge-prestasi {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.25rem 0.6rem;
        border-radius: 99px;
        font-size: 0.75rem;
        font-weight: 600;
    }
</style>

<!-- Welcome Banner (Institutional Navy & Royal Gold) -->
<div class="welcome-banner mb-6">
    <div class="banner-content">
        <h2>Selamat Datang, <span>{{ auth()->user()->name }}</span></h2>
        <p style="max-width: 650px;">Portal Utama Kepala Sekolah. Pantau data kehadiran harian, prestasi siswa, serta perkembangan nilai akademik seluruh siswa SMK Darul Amal.</p>
    </div>
    <div class="banner-icon">
        <i class='bx bxs-institution'></i>
    </div>
</div>

<!-- AI Assistant Quick Launch Card for Kepala Sekolah -->
<div class="card ai-launch-card mb-6">
    <div class="flex justify-between items-center flex-wrap gap-4">
        <div class="flex items-center gap-4">
            <div class="ai-launch-icon">
                <i class='bx bx-bot'></i>
            </div>
            <div>
                <h4 style="margin: 0; font-size: 1.05rem; font-weight: 700; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem;">
                    Asisten AI Eksekutif <span class="ai-badge-chip">GEMINI 3.5 FLASH</span>
                </h4>
                <p style="margin: 0.25rem 0 0 0; font-size: 0.85rem; color: var(--text-muted);">
                    Dapatkan analisis eksekutif kehadiran harian sekolah, rangkuman ranking SMART siswa, atau statistik prestasi.
                </p>
            </div>
        </div>
        <div class="flex gap-2 flex-wrap">
            <button type="button" onclick="toggleAiChat('Bandingkan performa jurusan AKL vs TMI')" class="btn btn-secondary">
                <i class='bx bx-bar-chart-alt-2'></i> AKL vs TMI
            </button>
            <button type="button" onclick="toggleAiChat('Tampilkan 5 siswa peringkat teratas dari perhitungan SMART beserta skornya')" class="btn btn-secondary">
                <i class='bx bx-trophy'></i> Top 5 SMART
            </button>
            <button type="button" onclick="toggleAiChat()" class="btn btn-gold">
                <i class='bx bx-message-square-dots'></i> Buka Chat AI
            </button>
        </div>
    </div>
</div>

@include('components.ai_early_warning')

<!-- 4 Key Metric Cards -->
<div class="stats-grid mb-6">
    <div class="stat-card">
        <div class="stat-icon" style="background: var(--navy-subtle); color: var(--primary-navy); border: 1px solid rgba(10, 30, 57, 0.16);">
            <i class='bx bx-group'></i>
        </div>
        <div class="stat-details">
            <h3>{{ $totalSiswa }}</h3>
            <p>Total Siswa Aktif</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: var(--success-subtle); color: var(--success); border: 1px solid var(--success-border);">
            <i class='bx bx-chalkboard'></i>
        </div>
        <div class="stat-details">
            <h3>{{ $totalGuru }}</h3>
            <p>Total Dewan Guru</p>
        </div>
    </div>

    <a href="{{ route('kepala_sekolah.attendance') }}" class="stat-card" style="text-decoration: none;">
        <div class="stat-icon" style="background: var(--gold-subtle); color: var(--royal-gold-hover); border: 1px solid var(--gold-border);">
            <i class='bx bx-bar-chart-alt-2'></i>
        </div>
        <div class="stat-details">
            <h3>{{ $persentaseKehadiran }}%</h3>
            <p>{{ $isShowingToday ? 'Kehadiran Hari Ini' : 'Kehadiran Terakhir' }}</p>
            <span style="font-size: 0.75rem; color: var(--text-muted); display: block; margin-top: 0.2rem;">
                {{ $displayDate }}
            </span>
        </div>
    </a>

    <a href="{{ route('kepala_sekolah.prestasi') }}" class="stat-card" style="text-decoration: none;">
        <div class="stat-icon" style="background: var(--warning-subtle); color: var(--warning); border: 1px solid var(--warning-border);">
            <i class='bx bx-certification'></i>
        </div>
        <div class="stat-details">
            <h3>{{ $totalPrestasi }}</h3>
            <p>Prestasi Non-Akademik</p>
            <span style="font-size: 0.75rem; color: var(--text-muted); display: block; margin-top: 0.2rem;">
                +{{ $totalPrestasiAkademik }} Akademik (Total: {{ $totalPrestasiAll }})
            </span>
        </div>
    </a>
</div>

<!-- Split: Absensi & Ranking SMART -->
<div class="dashboard-split">
    <!-- Panel Kehadiran -->
    <div class="card">
        <h4 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1.25rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; color: var(--text-main);">
            <span style="display: flex; align-items: center; gap: 0.5rem;">
                <i class='bx bx-calendar-check' style="color: var(--primary); font-size: 1.5rem;"></i> Detail Absensi {{ $isShowingToday ? 'Hari Ini' : 'Terakhir' }}
            </span>
            <span style="font-size: 0.8rem; font-weight: 500; color: var(--text-muted); background: rgba(0,0,0,0.04); padding: 0.25rem 0.65rem; border-radius: 99px;">
                {{ $displayDate }}
            </span>
        </h4>
        
        @php
            $totalToday = $hadir + $terlambat + $izin + $sakit + $alfa;
            $pctHadir = $totalToday > 0 ? round(($hadir / $totalToday) * 100, 1) : 0;
            $pctTerlambat = $totalToday > 0 ? round(($terlambat / $totalToday) * 100, 1) : 0;
            $pctIzin = $totalToday > 0 ? round(($izin / $totalToday) * 100, 1) : 0;
            $pctSakit = $totalToday > 0 ? round(($sakit / $totalToday) * 100, 1) : 0;
            $pctAlfa = $totalToday > 0 ? round(($alfa / $totalToday) * 100, 1) : 0;
        @endphp

        <div class="breakdown-item">
            <div class="breakdown-header">
                <span style="color: var(--secondary);">Hadir Tepat Waktu</span>
                <span>{{ $hadir }} siswa ({{ $pctHadir }}%)</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ $pctHadir }}%; background-color: var(--secondary);"></div>
            </div>
        </div>

        <div class="breakdown-item">
            <div class="breakdown-header">
                <span style="color: var(--warning);">Terlambat</span>
                <span>{{ $terlambat }} siswa ({{ $pctTerlambat }}%)</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ $pctTerlambat }}%; background-color: var(--warning);"></div>
            </div>
        </div>

        <div class="breakdown-item">
            <div class="breakdown-header">
                <span style="color: var(--primary-navy);">Izin</span>
                <span>{{ $izin }} siswa ({{ $pctIzin }}%)</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ $pctIzin }}%; background-color: var(--primary-navy);"></div>
            </div>
        </div>

        <div class="breakdown-item">
            <div class="breakdown-header">
                <span style="color: var(--royal-gold-hover);">Sakit</span>
                <span>{{ $sakit }} siswa ({{ $pctSakit }}%)</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ $pctSakit }}%; background-color: var(--royal-gold);"></div>
            </div>
        </div>

        <div class="breakdown-item">
            <div class="breakdown-header">
                <span style="color: var(--danger);">Alfa / Tanpa Keterangan</span>
                <span>{{ $alfa }} siswa ({{ $pctAlfa }}%)</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ $pctAlfa }}%; background-color: var(--danger);"></div>
            </div>
        </div>

        <!-- 7-Day Trend Mini Chart -->
        @if(!empty($attendanceChart))
            <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--border);">
                <span style="font-size: 0.825rem; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 0.5rem;">
                    Tren Siswa Hadir (7 Hari Terakhir)
                </span>
                @php
                    $maxAttendance = max(array_column($attendanceChart, 'count')) ?: 1;
                @endphp
                <div class="trend-bars-container">
                    @foreach($attendanceChart as $bar)
                        @php
                            $heightPct = $maxAttendance > 0 ? round(($bar['count'] / $maxAttendance) * 100) : 0;
                            $barHeight = max(6, $heightPct);
                        @endphp
                        <div class="trend-col">
                            <span class="trend-value">{{ $bar['count'] }}</span>
                            <div class="trend-bar" style="height: {{ $barHeight }}%;" title="{{ $bar['label'] }}: {{ $bar['count'] }} hadir"></div>
                            <span class="trend-label">{{ $bar['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div style="margin-top: 1.25rem; text-align: center;">
            <a href="{{ route('kepala_sekolah.attendance') }}" class="btn btn-primary" style="font-size: 0.85rem; padding: 0.55rem 1.25rem; display: inline-flex; align-items: center; gap: 0.4rem;">
                <i class='bx bx-calendar'></i> Lihat Laporan Kehadiran Lengkap
            </a>
        </div>
    </div>

    <!-- Panel Ranking SMART -->
    <div class="card">
        <h4 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem; color: var(--text-main);">
            <i class='bx bx-award' style="color: var(--warning); font-size: 1.5rem;"></i> Top 5 Siswa Terbaik (SMART Method)
        </h4>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border); color: var(--text-muted); font-size: 0.85rem;">
                        <th style="padding: 0.5rem 0.75rem; font-weight: 600;">Rank</th>
                        <th style="padding: 0.5rem 0.75rem; font-weight: 600;">Nama Siswa</th>
                        <th style="padding: 0.5rem 0.75rem; font-weight: 600;">Kelas</th>
                        <th style="padding: 0.5rem 0.75rem; font-weight: 600; text-align: right;">Skor Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topStudents as $rankObj)
                    <tr style="border-bottom: 1px solid var(--border); font-size: 0.9rem;">
                        <td style="padding: 0.75rem 0.75rem;">
                            @if($rankObj->rank == 1)
                                <span style="background: rgba(245, 158, 11, 0.15); color: var(--warning); padding: 0.2rem 0.5rem; border-radius: 99px; font-weight: 800; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 0.2rem;">
                                    <i class='bx bxs-medal'></i> 1
                                </span>
                            @elseif($rankObj->rank == 2)
                                <span style="background: rgba(107, 114, 128, 0.15); color: var(--text-muted); padding: 0.2rem 0.5rem; border-radius: 99px; font-weight: 800; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 0.2rem;">
                                    <i class='bx bxs-medal'></i> 2
                                </span>
                            @elseif($rankObj->rank == 3)
                                <span style="background: rgba(180, 83, 9, 0.15); color: #b45309; padding: 0.2rem 0.5rem; border-radius: 99px; font-weight: 800; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 0.2rem;">
                                    <i class='bx bxs-medal'></i> 3
                                </span>
                            @else
                                <span style="font-weight: 700; color: var(--text-muted); padding-left: 0.5rem;">{{ $rankObj->rank }}</span>
                            @endif
                        </td>
                        <td style="padding: 0.75rem 0.75rem; font-weight: 600; color: var(--text-main);">
                            <a href="{{ route('rapor.siswa', $rankObj->user_id) }}" style="color: inherit; text-decoration: none;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='inherit'">
                                {{ $rankObj->user->name }}
                            </a>
                        </td>
                        <td style="padding: 0.75rem 0.75rem; color: var(--text-muted); font-size: 0.85rem;">
                            {{ $rankObj->user->kelas ? $rankObj->user->kelas->nama_kelas : '-' }}
                        </td>
                        <td style="padding: 0.75rem 0.75rem; text-align: right; font-weight: 700; color: var(--primary);">
                            {{ $rankObj->final_score }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 2rem 0; color: var(--text-muted);">
                            Belum ada hasil ranking terhitung.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 1.5rem; text-align: center;">
            <a href="{{ route('kepala_sekolah.grades') }}" class="btn btn-primary" style="font-size: 0.85rem; padding: 0.55rem 1.25rem; display: inline-flex; align-items: center; gap: 0.4rem;">
                <i class='bx bx-bar-chart'></i> Lihat Seluruh Laporan Nilai
            </a>
        </div>
    </div>
</div>

<!-- Section: Prestasi Siswa Terbaru -->
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.75rem;">
        <h4 style="font-size: 1.15rem; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 0.5rem; color: var(--text-main);">
            <i class='bx bx-trophy' style="color: #b45309; font-size: 1.5rem;"></i> Prestasi & Sertifikat Siswa Terbaru
        </h4>
        <a href="{{ route('kepala_sekolah.prestasi') }}" class="btn" style="background: rgba(180, 83, 9, 0.1); color: #b45309; border: 1px solid rgba(180, 83, 9, 0.2); font-size: 0.85rem; font-weight: 600; padding: 0.45rem 1rem; border-radius: 0.5rem; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem;">
            Lihat Semua Prestasi ({{ $totalPrestasiAll }}) <i class='bx bx-chevron-right'></i>
        </a>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border); color: var(--text-muted); font-size: 0.85rem;">
                    <th style="padding: 0.75rem 1rem; font-weight: 600;">Siswa</th>
                    <th style="padding: 0.75rem 1rem; font-weight: 600;">Prestasi / Kejuaraan</th>
                    <th style="padding: 0.75rem 1rem; font-weight: 600;">Kategori</th>
                    <th style="padding: 0.75rem 1rem; font-weight: 600;">Tingkat</th>
                    <th style="padding: 0.75rem 1rem; font-weight: 600;">Peringkat</th>
                    <th style="padding: 0.75rem 1rem; font-weight: 600; text-align: center;">Poin</th>
                    <th style="padding: 0.75rem 1rem; font-weight: 600; text-align: right;">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentPrestasi as $prestasi)
                    @php
                        $tLower = strtolower($prestasi->tingkat_prestasi ?? '');
                        if (str_contains($tLower, 'nasional') || str_contains($tLower, 'internasional')) {
                            $tStyle = 'background: var(--gold-subtle); color: var(--royal-gold-hover); border: 1px solid var(--gold-border);';
                        } elseif (str_contains($tLower, 'provinsi') || str_contains($tLower, 'kota')) {
                            $tStyle = 'background: var(--navy-subtle); color: var(--primary-navy); border: 1px solid rgba(10, 30, 57, 0.2);';
                        } else {
                            $tStyle = 'background: var(--success-subtle); color: var(--success); border: 1px solid var(--success-border);';
                        }

                        $pLower = strtolower($prestasi->peringkat ?? '');
                        if (str_contains($pLower, 'juara 1') || str_contains($pLower, 'emas')) {
                            $pStyle = 'background: rgba(234, 179, 8, 0.15); color: #a16207;';
                        } elseif (str_contains($pLower, 'juara 2') || str_contains($pLower, 'perak')) {
                            $pStyle = 'background: rgba(148, 163, 184, 0.2); color: #475569;';
                        } elseif (str_contains($pLower, 'juara 3') || str_contains($pLower, 'perunggu')) {
                            $pStyle = 'background: rgba(217, 119, 6, 0.15); color: #9a3412;';
                        } else {
                            $pStyle = 'background: rgba(100, 116, 139, 0.1); color: #64748b;';
                        }
                    @endphp
                    <tr style="border-bottom: 1px solid var(--border); font-size: 0.875rem;">
                        <td style="padding: 0.75rem 1rem;">
                            <div style="font-weight: 600; color: var(--text-main);">
                                <a href="{{ route('rapor.siswa', $prestasi->siswa_id) }}" style="color: inherit; text-decoration: none;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='inherit'">
                                    {{ $prestasi->siswa?->name ?? 'Siswa #'.$prestasi->siswa_id }}
                                </a>
                            </div>
                            <span style="font-size: 0.775rem; color: var(--text-muted);">
                                {{ $prestasi->siswa?->kelas?->nama_kelas ?? '-' }}
                            </span>
                        </td>
                        <td style="padding: 0.75rem 1rem;">
                            <div style="font-weight: 600; color: var(--text-main);">
                                {{ $prestasi->title ?? $prestasi->description }}
                            </div>
                            <span style="font-size: 0.75rem; color: var(--text-muted); font-family: monospace;">
                                {{ $prestasi->certificate_code }}
                            </span>
                        </td>
                        <td style="padding: 0.75rem 1rem;">
                            @if($prestasi->type === 'non-akademik')
                                <span class="badge badge-success">Non-Akademik</span>
                            @else
                                <span class="badge badge-navy">Akademik</span>
                            @endif
                        </td>
                        <td style="padding: 0.75rem 1rem;">
                            <span class="badge-prestasi" style="{{ $tStyle }}">
                                {{ $prestasi->tingkat_prestasi ?? 'Sekolah' }}
                            </span>
                        </td>
                        <td style="padding: 0.75rem 1rem;">
                            <span class="badge-prestasi" style="{{ $pStyle }}">
                                {{ $prestasi->peringkat ?? '-' }}
                            </span>
                        </td>
                        <td style="padding: 0.75rem 1rem; text-align: center; font-weight: 700; color: #d97706;">
                            {{ $prestasi->point ?? $prestasi->calculated_score }}
                        </td>
                        <td style="padding: 0.75rem 1rem; text-align: right; color: var(--text-muted); font-size: 0.825rem;">
                            {{ \Carbon\Carbon::parse($prestasi->issued_at)->translatedFormat('d M Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 2rem 0; color: var(--text-muted);">
                            Belum ada catatan prestasi siswa.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
