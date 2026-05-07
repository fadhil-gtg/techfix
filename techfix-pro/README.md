# TechFix Pro — Service Center Elektronik Premium
## Panduan Instalasi & Menjalankan Proyek

---

## 📁 Struktur Folder

```
techfix-pro/
├── admin/                  → Halaman admin panel
│   ├── includes/           → Header & footer admin
│   ├── process/            → Handler CRUD (services, bookings, dll)
│   ├── dashboard.php
│   ├── bookings.php
│   ├── services.php
│   ├── testimonials.php
│   ├── gallery.php
│   ├── login.php
│   └── logout.php
├── assets/
│   ├── css/
│   │   ├── style.css       → CSS utama (Dark Luxury theme)
│   │   └── admin.css       → CSS admin panel
│   ├── js/
│   │   └── main.js         → JavaScript utama
│   └── images/             → Aset gambar statis
├── config/
│   └── database.php        → Konfigurasi DB & helper functions
├── includes/
│   ├── header.php          → Header & navbar frontend
│   └── footer.php          → Footer & scripts
├── process/
│   └── booking.php         → Handler form booking
├── uploads/
│   ├── gallery/            → Upload foto galeri
│   └── services/           → Upload foto layanan
├── index.php               → Halaman Beranda
├── about.php               → Halaman Tentang Kami
├── services.php            → Halaman Daftar Layanan
├── service-detail.php      → Halaman Detail Layanan
├── booking.php             → Halaman Form Booking
├── booking-success.php     → Konfirmasi booking berhasil
├── testimonials.php        → Halaman Testimoni
├── gallery.php             → Halaman Galeri
├── contact.php             → Halaman Kontak
└── database.sql            → SQL schema + sample data
```

---

## ⚙️ Persyaratan Sistem

| Komponen | Versi Minimum |
|----------|---------------|
| PHP      | 8.0+          |
| MySQL    | 5.7+ / MariaDB 10.3+ |
| Apache   | 2.4+ (mod_rewrite diaktifkan) |
| XAMPP / Laragon / WAMP | Terbaru |

---

## 🚀 Cara Menjalankan di Localhost

### Langkah 1 — Persiapkan Web Server
- Install **XAMPP** (https://apachefriends.org) atau **Laragon** (https://laragon.org)
- Pastikan Apache dan MySQL aktif

### Langkah 2 — Letakkan File Proyek
```bash
# Salin folder techfix-pro ke:
C:/xampp/htdocs/techfix-pro       (Windows XAMPP)
/Applications/XAMPP/htdocs/       (Mac XAMPP)
C:/laragon/www/techfix-pro        (Laragon)
```

### Langkah 3 — Buat Database
1. Buka **phpMyAdmin** di http://localhost/phpmyadmin
2. Klik **"New"** → beri nama: `techfix_pro`
3. Klik **"Import"** → pilih file `database.sql`
4. Klik **"Go"** / **"Impor"**

### Langkah 4 — Konfigurasi Database
Edit file `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Username MySQL Anda
define('DB_PASS', '');            // Password MySQL (kosong jika XAMPP default)
define('DB_NAME', 'techfix_pro');

define('SITE_URL', 'http://localhost/techfix-pro');
```

### Langkah 5 — Izin Folder Upload
Pastikan folder `uploads/gallery/` dan `uploads/services/` bisa ditulis:
```bash
# Linux/Mac:
chmod 755 uploads/gallery/
chmod 755 uploads/services/
```
Di Windows: klik kanan folder → Properties → Security → Full Control

### Langkah 6 — Akses Website
- **Website**: http://localhost/techfix-pro/
- **Admin Panel**: http://localhost/techfix-pro/admin/
  - Username: `admin`
  - Password: `admin123`

> ⚠️ **Segera ganti password admin** setelah pertama login!

---

## 🔐 Mengubah Password Admin

### Cara 1 — Via phpMyAdmin
```sql
USE techfix_pro;
UPDATE admins SET password = '$2y$12$xxxx' WHERE username = 'admin';
```
Gunakan https://bcrypt.online/ untuk generate hash bcrypt.

### Cara 2 — Via PHP (jalankan sekali)
Buat file `reset-password.php` sementara:
```php
<?php
$newPassword = 'PasswordBaru123!';
echo password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
```
Salin hasilnya ke kolom `password` di tabel `admins`.

---

## 📋 Akun & Akses

| Area   | URL                               | User    | Pass     |
|--------|-----------------------------------|---------|----------|
| Website | /index.php                       | —       | —        |
| Admin   | /admin/login.php                 | admin   | admin123 |

---

## 🗄️ Struktur Database

| Tabel          | Fungsi                              |
|----------------|-------------------------------------|
| `admins`       | Data akun administrator             |
| `services`     | Data layanan servis                 |
| `bookings`     | Data booking dari pelanggan         |
| `testimonials` | Ulasan & testimoni pelanggan        |
| `gallery`      | Foto galeri workshop & hasil kervis |
| `site_settings`| Konfigurasi website                 |

---

## 🌐 Upload ke Hosting

### Langkah 1 — Upload File
1. Zip seluruh folder `techfix-pro`
2. Upload via cPanel File Manager atau FTP (FileZilla)
3. Ekstrak ke folder `public_html/` atau subdomain

### Langkah 2 — Import Database
1. Buka phpMyAdmin hosting
2. Buat database baru (misal: `username_techfix`)
3. Import `database.sql`

### Langkah 3 — Update Konfigurasi
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'username_dbuser');
define('DB_PASS', 'password_database');
define('DB_NAME', 'username_techfix');

define('SITE_URL', 'https://domainanda.com');
// Jika di subdomain:
// define('SITE_URL', 'https://servis.domainanda.com');
```

### Langkah 4 — Izin Folder Upload
Via cPanel File Manager:
1. Klik kanan `uploads/gallery/` → Permissions
2. Set ke `755`

### Langkah 5 — SSL/HTTPS
Aktifkan SSL gratis (Let's Encrypt) via cPanel → SSL/TLS.
Tambahkan redirect di `.htaccess` (root):
```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

---

## 🎨 Kustomisasi Tampilan

### Ubah Warna Brand
Edit variabel di `assets/css/style.css`:
```css
:root {
  --gold:   #C9A227;   /* Warna emas utama */
  --amber:  #E07B00;   /* Warna amber */
  --bg-base: #0A0A0A;  /* Background paling gelap */
}
```

### Ubah Informasi Toko
1. Login admin → tidak ada halaman settings UI (tambahkan jika diperlukan)
2. Atau update langsung via phpMyAdmin di tabel `site_settings`

---

## 💡 Tips Keamanan Produksi

1. ✅ Ganti password default admin
2. ✅ Pastikan `SITE_URL` menggunakan HTTPS
3. ✅ Aktifkan SSL pada hosting
4. ✅ Nonaktifkan `display_errors` di `php.ini`
5. ✅ Backup database secara rutin
6. ✅ Pastikan folder `uploads/` tidak bisa mengeksekusi PHP

---

## 📞 Informasi Kontak Default

Data dapat diubah langsung di tabel `site_settings` via phpMyAdmin:

| Key               | Default Value                          |
|-------------------|----------------------------------------|
| site_name         | TechFix Pro                            |
| site_phone        | +62 812-3456-7890                      |
| site_whatsapp     | 6281234567890                          |
| site_email        | hello@techfixpro.id                    |
| site_address      | Jl. Raya Darmo No. 88, Surabaya       |
| site_instagram    | techfixpro.id                          |
| total_customers   | 2500                                   |
| years_experience  | 8                                      |

---

*Dibuat dengan PHP Native + MySQL + Bootstrap 5 Custom*
*Tema: Dark Luxury Industrial Tech*
