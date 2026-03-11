<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penggajian - RAFA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #f5f5f5; padding: 20px; }
        .container { max-width: 1400px; margin: 0 auto; background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%); color: white; padding: 25px; text-align: center; }
        .content { padding: 30px; }
        
        .filter-section { background: #f8f9fa; padding: 25px; border-radius: 10px; margin-bottom: 30px; border: 2px solid #8B4513; }
        .filter-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: end; }
        .form-group { display: flex; flex-direction: column; }
        .form-label { font-weight: 600; color: #8B4513; margin-bottom: 8px; }
        .form-control { padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 14px; }
        
        .upload-section { background: #fff8e1; padding: 25px; border-radius: 10px; margin: 30px 0; border: 2px dashed #8B4513; }
        .upload-form { display: grid; grid-template-columns: 1fr 1fr auto; gap: 15px; align-items: end; }
        
        .btn { padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-weight: 600; transition: all 0.3s ease; }
        .btn-primary { background: #8B4513; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-info { background: #17a2b8; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; text-align: center; border: 1px solid #ddd; }
        th { background: #8B4513; color: white; }
        
        .document-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 30px; }
        .document-card { background: white; border: 1px solid #ddd; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-chart-bar"></i> Laporan Penggajian</h1>
            <p>Kelola laporan dan slip gaji karyawan</p>
        </div>
        
        <div class="content">
            <!-- Filter Section -->
            <div class="filter-section">
                <h3><i class="fas fa-filter"></i> Filter Laporan</h3>
                <form class="filter-form" action="{{ route('laporan.filter') }}" method="GET">
                    <div class="form-group">
                        <label class="form-label">Bulan</label>
                        <select name="bulan" class="form-control">
                            <option value="">Pilih Bulan</option>
                            @for($i=1; $i<=12; $i++)
                                <option value="{{ $i }}">{{ date('F', mktime(0,0,0,$i,1)) }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tahun</label>
                        <input type="number" name="tahun" class="form-control" min="2020" max="2030" value="{{ date('Y') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Cabang</label>
                        <select name="cabang" class="form-control">
                            <option value="">Semua Cabang</option>
                            <option value="Pusat">Pusat</option>
                            <option value="Produksi">Produksi</option>
                            <!-- Tambahkan cabang lainnya -->
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('laporan.export-pdf') }}" class="btn btn-success">Export PDF</a>
                </form>
            </div>

            <!-- Tabel Laporan -->
            <table>
                <thead>
                    <tr>
                        <th>Bulan/Tahun</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th>
                        <th>Cabang</th>
                        <th>Total Gaji</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporan as $item)
                    <tr>
                        <td>{{ $item->bulan }}/{{ $item->tahun }}</td>
                        <td>{{ $item->karyawan->nama }}</td>
                        <td>{{ $item->karyawan->jabatan }}</td>
                        <td>{{ $item->karyawan->cabang }}</td>
                        <td>Rp {{ number_format($item->total_gaji, 0, ',', '.') }}</td>
                        <td>{{ $item->status }}</td>
                        <td>
                            <a href="#" class="btn btn-info btn-sm">Detail</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Upload Section -->
            <div class="upload-section">
                <h3><i class="fas fa-upload"></i> Upload Dokumen</h3>
                
                <!-- Upload Laporan -->
                <form class="upload-form" action="{{ route('laporan.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Nama Laporan</label>
                        <input type="text" name="nama_laporan" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">File Laporan</label>
                        <input type="file" name="file_laporan" class="form-control" accept=".pdf,.doc,.docx,.xlsx" required>
                    </div>
                    <button type="submit" class="btn btn-success">Upload Laporan</button>
                </form>

                <!-- Upload Slip Gaji -->
                <form class="upload-form" action="{{ route('laporan.upload-slip') }}" method="POST" enctype="multipart/form-data" style="margin-top: 20px;">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Nama Slip Gaji</label>
                        <input type="text" name="nama_slip" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">File Slip Gaji</label>
                        <input type="file" name="file_slip" class="form-control" accept=".pdf" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Upload Slip Gaji</button>
                </form>
            </div>

            <!-- Daftar Dokumen -->
            <h3><i class="fas fa-folder"></i> Dokumen Tersimpan</h3>
            <div class="document-list">
                @foreach($dokumen as $doc)
                <div class="document-card">
                    <h4>{{ $doc->nama }}</h4>
                    <p><strong>Jenis:</strong> {{ $doc->jenis }}</p>
                    <p><strong>Tanggal:</strong> {{ $doc->created_at->format('d/m/Y') }}</p>
                    <div style="margin-top: 15px;">
                        <a href="{{ Storage::url($doc->path) }}" target="_blank" class="btn btn-info btn-sm">Download</a>
                        <form action="{{ route('laporan.hapus-dokumen', $doc->id) }}" method="POST" style="display: inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus dokumen?')">Hapus</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>