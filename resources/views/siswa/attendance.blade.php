@extends('layouts.app')
@section('title', 'Riwayat Absensi')

@section('content')
<div class="card mb-4" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h3 style="font-size: 1.25rem; font-weight: 600;">Riwayat Absensi</h3>
        <p style="color: var(--text-muted); font-size: 0.875rem;">Catatan kehadiran Anda</p>
    </div>
    <a href="{{ route('siswa.attendance.request') }}" class="btn" style="background-color: var(--warning); color: white; padding: 0.5rem 1rem; border-radius: 0.5rem; font-weight: 600; text-decoration: none; font-size: 0.875rem; box-shadow: 0 2px 4px rgba(245, 158, 11, 0.2);">
        <i class='bx bx-edit-alt'></i> Ajukan Izin / Sakit
    </a>
</div>

@php
    $statusStyles = [
        'hadir' => ['bg' => 'rgba(21, 128, 61, 0.1)', 'color' => '#15803d', 'icon' => 'bx-check-circle', 'label' => 'Hadir'],
        'terlambat' => ['bg' => 'rgba(180, 83, 9, 0.1)', 'color' => '#b45309', 'icon' => 'bx-time-five', 'label' => 'Terlambat'],
        'izin' => ['bg' => 'rgba(10, 30, 57, 0.08)', 'color' => '#0A1E39', 'icon' => 'bx-envelope', 'label' => 'Izin'],
        'sakit' => ['bg' => 'rgba(213, 164, 58, 0.12)', 'color' => '#B88926', 'icon' => 'bx-plus-medical', 'label' => 'Sakit'],
        'alfa' => ['bg' => 'rgba(220, 38, 38, 0.1)', 'color' => '#dc2626', 'icon' => 'bx-x-circle', 'label' => 'Alfa'],
        'alpa' => ['bg' => 'rgba(220, 38, 38, 0.1)', 'color' => '#dc2626', 'icon' => 'bx-x-circle', 'label' => 'Alpa'],
    ];
@endphp

<div class="card" style="box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); border-radius: 1rem; overflow: hidden;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.95rem;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border); background-color: rgba(0,0,0,0.02);">
                    <th style="padding: 1rem 1.5rem; font-weight: 600; color: var(--text-muted);">Tanggal</th>
                    <th style="padding: 1rem 1.5rem; font-weight: 600; color: var(--text-muted);">Keterangan Waktu</th>
                    <th style="padding: 1rem 1.5rem; font-weight: 600; color: var(--text-muted);">Status Kehadiran</th>
                    <th style="padding: 1rem 1.5rem; font-weight: 600; color: var(--text-muted);">Lampiran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $absen)
                <tr style="border-bottom: 1px solid var(--border); transition: background-color 0.2s;">
                    <td style="padding: 1rem 1.5rem; font-weight: 500; color: var(--text-primary);">{{ \Carbon\Carbon::parse($absen->date)->translatedFormat('l, d F Y') }}</td>
                    <td style="padding: 1rem 1.5rem; color: var(--text-muted);">
                        @if($absen->check_in)
                            <div style="display: flex; align-items: center; gap: 0.35rem;">
                                <i class='bx bx-time' style="color: var(--primary);"></i> 
                                <span style="font-weight: 500;">{{ \Carbon\Carbon::parse($absen->check_in)->format('H:i') }} WIB</span>
                            </div>
                        @else
                            <span style="color: var(--text-muted); font-style: italic;">-</span>
                        @endif
                    </td>
                    <td style="padding: 1rem 1.5rem;">
                        @php
                            $st = strtolower($absen->status);
                            $style = $statusStyles[$st] ?? ['bg' => 'rgba(107, 114, 128, 0.1)', 'color' => '#6b7280', 'icon' => 'bx-info-circle', 'label' => ucfirst($st)];
                        @endphp
                        <div style="display: inline-flex; align-items: center; gap: 0.35rem; background: {{ $style['bg'] }}; color: {{ $style['color'] }}; padding: 0.35rem 0.85rem; border-radius: 2rem; font-size: 0.875rem; font-weight: 600; border: 1px solid {{ str_replace('0.1', '0.2', $style['bg']) }};">
                            <i class='bx {{ $style['icon'] }}'></i> {{ $style['label'] }}
                        </div>
                        @if(($st == 'izin' || $st == 'sakit') && $absen->is_approved === null)
                            <div style="font-size: 0.75rem; color: #f59e0b; margin-top: 0.25rem;"><i class='bx bx-time'></i> Menunggu Validasi</div>
                        @elseif(($st == 'izin' || $st == 'sakit') && $absen->is_approved == 1)
                            <div style="font-size: 0.75rem; color: #10b981; margin-top: 0.25rem;"><i class='bx bx-check'></i> Disetujui</div>
                        @endif
                    </td>
                    <td style="padding: 1rem 1.5rem;">
                        @if($absen->bukti_gambar)
                            <a href="{{ asset('storage/' . $absen->bukti_gambar) }}" target="_blank" style="color: var(--primary); text-decoration: none; display: inline-flex; align-items: center; gap: 0.25rem; font-size: 0.875rem; font-weight: 500;">
                                <i class='bx bx-link-external'></i> Lihat Bukti
                            </a>
                            @if($absen->keterangan)
                                <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem; max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $absen->keterangan }}">
                                    {{ $absen->keterangan }}
                                </div>
                            @endif
                        @else
                            <span style="color: var(--text-muted); font-size: 0.875rem;">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 4rem 2rem; color: var(--text-muted);">
                        <i class='bx bx-history' style="font-size: 4rem; opacity: 0.2; margin-bottom: 1rem; color: var(--primary);"></i>
                        <h3 style="font-size: 1.25rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem;">Belum ada riwayat absensi</h3>
                        <p>Silakan minta guru untuk memindai Kartu Pelajar Anda, atau ajukan Izin/Sakit mandiri.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
