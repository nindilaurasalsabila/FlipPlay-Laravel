# FlipPlay API Endpoint Documentation

Base URL:
http://127.0.0.1:8000/api

Semua endpoint menggunakan prefix `/api`.

## 1. Authentication

### Register
- Method: POST
- URL: `/register`
- Authentication: Tidak perlu

Request JSON:
```json
{
  "name": "Nama Pengguna",
  "email": "user@example.com",
  "password": "password123"
}
```

Keterangan:
- Membuat akun baru.
- Role akun baru otomatis `user`.
- Berhasil: HTTP 201.
- Validasi gagal: HTTP 422.

### Login
- Method: POST
- URL: `/login`
- Authentication: Tidak perlu

Request JSON:
```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

Keterangan:
- Berhasil: HTTP 200.
- Menghasilkan JWT token dan data user.
- Kredensial salah: HTTP 401.

### Get Current User
- Method: GET
- URL: `/me`
- Authentication: Bearer Token

### Logout
- Method: POST
- URL: `/logout`
- Authentication: Bearer Token

Keterangan:
- Mengakhiri sesi token.
- Berhasil: HTTP 200.

## 2. Media

### Get All Media
- Method: GET
- URL: `/media`
- Authentication: Tidak perlu

### Get Media Detail
- Method: GET
- URL: `/media/{id}`
- Authentication: Tidak perlu

### Create Media
- Method: POST
- URL: `/media`
- Authentication: Bearer Token
- Content-Type: application/json

Request JSON:
```json
{
  "title": "Contoh Film",
  "type": "Film",
  "genre": "Action",
  "description": "Deskripsi konten",
  "poster": "https://example.com/poster.jpg"
}
```

### Update Media
- Method: PUT atau PATCH
- URL: `/media/{id}`
- Authentication: Bearer Token

### Delete Media
- Method: DELETE
- URL: `/media/{id}`
- Authentication: Bearer Token

## 3. Creator Studio

Semua endpoint Creator Studio membutuhkan:
- Bearer Token
- Role akun `creator`

### Get Creator Media
- Method: GET
- URL: `/creator/media`

### Upload Media
- Method: POST
- URL: `/creator/media`
- Content-Type: multipart/form-data

Form Data:
- `title`: judul konten
- `type`: jenis konten
- `genre`: genre konten
- `description`: deskripsi (opsional)
- `poster`: file gambar (opsional)

Ketentuan poster:
- Format: JPG, JPEG, PNG, atau WEBP.
- Maksimal ukuran: 2 MB.

Berhasil: HTTP 201.

### Update Creator Media
- Method: PUT atau PATCH
- URL: `/creator/media/{id}`

Untuk upload poster baru, gunakan multipart/form-data.
Pada frontend, request update dapat menggunakan POST dengan field `_method=PUT` apabila diperlukan.

### Delete Creator Media
- Method: DELETE
- URL: `/creator/media/{id}`

## 4. User Collection

Semua endpoint collection membutuhkan Bearer Token.

### Get User Collection
- Method: GET
- URL: `/users/{user}/collection`

### Add Media to Collection
- Method: POST
- URL: `/users/{user}/collection/{medium}`

Keterangan:
- Berhasil: HTTP 201.
- Media sudah ada: HTTP 409.

### Remove Media from Collection
- Method: DELETE
- URL: `/users/{user}/collection/{medium}`

Keterangan:
- Berhasil: HTTP 200.
- Media tidak ditemukan dalam koleksi: HTTP 404.

## 5. Authentication Header

Untuk endpoint yang membutuhkan autentikasi, gunakan header:

```text
Authorization: Bearer TOKEN_JWT
Accept: application/json
```

Ganti `TOKEN_JWT` dengan token hasil login.

## 6. HTTP Status Code

| Status | Keterangan |
|---|---|
| 200 | Request berhasil |
| 201 | Data berhasil dibuat |
| 400 | Request tidak dapat diproses |
| 401 | Belum login atau token tidak valid |
| 403 | Tidak memiliki hak akses |
| 404 | Data tidak ditemukan |
| 409 | Data duplikat atau konflik |
| 422 | Validasi gagal |
| 500 | Kesalahan server |

## 7. Catatan Role

- Register publik membuat akun dengan role `user`.
- Akun `creator` perlu disiapkan melalui pengelolaan database.
- Creator Studio hanya dapat diakses akun dengan role `creator`.
- Endpoint Creator Studio dilindungi middleware autentikasi dan middleware role.
