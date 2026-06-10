# 🚀 REST API - Quick Reference

## API Base URL
```
http://localhost:8000/api/v1
```

## 🎯 API Features

### ✅ Public Endpoints (No Auth)
- 📦 Get all products (with pagination, search, filter)
- 📦 Get single product detail
- 🏷️ Get all categories
- 🏷️ Get category with products
- 🔍 Search products
- ⭐ Get top products
- ⚠️ Get low stock products
- 👤 Register user
- 🔓 Login user
- ✓ Check login status

### ✅ Protected Endpoints (Auth Required)
- 👤 Get user profile
- 👤 Update profile
- 🔐 Change password
- 🔐 Logout
- 🛒 Create order
- 🛒 Get user's orders
- 🛒 Get order details
- ❌ Cancel order
- 📊 Get order statistics

### ✅ Admin Endpoints (Admin Only)
- 📋 Get all orders
- 📊 Update order status

---

## 📌 Key Endpoints

### Products
```
GET    /products                    List all products
GET    /products/{id}               Get product detail
GET    /products/search/all?q=...   Search products
GET    /products/top-products/list  Get top products
GET    /products/low-stock/list     Get low stock
GET    /products/category/{id}      Get by category
```

### Categories
```
GET    /categories                  List all categories
GET    /categories/{id}             Get category detail
```

### Authentication
```
POST   /auth/register               Register user
POST   /auth/login                  Login user
GET    /auth/check                  Check login status
GET    /auth/profile                Get profile (protected)
PUT    /auth/profile                Update profile (protected)
POST   /auth/change-password        Change password (protected)
POST   /auth/logout                 Logout (protected)
```

### Orders
```
POST   /orders                      Create order (protected)
GET    /orders                      Get user orders (protected)
GET    /orders/{orderNumber}        Get order detail (protected)
POST   /orders/{orderNumber}/cancel Cancel order (protected)
GET    /orders/statistics/summary   Get statistics (protected)
```

### Admin
```
GET    /admin/orders                Get all orders (admin only)
PUT    /admin/orders/{orderNumber}/status Update order status (admin only)
```

---

## 📊 Database Tables

### Orders Table
- id (Primary Key)
- user_id (Foreign Key → users)
- order_number (Unique)
- status (enum: pending, confirmed, shipped, delivered, cancelled)
- total_amount (decimal)
- discount_amount (decimal)
- shipping_cost (decimal)
- final_amount (decimal)
- shipping_address (text)
- phone_number (string)
- notes (text)
- ordered_at, shipped_at, delivered_at (timestamps)
- timestamps (created_at, updated_at)
- soft_deletes (deleted_at)

### Order Items Table
- id (Primary Key)
- order_id (Foreign Key → orders)
- product_id (Foreign Key → products)
- quantity (integer)
- unit_price (decimal)
- subtotal (decimal)
- timestamps

---

## 🧪 Testing API

### 1. Register & Login
```bash
# Register
curl -X POST http://localhost:8000/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'

# Login
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

### 2. Get Products
```bash
# List all
curl http://localhost:8000/api/v1/products

# With pagination
curl http://localhost:8000/api/v1/products?per_page=10&page=1

# By category
curl http://localhost:8000/api/v1/products?category=1

# Search
curl http://localhost:8000/api/v1/products/search/all?q=laptop
```

### 3. Create Order (Protected)
```bash
curl -X POST http://localhost:8000/api/v1/orders \
  -H "Content-Type: application/json" \
  -b cookies.txt \
  -d '{
    "items": [
      {"product_id": 1, "quantity": 2},
      {"product_id": 3, "quantity": 1}
    ],
    "shipping_address": "Jl. Sudirman No. 123",
    "phone_number": "08123456789",
    "shipping_cost": 25000
  }'
```

---

## 📋 Sample Order Response

```json
{
  "success": true,
  "message": "Order berhasil dibuat",
  "data": {
    "id": 1,
    "user_id": 1,
    "order_number": "ORD-20260610120534-8762",
    "status": "pending",
    "total_amount": 50000000,
    "discount_amount": 0,
    "shipping_cost": 25000,
    "final_amount": 50025000,
    "shipping_address": "Jl. Sudirman No. 123",
    "phone_number": "08123456789",
    "notes": null,
    "ordered_at": "2026-06-10T12:05:34.000000Z",
    "items": [
      {
        "id": 1,
        "order_id": 1,
        "product_id": 1,
        "quantity": 2,
        "unit_price": 25000000,
        "subtotal": 50000000,
        "product": {
          "id": 1,
          "name": "ASUS ROG Gaming Laptop",
          "sku": "ASUS-ROG-001",
          "price": 25000000,
          "stock": 3
        }
      }
    ]
  }
}
```

---

## 🔐 Authentication Methods

### Session-Based (For Browser/Vue SPA on Same Domain)
```javascript
// Frontend login
const response = await axios.post('/api/v1/auth/login', {
  email: 'user@example.com',
  password: 'password123'
})

// Cookie automatically sent with subsequent requests
const orders = await axios.get('/api/v1/orders')
```

### Token-Based (For Mobile/External)
```javascript
// Login dan save token
const response = await axios.post('/api/v1/auth/login', {...})
localStorage.setItem('token', response.data.token)

// Use token in requests
const headers = { Authorization: `Bearer ${localStorage.getItem('token')}` }
const orders = await axios.get('/api/v1/orders', { headers })
```

---

## ✨ Features Summary

✅ User authentication (Register, Login, Logout)
✅ Product management (CRUD via Web, Read via API)
✅ Category management
✅ Order creation with automatic stock management
✅ Order tracking (status updates)
✅ User order history
✅ Admin order management
✅ User profile management
✅ Password change
✅ Search & filtering
✅ Pagination
✅ Soft deletes
✅ Comprehensive validation
✅ Error handling
✅ Response standardization

---

## 🚀 Ready for Vue.js Frontend!

Semua API endpoint sudah siap digunakan oleh Vue.js front-end Anda. Dokumentasi lengkap ada di **API_DOCUMENTATION.md**

Happy Coding! 🎉
