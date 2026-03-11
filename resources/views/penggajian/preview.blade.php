<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Penggajian - RAFA</title>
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
            line-height: 1.4;
        }
        
        .container {
            max-width: 1400px;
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
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-control {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        textarea.form-control {
            resize: vertical;
            min-height: 80px;
        }
        
        .table-container {
            overflow-x: auto;
            margin-bottom: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        
        thead {
            background: #8B4513;
            color: white;
            position: sticky;
            top: 0;
        }
        
        th {
            padding: 12px 10px;
            text-align: center;
            font-weight: 500;
            font-size: 12px;
        }
        
        td {
            padding: 12px 10px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        
        tbody tr:nth-child(even) {
            background: #f9f9f9;
        }
        
        tbody tr:hover {
            background: #f1f1f1;
            transition: background 0.2s;
        }
        
        .nama {
            text-align: left;
            font-weight: 500;
        }
        
        .info-box {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #0d6efd;
        }
        
        .info-box h5 {
            color: #0d6efd;
            margin-bottom: 10px;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: #8B4513;
            color: white;
        }
        
        .btn-primary:hover {
            background: #654321;
            transform: translateY(-2px);
        }
        
        .btn-back {
            background: #6c757d;
            color: white;
            text-decoration: none;
            margin-right: 10px;
        }
        
        .btn-back:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            th, td {
                padding: 8px 6px;
                font-size: 12px;
            }
            
            .header h2 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Preview Penggajian</h2>
            <div class="period">Bulan {{ $month }} Tahun {{ $year }}</div>
        </div>
        
        <form action="{{ route('penggajian.hitung') }}" method="POST">
            @csrf
            <input type="hidden" name="month" value="{{ $month }}">
            <input type="hidden" name="year" value="{{ $year }}">
            
            <!-- Input Catatan untuk Semua Karyawan -->
            <div class="form-group">
                <label for="catatan" style="font-weight: bold; display: block; margin-bottom: 8px;">
                    <i class="fas fa-sticky-note"></i> Catatan untuk Semua Karyawan:
                </label>
                <textarea name="catatan" id="catatan" class="form-control" rows="3" 
                          placeholder="Masukkan catatan yang akan muncul di semua slip gaji...">{{ old('catatan') }}</textarea>
                <small style="color: #666;">Catatan ini akan muncul di semua slip gaji karyawan</small>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Hari Kerja</th>
                            <th>Telat (menit)</th>
                            <th>Lembur (menit)</th>
                            <th>Gaji Pokok</th>
                            <th>Sakit Dengan Surat (hari)</th>
                            <th>Sakit (hari)</th>
                            <th>Izin (hari)</th>
                            <th>Alpha (hari)</th>
                            <th>Telat > 10Menit (x50.000)</th>
                            <th>Tanggal Kosong</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rows as $row)
                        <tr>
                            <td class="nama">{{ $row['nama'] }}</td>
                            <td>{{ $row['hari_kerja'] }}</td>
                            <td>
                                @php $t=$row['telat_menit']; @endphp
                                {{ floor($t/60) }} jam {{ $t % 60 }} menit
                            </td>

                            <td>
                                @php $l=$row['lembur_menit']; @endphp
                                {{ floor($l/60) }} jam {{ $l % 60 }} menit
                            </td>

                            <td>
                                <select name="gaji_pokok[{{ $row['id_karyawan'] }}]" class="form-control" style="min-width: 140px;">
                                    <option value="" disabled selected>- Pilih Gaji Pokok -</option>
                                    @php
                                        $opsiGaji = [
                                            1800000,
                                            1900000,
                                            1950000,
                                            2000000,
                                            2100000,
                                            2200000,
                                            2250000,
                                            2300000,
                                            2350000,
                                            2400000,
                                            2450000,
                                            2500000,
                                            2550000,
                                            2600000,
                                            2700000,
                                            2750000,
                                            2900000
                                        ];
                                    @endphp
                                    @foreach($opsiGaji as $gaji)
                                        <option value="{{ $gaji }}"
                                            {{ old('gaji_pokok.' . $row['id_karyawan']) == $gaji ? 'selected' : '' }}>
                                            Rp {{ number_format($gaji, 0, ',', '.') }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" name="sakitsurat[{{ $row['id_karyawan'] }}]" 
                                       value="0" class="form-control" min="0" style="max-width: 80px;">
                            </td>
                            <td>
                                <input type="number" name="sakit[{{ $row['id_karyawan'] }}]" 
                                       value="0" class="form-control" min="0" style="max-width: 80px;">
                            </td>
                            <td>
                                <input type="number" name="izin[{{ $row['id_karyawan'] }}]" 
                                       value="0" class="form-control" min="0" style="max-width: 80px;">
                            </td>
                            <td>
                                <input type="number" name="alpha[{{ $row['id_karyawan'] }}]" 
                                       value="0" class="form-control" min="0" style="max-width: 80px;">
                            </td>
                            <td>
                                <input type="number" 
                                    name="telat50[{{ $row['id_karyawan'] }}]"
                                    value="0"
                                    min="0"
                                    class="form-control"
                                    style="max-width: 80px;">
                            </td>


                            <td>
                                @if(count($row['tanggal_kosong']) > 0)
                                @foreach($row['tanggal_kosong'] as $tgl)
                            <span style="color: white; background:red; padding:3px 6px; border-radius:4px; margin:2px; display:inline-block;">
                            {{ $tgl }}
                                        </span>
                                    @endforeach
                                @else
                                    <span style="color: green;">Lengkap</span>
                                @endif
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div style="display: flex; gap: 15px;">
                <a href="{{ url()->previous() }}" class="btn btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-calculator"></i> Hitung Gaji
                </button>
            </div>
        </form>
    </div>
</body>
</html>