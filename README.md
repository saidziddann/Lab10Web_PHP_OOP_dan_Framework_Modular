# Lab10Web - PHP OOP dan Framework Modular

## Deskripsi Project
**Lab10Web** merupakan hasil pengembangan dan integrasi aplikasi CRUD dari **Lab9Web** ke dalam arsitektur **Object-Oriented Programming (OOP)** dan **Framework Modular** berbasis PHP. Aplikasi ini menerapkan pemisahan tanggung jawab (*Separation of Concerns*) melalui *class library* (`Form` dan `Database`), *template* layout bersama (`header`, `sidebar`, `footer`), *front controller* dengan *whitelist routing*, serta *URL rewrite* menggunakan `.htaccess`.

## Kebutuhan Perangkat
- PHP 8.0 atau lebih baru (dengan ekstensi `mysqli` aktif)
- Apache Web Server (XAMPP / Laragon) dengan `mod_rewrite` aktif
- MySQL / MariaDB
- Web Browser & Visual Studio Code

## Langkah Instalasi & Konfigurasi Database
1. Salin folder `Lab10Web` ke direktori *docroot* web server (`C:\xampp\htdocs\Lab10Web` atau `C:\laragon\www\Lab10Web`).
2. Jalankan service **Apache** dan **MySQL** pada XAMPP/Laragon.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`), buat atau pilih database `db_latihan`, lalu import file `database.sql` yang tersedia di root folder proyek.
4. Sesuaikan kredensial koneksi database pada file `config.php` apabila berbeda:
   ```php
   $config = [
       "host"     => "localhost",
       "username" => "root",
       "password" => "",
       "db_name"  => "Lab10Web"
   ];
   ```
5. Akses aplikasi melalui browser pada alamat: `http://localhost/Lab10Web/`

## Struktur Folder
```text
Lab10Web/
├── .htaccess                      # Aturan URL rewrite Apache ke index.php
├── config.php                     # Konfigurasi koneksi database
├── database.sql                   # Skema SQL & data awal (users, kategori, artikel)
├── index.php                      # Front Controller & Whitelist Router
├── README.md                      # Dokumentasi praktikum
├── assets/
│   ├── css/style.css              # Stylesheet tata letak modular & form
│   └── js/
├── class/
│   ├── Database.php               # Class library koneksi MySQLi & Prepared Statement
│   └── Form.php                   # Class library generator form HTML dinamis
├── helpers/
│   └── functions.php              # Fungsi helper (escaping, URL, CSRF, flash message)
├── latihan/
│   ├── mobil.php                  # Praktik class Mobil
│   ├── latihan1_mahasiswa.php     # Latihan 1: Class & Object Mahasiswa
│   ├── latihan2_form.php          # Latihan 2: Form dinamis & penerima POST
│   ├── latihan3_database.php      # Latihan 3: Pengujian koneksi & query Database
│   └── pengayaan_produk.php       # Latihan Pengayaan A: Class Produk
├── module/
│   ├── page/                      # Halaman umum migrasi Lab9Web (home, profil, produk, kontak, 404)
│   ├── user/                      # Modul CRUD Pengguna (index, tambah, ubah, hapus)
│   ├── artikel/                   # Modul CRUD Artikel (index, tambah, ubah, hapus)
│   └── kategori/                  # Modul CRUD Kategori (index, tambah, ubah, hapus)
└── template/
    ├── header.php                 # Template bagian atas & pembuka layout
    ├── sidebar.php                # Template navigasi samping
    └── footer.php                 # Template penutup layout & bagian bawah
```

## Daftar Route
| Route URL | File Modul Tujuan | Keterangan |
|---|---|---|
| `/Lab10Web/` atau `/Lab10Web/home` | `module/page/home.php` | Halaman utama aplikasi |
| `/Lab10Web/profil` | `module/page/profil.php` | Halaman profil mahasiswa |
| `/Lab10Web/produk` | `module/page/produk.php` | Daftar produk & perhitungan diskon |
| `/Lab10Web/kontak` | `module/page/kontak.php` | Form kontak menggunakan class `Form` |
| `/Lab10Web/user/index` | `module/user/index.php` | Menampilkan daftar pengguna (CRUD Read) |
| `/Lab10Web/user/tambah` | `module/user/tambah.php` | Form tambah pengguna (CRUD Create) |
| `/Lab10Web/user/ubah?id={id}` | `module/user/ubah.php` | Form ubah data pengguna (CRUD Update) |
| `/Lab10Web/user/hapus` | `module/user/hapus.php` | Hapus data pengguna via POST + CSRF (CRUD Delete) |
| `/Lab10Web/artikel/index` | `module/artikel/index.php` | Menampilkan daftar artikel |
| `/Lab10Web/artikel/tambah` | `module/artikel/tambah.php` | Form tambah artikel (select, radio, checkbox, textarea) |
| `/Lab10Web/artikel/ubah?id={id}` | `module/artikel/ubah.php` | Form ubah artikel |
| `/Lab10Web/artikel/hapus` | `module/artikel/hapus.php` | Hapus artikel via POST + CSRF |
| `/Lab10Web/kategori/index` | `module/kategori/index.php` | Menampilkan daftar kategori |
| `/Lab10Web/kategori/tambah` | `module/kategori/tambah.php` | Form tambah kategori |
| `/Lab10Web/kategori/ubah?id={id}` | `module/kategori/ubah.php` | Form ubah kategori |
| `/Lab10Web/kategori/hapus` | `module/kategori/hapus.php` | Hapus kategori via POST + CSRF |
| *Rute tidak terdaftar* | `module/page/404.php` | Menampilkan halaman error HTTP 404 |

## Langkah Pengujian
1. **Pengujian Latihan Mandiri:** Buka `/Lab10Web/latihan/mobil.php`, `latihan1_mahasiswa.php`, `latihan2_form.php`, `latihan3_database.php`, dan `pengayaan_produk.php` untuk memastikan seluruh class dasar dan form berfungsi baik.
2. **Pengujian CRUD Pengguna (Integrasi Lab9Web):** Buka menu **Data Pengguna**, tambah pengguna baru, edit data, dan hapus data. Pastikan flash message muncul dan data tersimpan di tabel `users`.
3. **Pengujian CRUD Artikel & Kategori:** Buka menu **Data Kategori** dan **Data Artikel**, uji pengisian input dengan karakter khusus/tanda kutip (`'`, `"`) untuk memverifikasi keamanan *prepared statement*.
4. **Pengujian Routing & 404:** Akses URL acak seperti `/Lab10Web/admin/rahasia` dan pastikan aplikasi merespons dengan halaman **404**.

## Kendala dan Solusi
- **Kendala 1:** Perbedaan driver database pada `Lab9Web` (menggunakan PDO) dengan standar `Database.php` pada Modul Praktikum 10 (menggunakan `MySQLi`).
  **Solusi:** Melakukan refactoring seluruh query CRUD pada modul `user` agar menggunakan method terenkapsulasi (`getAllUsers()`, `insertUser()`, `update()`, `deleteUser()`) di dalam `class/Database.php` berbasis `mysqli` dan *prepared statement*.
- **Kendala 2:** Path aset CSS (`assets/css/style.css`) gagal dimuat saat mengakses URL bersarang seperti `/Lab10Web/user/tambah` karena path relatif.
  **Solusi:** Membuat fungsi helper `baseUrl()` pada `helpers/functions.php` untuk menghasilkan URL absolut dinamis sesuai folder proyek pada server.
- **Kendala 3:** `PATH_INFO` kadang kosong pada beberapa konfigurasi Apache/XAMPP ketika menggunakan `RewriteRule`.
  **Solusi:** Menggunakan fallback `$_SERVER['PATH_INFO'] ?? ($_GET['route'] ?? '/home')` pada `index.php` serta aturan `RewriteRule ^(.*)$ index.php/$1 [QSA,L]` pada `.htaccess`.
