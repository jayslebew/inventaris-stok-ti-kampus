# Panduan Deployment Docker Compose — SIM-STOK TI Kampus (Laravel 12 + MySQL 8.0)

Panduan lengkap langkah demi langkah untuk men-deploy aplikasi **SIM-STOK TI Kampus (Laravel 12 + MySQL 8.0)** menggunakan **Docker Compose** pada Virtual Machine (VM) Linux di Proxmox melalui SSH.

---

## Prasyarat
1. **Docker** dan **Docker Compose** sudah terpasang di VM Proxmox (`docker --version` & `docker compose version`).
2. Anda sudah terhubung ke VM melalui SSH.
3. Source code proyek `inventaris-stok-ti-kampus` sudah berada di VM (misalnya di `~/inventaris-stok-ti-kampus`, dikirim via Git atau `scp`).

---

## File Docker yang Sudah Disiapkan di Proyek
Seluruh file berikut sudah otomatis dibuat di dalam folder proyek Anda:
1. `Dockerfile` — Image `php:8.4-apache` + ekstensi Laravel (`pdo_mysql`, `mbstring`, `zip`, `bcmath`, `intl`) + `composer install --no-dev`.
2. `.dockerignore` — Mengabaikan folder `vendor/`, `.env`, `node_modules/`, dll. agar proses build cepat.
3. `docker/apache.conf` — Mengarahkan Apache `DocumentRoot` ke `/var/www/html/public` dengan `AllowOverride All`.
4. `docker/entrypoint.sh` — Otomatis menunggu MySQL siap, menjalankan `php artisan migrate --force`, menjalankan `DatabaseSeeder` saat deploy pertama kali, lalu menyalakan Apache.
5. `docker-compose.yml` — Menjalankan 2 container terhubung: `inventaris_ti_db` (MySQL 8.0 dengan healthcheck & volume persisten) dan `inventaris_ti_app` (Laravel Apache pada port `8080`).

---

## Langkah Deployment di VM Proxmox (Copy-Paste)

### 1. Masuk ke folder proyek di VM
*(Lewati `git pull` jika Anda memindahkan file via SCP/SFTP)*
```bash
cd ~/inventaris-stok-ti-kampus
git pull
```

### 2. Buat file `.env` di root proyek VM
Sesuaikan `DB_PASSWORD`, `APP_PORT`, dan `APP_URL` dengan IP VM Proxmox Anda:
```bash
cat << 'EOF' > .env
APP_NAME="SIM-STOK TI Kampus"
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:EnFC8xmSjt0i/R87/MhgLlDw+thtlh4cuKyH7Liw97k=
APP_URL=http://<IP_VM_ANDA>:8080
DB_DATABASE=inventaris_stok_ti
DB_PASSWORD=password_mysql_aman_123
APP_PORT=8080
DB_EXPOSE_PORT=3306
EOF
```
*(Catatan: jika port `3306` di VM sudah dipakai service MySQL lain, ubah `DB_EXPOSE_PORT=3307` agar tidak bentrok).*

### 3. Build dan jalankan seluruh container
Perintah ini otomatis membangun image Laravel, menyalakan MySQL 8.0, membuat semua tabel (`migrate`), dan mengisi akun Admin/User + data awal (`DatabaseSeeder`):
```bash
docker compose up -d --build
```

### 4. Cek status container dan log aplikasi
Pastikan kedua container (`inventaris_ti_db` dan `inventaris_ti_app`) berstatus **Up / healthy**:
```bash
docker compose ps
```

Cek log container aplikasi:
```bash
docker compose logs -n 30 app
```
Pastikan muncul pesan seperti:
- `MySQL siap. Menjalankan migrasi database...`
- `Akun Admin (admin@gmail.com / 123456) & User (user@gmail.com / 123456) berhasil dibuat.`
- `Server Laravel (Apache) berjalan pada port 80...`

### 5. Uji akses dari terminal VM
```bash
curl -I http://localhost:8080/up
```
Pastikan status HTTP mengembalikan `200 OK`.

### 6. Akses aplikasi di browser
Buka browser di komputer Anda dan kunjungi:
```text
http://<IP_VM_ANDA>:8080
```
*(Jika firewall `ufw` aktif di VM, izinkan port 8080 dengan `sudo ufw allow 8080/tcp`).*

Login menggunakan akun demo bawaan:
- **Admin:** `admin@gmail.com` / `123456`
- **User:** `user@gmail.com` / `123456`

---

## Perintah Manajemen & Troubleshooting

- **Melihat log semua container secara real-time:**
  ```bash
  docker compose logs -f
  ```
- **Restart seluruh container:**
  ```bash
  docker compose restart
  ```
- **Update setelah ada perubahan kode:**
  ```bash
  git pull && docker compose up -d --build
  ```
- **Menghentikan container (data database tetap tersimpan di volume `mysql_data`):**
  ```bash
  docker compose down
  ```
- **Reset total database (misalnya jika mengubah `DB_PASSWORD` setelah volume `mysql_data` terlanjur dibuat):**
  ```bash
  docker compose down -v
  docker compose up -d --build
  ```
