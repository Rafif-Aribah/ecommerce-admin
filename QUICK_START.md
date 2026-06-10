# ⚡ QUICK START - COMMAND REFERENCE

## 🚀 Setup Cepat (Copy-Paste Commands)

### 1️⃣ Install Dependencies
```bash
cd d:\Codes\WebApp\ecommerce-admin2
composer install
npm install
```

### 2️⃣ Generate App Key (if needed)
```bash
php artisan key:generate
```

### 3️⃣ Create Database (via MySQL CLI or phpMyAdmin)
**MySQL CLI:**
```sql
mysql -u root -p
-- Enter password: 1234568
CREATE DATABASE IF NOT EXISTS ecommerce_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**Or using phpMyAdmin:**
- Klik "New" → Enter "ecommerce_db" → Create

### 4️⃣ Run Migrations & Seed Data
```bash
php artisan migrate:fresh --seed
```

### 5️⃣ Build Assets
```bash
npm run build
```

### 6️⃣ Start Server
```bash
php artisan serve
```

**Server URL**: http://localhost:8000

---

## 🔐 Login Details

| Field | Value |
|-------|-------|
| **Email** | admin@ecommerce.com |
| **Password** | password123 |
| **Role** | Admin |

---

## 📌 Important URLs

| Path | URL |
|------|-----|
| **Login** | http://localhost:8000/login |
| **Dashboard** | http://localhost:8000/admin/dashboard |
| **Products** | http://localhost:8000/admin/products |
| **Categories** | http://localhost:8000/admin/categories |

---

## 🆘 Troubleshooting Commands

### Fix permissions
```bash
chmod -R 775 storage bootstrap/cache
```

### Clear all cache
```bash
php artisan optimize:clear
```

### Reset database
```bash
php artisan migrate:reset
php artisan migrate:fresh --seed
```

### Check migrations status
```bash
php artisan migrate:status
```

### View all routes
```bash
php artisan route:list
```

### Open Laravel Tinker (PHP REPL)
```bash
php artisan tinker
```

---

## 📁 Quick File Reference

- **Routes**: `routes/web.php`
- **Auth**: `app/Http/Controllers/Auth/AuthController.php`
- **Admin Controllers**: `app/Http/Controllers/Admin/`
- **Views**: `resources/views/`
- **Models**: `app/Models/`
- **Config**: `.env` (database config)

---

## ✅ Success Checklist

- [ ] PHP 8.2 installed
- [ ] Composer installed
- [ ] npm installed
- [ ] MySQL running
- [ ] Database created
- [ ] Dependencies installed
- [ ] Migrations ran successfully
- [ ] Server started on port 8000
- [ ] Can login with admin@ecommerce.com
- [ ] Dashboard displays data

---

**All files are ready! Just follow the steps above.** ✨
