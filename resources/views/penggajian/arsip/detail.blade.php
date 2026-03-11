<h2>Detail Gaji Bulan {{ $arsip->month }} / {{ $arsip->year }}</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Nama</th>
        <th>Gaji Pokok</th>
        <th>Total Potongan</th>
        <th>Lembur</th>
        <th>Total Gaji</th>
    </tr>

    @foreach($data as $d)
<tr>
    <td>{{ $d['nama'] }}</td>
    <td>Rp {{ number_format($d['gaji_pokok']) }}</td>
    <td>Rp {{ number_format($d['total_potongan_absensi'] + $d['potongan_telat']) }}</td>
    <td>Rp {{ number_format($d['uang_lembur']) }}</td>
    <td>Rp {{ number_format($d['total_gaji']) }}</td>
</tr>
@endforeach

</table>

<br>
<a href="{{ route('arsip.index') }}">⬅ Kembali ke Arsip</a>
