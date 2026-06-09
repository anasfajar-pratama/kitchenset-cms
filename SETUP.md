# KitchenSet CMS — Panduan Setup & Instalasi

## Persyaratan Server

- PHP 8.2+
- MySQL 5.7 / MariaDB 10.3+
- Composer 2.x
- Node.js 18+ (hanya untuk build assets, opsional)
- Ekstensi PHP: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `gd`

---

## Langkah Instalasi

### 1. Upload & Extract

Upload file ZIP ke server, extract ke direktori web server (misal: `public_html/kitchenset` atau `/var/www/html`).

### 2. Install Dependencies

```bash
composer install --no-dev --optimize-autoloader
```

### 3. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env` sesuai konfigurasi server Anda:

```env
APP_NAME="Kitchen Set Indonesia"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=username_db
DB_PASSWORD=password_db
```

### 4. Migrasi & Seed Database

```bash
php artisan migrate --force
php artisan db:seed --force
```

### 5. Storage Link

```bash
php artisan storage:link
```

### 6. Optimasi Cache (Production)

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

---

## Akun Admin Default

Setelah seeder berjalan:

| Email                   | Password |
|-------------------------|----------|
| admin@kitchenset.com    | password |

> ⚠️ **PENTING**: Segera ganti password setelah login pertama!

---

## Akses Admin Panel

```
https://domain-anda.com/admin
```

---

## Konfigurasi Shared Hosting (cPanel / DirectAdmin)

### Jika menggunakan subfolder (bukan root domain):

1. Upload ke folder misalnya `public_html/cms/`
2. Buat symlink atau arahkan document root ke folder `public/`
3. Atau gunakan `.htaccess` redirect

### Document Root harus ke folder `public/`:

Di cPanel → Addon Domain / Subdomain → document root: `public_html/kitchenset/public`

### Koneksi Database MySQL:

Di cPanel → MySQL Databases → Buat database dan user baru, assign user ke database dengan semua privileges.

---

## Struktur Database

| Tabel              | Deskripsi                     |
|--------------------|-------------------------------|
| `users`            | Admin pengguna                |
| `settings`         | Pengaturan website            |
| `hero_sections`    | Hero banner homepage          |
| `about_sections`   | Konten tentang kami           |
| `advantages`       | Keunggulan perusahaan         |
| `products`         | Data produk kitchen set       |
| `product_images`   | Gallery foto produk           |
| `portfolios`       | Data portfolio / project      |
| `portfolio_images` | Gallery foto portfolio        |
| `materials`        | Master bahan (kalkulator)     |
| `designs`          | Master desain/motif (kalkulator)|
| `blog_categories`  | Kategori blog                 |
| `posts`            | Artikel blog                  |
| `leads`            | Data leads dari kalkulator    |

---

## Modul Admin Panel

1. **Dashboard** — Widget statistik + chart leads + tabel leads terbaru
2. **Hero Banner** — Kelola hero section homepage
3. **Tentang Kami** — Konten halaman about
4. **Keunggulan** — Daftar keunggulan perusahaan
5. **Produk** — CRUD produk dengan gallery
6. **Portfolio** — CRUD portfolio dengan gallery
7. **Bahan** — Master bahan untuk kalkulator
8. **Desain/Motif** — Master desain dengan markup %
9. **Blog/Artikel** — CRUD artikel dengan SEO
10. **Kategori Blog** — Master kategori artikel
11. **Leads Kalkulator** — Data lead dari kalkulator
12. **Pengaturan Website** — Nama, logo, kontak, sosmed, SEO
13. **Pengguna** — Manajemen user admin

---

## Rumus Kalkulator

```
Luas (m²) = Panjang (cm) ÷ 100 × Lebar (cm) ÷ 100
Harga Dasar = Luas × Harga per m² (dari master bahan)
Tambahan Desain = Harga Dasar × Markup % (dari master desain)
Total Estimasi = Harga Dasar + Tambahan Desain
```

---

## Troubleshooting

**Error: "Class not found"**
```bash
composer dump-autoload
```

**Error: "Permission denied" pada storage**
```bash
chmod -R 775 storage bootstrap/cache
```

**Error: "No application encryption key"**
```bash
php artisan key:generate
```

---

## Support

Untuk bantuan lebih lanjut, silakan hubungi developer.
