# Lab10Web_php_oop - Praktikum 10 & 11: PHP OOP, Framework Modular, dan Autentikasi
Tugas ini adalah lanjutan dari praktikum 10 dan tugas ini menggunakan folder project praktikum 10

## Deskripsi Project

Aplikasi web berbasis PHP Object-Oriented Programming (OOP) yang melanjutkan kerangka modular Praktikum 10 dengan integrasi fitur autentikasi dan manajemen sesi Praktikum 11. Aplikasi ini memisahkan logika ke dalam _class library_ (`Database`, `Form`, dan `Auth`), konfigurasi database terpusat (`config.php`), _front controller_ dengan _whitelist routing_ (`index.php`), _URL rewrite_ (`.htaccess`), komponen _template_ dinamis (`header`, `sidebar`, `footer`), serta pembatasan hak akses berbasis status login dan _role_.

## Kebutuhan Perangkat

- Windows 10/11
- XAMPP (Apache dengan `mod_rewrite` aktif & MySQL / MariaDB)
- PHP 8.x
- Browser, Visual Studio Code, dan Git

## Instalasi dan Konfigurasi Database

1. Jalankan layanan **Apache** dan **MySQL** melalui XAMPP Control Panel.
2. Letakkan folder proyek `Lab10Web_php_oop` di dalam direktori `C:\xampp\htdocs\`.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`) dan siapkan database berikut:
   - **`latihan1`** (database utama aplikasi modular):
     - `data_barang` (`id_barang`, `nama`, `kategori`, `harga_jual`, `harga_beli`, `stok`, `gambar`)
     - `artikel` (`id_artikel`, `judul`, `kategori`, `status`, `tag`, `isi`, `created_at`)
     - `kategori` (`id_kategori`, `nama_kategori`, `keterangan`)
     - `users` (`id`, `nama`, `email`, `password_hash`, `role`)
   - **`latihan_oop`** (database latihan mandiri `latihan3.php`):
     - `users` (`id`, `nama`, `email`)
4. Sesuaikan kredensial `host`, `username`, `password`, dan `db_name` (`latihan1`) pada file `config.php`.
5. Pastikan modul `mod_rewrite` dan direktif `AllowOverride All` aktif pada konfigurasi Apache (`C:\xampp\apache\conf\httpd.conf`).

## Perubahan Skema Tabel `users` (Praktikum 11)

Tabel `users` pada database `latihan1` menyimpan kredensial pengguna secara aman dengan _password hash_ satu arah (`password_hash()`) dan _role_ default `'user'`:

```sql
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);
```
