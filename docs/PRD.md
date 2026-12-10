# Product Requirements Document (PRD) — Sistem Limbah Organik (Botol & Kaleng)

## 1. Ringkasan Produk

**Sistem Limbah Organik (Botol & Kaleng)** adalah aplikasi web monolit berbasis **Laravel 12** yang memfasilitasi proses penyetoran limbah botol dan kaleng oleh peserta, verifikasi serta penilaian kualitas (*grading*) oleh admin, pemberian poin otomatis, hingga penukaran poin menjadi nilai Rupiah.

## 2. Tujuan & Sasaran

- Memberikan alur penyetoran limbah terstruktur khusus untuk kategori **Botol** (`pcs`) dan **Kaleng** (`gram`).
- Menyediakan sistem verifikasi admin yang adil dengan penyesuaian fisik aktual dan penilaian kualitas (**Grade A–D**).
- Menjamin integritas saldo poin peserta melalui transaksi database atomik (`DB::transaction()`).
- Memisahkan antarmuka dan hak akses secara tegas antara **Admin** dan **Peserta** tanpa paket starter autentikasi (tanpa Breeze/Jetstream).

## 3. Pengguna & Hak Akses

| Role | Deskripsi | Hak Akses Utama |
| :--- | :--- | :--- |
| **Guest** | Pengunjung belum login | Beranda, halaman Login, dan halaman Registrasi (khusus role `peserta`). |
| **Peserta** | Penyetor limbah terdaftar | Dashboard Peserta, Input Setoran Dinamis, Riwayat Setoran pribadi, dan Pengajuan/Riwayat Penukaran Poin (`/peserta/*`). |
| **Admin** | Pengelola & verifikator sistem | Dashboard Statistik Admin, Daftar & Filter Setoran (`pending`/`approved`/`rejected`/`all`), Detail/Grading/Approve/Reject Setoran, serta Kelola Penukaran Poin (`/admin/*`). |

## 4. Cakupan Fitur Utama

### 4.1 Autentikasi Manual & Kontrol Akses
- Registrasi mandiri menggunakan `AuthController` yang memaksa `role = 'peserta'` di sisi server.
- Login/Logout manual menggunakan facade `Auth` dengan regenerasi dan invalidasi sesi.
- Proteksi rute `/admin/*` dan `/peserta/*` menggunakan `RoleMiddleware` (`role:admin` dan `role:peserta`).
- `DatabaseSeeder` (`UserSeeder`) membuat minimal 1 akun Admin (`admin@limbah.test`) dan 2 akun Peserta secara idempoten.

### 4.2 Modul Peserta — Input Setoran, Riwayat, & Penukaran Poin
- **Form Input Setoran Dinamis (Vanilla JS)**: memilih **Botol** menampilkan input **Jumlah (pcs)**; memilih **Kaleng** menampilkan input **Estimasi Berat (gram)**.
- Setoran baru selalu tersimpan dengan status `pending` dan `points_earned = 0`.
- **Riwayat Setoran**: menampilkan data setoran milik peserta yang sedang login saja (terisolasi per `user_id`).
- **Penukaran Poin**: minimal `10` poin, kelipatan `10`, dengan pratinjau kalkulasi otomatis ke Rupiah (`10 poin = Rp 1.000`), pemotongan saldo langsung saat diajukan, dan riwayat penukaran pribadi.

### 4.3 Modul Admin — Verifikasi, Grading, Penukaran Poin, & Statistik
- **Daftar & Filter Setoran**: menampilkan antrean `pending` secara default serta filter status (`pending`, `approved`, `rejected`, `all`).
- **Detail & Grading Setoran**: admin dapat memilih Grade (`A`, `B`, `C`, `D`) dan menyesuaikan jumlah botol aktual (`pcs`) atau berat kaleng aktual (`gram`).
- **Approve & Reject Setoran**: menggunakan `PointCalculatorService` di dalam `DB::transaction()` untuk menghitung poin otomatis dan mengkreditkan saldo peserta saat `approved`, atau mempertahankan `points_earned = 0` saat `rejected`.
- **Kelola Penukaran Poin**: admin dapat mengubah pengajuan penukaran menjadi `completed` atau `rejected` (dengan pengembalian/refund poin otomatis ke saldo peserta).
- **Dashboard Statistik Admin**: menampilkan 4 kartu ringkasan: Total Peserta Terdaftar, Total Berat Kaleng Terkumpul (`gram`), Total Botol Terkumpul (`pcs`), dan Jumlah Pengajuan Pending.

### 4.4 UI & Kualitas Kode
- Layout terpisah berbasiskan **Tailwind CSS v4**: `layouts/admin.blade.php`, `layouts/peserta.blade.php`, dan `layouts/app.blade.php`, lengkap dengan komponen flash notifikasi sukses/error (`partials/flash.blade.php`).
- Seluruh validasi request dipisahkan ke kelas **Form Request** pada `app/Http/Requests/`.
