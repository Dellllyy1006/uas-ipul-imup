# Aturan Bisnis — Sistem Limbah Organik (Botol & Kaleng)

Dokumen ini merinci seluruh aturan bisnis yang diterapkan pada logika aplikasi dan divalidasi oleh pengujian otomatis.

## 1. Autentikasi, Registrasi, & Hak Akses

1. **Registrasi Terbatas Peserta**:
   - Halaman `/register` hanya membuat akun dengan `role = 'peserta'`.
   - Segala upaya mengirim field `role` selain `peserta` dari sisi klien diabaikan oleh `AuthController::register()`.
2. **Proteksi Rute Berbasis Role**:
   - Seluruh rute `/admin/*` dilindungi middleware `auth` dan `role:admin` (`RoleMiddleware`).
   - Seluruh rute `/peserta/*` dilindungi middleware `auth` dan `role:peserta` (`RoleMiddleware`).
   - Pengguna tanpa autentikasi diarahkan ke `/login`; pengguna yang mengakses area role lain menerima respons `403 Forbidden`.
3. **Isolasi Data Peserta**:
   - Halaman Riwayat Setoran (`/peserta/submissions`) dan Riwayat Penukaran Poin (`/peserta/redemptions`) hanya menampilkan data milik `auth()->user()`, sehingga Peserta A tidak dapat melihat data milik Peserta B.

## 2. Penyetoran Limbah (Botol & Kaleng)

1. **Input Dinamis Sesuai Jenis Limbah**:
   - **Botol (`botol`)**: wajib mengisi **Jumlah (`quantity`)** dalam satuan `pcs` (bilangan bulat minimal `1`), sementara `weight_grams` bernilai `null`.
   - **Kaleng (`kaleng`)**: wajib mengisi **Estimasi Berat (`weight_grams`)** dalam satuan `gram` (bilangan bulat minimal `1`), sementara `quantity` bernilai `null` dan `weight_kg` dihitung otomatis (`weight_grams / 1000`).
2. **Status Awal Setoran**:
   - Setiap setoran baru yang dikirim oleh peserta wajib berstatus `pending` dan memiliki `points_earned = 0`.
   - Input `status` atau `points_earned` yang dikirim melalui request klien diabaikan oleh `Peserta\WasteSubmissionController::store()`.

## 3. Verifikasi Admin, Grading, & Perhitungan Poin (`PointCalculatorService`)

1. **Penentuan Grade & Penyesuaian Fisik**:
   - Admin dapat membuka detail setoran berstatus `pending`, memilih **Grade** (`A`, `B`, `C`, atau `D`), serta menyesuaikan `quantity` (Botol) atau `weight_grams` (Kaleng) sesuai hasil pengecekan aktual.
   - Setoran yang sudah berstatus `approved` atau `rejected` tidak dapat diubah atau diverifikasi ulang.
2. **Formula Perhitungan Poin Otomatis**:
   - **Pengali Grade**:
     - Grade `A`: `1.5x`
     - Grade `B`: `1.2x`
     - Grade `C`: `1.0x`
     - Grade `D`: `0.5x`
   - **Limbah Botol (per pcs)**:
     $$\text{Poin} = \text{round}(\text{quantity} \times 10 \times \text{pengali Grade})$$
   - **Limbah Kaleng (per 500 gram)**:
     $$\text{Unit}_{500\text{g}} = \left\lfloor \frac{\text{weight\_grams}}{500} \right\rfloor$$
     $$\text{Poin} = \text{round}(\text{Unit}_{500\text{g}} \times 50 \times \text{pengali Grade})$$
3. **Persetujuan (`approved`)**:
   - Wajib memiliki `grade` (`A`, `B`, `C`, atau `D`).
   - Dieksekusi di dalam `DB::transaction()` dengan `lockForUpdate()` pada baris `waste_submissions` dan `users`.
   - Status berubah menjadi `approved`, `points_earned` diisi hasil kalkulasi otomatis, `verified_by` & `verified_at` dicatat, dan `users.points` bertambah sebesar `points_earned`.
4. **Penolakan (`rejected`)**:
   - Dieksekusi di dalam `DB::transaction()` dengan `lockForUpdate()`.
   - Status berubah menjadi `rejected`, `points_earned` tetap `0`, dan saldo `users.points` peserta tidak berubah.

## 4. Penukaran Poin & Refund

1. **Ketentuan Pengajuan Peserta**:
   - Minimal penukaran adalah **`10` poin** dan wajib **kelipatan `10`** (`10, 20, 30, ...`).
   - Nilai tukar tetap: **`10 poin = Rp 1.000`** (`1 poin = Rp 100`).
   - Jumlah poin yang ditukar tidak boleh melebihi saldo `users.points` milik peserta.
2. **Pemotongan Saldo Langsung**:
   - Saat peserta mengajukan penukaran, baris `users` dikunci (`lockForUpdate()`) dalam `DB::transaction()`, saldo langsung berkurang sebesar `points_spent`, dan record `point_redemptions` dibuat dengan status `pending`.
3. **Pemrosesan oleh Admin**:
   - **Disetujui (`completed`)**: status pengajuan berubah menjadi `completed`, `processed_by` & `processed_at` dicatat; saldo peserta tetap (karena sudah dipotong saat pengajuan).
   - **Ditolak (`rejected`)**: dieksekusi dalam `DB::transaction()` dengan `lockForUpdate()`, status berubah menjadi `rejected`, dan sistem otomatis mengembalikan (**refund**) sebesar `points_spent` ke saldo `users.points` peserta.
   - Pengajuan yang sudah `completed` atau `rejected` tidak dapat diproses ulang (mencegah *double refund*).

## 5. Statistik Dashboard Admin

- **Total Peserta Terdaftar**: jumlah pengguna dengan `role = 'peserta'`.
- **Total Berat Kaleng Terkumpul (`gram`)**: akumulasi `weight_grams` hanya dari setoran `kaleng` berstatus `approved`.
- **Total Botol Terkumpul (`pcs`)**: akumulasi `quantity` hanya dari setoran `botol` berstatus `approved`.
- **Jumlah Pengajuan Pending**: total setoran `pending` ditambah pengajuan penukaran poin `pending`.
