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


## Catatan
Bagian CRUD pada project ini menggunakan tabel `users` contoh agar bisa langsung dicoba. Untuk tugas integrasi CRUD dari praktikum sebelumnya, sesuaikan nama tabel/kolom dan pindahkan modul CRUD lama ke struktur modular ini tanpa mengubah salinan project lama.
