# 🚀 Hosting Laravel Inventory FIFO ke Railway

Railway adalah platform hosting gratis yang sangat mudah untuk deploy aplikasi Laravel dengan database MySQL.

## 📋 Langkah-langkah Deploy ke Railway

### 1. 🌐 Buat Akun Railway
1. Buka https://railway.app
2. Klik **"Login"**
3. Pilih **"Login with GitHub"**
4. Authorize Railway untuk akses GitHub

### 2. 📦 Deploy Project
1. Di dashboard Railway, klik **"New Project"**
2. Pilih **"Deploy from GitHub repo"**
3. Cari dan pilih repository: **"PausHaus/Inventory-fifo-YMS"**
4. Klik **"Deploy Now"**

### 3. 🗄️ Tambah Database MySQL
1. Di project Railway, klik **"+ New Service"**
2. Pilih **"Database"** → **"MySQL"**
3. Database akan otomatis dibuat dan dikonfigurasi

### 4. ⚙️ Konfigurasi Environment Variables
Di tab **"Variables"** di Railway, tambahkan:

```env
APP_NAME=Inventory FIFO System
APP_ENV=production
APP_KEY=base64:GENERATE_NEW_KEY
APP_DEBUG=false
APP_URL=https://your-domain.up.railway.app

DB_CONNECTION=mysql
DB_HOST=${{ MySQL.MYSQL_HOST }}
DB_PORT=${{ MySQL.MYSQL_PORT }}
DB_DATABASE=${{ MySQL.MYSQL_DATABASE }}
DB_USERNAME=${{ MySQL.MYSQL_USER }}
DB_PASSWORD=${{ MySQL.MYSQL_PASSWORD }}

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

### 5. 🔑 Generate Application Key
Setelah deploy, di Railway dashboard:
1. Buka **"Deployments"** tab
2. Klik **"View Logs"**
3. Tunggu sampai deployment selesai
4. Generate key dengan command: `php artisan key:generate --force`

### 6. 🗃️ Setup Database
Jalankan migrations dan seeders:
```bash
php artisan migrate --force
php artisan db:seed --force
```

### 7. 🎯 Akses Aplikasi
1. Di Railway dashboard, copy URL aplikasi
2. Format: `https://your-app.up.railway.app`
3. Buka di browser

## 🔐 Default Login
- **Email**: admin@example.com
- **Password**: password

## 🌟 Alternatif Hosting Lain

### A. 🟣 Heroku (Free Tier Terbatas)
```bash
# Install Heroku CLI
# Buat Procfile (sudah ada)
heroku create inventory-fifo-app
heroku config:set APP_KEY=$(php artisan --no-ansi key:generate --show)
git push heroku main
```

### B. 🔵 Vercel (untuk API)
```bash
npm i -g vercel
vercel --prod
```

### C. 🟢 DigitalOcean App Platform
1. Connect GitHub repository
2. Auto-detect Laravel
3. Add MySQL database
4. Deploy

### D. 🟠 AWS Lightsail
1. Create LAMP instance
2. Upload code via SFTP
3. Configure Apache/Nginx
4. Setup MySQL database

## 📊 Perbandingan Hosting

| Platform | Gratis | Database | SSL | Custom Domain |
|----------|--------|----------|-----|---------------|
| Railway | ✅ (500h) | MySQL ✅ | ✅ | ✅ |
| Heroku | ✅ Limited | PostgreSQL | ✅ | ✅ |
| Vercel | ✅ | External | ✅ | ✅ |
| DigitalOcean | ❌ $5/mo | ✅ | ✅ | ✅ |

## 🆘 Troubleshooting

### Error 500:
```bash
php artisan key:generate --force
php artisan config:cache
```

### Database Connection Error:
- Pastikan environment variables database benar
- Check MySQL service status di Railway

### Migration Error:
```bash
php artisan migrate:fresh --force --seed
```

### Storage Permission:
```bash
chmod -R 775 storage bootstrap/cache
```

## 📞 Support
- Railway Docs: https://docs.railway.app
- Laravel Deployment: https://laravel.com/docs/deployment