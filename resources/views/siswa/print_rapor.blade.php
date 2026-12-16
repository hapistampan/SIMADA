<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapor Siswa - {{ $user->name }} ({{ $user->id_siswa ?? 'NIS' }})</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            color: #000;
            background: #fff;
            line-height: 1.35;
            padding: 20px 30px;
            font-size: 11pt;
        }

        /* Kop Surat */
        .kop-surat {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
        .kop-surat h2 {
            font-size: 14pt;
            margin: 0;
            font-weight: bold;
            text-transform: uppercase;
        }
        .kop-surat h1 {
            font-size: 17pt;
            margin: 3px 0;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .kop-surat p {
            font-size: 9pt;
            margin: 0;
            font-style: italic;
        }

        .report-title {
            text-align: center;
            margin-bottom: 15px;
        }
        .report-title h3 {
            font-size: 12pt;
            margin: 0;
            text-transform: uppercase;
            font-weight: bold;
            text-decoration: underline;
        }

        .bio-table {
            width: 100%;
            margin-bottom: 15px;
            font-size: 10.5pt;
        }
        .bio-table td {
            padding: 2px 4px;
            vertical-align: top;
        }

        .section-title {
            font-size: 11pt;
            font-weight: bold;
            margin: 12px 0 6px 0;
            text-transform: uppercase;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 10pt;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #000;
            padding: 4px 6px;
        }
        table.data-table th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }

        .signatures {
            width: 100%;
            margin-top: 30px;
            page-break-inside: avoid;
        }
        .signatures td {
            text-align: center;
            vertical-align: top;
            width: 33.3%;
            padding: 0 10px;
            font-size: 10.5pt;
        }

        .no-print {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            position: fixed;
            top: 20px;
            right: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 9999;
        }

        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <button class="no-print" onclick="window.print()">🖨️ Cetak Rapor / Simpan PDF</button>

    <!-- Kop Surat -->
    <div class="kop-surat">
        <h2>{{ strtoupper(config('school.identity.foundation')) }}</h2>
        <h1>{{ strtoupper(config('school.identity.short_name')) }}</h1>
        <p>{{ config('school.identity.address') }} | Telp: {{ config('school.identity.phone') }} | Website: smkdarulamal.sch.id</p>
    </div>

    <!-- Judul Dokumen -->
    <div class="report-title">
        <h3>LAPORAN HASIL BELAJAR & REKAPITULASI SISWA (RAPOR)</h3>
    </div>

    <!-- Biodata Siswa -->
    <table class="bio-table">
        <tr>
            <td style="width: 18%;"><strong>Nama Siswa</strong></td>
            <td style="width: 2%;">:</td>
            <td style="width: 40%;"><strong>{{ strtoupper($user->name) }}</strong></td>
            <td style="width: 18%;"><strong>Kelas / Jurusan</strong></td>
            <td style="width: 2%;">:</td>
            <td style="width: 20%;">{{ $user->kelas->nama_kelas ?? '-' }} / {{ $user->kelas->jurusan->kode_jurusan ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>NIS / ID Siswa</strong></td>
            <td>:</td>
            <td>{{ $user->id_siswa ?? '-' }}</td>
            <td><strong>Tahun Pelajaran</strong></td>
            <td>:</td>
            <td>{{ date('Y') }}/{{ date('Y') + 1 }}</td>
        </tr>
        <tr>
            <td><strong>Email Siswa</strong></td>
            <td>:</td>
            <td>{{ $user->email }}</td>
            <td><strong>Peringkat SMART</strong></td>
            <td>:</td>
            <td><strong>{{ $ranking ? '#' . $ranking->rank . ' (Skor: ' . $ranking->final_score . ')' : '-' }}</strong></td>
        </tr>
    </table>

    <!-- A. NILAI AKADEMIS -->
    <div class="section-title">A. Nilai Capaian Akademis (Mata Pelajaran)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 35px;">No</th>
                <th>Mata Pelajaran</th>
                <th style="width: 50px;">KKM</th>
                <th style="width: 70px;">Nilai</th>
                <th style="width: 60px;">Predikat</th>
                <th style="width: 120px;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subjects as $idx => $s)
            <tr>
                <td style="text-align: center;">{{ $idx + 1 }}</td>
                <td>{{ $s->nama_mapel }}</td>
                <td style="text-align: center;">75</td>
                <td style="text-align: center; font-weight: bold;">{{ $s->score_value ?? '-' }}</td>
                <td style="text-align: center;">{{ $s->grade_letter }}</td>
                <td style="text-align: center;">
                    {{ $s->is_tuntas === true ? 'Tuntas' : ($s->is_tuntas === false ? 'Remedial' : '-') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center;">Tidak ada data mata pelajaran.</td>
            </tr>
            @endforelse
            <tr style="font-weight: bold; background-color: #fafafa;">
                <td colspan="3" style="text-align: right; padding-right: 10px;">Rata-Rata Nilai:</td>
                <td style="text-align: center;">{{ $academicSummary['average'] }}</td>
                <td style="text-align: center;">
                    @if($academicSummary['average'] >= 85) A @elseif($academicSummary['average'] >= 75) B @elseif($academicSummary['average'] > 0) C @else - @endif
                </td>
                <td style="text-align: center;">
                    {{ $academicSummary['average'] >= 75 ? 'Memenuhi Standar' : 'Di Bawah Standar' }}
                </td>
            </tr>
        </tbody>
    </table>

    <!-- B. REKAPITULASI KEHADIRAN / ABSENSI -->
    <div class="section-title">B. Rekapitulasi Ketidakhadiran & Kehadiran</div>
    <table class="data-table" style="width: 70%;">
        <thead>
            <tr>
                <th>Status Kehadiran</th>
                <th style="width: 90px; text-align: center;">Jumlah Hari</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Hadir Tepat Waktu</td>
                <td style="text-align: center; font-weight: bold;">{{ $attendanceSummary['hadir'] }}</td>
                <td>Hari</td>
            </tr>
            <tr>
                <td>Terlambat</td>
                <td style="text-align: center; font-weight: bold;">{{ $attendanceSummary['terlambat'] }}</td>
                <td>Hari</td>
            </tr>
            <tr>
                <td>Sakit (S)</td>
                <td style="text-align: center; font-weight: bold;">{{ $attendanceSummary['sakit'] }}</td>
                <td>Hari (Ada Surat Dokter)</td>
            </tr>
            <tr>
                <td>Izin (I)</td>
                <td style="text-align: center; font-weight: bold;">{{ $attendanceSummary['izin'] }}</td>
                <td>Hari (Ada Pemberitahuan)</td>
            </tr>
            <tr>
                <td>Tanpa Keterangan / Alfa (A)</td>
                <td style="text-align: center; font-weight: bold; color: red;">{{ $attendanceSummary['alfa'] }}</td>
                <td>Hari</td>
            </tr>
            <tr style="font-weight: bold; background-color: #fafafa;">
                <td>Persentase Tingkat Kehadiran</td>
                <td style="text-align: center; font-size: 11pt;">{{ $attendanceSummary['percentage'] }}%</td>
                <td>Dari total {{ $attendanceSummary['total_recorded'] }} hari kegiatan belajar</td>
            </tr>
        </tbody>
    </table>

    <!-- C. PRESTASI & NON-AKADEMIS -->
    <div class="section-title">C. Capaian Non-Akademis, Ekstrakurikuler & Prestasi</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 35px;">No</th>
                <th>Kegiatan / Nama Penghargaan</th>
                <th style="width: 120px;">Tingkat</th>
                <th style="width: 100px;">Tanggal</th>
                <th>Deskripsi / Predikat</th>
            </tr>
        </thead>
        <tbody>
            @php $itemNo = 1; @endphp
            @foreach($ekskuls as $ek)
            <tr>
                <td style="text-align: center;">{{ $itemNo++ }}</td>
                <td>Ekstrakurikuler: {{ $ek->ekskul->nama_ekskul ?? '-' }}</td>
                <td style="text-align: center;">Sekolah</td>
                <td style="text-align: center;">Aktif</td>
                <td>Predikat: <strong>{{ $ek->predikat ?? 'Baik' }}</strong> {{ $ek->deskripsi ? '- ' . $ek->deskripsi : '' }}</td>
            </tr>
            @endforeach

            @forelse($certificates as $cert)
            <tr>
                <td style="text-align: center;">{{ $itemNo++ }}</td>
                <td>Prestasi: {{ ucfirst($cert->type) }} (Kode: {{ $cert->certificate_code }})</td>
                <td style="text-align: center;">{{ $cert->tingkat_prestasi }} {{ $cert->peringkat ? '('.$cert->peringkat.')' : '' }}</td>
                <td style="text-align: center;">{{ \Carbon\Carbon::parse($cert->issued_at)->format('d/m/Y') }}</td>
                <td>{{ $cert->description ?? '-' }} [Bobot: {{ $cert->calculated_score }} Poin]</td>
            </tr>
            @empty
                @if($ekskuls->isEmpty())
                <tr>
                    <td colspan="5" style="text-align: center; font-style: italic;">Tidak ada catatan prestasi non-akademis atau ekstrakurikuler.</td>
                </tr>
                @endif
            @endforelse
        </tbody>
    </table>

    <!-- Tanda Tangan -->
    <table class="signatures">
        <tr>
            <td>
                Mengetahui,<br>
                Orang Tua / Wali Siswa,
                <br><br><br><br><br>
                <strong>( .................................................. )</strong>
            </td>
            <td>
                Mengetahui,<br>
                Kepala Sekolah,
                <br><br><br><br><br>
                <strong>{{ config('school.identity.principal') }}</strong>
            </td>
            <td>
                Bekasi, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                Wali Kelas / Guru Pengampu,
                <br><br><br><br><br>
                <strong>{{ auth()->user()->role === 'guru' ? auth()->user()->name : '( .................................................. )' }}</strong>
            </td>
        </tr>
    </table>
</body>
</html>
