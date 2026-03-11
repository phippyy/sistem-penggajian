<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Slip Gaji - RAFA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: #f8f9fa;
            color: #333;
            padding: 20px;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            padding: 25px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eaeaea;
        }
        
        .header h2 {
            font-size: 22px;
            font-weight: 600;
            color: #8B4513;
            margin-bottom: 10px;
        }
        
        .period {
            font-size: 15px;
            color: #666;
            background: #f5f5f5;
            padding: 8px 16px;
            border-radius: 5px;
            display: inline-block;
        }
        
        .global-note {
            margin-top: 15px;
            padding: 12px;
            background: #fff8e1;
            border-radius: 6px;
            border-left: 4px solid #ffc107;
        }

        .file-list {
            margin: 25px 0;
        }
        
        .file-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border: 1px solid #eaeaea;
            border-radius: 8px;
            margin-bottom: 10px;
            transition: all 0.2s;
        }
        
        .file-item:hover {
            background: #f8f9fa;
            border-color: #8B4513;
        }
        
        .file-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .file-icon {
            font-size: 20px;
            color: #e74c3c;
        }
        
        .file-name {
            font-weight: 500;
            color: #333;
        }
        
        .file-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }
        
        .btn-download {
            background: #28a745;
            color: white;
        }
        
        .btn-download:hover {
            background: #218838;
        }
        
        .btn-back {
            background: #6c757d;
            color: white;
        }
        
        .btn-back:hover {
            background: #5a6268;
        }
        
        .btn-generate {
            background: #17a2b8;
            color: white;
        }
        
        .btn-generate:hover {
            background: #138496;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #666;
        }
        
        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 25px;
            flex-wrap: wrap;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
        }
        
        @media (max-width: 768px) {
            .file-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .file-actions {
                width: 100%;
                justify-content: flex-end;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Daftar Slip Gaji</h2>
            <div class="period">Bulan {{ $month }} Tahun {{ $year }}</div>
            
            @if(!empty($catatan))
            <div class="global-note">
                <strong><i class="fas fa-sticky-note"></i> Catatan untuk Semua Karyawan:</strong>
                <p style="margin: 5px 0 0 0; font-style: italic;">{{ $catatan }}</p>
            </div>
            @endif
        </div>

        @if(session('success'))
            <div class="success-message">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if(count($files) > 0)
        <div class="file-list">
            @foreach($files as $file)
            <div class="file-item">
                <div class="file-info">
                    <i class="fas fa-file-pdf file-icon"></i>
                    <span class="file-name">{{ $file }}</span>
                </div>
                <div class="file-actions">
                    <a href="{{ route('penggajian.slip.download-file', ['filename' => $file]) }}" class="btn btn-download">
                        <i class="fas fa-download"></i> Download
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-folder-open"></i>
            <p>Belum ada slip gaji yang dibuat</p>
            <p style="font-size: 14px; margin-top: 10px; color: #8B4513;">
                Klik tombol "Buat Slip Gaji" untuk generate slip gaji per karyawan
            </p>
        </div>
        @endif

        <div class="action-buttons">
            <a href="{{ route('penggajian.slip.export-per-karyawan') }}" class="btn btn-generate">
                <i class="fas fa-plus"></i> Buat Slip Gaji
            </a>
            <a href="{{ route('penggajian.index') }}" class="btn btn-back">
                <i class="fas fa-arrow-left"></i> Kembali ke Hasil
            </a>
        </div>
    </div>
</body>
</html>