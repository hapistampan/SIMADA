@extends('layouts.app')
@section('title', 'Data Absensi Siswa')

@section('content')
<div class="mb-6 flex justify-between items-center flex-wrap gap-4">
    <div>
        <h2 class="text-2xl font-bold" style="color: var(--text-primary);">Data Absensi Siswa</h2>
        <p style="color: var(--text-muted); font-size: 0.875rem;">Pantau kehadiran siswa berdasarkan kelas dan waktu.</p>
    </div>
    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'guru')
    <a href="{{ route('admin.attendance.qr') ?? '#' }}" class="btn btn-gold">
        <i class='bx bx-qr-scan' style="font-size: 1.25rem;"></i> Generate QR Absen
    </a>
    @endif
</div>

<div class="card mb-6" style="padding: 1rem 1.25rem;">
    <form method="GET" action="{{ route('admin.attendance') }}" style="display: flex; gap: 0.75rem; align-items: flex-end; flex-wrap: wrap;">
        <div style="min-width: 180px;">
            <label class="form-label" for="filter-date" style="font-size: 0.8rem; font-weight: 600;">Tanggal</label>
            <select id="filter-date" name="date" class="form-input">
                <option value="">Semua Tanggal</option>
                @foreach($availableDates ?? [] as $d)
                    <option value="{{ $d }}" {{ ($selectedDate ?? '') === $d ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::parse($d)->translatedFormat('d M Y') }} ({{ $d }})
                    </option>
                @endforeach
            </select>
        </div>
        <div style="min-width: 200px;">
            <label class="form-label" for="filter-kelas" style="font-size: 0.8rem; font-weight: 600;">Kelas</label>
            <select id="filter-kelas" name="kelas_id" class="form-input">
                <option value="">Semua Kelas</option>
                @foreach($kelasList ?? [] as $kls)
                    <option value="{{ $kls->id }}" {{ (string) ($selectedKelasId ?? '') === (string) $kls->id ? 'selected' : '' }}>
                        {{ $kls->nama_kelas }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">
            <i class='bx bx-filter-alt'></i> Filter
        </button>
        <a href="{{ route('admin.attendance') }}" class="btn btn-secondary">
            Tanggal Terbaru
        </a>
        @if(!$showingAll)
        <a href="{{ route('admin.attendance', ['show_all' => 1, 'date' => '', 'kelas_id' => $selectedKelasId]) }}" class="btn btn-secondary">
            Tampilkan Semua
        </a>
        @endif
    </form>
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

@forelse($groupedByClass as $className => $attendances)
<div class="card mb-6" style="border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
    <div style="background-color: var(--border-light, #f8fafc); border-bottom: 1px solid var(--border); padding: 1.25rem 1.5rem; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 0.5rem;">
            <i class='bx bx-buildings'></i> Kelas: {{ $className }}
        </h3>
        <span style="background: var(--surface); color: var(--text-muted); padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.875rem; font-weight: 600; border: 1px solid var(--border);">
            {{ count($attendances) }} Data Absensi
        </span>
    </div>
    
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.95rem;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border); background-color: var(--surface);">
                    <th style="padding: 1rem 1.5rem; font-weight: 600; color: var(--text-muted);">Siswa</th>
                    <th style="padding: 1rem 1.5rem; font-weight: 600; color: var(--text-muted);">Tanggal</th>
                    <th style="padding: 1rem 1.5rem; font-weight: 600; color: var(--text-muted);">Keterangan Waktu</th>
                    <th style="padding: 1rem 1.5rem; font-weight: 600; color: var(--text-muted);">Status Kehadiran</th>
                    <th style="padding: 1rem 1.5rem; font-weight: 600; color: var(--text-muted);">Lampiran / Ket</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attendances as $att)
                <tr style="border-bottom: 1px solid var(--border); transition: background-color 0.2s; background-color: var(--surface);">
                    <td style="padding: 1rem 1.5rem;">
                        <div style="font-weight: 600; color: var(--text-primary);">{{ $att->user?->name ?? '-' }}</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted); font-family: monospace;">NIS: {{ $att->user?->id_siswa ?? '-' }}</div>
                    </td>
                    <td style="padding: 1rem 1.5rem; color: var(--text-primary); font-weight: 500;">
                        {{ \Carbon\Carbon::parse($att->date)->translatedFormat('d M Y') }}
                    </td>
                    <td style="padding: 1rem 1.5rem; color: var(--text-muted);">
                        @if($att->check_in)
                            <div style="display: flex; align-items: center; gap: 0.35rem;">
                                <i class='bx bx-time' style="color: var(--primary);"></i> 
                                <span style="font-weight: 500;">{{ \Carbon\Carbon::parse($att->check_in)->format('H:i') }} WIB</span>
                            </div>
                        @else
                            <span style="color: var(--text-muted); font-style: italic;">-</span>
                        @endif
                    </td>
                    <td style="padding: 1rem 1.5rem;">
                        @php
                            $st = strtolower($att->status);
                            $style = $statusStyles[$st] ?? ['bg' => 'rgba(107, 114, 128, 0.1)', 'color' => '#6b7280', 'icon' => 'bx-info-circle', 'label' => ucfirst($st)];
                        @endphp
                        <div style="display: inline-flex; align-items: center; gap: 0.35rem; background: {{ $style['bg'] }}; color: {{ $style['color'] }}; padding: 0.35rem 0.85rem; border-radius: 2rem; font-size: 0.875rem; font-weight: 600; border: 1px solid {{ str_replace('0.1', '0.2', $style['bg']) }};">
                            <i class='bx {{ $style['icon'] }}'></i> {{ $style['label'] }}
                        </div>
                    </td>
                    <td style="padding: 1rem 1.5rem;">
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
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@empty
<div class="card" style="text-align: center; padding: 4rem 2rem; color: var(--text-muted); border-radius: 1rem; border: 1px dashed var(--border);">
    <i class='bx bx-history' style="font-size: 4rem; opacity: 0.2; margin-bottom: 1rem; color: var(--primary);"></i>
    <h3 style="font-size: 1.25rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem;">Belum ada data absensi</h3>
    <p>Data absensi akan muncul di sini setelah siswa melakukan scan QR code.</p>
</div>
@endforelse

@endsection
