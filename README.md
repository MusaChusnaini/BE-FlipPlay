# FlipPlay — Platform Katalog & Creator Studio (Anime, Manga, Drama)

**FlipPlay** adalah aplikasi web full-stack untuk menjelajahi, mencari, dan mengoleksi katalog **Anime**, **Manga**, dan **Drama**. Proyek ini mengintegrasikan **Frontend** (HTML, Tailwind CSS, Vanilla JavaScript + Kitsu & TVMaze API) dengan **Backend REST API Laravel** yang dilengkapi **Autentikasi JWT**, **Middleware Proteksi Route**, **Otorisasi Berbasis Role (RBAC)**, **Creator Studio CRUD**, dan **File Upload**.

---

## 1. Fitur Utama

### Frontend (`index.html`, `auth.html`, `studio.html`)
* **Katalog Terpadu:** Menggabungkan rilisan asli dari database Laravel (*Rilis Kreator FlipPlay*) dengan API publik **Kitsu** (Anime & Manga) dan **TVMaze** (Drama).
* **Aura-Based Discovery:** Filter tontonan berdasarkan mood (*Semua Mood*, *Binge Mode*, *Top Rated*, *Quick Watch*).
* **Unified Search:** Pencarian *real-time* yang serentak memfilter katalog database Laravel dan API publik.
* **Autentikasi & Koleksi Pribadi:**
  * Halaman **Masuk / Daftar** (`auth.html`) dengan tema gelap-merah selaras beranda.
  * Setelah login, tombol header berubah menjadi **`@username`** (membuka pop-up **Koleksi Tontonan Saya**) dan tombol **`Keluar`**.
  * Tombol **`+ Simpan ke Koleksi`** tersedia di seluruh kategori (**Rilis Kreator**, **Anime**, **Manga**, dan **Drama**).
* **Creator Studio (`studio.html`):** Khusus akun dengan role `creator` untuk mengunggah konten baru + thumbnail, melihat katalog database, dan menghapus konten. Dilengkapi tombol navigasi cepat keluar-masuk antara **Beranda** dan **Creator Studio**.

### Backend (`flipplay-backend` — Laravel REST API)
1. **Autentikasi JWT (JSON Web Token):** Stateless token-based authentication dengan mekanisme *token blacklist* saat logout.
2. **Middleware & Proteksi Route (`auth:api`):** Pemisahan tegas antara *public route* dan *protected route*.
3. **Otorisasi Berbasis Role (RBAC):** Dua role (`user` sebagai default dan `creator` via *Database Seeder*) dengan middleware `CheckRole` (`role:creator`).
4. **Creator Studio CRUD:** Operasi Create, Read, Update, dan Delete khusus `creator`.
5. **File Upload & Public Storage:** Validasi tipe MIME & ukuran gambar (maks 10 MB), disimpan di disk `public`, dan diakses melalui URL publik (`storage:link`).

---

## 2. Struktur Folder Proyek

```text
flipplay/
├── flipplay-backend/              # Backend REST API (Laravel)
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── MediaController.php
│   │   │   │   └── UserCollectionController.php
│   │   │   ├── Middleware/
│   │   │   │   └── CheckRole.php
│   │   │   └── Resources/
│   │   │       └── MediaResource.php
│   │   └── Models/
│   │       ├── Media.php
│   │       └── User.php
│   ├── database/
│   │   └── seeders/
│   │       └── CreatorSeeder.php
│   ├── routes/
│   │   └── api.php
│   └── .env
├── flipplay-frontend/             # Frontend Web
│   ├── index.html                 # Halaman Beranda & Modal Koleksi
│   ├── auth.html                  # Halaman Masuk & Daftar
│   ├── studio.html                # Halaman Creator Studio
│   ├── output.css                 # Hasil build Tailwind CSS
│   └── script/
│       ├── auth.js                # Konfigurasi API, Login, Register, Logout
│       ├── main.js                # Katalog, Search, Filter, Koleksi Saya
│       └── studio.js              # CRUD & Upload Thumbnail Creator Studio
└── FlipPlay-Modul5-Documented.postman_collection.json
```

---

## 3. Panduan Instalasi & Menjalankan Proyek

### A. Backend (Laravel)
1. Masuk ke folder backend:
   ```bash
   cd flipplay-backend
   ```
2. Install dependensi dan siapkan `.env`:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan jwt:secret
   ```
3. Pastikan konfigurasi di file `.env` menyertakan port `8000`:
   ```env
   APP_URL=http://127.0.0.1:8000
   ```
4. Jalankan migrasi dan seeder akun `creator`:
   ```bash
   php artisan migrate
   php artisan db:seed --class=CreatorSeeder
   ```
5. Buat *symbolic link* storage agar gambar thumbnail dapat diakses publik:
   ```bash
   php artisan storage:link
   php artisan config:clear
   ```
6. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
   Base URL API: `http://127.0.0.1:8000/api`

### B. Frontend
1. Buka folder frontend di VS Code.
2. Jalankan `index.html` menggunakan ekstensi **Live Server**.
3. Pastikan server backend Laravel (`http://127.0.0.1:8000`) dalam keadaan aktif.

---

## 4. Akun Default (Seeder)

| Role | Email | Password | Sumber |
| :--- | :--- | :--- | :--- |
| **`creator`** | `creator@flipplay.com` | `password123` | `CreatorSeeder` |
| **`user`** | *(Daftar melalui halaman `/auth.html` atau `POST /api/auth/register`)* | min. 8 karakter | Register Publik |

> **Catatan Keamanan (RBAC):** Endpoint registrasi mengabaikan field `role` yang dikirim dari request body untuk mencegah *privilege escalation*. Setiap pendaftaran baru otomatis memiliki role **`user`**.

---

## 5. Daftar Endpoint REST API

### A. Public Routes (Tanpa Token)
| Method | Endpoint | Deskripsi | Status Sukses |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/auth/register` | Registrasi akun baru (role default `user`) | `201 Created` |
| `POST` | `/api/auth/login` | Login & mendapatkan token JWT | `200 OK` |
| `GET` | `/api/media` | Mengambil semua katalog media publik (mendukung `?search=`) | `200 OK` |
| `GET` | `/api/media/{id}` | Mengambil detail satu media | `200 OK` |

### B. Protected Routes (`auth:api` — Wajib Bearer Token)
| Method | Endpoint | Deskripsi | Status Sukses / Gagal |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/auth/me` | Melihat profil pemilik token JWT | `200 OK` / `401` |
| `POST` | `/api/auth/logout` | Logout & memasukkan token ke JWT Blacklist | `200 OK` / `401` |
| `POST` | `/api/media/sync-catalog` | Menyinkronkan media katalog publik (Kitsu/TVMaze) ke DB | `200 OK` / `401` |
| `GET` | `/api/users/{user}/collection` | Melihat koleksi pribadi user | `200 OK` / `401` |
| `POST` | `/api/users/{user}/collection` | Menambahkan media ke koleksi pribadi user | `201 Created` / `401` |
| `DELETE` | `/api/users/{user}/collection/{media}` | Menghapus media dari koleksi pribadi user | `200 OK` / `401` |

### C. Creator Studio Routes (`auth:api` + `role:creator`)
| Method | Endpoint | Deskripsi | Status Sukses / Gagal |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/creator-studio/media` | Tambah media baru + upload thumbnail (`form-data`) | `201 Created` / `403` / `422` |
| `POST` (`_method=PATCH`) | `/api/creator-studio/media/{id}` | Update data media & ganti thumbnail lama | `200 OK` / `403` / `422` |
| `DELETE` | `/api/creator-studio/media/{id}` | Hapus media & file thumbnail dari storage | `200 OK` / `403` |

> **Catatan Update File Upload:** Gunakan HTTP method **`POST`** dengan field `form-data` `_method=PATCH` agar PHP tetap mem-parsing file upload saat menuju route `PATCH`.

---

## 6. Validasi File Upload & Public Storage
* **Aturan Validasi:** `nullable|image|mimes:jpg,jpeg,png,webp|max:10240` (hanya gambar, maksimal 10 MB).
* **Lokasi Penyimpanan:** `storage/app/public/thumbnails/` (disk `public`).
* **Format URL Publik (`MediaResource`):**
  ```php
  'thumbnail_url' => $this->thumbnail_path ? url('storage/' . $this->thumbnail_path) : null,
  ```

---

## 7. Pengujian dengan Postman

1. Buka Postman → klik **Import** → pilih file `FlipPlay-Modul5-Documented.postman_collection.json`.
2. Jalankan request secara berurutan dari Folder **1** sampai Folder **4**:
   * **Folder 1 (Public Routes):** Register user, Login user (`{{user_token}}`), Login creator (`{{creator_token}}`), dan Get All Media.
   * **Folder 2 (Middleware & JWT):** Uji `401 Unauthorized` tanpa token, `200 OK` dengan token, dan tambah koleksi.
   * **Folder 3 (Creator Studio, RBAC & Upload):** Uji `403 Forbidden` (user akses studio), `422 Unprocessable Entity` (file invalid), Create/Update/Delete dengan thumbnail, serta buka URL publik gambar.
   * **Folder 4 (Logout & Blacklist):** Logout token user, lalu gunakan ulang token lama ke `/api/auth/me` untuk memastikan ditolak (`401 Unauthorized`).
