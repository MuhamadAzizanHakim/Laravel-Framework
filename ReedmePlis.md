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

    ```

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

Method URI Name Keterangan
GET /poliklinik poliklinik.index Menampilkan seluruh data poliklinik
GET /poliklinik/create poliklinik.create Menampilkan form tambah data
POST /poliklinik/add poliklinik.add Menyimpan data poliklinik baru
GET /poliklinik/edit/{id} poliklinik.edit Menampilkan form edit data
PUT /poliklinik/update/{id} poliklinik.update Memperbarui data poliklinik
DELETE /poliklinik/{id} poliklinik.destroy Menghapus data poliklinik

Struktur Tabel poliklinik

Kolom Tipe Data Keterangan
id BIGINT UNSIGNED Primary Key, Auto Increment
nama_poliklinik VARCHAR(255) Nama poliklinik
created_at TIMESTAMP Waktu data dibuat
updated_at TIMESTAMP Waktu data terakhir diperbarui

> > > > > > > 31888c7fcec2d522446168ca8d9ff0178e07be2e
