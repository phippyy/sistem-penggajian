
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - RAFA</title>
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
            background: #f5f5f5;
            color: #333;
        }
        .navbar {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .navbar-brand {
            font-size: 20px;
            font-weight: 600;
        }
        .navbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .btn-logout {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .btn-logout:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .dashboard-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .dashboard-header h1 {
            color: #8B4513;
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .dashboard-header p {
            color: #666;
            font-size: 16px;
        }
        
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            border-left: 4px solid #8B4513;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        
        .card-icon {
            font-size: 30px;
            color: #8B4513;
            margin-bottom: 15px;
        }
        
        .card-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }
        
        .card-description {
            color: #666;
            font-size: 14px;
            margin-bottom: 20px;
            line-height: 1.5;
        }
        
        .btn-card {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #8B4513;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-card:hover {
            background: #A0522D;
            transform: translateY(-2px);
        }
        
        .stats-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .stats-title {
            font-size: 20px;
            font-weight: 600;
            color: #8B4513;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .stat-item {
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            background: #f9f9f9;
        }
        
        .stat-value {
            font-size: 24px;
            font-weight: 600;
            color: #8B4513;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            color: #666;
        }
        
        @media (max-width: 768px) {
            .cards-grid {
                grid-template-columns: 1fr;
            }
            
            .navbar {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-brand">
            <i class="fas fa-money-bill-wave"></i> Sistem Penggajian RAFA
        </div>
        <div class="navbar-user">
            <span>Halo, Admin</span>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </nav>
    
    <!-- Dashboard Content -->
    <div class="container">
        <div class="dashboard-header">
            <h1>Dashboard Admin</h1>
            <p>Kelola sistem penggajian karyawan dengan mudah</p>
        </div>
        
        <!-- Statistik Cepat -->
        <div class="stats-section">
            <h2 class="stats-title">Statistik Bulan Ini</h2>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-value">{{ $totalAbsensi ?? 0 }}</div>
                    <div class="stat-label">Data Absensi</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">Rp {{ number_format($totalPenggajian ?? 0, 0, ',', '.') }}</div>
                    <div class="stat-label">Total Penggajian</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">{{ $bulanIni }}</div>
                    <div class="stat-label">Periode Saat Ini</div>
                </div>
            </div>
        </div>
        
        <!-- Menu Utama -->
        <div class="cards-grid">
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-upload"></i>
                </div>
                <h3 class="card-title">Upload Absensi</h3>
                <p class="card-description">
                    Unggah file CSV berisi data absensi karyawan untuk diproses dalam perhitungan gaji.
                </p>
                <a href="{{ route('absensi.index') }}" class="btn-card">
                    <i class="fas fa-arrow-right"></i> Akses Modul
                </a>
            </div>
            
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-calculator"></i>
                </div>
                <h3 class="card-title">Penggajian</h3>
                <p class="card-description">
                    Hitung gaji karyawan berdasarkan data absensi, lembur, dan ketidakhadiran.
                </p>
                <a href="{{ route('penggajian.index') }}" class="btn-card">
                    <i class="fas fa-arrow-right"></i> Akses Modul
                </a>
            </div>
            
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <h3 class="card-title">Slip Gaji</h3>
                <p class="card-description">
                    Generate dan unduh slip gaji untuk semua karyawan atau per individu.
                </p>
                <a href="{{ route('penggajian.slip.list') }}" class="btn-card">
                    <i class="fas fa-arrow-right"></i> Akses Modul
                </a>
            </div>

            <div class="card">
    <div class="card-icon">
        <i class="fas fa-users"></i>
    </div>
    <h3 class="card-title">Data Karyawan</h3>
    <p class="card-description">
        Kelola data karyawan, jabatan, cabang, dan gaji pokok.
    </p>
    <a href="{{ route('karyawan.index') }}" class="btn-card">
        <i class="fas fa-arrow-right"></i> Akses Modul
    </a>
</div>

   {{--        <div class="card">
                <div class="card-icon">
                    <i class="fas fa-archive"></i>
                </div>
                <h3 class="card-title">Arsip Gaji</h3>
                <p class="card-description">
                    Riwayat arsip penggajian per bulan dan tahun.
                </p>
                <a href="{{ url('/arsip') }}" class="btn-card">
                    <i class="fas fa-folder-open"></i> Arsip Gaji
                </a>
            </div>
--}}  
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h3 class="card-title">Panduan</h3>
                <p class="card-description">
                    Panduan lengkap cara penggunaan Sistem.
                </p>
                <a href="{{ route('panduan.index') }}" class="btn-card">
                    <i class="fas fa-book"></i> Panduan Sistem
                </a>
            </div>
        </div>
    </div>
</body>
</html>