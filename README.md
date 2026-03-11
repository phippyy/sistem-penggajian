README.md
Sistem Penggajian Karyawan
Sistem Penggajian Karyawan adalah aplikasi berbasis web yang digunakan untuk membantu proses pengelolaan data karyawan, absensi, serta perhitungan dan pembuatan slip gaji secara otomatis. Sistem ini dirancang untuk mempermudah admin dalam melakukan pengolahan data penggajian dan memungkinkan karyawan untuk melihat slip gaji mereka.
Aplikasi ini dikembangkan menggunakan framework Laravel dan merupakan bagian dari proyek pengembangan sistem informasi untuk pengelolaan data penggajian karyawan.
________________________________________
Fitur Sistem
1. Login Sistem
Sistem memiliki fitur login untuk mengamankan akses pengguna. Terdapat dua jenis pengguna dalam sistem ini:
•	Admin
•	Karyawan
Admin memiliki akses penuh untuk mengelola data, sedangkan karyawan hanya dapat melihat informasi terkait gaji mereka.
________________________________________
2. Dashboard
Dashboard menampilkan ringkasan informasi penting dalam sistem, seperti:
•	Jumlah total karyawan
•	Data absensi
•	Informasi penggajian pada periode tertentu
Dashboard membantu admin melihat kondisi data secara cepat.
________________________________________
3. Manajemen Data Karyawan
Admin dapat mengelola data karyawan yang meliputi:
•	Menambahkan data karyawan
•	Mengedit data karyawan
•	Menghapus data karyawan
•	Melihat daftar seluruh karyawan
Data karyawan ini nantinya akan digunakan dalam proses penggajian.
________________________________________
4. Upload Data Absensi
Sistem memungkinkan admin untuk mengunggah data absensi karyawan melalui file.
Data absensi yang diunggah akan digunakan untuk menghitung gaji berdasarkan:
•	Kehadiran
•	Ketidakhadiran
•	Data absensi lainnya
________________________________________
5. Perhitungan Penggajian
Sistem akan melakukan perhitungan gaji berdasarkan data yang tersedia, seperti:
•	Gaji pokok
•	Data absensi
•	Potongan (jika ada)
Hasil perhitungan akan ditampilkan dalam halaman preview sebelum disimpan.
________________________________________
6. Preview Hasil Penggajian
Setelah proses perhitungan dilakukan, sistem akan menampilkan preview hasil penggajian yang berisi:
•	Nama karyawan
•	Periode penggajian
•	Total gaji
•	Detail perhitungan
Admin dapat melakukan pengecekan sebelum menyimpan data penggajian.
________________________________________
7. Slip Gaji
Sistem dapat menghasilkan slip gaji untuk setiap karyawan yang berisi informasi seperti:
•	Nama karyawan
•	ID karyawan
•	Periode gaji
•	Rincian gaji
•	Total gaji yang diterima
Slip gaji dapat diunduh oleh admin atau diakses oleh karyawan melalui akun mereka.
________________________________________
8. Arsip Penggajian
Data penggajian yang telah disimpan akan masuk ke dalam arsip. Arsip ini berfungsi sebagai riwayat penggajian yang dapat dilihat kembali oleh admin kapan saja.
________________________________________
Teknologi yang Digunakan
Sistem ini dibangun menggunakan beberapa teknologi berikut:
•	Laravel – Framework PHP untuk pengembangan aplikasi web
•	PHP – Bahasa pemrograman utama
•	MySQL – Database untuk penyimpanan data
•	Blade Template – Sistem template dari Laravel
•	HTML, CSS, dan JavaScript – Untuk tampilan antarmuka pengguna
•	Git & GitHub – Untuk manajemen versi kode
________________________________________
Struktur Sistem
Sistem terdiri dari beberapa modul utama:
1.	Autentikasi Pengguna
o	Login
o	Logout
2.	Manajemen Karyawan
o	CRUD data karyawan
3.	Manajemen Absensi
o	Upload data absensi
o	Penyimpanan data absensi
4.	Penggajian
o	Perhitungan gaji
o	Preview hasil penggajian
o	Penyimpanan data penggajian
5.	Slip Gaji
o	Generate slip gaji
o	Download slip gaji
6.	Arsip
o	Penyimpanan riwayat penggajian

