# Roadmap Pengembangan & Deployment (Laravel + Proxmox)
## Sistem Informasi Pengadaan & Stok Infrastruktur TI Kampus

Disusun untuk siklus **4 Minggu** dengan **3 Checkpoint Mentoring Wajib** sesuai instruksi Tugas Besar Magang Laboratorium TKITI.

```mermaid
flowchart LR
    F1["Fase 1: Perancangan & Setup\n(Minggu 1)\nPRD, ERD, Laravel 12 di Laragon"] --> M1["Mentoring 1\nReview ERD & Alur Stok"]
    M1 --> F2["Fase 2: Core MVP Laravel\n(Minggu 2)\nAuth Hash, RBAC, 3 Modul CRUD"]
    F2 --> M2["Mentoring 2\nDemo Localhost & Uji Transaksi Stok"]
    M2 --> F3["Fase 3: Deploy Proxmox\n(Minggu 3 - Bobot 25%)\nVM Ubuntu, Apache/PHP/MySQL, Migrate"]
    F3 --> M3["Mentoring 3\nVerifikasi Live URL & Security"]
    M3 --> F4["Fase 4: Laporan & Presentasi\n(Minggu 4 - Bobot 40%)\nLaporan TB, PPT, Demo Live"]
```

---

## Fase 1: Perancangan & Setup Laravel di Laragon (Minggu 1)
- [x] Menyusun dokumen **PRD**, **ERD**, dan cakupan **MVP**.
- [x] Membuat proyek **Laravel 12** dan mengatur koneksi MySQL pada `.env`.
- [x] Merancang Migrations (`users`, `suppliers`, `items`, `stock_transactions`) & Seeders.
- [ ] Menjalankan `php artisan migrate --seed` di terminal VS Code menggunakan PHP Laragon.
- [ ] **Mentoring 1:** Diskusi rancangan 3 modul pengadaan & stok, ERD relasional, dan pembagian peran Admin/User.

## Fase 2: Pengembangan Core Website / MVP (Minggu 2)
- [x] Autentikasi Laravel (Login, Register User, Logout) dengan bcrypt hash & proteksi CSRF.
- [x] Middleware RBAC (`role:admin`) untuk pemisahan hak akses Admin vs User.
- [x] Layout tema **Campus Academic Teal/Emerald** dengan **Top Navbar** responsif.
- [x] Dashboard monitoring (Kartu metrik, Low-Stock Alert, distribusi kategori, 5 transaksi terakhir).
- [x] **Modul 1:** CRUD Supplier / Vendor TI.
- [x] **Modul 2:** CRUD Barang Infrastruktur TI + pencarian & filter status stok.
- [x] **Modul 3:** CRUD Transaksi Barang Masuk & Keluar dengan sinkronisasi saldo stok atomik.
- [ ] **Mentoring 2:** Demo lengkap di `http://localhost:8000` / Laragon, uji skenario stok masuk-keluar & validasi stok tidak minus.

## Fase 3: Deployment ke 1 VM Proxmox (Minggu 3) — *Bobot 25%*
- [ ] Siapkan LAMP Stack (`apache2`, `mariadb-server`, `php`, ekstensi Laravel, `composer`) di VM Proxmox Ubuntu Server.
- [ ] Upload proyek via Git/SCP ke `/var/www/inventaris-stok-ti-kampus`.
- [ ] Konfigurasi `.env` production (`APP_ENV=production`, `APP_DEBUG=false`), jalankan `composer install --no-dev`, `php artisan key:generate`, `php artisan migrate --seed`, dan `php artisan optimize`.
- [ ] Arahkan `DocumentRoot` VirtualHost Apache ke folder `/public` Laravel (`AllowOverride All`, `a2enmod rewrite`).
- [ ] **Mentoring 3:** Pengujian live URL Proxmox dan penandatanganan kartu mentoring ke-3.

## Fase 4: Laporan Tugas Besar & Presentasi (Minggu 4) — *Bobot 40%*
- [ ] Melengkapi Laporan TB sesuai template Lab TKITI (ERD, arsitektur MVC Laravel, tangkapan layar, bukti deployment Proxmox).
- [ ] Memastikan file mentoring (minimal 3x) bertanda tangan mentor.
- [ ] Membuat PPT presentasi dan latihan menjelaskan alur kode (Route → Middleware → Controller → Model → Blade) serta konfigurasi VM Proxmox.
