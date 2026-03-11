<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Karyawan</title>
</head>
<body>

<h2>Halo, {{ auth()->user()->name }}</h2>

<p>Selamat datang di dashboard karyawan.</p>

<h2>Slip Gaji Saya</h2>

<p>Nama: <strong>{{ $karyawan->nama }}</strong></p>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Total Gaji</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($slips as $slip)
        <tr>
            <td>{{ $slip->tanggal_cetak->format('d-m-Y') }}</td>
            <td>{{ $slip->keterangan }}</td>
            <td>Rp {{ number_format($slip->total_gaji,0,',','.') }}</td>
            <td>
                <a href="{{ route('slip.download', $slip->id) }}">
                    Download
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<ul>
    <li>
        <a href="{{ route('karyawan.slip') }}">📄 Lihat Slip Gaji</a>
    </li>
    <li>
        <span>🕘 Absensi (segera hadir)</span>
    </li>
</ul>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>

</body>
</html>