# Product Requirements Document (PRD)
## Sistem Informasi Pengadaan & Stok Infrastruktur TI Kampus (SIM-STOK TI)

| Metadata | Detail |
| :--- | :--- |
| **Nama Proyek** | Sistem Informasi Pengadaan & Stok Infrastruktur TI Kampus (`inventaris-stok-ti-kampus`) |
| **Program** | Tugas Besar Peserta Magang Laboratorium TKITI |
| **Arsitektur & Stack** | **Laravel 12** (PHP Laragon, Blade Template, Eloquent ORM, Migration & Seeder) + **MySQL** |
| **Gaya Antarmuka** | **Campus Academic Teal/Emerald** dengan **Top Navbar** (Self-contained CSS, Offline-Ready) |
| **Editor & Local Server** | Visual Studio Code (VS Code) + Laragon |
| **Target Deployment** | 1 Virtual Machine Ubuntu Server di Proxmox (Apache/Nginx + PHP + MySQL) |

---

## 1. Latar Belakang & Tujuan

Unit pengelola infrastruktur TI kampus (Laboratorium TKITI & Pusat TIK) rutin melakukan pengadaan perangkat keras dan komponen infrastruktur seperti kabel LAN, switch, SFP transceiver, RAM server, SSD, router, access point, hingga PC praktikum. Tanpa pencatatan stok dan riwayat keluar-masuk yang terpusat, sering terjadi kekurangan stok mendadak, data supplier tidak terdokumentasi, serta tidak jelasnya riwayat distribusi barang ke unit/laboratorium.

**Tujuan Sistem:**
1. Mengelola data **Supplier / Vendor TI** rekanan kampus secara terstruktur.
2. Mendata katalog **Barang & Stok Infrastruktur TI** lengkap dengan batas stok minimum (*low-stock alert*) dan nilai pengadaan.
3. Mencatat setiap **Transaksi Barang Masuk & Keluar** yang otomatis memperbarui saldo stok secara atomik (*database transaction*).
4. Menerapkan otorisasi **2 peran (Admin & User)**, autentikasi dengan **password hash (bcrypt)**, serta **Dashboard** monitoring pengadaan & stok real-time.

---

## 2. Profil Pengguna & Hak Akses (RBAC)

| Modul / Fitur | Admin (Pengelola Gudang & Pengadaan TI) | User (Staf Lab / Asisten / Pemohon) |
| :--- | :---: | :---: |
| **Login, Register, Logout** | Login & Logout (bcrypt hash) | Login, Register (default `user`), Logout |
| **Dashboard Monitoring** | Ringkasan global stok, peringatan stok menipis, arus masuk/keluar, nilai inventaris | Ringkasan katalog barang, stok tersedia, dan riwayat transaksi miliknya |
| **Modul 1: Supplier / Vendor TI** | **Create, Read, Update, Delete** | **Read** & Pencarian direktori supplier |
| **Modul 2: Barang Infrastruktur TI** | **Create, Read, Update, Delete** + Filter kategori/stok | **Read**, Pencarian & Filter katalog stok barang |
| **Modul 3: Transaksi Masuk & Keluar** | **Create, Read, Update, Delete** (Barang Masuk dari Supplier & Barang Keluar ke Lab/Unit + Sinkronisasi Stok Otomatis) | **Create** (Permintaan/Catat Barang Keluar), **Read** (Riwayat transaksi), **Update & Delete** (Transaksi miliknya sendiri) |

---

## 3. Kebutuhan Fungsional (Functional Requirements)

### FR-01: Autentikasi & Keamanan Laravel
- Login menggunakan `email` atau `username` dan `password` yang diverifikasi menggunakan `Auth::attempt()` / `Hash::check()` (bcrypt).
- Registrasi akun baru dengan role default `user` menggunakan `Hash::make()`.
- Regenerasi session ID saat login dan invalidasi session saat logout.
- Proteksi otomatis CSRF (`@csrf`), validasi input Laravel (`$request->validate()`), serta middleware khusus `RoleMiddleware` (`role:admin`) untuk mencegah akses ilegal dari URL langsung.

### FR-02: Dashboard Pengadaan & Stok
- Menampilkan 4 kartu metrik utama: **Total Jenis Barang**, **Total Unit Stok Tersedia**, **Peringatan Stok Menipis (`stok <= stok_minimum`)**, dan **Total Transaksi Bulan Ini** (serta total Supplier aktif).
- Menampilkan daftar **Peringatan Stok Menipis** agar Admin segera merencanakan pengadaan ulang.
- Menampilkan ringkasan **Distribusi Stok per Kategori** dan **5 Transaksi Masuk/Keluar Terbaru**.

### FR-03: Modul 1 — Supplier / Vendor TI (`suppliers`)
- **Read:** Daftar vendor lengkap dengan kode supplier, nama perusahaan, kontak PIC, telepon, email, kategori pasokan, dan jumlah item yang dipasok.
- **Create / Update (Admin):** Menambah dan memperbarui data supplier dengan validasi kode supplier unik.
- **Delete (Admin):** Menghapus supplier (dicegah jika masih terhubung dengan data barang, menjaga integritas referensial).

### FR-04: Modul 2 — Barang Infrastruktur TI (`items`)
- **Read:** Katalog barang dengan pencarian (kode barang, nama, merk/model) dan filter berdasarkan **Kategori**, **Supplier**, dan **Status Stok** (`Aman` / `Menipis` / `Habis`).
- **Create / Update (Admin):** Mengelola detail barang (Kode Barang, Nama, Kategori, Merk/Tipe, Supplier Utama, Satuan, Stok Saat Ini, Stok Minimum, Harga Satuan, Lokasi Penyimpanan, Spesifikasi).
- **Delete (Admin):** Menghapus barang beserta pembersihan riwayat transaksi terkait secara terkendali.

### FR-05: Modul 3 — Transaksi Barang Masuk & Keluar (`stock_transactions`)
- **Read:** Tabel riwayat transaksi dengan kode transaksi otomatis (`TRX-IN-...` / `TRX-OUT-...`), jenis transaksi (`Masuk` / `Keluar`), nama barang, jumlah, unit tujuan/sumber, pencatat, tanggal, dan filter jenis transaksi.
- **Create:**
  - **Admin** dapat mencatat transaksi `Masuk` (menambah `items.stok`) maupun `Keluar` (mengurangi `items.stok` dengan validasi stok mencukupi).
  - **User** dapat mencatat transaksi pengambilan/permintaan `Keluar` (validasi stok tidak boleh minus).
- **Update:** Memperbarui transaksi secara atomik menggunakan `DB::transaction()` (mengembalikan efek stok lama lalu menerapkan efek stok baru).
- **Delete:** Menghapus transaksi sekaligus otomatis mengembalikan saldo stok pada tabel `items` (`rollback` mutasi stok).

---

## 4. Kebutuhan Non-Fungsional

1. **Integritas Data:** Setiap operasi perubahan stok pada Modul 3 dibungkus `DB::transaction()` dan `lockForUpdate()` agar saldo stok tidak pernah korup atau negatif.
2. **Standar MVC Laravel:** Pemisahan bersih antara `Routes`, `Middleware`, `Controllers`, `Eloquent Models`, `Migrations/Seeders`, dan `Blade Views` sehingga sangat mudah dijelaskan saat presentasi.
3. **Offline-Ready UI:** Desain **Campus Academic Teal/Emerald** ditulis dalam `public/css/campus-theme.css` tanpa bergantung pada Vite build atau CDN eksternal agar deployment di Proxmox cepat dan bebas kendala jaringan.
