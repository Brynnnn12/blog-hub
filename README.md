# 📝 BlogHub - Platform Blog Modern dengan Laravel

<p align="center">
  <img src="public/logo.svg" width="120" alt="BlogHub Logo">
</p>

<p align="center">
  <strong>Platform blog modern dan responsif yang terinspirasi dari Medium, dibangun dengan Laravel 11</strong>
</p>

<p align="center">
  <a href="#fitur">Fitur</a> •
  <a href="#demo">Demo</a> •
  <a href="#instalasi">Instalasi</a> •
  <a href="#penggunaan">Penggunaan</a> •
  <a href="#teknologi">Teknologi</a>
</p>

---

## 🌟 Fitur

### ✨ **Fitur Utama**

-   **📝 Editor Teks Kaya** - Buat dan edit artikel blog dengan antarmuka modern
-   **👤 Profil Pengguna** - Profil pengguna yang dapat disesuaikan dengan upload avatar
-   **📂 Kategori** - Organisir postingan berdasarkan kategori
-   **👏 Sistem Clap** - Seperti fitur clap Medium untuk engagement postingan
-   **👥 Sistem Follow** - Ikuti penulis favorit Anda
-   **🖼️ Upload Gambar** - Gambar featured untuk postingan dan avatar profil
-   **📱 Desain Responsif** - Bekerja sempurna di semua perangkat

### 🎨 **UI/UX Modern**

-   **🌈 Desain Indah** - Antarmuka terinspirasi Instagram/media sosial
-   **⚡ Cepat & Halus** - Performa optimal dengan Vite
-   **🎯 Navigasi Intuitif** - Antarmuka tab yang mudah digunakan
-   **💫 Animasi Halus** - Interaksi dengan Alpine.js
-   **🌙 Komponen Modern** - Background gradient dan efek glassmorphism

### 🔐 **Autentikasi & Keamanan**

-   **🔒 Login/Register Aman** - Autentikasi Laravel Breeze
-   **📧 Verifikasi Email** - Verifikasi alamat email pengguna
-   **🛡️ Reset Password** - Pemulihan password yang aman
-   **⚙️ Manajemen Profil** - Panel pengaturan yang komprehensif

### 📊 **Manajemen Konten**

-   **📝 Editor WYSIWYG** - Pengalaman editing teks yang kaya
-   **📅 Postingan Terjadwal** - Publikasikan postingan di waktu tertentu
-   **🏷️ Sistem Tag** - Kategorisasi konten yang efektif
-   **📈 Metrik Engagement** - Lacak clap dan follower

## 🚀 Demo

### Screenshot

#### 🏠 Halaman Utama

-   Hero section modern dengan background gradient
-   Layout grid postingan featured
-   Desain card yang responsif

#### 📖 Halaman Detail Postingan

-   Pengalaman membaca yang bersih
-   Sidebar informasi penulis
-   Tombol clap interaktif
-   Bagian postingan terkait

#### 👤 Halaman Profil

-   Statistik pengguna dan bio
-   Layout grid postingan
-   Fungsi follow/unfollow
-   Desain terinspirasi media sosial

#### ⚙️ Panel Pengaturan

-   Antarmuka tab (Profil, Keamanan, Zona Bahaya)
-   Preview gambar real-time
-   Kontrol form modern
-   Indikator kekuatan password

## 📦 Instalasi

### Persyaratan

Pastikan Anda memiliki yang berikut ini:

-   **PHP 8.2+**
-   **Composer**
-   **Node.js 18+**
-   **MySQL 8.0+**
-   **Git**

### Langkah 1: Clone Repository

```bash
git clone https://github.com/thecodeholic/laravel-medium-clone.git
cd laravel-medium-clone
```

### Langkah 2: Install Dependencies

```bash
# Install dependencies PHP
composer install

# Install dependencies Node.js
npm install
```

### Langkah 3: Setup Environment

```bash
# Copy file environment
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Langkah 4: Konfigurasi Database

Edit file `.env` Anda dengan kredensial database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_medium_clone
DB_USERNAME=username_anda
DB_PASSWORD=password_anda

# Konfigurasi file storage
FILESYSTEM_DISK=public
APP_URL=http://127.0.0.1:8000
```

### Langkah 5: Setup Database

```bash
# Buat database (pastikan MySQL berjalan)
mysql -u root -p -e "CREATE DATABASE laravel_medium_clone;"

# Jalankan migrasi
php artisan migrate

# Buat link storage
php artisan storage:link

# Publish migrasi Spatie Media Library
php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="medialibrary-migrations"

# Jalankan migrasi media library
php artisan migrate
```

### Langkah 6: Seed Database (Opsional)

```bash
# Seed dengan data contoh
php artisan db:seed
```

### Langkah 7: Build Assets

```bash
# Build untuk development
npm run dev

# Atau build untuk production
npm run build
```

### Langkah 8: Jalankan Development Server

```bash
# Start server Laravel
php artisan serve

# Di terminal lain, start Vite (untuk development)
npm run dev
```

Aplikasi Anda akan tersedia di: **http://127.0.0.1:8000**

## 🎯 Penggunaan

### Membuat Postingan Pertama

1. **Daftar** akun baru atau **login**
2. Navigasi ke **"Buat Postingan"** dari navigasi
3. **Tambahkan judul** dan pilih kategori
4. **Upload gambar featured** (opsional)
5. **Tulis konten** menggunakan rich text editor
6. **Set tanggal publikasi** (opsional) atau publikasikan langsung
7. Klik **"Publikasikan Cerita"**

### Mengelola Profil Anda

1. Pergi ke **Pengaturan Profil** dari menu pengguna
2. **Upload avatar** di tab Info Profil
3. **Update bio** dan informasi personal
4. **Ubah password** di tab Keamanan
5. **Simpan perubahan**

### Berinteraksi dengan Konten

-   **👏 Clap untuk postingan** yang Anda sukai (seperti sistem clap Medium)
-   **👥 Follow penulis** untuk melihat konten terbaru mereka
-   **📂 Browse berdasarkan kategori** untuk menemukan konten relevan
-   **🔍 Cari dan temukan** cerita baru

## 🛠️ Teknologi

### Backend

-   **[Laravel 11](https://laravel.com)** - Framework PHP
-   **[MySQL](https://mysql.com)** - Database
-   **[Spatie Media Library](https://spatie.be/docs/laravel-medialibrary)** - Manajemen File
-   **[Laravel Breeze](https://laravel.com/docs/starter-kits#laravel-breeze)** - Autentikasi

### Frontend

-   **[Tailwind CSS](https://tailwindcss.com)** - Framework CSS Utility-first
-   **[Alpine.js](https://alpinejs.dev)** - Framework JavaScript Ringan
-   **[Vite](https://vitejs.dev)** - Build Tool Modern
-   **[Blade Templates](https://laravel.com/docs/blade)** - Template Engine Laravel

### Tools Development

-   **[Laravel Tinker](https://laravel.com/docs/artisan#tinker)** - REPL
-   **[Laravel Debugbar](https://github.com/barryvdh/laravel-debugbar)** - Tool Debug
-   **[Pest PHP](https://pestphp.com)** - Framework Testing

## 📁 Struktur Proyek

```
laravel-medium-clone/
├── app/
│   ├── Http/Controllers/     # Controller aplikasi
│   ├── Models/              # Model Eloquent
│   └── View/Components/     # Komponen Blade
├── database/
│   ├── migrations/          # Migrasi database
│   ├── seeders/            # Seeder database
│   └── factories/          # Factory model
├── resources/
│   ├── views/              # Template Blade
│   ├── css/                # Stylesheet
│   └── js/                 # File JavaScript
├── routes/
│   ├── web.php             # Route web
│   └── auth.php            # Route autentikasi
└── public/                 # Asset publik
```

## 🔧 Konfigurasi

### File Storage

Aplikasi menggunakan sistem file storage Laravel dengan Spatie Media Library:

```php
// config/filesystems.php
'default' => env('FILESYSTEM_DISK', 'public'),
```

### Media Library

Gambar ditangani oleh Spatie Media Library untuk organisasi dan optimisasi yang lebih baik.

### Konfigurasi Tailwind

Konfigurasi Tailwind custom mencakup:

-   Palet warna custom
-   Font family extended (Inter)
-   Kelas utility custom
-   Breakpoint responsif

## 🚀 Deployment

### Setup Production

1. **Set environment ke production**:

```env
APP_ENV=production
APP_DEBUG=false
```

2. **Optimisasi untuk production**:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

3. **Set permission yang tepat**:

```bash
chmod -R 755 storage bootstrap/cache
```

## 🤝 Kontribusi

Kami menyambut kontribusi! Silakan ikuti langkah-langkah berikut:

1. **Fork** repository
2. **Buat** branch fitur (`git checkout -b feature/fitur-keren`)
3. **Commit** perubahan Anda (`git commit -m 'Tambah fitur keren'`)
4. **Push** ke branch (`git push origin feature/fitur-keren`)
5. **Buat** Pull Request

### Panduan Development

-   Ikuti standar coding **PSR-12**
-   Tulis **test** untuk fitur baru
-   Update **dokumentasi** sesuai kebutuhan
-   Gunakan pesan commit **konvensional**

## 📄 Lisensi

Proyek ini adalah software open-source yang dilisensikan di bawah **[lisensi MIT](https://opensource.org/licenses/MIT)**.

## 🙏 Penghargaan

-   **[Tim Laravel](https://laravel.com/team)** - Untuk framework yang luar biasa
-   **[Tailwind Labs](https://tailwindcss.com)** - Untuk framework CSS utility-first
-   **[Spatie](https://spatie.be)** - Untuk package Laravel yang excellent
-   **[Medium](https://medium.com)** - Untuk inspirasi desain

## 📞 Dukungan

Jika Anda mengalami masalah atau memiliki pertanyaan:

1. **Periksa** [dokumentasi](#instalasi)
2. **Cari** [issues](https://github.com/thecodeholic/laravel-medium-clone/issues) yang sudah ada
3. **Buat** issue baru jika diperlukan

---

<p align="center">
  <strong>Dibangun dengan ❤️ menggunakan Laravel & Tailwind CSS</strong>
</p>
