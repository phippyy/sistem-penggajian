<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan Sistem Penggajian - RAFA</title>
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
            line-height: 1.6;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            padding: 30px;
            overflow: hidden;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eaeaea;
        }
        
        .header h1 {
            font-size: 26px;
            font-weight: 600;
            color: #8B4513;
            margin-bottom: 8px;
        }
        
        .subtitle {
            font-size: 16px;
            color: #666;
            background: #f5f5f5;
            padding: 8px 16px;
            border-radius: 5px;
            display: inline-block;
        }
        
        .section {
            margin-bottom: 25px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .section-title {
            background: #8B4513;
            color: white;
            padding: 15px 20px;
            font-size: 18px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-title i {
            font-size: 20px;
        }
        
        .section-content {
            padding: 20px;
            line-height: 1.7;
            color: #333;
        }
        
        ul {
            margin: 0;
            padding-left: 20px;
        }
        
        li {
            margin-bottom: 8px;
        }
        
        strong {
            color: #8B4513;
            font-weight: 600;
        }
        
        .btn-back {
            background: #6c757d;
            padding: 12px 25px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .btn-back:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        
        .highlight-box {
            background: #fff8e1;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 15px 0;
            border-radius: 4px;
        }
        
        .step-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            background: #8B4513;
            color: white;
            border-radius: 50%;
            font-size: 14px;
            font-weight: 600;
            margin-right: 10px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            .header h1 {
                font-size: 22px;
            }
            
            .section-title {
                font-size: 16px;
                padding: 12px 15px;
            }
            
            .section-content {
                padding: 15px;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .container {
                padding: 15px;
            }
            
            .header h1 {
                font-size: 20px;
            }
            
            .subtitle {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Panduan Sistem Penggajian</h1>
            <div class="subtitle">PT Rana Firda Abadi</div>
        </div>

        <!-- Bagian 1 -->
        <div class="section">
            <div class="section-title">
                <i class="fas fa-file-csv"></i>
                <span>1. Cara Konversi Data Absensi (CSV)</span>
            </div>
            <div class="section-content">
                <ul>
                    <li><span class="step-number">1</span>Buka Excel Hasil <strong>Ekstrak Fingerprint Setiap cabang</strong>.</li>
                    <li><span class="step-number">2</span>Copy mulai dari bagian ID pertama</li>
                    <li><span class="step-number">3</span>Paste pada File <strong>Konversi Absensi</strong> dengan klik paste special, centang pilihan <strong>Transpose</strong> pada kolom J pertama</li>
                    <li><span class="step-number">4</span>Setelah paste berhasil, data akan muncul pada baris ke 36</li>
                    <li><span class="step-number">5</span>Copy hasil Konversi, paste value pada <strong>File Untuk Upload Ke Sistem</strong></li>
                    <li><span class="step-number">6</span>Rapikan hasil data seperti bagian jam jika masih terdapat kekosongan atau tidak lengkap maka harus diisi sesuai format agar sistem tidak mengalami error</li>
                    <li><span class="step-number">7</span>Simpan data yang sudah rapi dan siap di proses</li>
                </ul>
            </div>
        </div>
        
        <!-- Bagian 2 -->
        <div class="section">
            <div class="section-title">
                <i class="fas fa-upload"></i>
                <span>2. Cara Upload Data Absensi</span>
            </div>
            <div class="section-content">
                <ul>
                    <li><span class="step-number">1</span>Buka menu <strong>Upload CSV</strong>.</li>
                    <li><span class="step-number">2</span>Pilih <strong>File Untuk Upload Ke Sistem</strong> yang sudah rapi</li>
                    <li><span class="step-number">3</span>Pastikan format sudah sesuai (kolom jam masuk/pulang).</li>
                    <li><span class="step-number">4</span>Setelah upload berhasil, sistem otomatis membaca data.</li>
                </ul>
            </div>
        </div>

        <!-- Bagian 3 -->
        <div class="section">
            <div class="section-title">
                <i class="fas fa-eye"></i>
                <span>3. Cara Melihat Preview Penggajian</span>
            </div>
            <div class="section-content">
                <ul>
                    <li><span class="step-number">1</span>Lanjutkan dengan klik <strong>Lihat Penggajian</strong>.</li>
                    <li><span class="step-number">2</span>Di halaman ini admin bisa:
                        <ul>
                            <li>Mengatur gaji pokok tiap karyawan (dropdown)</li>
                            <li>Menginput sakit, izin, alpha</li>
                            <li>Menginput telat lebih dari 10 menit (x50.000)</li>
                            <li>Menambahkan catatan untuk semua slip gaji</li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bagian 4 -->
        <div class="section">
            <div class="section-title">
                <i class="fas fa-calculator"></i>
                <span>4. Cara Menghitung Gaji</span>
            </div>
            <div class="section-content">
                <ul>
                    <li><span class="step-number">1</span>Setelah input selesai, klik tombol <strong>Hitung Gaji</strong>.</li>
                    <li><span class="step-number">2</span>Sistem akan menampilkan:
                        <ul>
                            <li>Total hari kerja</li>
                            <li>Total telat (menit)</li>
                            <li>Total lembur</li>
                            <li>Potongan absensi</li>
                            <li>Potongan telat 50.000</li>
                            <li>Total gaji akhir</li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bagian 5 -->
        <div class="section">
            <div class="section-title">
                <i class="fas fa-print"></i>
                <span>5. Cetak / Download Slip Gaji</span>
            </div>
            <div class="section-content">
                <ul>
                    <li><span class="step-number">1</span>Gunakan tombol:
                        <ul>
                            <li><strong>Cetak</strong> — untuk print langsung</li>
                            <li><strong>Slip Gabungan</strong> — file PDF semua karyawan</li>
                            <li><strong>Download Per Karyawan</strong> — file PDF masing-masing</li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bagian 6 -->
        <div class="section">
            <div class="section-title">
                <i class="fas fa-lightbulb"></i>
                <span>6. Tips Penggunaan</span>
            </div>
            <div class="section-content">
                <ul>
                    <li><span class="step-number">1</span>Selalu cek ulang jam masuk & pulang jika ada data aneh.</li>
                    <li><span class="step-number">2</span>Gunakan catatan slip gaji untuk memberi info ke karyawan.</li>
                </ul>
                
                <div class="highlight-box">
                    <strong><i class="fas fa-info-circle"></i> Catatan Penting:</strong>
                    <p style="margin-top: 8px;">Pastikan data absensi sudah benar sebelum melakukan perhitungan gaji untuk menghindari kesalahan dalam pembayaran.</p>
                </div>
            </div>
        </div>

        <a href="{{ url()->previous() }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</body>
</html>