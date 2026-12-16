@extends('layouts.app')
@section('title', 'Laporan Kehadiran Siswa')

@section('content')
<style>
    .filter-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 1rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-sm);
    }
    
    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.25rem;
        align-items: flex-end;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .form-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-main);
    }

    .form-input {
        padding: 0.625rem 0.875rem;
        border: 1px solid var(--border);
        border-radius: 0.5rem;
        background: var(--surface);
        color: var(--text-main);
        font-size: 0.9rem;
        outline: none;
        transition: border var(--transition-fast);
        width: 100%;
    }

    .form-input:focus {
        border-color: var(--primary);
    }

    .summary-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .summary-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 0.75rem;
        padding: 1rem;
        box-shadow: var(--shadow-sm);
        text-align: center;
    }

    .summary-card h5 {
        font-size: 0.8rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.25rem;
    }

    .summary-card p {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-main);
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .custom-table th {
        background: var(--background);
        padding: 0.85rem 1rem;
        font-weight: 600;
        color: var(--text-muted);
        font-size: 0.85rem;
        border-bottom: 2px solid var(--border);
    }

    .custom-table td {
        padding: 0.85rem 1rem;
        font-size: 0.9rem;
        border-bottom: 1px solid var(--border);
        color: var(--text-main);
    }

    .custom-table tr:hover td {
        background: rgba(243, 244, 246, 0.3);
    }

    [data-theme="dark"] .custom-table tr:hover td {
        background: rgba(31, 41, 55, 0.3);
    }

    .badge-percent {
        font-weight: 700;
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.85rem;
    }
</style>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--text-main);">Laporan Rekapitulasi Kehadiran Siswa</h2>
        <p style="color: var(--text-muted); font-size: 0.875rem;">Pantau dan cetak data rekap absensi berdasarkan kelas dan rentang waktu.</p>
    </div>
    
    <a href="{{ route('kepala_sekolah.attendance.print', request()->all()) }}" target="_blank" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 600;">
        <i class='bx bx-printer' style="font-size: 1.25rem;"></i> Cetak Laporan Kehadiran
    </a>
</div>

<!-- Filters -->
<div class="filter-card">
    <form method="GET" action="{{ route('kepala_sekolah.attendance') }}">
        <div class="filter-grid">
            <div class="form-group">
                <label class="form-label">Kelas</label>
                <select name="kelas_id" class="form-input">
                    <option value="">-- Semua Kelas --</option>
                    @foreach($kelas as $kls)
                        <option value="{{ $kls->id }}" {{ $kelasId == $kls->id ? 'selected' : '' }}>
                            {{ $kls->nama_kelas }} ({{ $kls->jurusan->kode_jurusan ?? '' }})
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-input" value="{{ $startDate }}">
            </div>
            
            <div class="form-group">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="end_date" class="form-input" value="{{ $endDate }}">
            </div>
            
            <div>
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.625rem;">
                    <i class='bx bx-filter-alt'></i> Terapkan Filter
                </button>
            </div>
        </div>
    </form>
</div>

@php
    $sumHadir = $recap->sum('hadir');
    $sumTerlambat = $recap->sum('terlambat');
    $sumIzin = $recap->sum('izin');
    $sumSakit = $recap->sum('sakit');
    $sumAlfa = $recap->sum('alfa');
    $sumTotal = $sumHadir + $sumTerlambat + $sumIzin + $sumSakit + $sumAlfa;
    $avgAttendance = $sumTotal > 0 ? round((($sumHadir + $sumTerlambat) / $sumTotal) * 100, 1) : 100;
@endphp

<!-- Summary Grid -->
<div class="summary-cards">
    <div class="summary-card" style="border-top: 4px solid var(--secondary);">
        <h5>Avg. Hadir</h5>
        <p style="color: var(--secondary);">{{ $avgAttendance }}%</p>
    </div>
    <div class="summary-card">
        <h5>Total Hadir</h5>
        <p>{{ $sumHadir }}</p>
    </div>
    <div class="summary-card" style="border-top: 4px solid var(--warning);">
        <h5>Terlambat</h5>
        <p style="color: var(--warning);">{{ $sumTerlambat }}</p>
    </div>
    <div class="summary-card" style="border-top: 4px solid var(--primary);">
        <h5>Izin / Sakit</h5>
        <p style="color: var(--primary);">{{ $sumIzin + $sumSakit }}</p>
    </div>
    <div class="summary-card" style="border-top: 4px solid var(--danger);">
        <h5>Alfa</h5>
        <p style="color: var(--danger);">{{ $sumAlfa }}</p>
    </div>
</div>

<!-- Main Table -->
<div class="card" style="padding: 0; overflow: hidden; border-radius: 1rem;">
    <div style="overflow-x: auto;">
        <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th>Nama Siswa</th>
                    <th>ID / NIS</th>
                    <th>Kelas</th>
                    <th style="text-align: center; color: var(--secondary);">Hadir (H)</th>
                    <th style="text-align: center; color: var(--warning);">Terlambat (T)</th>
                    <th style="text-align: center; color: var(--primary);">Izin (I)</th>
                    <th style="text-align: center; color: var(--royal-gold-hover);">Sakit (S)</th>
                    <th style="text-align: center; color: var(--danger);">Alfa (A)</th>
                    <th style="text-align: center;">Persentase</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recap as $index => $row)
                <tr>
                    <td style="text-align: center; font-weight: 600; color: var(--text-muted);">{{ $index + 1 }}</td>
                    <td>
                        <div style="font-weight: 600; color: var(--text-main);">{{ $row->student->name }}</div>
                    </td>
                    <td>
                        <code style="font-size: 0.85rem; color: var(--primary);">{{ $row->student->id_siswa ?? '-' }}</code>
                    </td>
                    <td>{{ $row->student->kelas ? $row->student->kelas->nama_kelas : '-' }}</td>
                    <td style="text-align: center; font-weight: 600; color: var(--secondary);">{{ $row->hadir }}</td>
                    <td style="text-align: center; font-weight: 600; color: var(--warning);">{{ $row->terlambat }}</td>
                    <td style="text-align: center; font-weight: 600; color: var(--primary);">{{ $row->izin }}</td>
                    <td style="text-align: center; font-weight: 600; color: var(--royal-gold-hover);">{{ $row->sakit }}</td>
                    <td style="text-align: center; font-weight: 600; color: var(--danger);">{{ $row->alfa }}</td>
                    <td style="text-align: center;">
                        @php
                            $pct = $row->persentase;
                            if ($pct >= 90) {
                                $bg = 'rgba(16, 185, 129, 0.15)';
                                $color = 'var(--secondary)';
                            } elseif ($pct >= 75) {
                                $bg = 'rgba(245, 158, 11, 0.15)';
                                $color = 'var(--warning)';
                            } else {
                                $bg = 'rgba(239, 68, 68, 0.15)';
                                $color = 'var(--danger)';
                            }
                        @endphp
                        <span class="badge-percent" style="background: {{ $bg }}; color: {{ $color }};">
                            {{ $pct }}%
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" style="text-align: center; padding: 3rem 0; color: var(--text-muted);">
                        Tidak ada data siswa atau absensi yang ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
