# CI4_Project_25.240.0055

Agiel Prasetyo - NIM 25.240.0055 - Kelas 3P41

CodeIgniter 4.7.6 + AdminLTE 3.2.0 (Bootstrap 4).

## Kebutuhan
PHP 8.2 atau lebih baru, dengan ekstensi `intl` dan `mbstring` aktif.
Di XAMPP: buka `php.ini`, hapus `;` di depan `extension=intl`, lalu restart.

## Menjalankan
1. Ekstrak ZIP.
2. Buka terminal di folder proyek, jalankan: `php spark serve`
3. Buka http://localhost:8080 (Dashboard) dan http://localhost:8080/profil

Tidak perlu `composer install` (memakai paket instalasi manual resmi).

## Mengganti data diri
Edit `app/Config/Mahasiswa.php`. Untuk foto, simpan di `public/assets/img/`
lalu ubah nilai `$foto`. Statistik dan jadwal di `app/Controllers/Dashboard.php`
adalah data contoh.

## Struktur utama
    app/Config/Routes.php          rute: /, /dashboard, /profil
    app/Config/Mahasiswa.php       data diri
    app/Controllers/Dashboard.php
    app/Controllers/Mahasiswa.php
    app/Views/layout/              header, sidebar, topbar, footer, main
    app/Views/dashboard/index.php
    app/Views/mahasiswa/profil.php
    public/assets/                 css, js, img, vendor

## Cara kerja layout
- Halaman memanggil `$this->extend('layout/main')`.
- Isi halaman ditulis di antara `$this->section('content')` dan `$this->endSection()`.
- `main.php` menyisipkan header, topbar, sidebar, footer dengan `$this->include()`,
  dan menampilkan isi halaman dengan `$this->renderSection('content')`.

## Menambah halaman baru
Buat method di controller, tambahkan rute, buat view yang meng-extend
`layout/main`, lalu tambahkan menu di `sidebar.php`.
