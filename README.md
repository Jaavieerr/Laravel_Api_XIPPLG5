# 📘 SISTEM INVENTORY SEKOLAH - API LARAVEL

Proyek ini adalah implementasi lengkap dari **Modul Mastery Backend Laravel API** untuk kelas SMK RPL. Sistem ini dirancang untuk mengelola inventaris barang di sekolah dengan fitur peminjaman dan pengembalian.

## 🎯 Fitur Utama

✅ **Autentikasi & Otorisasi**
- Register user (Admin/Petugas)
- Login dengan token Bearer (Laravel Sanctum)

✅ **Management Kategori**
- Create, Read, Update, Delete kategori barang

✅ **Management Barang (Items)**
- CRUD barang dengan relasi kategori
- Upload foto barang
- Search dan filter barang
- Pagination untuk daftar barang
- Tracking stok otomatis

✅ **Management Transaksi (Peminjaman/Pengembalian)**
- Catat peminjaman barang
- Catat pengembalian barang
- Stok otomatis berkurang/bertambah
- Riwayat transaksi per user

---

## 🚀 Quick Start

### 1. Install Dependencies
```bash
composer install
php artisan key:generate
```

### 2. Setup Database
```bash
# Edit .env - sesuaikan DB_DATABASE dll
php artisan migrate
php artisan storage:link
```

### 3. Run Server
```bash
php artisan serve
```

Server akan jalan di `http://127.0.0.1:8000`

---

## 📖 Dokumentasi Lengkap

Lihat file **`API_DOCUMENTATION.md`** untuk dokumentasi API lengkap dengan:
- Endpoint reference
- Request/Response examples
- Thunder Client setup guide

---

## 🔌 API Endpoints

### Public Routes (Tanpa Login)
- `POST /api/register` - Daftar akun baru
- `POST /api/login` - Login

### Protected Routes (Perlu Token)
- **Categories**: GET, POST, PUT, DELETE `/api/categories`
- **Items**: GET, POST, PUT, DELETE `/api/items`
- **Transactions**: GET, POST, PUT, DELETE `/api/transactions`
- `GET /api/users/{userId}/transactions` - Riwayat peminjaman

---

## 📋 Database Schema

```
Users → (1:Many) → Transactions
Categories → (1:Many) → Items → (1:Many) → Transactions
```

---

## 🧪 Testing

### Register & Login
```
POST /api/register
{
  "name": "Admin",
  "email": "admin@example.com",
  "password": "password123",
  "role": "admin"
}

POST /api/login
{
  "email": "admin@example.com",
  "password": "password123"
}
```

Gunakan TOKEN dari response login untuk request lainnya.

---

## 📚 Struktur Folder

```
app/
├── Http/Controllers/Api/
│   ├── AuthController.php
│   ├── CategoryController.php
│   ├── ItemController.php
│   └── TransactionController.php
├── Models/
│   ├── User.php
│   ├── Category.php
│   ├── Item.php
│   └── Transaction.php
database/
├── migrations/
│   ├── create_users_table.php
│   ├── create_categories_table.php
│   ├── create_items_table.php
│   └── create_transactions_table.php
routes/
└── api.php
```

---

## 💡 Key Features

✅ Role-based (Admin/Petugas)
✅ Auto stok management
✅ Image upload
✅ Search & pagination
✅ Transaction history
✅ Custom error handling

---

## 🔒 Security

- Password hashing (bcrypt)
- Token-based authentication (Sanctum)
- Input validation
- Rate limiting

---

## 📝 License

Free for educational purposes.

---

**Untuk dokumentasi API lengkap, lihat: [`API_DOCUMENTATION.md`](API_DOCUMENTATION.md)**


Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
