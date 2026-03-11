<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview & Edit Absensi - RAFA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #f5f5f5; padding: 20px; }
        .container { max-width: 1400px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%); color: white; padding: 25px; text-align: center; }
        .content { padding: 30px; }
        
        .karyawan-card { 
            border: 1px solid #ddd; 
            border-radius: 10px; 
            margin-bottom: 30px; 
            overflow: hidden;
            background: white;
        }
        
        .card-header { 
            background: #f8f9fa; 
            padding: 20px; 
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .bonus-potongan-section {
            background: #fff8e1;
            padding: 20px;
            border-bottom: 1px solid #ffd54f;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .input-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .input-group label {
            font-weight: 600;
            color: #8B4513;
            font-size: 14px;
        }
        
        .input-rupiah {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .input-rupiah .rp-label {
            position: absolute;
            left: 12px;
            color: #666;
            font-weight: 500;
            z-index: 2;
        }
        
        .input-rupiah input {
            padding-left: 40px;
            padding-right: 12px;
            width: 100%;
            height: 45px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            text-align: right;
            transition: all 0.3s ease;
        }
        
        .input-rupiah input:focus {
            border-color: #8B4513;
            outline: none;
            box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
        }
        
        .card-body { 
            padding: 20px; 
        }
        
        .absensi-section {
            margin-top: 15px;
        }
        
        .absensi-toggle {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            background: #f8f9fa;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid #ddd;
        }
        
        .absensi-toggle:hover {
            background: #e9ecef;
        }
        
        .absensi-toggle .title {
            font-weight: 600;
            color: #8B4513;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .absensi-toggle .toggle-icon {
            transition: transform 0.3s ease;
        }
        
        .absensi-content {
            margin-top: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .absensi-content.collapsed {
            display: none;
        }
        
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: center; border: 1px solid #ddd; }
        th { background: #8B4513; color: white; }
        
        .btn { 
            padding: 12px 25px; 
            margin: 5px; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-success { 
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%); 
            color: white; 
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        
        .btn-primary { 
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); 
            color: white; 
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
        }
        
        .btn-warning { 
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%); 
            color: #000; 
        }
        
        /* Style untuk input dan select */
        input[type="time"], select {
            padding: 8px;
            border: 2px solid #ddd;
            border-radius: 6px;
            width: 100%;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        input[type="time"]:focus, select:focus {
            border-color: #8B4513;
            outline: none;
            box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
        }
        
        .status-hadir { background: #d4edda; }
        .status-libur { background: #e2e3e5; }
        .status-sakit { background: #fff3cd; }
        .status-izin { background: #cce7ff; }
        .status-alpha { background: #f8d7da; }
        
        .empty-cell { 
            background: #fff3cd; 
            color: #856404;
            font-style: italic;
            padding: 8px;
        }
        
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
            font-weight: 500;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: #8B4513;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        @media (max-width: 768px) {
            .bonus-potongan-section {
                grid-template-columns: 1fr;
            }
            
            th, td {
                padding: 8px 6px;
                font-size: 12px;
            }
            
            .input-rupiah input {
                height: 40px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-edit"></i> Preview & Edit Absensi</h1>
            <p>Edit data absensi dan input bonus/potongan sebelum proses penggajian</p>
        </div>
        
        <div class="content">
            @if(session('error'))
                <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            <form id="preview-form" action="{{ route('absensi.save-preview') }}" method="POST">
                @csrf
                
                @foreach($groupedData as $karyawan)
                <div class="karyawan-card">
                    <div class="card-header">
                        <div>
                            <h3 style="margin: 0; color: #8B4513;">{{ $karyawan['nama'] }}</h3>
                            <p style="margin: 5px 0 0 0; color: #666;">
                                ID: {{ $karyawan['id_karyawan'] }} | {{ $karyawan['jabatan'] }} - {{ $karyawan['cabang'] }}
                            </p>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 14px; color: #8B4513; font-weight: 500;">
                                Gaji Pokok: Rp {{ number_format($karyawan['gaji_pokok'], 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    
                    <!-- 🆕 SECTION BARU: Input Bonus & Potongan -->
                    <div class="bonus-potongan-section">
                        <div class="input-group">
                            <label for="bonus-{{ $karyawan['id_karyawan'] }}">
                                <i class="fas fa-gift"></i> Bonus Tambahan
                            </label>
                            <div class="input-rupiah">
                                <span class="rp-label">Rp</span>
                                <input type="text" 
                                       id="bonus-{{ $karyawan['id_karyawan'] }}"
                                       name="bonus[{{ $karyawan['id_karyawan'] }}]"
                                       value="0"
                                       class="rupiah-input"
                                       data-target="bonus-display-{{ $karyawan['id_karyawan'] }}"
                                       placeholder="0">
                            </div>
                            <div style="font-size: 12px; color: #666; text-align: right;">
                                Tampilan: <span id="bonus-display-{{ $karyawan['id_karyawan'] }}">Rp 0</span>
                            </div>
                        </div>
                        
                        <div class="input-group">
                            <label for="potongan-{{ $karyawan['id_karyawan'] }}">
                                <i class="fas fa-money-bill-wave"></i> Potongan Lainnya
                            </label>
                            <div class="input-rupiah">
                                <span class="rp-label">Rp</span>
                                <input type="text" 
                                       id="potongan-{{ $karyawan['id_karyawan'] }}"
                                       name="potongan_lain[{{ $karyawan['id_karyawan'] }}]"
                                       value="0"
                                       class="rupiah-input"
                                       data-target="potongan-display-{{ $karyawan['id_karyawan'] }}"
                                       placeholder="0">
                            </div>
                            <div style="font-size: 12px; color: #666; text-align: right;">
                                Tampilan: <span id="potongan-display-{{ $karyawan['id_karyawan'] }}">Rp 0</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <div class="absensi-section">
                            <!-- Toggle untuk membuka/menutup data absensi -->
                            <div class="absensi-toggle" onclick="toggleAbsensi('absensi-{{ $karyawan['id_karyawan'] }}', this)">
                                <div class="title">
                                    <i class="fas fa-calendar-alt"></i> Data Absensi Harian
                                </div>
                                <div class="toggle-icon">
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            
                            <!-- Konten data absensi yang bisa dibuka/ditutup -->
                            <div id="absensi-{{ $karyawan['id_karyawan'] }}" class="absensi-content collapsed">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Jam Masuk</th>
                                            <th>Jam Pulang</th>
                                            <th>Keterangan</th>
                                            <th>Edit Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($karyawan['absensi'] as $index => $absen)
                                        @php
                                            $isLibur = empty($absen['jam_masuk']) && empty($absen['jam_pulang']);
                                            $currentStatus = $isLibur ? 'libur' : 'hadir';
                                        @endphp
                                        <tr class="status-{{ $currentStatus }}">
                                            <td>{{ $absen['tanggal'] }}</td>
                                            <td>
                                                @if($isLibur)
                                                    <span class="empty-cell">LIBUR</span>
                                                @else
                                                    <input type="time" 
                                                           name="edited_data[{{ $karyawan['id_karyawan'] }}][{{ $index }}][jam_masuk]" 
                                                           value="{{ $absen['jam_masuk'] }}"
                                                           onchange="updateKeterangan(this)">
                                                @endif
                                            </td>
                                            <td>
                                                @if($isLibur)
                                                    <span class="empty-cell">LIBUR</span>
                                                @else
                                                    <input type="time" 
                                                           name="edited_data[{{ $karyawan['id_karyawan'] }}][{{ $index }}][jam_pulang]" 
                                                           value="{{ $absen['jam_pulang'] }}"
                                                           onchange="updateKeterangan(this)">
                                                @endif
                                            </td>
                                            <td>
                                                <span id="keterangan-{{ $karyawan['id_karyawan'] }}-{{ $index }}">
                                                    {{ $absen['keterangan'] }}
                                                </span>
                                            </td>
                                            <td>
                                                <select name="edited_data[{{ $karyawan['id_karyawan'] }}][{{ $index }}][manual_type]" 
                                                        onchange="updateStatus(this, '{{ $karyawan['id_karyawan'] }}', {{ $index }})">
                                                    <option value="">-- Auto --</option>
                                                    <option value="sakit">Sakit</option>
                                                    <option value="izin">Izin</option>
                                                    <option value="alpha">Alpha</option>
                                                    <option value="libur">Libur</option>
                                                </select>
                                            </td>
                                            
                                            <!-- Hidden fields -->
                                            <input type="hidden" name="edited_data[{{ $karyawan['id_karyawan'] }}][{{ $index }}][tanggal]" value="{{ $absen['tanggal'] }}">
                                            <input type="hidden" name="edited_data[{{ $karyawan['id_karyawan'] }}][{{ $index }}][nama]" value="{{ $karyawan['nama'] }}">
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

                <div class="actions">
                    <a href="{{ route('absensi.index') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Upload
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-calculator"></i> Simpan & Lanjut ke Penggajian
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Format Rupiah
        function formatRupiah(angka) {
            if (!angka) return '0';
            
            let number_string = angka.toString().replace(/[^,\d]/g, ''),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);
                
            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            
            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return 'Rp ' + rupiah;
        }

        function formatInputRupiah(input) {
            let value = input.value.replace(/[^\d]/g, '');
            input.value = value;
            
            let displayElement = document.getElementById(input.getAttribute('data-target'));
            if (displayElement) {
                displayElement.textContent = formatRupiah(value);
            }
        }

        // Initialize Rupiah inputs
        document.addEventListener('DOMContentLoaded', function() {
            const rupiahInputs = document.querySelectorAll('.rupiah-input');
            rupiahInputs.forEach(input => {
                // Format initial value
                formatInputRupiah(input);
                
                // Add event listener
                input.addEventListener('input', function() {
                    formatInputRupiah(this);
                });
                
                // Add focus behavior
                input.addEventListener('focus', function() {
                    this.select();
                });
            });
        });

        // Fungsi untuk toggle data absensi
        function toggleAbsensi(absensiId, toggleElement) {
            const absensiContent = document.getElementById(absensiId);
            const toggleIcon = toggleElement.querySelector('.toggle-icon i');
            
            if (absensiContent.classList.contains('collapsed')) {
                // Buka konten
                absensiContent.classList.remove('collapsed');
                toggleIcon.classList.remove('fa-chevron-down');
                toggleIcon.classList.add('fa-chevron-up');
            } else {
                // Tutup konten
                absensiContent.classList.add('collapsed');
                toggleIcon.classList.remove('fa-chevron-up');
                toggleIcon.classList.add('fa-chevron-down');
            }
        }

        // Existing functions
        function updateKeterangan(input) {
            const row = input.closest('tr');
            const jamMasuk = row.querySelector('input[name*="[jam_masuk]"]').value;
            const jamPulang = row.querySelector('input[name*="[jam_pulang]"]').value;
            const keteranganSpan = row.querySelector('[id^="keterangan-"]');
            
            if (!jamMasuk || !jamPulang) {
                keteranganSpan.textContent = 'DATA TIDAK LENGKAP';
                return;
            }
            
            const masuk = new Date('1970-01-01T' + jamMasuk + 'Z');
            const pulang = new Date('1970-01-01T' + jamPulang + 'Z');
            const jamKerja = (pulang - masuk) / (1000 * 60 * 60);
            
            keteranganSpan.textContent = 'Hadir ' + jamKerja.toFixed(2) + ' jam';
        }
        
        function updateStatus(select, karyawanId, index) {
            const row = select.closest('tr');
            const jamMasukInput = row.querySelector('input[name*="[jam_masuk]"]');
            const jamPulangInput = row.querySelector('input[name*="[jam_pulang]"]');
            const keteranganSpan = row.querySelector('#keterangan-' + karyawanId + '-' + index);
            
            // Reset class status
            row.className = '';
            
            switch(select.value) {
                case 'sakit':
                    row.classList.add('status-sakit');
                    keteranganSpan.textContent = 'SAKIT';
                    clearJamInput(jamMasukInput, jamPulangInput);
                    break;
                case 'izin':
                    row.classList.add('status-izin');
                    keteranganSpan.textContent = 'IZIN';
                    clearJamInput(jamMasukInput, jamPulangInput);
                    break;
                case 'alpha':
                    row.classList.add('status-alpha');
                    keteranganSpan.textContent = 'ALPHA';
                    clearJamInput(jamMasukInput, jamPulangInput);
                    break;
                case 'libur':
                    row.classList.add('status-libur');
                    keteranganSpan.textContent = 'LIBUR';
                    clearJamInput(jamMasukInput, jamPulangInput);
                    break;
                default:
                    row.classList.add('status-hadir');
                    if (jamMasukInput && jamPulangInput && jamMasukInput.value && jamPulangInput.value) {
                        updateKeterangan(jamMasukInput);
                    } else {
                        keteranganSpan.textContent = 'DATA TIDAK LENGKAP';
                    }
                    break;
            }
        }
        
        function clearJamInput(jamMasukInput, jamPulangInput) {
            if (jamMasukInput) jamMasukInput.value = '';
            if (jamPulangInput) jamPulangInput.value = '';
        }
        
        // Set status awal untuk setiap row
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('tr').forEach(row => {
                if (row.classList.contains('status-libur')) {
                    const select = row.querySelector('select');
                    if (select) select.value = 'libur';
                }
            });
        });

        // Validasi form sebelum submit
        document.getElementById('preview-form').addEventListener('submit', function(e) {
            let isValid = true;
            const rupiahInputs = document.querySelectorAll('.rupiah-input');
            
            rupiahInputs.forEach(input => {
                const value = input.value.replace(/[^\d]/g, '');
                if (value === '' || parseInt(value) < 0) {
                    input.style.borderColor = '#dc3545';
                    isValid = false;
                } else {
                    input.style.borderColor = '#28a745';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Harap periksa input bonus dan potongan!');
            }
        });
    </script>
</body>
</html>