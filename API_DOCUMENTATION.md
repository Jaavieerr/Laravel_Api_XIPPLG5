# 📘 DOKUMENTASI API SISTEM INVENTORY SEKOLAH

## Base URL
```
http://127.0.0.1:8000/api
```

---

## 🔐 AUTHENTICATION

### 1. REGISTER (Daftar Akun Baru)
**Method:** `POST`
**URL:** `/register`
**Headers:** 
```
Content-Type: application/json
```

**Request Body:**
```json
{
  "name": "Admin User",
  "email": "admin@example.com",
  "password": "password123",
  "role": "admin"
}
```
note: `role` harus salah satu dari: `admin` atau `petugas`

**Response (201):**
```json
{
  "status": true,
  "message": "Register Berhasil",
  "data": {
    "id": 1,
    "name": "Admin User",
    "email": "admin@example.com",
    "role": "admin",
    "created_at": "2026-03-13T11:26:46.000000Z",
    "updated_at": "2026-03-13T11:26:46.000000Z"
  }
}
```

---

### 2. LOGIN
**Method:** `POST`
**URL:** `/login`
**Headers:**
```
Content-Type: application/json
```

**Request Body:**
```json
{
  "email": "admin@example.com",
  "password": "password123"
}
```

**Response (200):**
```json
{
  "status": true,
  "message": "Login Berhasil",
  "access_token": "1|42CQHDKV3YKQgnWwTMuuA2K4rKIg46BAQIcte9Ps0cee6f8e",
  "token_type": "Bearer",
  "user": {
    "id": 1,
    "name": "Admin User",
    "email": "admin@example.com",
    "role": "admin",
    "created_at": "2026-03-13T11:26:46.000000Z"
  }
}
```

**SIMPAN TOKEN INI! Akan digunakan untuk semua request berikutnya.**

---

### 3. LOGOUT
**Method:** `POST`
**URL:** `/logout`
**Headers:**
```
Content-Type: application/json
Authorization: Bearer {TOKEN}
```

**Response (200):**
```json
{
  "status": true,
  "message": "Logout Berhasil"
}
```

---

## 📦 KATEGORI (CATEGORIES)

### 1. GET Semua Kategori
**Method:** `GET`
**URL:** `/categories`
**Headers:**
```
Authorization: Bearer {TOKEN}
```

**Response (200):**
```json
{
  "status": true,
  "message": "List Kategori",
  "data": [
    {
      "id": 1,
      "name": "Elektronik",
      "created_at": "2026-03-13T11:27:01.000000Z"
    }
  ]
}
```

---

### 2. POST Tambah Kategori
**Method:** `POST`
**URL:** `/categories`
**Headers:**
```
Content-Type: application/json
Authorization: Bearer {TOKEN}
```

**Request Body:**
```json
{
  "name": "Elektronik"
}
```

**Response (201):**
```json
{
  "status": true,
  "message": "Kategori berhasil dibuat",
  "data": {
    "id": 1,
    "name": "Elektronik",
    "created_at": "2026-03-13T11:27:01.000000Z"
  }
}
```

---

### 3. GET Detail Kategori
**Method:** `GET`
**URL:** `/categories/{id}`
**Headers:**
```
Authorization: Bearer {TOKEN}
```

**Response (200):**
```json
{
  "status": true,
  "data": {
    "id": 1,
    "name": "Elektronik",
    "created_at": "2026-03-13T11:27:01.000000Z"
  }
}
```

---

### 4. PUT Update Kategori
**Method:** `PUT`
**URL:** `/categories/{id}`
**Headers:**
```
Content-Type: application/json
Authorization: Bearer {TOKEN}
```

**Request Body:**
```json
{
  "name": "Elektronik Terbaru"
}
```

**Response (200):**
```json
{
  "status": true,
  "message": "Kategori berhasil diupdate",
  "data": { ... }
}
```

---

### 5. DELETE Hapus Kategori
**Method:** `DELETE`
**URL:** `/categories/{id}`
**Headers:**
```
Authorization: Bearer {TOKEN}
```

**Response (200):**
```json
{
  "status": true,
  "message": "Kategori berhasil dihapus"
}
```

---

## 📋 BARANG (ITEMS)

### 1. GET Semua Barang (dengan Pagination & Search)
**Method:** `GET`
**URL:** `/items?per_page=10&page=1&name=Laptop&category_id=1`
**Headers:**
```
Authorization: Bearer {TOKEN}
```

**Query Parameters:**
- `per_page`: Jumlah data per halaman (default: 10)
- `page`: Nomor halaman (default: 1)
- `name`: Cari berdasarkan nama barang (optional)
- `category_id`: Filter berdasarkan kategori (optional)

**Response (200):**
```json
{
  "status": true,
  "message": "Data Barang",
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "category_id": 1,
        "name": "Laptop Dell",
        "description": "Laptop untuk kantor",
        "quantity": 8,
        "image": null,
        "created_at": "2026-03-13T11:27:09.000000Z",
        "category": {
          "id": 1,
          "name": "Elektronik"
        }
      }
    ],
    "total": 1,
    "per_page": 10,
    "current_page": 1,
    "last_page": 1,
    "next_page_url": null
  }
}
```

---

### 2. POST Tambah Barang
**Method:** `POST`
**URL:** `/items`
**Headers:**
```
Content-Type: application/json
Authorization: Bearer {TOKEN}
```

**Request Body (Form Data atau JSON):**
```json
{
  "category_id": 1,
  "name": "Laptop Dell",
  "description": "Laptop untuk kantor",
  "quantity": 10,
  "image": "(FILE - optional)"
}
```

**Response (201):**
```json
{
  "status": true,
  "message": "Barang Berhasil Ditambahkan",
  "data": {
    "id": 1,
    "category_id": 1,
    "name": "Laptop Dell",
    "description": "Laptop untuk kantor",
    "quantity": 10,
    "image": null,
    "created_at": "2026-03-13T11:27:09.000000Z",
    "category": { ... }
  }
}
```

---

### 3. GET Detail Barang
**Method:** `GET`
**URL:** `/items/{id}`
**Headers:**
```
Authorization: Bearer {TOKEN}
```

**Response (200):**
```json
{
  "status": true,
  "message": "Detail Barang",
  "data": { ... }
}
```

---

### 4. PUT Update Barang
**Method:** `PUT`
**URL:** `/items/{id}`
**Headers:**
```
Content-Type: application/json
Authorization: Bearer {TOKEN}
```

**Request Body:**
```json
{
  "category_id": 1,
  "name": "Laptop Dell Updated",
  "description": "Deskripsi baru",
  "quantity": 15
}
```

**Response (200):**
```json
{
  "status": true,
  "message": "Barang Berhasil Diupdate",
  "data": { ... }
}
```

---

### 5. DELETE Hapus Barang
**Method:** `DELETE`
**URL:** `/items/{id}`
**Headers:**
```
Authorization: Bearer {TOKEN}
```

**Response (200):**
```json
{
  "status": true,
  "message": "Barang Berhasil Dihapus"
}
```

---

## 📤 TRANSAKSI (PEMINJAMAN/PENGEMBALIAN)

### 1. GET Semua Transaksi (dengan Pagination & Filter)
**Method:** `GET`
**URL:** `/transactions?per_page=10&page=1&transaction_type=borrowing&user_name=Admin`
**Headers:**
```
Authorization: Bearer {TOKEN}
```

**Query Parameters:**
- `per_page`: Jumlah data per halaman (default: 10)
- `page`: Nomor halaman
- `transaction_type`: Filter `borrowing` atau `returning` (optional)
- `user_name`: Cari berdasarkan nama user (optional)

**Response (200):**
```json
{
  "status": true,
  "message": "Data Transaksi",
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "user_id": 1,
        "item_id": 1,
        "transaction_type": "borrowing",
        "quantity": 2,
        "notes": "Peminjaman untuk tutorial",
        "borrow_date": "2026-03-13",
        "return_date": null,
        "created_at": "2026-03-13T11:27:18.000000Z",
        "user": {
          "id": 1,
          "name": "Admin User",
          "email": "admin@example.com"
        },
        "item": {
          "id": 1,
          "name": "Laptop Dell",
          "quantity": 8
        }
      }
    ]
  }
}
```

---

### 2. POST Buat Transaksi (Peminjaman atau Pengembalian)
**Method:** `POST`
**URL:** `/transactions`
**Headers:**
```
Content-Type: application/json
Authorization: Bearer {TOKEN}
```

**Request Body (Peminjaman):**
```json
{
  "item_id": 1,
  "transaction_type": "borrowing",
  "quantity": 2,
  "borrow_date": "2026-03-13",
  "notes": "Peminjaman untuk tutorial"
}
```

**Request Body (Pengembalian):**
```json
{
  "item_id": 1,
  "transaction_type": "returning",
  "quantity": 2,
  "return_date": "2026-03-20",
  "notes": "Pengembalian barang"
}
```

**Response (201):**
```json
{
  "status": true,
  "message": "Peminjaman Berhasil Dicatat",
  "data": { ... }
}
```

**CATATAN:** 
- Saat **borrowing**, stok barang otomatis berkurang
- Saat **returning**, stok barang otomatis bertambah
- Sistem akan mencegah peminjaman jika stok tidak cukup

---

### 3. GET Detail Transaksi
**Method:** `GET`
**URL:** `/transactions/{id}`
**Headers:**
```
Authorization: Bearer {TOKEN}
```

**Response (200):**
```json
{
  "status": true,
  "message": "Detail Transaksi",
  "data": { ... }
}
```

---

### 4. PUT Update Transaksi
**Method:** `PUT`
**URL:** `/transactions/{id}`
**Headers:**
```
Content-Type: application/json
Authorization: Bearer {TOKEN}
```

**Request Body:**
```json
{
  "return_date": "2026-03-20"
}
```

**Response (200):**
```json
{
  "status": true,
  "message": "Transaksi Berhasil Diupdate",
  "data": { ... }
}
```

---

### 5. DELETE Hapus Transaksi
**Method:** `DELETE`
**URL:** `/transactions/{id}`
**Headers:**
```
Authorization: Bearer {TOKEN}
```

**Response (200):**
```json
{
  "status": true,
  "message": "Transaksi Berhasil Dihapus"
}
```

---

### 6. GET Riwayat Peminjaman User
**Method:** `GET`
**URL:** `/users/{userId}/transactions?per_page=10`
**Headers:**
```
Authorization: Bearer {TOKEN}
```

**Response (200):**
```json
{
  "status": true,
  "message": "Riwayat Transaksi User",
  "data": { ... with pagination ... }
}
```

---

## ⚙️ SETUP THUNDER CLIENT

### Step 1: Setup Environment
1. Buka Thunder Client
2. Create new Environment "Local"
3. Add Variable:
   - Key: `token`
   - Value: (kosong dulu - akan diisi setelah login)

### Step 2: Setup Collection dengan Template
```
POST /api/register
POST /api/login  ← Gunakan untuk set token otomatis
POST /api/logout

GET /api/categories
POST /api/categories
GET /api/categories/{id}
PUT /api/categories/{id}
DELETE /api/categories/{id}

GET /api/items
POST /api/items
GET /api/items/{id}
PUT /api/items/{id}
DELETE /api/items/{id}

GET /api/transactions
POST /api/transactions
GET /api/transactions/{id}
PUT /api/transactions/{id}
DELETE /api/transactions/{id}

GET /api/users/{userId}/transactions
```

### Step 3: Set Token Otomatis (Opsional)
Pada response dari Login, bisa di-set untuk auto-save token ke environment variable:
```
Tests tab pada request Login:
thunder.test("Save token", () => {
  const response = JSON.parse(this.response.body);
  thunder.env.set("token", response.access_token);
});
```

---

## 🔒 KEAMANAN CATATAN

✅ Semua endpoint kecuali `/register` dan `/login` memerlukan **Authorization Bearer Token**
✅ Token diperoleh setelah login berhasil
✅ Private storage untuk data user (hanya bisa akses data sendiri)
✅ Role-based access (Admin vs Petugas - di fitur lanjutan)

---

## 📊 DATABASE SCHEMA

### Users Table
- id (Primary Key)
- name (String)
- email (String Unique)
- password (String Hashed)
- role (admin/petugas)

### Categories Table
- id (Primary Key)
- name (String)
- timestamps

### Items Table
- id (Primary Key)
- category_id (Foreign Key → Categories)
- name (String)
- description (Text, Nullable)
- quantity (Integer)
- image (String, Nullable)
- timestamps

### Transactions Table
- id (Primary Key)
- user_id (Foreign Key → Users)
- item_id (Foreign Key → Items)
- transaction_type (borrowing/returning)
- quantity (Integer)
- notes (Text, Nullable)
- borrow_date (Date, Nullable)
- return_date (Date, Nullable)
- timestamps

---

## 🎯 CONTOH WORKFLOW LENGKAP

1. **Register** → POST `/register`
2. **Login** → POST `/login` (dapatkan token)
3. **Buat Kategori** → POST `/categories` (dengan token)
4. **Buat Barang** → POST `/items` (dengan token)
5. **Lihat Barang** → GET `/items?per_page=10` (dengan token)
6. **Peminjaman** → POST `/transactions` (dengan token, type=borrowing)
7. **Lihat Riwayat** → GET `/users/{userId}/transactions` (dengan token)
8. **Pengembalian** → POST `/transactions` (dengan token, type=returning)
9. **Logout** → POST `/logout` (dengan token)

---

## ❓ TROUBLESHOOTING

**Q: Dapat error 401 Unauthorized?**
A: Token tidak dikirim atau expired. Login lagi dan ganti token.

**Q: Dapat error 422 Validation?**
A: Cek request body, ada field yang required atau format salah.

**Q: Dapat error 404 Not Found?**
A: Resource tidak ada. Cek ID yang dikirim.

**Q: Stok tidak berkurang saat peminjaman?**
A: Pastikan transaction_type = "borrowing" dan quantity sesuai.

---

Selamat menggunakan API Sistem Inventory Sekolah! 🎉
