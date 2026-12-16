<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Prestasi Siswa - SMK DARUL AMAL</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            color: #000;
            background: #fff;
            line-height: 1.4;
            padding: 20px;
            font-size: 11pt;
        }

        .kop-surat {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .kop-surat h2 {
            font-size: 15pt;
            margin: 0;
            font-weight: bold;
            text-transform: uppercase;
        }
        .kop-surat h1 {
            font-size: 19pt;
            margin: 5px 0;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .kop-surat p {
            font-size: 9.5pt;
            margin: 0;
            font-style: italic;
        }

        .report-title {
            text-align: center;
            margin-bottom: 20px;
        }
        .report-title h3 {
            font-size: 13pt;
            margin: 0;
            text-transform: uppercase;
            font-weight: bold;
            text-decoration: underline;
        }
        .report-title p {
            font-size: 10.5pt;
            margin: 5px 0 0 0;
        }

        .meta-info {
            margin-bottom: 15px;
            font-size: 10.5pt;
        }
        .meta-info table {
            border: none;
            width: auto;
        }
        .meta-info td {
            padding: 2px 10px 2px 0;
            border: none;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #000;
            padding: 6px 8px;
            font-size: 10pt;
        }
        table.data-table th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
        }

        .signature-section {
            margin-top: 40px;
            display: flex;
            justify-content: flex-end;
            page-break-inside: avoid;
        }
        .signature-box {
            text-align: center;
            width: 250px;
        }
        .signature-space {
            height: 70px;
        }

        .no-print {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #0A1E39;
            color: #fff;
            padding: 10px 20px;
            border: 1.5px solid #D5A43A;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        @media print {
            .no-print {
                display: none;
            }
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="no-print">🖨️ Cetak Dokumen</button>

    <!-- Kop Surat Resmi -->
    <div class="kop-surat">
        <h2>{{ strtoupper(config('school.identity.foundation')) }}</h2>
        <h1>{{ strtoupper(config('school.identity.short_name')) }}</h1>
        <p>{{ config('school.identity.address') }}</p>
        <p>Telepon: {{ config('school.identity.phone') }} | Email: {{ config('school.identity.email') }} | Website: smkdarulamal.sch.id</p>
    </div>

    <!-- Judul Dokumen -->
    <div class="report-title">
        <h3>Laporan Rekapitulasi Prestasi & Penghargaan Siswa</h3>
        <p>Tahun Ajaran 2026/2027</p>
    </div>

    <!-- Metadata -->
    <div class="meta-info">
        <table>
            <tr>
                <td><strong>Kelas</strong></td>
                <td>: {{ $selectedKelas ? $selectedKelas->nama_kelas . ' (' . ($selectedKelas->jurusan->nama_jurusan ?? '') . ')' : 'Semua Kelas' }}</td>
            </tr>
            <tr>
                <td><strong>Kategori</strong></td>
                <td>: {{ $type ? ucfirst($type) : 'Semua Kategori (Akademik & Non-Akademik)' }}</td>
            </tr>
            @if($tingkat)
            <tr>
                <td><strong>Tingkat</strong></td>
                <td>: {{ $tingkat }}</td>
            </tr>
            @endif
            <tr>
                <td><strong>Total Prestasi</strong></td>
                <td>: {{ $certificates->count() }} Capaian Prestasi</td>
            </tr>
            <tr>
                <td><strong>Tanggal Cetak</strong></td>
                <td>: {{ $formattedDate }}</td>
            </tr>
        </table>
    </div>

    <!-- Tabel Data Prestasi -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 14%;">NIS / Nama Siswa</th>
                <th style="width: 11%;">Kelas</th>
                <th style="width: 30%;">Nama Prestasi / Kejuaraan</th>
                <th style="width: 12%;">Kategori</th>
                <th style="width: 14%;">Tingkat</th>
                <th style="width: 10%;">Peringkat</th>
                <th style="width: 8%;">Poin</th>
            </tr>
        </thead>
        <tbody>
            @forelse($certificates as $idx => $cert)
                <tr>
                    <td style="text-align: center;">{{ $idx + 1 }}</td>
                    <td>
                        <strong>{{ $cert->siswa?->name ?? '-' }}</strong><br>
                        <span style="font-size: 8.5pt; color: #444;">NIS: {{ $cert->siswa?->id_siswa ?? '-' }}</span>
                    </td>
                    <td style="text-align: center;">{{ $cert->siswa?->kelas?->nama_kelas ?? '-' }}</td>
                    <td>
                        {{ $cert->title ?? $cert->description }}<br>
                        <span style="font-size: 8pt; color: #555;">Kode: {{ $cert->certificate_code }}</span>
                    </td>
                    <td style="text-align: center; text-transform: capitalize;">{{ $cert->type }}</td>
                    <td>{{ $cert->tingkat_lomba ?? $cert->tingkat_prestasi ?? 'Sekolah/Kecamatan' }}</td>
                    <td style="text-align: center; font-weight: bold;">{{ $cert->peringkat_juara ?? $cert->peringkat ?? '-' }}</td>
                    <td style="text-align: center; font-weight: bold;">{{ $cert->poin ?? $cert->point ?? $cert->calculated_score }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 20px;">Tidak ada data prestasi yang tercatat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tanda Tangan -->
    <div class="signature-section">
        <div class="signature-box">
            <p>Bekasi, {{ $formattedDate }}</p>
            <p>Kepala Sekolah {{ config('school.identity.short_name') }},</p>
            <div class="signature-space"></div>
            <p><strong><u>{{ auth()->user()->name }}</u></strong></p>
            <p>NIP. 19780512 200312 1 002</p>
        </div>
    </div>

</body>
</html>
