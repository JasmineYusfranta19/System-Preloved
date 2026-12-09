# Preloved.id — Platform Jual-Beli Fashion Preloved

**Preloved.id** adalah aplikasi web e-commerce fashion preloved (pakaian bekas berkualitas) berbasis **Laravel 12**, **Vite**, **Tailwind CSS**, dan **MySQL** dengan integrasi pembayaran **Midtrans**.

---

## Fitur Utama per Role

### 1. Buyer (Pembeli)
- Registrasi & Login (`/register`, `/login`)
- Akun Saya & Ganti Password (`/account/profile`, `/account/password`)
- Buku Alamat pengiriman dengan soft delete (`/account/addresses`)
- Jelajah katalog produk dengan filter kategori, pencarian, dan halaman detail produk (`/products`, `/products/{slug}`)
- Halaman toko penjual (`/shops/{slug}`)
- Wishlist produk (`/wishlist`)
- Keranjang belanja per toko dengan perhitungan ongkir & estimasi tiba (`/cart`)
- Checkout dengan info metode pembayaran Midtrans (`/checkout`, `/checkout/payment/{order}`)
- Riwayat pesanan, detail pesanan (timeline, resi, batalkan, konfirmasi diterima), & ulasan produk (`/orders`, `/orders/{order}`)

### 2. Seller (Penjual)
- Pembuatan & pengelolaan profil toko (`/seller/shop/create`, `/seller/shop/edit`)
- Dashboard ringkasan penjualan (`/seller/dashboard`)
- Manajemen produk preloved: tambah, edit, hapus, upload gambar (`/seller/products`)
- Manajemen pesanan masuk & input nomor resi pengiriman (`/seller/orders`, `/seller/orders/{order}/ship`)

### 3. Admin
- Autentikasi admin (`/admin/login`, akun dibuat via `php artisan db:seed --class=AdminSeeder` dengan `ADMIN_EMAIL` & `ADMIN_PASSWORD` di `.env`)
- Dashboard admin: statistik buyer/seller/toko/produk/order, omzet, grafik penjualan 30 hari (`/admin/dashboard`)
- Manajemen toko: daftar, detail omzet, aktifkan/nonaktifkan toko (`/admin/shops`)
- Manajemen user: daftar, filter role, blokir/aktifkan akun (`/admin/users`)
- Manajemen produk: daftar seluruh produk, turunkan/aktifkan produk (`/admin/products`)
- Monitoring order: daftar & detail seluruh order (`/admin/orders`)

---

## Teknologi yang Digunakan
- **Backend:** PHP 8.2+, Laravel 12
- **Frontend:** Vite, Tailwind CSS, Bootstrap 5, Blade Templates
- **Database:** MySQL
- **Payment Gateway:** Midtrans (`midtrans/midtrans-php`)

---

## Cara Instalasi dari Nol

```bash
# 1. Clone repository & masuk ke folder project
git clone https://github.com/JasmineYusfranta19/System-Preloved.git
cd System-Preloved

# 2. Install dependency PHP & Node.js
composer install
npm install

# 3. Salin file environment & generate APP_KEY
cp .env.example .env
php artisan key:generate

# 4. Atur konfigurasi .env (lihat bagian Konfigurasi .env di bawah)

# 5. Jalankan migrasi & seeder
php artisan migrate
php artisan db:seed

# 6. Buat symbolic link untuk storage gambar
php artisan storage:link

# 7. Jalankan server lokal (2 terminal terpisah)
php artisan serve
npm run dev
```

Akses aplikasi di `http://127.0.0.1:8000`.

---

## Konfigurasi `.env`

Pastikan variabel berikut terisi di `.env` (gunakan tanda kutip `"..."` untuk nilai yang mengandung spasi):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tembokratapan
DB_USERNAME=root
DB_PASSWORD=

MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxx
MIDTRANS_IS_PRODUCTION=false

ADMIN_NAME="Admin Preloved"
ADMIN_EMAIL=admin@preloved.id
ADMIN_PASSWORD="password123"
```

---

## Akun Demo (`php artisan db:seed`)

| Role | Nama | Email | Password |
| :--- | :--- | :--- | :--- |
| **Admin** | Admin Preloved | `admin@preloved.com` | `password` |
| **Seller** | Siti Thrifter | `siti@preloved.com` | `password` |
| **Seller** | Budi Vintage | `budi@preloved.com` | `password` |
| **Buyer** | Ani Pembeli | `ani@preloved.com` | `password` |
| **Buyer** | Doni Shopper | `doni@preloved.com` | `password` |

*(Jika menggunakan `AdminSeeder` terpisah: `php artisan db:seed --class=AdminSeeder` akan memakai `ADMIN_EMAIL` dan `ADMIN_PASSWORD` dari `.env`.)*

---

## Struktur Database Singkat

- `users` — Data pengguna (buyer, seller, admin)
- `shops` — Profil toko milik seller (`user_id` -> `users.id`)
- `categories` — Kategori produk fashion
- `products` & `product_images` — Daftar produk preloved dan fotonya (`shop_id`, `category_id`)
- `addresses` — Alamat pengiriman buyer (`user_id`, soft delete)
- `carts` & `wishlists` — Keranjang dan daftar favorit buyer
- `orders`, `order_items`, & `order_shop_shippings` — Data transaksi, item per toko, dan ongkir per toko
- `payments` — Status & token pembayaran Midtrans (`order_id`)
- `shipments` — Data kurir & nomor resi pengiriman (`order_id`)
- `reviews` & `notifications` — Ulasan produk dan notifikasi pengguna

---

## Keamanan

- **Role-Based Middleware:**
  - `seller` (`EnsureSeller`) membatasi akses route `/seller/*` hanya untuk user dengan role seller.
  - `admin` (`EnsureAdmin`) membatasi akses route `/admin/*` hanya untuk admin.
  - `seller.has_shop` (`EnsureSellerHasShop`) memastikan seller sudah membuat toko sebelum mengakses dashboard, produk, atau pesanan.
- **Proteksi IDOR:** `Seller\OrderController::show()` dan `Seller\OrderController::ship()` memvalidasi kepemilikan item order berdasarkan `shop_id` seller yang login; seluruh data buyer (`orders`, `addresses`, `carts`) memvalidasi `user_id` / `buyer_id`.
- **CSRF Protection:** Semua form menggunakan `@csrf` (kecuali webhook `midtrans/callback`).

---

## Screenshot

![Halaman Utama](docs/screenshots/home.png)
![Katalog Produk](docs/screenshots/products.png)
![Dashboard Seller](docs/screenshots/seller-dashboard.png)
![Dashboard Admin](docs/screenshots/admin-dashboard.png)
