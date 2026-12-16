<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Kehadiran - SMK DARUL AMAL</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            color: #000;
            background: #fff;
            line-height: 1.4;
            padding: 20px;
            font-size: 12pt;
        }

        /* Kop Surat */
        .kop-surat {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .kop-surat h2 {
            font-size: 16pt;
            margin: 0;
            font-weight: bold;
            text-transform: uppercase;
        }
        .kop-surat h1 {
            font-size: 20pt;
            margin: 5px 0;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .kop-surat p {
            font-size: 10pt;
            margin: 0;
            font-style: italic;
        }

        /* Report Title */
        .report-title {
            text-align: center;
            margin-bottom: 20px;
        }
        .report-title h3 {
            font-size: 14pt;
            margin: 0;
            text-transform: uppercase;
            font-weight: bold;
            text-decoration: underline;
        }
        .report-title p {
            font-size: 11pt;
            margin: 5px 0 0 0;
        }

        /* Metadata */
        .meta-info {
            margin-bottom: 15px;
            font-size: 11pt;
        }
        .meta-info table {
            border: none;
            width: auto;
        }
        .meta-info td {
            padding: 2px 10px 2px 0;
            border: none !important;
        }

        /* Table */
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }
        .report-table th, .report-table td {
            border: 1px solid #000;
            padding: 8px;
            font-size: 10pt;
            text-align: left;
        }
        .report-table th {
            background-color: #f2f2f2 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
        }
        .report-table td.center {
            text-align: center;
        }

        /* Signature */
        .signature-container {
            display: flex;
            justify-content: flex-end;
            margin-top: 30px;
            page-break-inside: avoid;
        }
        .signature-block {
            text-align: center;
            width: 250px;
        }
        .signature-block .date {
            margin-bottom: 5px;
        }
        .signature-block .role {
            font-weight: bold;
            margin-bottom: 60px;
        }
        .signature-block .name {
            font-weight: bold;
            text-decoration: underline;
        }

        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- Floating Back Button for Web View -->
    <div class="no-print" style="margin-bottom: 20px; background: #f3f4f6; padding: 10px; border-radius: 5px; display: inline-block;">
        <button onclick="window.close()" style="padding: 6px 12px; cursor: pointer;">Tutup Halaman</button>
        <button onclick="window.print()" style="padding: 6px 14px; cursor: pointer; background: #0A1E39; color: #FFFFFF; border: 1.5px solid #D5A43A; border-radius: 4px; font-weight: bold;">Cetak Lagi</button>
    </div>

    <!-- Kop Surat -->
    <div class="kop-surat">
        <h2>{{ config('school.identity.foundation') }}</h2>
        <h1>{{ strtoupper(config('school.identity.short_name')) }}</h1>
        <p>{{ config('school.identity.address') }} | Telp: {{ config('school.identity.phone') }}</p>
        <p>Email: {{ config('school.identity.email') }} | Website: www.smkdarulamal.sch.id</p>
    </div>

    <!-- Report Title -->
    <div class="report-title">
        <h3>Laporan Rekapitulasi Kehadiran Siswa</h3>
        <p>Tanggal: <strong>{{ $formattedDate }}</strong></p>
    </div>

    <!-- Metadata -->
    <div class="meta-info">
        <table>
            <tr>
                <td><strong>Kelas</strong></td>
                <td>: {{ $kelas ? $kelas->nama_kelas : '-' }}</td>
            </tr>
            <tr>
                <td><strong>Program Keahlian</strong></td>
                <td>: {{ $kelas && $kelas->jurusan ? $kelas->jurusan->nama_jurusan : '-' }}</td>
            </tr>
        </table>
    </div>

    <!-- Data Table -->
    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 30%;">Nama Siswa</th>
                <th style="width: 15%;">ID / NIS</th>
                <th style="width: 15%;">Waktu Check-in</th>
                <th style="width: 15%;">Status</th>
                <th style="width: 20%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $index => $row)
            <tr>
                <td class="center">{{ $index + 1 }}</td>
                <td><strong>{{ $row->user->name }}</strong></td>
                <td class="center">{{ $row->user->id_siswa ?? '-' }}</td>
                <td class="center">{{ $row->check_in }}</td>
                <td class="center" style="text-transform: capitalize;">{{ $row->status }}</td>
                <td class="center">{{ $row->keterangan ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="center" style="padding: 20px;">Tidak ada data kehadiran yang tercatat.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Signature Block -->
    <div class="signature-container">
        <div class="signature-block">
            <div class="date">Bekasi, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</div>
            <div class="role">Kepala Sekolah {{ config('school.identity.short_name') }},</div>
            <div class="name">{{ auth()->user()->name }}</div>
            <div>NIP. .....................................</div>
        </div>
    </div>

    <!-- Auto Print Script -->
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            // Trigger browser print dialog
            setTimeout(() => {
                window.print();
            }, 500);
        });
    </script>
</body>
</html>
