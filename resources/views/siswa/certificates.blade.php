@extends('layouts.app')

@section('title', 'Sertifikat & Prestasi')

@section('content')
@php
    $totalPrestasiPoints = 0;
    if ($certificates->count() > 0) {
        $calcMethod = \App\Models\Setting::where('key', 'prestasi_calc_method')->value('value') ?? 'highest';
        $scores = $certificates->map(fn($c) => (int) $c->calculated_score);
        $totalPrestasiPoints = ($calcMethod == 'highest') ? $scores->max() : min(100, $scores->sum());
    }
@endphp

<div class="dashboard-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="stat-card" style="background: var(--surface); border: 1px solid var(--border); border-radius: 1rem; padding: 1.5rem; display: flex; align-items: center; gap: 1.25rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        <div class="stat-icon" style="background: var(--navy-subtle); color: var(--primary-navy); border: 1px solid rgba(10, 30, 57, 0.16); width: 52px; height: 52px; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; font-size: 1.75rem;">
            <i class='bx bx-award'></i>
        </div>
        <div class="stat-info">
            <h3 style="font-size: 1.75rem; font-weight: 800; color: var(--text-primary); margin: 0;">{{ $certificates->count() }}</h3>
            <p style="color: var(--text-muted); font-size: 0.875rem; margin: 0.25rem 0 0 0;">Total Prestasi / Sertifikat</p>
        </div>
    </div>

    <div class="stat-card" style="background: var(--surface); border: 1px solid var(--border); border-radius: 1rem; padding: 1.5rem; display: flex; align-items: center; gap: 1.25rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1); color: #d97706; width: 52px; height: 52px; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; font-size: 1.75rem;">
            <i class='bx bx-trophy'></i>
        </div>
        <div class="stat-info">
            <h3 style="font-size: 1.75rem; font-weight: 800; color: #d97706; margin: 0;">{{ $totalPrestasiPoints }} <span style="font-size: 1rem; font-weight: 600; color: var(--text-muted);">Poin</span></h3>
            <p style="color: var(--text-muted); font-size: 0.875rem; margin: 0.25rem 0 0 0;">Total Poin Prestasi SMART</p>
        </div>
    </div>
</div>

<div class="card" style="border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
    <div style="background-color: rgba(0, 0, 0, 0.02); border-bottom: 1px solid var(--border); padding: 1.25rem 1.5rem; display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 0.5rem;">
            <i class='bx bx-list-check' style="font-size: 1.25rem; color: var(--text-muted);"></i>
            <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary); margin: 0;">Daftar Prestasi & Sertifikat Anda</h3>
        </div>
        <span style="font-size: 0.85rem; color: var(--text-muted);">Acuan skor berpedoman pada standar SPK SMART</span>
    </div>
    <div class="card-body" style="padding: 1.5rem;">
        @if($certificates->count() > 0)
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.5rem;">
                @foreach($certificates as $cert)
                    @php
                        $score = $cert->calculated_score;
                        $tingkat = $cert->tingkat_prestasi ?? 'Sekolah / Kecamatan';

                        $peringkatLabel = $cert->peringkat;
                        if (!$peringkatLabel && $cert->description) {
                            if (preg_match('/Peringkat:\s*([^\-]+)/i', $cert->description, $m)) {
                                $peringkatLabel = trim($m[1]);
                            }
                        }
                        if (!$peringkatLabel) {
                            $peringkatLabel = 'Juara / Prestasi';
                        }

                        $tLower = strtolower($tingkat);
                        if (str_contains($tLower, 'nasional') || str_contains($tLower, 'internasional')) {
                            $tStyle = 'background: rgba(245, 158, 11, 0.12); color: #b45309; border: 1px solid rgba(245, 158, 11, 0.3);';
                            $tIcon = 'bx-crown';
                        } elseif (str_contains($tLower, 'provinsi') || str_contains($tLower, 'kota') || str_contains($tLower, 'kabupaten')) {
                            $tStyle = 'background: var(--navy-subtle); color: var(--primary-navy); border: 1px solid rgba(10, 30, 57, 0.2);';
                            $tIcon = 'bx-medal';
                        } else {
                            $tStyle = 'background: rgba(16, 185, 129, 0.12); color: #047857; border: 1px solid rgba(16, 185, 129, 0.3);';
                            $tIcon = 'bx-flag';
                        }

                        $pLower = strtolower($peringkatLabel);
                        if (str_contains($pLower, 'juara 1') || str_contains($pLower, 'emas')) {
                            $pBadge = 'background: rgba(234, 179, 8, 0.15); color: #a16207;';
                        } elseif (str_contains($pLower, 'juara 2') || str_contains($pLower, 'perak')) {
                            $pBadge = 'background: rgba(148, 163, 184, 0.2); color: #475569;';
                        } elseif (str_contains($pLower, 'juara 3') || str_contains($pLower, 'perunggu')) {
                            $pBadge = 'background: rgba(217, 119, 6, 0.15); color: #9a3412;';
                        } else {
                            $pBadge = 'background: rgba(100, 116, 139, 0.1); color: #64748b;';
                        }
                    @endphp
                    <div style="border: 1px solid var(--border); border-radius: 0.75rem; overflow: hidden; background: var(--surface); transition: transform 0.2s; display: flex; flex-direction: column;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                        <div style="padding: 1.5rem; text-align: center; border-bottom: 1px solid var(--border); background: var(--surface-hover, #f8fafc);">
                            <i class='bx {{ $tIcon }}' style="font-size: 3rem; color: var(--primary); margin-bottom: 0.75rem;"></i>
                            <h4 style="margin-bottom: 0.5rem; font-weight: 700; color: var(--text-primary); font-size: 1.1rem;">
                                {{ $cert->tingkat_prestasi ?? ($cert->title ?: 'Prestasi') }}
                            </h4>
                            <div style="display: flex; justify-content: center; gap: 0.5rem; flex-wrap: wrap;">
                                <span style="{{ $tStyle }} padding: 0.25rem 0.75rem; border-radius: 2rem; font-size: 0.775rem; font-weight: 600;">
                                    {{ $cert->tingkat_prestasi ?: 'Non-Akademik' }}
                                </span>
                                <span style="{{ $pBadge }} padding: 0.25rem 0.75rem; border-radius: 2rem; font-size: 0.775rem; font-weight: 700;">
                                    {{ $peringkatLabel }}
                                </span>
                            </div>
                        </div>
                        <div style="padding: 1.25rem; font-size: 0.9rem; flex: 1; display: flex; flex-direction: column;">
                            @if($cert->description)
                            <div style="margin-bottom: 1rem; color: var(--text-muted); text-align: center; font-style: italic; background: rgba(0,0,0,0.02); padding: 0.5rem 0.75rem; border-radius: 0.5rem;">
                                "{{ $cert->description }}"
                            </div>
                            @endif
                            
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; border-bottom: 1px dashed var(--border); padding-bottom: 0.5rem;">
                                <span style="color: var(--text-muted);">Tanggal:</span>
                                <strong>{{ \Carbon\Carbon::parse($cert->issued_at)->format('d M Y') }}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; border-bottom: 1px dashed var(--border); padding-bottom: 0.5rem;">
                                <span style="color: var(--text-muted);">Dicatat oleh:</span>
                                <strong>{{ $cert->guru->name }}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; border-bottom: 1px dashed var(--border); padding-bottom: 0.5rem;">
                                <span style="color: var(--text-muted);">Poin SMART:</span>
                                <strong style="color: var(--primary); font-size: 1rem;">+{{ $score }} Poin</strong>
                            </div>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; margin-top: auto;">
                                @if($cert->bukti_gambar)
                                    <a href="{{ asset('storage/' . $cert->bukti_gambar) }}" target="_blank" class="btn" style="background-color: var(--surface); color: var(--primary); border: 1px solid var(--primary); display: flex; justify-content: center; align-items: center; gap: 0.5rem; border-radius: 0.5rem; padding: 0.5rem; font-weight: 600;">
                                        <i class='bx bx-image-alt'></i> Bukti
                                    </a>
                                @else
                                    <button disabled class="btn" style="background-color: rgba(0,0,0,0.05); color: var(--text-muted); display: flex; justify-content: center; align-items: center; gap: 0.5rem; border-radius: 0.5rem; padding: 0.5rem; border: 1px solid var(--border); cursor: not-allowed;">
                                        <i class='bx bx-image-alt'></i> No File
                                    </button>
                                @endif
                                
                                <a href="{{ route('siswa.certificates.print', $cert->id) }}" target="_blank" class="btn btn-primary" style="display: flex; justify-content: center; align-items: center; gap: 0.5rem; border-radius: 0.5rem; padding: 0.5rem; font-weight: 600;">
                                    <i class='bx bx-printer'></i> Cetak
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 4rem 1rem;">
                <i class='bx bx-trophy' style="font-size: 4rem; color: var(--text-muted); opacity: 0.3; margin-bottom: 1rem;"></i>
                <h4 style="font-weight: 600; color: var(--text-primary);">Belum ada data prestasi</h4>
                <p style="color: var(--text-muted);">Sistem belum mencatat sertifikat penghargaan atau prestasi apapun untuk Anda.</p>
            </div>
        @endif
    </div>
</div>
@endsection
