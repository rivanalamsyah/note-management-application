# MyNotes - Personal Note Management Application

MyNotes adalah aplikasi web manajemen catatan pribadi yang dibangun dengan Laravel, dirancang untuk membantu pengguna mengorganisir dan mengelola ide, tugas, dan informasi penting mereka dengan cara yang elegan dan efisien.

## 🎯 Fitur Utama

### 📝 Manajemen Catatan
- **CRUD Lengkap**: Buat, baca, edit, dan hapus catatan
- **Rich Text Editor**: Editor teks kaya untuk konten catatan
- **Pencarian Canggih**: Cari catatan berdasarkan judul dan isi
- **Filter Kategori**: Filter catatan berdasarkan kategori
- **Soft Delete**: Sistem sampah untuk pemulihan catatan yang dihapus

### 📌 Organisasi
- **Pin Catatan**: Pin catatan penting ke bagian atas
- **Kategori**: Kelompokkan catatan dengan kategori berwarna
- **Status Catatan**: Tandai catatan sebagai selesai atau arsip
- **Reminder**: Set pengingat untuk catatan penting

### 👤 Sistem Pengguna
- **Autentikasi Aman**: Registrasi dan login dengan Laravel Breeze
- **Profile Management**: Kelola informasi profil pengguna
- **Email Verification**: Verifikasi email untuk keamanan
- **Password Reset**: Sistem reset password yang aman

### 🎨 Antarmuka Pengguna
- **Responsive Design**: Tampil sempurna di desktop dan mobile
- **Dark Mode**: Mode gelap untuk kenyamanan mata
- **Real-time Updates**: Pembaruan tanpa reload halaman
- **Modern UI**: Desain antarmuka yang elegan dengan Tailwind CSS

### 📊 Dashboard
- **Statistik Real-time**: Total catatan, catatan pinned, kategori, dll.
- **Recent Notes**: Daftar catatan terbaru
- **Notes by Category**: Organisasi catatan per kategori
- **Weekly Progress**: Tracking progress mingguan

## 🛠️ Teknologi yang Digunakan

### Backend
- **Laravel 12**: Framework PHP modern untuk backend
- **PHP 8.2+**: Bahasa pemrograman utama
- **MySQL**: Database relasional untuk penyimpanan data
- **Laravel Sanctum**: API authentication untuk SPA

### Frontend
- **Blade Templates**: Template engine Laravel
- **Tailwind CSS**: Framework CSS utility-first
- **Alpine.js**: JavaScript framework untuk interaktivitas
- **Livewire**: Full-stack framework untuk Laravel

### Development Tools
- **Vite**: Build tool modern untuk asset bundling
- **Composer**: Dependency manager PHP
- **NPM**: Package manager JavaScript
- **Laravel Breeze**: Authentication starter kit

### Libraries & Packages
- **Blade UI Kit**: Komponen UI untuk Blade
- **Heroicons**: Icon library dari Tailwind Labs
- **Laravel Livewire**: Real-time components
- **Laravel Pint**: Code style fixer

## 📁 Struktur Proyek

```
mynotes/
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Controller untuk handling request
│   │   ├── Requests/        # Form request validation
│   │   └── Middleware/      # Custom middleware
│   ├── Models/              # Eloquent models
│   ├── Policies/            # Authorization policies
│   ├── Livewire/            # Livewire components
│   └── Providers/           # Service providers
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/            # Database seeders
├── public/                  # Public assets
├── resources/
│   ├── css/                # Stylesheets
│   ├── js/                 # JavaScript files
│   └── views/              # Blade templates
├── routes/
│   └── web.php             # Web routes
├── storage/                # File storage
├── tests/                  # Unit & feature tests
└── config/                 # Configuration files
```

## 🗄️ Skema Database

### Tabel Users
- `id`: Primary key
- `name`: Nama pengguna
- `email`: Email unik
- `email_verified_at`: Timestamp verifikasi email
- `password`: Password hash
- `timestamps`: Created/updated timestamps

### Tabel Categories
- `id`: Primary key
- `user_id`: Foreign key ke users (cascade delete)
- `name`: Nama kategori (unik per user)
- `color`: Kode warna hex
- `timestamps`: Created/updated timestamps

### Tabel Notes
- `id`: Primary key
- `user_id`: Foreign key ke users (cascade delete)
- `category_id`: Foreign key ke categories (nullable, null on delete)
- `title`: Judul catatan
- `content`: Isi catatan (text)
- `is_pinned`: Boolean untuk pin status
- `reminder_at`: Timestamp untuk reminder (nullable)
- `is_completed`: Boolean untuk status selesai
- `is_archived`: Boolean untuk status arsip
- `views`: Counter untuk jumlah view
- `timestamps`: Created/updated timestamps
- `deleted_at`: Soft delete timestamp

## 🚀 Instalasi dan Setup

### Persyaratan Sistem
- PHP 8.2 atau lebih tinggi
- Composer
- Node.js & NPM
- MySQL 5.7+ atau MariaDB 10.3+
- Git

### Langkah Instalasi

1. **Clone Repository**
   ```bash
   git clone https://github.com/rivanalamsyah/mynotes.git
   cd mynotes
   ```

2. **Install Dependencies PHP**
   ```bash
   composer install
   ```

3. **Install Dependencies JavaScript**
   ```bash
   npm install
   ```

4. **Konfigurasi Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Konfigurasi Database**
   Edit file `.env` dan sesuaikan pengaturan database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=
   DB_USERNAME=
   DB_PASSWORD=
   ```

6. **Jalankan Migration**
   ```bash
   php artisan migrate
   ```

7. **Build Assets**
   ```bash
   npm run build
   # atau untuk development
   npm run dev
   ```

8. **Jalankan Server**
   ```bash
   php artisan serve
   ```

9. **Akses Aplikasi**
   Buka browser dan kunjungi: `http://localhost:8000`

### Development Server
Untuk development dengan hot reload:
```bash
composer run dev
```
Perintah ini akan menjalankan:
- Laravel server di `http://localhost:8000`
- Queue worker
- Laravel Pail untuk logs
- Vite dev server untuk assets

## 📖 Penggunaan

### Registrasi & Login
1. Kunjungi halaman utama aplikasi
2. Klik "Register" untuk membuat akun baru
3. Verifikasi email Anda
4. Login dengan kredensial yang telah dibuat

### Membuat Catatan Baru
1. Klik tombol "Create New Note" di dashboard
2. Isi judul dan konten catatan
3. Pilih kategori (opsional)
4. Klik "Save" untuk menyimpan

### Mengelola Kategori
1. Pergi ke menu "Categories"
2. Klik "Create Category" untuk kategori baru
3. Pilih nama dan warna kategori
4. Gunakan kategori saat membuat catatan

### Fitur Canggih
- **Pin Notes**: Klik ikon pin untuk menandai catatan penting
- **Mark Complete**: Tandai catatan sebagai selesai
- **Archive**: Arsipkan catatan yang tidak aktif
- **Search**: Gunakan search bar untuk mencari catatan
- **Trash**: Pulihkan catatan yang dihapus dari menu trash

## 🔧 Konfigurasi

### Environment Variables
File `.env` berisi konfigurasi penting:
- `APP_NAME`: Nama aplikasi
- `APP_ENV`: Environment (local/production)
- `APP_KEY`: Application key Laravel
- `DB_*`: Konfigurasi database
- `MAIL_*`: Konfigurasi email

### Queue & Background Jobs
Aplikasi menggunakan Laravel Queue untuk:
- Pengiriman email
- Proses background lainnya

Jalankan queue worker:
```bash
php artisan queue:work
```

### File Storage
File disimpan di direktori `storage/`:
- `storage/app/`: File aplikasi
- `storage/logs/`: Log Laravel
- `storage/framework/`: Cache dan sessions

## 🧪 Testing

Jalankan test suite:
```bash
php artisan test
```

Atau dengan coverage:
```bash
php artisan test --coverage
```

## 📦 Deployment

### Production Checklist
- [ ] Set `APP_ENV=production` di `.env`
- [ ] Generate application key
- [ ] Configure database production
- [ ] Set proper permissions untuk storage
- [ ] Configure web server (Apache/Nginx)
- [ ] Setup SSL certificate
- [ ] Configure queue workers
- [ ] Setup monitoring dan logging

### Web Server Configuration
Contoh konfigurasi Nginx:
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/mynotes/public;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

## 🤝 Kontribusi

1. Fork repository
2. Buat branch fitur baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## 📄 Lisensi

Proyek ini menggunakan lisensi MIT. Lihat file `LICENSE` untuk detail lebih lanjut.

## 👨‍💻 Developer

**Rivan Alamsyah**

- Email: [alamsyahrivan14@gmail.com]
- LinkedIn: [in/rivanalamsyah]
- GitHub: [github.com/rivanalamsyah]

## 🙏 Acknowledgments

- [Laravel](https://laravel.com/) - The PHP Framework for Web Artisans
- [Tailwind CSS](https://tailwindcss.com/) - A utility-first CSS framework
- [Livewire](https://laravel-livewire.com/) - A full-stack framework for Laravel
- [Laravel Breeze](https://laravel.com/docs/starter-kits#laravel-breeze) - Simple authentication starter kit

---

**MyNotes** - Kelola catatan Anda dengan elegan dan efisien! 🚀
