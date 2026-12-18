# Minimum Viable Product (MVP) Specification
## Sistem Informasi Pengadaan & Stok Infrastruktur TI Kampus

---

## 1. Cakupan Wajib MVP (In-Scope)

| Area | Fitur MVP | Kriteria Diterima (Acceptance Criteria) |
| :--- | :--- | :--- |
| **Autentikasi** | Login, Register (`user`), Logout | Password di tabel `users` tersimpan dalam format bcrypt hash (`$2y$...`). Proteksi middleware `auth` & `guest`. |
| **RBAC (2 Peran)** | Admin vs User | Middleware `role:admin` menolak akses langsung User ke route Create/Edit/Delete pada Modul Supplier & Barang dengan error 403 / redirect pesan jelas. |
| **Dashboard** | Monitoring Pengadaan & Stok | Menampilkan metrik real-time: Total Item, Total Unit Stok, Peringatan Stok Menipis (`stok <= stok_minimum`), Transaksi Masuk/Keluar, dan 5 transaksi terakhir. |
| **Modul 1 (CRUD)** | Supplier / Vendor TI | Admin CRUD lengkap; penghapusan supplier yang masih memasok barang ditolak dengan pesan informatif; User hanya dapat melihat & mencari. |
| **Modul 2 (CRUD)** | Barang Infrastruktur TI | Admin CRUD lengkap; pencarian & filter kategori/supplier/status stok; indikator visual stok (`Aman`, `Menipis`, `Habis`). |
| **Modul 3 (CRUD)** | Transaksi Masuk & Keluar | Admin dapat mencatat barang **Masuk** & **Keluar** + Edit/Hapus semua transaksi. User dapat mencatat pengambilan **Keluar** + Edit/Hapus transaksi miliknya sendiri. Saldo `items.stok` tersinkronisasi otomatis & anti-minus! |
| **Deployment** | Live di 1 VM Proxmox | Dapat diakses dari browser melalui IP/domain VM Proxmox dengan `DocumentRoot` mengarah ke `/public`. |

---

## 2. Akun Demo Siap Pakai (Hasil `php artisan migrate --seed`)

| Peran | Username / Gmail | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@gmail.com` | `123456` |
| **User** | `user@gmail.com` | `123456` |

---

## 3. Alur Demo Presentasi (5–7 Menit)

1. **Arsitektur & Database:** Tunjukkan struktur MVC Laravel dan tabel `users` di MySQL untuk membuktikan password tersimpan dalam format bcrypt hash.
2. **Login sebagai User (`user@gmail.com` / `123456`):**
   - Tunjukkan Top Navbar tema Teal/Emerald, Dashboard, serta direktori Supplier & Barang yang bersifat read-only bagi User.
   - Masuk ke **Modul 3 (Transaksi)** → catat pengambilan barang **Keluar** (mis. 2 unit Kabel Patch Cord ke Lab TKITI) → tunjukkan stok barang otomatis berkurang di Modul 2 → uji Edit & Hapus transaksi milik sendiri (stok otomatis kembali!).
   - Logout.
3. **Login sebagai Admin (`admin@gmail.com` / `123456`):**
   - Tunjukkan **Peringatan Stok Menipis** di Dashboard.
   - **Modul 1 (Supplier):** Tambah supplier baru → Edit → Hapus supplier uji.
   - **Modul 2 (Barang TI):** Tambah barang baru terkait supplier → Filter berdasarkan status stok `Menipis` → Edit stok minimum.
   - **Modul 3 (Transaksi):** Catat barang **Masuk** (pengadaan dari supplier) pada item yang stoknya menipis → tunjukkan status stok langsung berubah dari `Menipis` menjadi `Aman` di Dashboard!
4. **Deployment Proxmox:** Jelaskan konfigurasi Apache VirtualHost menuju folder `/public`, `.env` production, dan live demo via alamat VM Proxmox.
