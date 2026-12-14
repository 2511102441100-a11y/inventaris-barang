# Sistem Manajemen Inventaris Barang

Aplikasi web untuk mencatat barang, kategori, serta stok masuk dan keluar, dibuat dengan HTML5, CSS3 native, PHP native (mysqli), dan MySQL.

## Fitur

- Register, login, logout (session, `password_hash()`, `password_verify()`)
- CRUD barang dan CRUD kategori (relasi satu kategori ke banyak barang)
- Pencatatan stok masuk/keluar beserta riwayat; stok tidak bisa minus
- Status ketersediaan otomatis: Tersedia, Menipis, Habis
- Pencarian (`LIKE`) dan filter kategori serta status
- Upload foto barang (JPG/PNG/WEBP, maksimal 2 MB, pemeriksaan ekstensi dan isi file)
- Prepared statement, `htmlspecialchars()`, dan token CSRF
- Tampilan responsif tanpa framework CSS

## Instalasi di localhost

Kebutuhan: PHP 8.1 atau lebih baru dan MySQL/MariaDB (XAMPP atau Laragon).

1. Salin folder `project-web` ke `C:\xampp\htdocs\` (XAMPP) atau `C:\laragon\www\` (Laragon).
2. Jalankan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, pilih `database.sql`, lalu klik **Go**/**Import**. Database `db_inventaris` dibuat otomatis.
4. Jika MySQL Anda memakai password, ubah `config/koneksi.php`.
5. Buka `http://localhost/project-web/`.

Di Linux/macOS, pastikan folder `assets/uploads` dapat ditulis oleh web server.

## Akun demo

| Username | Password |
|----------|----------|
| `admin`  | `admin123` |

Semua akun yang login memiliki hak akses yang sama.

## Struktur folder

```
project-web/
├── assets/css/style.css
├── assets/uploads/        foto yang diunggah
├── config/koneksi.php     koneksi database
├── includes/              fungsi, header, footer, form barang
├── auth/                  login, register, logout
├── pages/                 dashboard, tambah, edit, hapus, kategori, stok
├── database.sql
└── index.php
```

## Skema database

- `users` 1 - N `transaksi_stok`
- `kategori` 1 - N `barang`
- `barang` 1 - N `transaksi_stok`
