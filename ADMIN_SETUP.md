# 🛒 Ecommerce Admin System

Sistem Admin Ecommerce profesional untuk mengelola penjualan komputer, laptop, dan aksesoris terkait.

## 🚀 Fitur Utama

- ✅ **Authentication System** - Login/Logout dengan role-based access control
- ✅ **Dashboard** - Analytics dan overview sistem
- ✅ **Manajemen Produk** - CRUD lengkap untuk produk
- ✅ **Manajemen Kategori** - Organize produk berdasarkan kategori
- ✅ **Role-Based Access** - Hanya admin yang bisa akses
- ✅ **Responsive Design** - Tampilan modern dengan Tailwind CSS
- ✅ **Database Ready** - MySQL dengan struktur lengkap

## 📋 Spesifikasi Teknis

- **Framework**: Laravel 12
- **Database**: MySQL
- **Frontend**: Tailwind CSS + Blade
- **Authentication**: Laravel Built-in Auth
- **Database Seeding**: Pre-populated dengan data sample

## 🔧 Instalasi & Setup

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Generate App Key (jika belum)
```bash
php artisan key:generate
```

### 3. Jalankan Migrations
```bash
php artisan migrate
```

### 4. Seed Database
```bash
php artisan db:seed
```

### 5. Build Assets
```bash
npm run build
```

## 🚀 Menjalankan Aplikasi

```bash
php artisan serve
```

Aplikasi akan berjalan di: http://localhost:8000

## 🔐 Akun Demo

### Admin Account
- **Email**: admin@ecommerce.com
- **Password**: password123
- **Role**: Admin (Akses penuh ke panel admin)

### User Account (untuk test)
- **Email**: user@ecommerce.com
- **Password**: password123
- **Role**: User (Tidak bisa akses admin panel)

## 📁 Struktur Direktori

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/AuthController.php        # Login/Logout
│   │   └── Admin/
│   │       ├── DashboardController.php    # Dashboard
│   │       ├── ProductController.php      # Kelola Produk
│   │       └── CategoryController.php     # Kelola Kategori
│   └── Middleware/
│       └── IsAdmin.php                    # Admin Authentication
├── Models/
│   ├── User.php
│   ├── Product.php
│   └── Category.php
resources/
├── views/
│   ├── auth/
│   │   └── login.blade.php               # Login Page
│   └── admin/
│       ├── layout.blade.php              # Admin Layout
│       ├── dashboard.blade.php           # Dashboard
│       ├── products/                     # Product Views
│       └── categories/                   # Category Views
database/
├── migrations/
│   ├── *_create_users_table.php
│   ├── *_create_categories_table.php
│   └── *_create_products_table.php
└── seeders/
    ├── DatabaseSeeder.php
    ├── UserSeeder.php
    ├── CategorySeeder.php
    └── ProductSeeder.php
routes/
└── web.php                               # Routes Definition
```

## 📊 Database Schema

### Users Table
- id (Primary Key)
- name
- email (Unique)
- password
- role (admin / user)
- email_verified_at
- remember_token
- timestamps

### Categories Table
- id (Primary Key)
- name
- slug
- description
- image (nullable)
- is_active
- timestamps

### Products Table
- id (Primary Key)
- name
- slug
- description
- category_id (Foreign Key)
- price
- cost_price (nullable)
- stock
- sku (Unique)
- image (nullable)
- is_active
- views_count
- timestamps
- soft_deletes

## 🎯 Fitur Admin Panel

### Dashboard
- Overview statistik sistem
- Total produk, kategori, user, admin
- Produk dengan stok rendah
- Produk terbaru
- Produk paling populer
- Quick actions

### Manajemen Produk
- List semua produk dengan pagination
- Tambah produk baru
- Edit produk
- Hapus produk
- Filter berdasarkan kategori
- Tampilkan stok rendah dengan warning

### Manajemen Kategori
- List kategori
- Tambah kategori baru
- Edit kategori
- Hapus kategori (dengan validasi)
- Informasi jumlah produk per kategori

### Security
- Middleware IsAdmin untuk proteksi route
- Role-based access control
- CSRF Protection
- Session management
- Password hashing

## 🛠️ Teknologi yang Digunakan

### Backend
- PHP 8.2+
- Laravel 12
- MySQL 5.7+

### Frontend
- HTML5
- CSS3 (Custom + Tailwind CSS)
- JavaScript (Vanilla)
- Blade Templating

### Tools
- Composer (PHP Package Manager)
- NPM (Node Package Manager)
- Vite (Build Tool)

## 📝 Catatan Pengembangan

### Sample Data
Database sudah pre-populated dengan:
- 6 Kategori (Laptop & PC, Power Supply, Komponen PC, dll)
- 10+ Produk dengan harga dan spesifikasi detail
- 2 User account (1 Admin, 1 User)

### Produk yang Tersedia
1. **Laptop Gaming** - ASUS ROG, Desktop PC Gaming
2. **Power Supply** - Corsair RM1200x, Seasonic Focus Plus
3. **Komponen** - Intel i9, RTX 4090, DDR5 RAM
4. **Aksesoris** - Monitor 4K, Headset Gaming
5. **Filament** - PLA 3D Printer
6. **Cooling** - Liquid Cooler

## 🔒 Security Best Practices

✅ Password hashing dengan bcrypt
✅ CSRF token pada semua form
✅ SQL Injection protection (Query Builder)
✅ XSS protection (Blade escaping)
✅ Role-based authorization
✅ Session validation
✅ Input validation

## 📱 Responsive Design

Admin panel telah dioptimalkan untuk:
- Desktop (1920px+)
- Tablet (768px - 1024px)
- Mobile (480px - 767px)

## 🚀 Tips & Trik

### Menambah Produk Baru
1. Login sebagai admin
2. Klik menu "Produk"
3. Klik "Tambah Produk Baru"
4. Isi form lengkap
5. Submit

### Menambah Kategori
1. Login sebagai admin
2. Klik menu "Kategori"
3. Klik "Tambah Kategori Baru"
4. Isi form
5. Submit

### Membuat Admin Baru
```bash
php artisan tinker
>>> App\Models\User::create([
>>>     'name' => 'Admin Baru',
>>>     'email' => 'admin2@ecommerce.com',
>>>     'password' => Hash::make('password'),
>>>     'role' => 'admin'
>>> ])
```

## 🐛 Troubleshooting

### Migrasi Error
```bash
php artisan migrate:refresh
php artisan db:seed
```

### Database Connection Error
- Pastikan MySQL sudah running
- Cek konfigurasi di .env file
- Verify DB_HOST, DB_PORT, DB_DATABASE

### Permission Error
```bash
chmod -R 775 storage bootstrap/cache
```

## 📞 Support

Untuk bantuan lebih lanjut, silakan cek:
- Laravel Documentation: https://laravel.com/docs
- Tailwind CSS: https://tailwindcss.com/docs

---

**Created**: 2026
**Version**: 1.0.0
**Status**: Production Ready ✅
