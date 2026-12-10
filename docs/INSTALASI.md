# Panduan Instalasi — Sistem Limbah Organik (Botol & Kaleng)

## 1. Prasyarat Sistem

- **PHP** `^8.2` (ekstensi `pdo_sqlite` atau `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`)
- **Composer** `2.x`
- **Node.js** `20.x+` & **npm** `10.x+` (untuk kompilasi aset Tailwind CSS v4 via Vite)
- **Database**: SQLite (default bawaan proyek) atau MySQL/MariaDB

## 2. Langkah Instalasi

1. **Masuk ke direktori proyek dan pasang dependensi PHP & JavaScript:**
   ```bash
   composer install
   npm install
   ```

2. **Siapkan file environment (`.env`) dan application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   > Pada Windows PowerShell, gunakan `Copy-Item .env.example .env`.

3. **Konfigurasi database di `.env`:**
   - **Opsi A — SQLite (default):**
     Pastikan baris berikut aktif pada `.env`:
     ```env
     DB_CONNECTION=sqlite
     ```
     Buat file database jika belum ada:
     ```bash
     php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
     ```
   - **Opsi B — MySQL (XAMPP):**
     Aktifkan MySQL pada XAMPP Control Panel, buat database (misalnya `limbah_organik`), lalu sesuaikan `.env`:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=limbah_organik
     DB_USERNAME=root
     DB_PASSWORD=
     ```

4. **Jalankan migrasi dan seeder database:**
   ```bash
   php artisan migrate:fresh --seed
   ```
   Perintah ini membuat seluruh tabel aplikasi dan mengisi data akun default melalui `DatabaseSeeder` -> `UserSeeder`.

5. **Kompilasi aset Tailwind CSS:**
   ```bash
   npm run build
   ```
   Untuk pengembangan dengan hot-reload:
   ```bash
   npm run dev
   ```

6. **Jalankan server lokal Laravel:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

## 3. Akun Default Hasil Seeder (`UserSeeder`)

Seluruh akun seeder menggunakan kata sandi default **`password`**:

| Role | Nama | Email | Kata Sandi |
| :--- | :--- | :--- | :--- |
| `admin` | Administrator Sistem | `admin@limbah.test` | `password` |
| `peserta` | Peserta Demo | `peserta@limbah.test` | `password` |
| `peserta` | Budi Santoso | `budi@limbah.test` | `password` |

## 4. Menjalankan Pengujian Otomatis

```bash
php artisan test
```
Pengujian PHPUnit menggunakan SQLite in-memory (`:memory:`) sesuai konfigurasi `phpunit.xml`, sehingga database lokal tidak terganggu saat test dijalankan.
