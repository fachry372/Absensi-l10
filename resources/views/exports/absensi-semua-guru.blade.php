<table>
    @php $no = 1; @endphp
    @foreach($data as $guru)
        <tr>
            <td>{{ $no++ }}</td>
            <td>{{ $guru->nama }}</td>
            <td>{{ $guru->jml_minggu }}</td>
            <td>{{ $guru->jml_pertemuan_per_minggu }}</td>
            <td>{{ $guru->sakit }}</td>
            <td>{{ $guru->ijin }}</td>
            <td>{{ $guru->ket }}</td>
            <td>{{ $guru->alfa }}</td>
            <td>{{ $guru->jml_tidak_hadir }}</td>
            <td>{{ $guru->persen_tidak_hadir }}</td>
            <td>{{ $guru->persen_hadir }}</td>
        </tr>
    @endforeach
</table>
