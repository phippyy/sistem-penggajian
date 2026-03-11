<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Karyawan - RAFA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #fafafa; padding: 40px; }
        h2 { color: #8B4513; text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; }
        th, td { padding: 12px; text-align: center; border-bottom: 1px solid #eee; }
        th { background: #8B4513; color: white; }
        tr:nth-child(even) { background: #f8f8f8; }
        .btn { padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .btn-add { background: #28a745; color: white; text-decoration: none; }
        .btn-add:hover { background: #218838; }
        .actions { margin-bottom: 20px; text-align: right; }
    </style>
</head>
<body>

<h2>Data Karyawan</h2>

<div class="actions">
    <a href="{{ route('karyawan.create') }}" class="btn btn-add">+ Tambah Karyawan</a>
</div>

<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Cabang</th>
            <th>Gaji Pokok</th>
            <th>No Rekening</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($karyawans as $k)
            <tr>
                <td>{{ $k->id_karyawan }}</td>
                <td>{{ $k->nama }}</td>
                <td>{{ $k->jabatan }}</td>
                <td>{{ $k->cabang }}</td>
                <td>Rp {{ number_format($k->gaji_pokok, 0, ',', '.') }}</td>
                <td>{{ $k->no_rekening }}</td>
                <td>
            <!-- TOMBOL EDIT -->
            <a href="{{ route('karyawan.edit', $k->id) }}">
                Edit
            </a>

            <!-- TOMBOL HAPUS -->
            <form action="{{ route('karyawan.destroy', $k->id) }}"
                  method="POST"
                  style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit"
                    onclick="return confirm('Yakin mau hapus karyawan ini?')">
                    Hapus
                </button>
            </form>
        </td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
