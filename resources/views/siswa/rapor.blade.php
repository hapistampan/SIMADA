@extends('layouts.app')
@section('title', 'Rapor & Detail Siswa - ' . $user->name)

@section('content')
<style>
    .rapor-hero {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 1rem;
        padding: 1.75rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-sm);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .hero-profile {
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }

    .hero-avatar {
        width: 72px;
        height: 72px;
        border-radius: 1rem;
        background: var(--primary);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: 700;
        box-shadow: var(--shadow-sm);
    }

    .hero-info h2 {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-main);
        margin: 0 0 0.35rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .hero-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        align-items: center;
    }

    .pill-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.65rem;
        border-radius: 9999px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .pill-primary { background: var(--navy-subtle); color: var(--primary-navy); border: 1px solid rgba(10, 30, 57, 0.16); }
    .pill-secondary { background: var(--success-subtle); color: var(--success); border: 1px solid var(--success-border); }
    .pill-warning { background: var(--gold-subtle); color: var(--royal-gold-hover); border: 1px solid var(--gold-border); }
    .pill-muted { background: rgba(107, 114, 128, 0.1); color: var(--text-muted); }

    .hero-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .stats-overview {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1.25rem;
        margin-bottom: 1.5rem;
    }

    .stat-card-modern {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 1rem;
        padding: 1.25rem;
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: center;
        gap: 1rem;
        position: relative;
        overflow: hidden;
    }

    .stat-card-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
    }

    .stat-academic::before { background: var(--primary); }
    .stat-nonacademic::before { background: #b45309; }
    .stat-attendance::before { background: var(--secondary); }
    .stat-smart::before { background: var(--warning); }

    .stat-icon-wrap {
        width: 48px;
        height: 48px;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .stat-academic .stat-icon-wrap { background: var(--navy-subtle); color: var(--primary-navy); border: 1px solid rgba(10, 30, 57, 0.16); }
    .stat-nonacademic .stat-icon-wrap { background: var(--gold-subtle); color: var(--royal-gold-hover); border: 1px solid var(--gold-border); }
    .stat-attendance .stat-icon-wrap { background: var(--success-subtle); color: var(--success); border: 1px solid var(--success-border); }
    .stat-smart .stat-icon-wrap { background: var(--warning-subtle); color: var(--warning); border: 1px solid var(--warning-border); }

    .stat-content {
        flex: 1;
    }

    .stat-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 0.2rem;
    }

    .stat-value {
        font-size: 1.35rem;
        font-weight: 700;
        color: var(--text-main);
        line-height: 1.2;
    }

    .stat-subtext {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-top: 0.2rem;
    }

    /* Tabs Styling */
    .tab-header {
        display: flex;
        gap: 0.5rem;
        border-bottom: 2px solid var(--border);
        margin-bottom: 1.5rem;
        overflow-x: auto;
    }

    .tab-btn {
        padding: 0.75rem 1.25rem;
        font-weight: 600;
        font-size: 0.925rem;
        color: var(--text-muted);
        border: none;
        background: transparent;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border-bottom: 3px solid transparent;
        margin-bottom: -2px;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .tab-btn:hover {
        color: var(--primary);
    }

    .tab-btn.active {
        color: var(--primary);
        border-bottom-color: var(--primary);
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    .table-modern {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .table-modern th {
        background: var(--background);
        padding: 0.85rem 1rem;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-muted);
        border-bottom: 2px solid var(--border);
    }

    .table-modern td {
        padding: 0.85rem 1rem;
        font-size: 0.9rem;
        border-bottom: 1px solid var(--border);
        color: var(--text-main);
    }

    .table-modern tr:hover td {
        background: rgba(0, 0, 0, 0.015);
    }

    /* Attendance progress ring/bar */
    .att-progress-bar {
        background: var(--border);
        border-radius: 9999px;
        height: 10px;
        overflow: hidden;
        margin: 0.75rem 0;
    }

    .att-progress-fill {
        height: 100%;
        background: var(--secondary);
        border-radius: 9999px;
        transition: width 0.5s ease;
    }

    .cert-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.25rem;
    }

    .cert-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 0.75rem;
        padding: 1.25rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        box-shadow: var(--shadow-sm);
    }

    .cert-image {
        width: 100%;
        height: 160px;
        object-fit: cover;
        border-radius: 0.5rem;
        border: 1px solid var(--border);
    }
</style>

<!-- Hero Section -->
<div class="rapor-hero">
    <div class="hero-profile">
        <div class="hero-avatar">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div class="hero-info">
            <h2>{{ $user->name }}</h2>
            <div class="hero-badges">
                <span class="pill-badge pill-primary">
                    <i class='bx bx-id-card'></i> NIS: {{ $user->id_siswa ?? 'Belum ada NIS' }}
                </span>
                <span class="pill-badge pill-secondary">
                    <i class='bx bx-building-house'></i> {{ $user->kelas->nama_kelas ?? 'Belum ada kelas' }}
                </span>
                @if($user->kelas && $user->kelas->jurusan)
                <span class="pill-badge pill-warning">
                    <i class='bx bx-book-bookmark'></i> {{ $user->kelas->jurusan->nama_jurusan }}
                </span>
                @endif
                <span class="pill-badge pill-muted">
                    <i class='bx bx-envelope'></i> {{ $user->email }}
                </span>
            </div>
        </div>
    </div>
    
    <div class="hero-actions">
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.users') }}" class="btn" style="background: var(--surface); border: 1px solid var(--border); color: var(--text-main);">
                <i class='bx bx-arrow-back'></i> Kembali ke Pengguna
            </a>
        @elseif(auth()->user()->role === 'kepala_sekolah')
            <a href="{{ route('kepala_sekolah.grades') }}" class="btn" style="background: var(--surface); border: 1px solid var(--border); color: var(--text-main);">
                <i class='bx bx-arrow-back'></i> Kembali ke Laporan
            </a>
        @elseif(auth()->user()->role === 'guru')
            <a href="{{ route('guru.input') }}" class="btn" style="background: var(--surface); border: 1px solid var(--border); color: var(--text-main);">
                <i class='bx bx-arrow-back'></i> Kembali ke Guru
            </a>
        @endif

        <a href="{{ route('rapor.siswa.excel', $user->id) }}" class="btn" style="background: #107c41; color: white; display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 600;">
            <i class='bx bx-download' style="font-size: 1.15rem;"></i> Export Rapor Excel
        </a>

        <a href="{{ route('rapor.siswa.print', $user->id) }}" target="_blank" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 600;">
            <i class='bx bx-printer' style="font-size: 1.15rem;"></i> Cetak Rapor Resmi
        </a>
    </div>
</div>

<!-- 4 Key Highlight Cards -->
<div class="stats-overview">
    <!-- Akademik -->
    <div class="stat-card-modern stat-academic">
        <div class="stat-icon-wrap">
            <i class='bx bx-book-reader'></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Rata-Rata Akademik</div>
            <div class="stat-value">
                {{ $academicSummary['average'] > 0 ? $academicSummary['average'] : '-' }}
                @if($academicSummary['average'] >= 85)
                    <span style="font-size: 0.85rem; color: var(--secondary); font-weight: 600;">(A - Amat Baik)</span>
                @elseif($academicSummary['average'] >= 75)
                    <span style="font-size: 0.85rem; color: var(--primary); font-weight: 600;">(B - Baik)</span>
                @elseif($academicSummary['average'] > 0)
                    <span style="font-size: 0.85rem; color: var(--warning); font-weight: 600;">(C - Cukup)</span>
                @endif
            </div>
            <div class="stat-subtext">
                {{ $academicSummary['tuntas_count'] }} Tuntas &bull; {{ $academicSummary['remedial_count'] }} Perlu Remedial
            </div>
        </div>
    </div>

    <!-- Non-Akademik -->
    <div class="stat-card-modern stat-nonacademic">
        <div class="stat-icon-wrap">
            <i class='bx bx-trophy'></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Non-Akademis / Prestasi</div>
            <div class="stat-value">
                {{ $nonAcademicSummary['total_prestasi'] }} Prestasi
            </div>
            <div class="stat-subtext">
                {{ $nonAcademicSummary['total_ekskul'] }} Ekstrakurikuler Aktif
            </div>
        </div>
    </div>

    <!-- Absensi -->
    <div class="stat-card-modern stat-attendance">
        <div class="stat-icon-wrap">
            <i class='bx bx-calendar-check'></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Tingkat Kehadiran</div>
            <div class="stat-value">
                {{ $attendanceSummary['percentage'] }}%
            </div>
            <div class="stat-subtext">
                {{ $attendanceSummary['hadir'] }} Hadir &bull; {{ $attendanceSummary['terlambat'] }} Telat &bull; {{ $attendanceSummary['alfa'] }} Alfa
            </div>
        </div>
    </div>

    <!-- Evaluasi SMART -->
    <div class="stat-card-modern stat-smart">
        <div class="stat-icon-wrap">
            <i class='bx bx-award'></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Peringkat SMART</div>
            <div class="stat-value">
                @if($ranking)
                    Rank #{{ $ranking->rank }}
                    <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 500;">/ {{ $totalRankedStudents }}</span>
                @else
                    <span style="font-size: 1rem; color: var(--text-muted);">Belum Dikalkulasi</span>
                @endif
            </div>
            <div class="stat-subtext">
                Skor Evaluasi: {{ $ranking ? $ranking->final_score : '-' }}
            </div>
        </div>
    </div>
</div>

<!-- Tabs Container -->
<div class="card" style="padding: 1.5rem; border-radius: 1rem;">
    <div class="tab-header">
        <button class="tab-btn active" onclick="openTab(event, 'tab-akademis')">
            <i class='bx bx-book-open'></i> 1. Nilai Akademis ({{ $subjects->count() }} Mapel)
        </button>
        <button class="tab-btn" onclick="openTab(event, 'tab-nonakademis')">
            <i class='bx bx-trophy'></i> 2. Prestasi & Non-Akademis ({{ $certificates->count() }})
        </button>
        <button class="tab-btn" onclick="openTab(event, 'tab-absensi')">
            <i class='bx bx-calendar-check'></i> 3. Rekapitulasi Absensi ({{ $attendanceSummary['total_recorded'] }} Hari)
        </button>
        <button class="tab-btn" onclick="openTab(event, 'tab-smart')">
            <i class='bx bx-calculator'></i> 4. Evaluasi & Kriteria SMART
        </button>
    </div>

    <!-- TAB 1: NILAI AKADEMIS -->
    <div id="tab-akademis" class="tab-content active">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 0.5rem;">
            <div>
                <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-main); margin: 0;">Transkrip Nilai Mata Pelajaran</h3>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0.25rem 0 0 0;">Standar Kriteria Ketuntasan Minimal (KKM) = 75</p>
            </div>
            <div style="display: flex; gap: 0.75rem;">
                <span class="pill-badge pill-secondary">Tertinggi: {{ $academicSummary['highest'] ?? '-' }}</span>
                <span class="pill-badge pill-warning">Terendah: {{ $academicSummary['lowest'] ?? '-' }}</span>
                <span class="pill-badge pill-primary">Rata-Rata: {{ $academicSummary['average'] }}</span>
            </div>
        </div>

        <div style="overflow-x: auto; border: 1px solid var(--border); border-radius: 0.75rem;">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">No</th>
                        <th>Mata Pelajaran</th>
                        <th style="width: 80px; text-align: center;">KKM</th>
                        <th style="width: 100px; text-align: center;">Nilai Angka</th>
                        <th style="width: 80px; text-align: center;">Predikat</th>
                        <th style="width: 140px; text-align: center;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subjects as $index => $sub)
                    <tr>
                        <td style="text-align: center; color: var(--text-muted); font-weight: 600;">{{ $index + 1 }}</td>
                        <td style="font-weight: 600;">{{ $sub->nama_mapel }}</td>
                        <td style="text-align: center; color: var(--text-muted); font-weight: 500;">75</td>
                        <td style="text-align: center;">
                            @if($sub->score_value !== null)
                                <span style="font-size: 1rem; font-weight: 700; color: {{ $sub->score_value >= 75 ? 'var(--text-main)' : 'var(--danger)' }};">
                                    {{ $sub->score_value }}
                                </span>
                            @else
                                <span style="color: var(--text-muted); font-style: italic;">Belum diinput</span>
                            @endif
                        </td>
                        <td style="text-align: center; font-weight: 700;">
                            @if($sub->grade_letter === 'A')
                                <span style="color: var(--secondary);">A</span>
                            @elseif($sub->grade_letter === 'B')
                                <span style="color: var(--primary);">B</span>
                            @elseif($sub->grade_letter === 'C')
                                <span style="color: var(--warning);">C</span>
                            @elseif($sub->grade_letter === 'D')
                                <span style="color: var(--danger);">D</span>
                            @else
                                <span style="color: var(--text-muted);">-</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            @if($sub->is_tuntas === true)
                                <span class="pill-badge pill-secondary">
                                    <i class='bx bx-check-circle'></i> Tuntas
                                </span>
                            @elseif($sub->is_tuntas === false)
                                <span class="pill-badge" style="background: rgba(239, 68, 68, 0.1); color: var(--danger);">
                                    <i class='bx bx-x-circle'></i> Remedial
                                </span>
                            @else
                                <span class="pill-badge pill-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                            Belum ada mata pelajaran terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr style="background: var(--background); font-weight: 700;">
                        <td colspan="3" style="text-align: right; padding: 1rem;">Rata-Rata Nilai Akhir:</td>
                        <td style="text-align: center; font-size: 1.1rem; color: var(--primary);">{{ $academicSummary['average'] }}</td>
                        <td style="text-align: center;">
                            @if($academicSummary['average'] >= 85) A @elseif($academicSummary['average'] >= 75) B @elseif($academicSummary['average'] > 0) C @else - @endif
                        </td>
                        <td style="text-align: center;">
                            @if($academicSummary['average'] >= 75)
                                <span class="pill-badge pill-secondary">Memenuhi KKM</span>
                            @elseif($academicSummary['average'] > 0)
                                <span class="pill-badge" style="background: rgba(239, 68, 68, 0.1); color: var(--danger);">Di Bawah KKM</span>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- TAB 2: NON-AKADEMIS & PRESTASI -->
    <div id="tab-nonakademis" class="tab-content">
        <div style="margin-bottom: 1.5rem;">
            <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-main); margin: 0;">Sertifikat, Lomba & Ekstrakurikuler</h3>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0.25rem 0 0 0;">Catatan rekam jejak capaian non-akademis dan keaktifan organisasi siswa.</p>
        </div>

        <!-- Ekstrakurikuler -->
        <div style="margin-bottom: 2rem;">
            <h4 style="font-size: 1rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.75rem;">
                <i class='bx bx-football' style="color: var(--primary);"></i> Ekstrakurikuler yang Diikuti
            </h4>
            @if($ekskuls->isEmpty())
                <div style="background: var(--background); border: 1px dashed var(--border); border-radius: 0.5rem; padding: 1rem; text-align: center; color: var(--text-muted); font-size: 0.875rem;">
                    Siswa belum terdaftar di kegiatan ekstrakurikuler.
                </div>
            @else
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1rem;">
                    @foreach($ekskuls as $ek)
                    <div style="background: var(--background); border: 1px solid var(--border); border-radius: 0.75rem; padding: 1rem;">
                        <div style="font-weight: 700; font-size: 1rem; color: var(--text-main); margin-bottom: 0.25rem;">
                            {{ $ek->ekskul->nama_ekskul ?? 'Ekstrakurikuler' }}
                        </div>
                        <div style="font-size: 0.825rem; color: var(--text-muted); margin-bottom: 0.5rem;">
                            Pembina: {{ $ek->ekskul && $ek->ekskul->pembina ? $ek->ekskul->pembina->name : '-' }}
                        </div>
                        @if($ek->predikat)
                            <span class="pill-badge pill-secondary">Predikat: {{ $ek->predikat }}</span>
                        @endif
                        @if($ek->deskripsi)
                            <p style="font-size: 0.8rem; color: var(--text-main); margin-top: 0.5rem; font-style: italic;">
                                "{{ $ek->deskripsi }}"
                            </p>
                        @endif
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Prestasi & Penghargaan -->
        <div>
            <h4 style="font-size: 1rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.75rem;">
                <i class='bx bx-award' style="color: #b45309;"></i> Daftar Sertifikat & Prestasi
            </h4>
            @if($certificates->isEmpty())
                <div style="background: var(--background); border: 1px dashed var(--border); border-radius: 0.5rem; padding: 2rem; text-align: center; color: var(--text-muted);">
                    <i class='bx bx-file-blank' style="font-size: 2.5rem; color: var(--text-muted); margin-bottom: 0.5rem; display: block;"></i>
                    Belum ada bukti sertifikat atau prestasi yang dicatat untuk siswa ini.
                </div>
            @else
                <div class="cert-grid">
                    @foreach($certificates as $cert)
                    <div class="cert-card">
                        @if($cert->bukti_gambar)
                            <a href="{{ asset('storage/' . $cert->bukti_gambar) }}" target="_blank">
                                <img src="{{ asset('storage/' . $cert->bukti_gambar) }}" alt="Bukti Sertifikat" class="cert-image">
                            </a>
                        @else
                            <div style="height: 120px; background: rgba(0,0,0,0.03); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: var(--text-muted);">
                                <i class='bx bx-image' style="font-size: 2rem;"></i> Tidak ada gambar
                            </div>
                        @endif
                        
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span class="pill-badge {{ $cert->type === 'non-akademik' ? 'pill-secondary' : 'pill-primary' }}">
                                {{ ucfirst($cert->type) }}
                            </span>
                            <span style="font-size: 0.75rem; color: var(--text-muted);">
                                {{ \Carbon\Carbon::parse($cert->issued_at)->format('d M Y') }}
                            </span>
                        </div>

                        <div style="font-weight: 700; font-size: 1.05rem; color: var(--text-main); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.25rem;">
                            <span>Tingkat: {{ $cert->tingkat_prestasi }}</span>
                            @if($cert->peringkat)
                                <span class="badge badge-gold">
                                    {{ $cert->peringkat }}
                                </span>
                            @endif
                        </div>

                        <div style="font-size: 0.875rem; color: var(--text-muted); line-height: 1.4;">
                            {{ $cert->description ?? 'Tidak ada keterangan tambahan.' }}
                        </div>

                        <div style="margin-top: auto; padding-top: 0.5rem; border-top: 1px solid var(--border); display: flex; justify-content: space-between; font-size: 0.75rem; color: var(--text-muted);">
                            <span>Kode: <code>{{ $cert->certificate_code }}</code></span>
                            <span style="font-weight: 600; color: var(--secondary);">
                                Bobot SMART: {{ (int) ($cert->calculated_score ?? \App\Models\Certificate::getPrestasiScoreWeight($cert)) }} Poin
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- TAB 3: REKAPITULASI ABSENSI -->
    <div id="tab-absensi" class="tab-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-main); margin: 0;">Rekapitulasi Kehadiran Siswa</h3>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0.25rem 0 0 0;">Total data absensi terekam: <strong>{{ $attendanceSummary['total_recorded'] }} hari</strong></p>
            </div>
            <div>
                <span style="font-size: 1.5rem; font-weight: 800; color: var(--secondary);">{{ $attendanceSummary['percentage'] }}%</span>
                <span style="font-size: 0.85rem; color: var(--text-muted); display: block;">Persentase Hadir</span>
            </div>
        </div>

        <!-- Attendance Progress Bar -->
        <div class="att-progress-bar">
            <div class="att-progress-fill" style="width: {{ $attendanceSummary['percentage'] }}%;"></div>
        </div>

        <!-- Attendance breakdown grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 0.75rem; margin: 1.5rem 0;">
            <div style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.2); border-radius: 0.5rem; padding: 1rem; text-align: center;">
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--secondary);">{{ $attendanceSummary['hadir'] }}</div>
                <div style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted);">Hadir Tepat Waktu</div>
            </div>
            <div style="background: rgba(245, 158, 11, 0.08); border: 1px solid rgba(245, 158, 11, 0.2); border-radius: 0.5rem; padding: 1rem; text-align: center;">
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--warning);">{{ $attendanceSummary['terlambat'] }}</div>
                <div style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted);">Terlambat</div>
            </div>
            <div style="background: var(--gold-subtle); border: 1px solid var(--gold-border); border-radius: 0.5rem; padding: 1rem; text-align: center;">
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--royal-gold-hover);">{{ $attendanceSummary['sakit'] }}</div>
                <div style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted);">Sakit</div>
            </div>
            <div style="background: var(--navy-subtle); border: 1px solid rgba(10, 30, 57, 0.16); border-radius: 0.5rem; padding: 1rem; text-align: center;">
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--primary-navy);">{{ $attendanceSummary['izin'] }}</div>
                <div style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted);">Izin</div>
            </div>
            <div style="background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 0.5rem; padding: 1rem; text-align: center;">
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--danger);">{{ $attendanceSummary['alfa'] }}</div>
                <div style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted);">Tanpa Keterangan / Alfa</div>
            </div>
        </div>

        <h4 style="font-size: 0.95rem; font-weight: 600; color: var(--text-main); margin: 1.5rem 0 0.75rem 0;">
            Log 20 Riwayat Presensi Terakhir
        </h4>
        <div style="overflow-x: auto; border: 1px solid var(--border); border-radius: 0.75rem;">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">No</th>
                        <th>Tanggal</th>
                        <th>Waktu Masuk</th>
                        <th style="text-align: center;">Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentAttendances as $idx => $att)
                    <tr>
                        <td style="text-align: center; color: var(--text-muted);">{{ $idx + 1 }}</td>
                        <td style="font-weight: 600;">{{ \Carbon\Carbon::parse($att->date)->translatedFormat('l, d F Y') }}</td>
                        <td>{{ $att->check_in ?? '-' }}</td>
                        <td style="text-align: center;">
                            @if($att->status === 'hadir')
                                <span class="pill-badge pill-secondary">Hadir</span>
                            @elseif($att->status === 'terlambat')
                                <span class="pill-badge pill-warning">Terlambat</span>
                            @elseif($att->status === 'sakit')
                                <span class="pill-badge badge-gold">Sakit</span>
                            @elseif($att->status === 'izin')
                                <span class="pill-badge badge-navy">Izin</span>
                            @else
                                <span class="pill-badge" style="background: rgba(239, 68, 68, 0.1); color: var(--danger);">Alfa</span>
                            @endif
                        </td>
                        <td style="color: var(--text-muted);">{{ $att->keterangan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                            Belum ada riwayat absensi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 4: SMART EVALUATION -->
    <div id="tab-smart" class="tab-content">
        <div style="margin-bottom: 1.5rem;">
            <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-main); margin: 0;">Detail Nilai Kriteria Evaluasi SMART</h3>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0.25rem 0 0 0;">Sistem Pendukung Keputusan Penilaian Prestasi & Kedisiplinan Siswa</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
            @foreach($criteria as $crit)
            <div style="background: var(--background); border: 1px solid var(--border); border-radius: 0.75rem; padding: 1.25rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <span style="font-weight: 700; color: var(--text-main); font-size: 0.95rem;">{{ $crit->name }}</span>
                    <span class="pill-badge {{ $crit->type === 'benefit' ? 'pill-secondary' : 'pill-warning' }}">
                        {{ strtoupper($crit->type) }}
                    </span>
                </div>
                <div style="font-size: 1.75rem; font-weight: 800; color: var(--primary); margin: 0.5rem 0;">
                    {{ $criteriaScores[$crit->id] ?? '0' }}
                </div>
                <div style="font-size: 0.8rem; color: var(--text-muted);">
                    Bobot Kriteria: <strong>{{ $crit->weight }}%</strong>
                </div>
            </div>
            @endforeach
        </div>

        <div style="background: var(--surface); border: 1px solid var(--border); border-left: 4px solid var(--primary); border-radius: 0.75rem; padding: 1.5rem;">
            <h4 style="font-size: 1rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.5rem;">
                Hasil Akhir Perhitungan SMART
            </h4>
            <div style="display: flex; gap: 2rem; flex-wrap: wrap; align-items: center;">
                <div>
                    <span style="font-size: 0.85rem; color: var(--text-muted); display: block;">Skor Total Akhir (Utility x Normalisasi):</span>
                    <span style="font-size: 2rem; font-weight: 800; color: var(--secondary);">
                        {{ $ranking ? $ranking->final_score : '-' }}
                    </span>
                </div>
                <div>
                    <span style="font-size: 0.85rem; color: var(--text-muted); display: block;">Peringkat di Sekolah:</span>
                    <span style="font-size: 2rem; font-weight: 800; color: var(--warning);">
                        {{ $ranking ? '#' . $ranking->rank : '-' }}
                    </span>
                    <span style="font-size: 0.85rem; color: var(--text-muted);"> dari {{ $totalRankedStudents }} Siswa</span>
                </div>
            </div>
        </div>

        @if(in_array(auth()->user()->role, ['admin', 'guru', 'kepala_sekolah']))
        <div style="margin-top: 1.5rem; background: var(--surface); border: 1px solid var(--border); border-left: 4px solid var(--royal-gold); border-radius: 0.75rem; padding: 1.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 0.85rem;">
                <div>
                    <h4 style="font-size: 1rem; font-weight: 700; color: var(--text-main); margin: 0;">
                        <i class='bx bx-edit-alt' style="color: var(--royal-gold-hover);"></i> Generator Catatan Wali Kelas (AI)
                    </h4>
                    <p style="font-size: 0.825rem; color: var(--text-muted); margin: 0.2rem 0 0 0;">
                        Susun draf catatan perkembangan personal siswa secara instan berdasarkan nilai, absensi, dan prestasi.
                    </p>
                </div>
                <button type="button" id="btnGenRaporAi" onclick="generateRaporNarrativeAi()" class="btn btn-gold" style="font-size: 0.85rem;">
                    <i class='bx bx-sparkles'></i> Buat Catatan dengan AI
                </button>
            </div>
            <textarea id="aiRaporNarrativeBox" rows="3" class="form-input" placeholder="Klik tombol 'Buat Catatan dengan AI' untuk menghasilkan narasi evaluasi rapor..." style="width: 100%; border-radius: 0.5rem; resize: vertical;"></textarea>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.6rem; flex-wrap: wrap; gap: 0.5rem;">
                <small id="aiRaporNarrativeMeta" style="color: var(--text-muted);"></small>
                <button type="button" onclick="copyRaporNarrative()" class="btn btn-secondary" style="font-size: 0.8rem; padding: 0.35rem 0.85rem;">
                    <i class='bx bx-copy'></i> Salin Catatan
                </button>
            </div>
        </div>
        @endif
    </div>
</div>

<script>
    async function generateRaporNarrativeAi() {
        const btn = document.getElementById('btnGenRaporAi');
        const box = document.getElementById('aiRaporNarrativeBox');
        const meta = document.getElementById('aiRaporNarrativeMeta');

        btn.disabled = true;
        btn.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Menyusun...";
        meta.textContent = 'Menyusun catatan personal berdasarkan data rapor...';

        try {
            const res = await fetch("{{ route('ai.rapor.narrative', $user->id) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            const payload = await res.json();
            if (res.ok && payload.success) {
                box.value = payload.narrative || '';
                meta.textContent = `Dihasilkan oleh: ${payload.provider}`;
            } else {
                meta.textContent = payload.message || 'Gagal menyusun catatan rapor.';
            }
        } catch (err) {
            meta.textContent = 'Terjadi gangguan jaringan saat membuat catatan.';
        } finally {
            btn.disabled = false;
            btn.innerHTML = "<i class='bx bx-sparkles'></i> Buat Catatan dengan AI";
        }
    }

    function copyRaporNarrative() {
        const box = document.getElementById('aiRaporNarrativeBox');
        if (!box.value.trim()) return;
        navigator.clipboard?.writeText(box.value);
        document.getElementById('aiRaporNarrativeMeta').textContent = 'Catatan berhasil disalin ke clipboard.';
    }

    function openTab(evt, tabName) {
        var i, tabcontent, tablinks;
        tabcontent = document.getElementsByClassName("tab-content");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].classList.remove("active");
        }
        tablinks = document.getElementsByClassName("tab-btn");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].classList.remove("active");
        }
        document.getElementById(tabName).classList.add("active");
        evt.currentTarget.classList.add("active");
    }
</script>
@endsection
