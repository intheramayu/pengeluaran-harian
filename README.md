# Aplikasi Pengeluaran Harian

Aplikasi web sederhana berbasis PHP Native dan MySQL/MariaDB untuk mencatat, mengelola, memfilter, dan menghitung total pengeluaran harian.

## Teknologi

- PHP Native
- MySQL / MariaDB
- MySQLi Procedural dengan Prepared Statement
- HTML5, CSS3, Bootstrap 5
- Vanilla JavaScript
- Apache (XAMPP/Laragon)

## Struktur Folder

```text
pengeluaran-harian/
├── config/
│   ├── koneksi.php
│   └── functions.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
├── index.php
├── tambah.php
├── edit.php
├── update.php
├── hapus.php
├── database.sql
└── README.md
```

## Instalasi

1. Salin folder proyek ke direktori web server, misalnya `htdocs` pada XAMPP atau `www` pada Laragon.
2. Buat database dan tabel dengan mengimpor `database.sql` melalui phpMyAdmin atau terminal MySQL.
3. Sesuaikan konfigurasi database pada `config/koneksi.php` jika username, password, host, atau nama database berbeda.
4. Jalankan Apache dan MySQL/MariaDB.
5. Buka aplikasi di browser, contoh:

```text
http://localhost/pengeluaran-harian/
```

## Fitur

- Tambah pengeluaran dengan validasi field wajib, tanggal, dan nominal positif.
- Lihat daftar seluruh pengeluaran.
- Edit data pengeluaran.
- Hapus data dengan konfirmasi JavaScript.
- Total pengeluaran otomatis dalam format Rupiah.
- Filter data dan total berdasarkan rentang tanggal.
- Query database menggunakan Prepared Statement untuk mengurangi risiko SQL Injection.
- Index pada kolom `tanggal` untuk membantu performa filter.

## Format Rupiah

Nominal ditampilkan dengan format:

```php
echo "Rp " . number_format($nominal, 0, ',', '.');
```

## Catatan Keamanan

Validasi sisi klien hanya membantu usability. Validasi utama tetap dilakukan di sisi server sebelum data disimpan atau diperbarui.
