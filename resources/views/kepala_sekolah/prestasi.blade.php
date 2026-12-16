@extends('layouts.app')
@section('title', 'Laporan Prestasi Siswa')

@section('content')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 1rem;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1.25rem;
        box-shadow: var(--shadow-sm);
        transition: transform var(--transition-normal), box-shadow var(--transition-normal);
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }
    
    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
    }
    
    .stat-details h3 {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-main);
        line-height: 1.2;
    }
    
    .stat-details p {
        color: var(--text-muted);
        font-size: 0.875rem;
        font-weight: 500;
    }

    .badge-tier {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.65rem;
        border-radius: 9999px;
        font-size: 0.775rem;
        font-weight: 600;
    }

    .badge-gold {
        background: rgba(245, 158, 11, 0.15);
        color: #b45309;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }

    .badge-silver {
        background: rgba(148, 163, 184, 0.2);
        color: #475569;
        border: 1px solid rgba(148, 163, 184, 0.3);
    }

    .badge-bronze {
        background: rgba(217, 119, 6, 0.15);
        color: #9a3412;
        border: 1px solid rgba(217, 119, 6, 0.3);
    }

    .badge-participant {
        background: rgba(100, 116, 139, 0.12);
        color: #64748b;
        border: 1px solid rgba(100, 116, 139, 0.25);
    }

    .badge-nasional {
        background: var(--gold-subtle);
        color: var(--royal-gold-hover);
        border: 1px solid var(--gold-border);
    }

    .badge-provinsi {
        background: var(--navy-subtle);
        color: var(--primary-navy);
        border: 1px solid rgba(10, 30, 57, 0.16);
    }

    .badge-sekolah {
        background: var(--success-subtle);
        color: var(--success);
        border: 1px solid var(--success-border);
    }
</style>

<!-- Header & Breadcrumb -->
<div class="card mb-6" style="border-left: 4px solid var(--royal-gold);">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h3 style="font-size: 1.5rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.25rem; display: flex; align-items: center; gap: 0.5rem;">
                <i class='bx bx-award' style="color: #b45309;"></i> Laporan Prestasi Siswa
            </h3>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin: 0;">Rekapitulasi pencapaian prestasi akademik dan non-akademik siswa yang berkontribusi pada penilaian SMART.</p>
        </div>
        <div>
            <a href="{{ route('kepala_sekolah.prestasi.print', request()->all()) }}" target="_blank" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 600; padding: 0.65rem 1.25rem;">
                <i class='bx bx-printer'></i> Cetak Laporan Prestasi
            </a>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(180, 83, 9, 0.1); color: #b45309;">
            <i class='bx bx-trophy'></i>
        </div>
        <div class="stat-details">
            <h3>{{ $totalPrestasi }}</h3>
            <p>Total Seluruh Prestasi</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: var(--secondary);">
            <i class='bx bx-medal'></i>
        </div>
        <div class="stat-details">
            <h3>{{ $totalNonAkademik }}</h3>
            <p>Prestasi Non-Akademik</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: var(--navy-subtle); color: var(--primary-navy); border: 1px solid rgba(10, 30, 57, 0.16);">
            <i class='bx bx-book-reader'></i>
        </div>
        <div class="stat-details">
            <h3>{{ $totalAkademik }}</h3>
            <p>Prestasi Akademik</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1); color: var(--warning);">
            <i class='bx bx-user-check'></i>
        </div>
        <div class="stat-details">
            <h3>{{ $totalSiswaBerprestasi }}</h3>
            <p>Siswa Peraih Prestasi</p>
        </div>
    </div>
</div>

<!-- Filter Box -->
<div class="card mb-6" style="background: var(--surface);">
    <form method="GET" action="{{ route('kepala_sekolah.prestasi') }}">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) auto; gap: 1rem; align-items: end;">
            <div>
                <label style="font-size: 0.825rem; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 0.35rem;">Filter Kelas</label>
                <select name="kelas_id" class="form-control" style="width: 100%; padding: 0.55rem 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border); background: var(--surface); color: var(--text-main);">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }} ({{ $k->jurusan->kode_jurusan ?? '-' }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="font-size: 0.825rem; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 0.35rem;">Kategori Prestasi</label>
                <select name="type" class="form-control" style="width: 100%; padding: 0.55rem 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border); background: var(--surface); color: var(--text-main);">
                    <option value="">Semua Kategori</option>
                    <option value="non-akademik" {{ $type == 'non-akademik' ? 'selected' : '' }}>Non-Akademik</option>
                    <option value="akademik" {{ $type == 'akademik' ? 'selected' : '' }}>Akademik</option>
                </select>
            </div>

            <div>
                <label style="font-size: 0.825rem; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 0.35rem;">Tingkat Kejuaraan</label>
                <select name="tingkat" class="form-control" style="width: 100%; padding: 0.55rem 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border); background: var(--surface); color: var(--text-main);">
                    <option value="">Semua Tingkat</option>
                    <option value="Nasional / Internasional" {{ $tingkat == 'Nasional / Internasional' ? 'selected' : '' }}>Nasional / Internasional</option>
                    <option value="Provinsi / Kota" {{ $tingkat == 'Provinsi / Kota' ? 'selected' : '' }}>Provinsi / Kota</option>
                    <option value="Sekolah / Kecamatan" {{ $tingkat == 'Sekolah / Kecamatan' ? 'selected' : '' }}>Sekolah / Kecamatan</option>
                </select>
            </div>

            <div>
                <label style="font-size: 0.825rem; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 0.35rem;">Cari Prestasi / Siswa</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Nama siswa, judul..." class="form-control" style="width: 100%; padding: 0.55rem 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border); background: var(--surface); color: var(--text-main);">
            </div>

            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary" style="padding: 0.55rem 1rem; border-radius: 0.5rem; display: inline-flex; align-items: center; gap: 0.35rem;">
                    <i class='bx bx-filter-alt'></i> Filter
                </button>
                @if($kelasId || $type || $tingkat || $search)
                    <a href="{{ route('kepala_sekolah.prestasi') }}" class="btn" style="padding: 0.55rem 0.85rem; border-radius: 0.5rem; background: var(--border); color: var(--text-main); text-decoration: none;">
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

<!-- Table Prestasi -->
<div class="card" style="padding: 0; overflow: hidden; border-radius: 1rem;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: rgba(0, 0, 0, 0.02); border-bottom: 1px solid var(--border); color: var(--text-muted); font-size: 0.85rem;">
                    <th style="padding: 1rem 1.25rem; font-weight: 600;">No</th>
                    <th style="padding: 1rem 1.25rem; font-weight: 600;">Siswa</th>
                    <th style="padding: 1rem 1.25rem; font-weight: 600;">Judul Prestasi / Kejuaraan</th>
                    <th style="padding: 1rem 1.25rem; font-weight: 600;">Kategori</th>
                    <th style="padding: 1rem 1.25rem; font-weight: 600;">Tingkat</th>
                    <th style="padding: 1rem 1.25rem; font-weight: 600;">Peringkat</th>
                    <th style="padding: 1rem 1.25rem; font-weight: 600; text-align: center;">Poin SMART</th>
                    <th style="padding: 1rem 1.25rem; font-weight: 600;">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($certificates as $idx => $cert)
                    @php
                        $tLower = strtolower($cert->tingkat_lomba ?? $cert->tingkat_prestasi ?? '');
                        if (str_contains($tLower, 'nasional') || str_contains($tLower, 'internasional')) {
                            $tBadge = 'badge-nasional';
                            $tIcon = 'bx-crown';
                        } elseif (str_contains($tLower, 'provinsi') || str_contains($tLower, 'kota')) {
                            $tBadge = 'badge-provinsi';
                            $tIcon = 'bx-medal';
                        } else {
                            $tBadge = 'badge-sekolah';
                            $tIcon = 'bx-flag';
                        }

                        $pLower = strtolower($cert->peringkat_juara ?? $cert->peringkat ?? '');
                        if (str_contains($pLower, 'juara 1') || str_contains($pLower, 'emas')) {
                            $pBadge = 'badge-gold';
                            $pIcon = 'bxs-trophy';
                        } elseif (str_contains($pLower, 'juara 2') || str_contains($pLower, 'perak')) {
                            $pBadge = 'badge-silver';
                            $pIcon = 'bxs-medal';
                        } elseif (str_contains($pLower, 'juara 3') || str_contains($pLower, 'perunggu')) {
                            $pBadge = 'badge-bronze';
                            $pIcon = 'bx-award';
                        } else {
                            $pBadge = 'badge-participant';
                            $pIcon = 'bx-certification';
                        }
                    @endphp
                    <tr style="border-bottom: 1px solid var(--border); font-size: 0.9rem; transition: background 0.15s;" onmouseover="this.style.background='rgba(0,0,0,0.015)'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 1rem 1.25rem; color: var(--text-muted); font-size: 0.85rem;">
                            {{ $certificates->firstItem() + $idx }}
                        </td>
                        <td style="padding: 1rem 1.25rem;">
                            <div style="font-weight: 600; color: var(--text-main);">
                                <a href="{{ route('rapor.siswa', $cert->siswa_id) }}" style="color: inherit; text-decoration: none;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='inherit'">
                                    {{ $cert->siswa?->name ?? 'Siswa #'.$cert->siswa_id }}
                                </a>
                            </div>
                            <div style="font-size: 0.8rem; color: var(--text-muted); display: flex; align-items: center; gap: 0.5rem; margin-top: 0.15rem;">
                                <span>{{ $cert->siswa?->kelas?->nama_kelas ?? 'Tanpa Kelas' }}</span>
                                <span>•</span>
                                <span>NIS: {{ $cert->siswa?->id_siswa ?? '-' }}</span>
                            </div>
                        </td>
                        <td style="padding: 1rem 1.25rem;">
                            <div style="font-weight: 600; color: var(--text-main); margin-bottom: 0.2rem;">
                                {{ $cert->title ?? $cert->description }}
                            </div>
                            <div style="font-size: 0.775rem; color: var(--text-muted);">
                                Kode: <span style="font-family: monospace;">{{ $cert->certificate_code }}</span>
                            </div>
                        </td>
                        <td style="padding: 1rem 1.25rem;">
                            @if($cert->type === 'non-akademik')
                                <span style="background: rgba(16, 185, 129, 0.1); color: var(--secondary); padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.775rem; font-weight: 600;">
                                    Non-Akademik
                                </span>
                            @else
                                <span style="background: rgba(79, 70, 229, 0.1); color: var(--primary); padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.775rem; font-weight: 600;">
                                    Akademik
                                </span>
                            @endif
                        </td>
                        <td style="padding: 1rem 1.25rem;">
                            <span class="badge-tier {{ $tBadge }}">
                                <i class='bx {{ $tIcon }}'></i> {{ $cert->tingkat_lomba ?? $cert->tingkat_prestasi ?? 'Sekolah/Kecamatan' }}
                            </span>
                        </td>
                        <td style="padding: 1rem 1.25rem;">
                            <span class="badge-tier {{ $pBadge }}">
                                <i class='bx {{ $pIcon }}'></i> {{ $cert->peringkat_juara ?? $cert->peringkat ?? 'Juara / Prestasi' }}
                            </span>
                        </td>
                        <td style="padding: 1rem 1.25rem; text-align: center;">
                            <span style="font-weight: 700; color: #d97706; background: rgba(245, 158, 11, 0.1); padding: 0.25rem 0.6rem; border-radius: 0.4rem; font-size: 0.85rem;">
                                {{ $cert->poin ?? $cert->point ?? $cert->calculated_score }} Poin
                            </span>
                        </td>
                        <td style="padding: 1rem 1.25rem; color: var(--text-muted); font-size: 0.85rem;">
                            {{ \Carbon\Carbon::parse($cert->issued_at)->translatedFormat('d M Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 3rem 1rem; color: var(--text-muted);">
                            <i class='bx bx-award' style="font-size: 3rem; opacity: 0.3; margin-bottom: 0.5rem; display: block;"></i>
                            Tidak ada data prestasi yang sesuai dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($certificates->hasPages())
        <div style="padding: 1.25rem; border-top: 1px solid var(--border); display: flex; justify-content: center;">
            {{ $certificates->links() }}
        </div>
    @endif
</div>
@endsection
