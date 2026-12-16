@extends('layouts.app')
@section('title', 'Pilih Tanggal - Absensi Kelas ' . $kelas->nama_kelas)

@section('content')
<div class="mb-6 flex justify-between items-center flex-wrap gap-4">
    <div>
        <a href="{{ route('guru.attendance') }}" style="color: var(--primary); text-decoration: none; font-size: 0.875rem; display: inline-flex; align-items: center; gap: 0.25rem; margin-bottom: 0.5rem;">
            <i class='bx bx-arrow-back'></i> Kembali ke Daftar Kelas
        </a>
        <h2 class="text-2xl font-bold" style="color: var(--text-primary);">Riwayat Absensi: {{ $kelas->nama_kelas }}</h2>
        <p style="color: var(--text-muted); font-size: 0.875rem;">Pilih tanggal untuk melihat data absensi.</p>
    </div>
</div>

<div class="grid" style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem; align-items: start;">
    <!-- Form Pemilihan Tanggal Custom -->
    <div class="card">
        <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary); margin-bottom: 1rem; border-bottom: 1px solid var(--border); padding-bottom: 0.75rem;">Cari Tanggal</h3>
        
        <form id="dateForm" onsubmit="event.preventDefault(); goToDate();">
            <div class="form-group mb-4">
                <label for="selected_date" style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; font-weight: 500; color: var(--text-muted);">Pilih Tanggal</label>
                <input type="date" id="selected_date" class="form-control" required max="{{ date('Y-m-d') }}" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem; background: var(--bg-primary); color: var(--text-primary);">
            </div>
            <button type="submit" class="btn" style="width: 100%; background: var(--primary); color: white; padding: 0.75rem; border-radius: 0.5rem; border: none; font-weight: 600; cursor: pointer;">
                Lihat Absensi
            </button>
        </form>
    </div>

    <!-- Daftar Tanggal Tersedia -->
    <div class="card">
        <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary); margin-bottom: 1rem; border-bottom: 1px solid var(--border); padding-bottom: 0.75rem;">Riwayat Tanggal Tersedia</h3>
        
        @if($availableDates->isEmpty())
            <div style="text-align: center; padding: 2rem; color: var(--text-muted);">
                <i class='bx bx-calendar-x' style="font-size: 3rem; opacity: 0.2; margin-bottom: 0.5rem;"></i>
                <p>Belum ada data absensi untuk kelas ini.</p>
            </div>
        @else
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;">
                @foreach($availableDates as $dateRecord)
                    @php
                        $dateStr = $dateRecord->date;
                        $formattedDate = \Carbon\Carbon::parse($dateStr)->translatedFormat('l, d F Y');
                    @endphp
                    <a href="{{ route('guru.attendance.list', ['class_id' => $kelas->id, 'date' => $dateStr]) }}" style="display: block; padding: 1rem; border: 1px solid var(--border); border-radius: 0.5rem; text-decoration: none; color: var(--text-primary); transition: all 0.2s;">
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <i class='bx bx-calendar' style="color: var(--primary); font-size: 1.25rem;"></i>
                            <span style="font-weight: 500;">{{ $formattedDate }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>

<script>
    function goToDate() {
        const dateStr = document.getElementById('selected_date').value;
        if(dateStr) {
            const classId = "{{ $kelas->id }}";
            // Construct URL dynamically
            const url = "{{ route('guru.attendance.list', ['class_id' => ':class_id', 'date' => ':date']) }}"
                .replace(':class_id', classId)
                .replace(':date', dateStr);
            window.location.href = url;
        }
    }
</script>

<style>
    .card a:hover {
        background: var(--gold-subtle);
        border-color: var(--royal-gold);
    }
</style>
@endsection
