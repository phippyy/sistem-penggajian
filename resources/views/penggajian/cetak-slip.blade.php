<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - {{ $data['nama'] }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: #f8f9fa;
            padding: 20px;
        }
        
        .slip-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            position: relative;
        }
        
        .header {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" opacity="0.1"><text x="50%" y="50%" font-size="80" text-anchor="middle" dominant-baseline="middle" fill="white">RAFA</text></svg>');
            background-size: cover;
        }
        
        .company-info {
            position: relative;
            z-index: 2;
        }
        
        .company-name {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .company-address {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .slip-title {
            font-size: 28px;
            font-weight: 600;
            margin-top: 10px;
        }
        
        .content {
            padding: 30px;
        }
        
        .employee-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #8B4513;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        
        .info-label {
            font-weight: 500;
            color: #666;
        }
        
        .info-value {
            font-weight: 600;
            color: #333;
        }
        
        .salary-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }
        
        .income-section, .deduction-section {
            padding: 20px;
            border-radius: 10px;
        }
        
        .income-section {
            background: linear-gradient(135deg, #e8f5e8 0%, #d4edda 100%);
            border: 2px solid #28a745;
        }
        
        .deduction-section {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            border: 2px solid #dc3545;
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
        
        .salary-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        
        .total-row {
            font-weight: 700;
            font-size: 16px;
            margin-top: 10px;
            padding-top: 12px;
            border-top: 2px solid rgba(0,0,0,0.2);
        }
        
        .final-total {
            text-align: center;
            margin: 25px 0;
            padding: 25px;
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            color: white;
            border-radius: 12px;
            position: relative;
            overflow: hidden;
        }
        
        .final-total::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        }
        
        .final-label {
            font-size: 16px;
            margin-bottom: 8px;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }
        
        .final-value {
            font-size: 32px;
            font-weight: 700;
            position: relative;
            z-index: 2;
        }
        
        .note-section {
            margin-top: 30px;
            padding: 20px;
            background: #fff8e1;
            border-radius: 8px;
            border-left: 4px solid #ffc107;
        }
        
        .note-title {
            font-weight: 600;
            color: #8B4513;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .note-content {
            color: #666;
            line-height: 1.5;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px dashed #ddd;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .signature {
            text-align: center;
        }
        
        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #333;
            width: 200px;
            display: inline-block;
        }
        
        .print-info {
            text-align: right;
            color: #666;
            font-size: 12px;
        }
        
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 80px;
            color: rgba(139, 69, 19, 0.05);
            font-weight: 700;
            pointer-events: none;
            z-index: 0;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .slip-container {
                box-shadow: none;
                margin: 0;
            }
            
            .watermark {
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="slip-container">
        <div class="watermark">RAFA PAYROLL</div>
        
        <div class="header">
            <div class="company-info">
                <div class="company-name">RANA FIRDA ABADI</div>
                <div class="company-address">YOGYAKARTA</div>
                <div class="slip-title">SLIP GAJI KARYAWAN</div>
            </div>
        </div>
        
        <div class="content">
            <!-- Info Karyawan -->
            <div class="employee-info">
                <div>
                    <div class="info-item">
                        <span class="info-label">Nama Karyawan:</span>
                        <span class="info-value">{{ $data['nama'] }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">ID Karyawan:</span>
                        <span class="info-value">{{ $data['id_karyawan'] }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Jabatan:</span>
                        <span class="info-value">{{ $data['jabatan'] }}</span>
                    </div>
                </div>
                <div>
                    <div class="info-item">
                        <span class="info-label">Periode:</span>
                        <span class="info-value">Bulan {{ $month }} Tahun {{ $year }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Cabang:</span>
                        <span class="info-value">{{ $data['cabang'] }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Tanggal Cetak:</span>
                        <span class="info-value">{{ date('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Summary Kehadiran -->
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 25px;">
                <div style="text-align: center; padding: 15px; background: #e3f2fd; border-radius: 8px;">
                    <div style="font-size: 12px; color: #666;">Hari Kerja</div>
                    <div style="font-size: 18px; font-weight: 600; color: #1976d2;">{{ $data['hari_kerja'] }} hari</div>
                </div>
                <div style="text-align: center; padding: 15px; background: #fff3e0; border-radius: 8px;">
                    <div style="font-size: 12px; color: #666;">Izin</div>
                    <div style="font-size: 18px; font-weight: 600; color: #f57c00;">{{ $data['izin_hari'] }} hari</div>
                </div>
                <div style="text-align: center; padding: 15px; background: #fce4ec; border-radius: 8px;">
                    <div style="font-size: 12px; color: #666;">Sakit</div>
                    <div style="font-size: 18px; font-weight: 600; color: #c2185b;">{{ $data['sakit_hari'] }} hari</div>
                </div>
                <div style="text-align: center; padding: 15px; background: #ffebee; border-radius: 8px;">
                    <div style="font-size: 12px; color: #666;">Alpha</div>
                    <div style="font-size: 18px; font-weight: 600; color: #d32f2f;">{{ $data['alpha_hari'] }} hari</div>
                </div>
            </div>
            
            <!-- Rincian Gaji -->
            <div class="salary-details">
                <!-- Pendapatan -->
                <div class="income-section">
                    <div class="section-title">
                        <i class="fas fa-arrow-up"></i> PENDAPATAN
                    </div>
                    <div class="salary-item">
                        <span>Gaji Pokok</span>
                        <span>Rp {{ number_format($data['gaji_pokok'], 0, ',', '.') }}</span>
                    </div>
                    @if($data['uang_lembur'] > 0)
                    <div class="salary-item">
                        <span>Uang Lembur</span>
                        <span>Rp {{ number_format($data['uang_lembur'], 0, ',', '.') }}</span>
                    </div>
                    @endif
                    @if($data['bonus'] > 0)
                    <div class="salary-item">
                        <span>Bonus</span>
                        <span>Rp {{ number_format($data['bonus'], 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="salary-item total-row">
                        <span>Total Pendapatan</span>
                        <span>Rp {{ number_format($data['gaji_pokok'] + $data['uang_lembur'] + $data['bonus'], 0, ',', '.') }}</span>
                    </div>
                </div>
                
                <!-- Potongan -->
                <div class="deduction-section">
                    <div class="section-title">
                        <i class="fas fa-arrow-down"></i> POTONGAN
                    </div>
                    @if($data['potongan_telat'] > 0)
                    <div class="salary-item">
                        <span>Potongan Telat</span>
                        <span>- Rp {{ number_format($data['potongan_telat'], 0, ',', '.') }}</span>
                    </div>
                    @endif
                    @if($data['potongan_izin'] > 0)
                    <div class="salary-item">
                        <span>Potongan Izin</span>
                        <span>- Rp {{ number_format($data['potongan_izin'], 0, ',', '.') }}</span>
                    </div>
                    @endif
                    @if($data['potongan_sakit'] > 0)
                    <div class="salary-item">
                        <span>Potongan Sakit</span>
                        <span>- Rp {{ number_format($data['potongan_sakit'], 0, ',', '.') }}</span>
                    </div>
                    @endif
                    @if($data['potongan_alpha'] > 0)
                    <div class="salary-item">
                        <span>Potongan Alpha</span>
                        <span>- Rp {{ number_format($data['potongan_alpha'], 0, ',', '.') }}</span>
                    </div>
                    @endif
                    @if($data['potongan_lain'] > 0)
                    <div class="salary-item">
                        <span>Potongan Lainnya</span>
                        <span>- Rp {{ number_format($data['potongan_lain'], 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="salary-item total-row">
                        <span>Total Potongan</span>
                        <span>- Rp {{ number_format($data['total_potongan'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Total Diterima -->
            <div class="final-total">
                <div class="final-label">TOTAL YANG DITERIMA</div>
                <div class="final-value">Rp {{ number_format($data['total_gaji'], 0, ',', '.') }}</div>
            </div>
            
            <!-- Catatan -->
            <div class="note-section">
                <div class="note-title">
                    <i class="fas fa-sticky-note"></i> Catatan
                </div>
                <div class="note-content">
                    <p>1. Slip gaji ini sah dan dapat digunakan sebagai bukti pembayaran</p>
                    <p>2. Apabila terdapat perbedaan jumlah, harap segera menghubungi HRD</p>
                    <p>3. Pembayaran dilakukan melalui transfer bank setiap tanggal 25</p>
                    <p style="margin-top: 10px; font-style: italic;">"Terima kasih atas kerja keras dan dedikasi Anda"</p>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="footer">
                <div class="signature">
                    <div>Disetujui oleh,</div>
                    <div class="signature-line"></div>
                    <div style="margin-top: 5px; font-weight: 500;">Manager HRD</div>
                </div>
                <div class="print-info">
                    <div>Dicetak otomatis oleh sistem</div>
                    <div>RAFA Payroll System</div>
                    <div>{{ date('d F Y H:i:s') }}</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>