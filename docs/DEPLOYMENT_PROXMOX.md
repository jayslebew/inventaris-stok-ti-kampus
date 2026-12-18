# Panduan Deployment Laravel 12 ke VM Proxmox (Ubuntu Server)
## Sistem Informasi Pengadaan & Stok Infrastruktur TI Kampus

---

## 1. Instalasi Paket Server (Apache, MariaDB, PHP 8.2/8.3, Composer)
Login ke VM Proxmox melalui SSH/Console, lalu jalankan:
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y apache2 mariadb-server git unzip curl \
  php libapache2-mod-php php-mysql php-mbstring php-xml php-bcmath php-curl php-zip php-tokenizer
```

Install Composer secara global:
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
composer --version
```

Aktifkan Apache & MariaDB:
```bash
sudo systemctl enable --now apache2 mariadb
```

---

## 2. Buat Database MySQL di VM
```bash
sudo mysql
```
```sql
CREATE DATABASE inventaris_stok_ti CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'tkiti_laravel'@'localhost' IDENTIFIED BY 'PasswordKuat123!';
GRANT ALL PRIVILEGES ON inventaris_stok_ti.* TO 'tkiti_laravel'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

---

## 3. Upload Proyek Laravel ke `/var/www/inventaris-stok-ti-kampus`
Clone via Git atau salin via SCP, lalu install dependency & jalankan migrasi:
```bash
cd /var/www/inventaris-stok-ti-kampus
composer install --no-dev --optimize-autoloader
cp .env.example .env
nano .env
```

Pastikan pengaturan di `.env` sesuai production:
```env
APP_NAME="SIM-STOK TI Kampus"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://<IP_VM_PROXMOX>

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventaris_stok_ti
DB_USERNAME=tkiti_laravel
DB_PASSWORD=PasswordKuat123!

SESSION_DRIVER=file
CACHE_STORE=file
```

Generate key, jalankan migration + seeder, dan atur permission folder `storage/` & `bootstrap/cache/`:
```bash
php artisan key:generate
php artisan migrate --seed --force
php artisan optimize
sudo chown -R www-data:www-data /var/www/inventaris-stok-ti-kampus
sudo chmod -R 775 /var/www/inventaris-stok-ti-kampus/storage /var/www/inventaris-stok-ti-kampus/bootstrap/cache
```

---

## 4. Konfigurasi VirtualHost Apache (Arahkan ke `/public`)
```bash
sudo nano /etc/apache2/sites-available/inventaris-stok-ti.conf
```

```apache
<VirtualHost *:80>
    ServerAdmin webmaster@localhost
    DocumentRoot /var/www/inventaris-stok-ti-kampus/public

    <Directory /var/www/inventaris-stok-ti-kampus/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/inventaris_stok_error.log
    CustomLog ${APACHE_LOG_DIR}/inventaris_stok_access.log combined
</VirtualHost>
```

Aktifkan VirtualHost & `mod_rewrite`:
```bash
sudo a2enmod rewrite
sudo a2dissite 000-default.conf
sudo a2ensite inventaris-stok-ti.conf
sudo apache2ctl configtest
sudo systemctl reload apache2
sudo ufw allow 22/tcp && sudo ufw allow 80/tcp
```

Akses aplikasi melalui `http://<IP_VM_PROXMOX>/` dan uji seluruh fitur Login, Dashboard, dan 3 Modul CRUD.
