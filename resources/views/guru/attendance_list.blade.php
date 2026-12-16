@extends('layouts.app')
@section('title', 'Data Absensi - ' . $kelas->nama_kelas . ' - ' . $formattedDate)

@section('content')
<div class="mb-6 flex justify-between items-center flex-wrap gap-4">
    <div>
        <a href="{{ route('guru.attendance.dates', $kelas->id) }}" style="color: var(--primary); text-decoration: none; font-size: 0.875rem; display: inline-flex; align-items: center; gap: 0.25rem; margin-bottom: 0.5rem;">
            <i class='bx bx-arrow-back'></i> Kembali ke Pilih Tanggal
        </a>
        <h2 class="text-2xl font-bold" style="color: var(--text-primary);">Data Absensi: {{ $kelas->nama_kelas }}</h2>
        <p style="color: var(--text-muted); font-size: 0.875rem;">Tanggal: {{ $formattedDate }}</p>
    </div>
    
    <div style="display: flex; gap: 1rem;">
        <a href="{{ route('guru.attendance.export', ['class_id' => $kelas->id, 'date' => $date]) }}" class="btn" style="background-color: #10b981; color: white; padding: 0.75rem 1.5rem; border-radius: 0.5rem; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; text-decoration: none; box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2);">
            <i class='bx bx-spreadsheet' style="font-size: 1.5rem;"></i> Cetak Excel
        </a>
        @if($date == date('Y-m-d'))
        <a href="{{ route('guru.scan') }}" class="btn" style="background-color: var(--primary); color: white; padding: 0.75rem 1.5rem; border-radius: 0.5rem; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; text-decoration: none; box-shadow: var(--shadow-sm);">
            <i class='bx bx-scan' style="font-size: 1.5rem;"></i> Buka Scanner
        </a>
        @endif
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

<div class="card mb-8">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border); background-color: rgba(0,0,0,0.02);">
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">NIS</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Nama Siswa</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Waktu Check-in</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Status</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Ket / Bukti</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $att)
                <tr style="border-bottom: 1px solid var(--border); transition: background-color 0.2s;">
                    <td style="padding: 1rem; font-family: monospace; color: var(--text-muted);">{{ $att->user->id_siswa ?? '-' }}</td>
                    <td style="padding: 1rem; font-weight: 500; color: var(--text-primary);">{{ $att->user->name }}</td>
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
                    <td colspan="6" style="text-align: center; padding: 2.5rem; color: var(--text-muted);">
                        <i class='bx bx-user-x' style="font-size: 3rem; opacity: 0.2; margin-bottom: 0.5rem; display: block;"></i>
                        Belum ada data absensi untuk tanggal ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
