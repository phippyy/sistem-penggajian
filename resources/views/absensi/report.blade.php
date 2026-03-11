@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Laporan Absensi</h2>

    {{-- Upload CSV --}}
    <form action="{{ route('absensi.upload') }}" method="POST" enctype="multipart/form-data" class="mb-3">
        @csrf
        <input type="file" name="file" class="form-control mb-2" required>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>

    {{-- Hapus semua data --}}
    <form action="{{ route('absensi.clear') }}" method="POST" class="mb-3">
        @csrf
        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus semua data?')">
            Hapus Semua Data
        </button>
    </form>

    {{-- Tabel absensi --}}
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID Karyawan</th>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Istirahat</th>
                <th>Jam Kembali</th>
                <th>Jam Pulang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($absensis as $absensi)
                <tr>
                    <td>{{ $absensi->id_karyawan }}</td>
                    <td>{{ $absensi->nama_karyawan }}</td>
                    <td>{{ $absensi->tanggal }}</td>
                    <td>{{ $absensi->jam_masuk }}</td>
                    <td>{{ $absensi->jam_istirahat }}</td>
                    <td>{{ $absensi->jam_kembali }}</td>
                    <td>{{ $absensi->jam_pulang }}</td>
                    <td>
                        {{-- Button hapus per baris --}}
                        <form action="{{ route('absensi.destroy', $absensi->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
