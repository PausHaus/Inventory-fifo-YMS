# 🚀 Quick Deploy Guide - Inventory FIFO YMS

## 🌐 Deploy ke Railway (Free & Mudah)

### 1. Persiapan
```bash
# Buat file Procfile untuk Railway
echo "web: php artisan serve --host=0.0.0.0 --port=\$PORT" > Procfile

# Update composer.json untuk production
composer install --no-dev --optimize-autoloader
```

### 2. Deploy ke Railway
1. Buka https://railway.app
2. Login dengan GitHub
3. Klik "New Project" → "Deploy from GitHub repo"
4. Pilih repository: `PausHaus/Inventory-fifo-YMS`
5. Railway akan auto-deploy

### 3. Environment Variables di Railway
Set variables berikut di Railway dashboard:
```
APP_NAME=Inventory FIFO YMS
APP_ENV=production
APP_KEY=base64:YOUR_KEY_HERE
APP_DEBUG=false
APP_URL=https://your-app.up.railway.app

DB_CONNECTION=mysql
DB_HOST=mysql_host_from_railway
DB_PORT=3306
DB_DATABASE=railway
DB_USERNAME=root
DB_PASSWORD=password_from_railway
```

### 4. Database Setup
1. Add MySQL service di Railway
2. Connect database
3. Run migrations: `php artisan migrate --force`
4. Run seeders: `php artisan db:seed --force`

## 🌐 Deploy ke Vercel (Static + API)

### 1. Buat file vercel.json
```json
{
    "version": 2,
    "functions": {
        "api/index.php": { "runtime": "vercel-php@0.6.0" }
    },
    "routes": [
        { "src": "/(.*)", "dest": "/api/index.php" }
    ]
}
```

### 2. Setup
1. Install Vercel CLI: `npm i -g vercel`
2. Run: `vercel --prod`
3. Follow setup wizard

## 🏠 Local Network Access

### Akses dari HP/Device Lain di WiFi yang Sama:
```bash
# Jalankan dengan IP bind
php artisan serve --host=0.0.0.0 --port=8000

# Akses dari device lain: http://IP_KOMPUTER:8000
# Contoh: http://192.168.1.100:8000
```

### Cek IP Komputer:
```bash
ipconfig
# Cari "IPv4 Address" di adapter WiFi
```

## 📱 Testing URL

### Local:
- http://localhost:8000
- http://127.0.0.1:8000

### Network:
- http://YOUR_IP:8000

### Production:
- https://your-app.up.railway.app
- https://your-app.vercel.app

## 🔐 Default Login
- **Email**: admin@example.com
- **Password**: password

## 🆘 Troubleshooting

### Error 500:
```bash
php artisan key:generate
php artisan config:cache
php artisan route:cache
```

### Database Error:
```bash
php artisan migrate:fresh --seed
```

### Storage Permissions:
```bash
chmod -R 775 storage bootstrap/cache
```