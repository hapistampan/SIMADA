@extends('layouts.app')
@section('title', 'Perhitungan SPK SMART Multi-Tier')

@section('content')
<!-- Header & Action Buttons -->
<div class="card mb-6" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h3 style="font-size: 1.25rem; font-weight: 700; display: flex; align-items: center; gap: 0.5rem;">
            <i class='bx bxs-award' style="color: var(--royal-gold);"></i> Sistem Pendukung Keputusan (SMART)
        </h3>
        <p style="color: var(--text-muted); font-size: 0.875rem; margin-top: 0.25rem;">
            Perhitungan ranking bertingkat: <strong>Juara Kelas</strong>, <strong>Juara Jurusan</strong>, <strong>Juara Angkatan</strong>, dan <strong>Juara Umum Calon Lulusan (Khusus Kelas 12)</strong>.
            @if($totalRawScores > 0)
                <span class="badge badge-success" style="margin-left: 0.5rem;">
                    <i class='bx bx-check-circle'></i> {{ $totalRawScores }} Data Nilai Sinkron
                </span>
            @endif
        </p>
    </div>
    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center;">
        <button type="button" class="btn btn-success" onclick="document.getElementById('modalImportExcel').style.display='flex'">
            <i class='bx bx-upload'></i> Import Excel Nilai
        </button>

        <form action="{{ route('admin.smart.calculate') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-gold">
                <i class='bx bx-play-circle'></i> Hitung &amp; Ranking Ulang
            </button>
        </form>

        @if($results->isNotEmpty())
        <button class="btn btn-secondary" onclick="window.print()">
            <i class='bx bx-printer'></i> Cetak Laporan
        </button>
        <form action="{{ route('admin.smart.reset') }}" method="POST" onsubmit="return confirm('Yakin ingin mereset/menghapus seluruh hasil ranking?');">
            @csrf
            <button type="submit" class="btn" style="background: var(--danger-subtle); color: var(--danger); border: 1px solid var(--danger-border);">
                <i class='bx bx-trash'></i> Reset
            </button>
        </form>
        @endif
    </div>
</div>

<!-- Highlight Stat Cards -->
@if($results->isNotEmpty())
<div class="stats-grid mb-6">
    <!-- Juara Umum Kelas 12 -->
    <div class="card" style="border-left: 4px solid var(--royal-gold);">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <div>
                <p style="font-size: 0.78rem; font-weight: 700; color: var(--royal-gold-hover); text-transform: uppercase; letter-spacing: 0.05em; margin: 0;">
                    👑 Juara Umum Calon Lulusan (Kls 12)
                </p>
                <h4 style="font-size: 1.15rem; font-weight: 700; margin: 0.35rem 0 0 0; color: var(--text-main);">
                    {{ $topJuaraUmum?->user?->name ?? '-' }}
                </h4>
                <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0.2rem 0 0 0;">
                    {{ $topJuaraUmum ? $topJuaraUmum->kelas . ' (' . $topJuaraUmum->jurusan . ')' : '' }} &bull; Skor: <strong>{{ $topJuaraUmum ? $topJuaraUmum->final_score : '-' }}</strong>
                </p>
            </div>
            <div style="font-size: 2.25rem; color: var(--royal-gold);"><i class='bx bxs-crown'></i></div>
        </div>
    </div>

    <!-- Total Calon Lulusan -->
    <div class="card" style="border-left: 4px solid var(--primary-navy);">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <div>
                <p style="font-size: 0.78rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin: 0;">Calon Lulusan BKK</p>
                <h4 style="font-size: 1.5rem; font-weight: 800; margin: 0.25rem 0 0 0; color: var(--text-main);">{{ $totalKelas12 }} Siswa</h4>
                <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0.2rem 0 0 0;">Kelas XII AKL &amp; XII TMI</p>
            </div>
            <div style="font-size: 2.25rem; color: var(--primary);"><i class='bx bxs-graduation'></i></div>
        </div>
    </div>

    <!-- Total Siswa Terhitung -->
    <div class="card" style="border-left: 4px solid var(--success);">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <div>
                <p style="font-size: 0.78rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin: 0;">Total Siswa Dinilai</p>
                <h4 style="font-size: 1.5rem; font-weight: 800; margin: 0.25rem 0 0 0; color: var(--success);">{{ $totalAllRanked }} Siswa</h4>
                <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0.2rem 0 0 0;">Tingkat 10, 11, dan 12 Terpisah</p>
            </div>
            <div style="font-size: 2.25rem; color: var(--success);"><i class='bx bxs-user-check'></i></div>
        </div>
    </div>
</div>
@endif

<!-- Tab Navigasi Multi-Tier -->
<div class="card mb-6" style="padding: 1rem 1.25rem;">
    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; border-bottom: 1px solid var(--border); padding-bottom: 0.85rem; margin-bottom: 0.85rem;">
        <!-- Tab 1: Juara Umum Kelas 12 -->
        <a href="{{ route('admin.smart', ['tab' => 'juara_umum']) }}" 
           class="btn {{ $activeTab === 'juara_umum' ? 'btn-gold' : 'btn-secondary' }}">
            🏆 Juara Umum Calon Lulusan (Khusus Kelas 12)
        </a>

        <!-- Tab 2: Per Tingkat / Angkatan -->
        <a href="{{ route('admin.smart', ['tab' => 'tingkat', 'tingkat' => $selectedTingkat]) }}" 
           class="btn {{ $activeTab === 'tingkat' ? 'btn-primary' : 'btn-secondary' }}">
            🎓 Ranking Per Angkatan (10 / 11 / 12)
        </a>

        <!-- Tab 3: Per Jurusan -->
        <a href="{{ route('admin.smart', ['tab' => 'jurusan', 'tingkat' => $selectedTingkat, 'jurusan' => $selectedJurusan]) }}" 
           class="btn {{ $activeTab === 'jurusan' ? 'btn-primary' : 'btn-secondary' }}">
            🛠️ Ranking Per Jurusan (AKL / TMI)
        </a>

        <!-- Tab 4: Per Kelas -->
        <a href="{{ route('admin.smart', ['tab' => 'kelas', 'kelas' => $selectedKelas]) }}" 
           class="btn {{ $activeTab === 'kelas' ? 'btn-success' : 'btn-secondary' }}">
            🏫 Ranking Per Kelas (Juara Kelas 1-20)
        </a>
    </div>

    <!-- Filter Bar Dinamis sesuai Tab -->
    <form method="GET" action="{{ route('admin.smart') }}" style="display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap;">
        <input type="hidden" name="tab" value="{{ $activeTab }}">

        @if($activeTab === 'juara_umum')
            <span style="font-size: 0.875rem; color: var(--royal-gold-hover); font-weight: 600; display: flex; align-items: center; gap: 0.35rem;">
                <i class='bx bx-info-circle'></i> Menampilkan 120 siswa Kelas XII (AKL &amp; TMI) diurutkan berdasarkan Skor SMART untuk Penuntun Karir &amp; BKK.
            </span>
        @elseif($activeTab === 'tingkat')
            <label style="font-weight: 600; font-size: 0.875rem; color: var(--text-muted);">Pilih Angkatan:</label>
            <div style="display: flex; gap: 0.35rem;">
                @foreach(['10' => 'Kelas 10', '11' => 'Kelas 11', '12' => 'Kelas 12'] as $tKey => $tLabel)
                    <button type="submit" name="tingkat" value="{{ $tKey }}" 
                            class="btn {{ $selectedTingkat == $tKey ? 'btn-primary' : 'btn-secondary' }}">
                        {{ $tLabel }}
                    </button>
                @endforeach
            </div>
        @elseif($activeTab === 'jurusan')
            <label style="font-weight: 600; font-size: 0.875rem; color: var(--text-muted);">Pilih Angkatan:</label>
            <select name="tingkat" class="form-control" style="width: auto; min-width: 130px;" onchange="this.form.submit()">
                <option value="10" {{ $selectedTingkat == '10' ? 'selected' : '' }}>Kelas 10</option>
                <option value="11" {{ $selectedTingkat == '11' ? 'selected' : '' }}>Kelas 11</option>
                <option value="12" {{ $selectedTingkat == '12' ? 'selected' : '' }}>Kelas 12</option>
            </select>

            <label style="font-weight: 600; font-size: 0.875rem; color: var(--text-muted);">Pilih Jurusan:</label>
            <div style="display: flex; gap: 0.35rem;">
                <button type="submit" name="jurusan" value="AKL" class="btn {{ $selectedJurusan == 'AKL' ? 'btn-gold' : 'btn-secondary' }}">
                    Akuntansi (AKL)
                </button>
                <button type="submit" name="jurusan" value="TMI" class="btn {{ $selectedJurusan == 'TMI' ? 'btn-gold' : 'btn-secondary' }}">
                    Teknik Mesin (TMI)
                </button>
            </div>
        @elseif($activeTab === 'kelas')
            <label style="font-weight: 600; font-size: 0.875rem; color: var(--text-muted);">Pilih Kelas:</label>
            <select name="kelas" class="form-control" style="width: auto; min-width: 180px;" onchange="this.form.submit()">
                @foreach($kelasList as $k)
                    <option value="{{ $k }}" {{ $selectedKelas == $k ? 'selected' : '' }}>Kelas {{ $k }}</option>
                @endforeach
            </select>
        @endif
    </form>
</div>

<!-- Tabel Hasil SMART -->
@if($results->isNotEmpty())
<div class="card">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border); background: var(--surface);">
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted); width: 90px;">Peringkat</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted); width: 120px;">NIS</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Nama Siswa</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Kelas</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted); width: 100px;">Jurusan</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted); text-align: right; width: 120px;">Skor SMART</th>
                    @if($activeTab === 'juara_umum')
                        <th style="padding: 1rem; font-weight: 600; color: var(--text-muted); min-width: 280px;">Rekomendasi Jenjang Karir / BKK</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($results as $res)
                @php
                    // Tentukan ranking badge sesuai tab
                    if ($activeTab === 'juara_umum') {
                        $displayRank = $res->rank_juara_umum ?? $res->rank;
                    } elseif ($activeTab === 'tingkat') {
                        $displayRank = $res->rank_tingkat ?? $res->rank;
                    } elseif ($activeTab === 'jurusan') {
                        $displayRank = $res->rank_jurusan_tingkat ?? $res->rank;
                    } elseif ($activeTab === 'kelas') {
                        $displayRank = $res->rank_kelas ?? $res->rank;
                    } else {
                        $displayRank = $res->rank;
                    }
                @endphp
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 1rem; font-weight: 700;">
                        @if($displayRank == 1)
                            <span style="background: rgba(245, 158, 11, 0.2); color: #b45309; padding: 4px 10px; border-radius: 9999px; font-weight: 800;">🥇 #1</span>
                        @elseif($displayRank == 2)
                            <span style="background: rgba(156, 163, 175, 0.2); color: #374151; padding: 4px 10px; border-radius: 9999px; font-weight: 800;">🥈 #2</span>
                        @elseif($displayRank == 3)
                            <span style="background: rgba(180, 83, 9, 0.2); color: #78350f; padding: 4px 10px; border-radius: 9999px; font-weight: 800;">🥉 #3</span>
                        @else
                            <span style="color: var(--text-muted); font-size: 0.95rem;">#{{ $displayRank }}</span>
                        @endif
                    </td>
                    <td style="padding: 1rem; font-family: monospace; color: var(--text-muted);">{{ $res->user?->id_siswa ?? '-' }}</td>
                    <td style="padding: 1rem; font-weight: 600;">
                        {{ $res->user?->name ?? '-' }}
                        @if($activeTab === 'juara_umum' && $displayRank <= 3)
                            <span style="margin-left: 0.35rem; font-size: 0.75rem; background: #fef3c7; color: #92400e; padding: 1px 6px; border-radius: 4px; font-weight: 600;">Juara Umum</span>
                        @endif
                    </td>
                    <td style="padding: 1rem; color: var(--text-muted); font-weight: 500;">{{ $res->kelas ?? ($res->user?->kelas?->nama_kelas ?? '-') }}</td>
                    <td style="padding: 1rem;">
                        <span class="badge {{ $res->jurusan === 'AKL' ? 'badge-gold' : 'badge-success' }}">
                            {{ $res->jurusan }}
                        </span>
                    </td>
                    <td style="padding: 1rem; font-weight: 800; font-size: 1.05rem; text-align: right; color: var(--text-main);">
                        {{ number_format($res->final_score, 2) }}
                    </td>
                    @if($activeTab === 'juara_umum')
                        <td style="padding: 1rem;">
                            @php
                                $rek = $res->rekomendasi_karir ?? 'Program Kesiapan Kerja BKK';
                                if (str_contains($rek, 'Prioritas Utama')) {
                                    $bgBadge = 'var(--gold-subtle)';
                                    $colBadge = 'var(--royal-gold-hover)';
                                    $icon = 'bx-star';
                                } elseif (str_contains($rek, 'Industri Mitra') || str_contains($rek, 'DUDI')) {
                                    $bgBadge = 'var(--navy-subtle)';
                                    $colBadge = 'var(--primary-navy)';
                                    $icon = 'bx-briefcase-alt-2';
                                } elseif (str_contains($rek, 'Studi Lanjut') || str_contains($rek, 'Perguruan Tinggi')) {
                                    $bgBadge = 'var(--success-subtle)';
                                    $colBadge = 'var(--success)';
                                    $icon = 'bx-book-reader';
                                } else {
                                    $bgBadge = 'rgba(107, 114, 128, 0.12)';
                                    $colBadge = '#374151';
                                    $icon = 'bx-check-shield';
                                }
                            @endphp
                            <span style="background: {{ $bgBadge }}; color: {{ $colBadge }}; padding: 4px 10px; border-radius: 8px; font-size: 0.8rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.35rem;">
                                <i class='bx {{ $icon }}'></i> {{ $rek }}
                            </span>
                            <div style="margin-top: 0.4rem;">
                                <button type="button"
                                        onclick='openAdminBkkModal(@json($res->user_id), @json($res->user?->name ?? "Siswa"))'
                                        class="btn btn-secondary"
                                        style="font-size: 0.75rem; padding: 0.25rem 0.6rem;">
                                    <i class='bx bx-sparkles'></i> Konsultan BKK AI
                                </button>
                            </div>
                        </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
<div class="card" style="text-align: center; padding: 3rem;">
    <i class='bx bx-calculator' style="font-size: 4rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
    <h3 style="font-size: 1.25rem;">Belum Ada Hasil Perhitungan</h3>
    <p style="color: var(--text-muted); margin-top: 0.5rem; max-width: 500px; margin-left: auto; margin-right: auto;">
        Klik tombol <strong>"Hitung & Ranking Ulang"</strong> untuk memproses nilai siswa ke dalam perhitungan multi-tier (Juara Umum Kelas 12, Per Tingkat, Per Jurusan, dan Per Kelas).
    </p>
    <div style="margin-top: 1.5rem; display: flex; justify-content: center; gap: 0.75rem;">
        <button type="button" class="btn" style="background: #10b981; color: white;" onclick="document.getElementById('modalImportExcel').style.display='flex'">
            <i class='bx bx-upload'></i> Import Excel Data Nilai
        </button>
        <form action="{{ route('admin.smart.calculate') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class='bx bx-play-circle'></i> Hitung Sekarang
            </button>
        </form>
    </div>
</div>
@endif

<!-- Modal Import Excel -->
<div id="modalImportExcel" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 12px; width: 100%; max-width: 520px; padding: 1.75rem; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
            <h3 style="font-size: 1.15rem; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                <i class='bx bxs-file-import' style="color: #10b981;"></i> Import Excel "Data Nilai Fix.xlsx"
            </h3>
            <button type="button" onclick="document.getElementById('modalImportExcel').style.display='none'" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-muted);">&times;</button>
        </div>

        <form action="{{ route('admin.smart.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-weight: 600; font-size: 0.875rem; margin-bottom: 0.5rem;">Pilih File Excel (.xlsx, .xls)</label>
                <input type="file" name="excel_file" accept=".xlsx,.xls,.csv" required class="form-control" style="width: 100%;">
                <small style="color: var(--text-muted); display: block; margin-top: 0.35rem;">
                    Multi-sheet didukung otomatis (semua kelas: X.1 AKL, X.2 TMI, dll). Sistem akan mengekstrak NIS, Nama, Rata-Rata, Kehadiran (%), dan Prestasi (Poin).
                </small>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; font-size: 0.875rem; margin-bottom: 0.5rem;">Tahun Ajaran</label>
                <input type="text" name="tahun_ajaran" value="2026/2027" class="form-control" style="width: 100%;">
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                <button type="button" class="btn" style="background: var(--surface); border: 1px solid var(--border);" onclick="document.getElementById('modalImportExcel').style.display='none'">
                    Batal
                </button>
                <button type="submit" class="btn" style="background: #10b981; color: white;">
                    <i class='bx bx-upload'></i> Mulai Import
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konsultan Karir BKK AI (Admin) -->
<div id="modalAdminBkk" style="display: none; position: fixed; inset: 0; background: rgba(6, 15, 31, 0.55); z-index: 9999; align-items: center; justify-content: center; padding: 1rem;">
    <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 12px; width: 100%; max-width: 620px; max-height: 88vh; overflow-y: auto; padding: 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); padding-bottom: 0.75rem; margin-bottom: 1rem;">
            <h3 id="adminBkkTitle" style="font-size: 1.05rem; font-weight: 700; margin: 0;">Konsultan Karir BKK AI</h3>
            <button type="button" onclick="document.getElementById('modalAdminBkk').style.display='none'" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-muted);">&times;</button>
        </div>
        <div id="adminBkkContent" style="font-size: 0.875rem; line-height: 1.65;"></div>
        <small id="adminBkkMeta" style="display: block; margin-top: 0.75rem; color: var(--text-muted);"></small>
    </div>
</div>

<script>
    async function openAdminBkkModal(userId, studentName) {
        const modal = document.getElementById('modalAdminBkk');
        const title = document.getElementById('adminBkkTitle');
        const content = document.getElementById('adminBkkContent');
        const meta = document.getElementById('adminBkkMeta');

        title.textContent = `Konsultan Karir BKK AI — ${studentName}`;
        content.textContent = 'Menyusun rekomendasi karir & DUDI berbasis mapel kejuruan, sertifikat, dan skor SMART...';
        meta.textContent = '';
        modal.style.display = 'flex';

        try {
            const res = await fetch(`{{ url('/ai/bkk/recommend') }}/${userId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            const payload = await res.json();
            if (res.ok && payload.success) {
                content.innerHTML = typeof formatAiMarkdown === 'function'
                    ? formatAiMarkdown(payload.advice || '')
                    : (payload.advice || '');
                meta.textContent = `Sumber: ${payload.provider}`;
            } else {
                content.textContent = payload.message || 'Gagal memuat analisis BKK.';
            }
        } catch (err) {
            content.textContent = 'Terjadi gangguan jaringan saat memuat rekomendasi BKK.';
        }
    }
</script>
@endsection
