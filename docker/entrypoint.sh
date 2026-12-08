#!/bin/sh
set -e

cd /var/www/html

mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache

if [ ! -f .env ]; then
    echo "[CodeBugs] Membuat file .env dari .env.example..."
    cp .env.example .env
fi

if [ ! -f vendor/autoload.php ]; then
    echo "[CodeBugs] Menginstal paket PHP Laravel (composer install)..."
    composer install --no-interaction --prefer-dist
fi

if ! grep -q "^APP_KEY=base64:" .env; then
    echo "[CodeBugs] Membuat APP_KEY aplikasi..."
    php artisan key:generate --ansi --force
fi

echo "[CodeBugs] Menjalankan migrasi database MySQL..."
php artisan migrate --force

if [ ! -x node_modules/.bin/vite ]; then
    echo "[CodeBugs] Menginstal paket frontend Bootstrap 5 (npm install)..."
    rm -rf node_modules/* node_modules/.[!.]* 2>/dev/null || true
    npm install --no-audit --no-fund
fi

if [ ! -f public/build/manifest.json ]; then
    echo "[CodeBugs] Mem-build aset CSS & JS Bootstrap 5 (npm run build)..."
    npm run build
fi

# Pantau perubahan resources/css & resources/js otomatis (kompatibel penuh dengan bind-mount Windows Docker Desktop)
watch_assets() {
    last_hash=$(find resources/css resources/js -type f -exec sha1sum {} + 2>/dev/null | sort | sha1sum)
    while sleep 1; do
        curr_hash=$(find resources/css resources/js -type f -exec sha1sum {} + 2>/dev/null | sort | sha1sum)
        if [ "$curr_hash" != "$last_hash" ]; then
            last_hash="$curr_hash"
            echo "[CodeBugs] Perubahan CSS/JS terdeteksi -> mem-build ulang otomatis..."
            if npm run build >/dev/null 2>&1; then
                echo "[CodeBugs] Tampilan CSS/JS selesai diperbarui! Silakan Refresh browser."
            else
                echo "[CodeBugs] Gagal mem-build CSS/JS, cek sintaks pada resources/css atau resources/js."
            fi
        fi
    done
}
watch_assets &

echo "[CodeBugs] Proyek siap digunakan di Docker Desktop! (Auto-watch CSS/JS aktif)"
echo "[CodeBugs] -> Web Laravel : http://localhost:8000"
echo "[CodeBugs] -> phpMyAdmin  : http://localhost:8080"

exec "$@"
