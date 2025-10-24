# 🚀 Panduan Deployment

Dokumen ini berisi panduan lengkap untuk melakukan deployment aplikasi Inventory FIFO System ke berbagai platform hosting.

## 📋 Persiapan Sebelum Deployment

### 1. Optimize Aplikasi untuk Production
```bash
# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Optimize configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Build assets
npm run production
```

### 2. Environment Variables
Pastikan file `.env` sudah dikonfigurasi untuk production:
```env
APP_ENV=production
APP_DEBUG=false
LOG_LEVEL=error
```

## 🌐 Deployment ke Hosting Shared (cPanel)

### Langkah 1: Persiapan File
1. Compress semua file project menjadi ZIP
2. Extract folder `public` terpisah

### Langkah 2: Upload ke Hosting
1. Upload semua file (kecuali folder public) ke folder di luar `public_html`
2. Upload isi folder `public` ke `public_html`

### Langkah 3: Edit index.php
Edit file `public_html/index.php`:
```php
require __DIR__.'/../nama_folder_project/bootstrap/app.php';
```

### Langkah 4: Database Setup
1. Buat database MySQL di cPanel
2. Import file `inventorylifo.sql`
3. Update konfigurasi database di `.env`

### Langkah 5: Set Permissions
```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

## ☁️ Deployment ke VPS (Ubuntu/CentOS)

### Langkah 1: Install Requirements
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install PHP 8.2
sudo apt install php8.2 php8.2-cli php8.2-common php8.2-mysql \
php8.2-xml php8.2-xmlrpc php8.2-curl php8.2-gd \
php8.2-imagick php8.2-cli php8.2-dev php8.2-imap \
php8.2-mbstring php8.2-opcache php8.2-soap \
php8.2-zip php8.2-intl -y

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install MySQL
sudo apt install mysql-server -y

# Install Nginx
sudo apt install nginx -y
```

### Langkah 2: Clone dan Setup Project
```bash
# Clone repository
git clone https://github.com/username/inventoryfiforidho.git
cd inventoryfiforidho

# Install dependencies
composer install --optimize-autoloader --no-dev

# Setup environment
cp .env.example .env
php artisan key:generate

# Set permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### Langkah 3: Database Setup
```bash
# Login ke MySQL
sudo mysql -u root -p

# Buat database dan user
CREATE DATABASE inventoryfifoyms;
CREATE USER 'inventoryuser'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON inventoryfifoyms.* TO 'inventoryuser'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Run migrations
php artisan migrate
php artisan db:seed
```

### Langkah 4: Nginx Configuration
Buat file `/etc/nginx/sites-available/inventory-fifo`:
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/inventoryfiforidho/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Langkah 5: Enable Site
```bash
sudo ln -s /etc/nginx/sites-available/inventory-fifo /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
sudo systemctl restart php8.2-fpm
```

## 🐳 Deployment dengan Docker

### Dockerfile
```dockerfile
FROM php:8.2-fpm

# Install dependencies
RUN apt-get update && apt-get install -y \
    build-essential \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    locales \
    zip \
    jpegoptim optipng pngquant gifsicle \
    vim \
    unzip \
    git \
    curl \
    libzip-dev

# Install extensions
RUN docker-php-ext-install pdo_mysql mbstring zip exif pcntl
RUN docker-php-ext-configure gd --with-freetype --with-jpeg
RUN docker-php-ext-install gd

# Install composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# Copy application
COPY . /var/www

# Install dependencies
RUN composer install --optimize-autoloader --no-dev

# Set permissions
RUN chown -R www-data:www-data /var/www
RUN chmod -R 755 /var/www/storage

EXPOSE 9000
CMD ["php-fpm"]
```

### docker-compose.yml
```yaml
version: '3.8'

services:
  app:
    build: .
    container_name: inventory-fifo-app
    restart: unless-stopped
    working_dir: /var/www
    volumes:
      - ./:/var/www
    networks:
      - inventory-network

  nginx:
    image: nginx:alpine
    container_name: inventory-fifo-nginx
    restart: unless-stopped
    ports:
      - "80:80"
    volumes:
      - ./:/var/www
      - ./docker/nginx/:/etc/nginx/conf.d/
    networks:
      - inventory-network

  mysql:
    image: mysql:8.0
    container_name: inventory-fifo-mysql
    restart: unless-stopped
    environment:
      MYSQL_DATABASE: inventoryfifoyms
      MYSQL_ROOT_PASSWORD: rootpassword
      MYSQL_PASSWORD: password
      MYSQL_USER: inventoryuser
    volumes:
      - mysql_data:/var/lib/mysql
    networks:
      - inventory-network

volumes:
  mysql_data:

networks:
  inventory-network:
    driver: bridge
```

## 🔒 SSL Certificate (Let's Encrypt)

```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx -y

# Generate certificate
sudo certbot --nginx -d your-domain.com

# Auto-renewal
sudo crontab -e
# Add: 0 12 * * * /usr/bin/certbot renew --quiet
```

## 📊 Monitoring & Maintenance

### Log Monitoring
```bash
# Laravel logs
tail -f storage/logs/laravel.log

# Nginx logs
tail -f /var/log/nginx/error.log
tail -f /var/log/nginx/access.log

# PHP-FPM logs
tail -f /var/log/php8.2-fpm.log
```

### Backup Database
```bash
# Create backup script
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u inventoryuser -p inventoryfifoyms > backup_$DATE.sql
```

### Performance Optimization
```bash
# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 🆘 Troubleshooting

### Common Issues
1. **Permission Error**: `sudo chown -R www-data:www-data storage bootstrap/cache`
2. **Database Connection**: Check `.env` database credentials
3. **500 Error**: Check `storage/logs/laravel.log`
4. **CSRF Token**: Clear browser cache and cookies

### Health Check
```bash
# Check PHP version
php -v

# Check Laravel installation
php artisan --version

# Check database connection
php artisan tinker
>>> DB::connection()->getPdo();
```

---

📞 **Support**: Jika mengalami masalah deployment, silakan buat issue di repository GitHub.