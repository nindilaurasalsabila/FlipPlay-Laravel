# FlipPlay - Backend API

FlipPlay adalah platform hiburan digital untuk menampilkan dan mengelola konten film, series, anime, drama, manga, dan light novel.

Backend menggunakan Laravel sebagai REST API untuk autentikasi JWT, pengelolaan media, koleksi pengguna, dan Creator Studio.

## Teknologi

- PHP
- Laravel
- SQLite
- JWT Authentication
- REST API
- File Storage
- Postman

## Persyaratan

- PHP sesuai versi project
- Composer
- SQLite
- Browser
- Postman
- Frontend FlipPlay

## Instalasi

1. Masuk ke folder backend.
2. Install dependency:

```bash
composer install
```

3. Salin konfigurasi:

```bash
copy .env.example .env
```

4. Buat application key:

```bash
php artisan key:generate
```

5. Pastikan file database SQLite tersedia. Jika belum ada, buat file:

```powershell
New-Item database/database.sqlite -ItemType File
```

6. Jalankan migrasi:

```bash
php artisan migrate
```

7. Buat symbolic link storage:

```bash
php artisan storage:link
```

8. Jalankan server:

```bash
php artisan serve
```

Backend berjalan pada:

`http://127.0.0.1:8000`

Catatan: sesuaikan konfigurasi `.env` dengan database yang digunakan project. Jangan mengganti `.env` aktif jika database sudah berisi data project.

## Authentication

API menggunakan JWT (JSON Web Token).

Endpoint autentikasi:

| Method | Endpoint | Fungsi |
|---|---|---|
| POST | `/api/register` | Registrasi pengguna |
| POST | `/api/login` | Login |
| GET | `/api/me` | Informasi pengguna aktif |
| POST | `/api/logout` | Logout |

Register publik secara otomatis membuat akun dengan role `user`.

Untuk endpoint yang membutuhkan autentikasi, gunakan header:

```text
Authorization: Bearer TOKEN_JWT
Accept: application/json
```

## Role dan Akses

- `user`: pengguna biasa.
- `creator`: pengguna yang memiliki akses Creator Studio.

Creator Studio dilindungi middleware autentikasi dan middleware role `creator`.

Akun creator harus disiapkan melalui pengelolaan database karena register publik membuat role `user`.

## Media API

Endpoint media digunakan untuk menampilkan, menambah, mengubah, dan menghapus konten.

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/media` | Menampilkan semua media |
| GET | `/api/media/{id}` | Detail media |
| POST | `/api/media` | Menambahkan media |
| PUT/PATCH | `/api/media/{id}` | Mengubah media |
| DELETE | `/api/media/{id}` | Menghapus media |

## Creator Studio API

Semua endpoint berikut membutuhkan token JWT dan role `creator`.

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/creator/media` | Daftar media Creator Studio |
| POST | `/api/creator/media` | Upload media |
| PUT/PATCH | `/api/creator/media/{id}` | Mengubah media |
| DELETE | `/api/creator/media/{id}` | Menghapus media |

Upload poster menggunakan `multipart/form-data`.

Ketentuan file poster:
- JPG, JPEG, PNG, atau WEBP.
- Maksimal ukuran 2 MB.

File poster disimpan melalui Laravel public storage dan dapat diakses melalui URL storage.

## User Collection API

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/users/{user}/collection` | Melihat koleksi pengguna |
| POST | `/api/users/{user}/collection/{medium}` | Menambahkan media ke koleksi |
| DELETE | `/api/users/{user}/collection/{medium}` | Menghapus media dari koleksi |

Endpoint collection membutuhkan autentikasi JWT.

## Dokumentasi API

Dokumentasi endpoint lengkap tersedia di:

`docs/API_ENDPOINTS.md`

## Postman Collection

File Postman Collection tersedia di:

`postman/FlipPlay.postman_collection.json`

Cara menggunakan:
1. Buka aplikasi Postman.
2. Pilih Import.
3. Pilih file `FlipPlay.postman_collection.json`.
4. Jalankan backend Laravel.
5. Lakukan login untuk mendapatkan JWT.
6. Gunakan request yang tersedia untuk menguji endpoint.

Collection memiliki variabel `base_url`, `token`, `user_id`, dan `media_id`.

## Frontend

Frontend FlipPlay berada pada repository/folder terpisah.

Frontend menggunakan JavaScript untuk:
- Registrasi dan login.
- Menyimpan JWT di localStorage.
- Mengirim token pada request terlindungi.
- Menampilkan konten media.
- Mengatur tampilan berdasarkan role.
- Mengunggah poster melalui FormData.
- Menampilkan loading dan pesan error.

## HTTP Status Code

| Status | Keterangan |
|---|---|
| 200 | Berhasil |
| 201 | Berhasil membuat data |
| 400 | Request tidak dapat diproses |
| 401 | Belum login atau token tidak valid |
| 403 | Akses ditolak |
| 404 | Data tidak ditemukan |
| 409 | Konflik atau data duplikat |
| 422 | Validasi gagal |
| 500 | Kesalahan server |

## Catatan

README ini mendokumentasikan backend FlipPlay. Konfigurasi `.env` aktif dan database project harus dipertahankan ketika melakukan pengembangan lanjutan.
