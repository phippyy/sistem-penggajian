
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Absensi - RAFA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0; 
            padding: 0; 
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(120deg, #fdfbfb 0%, #ebedee 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            width: 100%;
            max-width: 800px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            color: white;
            padding: 25px 30px;
            text-align: center;
        }
        
        .header h1 {
            font-weight: 600;
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .header p {
            opacity: 0.9;
            font-weight: 300;
        }
        
        .content {
            padding: 30px;
        }
        
        .upload-area {
            border: 2px dashed #D2691E;
            border-radius: 12px;
            padding: 40px 20px;
            text-align: center;
            background: #FFF8E1;
            margin-bottom: 25px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .upload-area:hover {
            background: #FFEDC8;
            border-color: #8B4513;
        }
        
        .upload-icon {
            font-size: 48px;
            color: #8B4513;
            margin-bottom: 15px;
        }
        
        .upload-text {
            color: #654321;
            margin-bottom: 15px;
        }
        
        .upload-text h3 {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .file-name {
            margin-top: 15px;
            font-size: 14px;
            color: #8B4513;
            font-style: italic;
        }
        
        input[type="file"] {
            display: none;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }
        
        .btn {
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 15px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            border: none;
            outline: none;
        }
        
        .btn-primary {
            background: #8B4513;
            color: white;
        }
        
        .btn-primary:hover {
            background: #A0522D;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 69, 19, 0.2);
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.2);
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.2);
        }
        
        .table-container {
            overflow-x: auto;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }
        
        th {
            background: #8B4513;
            color: white;
            font-weight: 500;
            padding: 15px;
            text-align: center;
        }
        
        td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #eaeaea;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        tr:hover {
            background-color: #f1f1f1;
        }
        
        .empty-row {
            padding: 30px;
            text-align: center;
            color: #8B4513;
            font-style: italic;
        }
        
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        @media (max-width: 600px) {
            .btn-group {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Import Data Absensi</h1>
            <p>Unggah file data absensi karyawan</p>
        </div>
        
        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            <!-- Pilih Cabang -->
<div style="margin-bottom:20px;">
    <label style="font-weight:600; color:#654321;">Pilih Cabang</label>

    <select name="id_cabang" required>
        <option value="">-- Pilih Cabang --</option>

        @foreach($cabangs as $cabang)
            <option value="{{ $cabang->id }}">
                {{ $cabang->nama_cabang }}
            </option>
        @endforeach
    </select>
</div>

            <!-- Upload Form -->
            <form action="{{ route('absensi.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="upload-area" onclick="document.getElementById('file').click()">
                    <div class="upload-icon">
                        <i class="fas fa-cloud-upload-alt"></i>
                    </div>
                    <div class="upload-text">
                        <h3>Klik untuk memilih file</h3>
                        <p>Format file: CSV</p>
                    </div>
                    <input type="file" id="file" name="file" required accept=".csv">
                    <div id="file-name" class="file-name">Belum ada file dipilih</div>
                </div>
                
                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload"></i> Upload
                    </button>
                    
                    <button type="button" class="btn btn-danger" onclick="if(confirm('Yakin hapus semua data absensi?')) { document.getElementById('clear-form').submit(); }">
                        <i class="fas fa-trash"></i> Hapus Semua
                    </button>
                    
                    <a href="{{ route('penggajian.index') }}" class="btn btn-success">
                        <i class="fas fa-money-bill-wave"></i> Lihat Penggajian
                    </a>
                </div>
            </form>
            
            <form id="clear-form" action="{{ route('absensi.clear') }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>

            <!-- Tabel Absensi -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID Karyawan</th>
                            <th>Nama</th>
                            <th>Tanggal</th>
                            <th>Masuk</th>
                            <th>Istirahat</th>
                            <th>Kembali</th>
                            <th>Pulang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($absensis as $a)
                        <tr>
                            <td>{{ $a->id_karyawan }}</td>
                            <td>{{ $a->nama_karyawan }}</td>
                            <td>{{ $a->tanggal }}</td>
                            <td style="@if(empty($a->jam_masuk)) background:#ffcccc; color:#000; font-weight:bold; @endif">
    {{ $a->jam_masuk ?: '-' }}
</td>

<td style="@if(empty($a->jam_istirahat)) background:#ffcccc; color:#000; font-weight:bold; @endif">
    {{ $a->jam_istirahat ?: '-' }}
</td>

<td style="@if(empty($a->jam_kembali)) background:#ffcccc; color:#000; font-weight:bold; @endif">
    {{ $a->jam_kembali ?: '-' }}
</td>

<td style="@if(empty($a->jam_pulang)) background:#ffcccc; color:#000; font-weight:bold; @endif">
    {{ $a->jam_pulang ?: '-' }}
</td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="empty-row">Belum ada data absensi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('file').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Belum ada file dipilih';
            document.getElementById('file-name').textContent = fileName;
        });
    </script>
</body>
</html>