<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@tbbanu.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create Categories for building materials
        $categories = [
            ['nama' => 'Semen', 'deskripsi' => 'Berbagai jenis semen untuk konstruksi', 'icon' => 'bi-box-fill'],
            ['nama' => 'Bata & Batako', 'deskripsi' => 'Bata merah, batako, dan bata ringan', 'icon' => 'bi-bricks'],
            ['nama' => 'Cat & Pelapis', 'deskripsi' => 'Cat tembok, cat kayu, dan pelapis lainnya', 'icon' => 'bi-paint-bucket'],
            ['nama' => 'Keramik & Granit', 'deskripsi' => 'Keramik lantai, dinding, dan granit', 'icon' => 'bi-grid-3x3'],
            ['nama' => 'Atap & Genteng', 'deskripsi' => 'Genteng, atap metal, dan asbes', 'icon' => 'bi-house-fill'],
            ['nama' => 'Besi & Baja', 'deskripsi' => 'Besi beton, wiremesh, dan baja ringan', 'icon' => 'bi-tools'],
            ['nama' => 'Pipa & Sanitasi', 'deskripsi' => 'Pipa PVC, fitting, dan sanitasi', 'icon' => 'bi-droplet-fill'],
            ['nama' => 'Kayu & Triplek', 'deskripsi' => 'Kayu, triplek, dan MDF', 'icon' => 'bi-tree-fill'],
            ['nama' => 'Listrik', 'deskripsi' => 'Kabel, saklar, dan perlengkapan listrik', 'icon' => 'bi-lightning-fill'],
            ['nama' => 'Alat Pertukangan', 'deskripsi' => 'Perkakas dan alat pertukangan', 'icon' => 'bi-wrench'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Sample UMKM Owners and their businesses
        $umkmData = [
            [
                'user' => [
                    'name' => 'Budi Santoso',
                    'email' => 'budi@tbbanu.com',
                ],
                'umkm' => [
                    'nama_usaha' => 'Toko Bangunan Jaya Makmur',
                    'alamat' => 'Jl. Raya Makmur No. 123',
                    'kelurahan' => 'Sukamaju',
                    'kecamatan' => 'Cikarang Utara',
                    'kota' => 'Bekasi',
                    'provinsi' => 'Jawa Barat',
                    'kode_pos' => '17530',
                    'telepon' => '021-89123456',
                    'whatsapp' => '081234567890',
                    'email' => 'jayamakmur@email.com',
                    'deskripsi' => 'Toko bangunan lengkap menyediakan berbagai material bangunan berkualitas dengan harga terjangkau. Melayani pembelian grosir dan eceran.',
                    'is_active' => true,
                ],
                'products' => [
                    ['nama' => 'Semen Tiga Roda 50kg', 'harga' => 65000, 'stok' => 500, 'satuan' => 'sak', 'categories' => ['Semen']],
                    ['nama' => 'Semen Gresik 50kg', 'harga' => 62000, 'stok' => 300, 'satuan' => 'sak', 'categories' => ['Semen']],
                    ['nama' => 'Bata Merah Press', 'harga' => 800, 'stok' => 10000, 'satuan' => 'pcs', 'categories' => ['Bata & Batako']],
                    ['nama' => 'Cat Dulux Weathershield 5L', 'harga' => 285000, 'stok' => 50, 'satuan' => 'kaleng', 'categories' => ['Cat & Pelapis']],
                ],
            ],
            [
                'user' => [
                    'name' => 'Siti Rahayu',
                    'email' => 'siti@tbbanu.com',
                ],
                'umkm' => [
                    'nama_usaha' => 'UD Berkah Material',
                    'alamat' => 'Jl. Industri No. 45',
                    'kelurahan' => 'Jatibening',
                    'kecamatan' => 'Pondok Gede',
                    'kota' => 'Bekasi',
                    'provinsi' => 'Jawa Barat',
                    'kode_pos' => '17412',
                    'telepon' => '021-84512345',
                    'whatsapp' => '082345678901',
                    'email' => 'berkahmaterial@email.com',
                    'deskripsi' => 'Supplier material bangunan terpercaya sejak 2010. Menyediakan keramik, granit, dan perlengkapan sanitasi.',
                    'is_active' => true,
                ],
                'products' => [
                    ['nama' => 'Keramik Roman 40x40', 'harga' => 55000, 'stok' => 200, 'satuan' => 'm²', 'categories' => ['Keramik & Granit']],
                    ['nama' => 'Granit Essenza 60x60', 'harga' => 125000, 'stok' => 150, 'satuan' => 'm²', 'categories' => ['Keramik & Granit']],
                    ['nama' => 'Closet Duduk TOTO', 'harga' => 1850000, 'stok' => 20, 'satuan' => 'pcs', 'categories' => ['Pipa & Sanitasi']],
                    ['nama' => 'Wastafel American Standard', 'harga' => 750000, 'stok' => 15, 'satuan' => 'pcs', 'categories' => ['Pipa & Sanitasi']],
                ],
            ],
            [
                'user' => [
                    'name' => 'Ahmad Wijaya',
                    'email' => 'ahmad@tbbanu.com',
                ],
                'umkm' => [
                    'nama_usaha' => 'CV Maju Jaya Steel',
                    'alamat' => 'Jl. Baja Raya No. 78',
                    'kelurahan' => 'Margahayu',
                    'kecamatan' => 'Bekasi Timur',
                    'kota' => 'Bekasi',
                    'provinsi' => 'Jawa Barat',
                    'kode_pos' => '17113',
                    'telepon' => '021-88234567',
                    'whatsapp' => '083456789012',
                    'email' => 'majujayasteel@email.com',
                    'deskripsi' => 'Spesialis besi beton, wiremesh, dan baja ringan. Menerima pesanan dalam jumlah besar dengan harga kompetitif.',
                    'is_active' => true,
                ],
                'products' => [
                    ['nama' => 'Besi Beton 10mm', 'harga' => 85000, 'stok' => 1000, 'satuan' => 'batang', 'categories' => ['Besi & Baja']],
                    ['nama' => 'Besi Beton 12mm', 'harga' => 110000, 'stok' => 800, 'satuan' => 'batang', 'categories' => ['Besi & Baja']],
                    ['nama' => 'Wiremesh M8', 'harga' => 285000, 'stok' => 100, 'satuan' => 'lembar', 'categories' => ['Besi & Baja']],
                    ['nama' => 'Baja Ringan C75', 'harga' => 75000, 'stok' => 500, 'satuan' => 'batang', 'categories' => ['Besi & Baja', 'Atap & Genteng']],
                ],
            ],
        ];

        foreach ($umkmData as $data) {
            // Create user
            $user = User::create([
                'name' => $data['user']['name'],
                'email' => $data['user']['email'],
                'password' => Hash::make('password'),
                'role' => 'umkm_owner',
                'email_verified_at' => now(),
            ]);

            // Create UMKM
            $umkm = $user->umkm()->create($data['umkm']);

            // Create products
            foreach ($data['products'] as $productData) {
                $categoryNames = $productData['categories'];
                unset($productData['categories']);
                
                $productData['deskripsi'] = 'Produk berkualitas tinggi dengan harga terjangkau.';
                $productData['is_active'] = true;
                
                $product = $umkm->products()->create($productData);
                
                // Attach categories
                $categoryIds = Category::whereIn('nama', $categoryNames)->pluck('id');
                $product->categories()->attach($categoryIds);
            }
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin login: admin@tbbanu.com / password');
        $this->command->info('UMKM Owner login: budi@tbbanu.com / password');
    }
}

