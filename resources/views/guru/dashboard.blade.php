@extends('layouts.app')
@section('title', 'Dashboard Guru')

@section('content')
<!-- Welcome Banner (Institutional Navy & Royal Gold) -->
<div class="guru-banner welcome-banner mb-6">
    <div class="banner-content">
        <h2>Selamat Datang, <span>{{ auth()->user()->name }}</span> 👋</h2>
        <p style="margin-bottom: 1.35rem;">Pantau jadwal mengajar dan kelola nilai akademik siswa Anda melalui portal guru SMK Darul Amal.</p>
        
        <div class="profile-badges">
            <div class="profile-chip">
                <div class="chip-icon"><i class='bx bx-id-card'></i></div>
                <div class="badge-text">
                    <span>NIP / ID Guru</span>
                    <strong>{{ auth()->user()->id_guru ?? '-' }}</strong>
                </div>
            </div>
            <div class="profile-chip">
                <div class="chip-icon"><i class='bx bx-book-bookmark'></i></div>
                <div class="badge-text">
                    <span>Mata Pelajaran</span>
                    <strong>{{ auth()->user()->subject->nama_mapel ?? 'Belum Diatur' }}</strong>
                </div>
            </div>
        </div>
    </div>
    <div class="banner-illustration">
        <i class='bx bxs-graduation'></i>
    </div>
</div>

<!-- AI Assistant Quick Launch Card for Guru -->
<div class="card ai-launch-card mb-6">
    <div class="flex justify-between items-center flex-wrap gap-4">
        <div class="flex items-center gap-4">
            <div class="ai-launch-icon">
                <i class='bx bx-bot'></i>
            </div>
            <div>
                <h4 style="margin: 0; font-size: 1.05rem; font-weight: 700; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem;">
                    Asisten AI Guru <span class="ai-badge-chip">GEMINI 3.5 FLASH</span>
                </h4>
                <p style="margin: 0.25rem 0 0 0; font-size: 0.85rem; color: var(--text-muted);">
                    Konsultasikan rekapitulasi mengajar, panduan penilaian kriteria SMART, atau cari informasi siswa.
                </p>
            </div>
        </div>
        <div class="flex gap-2 flex-wrap">
            <button type="button" onclick="toggleAiChat('Tampilkan jadwal mengajar saya hari ini dan kelas yang saya ampu')" class="btn btn-secondary">
                <i class='bx bx-time'></i> Jadwal Hari Ini
            </button>
            <button type="button" onclick="toggleAiChat('Bagaimana aturan pembobotan poin sertifikat prestasi siswa?')" class="btn btn-secondary">
                <i class='bx bx-award'></i> Aturan Sertifikat
            </button>
            <button type="button" onclick="toggleAiChat()" class="btn btn-gold">
                <i class='bx bx-message-square-dots'></i> Buka Chat AI
            </button>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <!-- Left Column: Schedules -->
    <div class="left-col flex flex-col gap-6">
        <div class="card">
            <h3 class="section-title"><i class='bx bx-calendar-event'></i> Jadwal Hari Ini ({{ $today }})</h3>
            
            @if(isset($schedules) && $schedules->count() > 0)
                <div class="timeline">
                    @foreach($schedules as $sch)
                        <div class="timeline-item">
                            <div class="timeline-time">
                                <strong>{{ \Carbon\Carbon::parse($sch->start_time)->format('H:i') }}</strong>
                                <span>{{ \Carbon\Carbon::parse($sch->end_time)->format('H:i') }}</span>
                            </div>
                            <div class="timeline-divider"></div>
                            <div class="timeline-content">
                                <h4>{{ $sch->subject->nama_mapel }}</h4>
                                <span class="class-badge"><i class='bx bx-building-house'></i> {{ $sch->kelas->nama_kelas }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class='bx bx-coffee'></i>
                    <p>Tidak ada jadwal mengajar untuk hari ini. Waktunya memeriksa tugas atau materi ajar!</p>
                </div>
            @endif
        </div>

        <div class="card">
            <h3 class="section-title"><i class='bx bx-list-ul'></i> Seluruh Jadwal Mengajar</h3>
            @if(isset($allSchedules) && $allSchedules->count() > 0)
                <div class="modern-table-wrapper">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>Hari</th>
                                <th>Waktu</th>
                                <th>Kelas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allSchedules as $sch)
                            <tr>
                                <td style="font-weight: 600;">{{ $sch->hari ?? $sch->day }}</td>
                                <td style="font-weight: 600;">
                                    <span class="time-badge">{{ \Carbon\Carbon::parse($sch->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($sch->end_time)->format('H:i') }}</span>
                                </td>
                                <td>{{ $sch->kelas->nama_kelas }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class='bx bx-info-circle'></i>
                    <p>Anda belum memiliki jadwal mengajar.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Right Column: Quick Action -->
    <div class="right-col flex flex-col gap-6">
        <div class="action-widget">
            <div class="widget-bg"></div>
            <div class="widget-content">
                <i class='bx bxs-edit-alt' style="font-size: 3.5rem; margin-bottom: 0.85rem; color: var(--royal-gold);"></i>
                <h3>Input Nilai Siswa</h3>
                <p>Masukkan atau perbarui data nilai akademik, nilai SMART, dan absensi harian siswa dengan cepat.</p>
                <a href="{{ route('guru.input') }}" class="btn btn-gold" style="border-radius: 2rem; padding: 0.65rem 1.4rem;">
                    Buka Panel Input <i class='bx bx-right-arrow-alt'></i>
                </a>
            </div>
        </div>

        <div class="action-widget">
            <div class="widget-bg"></div>
            <div class="widget-content">
                <i class='bx bxs-calendar-check' style="font-size: 3rem; margin-bottom: 0.85rem; color: var(--royal-gold);"></i>
                <h3 style="font-size: 1.25rem;">Absensi &amp; Kehadiran</h3>
                <p style="font-size: 0.875rem;">Lihat rekap atau persetujuan izin ketidakhadiran siswa.</p>
                <a href="{{ route('guru.attendance') }}" class="btn btn-secondary" style="border-radius: 2rem; padding: 0.65rem 1.4rem;">
                    Buka Absensi <i class='bx bx-right-arrow-alt'></i>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    /* Layout */
    .dashboard-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
        align-items: start;
    }

    @media (max-width: 992px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    .guru-banner {
        position: relative;
        overflow: hidden;
    }

    .banner-illustration i {
        font-size: 6rem;
        color: var(--royal-gold);
        opacity: 0.16;
        position: absolute;
        right: 4%;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
    }

    /* Profile Chips inside Dark Navy Banner */
    .profile-badges {
        display: flex;
        gap: 0.85rem;
        flex-wrap: wrap;
    }
    .profile-chip {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(213, 164, 58, 0.3);
        padding: 0.6rem 1rem;
        border-radius: 0.6rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .chip-icon {
        background: rgba(213, 164, 58, 0.18);
        color: var(--royal-gold);
        width: 34px;
        height: 34px;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    .badge-text {
        display: flex;
        flex-direction: column;
    }
    .badge-text span {
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #CBD5E1;
    }
    .badge-text strong {
        font-size: 0.925rem;
        font-weight: 700;
        color: #FFFFFF;
    }

    /* Timeline */
    .timeline {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    .timeline-item {
        display: flex;
        align-items: stretch;
        gap: 1rem;
        background: var(--surface-hover);
        padding: 0.85rem 1rem;
        border-radius: 0.75rem;
        border: 1px solid var(--border);
        transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
    }
    .timeline-item:hover {
        transform: translateX(4px);
        box-shadow: var(--shadow-sm);
        border-color: var(--royal-gold);
    }
    .timeline-time {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 62px;
        text-align: right;
        color: var(--text-muted);
    }
    .timeline-time strong { color: var(--text-main); font-size: 1.05rem; }
    .timeline-time span { font-size: 0.8rem; }
    .timeline-divider {
        width: 3px;
        background: var(--royal-gold);
        border-radius: 3px;
    }
    .timeline-content {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .timeline-content h4 { margin: 0 0 0.35rem 0; font-weight: 700; color: var(--text-main); }
    .class-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        background: var(--success-subtle);
        color: var(--success);
        border: 1px solid var(--success-border);
        padding: 0.2rem 0.6rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        font-weight: 600;
        width: fit-content;
    }

    /* Modern Table */
    .modern-table-wrapper {
        border-radius: 0.75rem;
        overflow: hidden;
        border: 1px solid var(--border);
    }
    .modern-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    .time-badge {
        background: var(--gold-subtle);
        color: var(--royal-gold-hover);
        border: 1px solid var(--gold-border);
        padding: 0.25rem 0.6rem;
        border-radius: 0.45rem;
        font-size: 0.825rem;
        font-weight: 700;
    }
    [data-theme="dark"] .time-badge {
        color: var(--royal-gold);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 2.5rem 1rem;
        color: var(--text-muted);
    }
    .empty-state i {
        font-size: 3rem;
        color: var(--royal-gold);
        opacity: 0.5;
        margin-bottom: 0.75rem;
        display: block;
    }

    /* Action Widget */
    .action-widget {
        position: relative;
        background: linear-gradient(135deg, var(--deep-navy) 0%, var(--primary-navy) 100%);
        border: 1px solid rgba(213, 164, 58, 0.3);
        border-radius: 0.875rem;
        padding: 2.25rem 1.75rem;
        color: white;
        text-align: center;
        overflow: hidden;
        box-shadow: var(--shadow-md);
        transition: transform 0.2s ease;
    }
    .action-widget:hover {
        transform: translateY(-2px);
        border-color: var(--royal-gold);
    }
    .widget-bg {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background-image: radial-gradient(circle at top right, rgba(213, 164, 58, 0.16) 0%, transparent 60%);
        pointer-events: none;
    }
    .widget-content {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .widget-content h3 { font-size: 1.4rem; font-weight: 800; margin-bottom: 0.5rem; color: #FFFFFF; }
    .widget-content p { font-size: 0.9rem; color: #CBD5E1; margin-bottom: 1.5rem; line-height: 1.55; }
</style>
@endsection
