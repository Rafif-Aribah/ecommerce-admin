# 📚 REST API Documentation

## Base URL
```
http://localhost:8000/api/v1
```

## Response Format
Semua response dalam format JSON dengan struktur:
```json
{
    "success": true/false,
    "message": "optional message",
    "data": {}
}
```

---

## 🔐 Authentication Routes

### Register User
```
POST /auth/register
Content-Type: application/json

Body:
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}

Response: 201 Created
{
    "success": true,
    "message": "Registrasi berhasil! Silahkan login",
    "data": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com"
    }
}
```

### Login User
```
POST /auth/login
Content-Type: application/json

Body:
{
    "email": "john@example.com",
    "password": "password123"
}

Response: 200 OK
{
    "success": true,
    "message": "Login berhasil",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "role": "user"
        }
    }
}
```

### Check Login Status
```
GET /auth/check

Response: 200 OK (if logged in)
{
    "success": true,
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "role": "user"
        }
    }
}

Response: 401 Unauthorized (if not logged in)
{
    "success": false,
    "message": "Tidak ada user yang login"
}
```

### Get Current User Profile
```
GET /auth/profile
Authorization: Bearer YOUR_TOKEN (atau via session)

Response: 200 OK
{
    "success": true,
    "data": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "created_at": "2026-06-10T00:00:00.000000Z"
    }
}
```

### Update Profile
```
PUT /auth/profile
Content-Type: application/json
Authorization: Bearer YOUR_TOKEN (atau via session)

Body (optional):
{
    "name": "Jane Doe",
    "email": "jane@example.com"
}

Response: 200 OK
{
    "success": true,
    "message": "Profil berhasil diperbarui",
    "data": { ... }
}
```

### Change Password
```
POST /auth/change-password
Content-Type: application/json
Authorization: Bearer YOUR_TOKEN (atau via session)

Body:
{
    "current_password": "password123",
    "new_password": "newpassword456",
    "new_password_confirmation": "newpassword456"
}

Response: 200 OK
{
    "success": true,
    "message": "Password berhasil diubah"
}
```

### Logout
```
POST /auth/logout
Authorization: Bearer YOUR_TOKEN (atau via session)

Response: 200 OK
{
    "success": true,
    "message": "Logout berhasil"
}
```

---

## 📦 Product Routes

### Get All Products (Paginated)
```
GET /products
Query Parameters:
  - per_page: 15 (default)
  - category: category_id (optional)
  - search: "search query" (optional)

Response: 200 OK
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "ASUS ROG Gaming Laptop",
            "slug": "asus-rog-gaming-laptop",
            "description": "...",
            "category_id": 1,
            "price": 25000000,
            "cost_price": 20000000,
            "stock": 5,
            "sku": "ASUS-ROG-001",
            "is_active": true,
            "views_count": 42,
            "created_at": "...",
            "updated_at": "..."
        }
    ],
    "pagination": {
        "current_page": 1,
        "total": 50,
        "per_page": 15,
        "last_page": 4,
        "next_page_url": "...",
        "prev_page_url": null
    }
}
```

### Get Single Product
```
GET /products/{id}

Response: 200 OK
{
    "success": true,
    "data": {
        "id": 1,
        "name": "ASUS ROG Gaming Laptop",
        ...
    }
}

Note: Akan increment views_count
```

### Get Products by Category
```
GET /products/category/{categoryId}

Response: 200 OK
{
    "success": true,
    "category": {
        "id": 1,
        "name": "Laptop & PC",
        "slug": "laptop-pc",
        "description": "..."
    },
    "data": [ ... products ... ]
}
```

### Search Products
```
GET /products/search/all?q=laptop

Query Parameters:
  - q: search query (min 2 characters)

Response: 200 OK
{
    "success": true,
    "query": "laptop",
    "count": 5,
    "data": [ ... products ... ]
}
```

### Get Top Products
```
GET /products/top-products/list?limit=10

Query Parameters:
  - limit: 10 (default)

Response: 200 OK
{
    "success": true,
    "data": [ ... products ... ]
}
```

### Get Low Stock Products
```
GET /products/low-stock/list

Response: 200 OK
{
    "success": true,
    "data": [
    {
        "id": 1,
        "name": "Product Name",
        "stock": 3,
        ...
    }
]
}
```

---

## 🏷️ Category Routes

### Get All Categories
```
GET /categories

Response: 200 OK
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Laptop & PC",
            "slug": "laptop-pc",
            "description": "...",
            "image": null,
            "product_count": 5
        }
    ]
}
```

### Get Single Category with Products
```
GET /categories/{id}

Response: 200 OK
{
    "success": true,
    "data": {
        "id": 1,
        "name": "Laptop & PC",
        "slug": "laptop-pc",
        "description": "...",
        "products": [ ... ]
    }
}
```

---

## 🛒 Order Routes (Authentication Required)

### Get User's Orders
```
GET /orders
Authorization: Bearer YOUR_TOKEN (atau via session)

Response: 200 OK
{
    "success": true,
    "data": [
        {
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
            "notes": "...",
            "ordered_at": "2026-06-10T12:05:34.000000Z",
            "items": [
                {
                    "id": 1,
                    "product_id": 1,
                    "quantity": 2,
                    "unit_price": 25000000,
                    "subtotal": 50000000,
                    "product": { ... }
                }
            ]
        }
    ]
}
```

### Get Order Detail
```
GET /orders/{orderNumber}
Authorization: Bearer YOUR_TOKEN (atau via session)

Response: 200 OK
{
    "success": true,
    "data": {
        "id": 1,
        "order_number": "ORD-20260610120534-8762",
        "status": "pending",
        "total_amount": 50000000,
        "items": [ ... ],
        "user": { ... }
    }
}
```

### Create Order
```
POST /orders
Content-Type: application/json
Authorization: Bearer YOUR_TOKEN (atau via session)

Body:
{
    "items": [
        {
            "product_id": 1,
            "quantity": 2
        },
        {
            "product_id": 3,
            "quantity": 1
        }
    ],
    "shipping_address": "Jl. Sudirman No. 123, Jakarta",
    "phone_number": "08123456789",
    "notes": "Tolong dikemas dengan baik",
    "discount_amount": 0,
    "shipping_cost": 25000
}

Response: 201 Created
{
    "success": true,
    "message": "Order berhasil dibuat",
    "data": {
        "id": 1,
        "order_number": "ORD-20260610120534-8762",
        "status": "pending",
        "final_amount": 50025000,
        "items": [ ... ]
    }
}

Note: Stok produk otomatis berkurang sesuai quantity
```

### Cancel Order
```
POST /orders/{orderNumber}/cancel
Authorization: Bearer YOUR_TOKEN (atau via session)

Response: 200 OK
{
    "success": true,
    "message": "Order berhasil dibatalkan",
    "data": {
        "id": 1,
        "order_number": "ORD-20260610120534-8762",
        "status": "cancelled"
    }
}

Note: 
- Hanya bisa dibatalkan jika status 'pending' atau 'confirmed'
- Stok produk otomatis dikembalikan
```

### Get Order Statistics
```
GET /orders/statistics/summary
Authorization: Bearer YOUR_TOKEN (atau via session)

Response: 200 OK
{
    "success": true,
    "data": {
        "total_orders": 10,
        "pending_orders": 2,
        "confirmed_orders": 3,
        "shipped_orders": 2,
        "delivered_orders": 3,
        "cancelled_orders": 0,
        "total_spent": 500250000,
        "total_items_purchased": 25
    }
}
```

---

## 👨‍💼 Admin-Only Routes

### Get All Orders (Admin)
```
GET /admin/orders
Authorization: Bearer ADMIN_TOKEN
Query Parameters:
  - status: pending|confirmed|shipped|delivered|cancelled (optional)
  - per_page: 15 (default)

Response: 200 OK
{
    "success": true,
    "data": [
        {
            "id": 1,
            "order_number": "ORD-...",
            "status": "pending",
            "user": { id, name, email },
            "items": [ ... ]
        }
    ],
    "pagination": { ... }
}
```

### Update Order Status (Admin)
```
PUT /admin/orders/{orderNumber}/status
Authorization: Bearer ADMIN_TOKEN
Content-Type: application/json

Body:
{
    "status": "confirmed|shipped|delivered|cancelled"
}

Response: 200 OK
{
    "success": true,
    "message": "Status order berhasil diubah",
    "data": {
        "id": 1,
        "order_number": "ORD-...",
        "status": "confirmed"
    }
}
```

---

## ⚠️ Error Responses

### 400 Bad Request
```json
{
    "success": false,
    "message": "Validation error or invalid request"
}
```

### 401 Unauthorized
```json
{
    "success": false,
    "message": "Anda harus login terlebih dahulu"
}
```

### 403 Forbidden
```json
{
    "success": false,
    "message": "Unauthorized - Admin only"
}
```

### 404 Not Found
```json
{
    "success": false,
    "message": "Resource not found"
}
```

### 500 Internal Server Error
```json
{
    "success": false,
    "message": "Server error message"
}
```

---

## 🧪 Testing dengan Postman

### Collection Setup

1. **Create Environment Variable:**
   - base_url: `http://localhost:8000/api/v1`
   - token: (akan di-set otomatis setelah login)
   - order_number: (akan di-set otomatis setelah create order)

2. **Pre-request Script untuk Login:**
   ```javascript
   // Jalankan login request terlebih dahulu
   // Maka token akan di-set otomatis
   ```

3. **Auth Header:**
   ```
   Authorization: Bearer {{token}}
   ```

---

## 📝 Notes untuk Vue.js Frontend

### Axios Setup
```javascript
// main.js atau config file
import axios from 'axios'

const api = axios.create({
    baseURL: 'http://localhost:8000/api/v1',
    withCredentials: true, // untuk session-based auth
})

// Add auth token jika ada (untuk token-based auth)
api.interceptors.request.use(config => {
    const token = localStorage.getItem('auth_token')
    if (token) {
        config.headers.Authorization = `Bearer ${token}`
    }
    return config
})

export default api
```

### Usage Example
```vue
<script setup>
import api from '@/api'

// Get products
const getProducts = async () => {
    try {
        const response = await api.get('/products')
        console.log(response.data)
    } catch (error) {
        console.error(error.response.data)
    }
}

// Create order
const createOrder = async () => {
    try {
        const response = await api.post('/orders', {
            items: [ ... ],
            shipping_address: '...',
            phone_number: '...'
        })
        console.log(response.data)
    } catch (error) {
        console.error(error.response.data)
    }
}
</script>
```

---

## 🔄 Session-Based vs Token-Based Auth

API ini support keduanya:

1. **Session-Based (Default untuk Browser)**
   - Cookie otomatis di-send dengan setiap request
   - Login/Logout via form
   - Lebih simple untuk front-end di domain yang sama

2. **Token-Based (untuk Mobile/External)**
   - API return token di login response
   - Client simpan token dan kirim di Authorization header
   - Perlu Sanctum setup (sudah terinclude di Laravel)

Untuk demo sekarang, gunakan session-based (lebih simple dengan Vue).

---

**API Ready untuk digunakan oleh Vue Front-End! 🚀**
