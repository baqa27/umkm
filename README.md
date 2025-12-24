# TB.BANU SNI - Sistem Manajemen UMKM

Sistem manajemen UMKM dan produk lokal berbasis web untuk TB.BANU SNI. Platform ini memungkinkan pengelolaan data UMKM, produk, dan kategori dengan fitur autentikasi berbasis peran.

## Fitur Utama

- **Manajemen UMKM**: CRUD data UMKM (nama, alamat, kontak, deskripsi, logo)
- **Manajemen Produk**: CRUD produk dengan dukungan multiple kategori dan multiple foto
- **Kategorisasi Produk**: Sistem kategori untuk pengelompokan produk
- **Pencarian & Filter**: Pencarian produk berdasarkan nama, kategori, atau UMKM
- **Dashboard Admin**: Statistik lengkap dengan chart visualisasi data
- **Dashboard UMKM Owner**: Panel khusus pemilik UMKM untuk mengelola usaha sendiri
- **Desain Responsif**: Tampilan optimal di berbagai perangkat

## Teknologi

- **Framework**: Laravel 12
- **Authentication**: Laravel Breeze
- **Database**: MySQL
- **Frontend**: Blade + Bootstrap 5 + Chart.js
- **Build Tool**: Vite

## Persyaratan Sistem

- PHP >= 8.2
- Composer
- Node.js >= 18
- MySQL >= 5.7

## Instalasi

### 1. Clone Repository
```bash
git clone <repository-url>
cd umkm
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=umkm
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migrasi Database
```bash
php artisan migrate --seed
```

### 5. Buat Storage Link
```bash
php artisan storage:link
```

### 6. Build Assets
```bash
npm run build
```

### 7. Jalankan Server
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## Kredensial Login

### Admin
- **Email**: admin@tbbanu.com
- **Password**: password

### UMKM Owner (Sample)
- **Email**: budi@tbbanu.com
- **Password**: password

## Struktur Aplikasi

### Roles
1. **Admin**: Akses penuh ke seluruh data UMKM, produk, dan kategori
2. **UMKM Owner**: Akses terbatas untuk mengelola UMKM dan produk milik sendiri

### Routes Utama

| Route | Deskripsi |
|-------|-----------|
| `/` | Halaman beranda publik |
| `/catalog` | Katalog produk dengan filter |
| `/umkm/{slug}` | Profil UMKM publik |
| `/admin` | Dashboard admin |
| `/umkm-panel` | Dashboard UMKM owner |

## Database Schema

### Tables
- `users` - Data pengguna dengan role (admin/umkm_owner)
- `umkms` - Data UMKM
- `categories` - Kategori produk  
- `products` - Data produk
- `category_product` - Pivot table many-to-many
- `product_images` - Foto produk

## Screenshot

### Publik
- Homepage dengan hero section dan produk unggulan
- Katalog produk dengan filter kategori, UMKM, dan harga
- Detail produk dengan galeri foto

### Admin Dashboard
- Statistik UMKM, produk, dan kategori
- Chart produk per kategori
- CRUD lengkap untuk UMKM, produk, dan kategori

### UMKM Panel
- Dashboard dengan statistik produk sendiri
- Manajemen profil UMKM
- CRUD produk dengan upload multiple foto

## Development

### Run Development Server
```bash
npm run dev
php artisan serve
```

### Run Tests
```bash
php artisan test
```

## Lisensi

MIT License

## Kontribusi

1. Fork repository
2. Buat feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request
