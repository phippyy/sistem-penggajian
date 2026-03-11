<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Karyawan - RAFA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #fafafa; padding: 40px; }
        h2 { color: #8B4513; text-align: center; margin-bottom: 30px; }
        form { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        label { display: block; margin-bottom: 8px; font-weight: 600; }
        input, select { width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 6px; }
        button { background: #8B4513; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; }
        button:hover { background: #6f3c0e; }
    </style>
</head>
<body>

<h2>Tambah Data Karyawan</h2>

<form action="{{ route('karyawan.store') }}" method="POST">
    @csrf
    <label for="id_karyawan">ID Karyawan</label>
    <input type="text" name="id_karyawan" required>

    <label for="nama">Nama Lengkap</label>
    <input type="text" name="nama" required>

    <label for="jabatan">Jabatan</label>
    <input type="text" name="jabatan" required>

    <label for="cabang">Cabang</label>
    <select name="id_cabang" required>
    <option value="">-- Pilih Cabang --</option>
    @foreach($cabangs as $cabang)
        <option value="{{ $cabang->id }}"
            {{ isset($karyawan) && $karyawan->id_cabang == $cabang->id ? 'selected' : '' }}>
            {{ $cabang->nama_cabang }}
        </option>
    @endforeach
</select>

    <label for="gaji_pokok">Gaji Pokok</label>
    <input type="number" name="gaji_pokok" step="0.01" required>

    <label for="no_rekening">No. Rekening (Opsional)</label>
    <input type="text" name="no_rekening">

    <button type="submit">Simpan</button>
</form>

</body>
</html>
