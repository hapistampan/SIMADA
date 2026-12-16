<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Nilai - SMK DARUL AMAL</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            color: #000;
            background: #fff;
            line-height: 1.4;
            padding: 20px;
            font-size: 11pt;
        }

        /* Kop Surat */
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
            font-size: 18pt;
            margin: 5px 0;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .kop-surat p {
            font-size: 9pt;
            margin: 0;
            font-style: italic;
        }

        /* Report Title */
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
            font-size: 10pt;
            margin: 5px 0 0 0;
        }

        /* Metadata */
        .meta-info {
            margin-bottom: 15px;
            font-size: 10pt;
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
            padding: 6px;
            font-size: 9pt;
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

    <!-- Floating Action Bar for Web View -->
    <div class="no-print" style="margin-bottom: 20px; background: #f3f4f6; padding: 12px 16px; border-radius: 8px; display: flex; gap: 10px; align-items: center; flex-wrap: wrap; border: 1px solid #e5e7eb;">
        <button onclick="window.print()" style="padding: 8px 16px; cursor: pointer; background: #0A1E39; color: #FFFFFF; border: 1.5px solid #D5A43A; border-radius: 6px; font-weight: bold; display: inline-flex; align-items: center; gap: 6px;">
            🖨️ Cetak / Simpan PDF
        </button>
        <a href="{{ route('laporan.nilai.excel', request()->all()) }}" style="padding: 8px 16px; text-decoration: none; cursor: pointer; background: #107c41; color: white; border: none; border-radius: 6px; font-weight: bold; display: inline-flex; align-items: center; gap: 6px;">
            📊 Download Format Excel (.xls)
        </a>
        <button onclick="window.close()" style="padding: 8px 16px; cursor: pointer; background: #6b7280; color: white; border: none; border-radius: 6px;">
            Tutup
        </button>
        <span style="font-size: 11px; color: #4b5563; margin-left: auto;">
            💡 <em>Tip Cetak PDF: Pada dialog printer browser, ubah <strong>Destination / Tujuan</strong> ke <strong>"Save as PDF"</strong> untuk mendownload file PDF.</em>
        </span>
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
        <h3>Laporan Rekapitulasi Nilai & Ranking SMART Siswa</h3>
        <p>Tahun Ajaran: <strong>{{ \App\Models\TahunAjaran::where('status_aktif', true)->first()->nama_tahun ?? '-' }}</strong></p>
    </div>

    <!-- Metadata -->
    <div class="meta-info">
        <table>
            <tr>
                <td><strong>Kelas</strong></td>
                <td>: {{ $selectedKelas ? $selectedKelas->nama_kelas : 'Semua Kelas' }}</td>
            </tr>
            <tr>
                <td><strong>Program Keahlian</strong></td>
                <td>: {{ $selectedKelas && $selectedKelas->jurusan ? $selectedKelas->jurusan->nama_jurusan : 'Semua Jurusan' }}</td>
            </tr>
        </table>
    </div>

    <!-- Data Table -->
    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th>Nama Siswa</th>
                <th style="width: 10%;">ID / NIS</th>
                <th style="width: 10%;">Kelas</th>
                @foreach($subjects as $subject)
                    <th style="width: 8%;">{{ $subject->nama_mapel }}</th>
                @endforeach
                <th style="width: 8%; font-weight: bold;">Rata-Rata</th>
                <th style="width: 10%; font-weight: bold;">Skor SMART</th>
                <th style="width: 8%; font-weight: bold;">Rank SMART</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recap as $index => $row)
            <tr>
                <td class="center">{{ $index + 1 }}</td>
                <td><strong>{{ $row->student->name }}</strong></td>
                <td class="center">{{ $row->student->id_siswa ?? '-' }}</td>
                <td class="center">{{ $row->student->kelas ? $row->student->kelas->nama_kelas : '-' }}</td>
                
                @foreach($subjects as $subject)
                    <td class="center">
                        {{ $row->scores[$subject->id] !== null ? $row->scores[$subject->id] : '-' }}
                    </td>
                @endforeach
                
                <td class="center" style="font-weight: bold;">
                    {{ $row->average !== null ? $row->average : '-' }}
                </td>
                <td class="center" style="font-weight: bold; color: #10b981;">
                    {{ $row->smart_score ?? '-' }}
                </td>
                <td class="center" style="font-weight: bold;">
                    {{ $row->smart_rank ? '#' . $row->smart_rank : '-' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="{{ 7 + count($subjects) }}" class="center" style="padding: 20px;">Tidak ada data nilai atau ranking siswa yang tercatat.</td>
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
