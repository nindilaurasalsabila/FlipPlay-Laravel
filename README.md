# FlipPlay

FlipPlay adalah platform hiburan digital untuk menampilkan dan mengelola berbagai konten hiburan seperti film, series, anime, drama, manga, dan light novel.

Project ini dikembangkan menggunakan frontend HTML, CSS, dan JavaScript serta backend Laravel REST API. Keduanya berada dalam satu repository GitHub untuk memudahkan pengelolaan dan dokumentasi project.

## Repository

**GitHub Repository:**

https://github.com/nindilaurasalsabila/FlipPlay-Laravel

## Struktur Project

```text
FlipPlay-Laravel/
├── app/
├── bootstrap/
├── config/
├── database/
├── docs/
├── postman/
├── public/
├── resources/
├── routes/
├── storage/
├── frontend/
│   ├── scripts/
│   ├── src/
│   │   └── js/
│   ├── .env.example
│   ├── package.json
│   ├── package-lock.json
│   └── README.md
├── artisan
├── composer.json
├── .env.example
└── README.md
```

Keterangan:
- Backend Laravel berada di direktori utama repository.
- Frontend HTML, CSS, dan JavaScript berada di direktori `frontend/`.
- Dokumentasi endpoint tersedia di direktori `docs/`.
- Postman Collection tersedia di direktori `postman/`.

## Teknologi yang Digunakan

**Backend:**
- PHP
- Laravel
- MySQL
- REST API
- JWT Authentication
- Laravel Eloquent ORM
- Laravel Migration
- Laravel Public Storage

**Frontend:**
- HTML
- CSS
- JavaScript
- Tailwind CSS
- Fetch API
- FormData

**Pengujian:**
- Postman

## Persyaratan

Sebelum menjalankan project, pastikan sudah menginstal:

- PHP sesuai persyaratan `composer.json` (minimal PHP 8.4.1).
- Composer.
- MySQL.
- Node.js dan npm.
- Web browser.
- Python atau Visual Studio Code Live Server untuk menjalankan frontend.
- Postman untuk pengujian API.

# Instalasi dan Konfigurasi Backend

### 1. Clone Repository

```bash
git clone https://github.com/nindilaurasalsabila/FlipPlay-Laravel.git
```

Masuk ke folder project:

```bash
cd FlipPlay-Laravel
```

### 2. Install Dependencies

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

Jangan mengunggah file `.env` yang berisi informasi rahasia ke GitHub.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Jalankan Migration

Pastikan database sudah tersedia dan konfigurasi `.env` sudah benar.

```bash
php artisan migrate
```

### 6. Konfigurasi Storage

```bash
php artisan storage:link
```

Perintah tersebut membuat symbolic link agar file yang disimpan melalui public storage dapat diakses menggunakan URL publik.

### 7. Jalankan Backend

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

# Instalasi dan Konfigurasi Frontend

### 1. Masuk ke Folder Frontend

Buka terminal baru dari direktori utama project, kemudian jalankan:

```bash
cd frontend
```

### 2. Install Dependencies

```bash
npm install
```

### 3. Konfigurasi Environment Frontend

Salin `.env.example` menjadi `.env`.

Pada Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Buka file `frontend/.env`, kemudian atur alamat backend API:

```env
API_BASE_URL=http://127.0.0.1:8001/api
```

File `.env` digunakan untuk konfigurasi lokal dan tidak diunggah ke GitHub.

### 4. Generate Konfigurasi API

Jalankan:

```bash
npm run generate-config
```

Perintah tersebut menjalankan script `scripts/generate-config.js` untuk menghasilkan konfigurasi API pada:

```text
src/js/config.js
```

### 5. Jalankan Frontend

Pastikan terminal berada di dalam folder `frontend`, kemudian jalankan:

```bash
py -m http.server 5500 --directory src
```

Frontend dapat diakses melalui:

```text
http://127.0.0.1:5500
```

Pastikan backend Laravel juga sedang berjalan agar fitur yang membutuhkan API dapat digunakan.

## Integrasi Frontend dan Backend

Frontend berkomunikasi dengan backend melalui REST API menggunakan Fetch API.

Integrasi meliputi:

- Registrasi dan login pengguna.
- Penyimpanan dan pengiriman token JWT.
- Pengambilan data media.
- Pengelolaan konten melalui Creator Studio.
- Upload poster menggunakan FormData.
- Pengelolaan koleksi pengguna.
- Penanganan loading dan error dari API.

Konfigurasi CORS backend mengizinkan origin frontend lokal:

- `http://localhost:5500`
- `http://127.0.0.1:5500`

Jika menggunakan alamat atau port berbeda, sesuaikan konfigurasi CORS backend.

# Fitur Backend

## 1. Authentication

Backend menyediakan autentikasi menggunakan JSON Web Token (JWT).

Fitur autentikasi:
- Registrasi pengguna.
- Login pengguna.
- Validasi token JWT.
- Menampilkan informasi pengguna aktif.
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

## 2. Role dan Hak Akses

Backend memiliki dua jenis role pengguna:

- `user`: pengguna biasa.
- `creator`: pengguna yang memiliki akses ke Creator Studio.

Creator Studio dilindungi menggunakan middleware autentikasi dan middleware role `creator`.

Pengguna dengan role `user` tidak memiliki akses ke endpoint khusus Creator Studio.

Akun Creator harus disiapkan melalui pengelolaan database karena registrasi publik secara otomatis memberikan role `user`.

## 3. Media API

Media API digunakan untuk menampilkan dan mengelola data konten hiburan.

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/media` | Menampilkan semua media |
| GET | `/api/media/{id}` | Menampilkan detail media |
| POST | `/api/media` | Menambahkan media |
| PUT/PATCH | `/api/media/{id}` | Mengubah media |
| DELETE | `/api/media/{id}` | Menghapus media |

## 4. Creator Studio API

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
- Backend menghasilkan URL poster yang dapat digunakan frontend.

## 5. User Collection API

User Collection API digunakan untuk mengelola koleksi media milik pengguna.

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/users/{user}/collection` | Melihat koleksi pengguna |
| POST | `/api/users/{user}/collection/{medium}` | Menambahkan media ke koleksi |
| DELETE | `/api/users/{user}/collection/{medium}` | Menghapus media dari koleksi |

Endpoint collection membutuhkan autentikasi JWT.

# Dokumentasi API

Dokumentasi endpoint API tersedia pada:

```text
docs/API_ENDPOINTS.md
```

File tersebut berisi dokumentasi endpoint yang digunakan frontend untuk berkomunikasi dengan backend.

# Pengujian API dengan Postman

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

Pengujian dilakukan untuk memastikan endpoint API memberikan response sesuai fungsinya.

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

- Frontend dan backend berada dalam satu repository GitHub.
- Backend menggunakan MySQL sebagai database.
- Konfigurasi lokal disimpan dalam file `.env` masing-masing bagian.
- Jangan mengunggah file `.env` yang berisi informasi rahasia ke GitHub.
- Pastikan database sudah dikonfigurasi sebelum menjalankan migration.
- Pastikan backend berjalan sebelum menggunakan fitur frontend yang membutuhkan API.

## Pengembang

**Nindi Laura Salsabila**

Universitas Muhammadiyah Malang

Program Studi Informatika