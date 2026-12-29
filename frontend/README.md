# FlipPlay - Frontend

FlipPlay adalah platform hiburan digital yang digunakan untuk menampilkan berbagai konten hiburan seperti film, series, anime, drama, manga, dan light novel.

Frontend FlipPlay dikembangkan menggunakan HTML, CSS, dan JavaScript serta terintegrasi dengan backend Laravel melalui REST API.

Frontend dan backend berada dalam satu repository GitHub untuk memudahkan pengelolaan dan dokumentasi project.

## Repository

GitHub Repository:

https://github.com/nindilaurasalsabila/FlipPlay-Laravel

Frontend berada di direktori `frontend/`, sedangkan backend Laravel berada di direktori utama repository.

## Teknologi yang Digunakan

- HTML
- CSS
- JavaScript
- Tailwind CSS
- Fetch API
- JWT Authentication
- FormData
- Node.js dan npm
- dotenv
- Laravel REST API (Backend)

## Persyaratan

Sebelum menjalankan aplikasi, pastikan sudah menginstal:

- PHP sesuai persyaratan project.
- Composer.
- MySQL.
- Node.js dan npm.
- Visual Studio Code atau editor kode lainnya.
- Web browser.
- Python atau ekstensi Live Server pada Visual Studio Code.

## Instalasi dan Konfigurasi

### 1. Clone Repository

Clone repository utama:

```bash
git clone https://github.com/nindilaurasalsabila/FlipPlay-Laravel.git
```

Masuk ke folder repository:

```bash
cd FlipPlay-Laravel
```

### 2. Install Dependencies Frontend

Masuk ke direktori frontend:

```bash
cd frontend
```

Jalankan:

```bash
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Pada Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Buka file `.env`, kemudian atur alamat backend API:

```env
API_BASE_URL=http://127.0.0.1:8001/api
```

Sesuaikan alamat tersebut dengan alamat backend Laravel yang sedang dijalankan.

File `.env` digunakan untuk menyimpan konfigurasi lokal dan tidak diunggah ke repository GitHub.

### 4. Generate Konfigurasi JavaScript

Jalankan perintah:

```bash
npm run generate-config
```

Perintah tersebut menjalankan script `scripts/generate-config.js` untuk membaca konfigurasi dari file `.env` dan menghasilkan file:

```text
src/js/config.js
```

File tersebut digunakan oleh frontend untuk menentukan alamat backend API.

### 5. Jalankan Backend

Backend Laravel berada di direktori utama repository.

Buka terminal baru dari direktori utama project:

```powershell
cd ..
```

Jalankan backend:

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

Pastikan konfigurasi database MySQL dan migration backend sudah dilakukan.

### 6. Jalankan Frontend

Buka terminal baru, kemudian masuk kembali ke direktori frontend:

```powershell
cd "C:\Users\NINDY LAURA S\FlipPlay-Laravel\frontend"
```

Jalankan frontend menggunakan Python:

```bash
py -m http.server 5500 --directory src
```

Frontend dapat diakses melalui:

```text
http://127.0.0.1:5500
```

Pastikan backend dan frontend sama-sama berjalan agar fitur yang membutuhkan API dapat digunakan.

## Fitur Aplikasi

### 1. Autentikasi Pengguna

- Registrasi pengguna.
- Login pengguna.
- Autentikasi menggunakan JSON Web Token (JWT).
- Penyimpanan token autentikasi menggunakan Local Storage.
- Pengiriman token pada request API yang membutuhkan autentikasi.
- Logout pengguna.

### 2. Katalog Media

- Menampilkan daftar konten media.
- Mengambil data media dari backend melalui Fetch API.
- Menampilkan informasi konten kepada pengguna.

### 3. Role-Based User Interface

- Tampilan menu disesuaikan berdasarkan role pengguna.
- Menu Creator Studio hanya ditampilkan kepada pengguna dengan role Creator.
- Pengguna biasa tidak mendapatkan akses ke fitur khusus Creator.

### 4. Creator Studio

- Menampilkan halaman khusus Creator.
- Mengelola konten media.
- Menambahkan konten media.
- Mengedit konten media.
- Menghapus konten media.
- Mengunggah poster menggunakan FormData.
- Menampilkan URL poster yang diperoleh dari backend.

### 5. Loading dan Error Handling

- Menampilkan indikator loading ketika proses pengambilan atau pengiriman data berlangsung.
- Menampilkan pesan kesalahan apabila request API gagal.
- Memberikan informasi kepada pengguna ketika proses tidak berhasil.

### 6. Integrasi REST API

Frontend berkomunikasi dengan backend Laravel menggunakan Fetch API.

Integrasi meliputi:

- Pengiriman request HTTP ke backend.
- Pengiriman data dalam format JSON.
- Pengiriman token JWT pada request yang membutuhkan autentikasi.
- Pengiriman file menggunakan FormData.
- Penerimaan dan pengolahan response dari backend.

## Struktur Proyek

```text
frontend/
|-- src/
|   |-- index.html
|   |-- auth.html
|   |-- creator.html
|   |-- vibe-grid.html
|   |-- vibe-grid.js
|   |-- flipplay.css
|   |-- main.css
|   |-- output.css
|   |-- js/
|       |-- auth.js
|       |-- catalog.js
|       |-- config.js
|       |-- creator.js
|       |-- navbar.js
|-- scripts/
|   |-- generate-config.js
|-- .env.example
|-- .gitignore
|-- package.json
|-- package-lock.json
|-- README.md
```

## Catatan

- Frontend dan backend berada dalam satu repository GitHub.
- Backend Laravel berada di direktori utama repository.
- Frontend berada di direktori `frontend/`.
- Frontend membutuhkan backend Laravel agar fitur yang terhubung dengan API dapat berjalan.
- Pastikan konfigurasi API pada file `.env` sesuai dengan alamat backend.
- Jangan mengunggah file `.env` yang berisi konfigurasi lokal atau informasi rahasia ke GitHub.
- File `src/js/config.js` dihasilkan melalui script konfigurasi dan digunakan oleh frontend.

## Pengembang

Nindi Laura Salsabila

Universitas Muhammadiyah Malang

Program Studi Informatika