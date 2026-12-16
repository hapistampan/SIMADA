@extends('layouts.app')

@section('title', 'Manajemen Prestasi Siswa')

@section('content')
<!-- Card Panduan Acuan Skor -->
<div class="card mb-6" style="border-radius: 0.75rem; overflow: hidden; box-shadow: var(--shadow-sm); border: 1px solid var(--border); background: var(--surface);">
    <div style="padding: 1.25rem 1.5rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; border-bottom: 1px solid var(--border);">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <div style="background: #b45309; color: white; width: 42px; height: 42px; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center;">
                <i class='bx bx-award' style="font-size: 1.6rem;"></i>
            </div>
            <div>
                <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-primary); margin: 0;">Tabel Acuan Skor Sertifikat & Prestasi</h3>
                <p style="color: var(--text-muted); font-size: 0.825rem; margin: 0.2rem 0 0 0;">Standar pembobotan poin otomatis untuk Kriteria Prestasi pada Sistem Penunjang Keputusan (SMART)</p>
            </div>
        </div>
        <button type="button" onclick="toggleRubricDetails()" id="btnToggleRubric" class="btn" style="background: white; border: 1px solid var(--border); font-size: 0.85rem; font-weight: 600; padding: 0.4rem 0.85rem; border-radius: 0.5rem; display: inline-flex; align-items: center; gap: 0.4rem; cursor: pointer;">
            <i class='bx bx-info-circle' style="color: var(--primary);"></i> <span id="toggleRubricText">Sembunyikan Rincian</span>
        </button>
    </div>

    <!-- Rubric Grid -->
    <div id="rubricGridContainer" style="padding: 1.25rem 1.5rem;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1rem;">
            <!-- Nasional / Internasional -->
            <div style="background: var(--surface); border: 1px solid rgba(245, 158, 11, 0.25); border-radius: 0.75rem; padding: 1rem; border-left: 4px solid #f59e0b; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                    <span style="font-weight: 700; font-size: 0.95rem; color: #b45309; display: flex; align-items: center; gap: 0.4rem;">
                        <i class='bx bxs-crown'></i> Nasional / Internasional
                    </span>
                    <span style="font-size: 0.75rem; background: rgba(245, 158, 11, 0.1); color: #d97706; padding: 0.2rem 0.5rem; border-radius: 1rem; font-weight: 600;">Tier 1</span>
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.4rem; font-size: 0.85rem;">
                    <div style="display: flex; justify-content: space-between; padding: 0.25rem 0.5rem; background: rgba(0,0,0,0.02); border-radius: 0.35rem;">
                        <span>Juara 1 / Emas</span>
                        <strong style="color: #d97706;">100 Poin</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 0.25rem 0.5rem; border-radius: 0.35rem;">
                        <span>Juara 2 / Perak</span>
                        <strong style="color: #d97706;">90 Poin</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 0.25rem 0.5rem; background: rgba(0,0,0,0.02); border-radius: 0.35rem;">
                        <span>Juara 3 / Perunggu</span>
                        <strong style="color: #d97706;">80 Poin</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 0.25rem 0.5rem; border-radius: 0.35rem;">
                        <span>Peserta / Partisipan</span>
                        <strong style="color: #d97706;">50 Poin</strong>
                    </div>
                </div>
            </div>

            <!-- Provinsi / Kota -->
            <div style="background: var(--surface); border: 1px solid rgba(10, 30, 57, 0.25); border-radius: 0.75rem; padding: 1rem; border-left: 4px solid var(--primary-navy); box-shadow: var(--shadow-xs);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                    <span style="font-weight: 700; font-size: 0.95rem; color: var(--text-main); display: flex; align-items: center; gap: 0.4rem;">
                        <i class='bx bxs-medal' style="color: var(--royal-gold);"></i> Provinsi / Kota / Kab.
                    </span>
                    <span class="badge badge-navy">Tier 2</span>
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.4rem; font-size: 0.85rem;">
                    <div style="display: flex; justify-content: space-between; padding: 0.25rem 0.5rem; background: var(--surface-hover); border-radius: 0.35rem;">
                        <span>Juara 1</span>
                        <strong style="color: var(--text-main);">75 Poin</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 0.25rem 0.5rem; border-radius: 0.35rem;">
                        <span>Juara 2</span>
                        <strong style="color: var(--text-main);">65 Poin</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 0.25rem 0.5rem; background: var(--surface-hover); border-radius: 0.35rem;">
                        <span>Juara 3</span>
                        <strong style="color: var(--text-main);">55 Poin</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 0.25rem 0.5rem; border-radius: 0.35rem;">
                        <span>Peserta / Partisipan</span>
                        <strong style="color: var(--text-main);">35 Poin</strong>
                    </div>
                </div>
            </div>

            <!-- Sekolah / Kecamatan -->
            <div style="background: var(--surface); border: 1px solid rgba(16, 185, 129, 0.25); border-radius: 0.75rem; padding: 1rem; border-left: 4px solid #10b981; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                    <span style="font-weight: 700; font-size: 0.95rem; color: #047857; display: flex; align-items: center; gap: 0.4rem;">
                        <i class='bx bxs-flag-alt'></i> Sekolah / Kecamatan
                    </span>
                    <span style="font-size: 0.75rem; background: rgba(16, 185, 129, 0.1); color: #059669; padding: 0.2rem 0.5rem; border-radius: 1rem; font-weight: 600;">Tier 3</span>
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.4rem; font-size: 0.85rem;">
                    <div style="display: flex; justify-content: space-between; padding: 0.25rem 0.5rem; background: rgba(0,0,0,0.02); border-radius: 0.35rem;">
                        <span>Juara 1</span>
                        <strong style="color: #059669;">50 Poin</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 0.25rem 0.5rem; border-radius: 0.35rem;">
                        <span>Juara 2</span>
                        <strong style="color: #059669;">40 Poin</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 0.25rem 0.5rem; background: rgba(0,0,0,0.02); border-radius: 0.35rem;">
                        <span>Juara 3</span>
                        <strong style="color: #059669;">30 Poin</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 0.25rem 0.5rem; border-radius: 0.35rem;">
                        <span>Peserta / Partisipan</span>
                        <strong style="color: #059669;">20 Poin</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Card Form Input Prestasi -->
<div class="card mb-6" style="border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
    <div style="background-color: var(--warm-ivory); border-bottom: 1px solid var(--border); padding: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
        <div style="background: var(--deep-navy); border: 1px solid var(--gold-border); color: var(--royal-gold); padding: 0.75rem; border-radius: 0.75rem; display: flex;">
            <i class='bx bx-trophy' style="font-size: 1.5rem;"></i>
        </div>
        <div>
            <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem;">Input Prestasi Non-Akademik Siswa</h3>
            <p style="color: var(--text-muted); font-size: 0.875rem; margin: 0;">Pilih tingkatan lomba dan capaian peringkat siswa. Nilai poin SMART otomatis terkalkulasi bilangan bulat.</p>
        </div>
    </div>
    
    <div style="padding: 1.5rem;">
        <form action="{{ route('guru.certificates.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" value="non-akademik">
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
                <div class="form-group">
                    <label style="font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem; display: block;">Pilih Siswa <span style="color: var(--danger);">*</span></label>
                    <select name="siswa_id" class="form-input" required style="width: 100%; border-radius: 0.5rem;">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($groupedStudents as $kelas => $students)
                            <optgroup label="Kelas: {{ $kelas }}">
                                @foreach($students as $siswa)
                                    <option value="{{ $siswa->id }}">{{ $siswa->name }} ({{ $kelas }})</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label style="font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem; display: block;">Tingkatan Prestasi <span style="color: var(--danger);">*</span></label>
                    <select name="tingkat_prestasi" id="tingkatPrestasiSelect" class="form-input" required style="width: 100%; border-radius: 0.5rem;" onchange="updateEstimatedScore()">
                        <option value="">-- Pilih Tingkatan --</option>
                        <option value="Nasional / Internasional">Nasional / Internasional</option>
                        <option value="Provinsi / Kota">Provinsi / Kota / Kabupaten</option>
                        <option value="Sekolah / Kecamatan">Sekolah / Kecamatan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label style="font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem; display: block;">Peringkat / Capaian <span style="color: var(--danger);">*</span></label>
                    <select name="peringkat" id="peringkatSelect" class="form-input" required style="width: 100%; border-radius: 0.5rem;" onchange="updateEstimatedScore()">
                        <option value="">-- Pilih Capaian Peringkat --</option>
                        <option value="Juara 1">Juara 1 / Emas</option>
                        <option value="Juara 2">Juara 2 / Perak</option>
                        <option value="Juara 3">Juara 3 / Perunggu</option>
                        <option value="Peserta">Peserta / Partisipan</option>
                    </select>
                </div>
            </div>

            <!-- Box Preview Poin Real-Time -->
            <div id="pointPreviewContainer" style="background: var(--primary-subtle); border: 1.5px dashed var(--primary); border-radius: 0.5rem; padding: 1rem 1.25rem; margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                <div style="display: flex; align-items: center; gap: 0.85rem;">
                    <div id="scoreIconWrapper" style="width: 40px; height: 40px; border-radius: 0.375rem; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
                        <i class='bx bx-check-circle'></i>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; text-transform: uppercase; font-weight: 700; color: var(--text-muted); letter-spacing: 0.5px;">Kalkulasi Poin SMART Otomatis</div>
                        <div style="font-size: 0.85rem; color: var(--text-primary); font-weight: 500;">
                            Skor yang akan dicatat: 
                            <strong id="previewTingkatLabel" style="color: var(--primary);">-</strong> &bull; 
                            <strong id="previewPeringkatLabel" style="color: var(--primary);">-</strong>
                        </div>
                    </div>
                </div>
                <div style="display: flex; align-items: baseline; gap: 0.35rem; background: var(--surface); padding: 0.5rem 1.25rem; border-radius: 0.75rem; border: 1px solid var(--border); box-shadow: 0 2px 4px rgba(0,0,0,0.03);">
                    <span id="previewScoreValue" style="font-size: 1.85rem; font-weight: 800; color: var(--primary); line-height: 1;">0</span>
                    <span style="font-size: 0.9rem; font-weight: 700; color: var(--text-muted);">Poin</span>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div class="form-group">
                    <label style="font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem; display: block;">Deskripsi / Nama Perlombaan (Opsional)</label>
                    <textarea name="description" id="certificateDescriptionInput" class="form-input" rows="2" placeholder="Contoh: Lomba Futsal Tingkat Kota, Olimpiade Sains Nasional (OSN), Debat Bahasa Inggris, dll" style="width: 100%; border-radius: 0.5rem; resize: vertical;"></textarea>
                    <small style="color: var(--text-muted); font-size: 0.8rem; margin-top: 0.25rem; display: block;">Berfungsi sebagai arsip dokumentasi nama lomba atau kegiatan yang diikuti siswa.</small>
                </div>
                <div class="form-group">
                    <label style="font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem; display: block;">Tanggal Diterbitkan <span style="color: var(--danger);">*</span></label>
                    <input type="date" name="issued_at" id="certificateIssuedAtInput" class="form-input" required value="{{ date('Y-m-d') }}" style="width: 100%; border-radius: 0.5rem;">
                    <small style="color: var(--text-muted); font-size: 0.8rem; margin-top: 0.25rem; display: block;">Tanggal tertera pada sertifikat / piagam.</small>
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <div class="form-group">
                    <label style="font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem; display: block;">Upload Bukti Validitas (Wajib) <span style="color: var(--danger);">*</span></label>
                    <div style="display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap;">
                        <input type="file" name="bukti_gambar" id="certificateFileInput" class="form-input" accept="image/jpeg,image/png,image/jpg,image/webp" required style="flex: 1; min-width: 240px; border-radius: 0.5rem; padding: 0.5rem; background: var(--bg-color);">
                        <button type="button" id="btnScanCertAi" onclick="scanCertificateWithAi()" class="btn btn-gold" style="white-space: nowrap; display: inline-flex; align-items: center; gap: 0.4rem;">
                            <i class='bx bx-scan'></i> Auto-Scan AI
                        </button>
                    </div>
                    <div id="aiCertScanStatus" style="display: none; margin-top: 0.6rem; padding: 0.65rem 0.9rem; border-radius: 0.5rem; font-size: 0.825rem;"></div>
                    <small style="color: var(--text-muted); font-size: 0.8rem; margin-top: 0.25rem; display: block;">Format yang didukung: JPG, PNG, WEBP. Maks 2MB. Klik <strong>Auto-Scan AI</strong> untuk mengisi tingkat, peringkat &amp; nama lomba otomatis.</small>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; margin-top: 1rem; border-top: 1px solid var(--border); padding-top: 1.5rem;">
                <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem; border-radius: 0.5rem; font-weight: 600; display: flex; align-items: center; gap: 0.5rem;">
                    <i class='bx bx-save'></i> Simpan Data Prestasi
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Card Riwayat Prestasi Diterbitkan -->
<div class="card" style="border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
    <div style="background-color: rgba(0, 0, 0, 0.02); border-bottom: 1px solid var(--border); padding: 1.25rem 1.5rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
        <div style="display: flex; align-items: center; gap: 0.5rem;">
            <i class='bx bx-history' style="font-size: 1.25rem; color: var(--text-muted);"></i>
            <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary); margin: 0;">Riwayat Prestasi Diterbitkan</h3>
        </div>
        <span style="font-size: 0.85rem; color: var(--text-muted);">Total: <strong>{{ $certificates->count() }} data</strong></span>
    </div>
    
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.95rem;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border); background-color: var(--surface);">
                    <th style="padding: 1rem 1.25rem; font-weight: 600; color: var(--text-muted); width: 110px;">Tanggal</th>
                    <th style="padding: 1rem 1.25rem; font-weight: 600; color: var(--text-muted);">Nama Siswa</th>
                    <th style="padding: 1rem 1.25rem; font-weight: 600; color: var(--text-muted);">Tingkatan</th>
                    <th style="padding: 1rem 1.25rem; font-weight: 600; color: var(--text-muted);">Peringkat</th>
                    <th style="padding: 1rem 1.25rem; font-weight: 600; color: var(--text-muted); text-align: center;">Poin SMART</th>
                    <th style="padding: 1rem 1.25rem; font-weight: 600; color: var(--text-muted);">Deskripsi Lomba</th>
                    <th style="padding: 1rem 1.25rem; font-weight: 600; color: var(--text-muted); text-align: center;">Bukti Dokumen</th>
                    <th style="padding: 1rem 1.25rem; font-weight: 600; color: var(--text-muted); text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($certificates as $cert)
                    @php
                        $score = $cert->calculated_score;
                        $tingkat = $cert->tingkat_prestasi ?? 'Sekolah / Kecamatan';
                        
                        // Ekstrak nama peringkat jika di description atau kolom peringkat
                        $peringkatLabel = $cert->peringkat;
                        if (!$peringkatLabel && $cert->description) {
                            if (preg_match('/Peringkat:\s*([^\-]+)/i', $cert->description, $m)) {
                                $peringkatLabel = trim($m[1]);
                            }
                        }
                        if (!$peringkatLabel) {
                            $peringkatLabel = 'Juara / Prestasi';
                        }

                        // Badge styling tingkatan
                        $tLower = strtolower($tingkat);
                        if (str_contains($tLower, 'nasional') || str_contains($tLower, 'internasional')) {
                            $tingkatBadge = 'background: rgba(245, 158, 11, 0.12); color: #b45309; border: 1px solid rgba(245, 158, 11, 0.3);';
                            $tingkatIcon = 'bx-crown';
                        } elseif (str_contains($tLower, 'provinsi') || str_contains($tLower, 'kota') || str_contains($tLower, 'kabupaten')) {
                            $tingkatBadge = 'background: var(--navy-subtle); color: var(--primary-navy); border: 1px solid rgba(10, 30, 57, 0.2);';
                            $tingkatIcon = 'bx-medal';
                        } else {
                            $tingkatBadge = 'background: rgba(16, 185, 129, 0.12); color: #047857; border: 1px solid rgba(16, 185, 129, 0.3);';
                            $tingkatIcon = 'bx-flag';
                        }

                        // Badge styling peringkat
                        $pLower = strtolower($peringkatLabel);
                        if (str_contains($pLower, 'juara 1') || str_contains($pLower, 'emas')) {
                            $rankBadge = 'background: rgba(234, 179, 8, 0.15); color: #a16207;';
                        } elseif (str_contains($pLower, 'juara 2') || str_contains($pLower, 'perak')) {
                            $rankBadge = 'background: rgba(148, 163, 184, 0.2); color: #475569;';
                        } elseif (str_contains($pLower, 'juara 3') || str_contains($pLower, 'perunggu')) {
                            $rankBadge = 'background: rgba(217, 119, 6, 0.15); color: #9a3412;';
                        } else {
                            $rankBadge = 'background: rgba(100, 116, 139, 0.1); color: #64748b;';
                        }
                    @endphp
                    <tr style="border-bottom: 1px solid var(--border); transition: background-color 0.2s; background-color: var(--surface);">
                        <td style="padding: 1rem 1.25rem; color: var(--text-muted); font-size: 0.875rem;">
                            {{ \Carbon\Carbon::parse($cert->issued_at)->format('d M Y') }}
                        </td>
                        <td style="padding: 1rem 1.25rem;">
                            <div style="font-weight: 700; color: var(--text-primary);">{{ $cert->siswa->name }}</div>
                            <small style="color: var(--text-muted); font-size: 0.775rem;">{{ $cert->siswa->kelas->nama_kelas ?? 'Tanpa Kelas' }}</small>
                        </td>
                        <td style="padding: 1rem 1.25rem;">
                            <span style="{{ $tingkatBadge }} padding: 0.25rem 0.65rem; border-radius: 0.5rem; font-size: 0.8rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.3rem;">
                                <i class='bx {{ $tingkatIcon }}'></i> {{ $cert->tingkat_prestasi ?? 'Sekolah / Kecamatan' }}
                            </span>
                        </td>
                        <td style="padding: 1rem 1.25rem;">
                            <span style="{{ $rankBadge }} padding: 0.25rem 0.65rem; border-radius: 0.5rem; font-size: 0.8rem; font-weight: 600;">
                                {{ $peringkatLabel }}
                            </span>
                        </td>
                        <td style="padding: 1rem 1.25rem; text-align: center;">
                            <span class="badge badge-gold" style="font-size: 0.875rem; padding: 0.35rem 0.8rem;">
                                {{ $score }} Poin
                            </span>
                        </td>
                        <td style="padding: 1rem 1.25rem; color: var(--text-muted); max-width: 240px; font-size: 0.875rem;" title="{{ $cert->description }}">
                            {{ Str::limit($cert->description ?: '-', 60) }}
                        </td>
                        <td style="padding: 1rem 1.25rem; text-align: center;">
                            @if($cert->bukti_gambar)
                                <a href="{{ asset('storage/' . $cert->bukti_gambar) }}" target="_blank" class="btn btn-secondary" style="font-size: 0.825rem; padding: 0.35rem 0.65rem;">
                                    <i class='bx bx-image-alt'></i> Lihat Bukti
                                </a>
                            @else
                                <span style="color: var(--text-muted); font-size: 0.85rem;">-</span>
                            @endif
                        </td>
                        <td style="padding: 1rem 1.25rem; text-align: right;">
                            <form action="{{ route('guru.certificates.destroy', $cert->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data prestasi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" title="Hapus Prestasi" style="background: rgba(239, 68, 68, 0.1); color: var(--danger); padding: 0.4rem 0.6rem; border-radius: 0.5rem; border: none; cursor: pointer;">
                                    <i class='bx bx-trash'></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 4rem; color: var(--text-muted);">
                            <i class='bx bx-trophy' style="font-size: 4rem; opacity: 0.2; margin-bottom: 1rem;"></i>
                            <p style="font-size: 1rem; font-weight: 500;">Belum ada data prestasi non-akademik yang dicatat.</p>
                            <p style="font-size: 0.85rem; color: var(--text-muted);">Gunakan formulir di atas untuk menginputkan prestasi atau sertifikat siswa.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    // Matriks Skor Sertifikat sesuai ketentuan
    const rubricMatrix = {
        'Nasional / Internasional': {
            'Juara 1': 100,
            'Juara 2': 90,
            'Juara 3': 80,
            'Peserta': 50
        },
        'Provinsi / Kota': {
            'Juara 1': 75,
            'Juara 2': 65,
            'Juara 3': 55,
            'Peserta': 35
        },
        'Sekolah / Kecamatan': {
            'Juara 1': 50,
            'Juara 2': 40,
            'Juara 3': 30,
            'Peserta': 20
        }
    };

    function updateEstimatedScore() {
        const tingkat = document.getElementById('tingkatPrestasiSelect').value;
        const peringkat = document.getElementById('peringkatSelect').value;

        const previewTingkat = document.getElementById('previewTingkatLabel');
        const previewPeringkat = document.getElementById('previewPeringkatLabel');
        const previewScore = document.getElementById('previewScoreValue');

        previewTingkat.textContent = tingkat || '-';
        previewPeringkat.textContent = peringkat ? (peringkat === 'Peserta' ? 'Peserta' : peringkat) : '-';

        let calculated = 0;
        if (tingkat && peringkat && rubricMatrix[tingkat] && rubricMatrix[tingkat][peringkat] !== undefined) {
            calculated = rubricMatrix[tingkat][peringkat];
        }

        previewScore.textContent = calculated;

        // Visual feedback color
        if (calculated >= 90) {
            previewScore.style.color = '#d97706'; // gold/amber
        } else if (calculated >= 65) {
            previewScore.style.color = '#2563eb'; // blue
        } else if (calculated > 0) {
            previewScore.style.color = '#059669'; // green
        } else {
            previewScore.style.color = 'var(--text-muted)';
        }
    }

    function toggleRubricDetails() {
        const grid = document.getElementById('rubricGridContainer');
        const btnText = document.getElementById('toggleRubricText');
        if (grid.style.display === 'none') {
            grid.style.display = 'block';
            btnText.textContent = 'Sembunyikan Rincian';
        } else {
            grid.style.display = 'none';
            btnText.textContent = 'Tampilkan Rincian';
        }
    }

    async function scanCertificateWithAi() {
        const fileInput = document.getElementById('certificateFileInput');
        const statusBox = document.getElementById('aiCertScanStatus');
        const btn = document.getElementById('btnScanCertAi');

        if (!fileInput.files || fileInput.files.length === 0) {
            statusBox.style.display = 'block';
            statusBox.style.background = 'var(--gold-subtle)';
            statusBox.style.color = 'var(--royal-gold-hover)';
            statusBox.style.border = '1px solid var(--gold-border)';
            statusBox.textContent = 'Silakan pilih file gambar sertifikat terlebih dahulu sebelum memindai.';
            return;
        }

        const formData = new FormData();
        formData.append('bukti_gambar', fileInput.files[0]);

        btn.disabled = true;
        btn.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Memindai...";
        statusBox.style.display = 'block';
        statusBox.style.background = 'var(--navy-subtle)';
        statusBox.style.color = 'var(--primary-navy)';
        statusBox.style.border = '1px solid rgba(10,30,57,0.16)';
        statusBox.textContent = 'Asisten AI sedang membaca gambar sertifikat...';

        try {
            const res = await fetch("{{ route('ai.ocr.certificate') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            });
            const payload = await res.json();

            if (res.ok && payload.success && payload.data) {
                const d = payload.data;
                if (d.tingkat_prestasi) {
                    document.getElementById('tingkatPrestasiSelect').value = d.tingkat_prestasi;
                }
                if (d.peringkat) {
                    document.getElementById('peringkatSelect').value = d.peringkat;
                }
                if (d.description) {
                    document.getElementById('certificateDescriptionInput').value = d.description;
                }
                if (d.issued_at) {
                    document.getElementById('certificateIssuedAtInput').value = d.issued_at;
                }
                updateEstimatedScore();

                statusBox.style.background = 'var(--success-subtle)';
                statusBox.style.color = 'var(--success)';
                statusBox.style.border = '1px solid var(--success-border)';
                statusBox.textContent = `Hasil Scan AI (${payload.provider}): ${d.tingkat_prestasi} · ${d.peringkat} (${d.poin} poin). ${d.catatan || 'Silakan periksa kembali sebelum menyimpan.'}`;
            } else {
                statusBox.style.background = 'var(--danger-subtle)';
                statusBox.style.color = 'var(--danger)';
                statusBox.style.border = '1px solid var(--danger-border)';
                statusBox.textContent = payload.message || 'Gagal membaca sertifikat dengan AI.';
            }
        } catch (err) {
            statusBox.style.background = 'var(--danger-subtle)';
            statusBox.style.color = 'var(--danger)';
            statusBox.style.border = '1px solid var(--danger-border)';
            statusBox.textContent = 'Terjadi gangguan jaringan saat menghubungi layanan OCR AI.';
        } finally {
            btn.disabled = false;
            btn.innerHTML = "<i class='bx bx-scan'></i> Auto-Scan AI";
        }
    }
</script>
@endsection
