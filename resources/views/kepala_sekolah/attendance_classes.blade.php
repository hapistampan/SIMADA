@extends('layouts.app')
@section('title', 'Pilih Kelas - Riwayat Absensi')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold" style="color: var(--text-primary);">Riwayat Absensi Siswa</h2>
    <p style="color: var(--text-muted); font-size: 0.875rem;">Pilih kelas untuk melihat riwayat absensi.</p>
</div>

<div class="grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
    @forelse($kelas as $k)
    <a href="{{ route('kepala_sekolah.attendance.dates', $k->id) }}" class="card" style="text-decoration: none; display: flex; align-items: center; gap: 1rem; padding: 1.5rem; transition: transform 0.2s, box-shadow 0.2s;">
        <div style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 1rem; border-radius: 0.75rem;">
            <i class='bx bx-building' style="font-size: 2rem;"></i>
        </div>
        <div>
            <h3 style="font-size: 1.25rem; font-weight: 600; color: var(--text-primary); margin: 0;">{{ $k->nama_kelas }}</h3>
            <p style="color: var(--text-muted); font-size: 0.875rem; margin: 0.25rem 0 0 0;">{{ $k->jurusan->nama_jurusan ?? '-' }}</p>
        </div>
        <div style="margin-left: auto; color: var(--text-muted);">
            <i class='bx bx-chevron-right' style="font-size: 1.5rem;"></i>
        </div>
    </a>
    @empty
    <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: var(--text-muted);">
        <i class='bx bx-info-circle' style="font-size: 3rem; opacity: 0.2; margin-bottom: 1rem;"></i>
        <p>Belum ada data kelas yang terdaftar.</p>
    </div>
    @endforelse
</div>

<style>
    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
</style>
@endsection
