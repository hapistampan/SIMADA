<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; font-size: 10pt; }
        th { background-color: #2e75b6; color: #ffffff; font-weight: bold; text-align: center; border: 1px solid #000000; padding: 6px; }
        td { border: 1px solid #000000; padding: 5px; }
        .header-title { font-size: 14pt; font-weight: bold; text-align: center; }
        .sub-title { font-size: 11pt; font-weight: bold; }
        .bg-gray { background-color: #f2f2f2; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <table>
        <tr>
            <td colspan="6" class="header-title">SMK DARUL AMAL - RAPOR HASIL BELAJAR SISWA</td>
        </tr>
        <tr>
            <td colspan="6" style="text-align: center; font-style: italic;">Dicetak pada: {{ date('d-m-Y H:i:s') }}</td>
        </tr>
        <tr><td colspan="6" style="border: none;">&nbsp;</td></tr>

        <!-- BIODATA -->
        <tr class="bg-gray">
            <td colspan="6" class="sub-title">I. IDENTITAS SISWA</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Nama Siswa</td>
            <td colspan="2">{{ $user->name }}</td>
            <td style="font-weight: bold;">Kelas</td>
            <td colspan="2">{{ $user->kelas->nama_kelas ?? '-' }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">NIS / ID Siswa</td>
            <td colspan="2">{{ $user->id_siswa ?? '-' }}</td>
            <td style="font-weight: bold;">Jurusan</td>
            <td colspan="2">{{ $user->kelas && $user->kelas->jurusan ? $user->kelas->jurusan->nama_jurusan : '-' }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Email</td>
            <td colspan="2">{{ $user->email }}</td>
            <td style="font-weight: bold;">Peringkat SMART</td>
            <td colspan="2">{{ $ranking ? '#' . $ranking->rank . ' (Skor: ' . $ranking->final_score . ')' : 'Belum Dihitung' }}</td>
        </tr>
        <tr><td colspan="6" style="border: none;">&nbsp;</td></tr>

        <!-- NILAI AKADEMIS -->
        <tr class="bg-gray">
            <td colspan="6" class="sub-title">II. NILAI AKADEMIS (MATA PELAJARAN)</td>
        </tr>
        <tr>
            <th>No</th>
            <th colspan="2">Mata Pelajaran</th>
            <th>KKM</th>
            <th>Nilai Angka</th>
            <th>Predikat / Keterangan</th>
        </tr>
        @foreach($subjects as $idx => $s)
        <tr>
            <td class="text-center">{{ $idx + 1 }}</td>
            <td colspan="2">{{ $s->nama_mapel }}</td>
            <td class="text-center">75</td>
            <td class="text-center" style="font-weight: bold;">{{ $s->score_value ?? '-' }}</td>
            <td class="text-center">
                {{ $s->grade_letter }} ({{ $s->is_tuntas === true ? 'Tuntas' : ($s->is_tuntas === false ? 'Remedial' : '-') }})
            </td>
        </tr>
        @endforeach
        <tr class="bg-gray">
            <td colspan="4" class="text-right">Rata-Rata Nilai Akhir:</td>
            <td class="text-center" style="font-size: 11pt;">{{ $academicSummary['average'] }}</td>
            <td class="text-center">{{ $academicSummary['average'] >= 75 ? 'TUNTAS' : 'BELUM TUNTAS' }}</td>
        </tr>
        <tr><td colspan="6" style="border: none;">&nbsp;</td></tr>

        <!-- REKAPITULASI ABSENSI -->
        <tr class="bg-gray">
            <td colspan="6" class="sub-title">III. REKAPITULASI KEHADIRAN / ABSENSI</td>
        </tr>
        <tr>
            <th colspan="3">Kategori Kehadiran</th>
            <th colspan="2">Jumlah Hari</th>
            <th>Persentase</th>
        </tr>
        <tr>
            <td colspan="3">Hadir Tepat Waktu</td>
            <td colspan="2" class="text-center">{{ $attendanceSummary['hadir'] }}</td>
            <td rowspan="5" class="text-center" style="font-size: 12pt; font-weight: bold; background-color: #e2efda;">
                {{ $attendanceSummary['percentage'] }}%
            </td>
        </tr>
        <tr>
            <td colspan="3">Terlambat</td>
            <td colspan="2" class="text-center">{{ $attendanceSummary['terlambat'] }}</td>
        </tr>
        <tr>
            <td colspan="3">Sakit (S)</td>
            <td colspan="2" class="text-center">{{ $attendanceSummary['sakit'] }}</td>
        </tr>
        <tr>
            <td colspan="3">Izin (I)</td>
            <td colspan="2" class="text-center">{{ $attendanceSummary['izin'] }}</td>
        </tr>
        <tr>
            <td colspan="3">Tanpa Keterangan / Alfa (A)</td>
            <td colspan="2" class="text-center" style="color: red; font-weight: bold;">{{ $attendanceSummary['alfa'] }}</td>
        </tr>
        <tr><td colspan="6" style="border: none;">&nbsp;</td></tr>

        <!-- PRESTASI NON-AKADEMIS -->
        <tr class="bg-gray">
            <td colspan="6" class="sub-title">IV. PRESTASI & NON-AKADEMIS</td>
        </tr>
        <tr>
            <th>No</th>
            <th colspan="2">Jenis Kegiatan / Lomba</th>
            <th>Tingkat</th>
            <th>Tanggal</th>
            <th>Deskripsi / Keterangan</th>
        </tr>
        @php $noP = 1; @endphp
        @foreach($ekskuls as $ek)
        <tr>
            <td class="text-center">{{ $noP++ }}</td>
            <td colspan="2">Ekstrakurikuler: {{ $ek->ekskul->nama_ekskul ?? '-' }}</td>
            <td class="text-center">Sekolah</td>
            <td class="text-center">Aktif</td>
            <td>Predikat: {{ $ek->predikat ?? 'Baik' }} {{ $ek->deskripsi ? '- ' . $ek->deskripsi : '' }}</td>
        </tr>
        @endforeach
        @forelse($certificates as $cert)
        <tr>
            <td class="text-center">{{ $noP++ }}</td>
            <td colspan="2">{{ ucfirst($cert->type) }} ({{ $cert->certificate_code }})</td>
            <td class="text-center">{{ $cert->tingkat_prestasi }} {{ $cert->peringkat ? '('.$cert->peringkat.')' : '' }}</td>
            <td class="text-center">{{ \Carbon\Carbon::parse($cert->issued_at)->format('d/m/Y') }}</td>
            <td>{{ $cert->description ?? '-' }} [Bobot: {{ $cert->calculated_score }} Poin]</td>
        </tr>
        @empty
            @if($ekskuls->isEmpty())
            <tr>
                <td colspan="6" class="text-center" style="font-style: italic;">Tidak ada catatan prestasi non-akademis.</td>
            </tr>
            @endif
        @endforelse
    </table>
</body>
</html>
