<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Penggajian - RAFA</title>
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
            max-width: 100%;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            padding: 25px;
            overflow: hidden;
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
        
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .summary-card {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            text-align: center;
            border-left: 4px solid #8B4513;
        }
        
        .summary-card h3 {
            font-size: 14px;
            color: #666;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .summary-card .value {
            font-size: 18px;
            font-weight: 600;
            color: #8B4513;
        }
        
        .table-container {
            overflow-x: auto;
            margin-bottom: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            -webkit-overflow-scrolling: touch;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 1200px;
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
            white-space: nowrap;
        }
        
        td {
            padding: 12px 10px;
            text-align: center;
            border-bottom: 1px solid #eee;
            white-space: nowrap;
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
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .currency {
            text-align: right;
            font-family: 'Courier New', monospace;
            font-weight: 500;
        }
        
        .total-gaji {
            text-align: right;
            font-family: 'Courier New', monospace;
            font-weight: 700;
            color: #8B4513;
            background: #fff8e1;
            padding: 8px 12px;
            border-radius: 4px;
        }
        
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 25px;
            flex-wrap: wrap;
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
            text-decoration: none;
        }
        
        .btn-print {
            background: #28a745;
            color: white;
        }
        
        .btn-print:hover {
            background: #218838;
            transform: translateY(-2px);
        }
        
        .btn-back {
            background: #6c757d;
            color: white;
        }
        
        .btn-back:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        
        .btn-download {
            background: #17a2b8;
            color: white;
        }
        
        .btn-download:hover {
            background: #138496;
            transform: translateY(-2px);
        }
        
        .btn-archive {
            background: #6f42c1;
            color: white;
        }
        
        .btn-archive:hover {
            background: #5a32a3;
            transform: translateY(-2px);
        }
        
        .btn-archive:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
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
        
        /* Notification Styles */
        .alert-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            max-width: 400px;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            animation: slideIn 0.3s ease, fadeOut 0.3s ease 2.7s forwards;
        }
        
        .alert-notification.success {
            background: #e6f4ea;
            color: #1e7e34;
            border-left: 4px solid #28a745;
        }
        
        .alert-notification.error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        .alert-notification.warning {
            background: #fff3cd;
            color: #856404;
            border-left: 4px solid #ffc107;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes fadeOut {
            from {
                opacity: 1;
            }
            to {
                opacity: 0;
            }
        }
        
        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 10000;
        }
        
        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #8B4513;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .container {
                padding: 20px;
            }
            
            .summary-cards {
                grid-template-columns: repeat(2, 1fr);
            }
            
            th, td {
                padding: 10px 8px;
                font-size: 12px;
            }
            
            .currency, .total-gaji {
                font-size: 12px;
            }
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .summary-cards {
                grid-template-columns: 1fr;
            }
            
            th, td {
                padding: 8px 6px;
                font-size: 11px;
            }
            
            .header h2 {
                font-size: 20px;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .alert-notification {
                min-width: 250px;
                max-width: 300px;
                right: 10px;
                left: 10px;
                margin: 0 auto;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .container {
                padding: 10px;
            }
            
            th, td {
                padding: 6px 4px;
                font-size: 10px;
            }
            
            .header h2 {
                font-size: 18px;
            }
            
            .period {
                font-size: 13px;
                padding: 6px 12px;
            }
        }
        
        /* Print Styles */
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .container {
                box-shadow: none;
                padding: 0;
            }
            
            .action-buttons, .summary-cards, .loading-overlay {
                display: none;
            }
            
            table {
                box-shadow: none;
                min-width: auto;
            }
            
            thead {
                background: #ddd !important;
                color: black !important;
            }
            
            .table-container {
                overflow: visible;
            }
        }
    </style>
</head>
<body>
    <!-- Loading overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
    </div>
    
    <div class="container">
        <div class="header">
            <h2>Hasil Penggajian</h2>
            <div class="period">Bulan {{ $month }} Tahun {{ $year }}</div>

            @if(!empty($catatan))
            <div class="global-note">
                <strong><i class="fas fa-sticky-note"></i> Catatan untuk Semua Karyawan:</strong>
                <p style="margin: 5px 0 0 0; font-style: italic;">{{ $catatan }}</p>
            </div>
            @endif
        </div>

        <!-- Notification container akan ditempatkan di sini oleh JavaScript -->
        <div id="notificationContainer"></div>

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
                <h3>Total Potongan</h3>
                <div class="value">Rp {{ number_format(array_sum(array_column($hasil, 'total_potongan_absensi')) + array_sum(array_column($hasil, 'potongan_telat')), 0, ',', '.') }}</div>
            </div>
        </div>

        @if(count($hasil) > 0)
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Hari</th>
                        <th>Telat</th>
                        <th>Lembur</th>
                        <th>Gaji Pokok</th>
                        <th>Sakit Dengan Surat</th>
                        <th>Sakit</th>
                        <th>Izin</th>
                        <th>Alpha</th>
                        <th>Telat > 10 Menit (kali)</th>
                        <th>Potongan Telat</th>
                        <th>Potongan Absensi</th>
                        <th>Uang Lembur</th>
                        <th>Total Gaji</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hasil as $h)
                    <tr>
                        <td class="nama" title="{{ $h['nama'] }}">{{ $h['nama'] }}</td>
                        <td>{{ $h['hari_kerja'] }}</td>

                        <!-- Ubah ke format jam + menit -->
                        <td>
                            @php $tm=$h['telat_menit']; @endphp
                            {{ floor($tm/60) }} jam {{ $tm % 60 }} menit
                        </td>

                        <td>
                            @php $lm=$h['lembur_menit']; @endphp
                            {{ floor($lm/60) }} jam {{ $lm % 60 }} menit
                        </td>
                        <td class="currency">Rp {{ number_format($h['gaji_pokok'],0,',','.') }}</td>
                        <td>{{ $h['sakitsurat'] }} hari</td>
                        <td>{{ $h['sakit'] }} hari</td>
                        <td>{{ $h['izin'] }} hari</td>
                        <td>{{ $h['alpha'] }} hari</td>
                        <td>{{ $h['jumlah_telat50'] }} kali</td>
                        <td class="currency">Rp {{ number_format($h['potongan_telat'],0,',','.') }}</td>
                        <td class="currency">Rp {{ number_format($h['total_potongan_absensi'],0,',','.') }}</td>
                        <td class="currency">Rp {{ number_format($h['uang_lembur'],0,',','.') }}</td>
                        <td class="total-gaji">Rp {{ number_format($h['total_gaji'],0,',','.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="action-buttons">
            <button class="btn btn-print" onclick="window.print()">
                <i class="fas fa-print"></i> Cetak
            </button>
            
            <a href="{{ route('penggajian.slip.all') }}" class="btn btn-back">
                <i class="fas fa-file-pdf"></i> Slip Gabungan
            </a>
            <a href="{{ route('penggajian.slip.list') }}" class="btn btn-download">
                <i class="fas fa-download"></i> Download Slip Per Karyawan
            </a>
            <a href="{{ route('penggajian.index') }}" class="btn btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <form action="{{ route('penggajian.simpanSlipDb') }}" method="POST">
    @csrf
    <button type="submit">
        Simpan Slip Gaji & Kirim ke Karyawan
    </button>
</form>
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-clipboard-list"></i>
            <h3>Tidak ada data penggajian</h3>
            <p>Data penggajian untuk bulan {{ $month }} {{ $year }} tidak ditemukan.</p>
        </div>
        @endif
    </div>

    <script>
        // Tambahkan CSRF token meta tag jika belum ada
        if (!document.querySelector('meta[name="csrf-token"]')) {
            const meta = document.createElement('meta');
            meta.name = 'csrf-token';
            meta.content = '{{ csrf_token() }}';
            document.head.appendChild(meta);
        }
        
        // Fungsi untuk menampilkan notifikasi
        function showNotification(message, type = 'success') {
            const container = document.getElementById('notificationContainer');
            
            // Buat elemen notifikasi
            const notification = document.createElement('div');
            notification.className = `alert-notification ${type}`;
            notification.innerHTML = `
                <div style="display: flex; align-items: start; gap: 10px;">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-times-circle' : 'fa-exclamation-triangle'}" 
                       style="font-size: 20px; margin-top: 2px;"></i>
                    <div>
                        <strong>${type === 'success' ? 'Berhasil!' : type === 'error' ? 'Error!' : 'Peringatan!'}</strong>
                        <p style="margin: 5px 0 0 0; font-size: 14px;">${message}</p>
                    </div>
                </div>
            `;
            
            // Tambahkan notifikasi ke container
            container.appendChild(notification);
            
            // Hapus notifikasi setelah 3 detik
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 3000);
        }
        
        // Fungsi untuk simpan arsip dengan AJAX
        async function simpanArsip() {
            const btn = document.getElementById('btnSimpanArsip');
            const loadingOverlay = document.getElementById('loadingOverlay');
            
            // Nonaktifkan tombol dan tampilkan loading
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            loadingOverlay.style.display = 'flex';
            
            try {
                // Ambil data yang diperlukan untuk request
                const csrfToken = '{{ csrf_token() }}';
                const bulan = '{{ $month }}';
                const tahun = '{{ $year }}';
                const catatan = `{{ $catatan ?? "" }}`;
                
                // Kirim request AJAX
                const response = await fetch('{{ route("penggajian.simpanArsip") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        bulan: bulan,
                        tahun: tahun,
                        catatan: catatan,
                        data: @json($hasil)
                    })
                });
                
                const result = await response.json();
                
                if (response.ok && result.success) {
                    showNotification(result.message || 'Arsip berhasil disimpan!', 'success');
                    
                    // Ubah tampilan tombol setelah berhasil
                    btn.innerHTML = '<i class="fas fa-check"></i> Telah Diarsipkan';
                    btn.style.background = '#28a745';
                    btn.disabled = true; // Tetap nonaktif setelah berhasil
                    
                    // Tambahkan atribut data-archived untuk menandai sudah diarsip
                    btn.setAttribute('data-archived', 'true');
                } else {
                    throw new Error(result.message || 'Terjadi kesalahan saat menyimpan');
                }
                
            } catch (error) {
                console.error('Error:', error);
                showNotification(error.message || 'Gagal menyimpan arsip. Silakan coba lagi.', 'error');
                
                // Reset tombol ke state awal
                btn.innerHTML = '<i class="fas fa-archive"></i> Simpan Sebagai Arsip';
                btn.disabled = false;
            } finally {
                loadingOverlay.style.display = 'none';
            }
        }
        
        // Cek apakah tombol sudah diarsipkan sebelumnya (untuk kasus halaman di-refresh)
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('btnSimpanArsip');
            // Anda bisa menambahkan logika untuk mengecek status arsip dari server
            // jika diperlukan
        });
    </script>
</body>
</html>