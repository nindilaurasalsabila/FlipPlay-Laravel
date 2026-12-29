# FlipPlay - Backend API

FlipPlay adalah platform hiburan digital untuk menampilkan dan mengelola berbagai konten hiburan seperti film, series, anime, drama, manga, dan light novel.

Backend FlipPlay dikembangkan menggunakan Laravel sebagai REST API yang bertanggung jawab menangani autentikasi pengguna, pengelolaan data media, koleksi pengguna, serta fitur Creator Studio.

Frontend dan backend FlipPlay disimpan dalam dua repository GitHub yang terpisah.

## Repository

**Backend Repository:**

https://github.com/nindilaurasalsabila/FlipPlay-Laravel

**Frontend Repository:**

https://github.com/nindilaurasalsabila/FlipPlay

## Teknologi yang Digunakan

- PHP
- Laravel
- MySQL
- REST API
- JWT Authentication
- Laravel Eloquent ORM
- Laravel Migration
- Laravel Public Storage
- Postman

## Persyaratan

Sebelum menjalankan backend, pastikan sudah menginstal:

- PHP sesuai persyaratan project.
- Composer.
- MySQL.
- Web browser.
- Postman.
- Repository frontend FlipPlay untuk menjalankan aplikasi secara terintegrasi.

## Instalasi dan Konfigurasi

### 1. Clone Repository Backend

```bash
git clone https://github.com/nindilaurasalsabila/FlipPlay-Laravel.git
```

Masuk ke folder proyek:

```bash
cd FlipPlay-Laravel
```

### 2. Install Dependencies

Jalankan perintah:

```bash
composer install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Pada Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Buka file `.env`, kemudian sesuaikan konfigurasi database MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=flipplay
DB_USERNAME=root
DB_PASSWORD=
```

Buat database bernama `flipplay` melalui MySQL atau phpMyAdmin jika belum tersedia.

Sesuaikan username dan password database dengan konfigurasi MySQL lokal.

Jangan mengunggah file `.env` yang berisi informasi rahasia ke repository GitHub.

### 4. Generate Application Key

Jalankan perintah:

```bash
php artisan key:generate
```

### 5. Jalankan Migration

Pastikan database MySQL sudah tersedia dan konfigurasi `.env` sudah benar.

Kemudian jalankan:

```bash
php artisan migrate
```

Perintah tersebut digunakan untuk membuat struktur tabel database berdasarkan migration Laravel.

### 6. Konfigurasi Storage

Jalankan perintah:

```bash
php artisan storage:link
```

Perintah tersebut membuat symbolic link agar file yang disimpan pada public storage dapat diakses melalui URL publik.

### 7. Jalankan Backend

Jalankan server Laravel:

```bash
php artisan serve --port=8001
```

Backend dapat diakses melalui:

```text
http://127.0.0.1:8001
```

Base URL API:

```text
http://127.0.0.1:8001/api
```

Sesuaikan port apabila server dijalankan menggunakan port yang berbeda.

## Fitur Backend

### 1. Authentication

Backend menyediakan autentikasi pengguna menggunakan JSON Web Token (JWT).

Fitur autentikasi meliputi:

- Registrasi pengguna.
- Login pengguna.
- Validasi token JWT.
- Menampilkan informasi pengguna yang sedang login.
- Logout pengguna.

Endpoint autentikasi:

| Method | Endpoint | Fungsi |
|---|---|---|
| POST | `/api/register` | Registrasi pengguna |
| POST | `/api/login` | Login pengguna |
| GET | `/api/me` | Informasi pengguna aktif |
| POST | `/api/logout` | Logout pengguna |

Register publik secara otomatis membuat akun dengan role `user`.

Untuk endpoint yang membutuhkan autentikasi, gunakan header:

```text
Authorization: Bearer TOKEN_JWT
Accept: application/json
```

### 2. Role dan Hak Akses

Backend memiliki dua jenis role pengguna:

- `user`: pengguna biasa.
- `creator`: pengguna yang memiliki akses ke Creator Studio.

Creator Studio dilindungi menggunakan middleware autentikasi dan middleware role `creator`.

Pengguna dengan role `user` tidak memiliki akses ke endpoint khusus Creator Studio.

Akun Creator harus disiapkan melalui pengelolaan database karena registrasi publik secara otomatis memberikan role `user`.

### 3. Media API

Media API digunakan untuk menampilkan dan mengelola data konten hiburan.

Endpoint media:

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/media` | Menampilkan semua media |
| GET | `/api/media/{id}` | Menampilkan detail media |
| POST | `/api/media` | Menambahkan media |
| PUT/PATCH | `/api/media/{id}` | Mengubah media |
| DELETE | `/api/media/{id}` | Menghapus media |

### 4. Creator Studio API

Creator Studio API digunakan untuk mengelola konten media oleh pengguna dengan role `creator`.

Seluruh endpoint berikut membutuhkan autentikasi JWT dan role `creator`.

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/creator/media` | Menampilkan daftar media |
| POST | `/api/creator/media` | Menambahkan media |
| PUT/PATCH | `/api/creator/media/{id}` | Mengubah media |
| DELETE | `/api/creator/media/{id}` | Menghapus media |

Fitur upload poster:

- Mendukung format JPG, JPEG, PNG, dan WEBP.
- Ukuran maksimal 2 MB.
- Menggunakan `multipart/form-data`.
- File disimpan melalui Laravel public storage.
- Backend menghasilkan URL poster yang dapat digunakan oleh frontend.

### 5. User Collection API

User Collection API digunakan untuk mengelola koleksi media milik pengguna.

Endpoint collection:

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/users/{user}/collection` | Melihat koleksi pengguna |
| POST | `/api/users/{user}/collection/{medium}` | Menambahkan media ke koleksi |
| DELETE | `/api/users/{user}/collection/{medium}` | Menghapus media dari koleksi |

Endpoint collection membutuhkan autentikasi JWT.

## Integrasi Frontend

Backend FlipPlay terintegrasi dengan frontend melalui REST API.

Frontend menggunakan HTML, CSS, dan JavaScript dengan Fetch API untuk berkomunikasi dengan backend.

Integrasi meliputi:

- Registrasi dan login pengguna.
- Pengiriman serta validasi token JWT.
- Pengambilan data media.
- Pengelolaan konten melalui Creator Studio.
- Upload poster menggunakan FormData.
- Pengelolaan koleksi pengguna.
- Pengiriman response API kepada frontend.

Repository frontend:

https://github.com/nindilaurasalsabila/FlipPlay

## Dokumentasi API

Dokumentasi endpoint API tersedia pada:

```text
docs/API_ENDPOINTS.md
```

File tersebut berisi dokumentasi endpoint yang digunakan oleh frontend untuk berkomunikasi dengan backend.

## Pengujian API dengan Postman

Postman Collection tersedia pada:

```text
postman/FlipPlay.postman_collection.json
```

Cara menggunakan Postman Collection:

1. Buka aplikasi Postman.
2. Pilih menu Import.
3. Pilih file `FlipPlay.postman_collection.json`.
4. Jalankan backend Laravel.
5. Pastikan variabel `base_url` sesuai dengan alamat backend.
6. Lakukan registrasi atau login untuk memperoleh token JWT.
7. Gunakan token JWT untuk menguji endpoint yang membutuhkan autentikasi.
8. Jalankan request yang tersedia untuk menguji API.

Collection menggunakan variabel:

- `base_url`: alamat backend API.
- `token`: token JWT pengguna.
- `user_id`: ID pengguna.
- `media_id`: ID media.

Pengujian dilakukan untuk memastikan endpoint API dapat memberikan response sesuai fungsinya.

## HTTP Status Code

| Status | Keterangan |
|---|---|
| 200 | Request berhasil |
| 201 | Data berhasil dibuat |
| 400 | Request tidak dapat diproses |
| 401 | Belum login atau token tidak valid |
| 403 | Akses ditolak |
| 404 | Data tidak ditemukan |
| 409 | Konflik atau data duplikat |
| 422 | Validasi gagal |
| 500 | Kesalahan server |

## Catatan

- Backend dan frontend merupakan dua repository GitHub yang berbeda.
- Backend menggunakan MySQL sebagai database.
- Konfigurasi database disimpan pada file `.env`.
- Jangan mengunggah file `.env` yang berisi informasi rahasia ke GitHub.
- Pastikan database sudah dikonfigurasi sebelum menjalankan migration.
- Pastikan backend berjalan sebelum frontend menggunakan fitur yang membutuhkan API.

## Pengembang

**Nindi Laura Salsabila**

Universitas Muhammadiyah Malang

Program Studi Informatika