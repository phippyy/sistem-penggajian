<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - {{ $month }}/{{ $year }}</title>
    <style>
        /* Reset dan base styling */
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
            font-family: 'Segoe UI', Arial, sans-serif; 
        }

        body { 
            font-size: 7px;
            line-height: 1.1;
            padding: 8px;
            background: #fafafa;
        }

        /* Set ukuran halaman A4 agar pas di PDF */
        @page {
            size: A4 portrait;
            margin: 8mm;
        }

        /* Container untuk 8 slip per halaman A4 */
        .slips-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            grid-template-rows: repeat(4, 1fr);
            gap: 6px;
            width: 100%;
            height: 270mm; /* biar pas di A4 */
        }

        /* Style untuk setiap slip gaji */
        .slip {
            border: 1px solid #85461A;
            border-radius: 6px;
            background: white;
            padding: 6px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 62mm; /* tinggi tiap slip biar pas 4 baris */
            page-break-inside: avoid;
            position: relative;
        }

        /* Header slip */
        .slip-header {
            text-align: center;
            border-bottom: 0.6px solid #F09154;
            padding-bottom: 3px;
            margin-bottom: 3px;
        }

        .slip-header h3 {
            font-size: 8px;
            color: #85461A;
            margin-bottom: 1px;
            font-weight: bold;
        }

        .slip-header p {
            font-size: 6px;
            color: #AD6B52;
        }

        /* Info perusahaan */
        .company-info {
            text-align: center;
            margin-bottom: 3px;
        }

        .company-name {
            font-size: 7px;
            font-weight: bold;
            color: #85461A;
        }

        .company-address {
            font-size: 6px;
            color: #AD6B52;
        }

        /* Info karyawan */
        .employee-info {
            margin-bottom: 3px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            font-size: 6px;
            margin-bottom: 1px;
        }

        .info-label {
            font-weight: 600;
            color: #85461A;
        }

        .info-value {
            color: #333;
            font-weight: 500;
        }

        /* Waktu kerja */
        .time-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1px;
            margin-bottom: 3px;
            font-size: 6px;
        }

        .time-item {
            text-align: center;
            background: rgba(240, 145, 84, 0.1);
            border-radius: 2px;
            padding: 2px;
        }

        .time-label {
            font-weight: 600;
            color: #85461A;
            font-size: 5px;
        }

        .time-value {
            color: #333;
            font-weight: 500;
        }

        /* Ketidakhadiran */
        .absence-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1px;
            margin-bottom: 3px;
            font-size: 6px;
        }

        .absence-item {
            text-align: center;
            background: rgba(249, 181, 69, 0.1);
            border-radius: 2px;
            padding: 1px;
        }

        .absence-label {
            font-weight: 600;
            color: #85461A;
            font-size: 5px;
        }

        .absence-value {
            color: #333;
            font-weight: 500;
        }

        /* Rincian gaji */
        .salary-details {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
            font-size: 6px;
        }

        .salary-details td {
            padding: 2px;
            border-bottom: 0.3px solid #eee;
        }

        .salary-details .label {
            color: #85461A;
            font-weight: 600;
        }

        .salary-details .amount {
            text-align: right;
            font-family: 'Courier New', monospace;
        }

        .salary-details .total-row {
            font-weight: bold;
            background: rgba(133, 70, 26, 0.1);
        }

        /* Badge total */
        .total-badge {
            position: absolute;
            top: 4px;
            right: 4px;
            background: #85461A;
            color: white;
            padding: 1px 3px;
            border-radius: 2px;
            font-size: 5px;
            font-weight: bold;
        }

        /* Footer */
        .slip-footer {
            display: flex;
            justify-content: space-between;
            font-size: 5px;
            border-top: 0.5px dashed #F9B545;
            padding-top: 2px;
        }

        .date {
            color: #AD6B52;
        }

        .signature {
            text-align: center;
        }

        .signature-text {
            font-size: 5px;
            color: #85461A;
        }

        .signature-line {
            width: 20px;
            height: 0.5px;
            background: #85461A;
            margin: 1px auto 0;
        }

        /* Print */
        @media print {
            body {
                background: white;
                -webkit-print-color-adjust: exact;
            }
            .slip {
                box-shadow: none;
            }
            .page-break {
                page-break-after: always;
            }
        }
    </style>
</head>
<body>
    @php
        $slipsPerPage = 8;
        $totalSlips = count($slips);
        $totalPages = ceil($totalSlips / $slipsPerPage);
    @endphp

    @for($page = 0; $page < $totalPages; $page++)
        <div class="slips-container">
            @for($i = 0; $i < $slipsPerPage; $i++)
                @php
                    $index = ($page * $slipsPerPage) + $i;
                    if ($index >= $totalSlips) break;
                    $slip = $slips[$index];
                    
                    // Konversi menit ke jam dan menit
                    $telat_jam = floor($slip['telat_menit'] / 60);
                    $telat_menit = $slip['telat_menit'] % 60;
                    $lembur_jam = floor($slip['lembur_menit'] / 60);
                    $lembur_menit = $slip['lembur_menit'] % 60;
                @endphp
                
                <div class="slip">
                    <!-- Total Badge -->
                    <div class="total-badge">
                        Rp {{ number_format($slip['total_gaji'], 0, ',', '.') }}
                    </div>
                    
                    <!-- Header -->
                    <div class="slip-header">
                        <h3>SLIP GAJI</h3>
                        <p>Periode: {{ $month }}/{{ $year }}</p>
                    </div>
                    
                    <!-- Info Perusahaan -->
                    <div class="company-info">
                        <div class="company-name">PT RANA FIRDA ABADI</div>
                        <div class="company-address">Yogyakarta</div>
                    </div>
                    
                    <!-- Info Karyawan -->
                    <div class="employee-info">
                        <div class="info-row"><span class="info-label">Nama:</span> <span class="info-value">{{ $slip['nama'] }}</span></div>
                        <div class="info-row"><span class="info-label">ID:</span> <span class="info-value">{{ $slip['id_karyawan'] ?? '-' }}</span></div>
                        <div class="info-row"><span class="info-label">Hari Kerja:</span> <span class="info-value">{{ $slip['hari_kerja'] }} hari</span></div>
                    </div>
                    
                    <!-- Detail Waktu -->
                    <div class="time-info">
                        <div class="time-item">
                            <div class="time-label">TERLAMBAT</div>
                            <div class="time-value">{{ $telat_jam }}j {{ $telat_menit }}m</div>
                        </div>
                        <div class="time-item">
                            <div class="time-label">LEMBUR</div>
                            <div class="time-value">{{ $lembur_jam }}j {{ $lembur_menit }}m</div>
                        </div>
                    </div>
                    
                    <!-- Ketidakhadiran -->
                    <div class="absence-info">
                        <div class="absence-item"><div class="absence-label">SAKIT</div><div class="absence-value">{{ $slip['sakit'] }} hari</div></div>
                        <div class="absence-item"><div class="absence-label">IZIN</div><div class="absence-value">{{ $slip['izin'] }} hari</div></div>
                        <div class="absence-item"><div class="absence-label">ALPHA</div><div class="absence-value">{{ $slip['alpha'] }} hari</div></div>
                    </div>
                    
                    <!-- Rincian Gaji -->
                    <table class="salary-details">
                        <tr><td class="label">Gaji Pokok</td><td class="amount">Rp {{ number_format($slip['gaji_pokok'], 0, ',', '.') }}</td></tr>
                        <tr><td class="label">Uang Lembur</td><td class="amount">Rp {{ number_format($slip['uang_lembur'], 0, ',', '.') }}</td></tr>
                        <tr><td class="label">Pot. Telat</td><td class="amount">-Rp {{ number_format($slip['potongan_telat'], 0, ',', '.') }}</td></tr>
                        <tr><td class="label">Pot. Sakit</td><td class="amount">-Rp {{ number_format($slip['potongan_sakit'], 0, ',', '.') }}</td></tr>
                        <tr><td class="label">Pot. Izin</td><td class="amount">-Rp {{ number_format($slip['potongan_izin'], 0, ',', '.') }}</td></tr>
                        <tr><td class="label">Pot. Alpha</td><td class="amount">-Rp {{ number_format($slip['potongan_alpha'], 0, ',', '.') }}</td></tr>
                        <tr class="total-row"><td class="label">TOTAL</td><td class="amount">Rp {{ number_format($slip['total_gaji'], 0, ',', '.') }}</td></tr>
                    </table>
                    
                    <!-- Footer -->
                    <div class="slip-footer">
                        <div class="date">{{ date('d/m/Y H:i') }}</div>
                        <div class="signature">
                            <div class="signature-text">Disetujui</div>
                            <div class="signature-line"></div>
                        </div>
                    </div>
                </div>
            @endfor
        </div>

        @if($page < $totalPages - 1)
            <div class="page-break"></div>
        @endif
    @endfor
</body>
</html>
