<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - {{ $slip['nama'] }}</title>
    <style>
    * { 
        margin: 0; 
        padding: 0; 
        box-sizing: border-box; 
        font-family: 'Segoe UI', Arial, sans-serif; 
    }

    body { 
        font-size: 8px;
        line-height: 1.1;
        padding: 3mm;
        background: white;
    }

    .slip {
        border: 1px solid #85461A;
        border-radius: 4px;
        padding: 4mm;
        max-width: 180mm;
        margin: 0 auto;
        background: white;
    }

    /* HEADER COMPACT */
    .header { text-align: center; margin-bottom: 3mm; }
    .company-name { font-size: 11px; font-weight: bold; color: #85461A; }
    .slip-title { font-size: 10px; color: #85461A; font-weight: bold; margin: 1mm 0; }
    .periode { font-size: 8px; color: #AD6B52; }

    /* MAIN LAYOUT - SEMUA DALAM 1 BARIS */
    .main-row {
        display: grid;
        grid-template-columns: 1fr 1fr 1.5fr;
        gap: 2mm;
        margin-bottom: 3mm;
    }

    .info-box, .time-box, .absence-box {
        border: 0.5px solid #F09154;
        border-radius: 3px;
        padding: 2mm;
        background: rgba(240, 145, 84, 0.05);
    }

    .box-title {
        font-size: 8px;
        font-weight: bold;
        color: #85461A;
        text-align: center;
        margin-bottom: 1mm;
        padding-bottom: 1mm;
        border-bottom: 0.5px solid #F09154;
    }

    /* INFO KARYAWAN */
    .employee-name { 
        font-size: 9px; 
        font-weight: bold; 
        color: #85461A; 
        text-align: center;
        margin-bottom: 1mm;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        font-size: 7px;
        margin-bottom: 0.5mm;
    }

    /* TIME & ABSENCE ITEMS */
    .compact-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 7px;
        margin-bottom: 0.5mm;
    }

    .item-label { font-weight: 600; color: #85461A; }
    .item-value { color: #333; }

    /* SALARY TABLE COMPACT */
    .salary-section { margin-bottom: 3mm; }
    .salary-title { 
        font-size: 9px; 
        font-weight: bold; 
        color: #85461A; 
        text-align: center;
        margin-bottom: 1mm;
        background: rgba(240, 145, 84, 0.1);
        padding: 1mm;
        border-radius: 2px;
    }

    .salary-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 7px;
    }

    .salary-table td {
        padding: 1mm 1mm;
        border-bottom: 0.3px solid #eee;
    }

    .salary-table .label { color: #85461A; font-weight: 600; }
    .salary-table .amount { 
        text-align: right; 
        font-family: 'Courier New', monospace;
        font-weight: 500;
    }

    .salary-table .total-row {
        font-weight: bold;
        background: rgba(133, 70, 26, 0.08);
    }

    .salary-table .total-row td {
        border-top: 1px solid #85461A;
        border-bottom: none;
    }

    /* CATATAN COMPACT */
    .catatan-section {
        margin: 2mm 0;
        padding: 2mm;
        background: #fff8e1;
        border-radius: 2px;
        border-left: 2px solid #ffc107;
    }

    .catatan-title {
        font-size: 7px;
        font-weight: bold;
        color: #856404;
        margin-bottom: 0.5mm;
    }

    .catatan-content {
        font-size: 7px;
        color: #856404;
        font-style: italic;
        line-height: 1.1;
        white-space: pre-line;
    }

    /* FOOTER COMPACT */
    .footer {
        display: flex;
        justify-content: space-between;
        align-items: end;
        font-size: 6px;
        margin-top: 2mm;
        padding-top: 2mm;
        border-top: 0.5px dashed #F9B545;
    }

    .print-date { color: #666; }
    .signature { text-align: center; }
    .signature-name { font-weight: bold; color: #85461A; }
    .signature-line { 
        width: 25mm; 
        height: 0.3px; 
        background: #85461A; 
        margin: 1mm auto; 
    }

    @media print {
        body { padding: 3mm !important; }
        .slip { border: 1px solid #85461A; box-shadow: none; }
    }
    </style>
</head>
<body>
    <div class="slip">
        <!-- HEADER -->
        <div class="header">
            <div class="company-name">PT RANA FIRDA ABADI</div>
            <div class="slip-title">SLIP GAJI</div>
            <div class="periode">Periode: {{ $month }}/{{ $year }}</div>
        </div>

        <!-- MAIN ROW - SEMUA DATA DALAM 1 BARIS -->
        <div class="main-row">
            <!-- Info Karyawan -->
            <div class="info-box">
                <div class="employee-name">{{ $slip['nama'] }}</div>
            </div>

            <!-- Waktu Kerja -->
            <div class="time-box">
                <div class="box-title">WAKTU KERJA</div>
                <div class="compact-item">
                    <span class="item-label">TERLAMBAT</span>
                    <span class="item-value">
                        @php
                            $telat_jam = floor($slip['telat_menit'] / 60);
                            $telat_menit = $slip['telat_menit'] % 60;
                        @endphp
                        {{ $telat_jam }}j {{ $telat_menit }}m
                    </span>
                </div>
                <div class="compact-item">
                    <span class="item-label">LEMBUR</span>
                    <span class="item-value">
                        @php
                            $lembur_jam = floor($slip['lembur_menit'] / 60);
                            $lembur_menit = $slip['lembur_menit'] % 60;
                        @endphp
                        {{ $lembur_jam }}j {{ $lembur_menit }}m
                    </span>
                </div>
            </div>

            <!-- Ketidakhadiran -->
            <div class="absence-box">
                <div class="box-title">KETIDAKHADIRAN</div>
                <div class="compact-item">
                    <span class="item-label">SAKIT</span>
                    <span class="item-value">{{ $slip['sakit'] }} hari</span>
                </div>
                <div class="compact-item">
                    <span class="item-label">SAKIT (Dengan Surat)</span>
                    <span class="item-value">{{ $slip['sakitsurat'] }} hari</span>
                </div>
                <div class="compact-item">
                    <span class="item-label">IZIN</span>
                    <span class="item-value">{{ $slip['izin'] }} hari</span>
                </div>
                <div class="compact-item">
                    <span class="item-label">ALPHA</span>
                    <span class="item-value">{{ $slip['alpha'] }} hari</span>
                </div>
            </div>
        </div>

        <!-- RINCIAN GAJI -->
        <div class="salary-section">
            <div class="salary-title">RINCIAN GAJI</div>
            <table class="salary-table">
                <tr>
                    <td class="label">Gaji Pokok</td>
                    <td class="amount">Rp {{ number_format($slip['gaji_pokok'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="label">Uang Lembur</td>
                    <td class="amount">Rp {{ number_format($slip['uang_lembur'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="label">Potongan Telat</td>
                    <td class="amount">- Rp {{ number_format($slip['potongan_telat'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="label">Potongan Sakit</td>
                    <td class="amount">- Rp {{ number_format($slip['potongan_sakit'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="label">Potongan Izin</td>
                    <td class="amount">- Rp {{ number_format($slip['potongan_izin'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="label">Potongan Alpha</td>
                    <td class="amount">- Rp {{ number_format($slip['potongan_alpha'], 0, ',', '.') }}</td>
                </tr>
                <tr class="total-row">
                    <td class="label">TOTAL DITERIMA</td>
                    <td class="amount">Rp {{ number_format($slip['total_gaji'], 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        <!-- CATATAN -->
        @if(!empty($catatan))
        <div class="catatan-section">
            <div class="catatan-title">CATATAN</div>
            <div class="catatan-content">{{ $catatan }}</div>
        </div>
        @endif

        <!-- FOOTER -->
        <div class="footer">
            <div class="signature">
                <div class="signature-line"></div>
                <div class="signature-name">Suprihyadi</div>
                <div>Direktur</div>
            </div>
        </div>
    </div>
</body>
</html>