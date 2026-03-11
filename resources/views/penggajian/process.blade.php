<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji Bulanan - RAFA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Arial', sans-serif; }
        body { background: #f5f5f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%); color: white; padding: 25px; text-align: center; }
        .content { padding: 30px; }
        
        .salary-card { 
            border: 1px solid #ddd; 
            border-radius: 10px; 
            margin-bottom: 20px; 
            overflow: hidden;
            background: white;
        }
        
        .card-header { 
            background: #f8f9fa; 
            padding: 15px 20px; 
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-body { padding: 20px; }
        
        .employee-info { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 10px; 
            margin-bottom: 15px;
        }
        
        .info-item { 
            background: #f8f9fa; 
            padding: 10px; 
            border-radius: 5px; 
            text-align: center;
        }
        
        .info-label { 
            font-size: 12px; 
            color: #666; 
            margin-bottom: 5px;
        }
        
        .info-value { 
            font-size: 14px; 
            font-weight: bold; 
            color: #333;
        }
        
        .salary-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 20px;
        }
        
        .income-section, .deduction-section {
            padding: 15px;
            border-radius: 8px;
        }
        
        .income-section { background: #e8f5e8; border: 1px solid #28a745; }
        .deduction-section { background: #f8d7da; border: 1px solid #dc3545; }
        
        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }
        
        .income-item, .deduction-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        
        .total-row {
            font-weight: bold;
            font-size: 16px;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 2px solid rgba(0,0,0,0.2);
        }
        
        .attendance-summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin: 15px 0;
        }
        
        .attendance-item {
            text-align: center;
            padding: 10px;
            border-radius: 5px;
            background: #e3f2fd;
        }
        
        .btn { 
            padding: 10px 20px; 
            margin: 5px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-success { background: #28a745; color: white; }
        .btn-primary { background: #007bff; color: white; }
        
        .actions { 
            text-align: center; 
            margin-top: 30px; 
            padding-top: 20px; 
            border-top: 1px solid #ddd;
        }
        
        .detail-toggle {
            background: none;
            border: none;
            color: #8B4513;
            cursor: pointer;
            font-size: 14px;
        }
        
        .absensi-detail {
            margin-top: 15px;
            display: none;
        }
        
        .detail-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        
        .detail-table th,
        .detail-table td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: center;
        }
        
        .detail-table th {
            background: #f8f9fa;
        }
        
        .status-hadir { color: #28a745; }
        .status-izin { color: #17a2b8; }
        .status-sakit { color: #fd7e14; }
        .status-alpha { color: #dc3545; }
        .status-libur { color: #6c757d; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-money-bill-wave"></i> Slip Gaji Bulanan</h1>
            <p>Periode: {{ date('F Y') }} - Total Karyawan: {{ count($processedData) }}</p>
        </div>
        
        <div class="content">
            @if(session('success'))
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if(count($processedData) > 0)
                @foreach($processedData as $index => $data)
                <div class="salary-card">
                    <div class="card-header">
                        <div>
                            <h3 style="margin: 0; color: #8B4513;">{{ $data['nama'] }}</h3>
                            <p style="margin: 5px 0 0 0; color: #666; font-size: 14px;">
                                ID: {{ $data['id_karyawan'] }} | {{ $data['jabatan'] }} - {{ $data['cabang'] }}
                            </p>
                        </div>
                        <button class="detail-toggle" onclick="toggleDetail({{ $index }})">
                            <i class="fas fa-list"></i> Lihat Detail Absensi
                        </button>
                    </div>
                    
                    <div class="card-body">
                        <!-- Summary Kehadiran -->
                        <div class="attendance-summary">
                            <div class="attendance-item">
                                <div class="info-label">Hari Kerja</div>
                                <div class="info-value">{{ $data['hari_kerja'] }} hari</div>
                            </div>
                            <div class="attendance-item">
                                <div class="info-label">Izin</div>
                                <div class="info-value">{{ $data['hari_izin'] }} hari</div>
                            </div>
                            <div class="attendance-item">
                                <div class="info-label">Sakit</div>
                                <div class="info-value">{{ $data['hari_sakit'] }} hari</div>
                            </div>
                            <div class="attendance-item">
                                <div class="info-label">Alpha</div>
                                <div class="info-value">{{ $data['hari_alpha'] }} hari</div>
                            </div>
                        </div>

                        <!-- Info Jam Kerja -->
                        <div class="employee-info">
                            <div class="info-item">
                                <div class="info-label">Total Jam Kerja</div>
                                <div class="info-value">{{ $data['total_jam_kerja'] }} jam</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Rata-rata per Hari</div>
                                <div class="info-value">{{ $data['rata_jam_per_hari'] }} jam</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Efisiensi</div>
                                <div class="info-value">
                                    @php
                                        $efisiensi = ($data['hari_kerja'] / ($data['hari_kerja'] + $data['hari_izin'] + $data['hari_sakit'] + $data['hari_alpha'])) * 100;
                                    @endphp
                                    {{ round($efisiensi, 1) }}%
                                </div>
                            </div>
                        </div>
                        
                        <!-- Rincian Gaji & Potongan -->
                        <div class="salary-section">
                            <!-- Pendapatan -->
                            <div class="income-section">
                                <div class="section-title">PENDAPATAN</div>
                                <div class="income-item">
                                    <span>Gaji Pokok:</span>
                                    <span>Rp {{ number_format($data['gaji_pokok'], 0, ',', '.') }}</span>
                                </div>
                                <div class="income-item total-row">
                                    <span>Total Pendapatan:</span>
                                    <span>Rp {{ number_format($data['gaji_pokok'], 0, ',', '.') }}</span>
                                </div>
                            </div>
                            
                            <!-- Potongan -->
                            <div class="deduction-section">
                                <div class="section-title">POTONGAN</div>
                                @if($data['potongan_izin'] > 0)
                                <div class="deduction-item">
                                    <span>Izin ({{ $data['hari_izin'] }} hari):</span>
                                    <span>- Rp {{ number_format($data['potongan_izin'], 0, ',', '.') }}</span>
                                </div>
                                @endif
                                @if($data['potongan_sakit'] > 0)
                                <div class="deduction-item">
                                    <span>Sakit ({{ $data['hari_sakit'] }} hari):</span>
                                    <span>- Rp {{ number_format($data['potongan_sakit'], 0, ',', '.') }}</span>
                                </div>
                                @endif
                                @if($data['potongan_alpha'] > 0)
                                <div class="deduction-item">
                                    <span>Alpha ({{ $data['hari_alpha'] }} hari):</span>
                                    <span>- Rp {{ number_format($data['potongan_alpha'], 0, ',', '.') }}</span>
                                </div>
                                @endif
                                <div class="deduction-item total-row">
                                    <span>Total Potongan:</span>
                                    <span>- Rp {{ number_format($data['total_potongan'], 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Total Diterima -->
                        <div style="text-align: center; margin-top: 20px; padding: 15px; background: #8B4513; color: white; border-radius: 8px;">
                            <div style="font-size: 14px;">TOTAL DITERIMA</div>
                            <div style="font-size: 24px; font-weight: bold;">Rp {{ number_format($data['total_gaji'], 0, ',', '.') }}</div>
                        </div>
                        
                        <!-- Detail Absensi -->
                        <div class="absensi-detail" id="detail-{{ $index }}">
                            <h4 style="margin-bottom: 10px; color: #666;">Detail Absensi Harian</h4>
                            <table class="detail-table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Masuk</th>
                                        <th>Pulang</th>
                                        <th>Jam Kerja</th>
                                        <th>Status</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data['absensi_detail'] as $detail)
                                    <tr>
                                        <td>{{ $detail['tanggal'] }}</td>
                                        <td>{{ $detail['jam_masuk'] ?: '-' }}</td>
                                        <td>{{ $detail['jam_pulang'] ?: '-' }}</td>
                                        <td>{{ $detail['jam_kerja'] }} jam</td>
                                        <td class="status-{{ $detail['status'] }}">
                                            {{ ucfirst($detail['status']) }}
                                        </td>
                                        <td>{{ $detail['keterangan'] }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endforeach

                <div class="actions">
                    <button class="btn btn-success" onclick="window.print()">
                        <i class="fas fa-print"></i> Print Semua Slip
                    </button>
                    <a href="{{ route('absensi.index') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> Upload Data Baru
                    </a>
                </div>
            @else
                <div style="text-align: center; padding: 50px 20px; background: #f8f9fa; border-radius: 10px;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 48px; color: #dc3545; margin-bottom: 15px;"></i>
                    <h3 style="color: #dc3545;">Tidak Ada Data untuk Diproses</h3>
                    <p>Data penggajian tidak ditemukan. Silakan upload data absensi terlebih dahulu.</p>
                    <a href="{{ route('absensi.index') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Upload Absensi
                    </a>
                </div>
            @endif
        </div>
    </div>

    <script>
        function toggleDetail(index) {
            const detail = document.getElementById('detail-' + index);
            const button = event.target;
            
            if (detail.style.display === 'none' || detail.style.display === '') {
                detail.style.display = 'block';
                button.innerHTML = '<i class="fas fa-chevron-up"></i> Sembunyikan Detail';
            } else {
                detail.style.display = 'none';
                button.innerHTML = '<i class="fas fa-list"></i> Lihat Detail Absensi';
            }
        }

        // Auto expand first card
        document.addEventListener('DOMContentLoaded', function() {
            const firstDetail = document.getElementById('detail-0');
            if (firstDetail) {
                firstDetail.style.display = 'block';
                const firstButton = document.querySelector('.detail-toggle');
                if (firstButton) {
                    firstButton.innerHTML = '<i class="fas fa-chevron-up"></i> Sembunyikan Detail';
                }
            }
        });
    </script>
</body>
</html>