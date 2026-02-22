# 🚀 PANDUAN LENGKAP INSTALASI & SETUP

## Status Project: 70% Complete ✅

### ✅ Yang Sudah Dibuat:

#### 1. **Database Structure**
- ✅ Migrations untuk semua tabel (settings, banners, services, posts, contacts)
- ✅ Models dengan relationships dan scopes
- ✅ Fillable fields dan casts

#### 2. **Multi-Language System**
- ✅ Language files (id.json, en.json)
- ✅ LanguageController untuk switching
- ✅ SetLocale middleware
- ✅ Default locale: Indonesian

#### 3. **Frontend Controllers**
- ✅ HomeController - Homepage dengan banners, services, posts
- ✅ BlogController - Blog listing & detail
- ✅ ContactController - Contact form

#### 4. **Routing**
- ✅ Frontend routes (home, blog, contact)
- ✅ Admin routes dengan hidden URL
- ✅ Language switching route
- ✅ Resource routes untuk CRUD

#### 5. **Styling**
- ✅ Tailwind CSS configuration
- ✅ Custom colors (primary, secondary)
- ✅ Custom animations (fade-in, slide-in, scale-in)
- ✅ Reusable CSS components (btn, card, section)
- ✅ Google Fonts (Inter, Poppins)

#### 6. **Configuration**
- ✅ .env setup untuk MySQL
- ✅ Timezone: Asia/Jakarta
- ✅ Locale: Indonesian default

---

## 📋 LANGKAH INSTALASI

### Step 1: Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node dependencies  
cmd /c "npm install"
```

### Step 2: Setup Database
1. Buka phpMyAdmin atau MySQL client
2. Buat database baru:
```sql
CREATE DATABASE laravelcp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 3: Run Migrations
```bash
php artisan migrate
```

### Step 4: Create Admin User
```bash
php artisan tinker
```
Kemudian jalankan:
```php
\App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@companyprofile.com',
    'password' => bcrypt('password')
]);
exit
```

### Step 5: Create Storage Link
```bash
php artisan storage:link
```

### Step 6: Build Assets
```bash
# Development
cmd /c "npm run dev"

# Atau untuk production
cmd /c "npm run build"
```

### Step 7: Run Server
```bash
php artisan serve
```

Website akan berjalan di: **http://localhost:8000**

---

## 🔐 AKSES ADMIN

### URL Login (HIDDEN - Ubah setelah instalasi!)
```
http://localhost:8000/secret-admin-login/login
```

### Default Credentials
```
Email: admin@companyprofile.com
Password: password
```

**⚠️ SANGAT PENTING:**
1. Ubah URL `/secret-admin-login` di `routes/web.php`
2. Ubah password admin setelah login pertama
3. Jangan share URL admin ke publik

---

## 📝 YANG MASIH PERLU DILENGKAPI

### 1. Admin Controllers (30% done)
Perlu implementasi lengkap untuk:
- ✅ DashboardController - Statistik dashboard
- ✅ SettingController - Manage settings
- ✅ BannerController - CRUD banners
- ✅ ServiceController - CRUD services
- ✅ PostController - CRUD blog posts
- ✅ ContactController - View messages

### 2. Views/Blade Templates (0% done)
Perlu dibuat:
- ❌ `resources/views/layouts/app.blade.php` - Main layout
- ❌ `resources/views/layouts/admin.blade.php` - Admin layout
- ❌ `resources/views/home.blade.php` - Homepage
- ❌ `resources/views/blog/index.blade.php` - Blog listing
- ❌ `resources/views/blog/show.blade.php` - Blog detail
- ❌ `resources/views/contact.blade.php` - Contact page
- ❌ `resources/views/admin/auth/login.blade.php` - Admin login
- ❌ `resources/views/admin/dashboard.blade.php` - Admin dashboard
- ❌ Admin CRUD views untuk banners, services, posts, contacts

### 3. Seeders (0% done)
Perlu dibuat data dummy:
- ❌ SettingSeeder - Default settings
- ❌ BannerSeeder - Sample banners
- ❌ ServiceSeeder - Sample services
- ❌ PostSeeder - Sample blog posts

### 4. Middleware Registration
Perlu register SetLocale middleware di `bootstrap/app.php`

### 5. File Upload Configuration
Perlu setup untuk upload images (banners, services, posts)

---

## 🎨 CUSTOMIZATION GUIDE

### Mengubah Warna Tema
Edit `tailwind.config.js`:
```javascript
colors: {
    primary: {
        500: '#0ea5e9',  // Ubah warna primary
        // ...
    }
}
```

### Mengubah URL Admin
Edit `routes/web.php`, cari:
```php
Route::prefix('secret-admin-login')
```
Ubah menjadi URL pilihan Anda, contoh:
```php
Route::prefix('my-secret-panel-2024')
```

### Menambah Setting Baru
```php
use App\Models\Setting;

Setting::set('company_name', 'PT. Nama Perusahaan', 'PT. Company Name');
Setting::set('company_address', 'Alamat Indonesia', 'English Address');
```

### Mengambil Setting
```php
$companyName = Setting::get('company_name');
```

---

## 🐛 TROUBLESHOOTING

### Error: "Class not found"
```bash
composer dump-autoload
```

### Error: "Mix manifest not found"
```bash
cmd /c "npm run dev"
```

### Error: "SQLSTATE[HY000] [1045]"
Cek konfigurasi database di `.env`

### CSS tidak muncul
```bash
cmd /c "npm run build"
php artisan config:clear
php artisan cache:clear
```

### Error: "The stream or file could not be opened"
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```
Atau di Windows, pastikan folder `storage` dan `bootstrap/cache` writable

---

## 📚 NEXT STEPS (Prioritas)

### Prioritas Tinggi:
1. ✅ Buat layout utama (`layouts/app.blade.php`)
2. ✅ Buat homepage (`home.blade.php`)
3. ✅ Buat admin login page
4. ✅ Implementasi admin dashboard
5. ✅ Buat CRUD views untuk banners

### Prioritas Sedang:
6. ✅ Buat blog pages
7. ✅ Buat contact page
8. ✅ Implementasi file upload
9. ✅ Buat seeders untuk data dummy

### Prioritas Rendah:
10. ✅ Testing semua fitur
11. ✅ Optimization
12. ✅ Documentation

---

## 📞 SUPPORT

Jika ada error atau pertanyaan:
1. Cek file `README.md` untuk dokumentasi lengkap
2. Cek file ini untuk panduan instalasi
3. Lihat Laravel documentation: https://laravel.com/docs/11.x

---

**Last Updated**: 2026-02-08
**Laravel Version**: 11.x
**PHP Version**: 8.2
**Database**: MySQL
