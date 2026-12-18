#!/usr/bin/env bash
set -e

cd /var/www/html

# Pastikan folder writable oleh Apache
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Buat APP_KEY otomatis jika belum diberikan melalui environment
if [ -z "${APP_KEY}" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

echo "Menunggu koneksi MySQL (${DB_HOST:-db}:${DB_PORT:-3306})..."
until php -r "
try {
    new PDO(
        'mysql:host=' . (getenv('DB_HOST') ?: 'db') . ';port=' . (getenv('DB_PORT') ?: '3306') . ';dbname=' . (getenv('DB_DATABASE') ?: 'inventaris_stok_ti'),
        getenv('DB_USERNAME') ?: 'root',
        getenv('DB_PASSWORD') ?: ''
    );
    exit(0);
} catch (Throwable \$e) {
    exit(1);
}
" 2>/dev/null; do
    sleep 2
done

echo "MySQL siap. Menjalankan migrasi database..."
php artisan migrate --force

# Jalankan Seeder otomatis HANYA jika tabel users masih kosong (first-time deploy)
USER_COUNT=$(php -r "
require 'vendor/autoload.php';
\$app = require 'bootstrap/app.php';
\$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
echo App\Models\User::count();
")

if [ "${USER_COUNT}" = "0" ]; then
    echo "Tabel users masih kosong. Menjalankan DatabaseSeeder (akun Admin & User + data awal)..."
    php artisan db:seed --force
    echo "Akun Admin (admin@gmail.com / 123456) & User (user@gmail.com / 123456) berhasil dibuat."
else
    echo "Data pengguna sudah ada (${USER_COUNT} user). Seeder dilewati."
fi

php artisan config:clear
php artisan route:clear
php artisan view:clear

echo "Server Laravel (Apache) berjalan pada port 80..."
exec apache2-foreground
