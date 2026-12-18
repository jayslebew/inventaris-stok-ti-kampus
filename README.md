# SIM-STOK TI Kampus — Sistem Informasi Pengadaan & Stok Infrastruktur TI (Laravel 12)

Aplikasi web **Laravel 12 + MySQL** bertema **Campus Academic Teal/Emerald dengan Top Navbar** untuk **Tugas Besar Peserta Magang Laboratorium TKITI**.

---

## Fitur Utama
1. **Autentikasi & Password Hash (bcrypt):** Login (username/email), Register User, dan Logout via Laravel Auth (`Hash::make()` & `Auth::attempt()`).
2. **2 Peran Pengguna (RBAC Middleware `role:admin`):**
   - **Admin:** Akses penuh CRUD pada seluruh 3 modul + catatan Barang Masuk & Keluar.
   - **User:** Akses Dashboard, katalog Supplier & Barang (read-only), serta CRUD transaksi pengambilan **Barang Keluar** miliknya sendiri.
3. **Dashboard Pengadaan & Stok:** Total unit stok, peringatan stok menipis (`stok <= stok_minimum`), estimasi nilai stok, arus barang masuk/keluar, distribusi per kategori, dan transaksi terbaru.
4. **3 Modul CRUD Lengkap:**
   - **Modul 1:** Supplier / Vendor TI (`suppliers`)
   - **Modul 2:** Barang & Stok Infrastruktur TI (`items`) + filter status stok (`Aman` / `Menipis` / `Habis`)
   - **Modul 3:** Transaksi Barang Masuk & Keluar (`stock_transactions`) dengan sinkronisasi saldo stok atomik (`DB::transaction()` + `lockForUpdate()`).

---

## Dokumen Perencanaan
- [PRD — Product Requirements Document](docs/PRD.md)
- [ERD — Entity Relationship Diagram](docs/ERD.md)
- [Roadmap — Rencana 4 Minggu & 3 Mentoring](docs/ROADMAP.md)
- [MVP — Kriteria Wajib & Skenario Demo](docs/MVP.md)
- [Panduan Deployment Laravel ke VM Proxmox](docs/DEPLOYMENT_PROXMOX.md)

---

## Cara Menjalankan di Terminal VS Code + Laragon

### 1. Nyalakan MySQL di Laragon
Buka aplikasi **Laragon** → klik **Start All**, lalu buat database kosong bernama `inventaris_stok_ti` (via tombol **Database** / HeidiSQL, atau via perintah terminal di langkah 3).

### 2. Buka Proyek di VS Code
Buka folder `inventaris-stok-ti-kampus` di **VS Code**, lalu buka terminal (`` Ctrl + ` ``).

### 3. Buat Database, Migrasi & Seed Data
Buat database MySQL (via HeidiSQL atau terminal PowerShell):
```powershell
& "C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS inventaris_stok_ti CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Jalankan migrasi dan seeder dengan PHP Laragon:
```powershell
& "C:\laragon\bin\php\php-8.5.11-Win32-vs17-x64\php.exe" artisan migrate --seed
```

### 4. Jalankan Server Laravel di Terminal VS Code
```powershell
& "C:\laragon\bin\php\php-8.5.11-Win32-vs17-x64\php.exe" artisan serve
```

Buka browser di **`http://127.0.0.1:8000`** dan login dengan akun demo:
- **Admin:** `admin@gmail.com` / `123456`
- **User:** `user@gmail.com` / `123456`
