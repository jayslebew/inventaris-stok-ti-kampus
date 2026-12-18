# Entity Relationship Diagram (ERD) & Skema Database
## Sistem Informasi Pengadaan & Stok Infrastruktur TI Kampus (Laravel + MySQL)

Database default: `inventaris_stok_ti` (dibangun otomatis menggunakan **Laravel Migrations & Seeders**).

---

## 1. Diagram ERD (Mermaid)

```mermaid
erDiagram
    USERS ||--o{ STOCK_TRANSACTIONS : "mencatat (user_id)"
    SUPPLIERS ||--o{ ITEMS : "memasok (supplier_id)"
    ITEMS ||--o{ STOCK_TRANSACTIONS : "mengalami mutasi (item_id)"

    USERS {
        BIGINT id PK "AUTO_INCREMENT"
        VARCHAR name "Nama Lengkap"
        VARCHAR username UK "UNIQUE"
        VARCHAR email UK "UNIQUE"
        VARCHAR password "Bcrypt Hash"
        ENUM role "admin | user"
        VARCHAR unit_kerja "Unit / Lab"
        TIMESTAMP created_at
        TIMESTAMP updated_at
    }

    SUPPLIERS {
        BIGINT id PK "AUTO_INCREMENT"
        VARCHAR kode_supplier UK "UNIQUE, mis. SUP-TI-001"
        VARCHAR nama_supplier "Nama Vendor / Perusahaan"
        VARCHAR kontak_person "Nama PIC Sales/Teknis"
        VARCHAR telepon "No. Telepon / WA"
        VARCHAR email "Email Vendor"
        VARCHAR kategori_produk "Jaringan, Server, Komputer, dll."
        TEXT alamat "Alamat Lengkap"
        TIMESTAMP created_at
        TIMESTAMP updated_at
    }

    ITEMS {
        BIGINT id PK "AUTO_INCREMENT"
        VARCHAR kode_barang UK "UNIQUE, mis. BRG-NET-001"
        VARCHAR nama_barang "Nama Barang Infrastruktur TI"
        ENUM kategori "Server | Jaringan | Komputer | Komponen | Periferal | Daya/UPS"
        VARCHAR merk_tipe "Merk & Model"
        BIGINT supplier_id FK "-> suppliers.id"
        VARCHAR satuan "Unit, Roll, Pcs, Box"
        INT stok "Saldo Stok Saat Ini (>= 0)"
        INT stok_minimum "Batas Peringatan Low-Stock"
        BIGINT harga_satuan "Estimasi Harga Pengadaan (IDR)"
        VARCHAR lokasi_rak "Lokasi Gudang / Rak"
        TEXT spesifikasi "Keterangan Teknis"
        TIMESTAMP created_at
        TIMESTAMP updated_at
    }

    STOCK_TRANSACTIONS {
        BIGINT id PK "AUTO_INCREMENT"
        VARCHAR kode_transaksi UK "UNIQUE, mis. TRX-IN-2026-001"
        BIGINT item_id FK "-> items.id"
        BIGINT user_id FK "-> users.id"
        ENUM jenis "masuk | keluar"
        INT jumlah "Jumlah Unit (> 0)"
        DATE tanggal_transaksi "Tanggal Mutasi"
        VARCHAR unit_tujuan "Sumber PO / Lab Tujuan Distribusi"
        VARCHAR nomor_referensi "No. PO / Surat Jalan / Berita Acara"
        TEXT keterangan "Catatan Transaksi"
        TIMESTAMP created_at
        TIMESTAMP updated_at
    }
```

---

## 2. Penjelasan Relasi & Aturan Integritas

1. **`suppliers` (1) → `items` (N)** (`Supplier::hasMany(Item::class)` / `Item::belongsTo(Supplier::class)`)
   - Satu supplier dapat memasok banyak jenis barang infrastruktur TI.
   - Foreign Key `ON DELETE RESTRICT` mencegah supplier terhapus apabila masih terdaftar sebagai pemasok barang aktif.

2. **`items` (1) → `stock_transactions` (N)** (`Item::hasMany(StockTransaction::class)` / `StockTransaction::belongsTo(Item::class)`)
   - Satu barang memiliki banyak riwayat transaksi masuk (pengadaan) maupun keluar (distribusi ke lab/gedung).
   - Setiap operasi Create, Update, maupun Delete pada `stock_transactions` secara otomatis menghitung ulang `items.stok` di dalam `DB::transaction()`.

3. **`users` (1) → `stock_transactions` (N)** (`User::hasMany(StockTransaction::class)` / `StockTransaction::belongsTo(User::class)`)
   - Mencatat jejak audit siapa pengguna (Admin atau User) yang melakukan pencatatan barang masuk/keluar.
