# Lab9Web - Praktikum 9 PHP Modular

Project latihan berdasarkan Modul Praktikum 9: PHP Modular.

## Fitur
- Template bersama: `views/header.php` dan `views/footer.php`.
- Library function: `formatRupiah()`, `hitungDiskon()`, `validasiEmail()`, `ringkasTeks()`, dan `e()`.
- Router dengan whitelist dan halaman 404.
- CRUD pengguna menggunakan PHP PDO dan MySQL.
- Prepared statement, escaping output, dan token CSRF untuk form perubahan data.

## Kebutuhan
- XAMPP atau Laragon (Apache, PHP, MySQL).
- PHP 7.4+ (disarankan PHP 8+).
- Visual Studio Code dan browser.

## Cara menjalankan
1. Ekstrak folder `Lab9Web` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, pilih file `database.sql`, lalu klik **Go/Kirim**.
5. Buka `http://localhost/Lab9Web/`.

Jika nama database atau akun MySQL berbeda, sesuaikan `config/database.php`.

## Daftar rute
- `index.php` atau `index.php?page=dashboard`
- `index.php?page=profil`
- `index.php?page=kontak`
- `index.php?page=user/list`
- `index.php?page=user/add`
- `index.php?page=user/edit&id=1`
- Rute tidak dikenal akan menampilkan halaman 404.

## Struktur direktori
```text
Lab9Web/
├── index.php
├── database.sql
├── config/database.php
├── views/
│   ├── header.php
│   ├── footer.php
│   ├── dashboard.php
│   ├── profil.php
│   ├── kontak.php
│   └── 404.php
├── helpers/functions.php
├── modules/user/
│   ├── list.php
│   ├── add.php
│   ├── edit.php
│   └── delete.php
└── assets/css/style.css
```

## Pengujian
1. Dashboard, Profil, dan Kontak harus memakai header/footer yang sama.
2. Buka Data Pengguna, tambahkan data, edit data, lalu hapus data.
3. Uji URL `http://localhost/Lab9Web/index.php?page=admin/rahasia`; halaman 404 harus muncul.
4. Uji function format Rupiah dan diskon di dashboard.

## Screenshot untuk laporan
Ambil screenshot: struktur folder VS Code, dashboard, halaman profil/kontak, helper function, daftar pengguna, form tambah/edit, hasil CRUD, dan halaman 404.
## Screenshot Hasil Praktikum

### 1. Struktur Folder
![Struktur Folder](screenshot## Screenshot Hasil Praktikum

### 1. Struktur Folder
![Struktur Folder](screenshots/01-struktur-folder.png)

### 2. Dashboard
![Dashboard](screenshots/02-dashboard.png)

### 3. Halaman Profil
![Halaman Profil](screenshots/03-halaman-profil.png)

### 4. Halaman Kontak
![Halaman Kontak](screenshots/04-halaman-kontak.png)

### 5. Function PHP
![Function PHP](screenshots/05-function-php.png)

### 6. Data Pengguna
![Data Pengguna](screenshots/06-data-pengguna.png)

### 7. Tambah Pengguna
![Tambah Pengguna](screenshots/07-tambah-pengguna.png)

### 8. Edit Pengguna
![Edit Pengguna](screenshots/08-edit-pengguna.png)

### 9. Hapus Pengguna
![Hapus Pengguna](screenshots/09-hapus-pengguna.png)

### 10. Halaman 404
![Halaman 404](screenshots/10-halaman-404.png)s/01-struktur-folder.png)

### 2. Dashboard
![Dashboard](screenshots/02-dashboard.png)

### 3. Halaman Profil
![Halaman Profil](screenshots/03-halaman-profil.png)

### 4. Halaman Kontak
![Halaman Kontak](screenshots/04-halaman-kontak.png)

### 5. Function PHP
![Function PHP](screenshots/05-function-php.png)

### 6. Data Pengguna
![Data Pengguna](screenshots/06-data-pengguna.png)

### 7. Tambah Pengguna
![Tambah Pengguna](screenshots/07-tambah-pengguna.png)

### 8. Edit Pengguna
![Edit Pengguna](screenshots/08-edit-pengguna.png)

### 9. Hapus Pengguna
![Hapus Pengguna](screenshots/09-hapus-pengguna.png)

### 10. Halaman 404
![Halaman 404](screenshots/## Screenshot Hasil Praktikum

### 1. Struktur Folder
![Struktur Folder](screenshots/01-struktur-folder.png)

### 2. Dashboard
![Dashboard](screenshots/02-dashboard.png)

### 3. Halaman Profil
![Halaman Profil](screenshots/03-halaman-profil.png)

### 4. Halaman Kontak
![Halaman Kontak](screenshots/04-halaman-kontak.png)

### 5. Function PHP
![Function PHP](screenshots/05-function-php.png)

### 6. Data Pengguna
![Data Pengguna](screenshots/06-data-pengguna.png)

### 7. Tambah Pengguna
![Tambah Pengguna](screenshots/07-tambah-pengguna.png)

### 8. Edit Pengguna
![Edit Pengguna](screenshots/08-edit-pengguna.png)

### 9. Hapus Pengguna
![Hapus Pengguna](screenshots/09-hapus-pengguna.png)

### 10. Halaman 404
![Halaman 404](screenshots/10-halaman-404.png)10-halaman-404.png)

## Catatan
Bagian CRUD pada project ini menggunakan tabel `users` contoh agar bisa langsung dicoba. Untuk tugas integrasi CRUD dari praktikum sebelumnya, sesuaikan nama tabel/kolom dan pindahkan modul CRUD lama ke struktur modular ini tanpa mengubah salinan project lama.
