# Sistem Manajemen User - UTS Pemrograman Web Framework Berbasis (PWBF)

## Deskripsi

Sistem Manajemen User merupakan aplikasi berbasis Laravel 13 yang digunakan untuk mengelola data pengguna dengan sistem autentikasi dan manajemen hak akses berdasarkan role. Aplikasi menyediakan dashboard yang berbeda untuk Admin dan User, serta fitur CRUD Data User yang hanya dapat diakses oleh Admin.

Aplikasi dibangun menggunakan Filament sebagai admin panel modern sehingga pengelolaan data menjadi lebih cepat, terstruktur, dan mudah digunakan.

---

# Fitur Aplikasi

## Autentikasi

* Login
* Register
* Logout

## Manajemen Role

* Admin
* User

## Dashboard

### Dashboard Admin

Admin dapat:

* Mengakses dashboard admin
* Mengakses data user
* Mengubah profil

### Dashboard User

User dapat:

* Mengakses dashboard user
* Melihat data akun
* Mengubah profil pribadi

---

# Teknologi yang Digunakan

Aplikasi ini dibangun menggunakan teknologi berikut:

* **Laravel 13** sebagai framework utama aplikasi
* **Filament** sebagai admin panel
* **Filament Resource** untuk pengelolaan data user
* **Middleware / Policy / Gate** untuk pengaturan hak akses berdasarkan role
* **Authentication bawaan Laravel** untuk proses login dan registrasi
* **Form Validation** untuk validasi data input pengguna
* **Database Migration** untuk pengelolaan struktur database
* **MySQL** sebagai database
* **Composer** sebagai dependency manager PHP
* **Node.js & NPM** untuk pengelolaan asset frontend

---

# Persyaratan Sistem

Pastikan perangkat telah terpasang:

* PHP 8.3 atau lebih baru
* Composer
* MySQL 
* Node.js
* NPM

---

# Instalasi Project

## 1. Masuk ke Folder Project

```bash
cd fadhil_uts_pwbf
```

---

## 2. Install Dependency Laravel

```bash
composer install
```

---

## 3. Install Dependency Frontend

```bash
npm install
```

---

## 4. Copy File Environment

```bash
copy .env.example .env
```

---

## 5. Konfigurasi Database

Buka file `.env` kemudian sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fadhil_uts_pwbf
DB_USERNAME=root
DB_PASSWORD=
```

---

## 6. Generate Application Key

```bash
php artisan key:generate
```

---

## 7. Jalankan Migration Database

```bash
php artisan migrate
```

Jika tersedia seeder:

```bash
php artisan migrate --seed
```

---

## 8. Build Asset Frontend

```bash
npm run build
```

atau untuk mode development:

```bash
npm run dev
```

---

# Menjalankan Server

Jalankan perintah berikut:

```bash
php artisan serve
```

Aplikasi akan berjalan pada:

```text
http://127.0.0.1:8000
```

---

# Cara Login

## URL Login

```text
http://127.0.0.1:8000/login
```

## URL Register

```text
http://127.0.0.1:8000/register
```

## Panel Admin Filament

```text
http://127.0.0.1:8000/admin
```

## Langkah Login

1. Jalankan aplikasi Laravel.
2. Buka browser.
3. Akses halaman login.
4. Masukkan email dan password.
5. Klik tombol **Login**.
6. Sistem akan mengarahkan pengguna ke dashboard sesuai role masing-masing.

---

# Akun Default

Berikut akun yang tersedia pada sistem:

| Nama Lengkap  | Nama Panggilan      | Email                                       | Nomor Telepon | Role  |
| ------------- | ------------------- | ------------------------------------------- | ------------- | ----- |
| admin         | bos besar satu      | [admin@gmail.com](mailto:admin@gmail.com)   | 081818730591  | Admin |
| fadhil h      | bos besar dua       | [fadhil@gmail.com](mailto:fadhil@gmail.com) | 081818730511  | Admin |
| agung laksono | Pengendali NRW 1    | [agung@gmail.com](mailto:agung@gmail.com)   | 0818187305122 | User  |
| Deny          | Pengendali Koperasi | [Deny@gmail.com](mailto:Deny@gmail.com)     | 0818187305133 | User  |

> Password mengikuti data yang tersimpan pada database aplikasi.

---

# Hak Akses Pengguna

## Admin

Admin memiliki hak akses untuk:

* Mengakses Dashboard Admin
* Mengakses Data User
* Mengubah Profil

## User

User memiliki hak akses untuk:

* Mengakses Dashboard User
* Melihat Profil
* Mengubah Profil

---

# Struktur Database

Aplikasi menggunakan beberapa tabel utama sebagai berikut:

## Tabel users

Menyimpan data pengguna sistem.

| Field             | Keterangan                 |
| ----------------- | -------------------------- |
| id                | Primary Key                |
| name              | Nama lengkap pengguna      |
| nickname          | Nama panggilan             |
| email             | Email pengguna             |
| phone             | Nomor telepon              |
| role              | Role pengguna (admin/user) |
| password          | Password pengguna          |
| email_verified_at | Verifikasi email           |
| created_at        | Waktu pembuatan data       |
| updated_at        | Waktu perubahan data       |

---

## Tabel sessions

Menyimpan data sesi login pengguna.

| Field         | Keterangan            |
| ------------- | --------------------- |
| id            | ID sesi               |
| user_id       | Relasi ke tabel users |
| ip_address    | Alamat IP pengguna    |
| user_agent    | Informasi browser     |
| payload       | Data sesi             |
| last_activity | Aktivitas terakhir    |

---

## Tabel cache

Digunakan Laravel untuk menyimpan data cache aplikasi.

---

## Tabel jobs

Digunakan Laravel untuk proses queue/background jobs.

---

# Struktur Menu

## Menu Admin

* Dashboard
* Edit Profile
* Logout
* Data User

## Menu User

* Dashboard
* Edit Profile
* Logout

---

# Pengembang

**Nama:** Fadhil Herwanto 

**NIM:** 8113240018

**Mata Kuliah:** Pemrograman Web Framework Berbasis (PWBF)

**Framework:** Laravel 13 + Filament
