@extends('layouts.app')
@section('title', 'Data Absensi Siswa')

@section('content')
<div class="mb-6 flex justify-between items-center flex-wrap gap-4">
    <div>
        <h2 class="text-2xl font-bold" style="color: var(--text-primary);">Dashboard Kehadiran</h2>
        <p style="color: var(--text-muted); font-size: 0.875rem;">Pantau kehadiran harian dan mingguan siswa.</p>
    </div>
    
    <div style="display: flex; gap: 1rem;">
        <a href="{{ route('guru.attendance') }}" class="btn" style="background-color: #10b981; color: white; padding: 0.75rem 1.5rem; border-radius: 0.5rem; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; text-decoration: none; box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2);">
            <i class='bx bx-spreadsheet' style="font-size: 1.5rem;"></i> Pilih Kelas &amp; Export Excel
        </a>
        <a href="{{ route('guru.scan') }}" class="btn" style="background-color: var(--primary); color: white; padding: 0.75rem 1.5rem; border-radius: 0.5rem; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; text-decoration: none; box-shadow: var(--shadow-sm);">
            <i class='bx bx-scan' style="font-size: 1.5rem;"></i> Buka Scanner Kartu Pelajar
        </a>
    </div>
</div>

@php
    $statusStyles = [
        'hadir' => ['bg' => 'rgba(21, 128, 61, 0.1)', 'color' => '#15803d', 'icon' => 'bx-check-circle', 'label' => 'Hadir'],
        'terlambat' => ['bg' => 'rgba(180, 83, 9, 0.1)', 'color' => '#b45309', 'icon' => 'bx-time-five', 'label' => 'Terlambat'],
        'izin' => ['bg' => 'rgba(10, 30, 57, 0.08)', 'color' => '#0A1E39', 'icon' => 'bx-envelope', 'label' => 'Izin'],
        'sakit' => ['bg' => 'rgba(213, 164, 58, 0.12)', 'color' => '#B88926', 'icon' => 'bx-plus-medical', 'label' => 'Sakit'],
        'alpa' => ['bg' => 'rgba(220, 38, 38, 0.1)', 'color' => '#dc2626', 'icon' => 'bx-x-circle', 'label' => 'Alpa'],
    ];
@endphp

<!-- Absensi Hari Ini -->
<div class="card mb-8">
    <div class="card-header" style="border-bottom: 1px solid var(--border); padding-bottom: 1rem; margin-bottom: 1rem;">
        <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary); display: flex; align-items: center; gap: 0.5rem;">
            <i class='bx bx-time-five' style="color: var(--primary);"></i> Absensi Hari Ini ({{ \Carbon\Carbon::now()->translatedFormat('d F Y') }})
        </h3>
    </div>
    
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border); background-color: rgba(0,0,0,0.02);">
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">NIS</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Nama Siswa</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Kelas</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Waktu Check-in</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Status</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Ket / Bukti</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($todayAttendances as $att)
                <tr style="border-bottom: 1px solid var(--border); transition: background-color 0.2s;">
                    <td style="padding: 1rem; font-family: monospace; color: var(--text-muted);">{{ $att->user->id_siswa ?? '-' }}</td>
                    <td style="padding: 1rem; font-weight: 500; color: var(--text-primary);">{{ $att->user->name }}</td>
                    <td style="padding: 1rem; color: var(--text-muted);">{{ $att->user->kelas ? $att->user->kelas->nama_kelas : '-' }}</td>
                    <td style="padding: 1rem; color: var(--text-primary);">{{ $att->check_in }}</td>
                    <td style="padding: 1rem;">
                        @php
                            $st = strtolower($att->status);
                            $style = $statusStyles[$st] ?? ['bg' => 'rgba(107, 114, 128, 0.1)', 'color' => '#6b7280', 'icon' => 'bx-info-circle', 'label' => ucfirst($st)];
                        @endphp
                        <div style="display: inline-flex; align-items: center; gap: 0.35rem; background: {{ $style['bg'] }}; color: {{ $style['color'] }}; padding: 0.35rem 0.85rem; border-radius: 2rem; font-size: 0.875rem; font-weight: 600; border: 1px solid {{ str_replace('0.1', '0.2', $style['bg']) }};">
                            <i class='bx {{ $style['icon'] }}'></i> {{ $style['label'] }}
                        </div>
                        @if(($st == 'izin' || $st == 'sakit') && $att->is_approved === null)
                            <div style="font-size: 0.75rem; color: #f59e0b; margin-top: 0.25rem;"><i class='bx bx-time'></i> Menunggu Validasi</div>
                        @elseif(($st == 'izin' || $st == 'sakit') && $att->is_approved == 1)
                            <div style="font-size: 0.75rem; color: #10b981; margin-top: 0.25rem;"><i class='bx bx-check'></i> Disetujui</div>
                        @endif
                    </td>
                    <td style="padding: 1rem;">
                        @if($att->bukti_gambar)
                            <a href="{{ asset('storage/' . $att->bukti_gambar) }}" target="_blank" style="color: var(--primary); text-decoration: none; display: inline-flex; align-items: center; gap: 0.25rem; font-size: 0.875rem; font-weight: 500;">
                                <i class='bx bx-image'></i> Bukti
                            </a>
                        @endif
                        @if($att->keterangan)
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem; max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $att->keterangan }}">
                                {{ $att->keterangan }}
                            </div>
                        @endif
                        @if(!$att->bukti_gambar && !$att->keterangan)
                            <span style="color: var(--text-muted); font-size: 0.875rem;">-</span>
                        @endif
                    </td>
                    <td style="padding: 1rem;">
                        @if(($st == 'izin' || $st == 'sakit') && $att->is_approved === null)
                            <div style="display: flex; gap: 0.5rem;">
                                <form action="{{ route('guru.attendance.approve', $att->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" style="background: #10b981; color: white; border: none; padding: 0.35rem 0.5rem; border-radius: 0.375rem; font-size: 1rem; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center;" title="Setujui">
                                        <i class='bx bx-check'></i>
                                    </button>
                                </form>
                                <form action="{{ route('guru.attendance.reject', $att->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menolak pengajuan ini? Status absensi akan diubah menjadi alpa.');">
                                    @csrf
                                    <button type="submit" style="background: #ef4444; color: white; border: none; padding: 0.35rem 0.5rem; border-radius: 0.375rem; font-size: 1rem; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center;" title="Tolak">
                                        <i class='bx bx-x'></i>
                                    </button>
                                </form>
                            </div>
                        @else
                            <span style="color: var(--text-muted); font-size: 0.875rem;">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 2.5rem; color: var(--text-muted);">
                        <i class='bx bx-user-x' style="font-size: 3rem; opacity: 0.2; margin-bottom: 0.5rem; display: block;"></i>
                        Belum ada data absensi hari ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Riwayat Kehadiran Mingguan -->
<h3 class="mb-4" style="font-size: 1.25rem; font-weight: 600; color: var(--text-primary);">Riwayat Kehadiran (Per Minggu Pengajaran)</h3>

@forelse($groupedByWeek as $weekLabel => $weeklyAttendances)
<div class="card mb-4">
    <details class="group" {{ $loop->first ? 'open' : '' }}>
        <summary class="flex justify-between items-center cursor-pointer list-none" style="padding: 0.5rem 0; font-weight: 600; color: var(--text-primary); border-bottom: 1px solid transparent;">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <i class='bx bx-calendar' style="color: var(--primary);"></i> {{ $weekLabel }}
                <span style="background: var(--gold-subtle); color: var(--royal-gold-hover); border: 1px solid var(--gold-border); padding: 0.15rem 0.6rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 700;">{{ count($weeklyAttendances) }} Absen</span>
            </div>
            <i class='bx bx-chevron-down transition-transform group-open:rotate-180'></i>
        </summary>
        
        <div class="mt-4" style="overflow-x: auto; border-top: 1px solid var(--border); padding-top: 1rem;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border); background-color: rgba(0,0,0,0.02);">
                        <th style="padding: 0.75rem; font-weight: 600; color: var(--text-muted);">Tanggal</th>
                        <th style="padding: 0.75rem; font-weight: 600; color: var(--text-muted);">NIS</th>
                        <th style="padding: 0.75rem; font-weight: 600; color: var(--text-muted);">Nama Siswa</th>
                        <th style="padding: 0.75rem; font-weight: 600; color: var(--text-muted);">Waktu</th>
                        <th style="padding: 0.75rem; font-weight: 600; color: var(--text-muted);">Status</th>
                        <th style="padding: 0.75rem; font-weight: 600; color: var(--text-muted);">Ket/Bukti</th>
                        <th style="padding: 0.75rem; font-weight: 600; color: var(--text-muted);">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($weeklyAttendances as $att)
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 0.75rem; color: var(--text-muted);">{{ \Carbon\Carbon::parse($att->date)->translatedFormat('l, d M') }}</td>
                        <td style="padding: 0.75rem; font-family: monospace; color: var(--text-muted);">{{ $att->user->id_siswa ?? '-' }}</td>
                        <td style="padding: 0.75rem; color: var(--text-primary);">{{ $att->user->name }}</td>
                        <td style="padding: 0.75rem; color: var(--text-muted);">{{ $att->check_in }}</td>
                        <td style="padding: 0.75rem;">
                            @php
                                $st = strtolower($att->status);
                                $style = $statusStyles[$st] ?? ['bg' => 'rgba(107, 114, 128, 0.1)', 'color' => '#6b7280', 'icon' => 'bx-info-circle', 'label' => ucfirst($st)];
                            @endphp
                            <div style="display: inline-flex; align-items: center; gap: 0.25rem; color: {{ $style['color'] }}; font-size: 0.875rem; font-weight: 600;">
                                <i class='bx {{ $style['icon'] }}'></i> {{ $style['label'] }}
                            </div>
                            @if(($st == 'izin' || $st == 'sakit') && $att->is_approved === null)
                                <div style="font-size: 0.7rem; color: #f59e0b; margin-top: 0.15rem;"><i class='bx bx-time'></i> Menunggu Validasi</div>
                            @elseif(($st == 'izin' || $st == 'sakit') && $att->is_approved == 1)
                                <div style="font-size: 0.7rem; color: #10b981; margin-top: 0.15rem;"><i class='bx bx-check'></i> Disetujui</div>
                            @endif
                        </td>
                        <td style="padding: 0.75rem;">
                            @if($att->bukti_gambar)
                                <a href="{{ asset('storage/' . $att->bukti_gambar) }}" target="_blank" style="color: var(--primary); text-decoration: none; font-size: 1rem;" title="Lihat Bukti">
                                    <i class='bx bx-image'></i>
                                </a>
                            @endif
                            @if($att->keterangan)
                                <i class='bx bx-comment-detail' style="color: var(--text-muted); font-size: 1rem; cursor: help;" title="{{ $att->keterangan }}"></i>
                            @endif
                        </td>
                        <td style="padding: 0.75rem;">
                            @if(($st == 'izin' || $st == 'sakit') && $att->is_approved === null)
                                <div style="display: flex; gap: 0.25rem;">
                                    <form action="{{ route('guru.attendance.approve', $att->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" style="background: #10b981; color: white; border: none; padding: 0.25rem 0.35rem; border-radius: 0.25rem; font-size: 0.875rem; cursor: pointer;" title="Setujui">
                                            <i class='bx bx-check'></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('guru.attendance.reject', $att->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menolak pengajuan ini? Status akan diubah menjadi alpa.');">
                                        @csrf
                                        <button type="submit" style="background: #ef4444; color: white; border: none; padding: 0.25rem 0.35rem; border-radius: 0.25rem; font-size: 0.875rem; cursor: pointer;" title="Tolak">
                                            <i class='bx bx-x'></i>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span style="color: var(--text-muted); font-size: 0.875rem;">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </details>
</div>
@empty
<div class="card" style="text-align: center; padding: 3rem; color: var(--text-muted);">
    <i class='bx bx-history' style="font-size: 3rem; opacity: 0.2; margin-bottom: 1rem;"></i>
    <p>Belum ada riwayat absensi pada periode pengajaran mana pun.</p>
</div>
@endforelse

<style>
    /* Styling for Details/Summary Accordion */
    details > summary::-webkit-details-marker {
        display: none;
    }
    .group-open\:rotate-180 {
        transform: rotate(180deg);
    }
    .transition-transform {
        transition: transform 0.2s ease-in-out;
    }
</style>
@endsection
