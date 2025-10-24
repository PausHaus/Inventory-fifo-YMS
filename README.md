# 📦 Inventory FIFO System

Sistem manajemen inventori menggunakan metode FIFO (First In, First Out) yang dibangun dengan Laravel. Aplikasi ini memungkinkan pengelolaan stok barang dengan prinsip FIFO untuk memastikan barang yang masuk pertama kali akan keluar terlebih dahulu.

## 🚀 Fitur Utama

- **Manajemen Barang**: CRUD barang dengan informasi lengkap
- **Barang Masuk**: Pencatatan barang masuk dengan batch tracking
- **Barang Keluar**: Pengeluaran barang otomatis menggunakan metode FIFO
- **Manajemen Supplier**: Kelola data supplier
- **Manajemen Pelanggan**: Kelola data pelanggan
- **Laporan Stok**: Monitoring stok real-time
- **User Management**: Sistem autentikasi dan otorisasi

## 🛠️ Teknologi yang Digunakan

- **Backend**: Laravel 11.x
- **Database**: MySQL
- **Frontend**: Blade Templates, Bootstrap
- **Authentication**: Laravel Breeze
- **Export**: Laravel Excel

## 📋 Persyaratan Sistem

- PHP >= 8.2
- Composer
- MySQL >= 8.0
- Node.js & NPM

## 🔧 Instalasi

### 1. Clone Repository
```bash
git clone https://github.com/username/inventoryfiforidho.git
cd inventoryfiforidho
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Configuration
Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventoryfifoyms
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Database Migration & Seeding
```bash
php artisan migrate
php artisan db:seed
```

### 6. Build Assets
```bash
npm run dev
# atau untuk production
npm run build
```

### 7. Start Development Server
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## 👤 Default Login

Setelah menjalankan seeder, gunakan akun berikut untuk login:
- **Email**: admin@example.com
- **Password**: password

## 📱 Cara Penggunaan

### Manajemen Barang
1. Login ke sistem
2. Navigasi ke menu "Barang"
3. Tambah, edit, atau hapus data barang

### Barang Masuk
1. Pilih menu "Barang Masuk"
2. Pilih supplier dan barang
3. Masukkan jumlah dan tanggal masuk
4. Sistem akan mencatat batch secara otomatis

### Barang Keluar
1. Pilih menu "Barang Keluar"
2. Pilih pelanggan dan barang
3. Masukkan jumlah keluar
4. Sistem akan mengeluarkan stock menggunakan metode FIFO

## 🚀 Deployment

### Deployment ke Hosting Shared
1. Upload semua file kecuali folder `public`
2. Upload isi folder `public` ke document root
3. Edit file `index.php` di document root untuk path yang benar
4. Buat database dan import file `inventorylifo.sql`
5. Konfigurasi file `.env` sesuai hosting

### Deployment ke VPS
1. Clone repository
2. Install dependencies
3. Setup web server (Apache/Nginx)
4. Konfigurasi SSL certificate
5. Setup database
6. Jalankan migration dan seeder

## 🤝 Kontribusi

1. Fork repository ini
2. Buat branch fitur baru (`git checkout -b fitur-baru`)
3. Commit perubahan (`git commit -am 'Tambah fitur baru'`)
4. Push ke branch (`git push origin fitur-baru`)
5. Buat Pull Request

## 📞 Support

Jika Anda mengalami masalah atau memiliki pertanyaan, silakan:
1. Buat issue di GitHub repository
2. Contact developer: [email]

## 📄 Lisensi

Project ini menggunakan lisensi [MIT License](LICENSE).

## 📈 Roadmap

- [ ] API REST untuk mobile app
- [ ] Dashboard analytics
- [ ] Notifikasi stok minimum
- [ ] Multi-warehouse support
- [ ] Barcode scanning

---

Dibuat dengan ❤️ menggunakan Laravel
