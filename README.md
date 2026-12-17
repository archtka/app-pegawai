# App Pegawai — Sistem Manajemen Karyawan (Laravel 11 + MySQL)

Aplikasi web manajemen kepegawaian (HRIS sederhana) yang dibangun dengan **PHP 8.2**, **Laravel 11**, **MySQL**, dan **Blade Templates**. Mengelola data master departemen, jabatan, pegawai, absensi harian, serta perhitungan penggajian bulanan.

---

## Fitur Utama

- **Manajemen Pegawai (`employees`)**: CRUD data pegawai lengkap beserta relasi departemen, jabatan, tanggal masuk, dan status kerja (`aktif` / `nonaktif`).
- **Manajemen Departemen (`departments`)**: CRUD unit/divisi organisasi.
- **Manajemen Jabatan (`positions`)**: CRUD jabatan beserta gaji pokok standar.
- **Manajemen Absensi (`attendances`)**: Pencatatan kehadiran harian (`hadir`, `izin`, `sakit`, `alpha`) beserta jam masuk dan jam keluar.
- **Manajemen Penggajian (`salaries`)**: Perhitungan otomatis total gaji bulanan di sisi server berdasarkan gaji pokok jabatan, tunjangan, dan potongan.

---

## Tech Stack

- **Backend:** PHP `^8.2`, Laravel `^11.0`, Eloquent ORM
- **Database:** MySQL
- **Frontend:** Blade Templates, CSS

---

## Struktur Relasi Database (ERD)

```mermaid
erDiagram
    DEPARTMENTS ||--o{ EMPLOYEES : "memiliki"
    POSITIONS ||--o{ EMPLOYEES : "menetapkan"
    EMPLOYEES ||--o{ ATTENDANCE : "mencatat"
    EMPLOYEES ||--o{ SALARIES : "menerima"

    DEPARTMENTS {
        bigint id PK
        varchar nama_departemen
    }
    POSITIONS {
        bigint id PK
        varchar nama_jabatan
        decimal gaji_pokok
    }
    EMPLOYEES {
        bigint id PK
        varchar nama_lengkap
        varchar email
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
        bigint karyawan_id FK
        date tanggal
        time waktu_masuk
        time waktu_keluar
        enum status_absensi
    }
    SALARIES {
        bigint id PK
        bigint karyawan_id FK
        varchar bulan
        decimal gaji_pokok
        decimal tunjangan
        decimal potongan
        decimal total_gaji
    }
```

---

## Cara Menjalankan Secara Lokal

1. **Clone repositori & masuk ke folder proyek:**
   ```bash
   git clone https://github.com/archtka/app-pegawai.git
   cd app-pegawai
   ```
2. **Instal dependensi PHP:**
   ```bash
   composer install
   ```
3. **Salin file konfigurasi environment & buat application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Atur koneksi MySQL di file `.env`:**
   Buat database `app_pegawai` di MySQL, lalu sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env`.
5. **Jalankan migrasi database:**
   ```bash
   php artisan migrate
   ```
6. **Jalankan server pengembangan:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui `http://127.0.0.1:8000`.
