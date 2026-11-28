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
![Struktur Folder](screenshots/<img width="227" height="352" alt="Screenshot 2026-11-29 000506" src="https://github.com/user-attachments/assets/e9862681-03ea-456e-98c6-ab3a4fb06082" />
01-struktur-folder.png)

### 2. Dashboard
![Dashboard](screenshots/0<img width="782" height="488" alt="Screenshot 2026-11-28 234400" src="https://github.com/user-attachments/assets/038b02bd-113d-43f2-8c2f-c7600b5a9ca7" />
2-dashboard.png)

### 3. Halaman Profil
![Halaman Profil](screenshots/03-ha<img width="449" height="358" alt="Screenshot 2026-11-28 234501" src="https://github.com/user-attachments/assets/e838ca09-e13f-4410-8871-8ac0a5bfaa39" />
laman-profil.png)

### 4. Halaman Kontak
![Halaman Kontak](screenshots/04-<img width="384" height="304" alt="Screenshot 2026-11-28 234522" src="https://github.com/user-attachments/assets/c58a3938-1983-4cec-9031-506edb7ff087" />
halaman-kontak.png)

### 5. Function PHP
![Function PHP](screenshots/05-fu<img width="724" height="118" alt="Screenshot 2026-11-29 001159" src="https://github.com/user-attachments/assets/d1545244-85b1-4020-80cd-722d1c09459e" />
nction-php.png)

### 6. Data Pengguna
![Data Pengguna](screenshots/06-d<img width="788" height="313" alt="Screenshot 2026-11-29 000921" src="https://github.com/user-attachments/assets/472f884e-539b-4374-8d13-865b5f376842" />
ata-pengguna.png)

### 7. Tambah Pengguna
![Tambah Pengguna](screenshots/07-t<img width="293" height="299" alt="Screenshot 2026-11-29 000820" src="https://github.com/user-attachments/assets/3ad7e31e-5edc-43cf-b98d-b33e69da784e" />
ambah-pengguna.png)

### 8. Edit Pengguna
![Edit Pengguna](screenshots/08<img width="293" height="300" alt="Screenshot 2026-11-29 000658" src="https://github.com/user-attachments/assets/8501bda7-4f80-4f03-9efe-29a5b71c39ab" />
-edit-pengguna.png)

### 9. Hapus Pengguna
![Hapus Pengguna](screenshots/09-hap<img width="793" height="478" alt="Screenshot 2026-11-28 224446" src="https://github.com/user-attachments/assets/0483afb8-0302-4957-adf9-14aa372319a9" />
us-pengguna.png)

### 10. Halaman 404
![Halaman 404](screenshots<img width="790" height="396" alt="Screenshot 2026-11-28 225004" src="https://github.com/user-attachments/assets/2aee8474-f134-47ea-b4d0-eb6bfad84378" />
/10-halaman-404.png)


## Catatan
Bagian CRUD pada project ini menggunakan tabel `users` contoh agar bisa langsung dicoba. Untuk tugas integrasi CRUD dari praktikum sebelumnya, sesuaikan nama tabel/kolom dan pindahkan modul CRUD lama ke struktur modular ini tanpa mengubah salinan project lama.
