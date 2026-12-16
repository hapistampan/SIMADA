@extends('layouts.app')
@section('title', 'Laporan Nilai Siswa')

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
        grid-template-columns: 2fr 1fr;
        gap: 1.25rem;
        align-items: flex-end;
    }

    @media (max-width: 768px) {
        .filter-grid {
            grid-template-columns: 1fr;
        }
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
        white-space: nowrap;
    }

    .custom-table td {
        padding: 0.85rem 1rem;
        font-size: 0.9rem;
        border-bottom: 1px solid var(--border);
        color: var(--text-main);
        white-space: nowrap;
    }

    .custom-table tr:hover td {
        background: rgba(243, 244, 246, 0.3);
    }

    [data-theme="dark"] .custom-table tr:hover td {
        background: rgba(31, 41, 55, 0.3);
    }

    .badge-score {
        font-weight: 700;
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.85rem;
    }
</style>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--text-main);">Laporan Rekapitulasi Nilai & SMART Ranking</h2>
        <p style="color: var(--text-muted); font-size: 0.875rem;">Pantau dan cetak data nilai mata pelajaran beserta ranking evaluasi SMART siswa.</p>
    </div>
    
    <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
        <a href="{{ route('laporan.nilai.excel', request()->all()) }}" class="btn" style="background: #107c41; color: white; display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 600;">
            <i class='bx bx-download' style="font-size: 1.25rem;"></i> Export Excel
        </a>
        <a href="{{ route('kepala_sekolah.grades.print', request()->all()) }}" target="_blank" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 600;">
            <i class='bx bx-printer' style="font-size: 1.25rem;"></i> Cetak Laporan Nilai
        </a>
    </div>
</div>

<!-- Filters -->
<div class="filter-card">
    <form method="GET" action="{{ route('kepala_sekolah.grades') }}">
        <div class="filter-grid">
            <div class="form-group">
                <label class="form-label">Pilih Kelas</label>
                <select name="kelas_id" class="form-input">
                    <option value="">-- Semua Kelas --</option>
                    @foreach($kelas as $kls)
                        <option value="{{ $kls->id }}" {{ $kelasId == $kls->id ? 'selected' : '' }}>
                            {{ $kls->nama_kelas }} ({{ $kls->jurusan->kode_jurusan ?? '' }})
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.625rem;">
                    <i class='bx bx-filter-alt'></i> Terapkan Filter
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Main Table -->
<div class="card" style="padding: 0; overflow: hidden; border-radius: 1rem;">
    <div style="overflow-x: auto;">
        <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th>Nama Siswa</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    @foreach($subjects as $subject)
                        <th style="text-align: center;">{{ $subject->nama_mapel }}</th>
                    @endforeach
                    <th style="text-align: center; background-color: var(--gold-subtle); font-weight: 700;">Rata-Rata</th>
                    <th style="text-align: center; color: var(--secondary); font-weight: 700;">Skor SMART</th>
                    <th style="text-align: center; color: var(--warning); font-weight: 700;">Rank SMART</th>
                    <th style="text-align: center; width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recap as $index => $row)
                <tr>
                    <td style="text-align: center; font-weight: 600; color: var(--text-muted);">{{ $index + 1 }}</td>
                    <td>
                        <a href="{{ route('rapor.siswa', $row->student->id) }}" style="font-weight: 600; color: var(--primary); text-decoration: none;" title="Lihat Rapor Lengkap Siswa">
                            {{ $row->student->name }} <i class='bx bx-link-external' style="font-size: 0.8rem;"></i>
                        </a>
                    </td>
                    <td>
                        <code style="font-size: 0.85rem; color: var(--primary);">{{ $row->student->id_siswa ?? '-' }}</code>
                    </td>
                    <td>{{ $row->student->kelas ? $row->student->kelas->nama_kelas : '-' }}</td>
                    
                    @foreach($subjects as $subject)
                        <td style="text-align: center;">
                            @php
                                $score = $row->scores[$subject->id];
                            @endphp
                            @if($score !== null)
                                <span style="font-weight: 600; color: {{ $score >= 75 ? 'var(--text-main)' : 'var(--danger)' }};">
                                    {{ $score }}
                                </span>
                            @else
                                <span style="color: var(--text-muted); font-style: italic;">-</span>
                            @endif
                        </td>
                    @endforeach
                    
                    <td style="text-align: center; background-color: rgba(79, 70, 229, 0.02); font-weight: 700;">
                        @if($row->average !== null)
                            @php
                                $avg = $row->average;
                                if ($avg >= 85) {
                                    $color = 'var(--secondary)';
                                } elseif ($avg >= 75) {
                                    $color = 'var(--primary)';
                                } else {
                                    $color = 'var(--danger)';
                                }
                            @endphp
                            <span style="color: {{ $color }};">{{ $avg }}</span>
                        @else
                            <span style="color: var(--text-muted); font-style: italic;">-</span>
                        @endif
                    </td>
                    
                    <td style="text-align: center; font-weight: 700; color: var(--secondary);">
                        {{ $row->smart_score ?? '-' }}
                    </td>
                    
                    <td style="text-align: center; font-weight: 700;">
                        @if($row->smart_rank)
                            <span style="background: rgba(245, 158, 11, 0.1); color: var(--warning); padding: 0.25rem 0.5rem; border-radius: 0.25rem;">
                                #{{ $row->smart_rank }}
                            </span>
                        @else
                            <span style="color: var(--text-muted);">-</span>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        <a href="{{ route('rapor.siswa', $row->student->id) }}" class="btn btn-secondary" style="padding: 0.35rem 0.65rem; font-size: 0.8rem;" title="Lihat Rapor Lengkap">
                            <i class='bx bx-user-pin'></i> Rapor
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ 8 + count($subjects) }}" style="text-align: center; padding: 3rem 0; color: var(--text-muted);">
                        Tidak ada data siswa atau nilai yang ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
