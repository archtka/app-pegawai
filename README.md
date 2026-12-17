# App Pegawai — Sistem Manajemen Karyawan & RESTful API (Laravel 11 + MySQL)

Aplikasi web manajemen kepegawaian (HRIS) yang dibangun dengan **PHP 8.2+**, **Laravel 11**, **MySQL**, **Blade Templates**, **Vanilla JavaScript**, dan **Laravel Sanctum** untuk RESTful API.

Menyediakan dua jalur akses dalam satu basis kode bersih:
1. **Aplikasi Web HR (Session Authentication)** — Dashboard KPI, CRUD lengkap 5 modul, pagination, notifikasi alert, CSS responsif, dan kalkulator gaji live berbasis JavaScript.
2. **RESTful API `/api/v1/...` (Sanctum Bearer Token)** — endpoint JSON terstruktur menggunakan `JsonResource`, filter pencarian, HTTP status code standar (`200/201/401/409/422`), dan validasi *Form Request* yang dipakai bersama.

---

## Fitur Utama

- **Autentikasi Web & API:** Login/Logout berbasis Session (`middleware('auth')`) untuk browser, serta Token Authentication via **Laravel Sanctum** (`middleware('auth:sanctum')`) untuk API.
- **Dashboard HR (`/`):** Ringkasan KPI pegawai aktif, jumlah departemen & jabatan, rekap absensi hari ini, total payroll bulan berjalan, tombol aksi cepat, dan 5 pegawai terbaru.
- **Manajemen Pegawai (`employees`):** CRUD lengkap dengan Eager Loading (`department`, `position`), email unik, Route Model Binding, dan pagination.
- **Manajemen Departemen (`departments`) & Jabatan (`positions`):** CRUD unit kerja dan jabatan dengan proteksi `restrictOnDelete()` (mencegah penghapusan jika masih dipakai pegawai).
- **Manajemen Absensi (`attendances`):** Pencatatan kehadiran (`hadir`, `izin`, `sakit`, `alpha`), normalisasi format jam `H:i`, serta *composite unique constraint* `(karyawan_id, tanggal)`.
- **Manajemen Penggajian (`salaries`):** Pratinjau kalkulasi gaji **real-time** di browser (JavaScript), validasi anti-gaji negatif & anti-duplikat `(karyawan_id, bulan)`, serta perhitungan final `total_gaji` di sisi server.
- **Automated Testing & CI:** 13 PHPUnit Unit & Feature tests yang berjalan otomatis melalui GitHub Actions.

---

## Tech Stack

- **Backend:** PHP `^8.2`, Laravel `^11.0`, Eloquent ORM, Laravel Sanctum `^4.4`
- **Database:** MySQL (dengan Foreign Key `RESTRICT`, `DECIMAL(15,2)`, & Composite Unique Index)
- **Frontend:** Blade Templates, Responsive CSS, Vanilla JavaScript
- **Testing & CI:** PHPUnit `^10.5`, SQLite `:memory:`, GitHub Actions

---

## Struktur Relasi Database (ERD)

```mermaid
erDiagram
    DEPARTMENTS ||--o{ EMPLOYEES : "memiliki (RESTRICT)"
    POSITIONS ||--o{ EMPLOYEES : "menetapkan (RESTRICT)"
    EMPLOYEES ||--o{ ATTENDANCE : "mencatat (CASCADE)"
    EMPLOYEES ||--o{ SALARIES : "menerima (CASCADE)"

    DEPARTMENTS {
        bigint id PK
        varchar nama_departemen UK
    }
    POSITIONS {
        bigint id PK
        varchar nama_jabatan UK
        decimal gaji_pokok
    }
    EMPLOYEES {
        bigint id PK
        varchar nama_lengkap
        varchar email UK
        varchar nomor_telepon
        date tanggal_lahir
        text alamat
        date tanggal_masuk
        bigint departemen_id FK
        bigint jabatan_id FK
        enum status
    }
    ATTENDANCE {
        bigint id PK
        bigint karyawan_id FK "UK(karyawan_id, tanggal)"
        date tanggal "UK(karyawan_id, tanggal)"
        time waktu_masuk
        time waktu_keluar
        enum status_absensi
    }
    SALARIES {
        bigint id PK
        bigint karyawan_id FK "UK(karyawan_id, bulan)"
        varchar bulan "UK(karyawan_id, bulan)"
        decimal gaji_pokok
        decimal tunjangan
        decimal potongan
        decimal total_gaji
    }
```

---

## Cara Menjalankan Secara Lokal

1. **Clone repositori & instal dependensi:**
   ```bash
   git clone https://github.com/archtka/app-pegawai.git
   cd app-pegawai
   composer install
   ```
2. **Konfigurasi environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Buat database `app_pegawai` di MySQL, lalu sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env`.
3. **Jalankan migrasi & isi data demo otomatis:**
   ```bash
   php artisan migrate:fresh --seed
   ```
4. **Jalankan server pengembangan:**
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.

### Akun Demo (Hasil Seeder)
- **Email:** `admin@apppegawai.test`
- **Password:** `password`

---

## Dokumentasi RESTful API (`/api/v1`)

Semua request API menggunakan header `Accept: application/json`. Endpoint yang dilindungi wajib menyertakan `Authorization: Bearer <TOKEN>`.

| Method | Endpoint | Auth | Keterangan |
| :--- | :--- | :---: | :--- |
| `POST` | `/api/v1/login` | Publik | Login dan dapatkan Bearer Token |
| `GET` | `/api/v1/me` | Token | Detail akun yang sedang login |
| `POST` | `/api/v1/logout` | Token | Cabut token akses saat ini |
| `GET/POST` | `/api/v1/employees` | Token | Daftar pegawai (`?search=&status=&departemen_id=&per_page=`) & tambah pegawai |
| `GET/PUT/DELETE` | `/api/v1/employees/{id}` | Token | Detail, ubah, dan hapus pegawai |
| `GET/POST` | `/api/v1/departments` | Token | Daftar & tambah departemen |
| `GET/PUT/DELETE` | `/api/v1/departments/{id}` | Token | Detail, ubah, dan hapus (`409 Conflict` jika masih dipakai) |
| `GET/POST` | `/api/v1/positions` | Token | Daftar & tambah jabatan |
| `GET/PUT/DELETE` | `/api/v1/positions/{id}` | Token | Detail, ubah, dan hapus (`409 Conflict` jika masih dipakai) |
| `GET/POST` | `/api/v1/attendances` | Token | Daftar (`?tanggal=&status_absensi=&karyawan_id=`) & catat absensi |
| `GET/PUT/DELETE` | `/api/v1/attendances/{id}` | Token | Detail, ubah, dan hapus absensi |
| `GET/POST` | `/api/v1/salaries` | Token | Daftar (`?bulan=&karyawan_id=`) & input penggajian |
| `GET/PUT/DELETE` | `/api/v1/salaries/{id}` | Token | Detail, ubah, dan hapus penggajian |

### Contoh Pengujian Cepat dengan `curl`
```bash
# 1. Login untuk mendapatkan token
curl -X POST http://127.0.0.1:8000/api/v1/login \
  -H "Accept: application/json" \
  -d "email=admin@apppegawai.test&password=password"

# 2. Ambil daftar pegawai aktif dengan filter pencarian
curl "http://127.0.0.1:8000/api/v1/employees?search=Budi&status=aktif" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <TOKEN>"
```

---

## Menjalankan Automated Test (PHPUnit)

Tes menggunakan SQLite `:memory:` (dikonfigurasi di `phpunit.xml`), sehingga berjalan cepat tanpa menyentuh database MySQL lokal Anda:
```bash
php artisan test
```

---

## Checklist Deployment ke Server / Hosting (Produksi)

1. Set `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL=https://domainanda.com` di `.env`.
2. Arahkan Document Root web server (Nginx / Apache) ke folder `public/`.
3. Instal dependensi produksi & optimalkan cache Laravel:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan migrate --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
4. Pastikan folder `storage/` dan `bootstrap/cache/` memiliki izin tulis untuk user web server (mis. `www-data`).
