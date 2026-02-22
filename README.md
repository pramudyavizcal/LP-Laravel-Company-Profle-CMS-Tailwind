# Company Profile Website - Laravel 11

Website Company Profile modern dengan Laravel 11, Tailwind CSS, dan multi-bahasa (Indonesia & English).

## 🎯 Fitur Utama

### Frontend
- ✅ **Full Page Banner** dengan slider animatif
- ✅ **Tentang Kami** - Editable dari admin
- ✅ **Layanan Kami** - Tampilan card modern dengan icon
- ✅ **Blog** - Sistem blog lengkap dengan pagination
- ✅ **Kontak Kami** - Form kontak dengan validasi
- ✅ **Multi-bahasa** - Indonesia (default) dan English
- ✅ **Desain Modern** - Tailwind CSS dengan animasi smooth
- ✅ **Responsive** - Mobile-first design

### Admin Dashboard
- ✅ **Hidden Login** - URL tersembunyi untuk keamanan
- ✅ **Manajemen Banner** - CRUD banner slider
- ✅ **Manajemen Layanan** - CRUD layanan
- ✅ **Manajemen Blog** - CRUD artikel blog
- ✅ **Manajemen Kontak** - Lihat pesan dari pengunjung
- ✅ **Pengaturan** - Edit logo, info perusahaan, dll
- ✅ **Multi-bahasa** - Semua konten bisa diatur dalam 2 bahasa

## 📋 Teknologi

- **Backend**: Laravel 11
- **Frontend**: Blade Templates + Tailwind CSS
- **Database**: MySQL
- **PHP**: 8.2
- **Node.js**: untuk build assets
- **Alpine.js**: untuk interaktivitas

## 🗄️ Struktur Database

### Tables
1. **users** - Admin users
2. **settings** - Pengaturan website (logo, company info, dll)
3. **banners** - Banner slider homepage
4. **services** - Layanan perusahaan
5. **posts** - Artikel blog
6. **contacts** - Pesan dari form kontak

## 🚀 Instalasi & Setup

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Konfigurasi Database
Edit file `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravelcp
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Buat Database
Buat database MySQL dengan nama `laravelcp`

### 5. Jalankan Migration & Seeder
```bash
php artisan migrate
php artisan db:seed
```

### 6. Build Assets
```bash
npm run dev
```
Atau untuk production:
```bash
npm run build
```

### 7. Jalankan Server
```bash
php artisan serve
```

Website akan berjalan di: `http://localhost:8000`

## 🔐 Akses Admin

### URL Login (Hidden)
```
http://localhost:8000/secret-admin-login
```

### Default Credentials
```
Email: admin@companyprofile.com
Password: password
```

**⚠️ PENTING**: Ubah URL login dan password setelah instalasi!

## 📁 Struktur File Penting

```
laravelCP/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin controllers
│   │   │   ├── HomeController.php
│   │   │   ├── BlogController.php
│   │   │   └── ContactController.php
│   │   └── Middleware/
│   │       └── SetLocale.php   # Language middleware
│   └── Models/
│       ├── Setting.php
│       ├── Banner.php
│       ├── Service.php
│       ├── Post.php
│       └── Contact.php
├── database/
│   ├── migrations/             # Database migrations
│   └── seeders/                # Database seeders
├── resources/
│   ├── css/
│   │   └── app.css            # Tailwind CSS
│   ├── js/
│   │   └── app.js
│   └── views/
│       ├── layouts/           # Layout templates
│       ├── components/        # Reusable components
│       ├── admin/             # Admin views
│       └── home.blade.php     # Homepage
├── routes/
│   └── web.php                # Routes
├── lang/
│   ├── id.json                # Indonesian translations
│   └── en.json                # English translations
└── public/
    └── storage/               # Uploaded files (symlink)
```

## 🎨 Customization

### Mengubah Warna Tema
Edit `tailwind.config.js`:
```javascript
colors: {
    primary: {
        // Ubah warna primary di sini
    },
    secondary: {
        // Ubah warna secondary di sini
    }
}
```

### Mengubah URL Admin Login
1. Edit `routes/web.php`
2. Cari route dengan nama 'secret-admin-login'
3. Ubah ke URL yang Anda inginkan

### Menambah Bahasa Baru
1. Buat file `lang/xx.json` (xx = kode bahasa)
2. Copy isi dari `lang/id.json`
3. Translate semua value
4. Update `SetLocale` middleware untuk support bahasa baru

## 📝 Langkah Selanjutnya

### Yang Sudah Dibuat:
- ✅ Database structure (migrations)
- ✅ Models dengan relationships
- ✅ Controllers skeleton
- ✅ Multi-language system
- ✅ Tailwind CSS configuration
- ✅ Custom CSS utilities

### Yang Perlu Dilengkapi:
1. **Routes** - Setup semua routes
2. **Views** - Buat semua blade templates
3. **Seeders** - Data dummy untuk testing
4. **Admin Controllers** - Implementasi CRUD
5. **Authentication** - Setup Laravel Breeze
6. **File Upload** - Storage configuration
7. **Validation** - Form validation rules
8. **Testing** - Test website functionality

## 🔧 Development Commands

```bash
# Run development server
php artisan serve

# Watch for CSS/JS changes
npm run dev

# Build for production
npm run build

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Create storage link
php artisan storage:link
```

## 📱 Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## 📄 License

This project is private and proprietary.

## 👨‍💻 Developer Notes

### Tailwind CSS Warnings
Lint warnings untuk `@tailwind` dan `@apply` adalah normal - ini adalah directive khusus Tailwind yang akan diproses saat build.

### Production Checklist
- [ ] Ubah `APP_ENV=production` di `.env`
- [ ] Ubah `APP_DEBUG=false` di `.env`
- [ ] Set `APP_URL` yang benar
- [ ] Ubah URL admin login
- [ ] Ubah password admin default
- [ ] Run `npm run build` untuk production assets
- [ ] Setup SSL certificate
- [ ] Configure proper file permissions
- [ ] Setup backup system
- [ ] Configure email settings

---

**Status**: 🚧 In Development
**Version**: 1.0.0
**Last Updated**: 2026-02-08
