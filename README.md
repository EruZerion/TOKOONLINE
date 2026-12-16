# TOKOONLINE

**Aplikasi latihan Laravel 10** — dasar routing, controller, Blade view, dan CRUD data anggota
sebagai fondasi aplikasi toko online sederhana.

[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)](composer.json)
[![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![MySQL](https://img.shields.io/badge/MySQL-supported-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com)
[![License](https://img.shields.io/badge/license-MIT-blue)](LICENSE)

## Tentang

Proyek ini dibuat sebagai latihan mata kuliah pemrograman web: membangun halaman toko online
dengan Laravel, mulai dari route dan controller sederhana sampai CRUD data anggota.

> **Status: proyek latihan (work in progress).** Beberapa bagian masih setengah jadi — lihat
> [Batasan yang diketahui](#batasan-yang-diketahui).

## Fitur yang ada

| Bagian | Keterangan |
| --- | --- |
| Routing dasar | `/helloworld`, `/ambilfile`, `/getlorem` sebagai contoh pengambilan data dari controller |
| CRUD Anggota | Resource route `anggota` dengan halaman index (tabel nama & HP) dan form tambah |
| Layout backend | Kerangka halaman admin di `resources/views/backend` |
| Model User | Model bawaan Laravel + Sanctum |

## Teknologi

- PHP 8.1+ · Laravel 10 · MySQL · Blade · Vite

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate

# sesuaikan DB_* di .env (MySQL), lalu:
php artisan serve
```

Buka <http://127.0.0.1:8000>.

### Skema data

Tabel `anggota` belum punya migrasi (dibuat manual di database). Struktur minimal yang dipakai
controller dan view:

```sql
CREATE TABLE anggota (
    id   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    hp   VARCHAR(30)  NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

## Struktur Proyek

```
app/
├── Http/Controllers/
│   ├── AnggotaController.php   # CRUD anggota
│   ├── HelloWorldController.php
│   ├── HtmlController.php
│   ├── BerandaController.php
│   └── LoginController.php
└── Models/User.php
resources/views/
├── v_Anggota/                 # index, create
├── backend/                   # layout admin + halaman beranda/login
├── ambilfile.Coba.php
├── getlorem.blade.php
└── welcome.blade.php
routes/web.php
```

## Batasan yang diketahui

Proyek ini masih dalam proses belajar, jadi beberapa hal belum lengkap:

- Model `App\Models\Anggota` **belum ada** (baru controller dan view).
- `v_Anggota/create.blade.php` masih memakai `route('kategori.store')`.
- `LoginController` dan `BerandaController` masih kosong.
- Nama folder view `v_Anggota` berbeda huruf besar/kecil dengan pemanggilan `v_anggota`
  (aman di Windows, **gagal di Linux/macOS**).

Daftar ini bisa ditutup satu per satu sebagai latihan berikutnya (lihat [Roadmap](#roadmap)).

## Roadmap

- [ ] Tambah model `Anggota` + migrasi + seeder
- [ ] Lengkapi method `store`, `edit`, `update`, `destroy` di `AnggotaController`
- [ ] Perbaiki konsistensi nama folder view (gunakan huruf kecil)
- [ ] Implementasi login sederhana
- [ ] Tambah tes fitur untuk CRUD anggota

## Pengujian

```bash
php artisan test
# atau
vendor/bin/phpunit
```

## Lisensi

[MIT](LICENSE).
