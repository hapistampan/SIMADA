<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; font-size: 9.5pt; }
        th { background-color: #1f4e78; color: #ffffff; font-weight: bold; text-align: center; border: 1px solid #000000; padding: 6px; white-space: nowrap; }
        td { border: 1px solid #000000; padding: 5px; white-space: nowrap; }
        .header-title { font-size: 14pt; font-weight: bold; text-align: center; }
        .bg-subtotal { background-color: #d9e1f2; font-weight: bold; text-align: center; }
        .bg-smart { background-color: #fff2cc; font-weight: bold; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <table>
        <tr>
            <td colspan="{{ 8 + count($subjects) + 7 }}" class="header-title">
                REKAPITULASI NILAI AKADEMIS, ABSENSI & SMART EVALUASI SISWA
            </td>
        </tr>
        <tr>
            <td colspan="{{ 8 + count($subjects) + 7 }}" style="text-align: center; font-weight: bold;">
                SMK DARUL AMAL - TAHUN AJARAN {{ date('Y') }}/{{ date('Y') + 1 }}
            </td>
        </tr>
        <tr>
            <td colspan="{{ 8 + count($subjects) + 7 }}" style="text-align: center; font-style: italic;">
                Kelas: {{ $selectedKelas ? $selectedKelas->nama_kelas . ' (' . ($selectedKelas->jurusan->nama_jurusan ?? '') . ')' : 'Semua Kelas' }} | Tanggal Cetak: {{ date('d-m-Y H:i') }}
            </td>
        </tr>
        <tr><td colspan="{{ 8 + count($subjects) + 7 }}" style="border: none;">&nbsp;</td></tr>

        <thead>
            <tr>
                <th rowspan="2" style="width: 40px;">No</th>
                <th rowspan="2" style="width: 100px;">NIS</th>
                <th rowspan="2" style="width: 200px;">Nama Siswa</th>
                <th rowspan="2" style="width: 90px;">Kelas</th>
                <th rowspan="2" style="width: 80px;">Jurusan</th>
                <th colspan="{{ count($subjects) }}">Nilai Mata Pelajaran</th>
                <th rowspan="2" class="bg-subtotal" style="width: 80px;">Rata-Rata</th>
                <th colspan="6">Rekapitulasi Kehadiran</th>
                <th rowspan="2" style="width: 80px;">Prestasi</th>
                <th colspan="2" class="bg-smart">SMK Evaluasi SMART</th>
            </tr>
            <tr>
                @foreach($subjects as $sub)
                    <th>{{ $sub->nama_mapel }}</th>
                @endforeach
                <th>Hadir</th>
                <th>Telat</th>
                <th>Sakit</th>
                <th>Izin</th>
                <th>Alfa</th>
                <th>Kehadiran %</th>
                <th class="bg-smart">Skor</th>
                <th class="bg-smart">Rank</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recap as $index => $row)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $row->student->id_siswa ?? '-' }}</td>
                <td style="font-weight: 500;">{{ $row->student->name }}</td>
                <td class="text-center">{{ $row->student->kelas ? $row->student->kelas->nama_kelas : '-' }}</td>
                <td class="text-center">{{ $row->student->kelas && $row->student->kelas->jurusan ? $row->student->kelas->jurusan->kode_jurusan : '-' }}</td>

                @foreach($subjects as $sub)
                    <td class="text-center">
                        {{ $row->scores[$sub->id] !== null ? $row->scores[$sub->id] : '-' }}
                    </td>
                @endforeach

                <td class="bg-subtotal">
                    {{ $row->average !== null ? $row->average : '-' }}
                </td>

                <td class="text-center">{{ $row->hadir }}</td>
                <td class="text-center">{{ $row->terlambat }}</td>
                <td class="text-center">{{ $row->sakit }}</td>
                <td class="text-center">{{ $row->izin }}</td>
                <td class="text-center" style="{{ $row->alfa > 0 ? 'color: red; font-weight: bold;' : '' }}">{{ $row->alfa }}</td>
                <td class="text-center" style="font-weight: bold;">{{ $row->attendance_percentage }}%</td>

                <td class="text-center">{{ (int) round($row->prestasi ?? $row->total_prestasi ?? 0) }}</td>

                <td class="bg-smart">{{ $row->smart_score ?? '-' }}</td>
                <td class="bg-smart">{{ $row->smart_rank ? '#' . $row->smart_rank : '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="{{ 8 + count($subjects) + 7 }}" class="text-center" style="padding: 20px;">
                    Tidak ada data siswa ditemukan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
