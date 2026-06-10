# 🚀 PETUNJUK SETUP FINAL - Ecommerce Admin System

## ⚠️ PENTING: Persiapan Awal

Sebelum menjalankan perintah di bawah, pastikan:

### 1. ✅ MySQL Server Sudah Berjalan

**Windows - XAMPP:**
```
Buka XAMPP Control Panel → Start Apache + MySQL
```

**Windows - WAMP:**
```
Buka WAMP → Klik icon WampServer → Pastikan warna hijau
```

**Windows - Standalone MySQL:**
```
Services → Cari MySQL → Start
```

**Verifikasi:**
```powershell
mysql -u root -p
# Masukkan password (1234568 sesuai .env)
# Jika berhasil, exit dengan: exit
```

### 2. ✅ Database Sudah Dibuat

**Buat database (jika belum ada):**
```powershell
mysql -u root -p1234568 -e "CREATE DATABASE IF NOT EXISTS ecommerce_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

## 📋 Langkah-Langkah Setup

### Step 1: Install Dependencies

```powershell
cd d:\Codes\WebApp\ecommerce-admin2
composer install
npm install
```

**Expected Output:**
```
Loading composer repositories...
Installing dependencies...
✓ Packages installed successfully
```

### Step 2: Generate Application Key

```powershell
php artisan key:generate
```

**Expected Output:**
```
Application key set successfully.
```

### Step 3: Run Migrations (Create Database Tables)

```powershell
php artisan migrate:fresh --seed
```

**Ini akan:**
- Drop semua table lama (jika ada)
- Buat table users, categories, products, sessions, dll
- Populate dengan data sample otomatis

**Expected Output:**
```
Dropped all tables successfully
Migration table created successfully
Migrations ran successfully

Seeding database...
UserSeeder .......................................................
CategorySeeder ...................................................
ProductSeeder .....................................................
Database seeding completed successfully.
```

### Step 4: Build Frontend Assets

```powershell
npm run build
```

**Expected Output:**
```
vite v... building for production...
✓ x files transformed. (xxx ms)
dist/assets/... (xx.xx KiB)
✓ build complete in xxxx ms
```

## 🚀 Menjalankan Aplikasi

### Development Server

```powershell
php artisan serve
```

**Output:**
```
Laravel development server started: http://127.0.0.1:8000
```

Buka browser: **http://localhost:8000**

### Development dengan Auto-Reload (Optional)

Terminal 1 - Server:
```powershell
php artisan serve
```

Terminal 2 - Frontend Watcher:
```powershell
npm run dev
```

## 🔐 LOGIN CREDENTIALS

### Admin Account (Full Access)
```
Email: admin@ecommerce.com
Password: password123
```

### Regular User (No Admin Access)
```
Email: user@ecommerce.com
Password: password123
```

## 📊 Data yang Sudah Tersedia

### Database Contents:

**Pengguna:**
- ✅ 1 Admin user
- ✅ 1 Regular user

**Kategori (6):**
1. Laptop & PC
2. Power Supply
3. Komponen PC
4. Aksesoris Komputer
5. Filament & Material
6. Cooling System

**Produk (10+):**
- ASUS ROG Gaming Laptop
- Desktop PC Gaming High End
- Corsair RM1200x GOLD PSU
- Seasonic Focus Plus 850W
- Intel Core i9-13900K
- NVIDIA RTX 4090 24GB
- Corsair DDR5 RAM 32GB
- Monitor Gaming 4K 144Hz
- Logitech G PRO X2 Headset
- Filament PLA 1kg
- NZXT Kraken X73 Liquid Cooler

## 🎯 Fitur yang Bisa Anda Gunakan

### Dashboard Admin
```
URL: http://localhost:8000/admin/dashboard
```
- Statistik sistem
- Total produk, kategori, user
- Stok produk rendah
- Produk terbaru & top produk
- Quick actions

### Manajemen Produk
```
URL: http://localhost:8000/admin/products
```
- ✓ Lihat semua produk (dengan pagination)
- ✓ Tambah produk baru
- ✓ Edit produk existing
- ✓ Hapus produk

### Manajemen Kategori
```
URL: http://localhost:8000/admin/categories
```
- ✓ Lihat semua kategori
- ✓ Tambah kategori baru
- ✓ Edit kategori
- ✓ Hapus kategori (dengan validasi)

### Authentication
- ✓ Login dengan email & password
- ✓ Logout
- ✓ Session management
- ✓ Role-based access control

## 🐛 Troubleshooting

### Error: "Access denied for user 'root'@'localhost'"

**Solusi:**
```powershell
# 1. Pastikan MySQL running
# 2. Check password di .env
# 3. Test koneksi manual:
mysql -u root -p
# Enter password: 1234568
```

### Error: "No such file or directory"

**Solusi:**
```powershell
# Pastikan directory benar:
cd d:\Codes\WebApp\ecommerce-admin2
ls  # Harus ada file artisan
```

### Error: "SQLSTATE[HY000]: General error: 1030"

**Solusi:**
```powershell
# Reset database:
php artisan migrate:reset
php artisan migrate:fresh --seed
```

### Error: "Class 'App\Models\Product' not found"

**Solusi:**
```powershell
# Regenerate autoloader:
composer dump-autoload
php artisan optimize:clear
```

### Port 8000 Sudah Dipakai

**Solusi:**
```powershell
# Gunakan port berbeda:
php artisan serve --port=8001
```

## 📁 File Structure yang Dibuat

```
ecommerce-admin2/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   └── AuthController.php
│   │   │   └── Admin/
│   │   │       ├── DashboardController.php
│   │   │       ├── ProductController.php
│   │   │       └── CategoryController.php
│   │   └── Middleware/
│   │       └── IsAdmin.php
│   └── Models/
│       ├── User.php (updated)
│       ├── Product.php (new)
│       └── Category.php (new)
│
├── database/
│   ├── migrations/
│   │   ├── *_create_users_table.php (updated)
│   │   ├── *_create_categories_table.php (new)
│   │   └── *_create_products_table.php (new)
│   └── seeders/
│       ├── DatabaseSeeder.php (updated)
│       ├── UserSeeder.php (new)
│       ├── CategorySeeder.php (new)
│       └── ProductSeeder.php (new)
│
├── resources/
│   └── views/
│       ├── auth/
│       │   └── login.blade.php (new)
│       └── admin/
│           ├── layout.blade.php (new)
│           ├── dashboard.blade.php (new)
│           ├── products/
│           │   ├── index.blade.php
│           │   ├── create.blade.php
│           │   └── edit.blade.php
│           └── categories/
│               ├── index.blade.php
│               ├── create.blade.php
│               └── edit.blade.php
│
├── routes/
│   └── web.php (updated)
│
├── bootstrap/
│   └── app.php (updated)
│
└── ADMIN_SETUP.md (dokumentasi lengkap)
```

## ✨ Fitur Security

✅ Password Hashing (bcrypt)
✅ CSRF Protection
✅ SQL Injection Prevention
✅ XSS Protection
✅ Role-Based Access Control
✅ Session Validation
✅ Input Validation

## 🎨 UI/UX Features

✅ Modern Responsive Design
✅ Gradient Sidebar
✅ Clean Admin Dashboard
✅ Form Validation
✅ Alert Messages (Success/Error)
✅ Loading Indicators
✅ Mobile Friendly
✅ Professional Color Scheme

## 📞 Quick Reference

### Artisan Commands Penting

```powershell
# Lihat semua routes
php artisan route:list

# Buka database via Tinker
php artisan tinker

# Clear semua cache
php artisan optimize:clear

# Lihat model relationships
php artisan model:show Product

# Generate migration baru
php artisan make:migration create_table_name
```

## 🎓 Learning Resources

Untuk mempelajari lebih lanjut:
- Laravel Documentation: https://laravel.com/docs
- Blade Templating: https://laravel.com/docs/blade
- Eloquent ORM: https://laravel.com/docs/eloquent
- Migrations: https://laravel.com/docs/migrations

## ✅ Checklist Sebelum Production

- [ ] Change admin password
- [ ] Update .env APP_DEBUG to false
- [ ] Setup proper logging
- [ ] Configure email service
- [ ] Setup backups
- [ ] SSL certificate
- [ ] Proper file permissions
- [ ] Database backups

---

**Status**: ✅ Ready to Deploy
**Version**: 1.0.0
**Last Updated**: 2026-06-10
