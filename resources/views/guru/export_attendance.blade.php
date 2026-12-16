<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>NIS</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>
            <th>Waktu Check-in</th>
            <th>Status</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($attendances as $index => $att)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $att->date }}</td>
            <td>{{ $att->user?->id_siswa ?? '-' }}</td>
            <td>{{ $att->user?->name ?? '-' }}</td>
            <td>{{ $att->user?->kelas ? $att->user->kelas->nama_kelas : '-' }}</td>
            <td>{{ $att->check_in }}</td>
            <td>{{ ucfirst($att->status) }}</td>
            <td>{{ $att->keterangan ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
