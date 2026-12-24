<<<<<<< HEAD
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
=======
# Laravel-Framework
Aplikasi web CRUD data poliklinik berbasis Laravel dan MySQL (SB Admin 2) untuk praktikum Job Sheet 11 &amp; 12 mata kuliah Pemrograman Web.

# Laravel CRUD Poliklinik

Aplikasi web manajemen data poliklinik berbasis **Laravel** dan **MySQL** dengan antarmuka **SB Admin 2**. Proyek ini dikerjakan untuk memenuhi praktikum **Job Sheet 11 & 12** mata kuliah Pemrograman Web.

## Identitas

- **Nama:** Muhamad Azizan Hakim
- **NIM:** 25076100
- **Program Studi:** Pendidikan Teknik Informatika, Departemen Teknik Elektronika, Fakultas Teknik — Universitas Negeri Padang
- **Mata Kuliah:** Pemrograman Web (`TIK.61.0028`)
- **Dosen Pengampu:** Dr. Ika Parma Dewi, S.Pd., M.Pd.T.

## Fitur Utama

- **Dashboard:** Tampilan utama untuk Admin, Petugas, dan Pasien menggunakan template SB Admin 2.
- **CRUD Data Poliklinik:**
  - Menampilkan daftar data poliklinik dalam tabel.
  - Menambahkan data poliklinik baru.
  - Mengubah nama poliklinik.
  - Menghapus data poliklinik dengan dialog konfirmasi **SweetAlert2**.
- **Database Migration:** Pembuatan struktur tabel `poliklinik` secara otomatis menggunakan migration Laravel.

## Teknologi yang Digunakan

- **Backend:** PHP, Laravel
- **Database:** MySQL / MariaDB
- **Frontend:** Blade Template, Bootstrap (SB Admin 2), SweetAlert2
- **Tools:** Composer, Git, VS Code

## Instalasi dan Konfigurasi Lokal

1. Clone repositori ini:
   ```bash
   git clone [https://github.com/MuhamadAzizanHakim/laravel-crud-poliklinik.git](https://github.com/MuhamadAzizanHakim/laravel-crud-poliklinik.git)
   cd laravel-crud-poliklinik


2. Install dependensi Composer:
   composer install
   
3. Salin file .env.example menjadi .env lalu generate application key:
   cp .env.example .env
   php artisan key:generate
   
4. Sesuaikan konfigurasi database di file .env:
   APP_ENV=local
   APP_DEBUG=true
   
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=jobsheet
   DB_USERNAME=root
   DB_PASSWORD=
   
5. Jalankan migration untuk membuat tabel di database (pastikan layanan MySQL aktif):
   php artisan migrate
   
6. Jalankan server pengembangan Laravel:
   php artisan serve
   
7. Akses aplikasi melalui browser di:
   [http://127.0.0.1:8000/poliklinik](http://127.0.0.1:8000/poliklinik)
   

Daftar Route Poliklinik

Method	URI	Name	Keterangan
GET	/poliklinik	poliklinik.index	Menampilkan seluruh data poliklinik
GET	/poliklinik/create	poliklinik.create	Menampilkan form tambah data
POST	/poliklinik/add	poliklinik.add	Menyimpan data poliklinik baru
GET	/poliklinik/edit/{id}	poliklinik.edit	Menampilkan form edit data
PUT	/poliklinik/update/{id}	poliklinik.update	Memperbarui data poliklinik
DELETE	/poliklinik/{id}	poliklinik.destroy	Menghapus data poliklinik

Struktur Tabel poliklinik

Kolom	Tipe Data	Keterangan
id	BIGINT UNSIGNED	Primary Key, Auto Increment
nama_poliklinik	VARCHAR(255)	Nama poliklinik
created_at	TIMESTAMP	Waktu data dibuat
updated_at	TIMESTAMP	Waktu data terakhir diperbarui
>>>>>>> 31888c7fcec2d522446168ca8d9ff0178e07be2e
