<table>
    <thead>
        <tr>
            <th colspan="10" style="font-weight: bold; text-align: center;">Rekap Absensi Guru - Kelas {{ $kelasNama }}</th>
        </tr>
        <tr>
            <th>No</th>
            <th>Nama Guru</th>
            <th>Jumlah Minggu</th>
            <th>Pertemuan/Minggu</th>
            <th>Sakit</th>
            <th>Izin</th>
            <th>Alfa</th>
            <th>Total Tidak Hadir</th>
            <th>% Tidak Hadir</th>
            <th>% Hadir</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $i => $guru)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $guru['nama'] }}</td>
                <td>{{ $guru['minggu'] }}</td>
                <td>{{ $guru['pertemuan'] }}</td>
                <td>{{ $guru['sakit'] }}</td>
                <td>{{ $guru['izin'] }}</td>
                <td>{{ $guru['alfa'] }}</td>
                <td>{{ $guru['total'] }}</td>
                <td>{{ $guru['persen_absen'] }}%</td>
                <td>{{ $guru['persen_hadir'] }}%</td>
            </tr>
        @endforeach
    </tbody>
</table>
