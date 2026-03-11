<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Penggajian - RAFA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
            line-height: 1.6;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-weight: 600;
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .header p {
            opacity: 0.9;
            font-weight: 300;
            font-size: 16px;
        }
        
        .content {
            padding: 30px;
        }
        
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .summary-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            text-align: center;
            border-left: 5px solid #8B4513;
            transition: transform 0.3s ease;
        }
        
        .summary-card:hover {
            transform: translateY(-5px);
        }
        
        .summary-card h3 {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .summary-card .value {
            font-size: 24px;
            font-weight: 700;
            color: #8B4513;
        }
        
        .salary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .salary-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        
        .salary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .card-header {
            background: #f8f9fa;
            padding: 20px;
            border-bottom: 1px solid #eaeaea;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-header h3 {
            margin: 0;
            color: #8B4513;
            font-size: 18px;
            font-weight: 600;
        }
        
        .card-header .employee-id {
            color: #666;
            font-size: 14px;
            background: #e9ecef;
            padding: 4px 12px;
            border-radius: 20px;
        }
        
        .card-body {
            padding: 25px;
        }
        
        .attendance-summary {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .attendance-item {
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            background: #f8f9fa;
        }
        
        .attendance-item .label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .attendance-item .value {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }
        
        .salary-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-top: 20px;
        }
        
        .income-section, .deduction-section {
            padding: 20px;
            border-radius: 10px;
        }
        
        .income-section {
            background: linear-gradient(135deg, #e8f5e8 0%, #d4edda 100%);
            border: 1px solid #28a745;
        }
        
        .deduction-section {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            border: 1px solid #dc3545;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .income-item, .deduction-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        
        .total-row {
            font-weight: 700;
            font-size: 16px;
            margin-top: 10px;
            padding-top: 15px;
            border-top: 2px solid rgba(0,0,0,0.2);
        }
        
        .final-total {
            text-align: center;
            margin-top: 25px;
            padding: 20px;
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            color: white;
            border-radius: 10px;
        }
        
        .final-total .label {
            font-size: 14px;
            margin-bottom: 5px;
            opacity: 0.9;
        }
        
        .final-total .value {
            font-size: 28px;
            font-weight: 700;
        }
        
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 14px 28px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        
        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40,167,69,0.4);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,123,255,0.4);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
            color: #212529;
        }
        
        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,193,7,0.4);
        }
        
        .btn-info {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            color: white;
        }
        
        .btn-info:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(23,162,184,0.4);
        }

        .upload-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-top: 30px;
            border: 2px dashed #8B4513;
        }

        .upload-form {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 15px;
            align-items: end;
        }

        .file-input {
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            background: white;
            width: 100%;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        
        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .empty-state h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #8B4513;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .salary-cards {
                grid-template-columns: 1fr;
            }
            
            .salary-section {
                grid-template-columns: 1fr;
            }
            
            .attendance-summary {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }

            .upload-form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-money-bill-wave"></i> Hasil Penggajian RAFA</h1>
            <p>Periode: Bulan {{ $month }} Tahun {{ $year }}</p>
        </div>
        
        <div class="content">
            @if(session('success'))
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 25px; border-left: 4px solid #28a745;">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 25px; border-left: 4px solid #dc3545;">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            <!-- Summary Cards -->
            <div class="summary-cards">
                <div class="summary-card">
                    <h3>Total Karyawan</h3>
                    <div class="value">{{ count($hasil) }}</div>
                </div>
                <div class="summary-card">
                    <h3>Total Penggajian</h3>
                    <div class="value">Rp {{ number_format(array_sum(array_column($hasil, 'total_gaji')), 0, ',', '.') }}</div>
                </div>
                <div class="summary-card">
                    <h3>Rata-rata Gaji</h3>
                    <div class="value">Rp {{ count($hasil) > 0 ? number_format(array_sum(array_column($hasil, 'total_gaji')) / count($hasil), 0, ',', '.') : 0 }}</div>
                </div>
                <div class="summary-card">
                    <h3>Total Bonus</h3>
                    <div class="value">Rp {{ number_format(array_sum(array_column($hasil, 'bonus')), 0, ',', '.') }}</div>
                </div>
            </div>

            @if(count($hasil) > 0)
                <!-- Daftar Slip Gaji -->
                <div class="salary-cards">
                    @foreach($hasil as $index => $data)
                    <div class="salary-card">
                        <div class="card-header">
                            <h3>{{ $data['nama'] }}</h3>
                            <span class="employee-id">{{ $data['id_karyawan'] }}</span>
                        </div>
                        
                        <!-- resources/views/penggajian/hasil-penggajian.blade.php -->
<!-- ... header dan summary cards tetap ... -->

<!-- Update bagian attendance-summary -->
<div class="attendance-summary">
    <div class="attendance-item">
        <div class="label">Hari Kerja</div>
        <div class="value">{{ $data['hari_kerja'] }} hari</div>
    </div>
    <div class="attendance-item">
        <div class="label">Izin</div>
        <div class="value">{{ $data['izin_hari'] }} hari</div>
    </div>
    <div class="attendance-item">
        <div class="label">Sakit</div>
        <div class="value">{{ $data['sakit_hari'] }} hari</div>
    </div>
    <div class="attendance-item">
        <div class="label">Alpha</div>
        <div class="value">{{ $data['alpha_hari'] }} hari</div>
    </div>
</div>

<!-- Update bagian deduction-section -->
<div class="deduction-section">
    <div class="section-title">
        <i class="fas fa-arrow-down"></i> POTONGAN
    </div>
    @if($data['potongan_telat'] > 0)
    <div class="deduction-item">
        <span>Potongan Telat:</span>
        <span>- Rp {{ number_format($data['potongan_telat'], 0, ',', '.') }}</span>
    </div>
    @endif
    @if($data['potongan_izin'] > 0)
    <div class="deduction-item">
        <span>Potongan Izin ({{ $data['izin_hari'] }} hari):</span>
        <span>- Rp {{ number_format($data['potongan_izin'], 0, ',', '.') }}</span>
    </div>
    @endif
    @if($data['potongan_sakit'] > 0)
    <div class="deduction-item">
        <span>Potongan Sakit ({{ $data['sakit_hari'] }} hari):</span>
        <span>- Rp {{ number_format($data['potongan_sakit'], 0, ',', '.') }}</span>
    </div>
    @endif
    @if($data['potongan_alpha'] > 0)
    <div class="deduction-item">
        <span>Potongan Alpha ({{ $data['alpha_hari'] }} hari):</span>
        <span>- Rp {{ number_format($data['potongan_alpha'], 0, ',', '.') }}</span>
    </div>
    @endif
    @if($data['potongan_lain'] > 0)
    <div class="deduction-item">
        <span>Potongan Lain:</span>
        <span>- Rp {{ number_format($data['potongan_lain'], 0, ',', '.') }}</span>
    </div>
    @endif
    <div class="deduction-item total-row">
        <span>Total Potongan:</span>
        <span>- Rp {{ number_format($data['total_potongan'], 0, ',', '.') }}</span>
    </div>
</div>
                            
                            <!-- Total Diterima -->
                            <div class="final-total">
                                <div class="label">TOTAL DITERIMA</div>
                                <div class="value">Rp {{ number_format($data['total_gaji'], 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
            <!-- Di bagian action-buttons di hasil-penggajian.blade.php -->
<div class="action-buttons">
    <a href="{{ route('penggajian.cetak-laporan') }}" class="btn btn-success" target="_blank">
        <i class="fas fa-file-pdf"></i> Cetak Laporan PDF
    </a>
    
    <a href="{{ route('penggajian.cetak-semua-slip') }}" class="btn btn-primary" target="_blank">
        <i class="fas fa-print"></i> Cetak Semua Slip
    </a>
    
    <form action="{{ route('penggajian.simpan') }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit" class="btn btn-warning">
            <i class="fas fa-save"></i> Simpan ke Database
        </button>
    </form>
    
    <a href="{{ route('absensi.index') }}" class="btn btn-info">
        <i class="fas fa-arrow-left"></i> Upload Data Baru
    </a>
</div>


            @else
                <div class="empty-state">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <h3>Tidak Ada Data Penggajian</h3>
                    <p>Silakan proses penggajian terlebih dahulu</p>
                    <a href="{{ route('absensi.index') }}" class="btn btn-primary" style="margin-top: 20px;">
                        <i class="fas fa-upload"></i> Upload Data Absensi
                    </a>
                </div>
            @endif
        </div>
    </div>

    <script>
        // Auto scroll ke atas saat halaman dimuat
        window.addEventListener('load', function() {
            window.scrollTo(0, 0);
        });

        // Confirmation untuk simpan ke database
        document.querySelector('form[action="{{ route('penggajian.simpan') }}"]')?.addEventListener('submit', function(e) {
            if (!confirm('Simpan data penggajian ke database? Data yang sudah disimpan tidak dapat diubah.')) {
                e.preventDefault();
            }
        });

        // Preview file sebelum upload
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function() {
                const fileName = this.files[0]?.name || 'Pilih file';
                const button = this.nextElementSibling;
                if (button) {
                    button.innerHTML = `<i class="fas fa-upload"></i> Upload ${fileName}`;
                }
            });
        });
    </script>
</body>
</html>