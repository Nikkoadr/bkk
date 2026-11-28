#!/bin/sh
set -e

echo "Running Laravel setup..."

# Tanpa APP_KEY, session/CSRF tidak bisa dienkripsi dan semua POST akan 500.
# Lebih baik gagal saat start dengan pesan jelas daripada error acak di runtime.
if [ -z "${APP_KEY:-}" ]; then
    echo "FATAL: APP_KEY kosong. Isi APP_KEY di Secret/ConfigMap (php artisan key:generate --show)."
    exit 1
fi

# Pastikan direktori tulis ada, termasuk saat volume/PVC baru saja di-mount.
mkdir -p \
    storage/app/public/bukti_transfer \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

php artisan storage:link --force || true

if [ ! -e public/storage ]; then
    echo "WARNING: symlink public/storage gagal dibuat; bukti pembayaran tidak akan bisa dibuka lewat URL."
fi

# Di k8s multi-replica, jalankan migrasi lewat Job lalu set RUN_MIGRATIONS=false
# di pod aplikasi agar tidak terjadi balapan antar pod.
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force || echo "WARNING: migrasi gagal; periksa koneksi DB atau jalankan migrasi lewat Job."
fi

# Bersihkan cache bawaan image sebelum membuat cache baru.
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan event:clear

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

echo "Starting Octane..."

exec php artisan octane:start \
    --server=frankenphp \
    --host=0.0.0.0 \
    --port=8000 \
    --workers=auto \
    --max-requests=1000
